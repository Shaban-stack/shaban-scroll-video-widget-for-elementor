(function () {
  'use strict';

  var apiState = {};

  function ensureYouTubeApi(onReady) {
    if (window.YT && window.YT.Player) {
      onReady();
      return;
    }

    apiState.youtubeQueue = apiState.youtubeQueue || [];
    apiState.youtubeQueue.push(onReady);

    if (apiState.youtubeLoading) {
      return;
    }
    apiState.youtubeLoading = true;

    var previousCallback = window.onYouTubeIframeAPIReady;
    window.onYouTubeIframeAPIReady = function () {
      if (typeof previousCallback === 'function') {
        previousCallback();
      }
      var queue = apiState.youtubeQueue || [];
      apiState.youtubeQueue = [];
      queue.forEach(function (fn) { fn(); });
    };

    var script = document.createElement('script');
    script.src = 'https://www.youtube.com/iframe_api';
    script.async = true;
    document.head.appendChild(script);
  }

  function ensureVimeoApi(onReady) {
    if (window.Vimeo && window.Vimeo.Player) {
      onReady();
      return;
    }

    apiState.vimeoQueue = apiState.vimeoQueue || [];
    apiState.vimeoQueue.push(onReady);

    if (apiState.vimeoLoading) {
      return;
    }
    apiState.vimeoLoading = true;

    var script = document.createElement('script');
    script.src = 'https://player.vimeo.com/api/player.js';
    script.async = true;
    script.onload = function () {
      var queue = apiState.vimeoQueue || [];
      apiState.vimeoQueue = [];
      queue.forEach(function (fn) { fn(); });
    };
    document.head.appendChild(script);
  }

  function ensureDailymotionApi(onReady) {
    if (window.DM && window.DM.player) {
      onReady();
      return;
    }

    apiState.dailymotionQueue = apiState.dailymotionQueue || [];
    apiState.dailymotionQueue.push(onReady);

    if (apiState.dailymotionLoading) {
      return;
    }
    apiState.dailymotionLoading = true;

    var previousCallback = window.dmAsyncInit;
    window.dmAsyncInit = function () {
      if (typeof previousCallback === 'function') {
        previousCallback();
      }
      var queue = apiState.dailymotionQueue || [];
      apiState.dailymotionQueue = [];
      queue.forEach(function (fn) { fn(); });
    };

    var script = document.createElement('script');
    script.src = 'https://api.dmcdn.net/all.js';
    script.async = true;
    document.head.appendChild(script);
  }

  function setupScrollVideos(scope) {
    var root = scope || document;
    var wrappers = root.querySelectorAll ? root.querySelectorAll('.esvw-video-wrapper:not([data-esvw-ready="yes"])') : [];

    if (!wrappers.length) {
      return;
    }

    wrappers.forEach(function (wrapper) {
      var type = wrapper.getAttribute('data-esvw-type') || 'html5';
      wrapper.setAttribute('data-esvw-ready', 'yes');

      var threshold = parseFloat(wrapper.getAttribute('data-esvw-threshold')) || 0.4;
      threshold = Math.max(0.01, Math.min(1, threshold));

      var pauseOutside = wrapper.getAttribute('data-esvw-pause-outside') !== 'no';
      var restart = wrapper.getAttribute('data-esvw-restart') === 'yes';
      var loopEnabled = wrapper.getAttribute('data-esvw-loop') === 'yes';
      var hasRestartedInView = false;
      var player = null;

      function startObserving() {
        if (!player) {
          return;
        }

        if (!('IntersectionObserver' in window)) {
          player.play();
          return;
        }

        var observer = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting && entry.intersectionRatio >= threshold) {
              if (restart && !hasRestartedInView) {
                player.seekToStart();
                hasRestartedInView = true;
              }
              player.play();
            } else {
              if (pauseOutside) {
                player.pause();
              }
              hasRestartedInView = false;
            }
          });
        }, {
          threshold: [0, threshold, 1]
        });

        observer.observe(wrapper);
      }

      if (type === 'html5') {
        var video = wrapper.querySelector('video.esvw-scroll-video');
        if (!video) {
          return;
        }

        player = {
          play: function () {
            var promise = video.play();
            if (promise && typeof promise.catch === 'function') {
              promise.catch(function () {
                // Browser blocked autoplay. Usually happens when video is not muted.
              });
            }
          },
          pause: function () {
            video.pause();
          },
          seekToStart: function () {
            try {
              video.currentTime = 0;
            } catch (e) {}
          }
        };

        startObserving();
      } else if (type === 'youtube') {
        var ytEl = wrapper.querySelector('.esvw-yt-player');
        if (!ytEl) {
          return;
        }

        ensureYouTubeApi(function () {
          var ytPlayer = new window.YT.Player(ytEl, {
            events: {
              onReady: function () {
                player = {
                  play: function () { ytPlayer.playVideo(); },
                  pause: function () { ytPlayer.pauseVideo(); },
                  seekToStart: function () { ytPlayer.seekTo(0, true); }
                };
                startObserving();
              },
              onStateChange: function (event) {
                if (loopEnabled && window.YT && event.data === window.YT.PlayerState.ENDED) {
                  ytPlayer.seekTo(0, true);
                  ytPlayer.playVideo();
                }
              }
            }
          });
        });
      } else if (type === 'vimeo') {
        var vimeoIframe = wrapper.querySelector('.esvw-vimeo-player');
        if (!vimeoIframe) {
          return;
        }

        ensureVimeoApi(function () {
          var vimeoPlayer = new window.Vimeo.Player(vimeoIframe);

          if (loopEnabled) {
            vimeoPlayer.setLoop(true).catch(function () {});
          }

          player = {
            play: function () { vimeoPlayer.play().catch(function () {}); },
            pause: function () { vimeoPlayer.pause().catch(function () {}); },
            seekToStart: function () { vimeoPlayer.setCurrentTime(0).catch(function () {}); }
          };

          startObserving();
        });
      } else if (type === 'dailymotion') {
        var dmEl = wrapper.querySelector('.esvw-dm-player');
        if (!dmEl) {
          return;
        }

        var videoId = dmEl.getAttribute('data-video-id');
        var wantsMute = dmEl.getAttribute('data-mute') === 'yes';
        var wantsControls = dmEl.getAttribute('data-controls') === 'yes';

        ensureDailymotionApi(function () {
          var dmPlayer = window.DM.player(dmEl, {
            video: videoId,
            params: {
              autoplay: false,
              mute: wantsMute,
              controls: wantsControls,
              'queue-enable': false
            }
          });

          dmPlayer.addEventListener('apiready', function () {
            player = {
              play: function () { dmPlayer.play(); },
              pause: function () { dmPlayer.pause(); },
              seekToStart: function () { dmPlayer.seek(0); }
            };
            startObserving();
          });

          if (loopEnabled) {
            dmPlayer.addEventListener('video_end', function () {
              dmPlayer.seek(0);
              dmPlayer.play();
            });
          }
        });
      }
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    setupScrollVideos(document);
  });

  window.addEventListener('load', function () {
    setupScrollVideos(document);
  });

  if (window.elementorFrontend && window.elementorFrontend.hooks) {
    window.elementorFrontend.hooks.addAction('frontend/element_ready/esvw_scroll_video.default', function ($scope) {
      var node = $scope && $scope[0] ? $scope[0] : document;
      setupScrollVideos(node);
    });
  }
})();
