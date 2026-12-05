/* =====================================================================
   Zoogol – About Us page
   1. Divisions accordion (hover / focus / click to expand a panel)
   2. Video player (custom controls)
   ===================================================================== */
(function () {
  'use strict';

  /* ---------- 1. Divisions accordion ---------- */
  function initDivisions(container) {
    var panels = container.querySelectorAll('.zg-division');

    function activate(panel) {
      panels.forEach(function (p) {
        p.classList.toggle('is-active', p === panel);
      });
    }

    panels.forEach(function (panel) {
      panel.addEventListener('mouseenter', function () { activate(panel); });
      panel.addEventListener('focusin', function () { activate(panel); });
      panel.addEventListener('click', function () { activate(panel); });
    });
  }

  /* ---------- 2. Video player ---------- */
  function formatTime(seconds) {
    if (!isFinite(seconds)) return '0:00';
    var m = Math.floor(seconds / 60);
    var s = Math.floor(seconds % 60);
    return m + ':' + (s < 10 ? '0' : '') + s;
  }

  function initVideo(wrapper) {
    var video = wrapper.querySelector('video');
    var progress = wrapper.querySelector('[data-video-progress]');
    var track = wrapper.querySelector('[data-video-track]');
    var current = wrapper.querySelector('[data-video-current]');
    var duration = wrapper.querySelector('[data-video-duration]');
    function togglePlay() {
      // Nothing to play until a <source> (or src) is added to the <video>
      if (!video.currentSrc && !video.querySelector('source[src]')) return;
      if (video.paused) { video.play(); } else { video.pause(); }
    }

    wrapper.querySelectorAll('[data-video-toggle]').forEach(function (btn) {
      btn.addEventListener('click', togglePlay);
    });
    video.addEventListener('click', togglePlay);

    wrapper.querySelector('[data-video-mute]').addEventListener('click', function () {
      video.muted = !video.muted;
      wrapper.classList.toggle('is-muted', video.muted);
    });

    wrapper.querySelector('[data-video-fullscreen]').addEventListener('click', function () {
      if (document.fullscreenElement) {
        document.exitFullscreen();
      } else if (wrapper.requestFullscreen) {
        wrapper.requestFullscreen();
      } else if (video.webkitEnterFullscreen) {
        video.webkitEnterFullscreen(); // iOS Safari
      }
    });

    track.addEventListener('click', function (e) {
      if (!video.duration) return;
      var rect = track.getBoundingClientRect();
      video.currentTime = ((e.clientX - rect.left) / rect.width) * video.duration;
    });

    video.addEventListener('play', function () { wrapper.classList.add('is-playing'); });
    video.addEventListener('pause', function () { wrapper.classList.remove('is-playing'); });
    video.addEventListener('ended', function () { wrapper.classList.remove('is-playing'); });

    video.addEventListener('loadedmetadata', function () {
      duration.textContent = formatTime(video.duration);
    });

    video.addEventListener('timeupdate', function () {
      var pct = video.duration ? (video.currentTime / video.duration) * 100 : 0;
      progress.style.width = pct + '%';
      current.textContent = formatTime(video.currentTime);
    });
  }

  /* ---------- Init ---------- */
  document.querySelectorAll('[data-divisions]').forEach(initDivisions);
  document.querySelectorAll('[data-video]').forEach(initVideo);
})();
