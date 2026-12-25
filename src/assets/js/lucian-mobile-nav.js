/* Lucian UX/UI Prompt #041 · MIT License (c) 2026 Seokwoooo · https://lucianlabs.dev/uxui-prompt/#041 */
/**
 * Xử lý thanh menu nổi dưới đáy màn hình cho điện thoại
 * Hiệu ứng lò xo chuyển động mượt mà (Spring Physics) theo tab được chọn
 */
(function () {
  'use strict';

  function initMobileDock() {
    var root = document.getElementById('nhMobileDock');
    if (!root) return;

    var tabs = Array.prototype.slice.call(root.querySelectorAll('.u041-tab'));
    if (!tabs.length) return;

    var rm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var x = 0, v = 0, target = 0, raf = 0;

    // Tính toán tọa độ tâm chính xác của tab dựa trên kích thước thực tế
    function center(t) {
      var rootRect = root.getBoundingClientRect();
      var tabRect = t.getBoundingClientRect();
      if (rootRect.width === 0 || tabRect.width === 0) {
        // Dự phòng nếu trình duyệt chưa tính xong kích thước khung
        var li = t.closest('li') || t;
        return li.offsetLeft + li.offsetWidth / 2;
      }
      return (tabRect.left + tabRect.width / 2) - rootRect.left;
    }

    // Vòng lặp vật lý lò xo (Spring Physics Step)
    function step() {
      var a = (target - x) * 0.18 - v * 0.42;
      v += a;
      x += v;
      root.style.setProperty('--x', x.toFixed(2) + 'px');

      if (Math.abs(target - x) > 0.25 || Math.abs(v) > 0.25) {
        raf = requestAnimationFrame(step);
      } else {
        x = target;
        v = 0;
        root.style.setProperty('--x', x.toFixed(2) + 'px');
        raf = 0;
      }
    }

    function select(i, shouldAnimate) {
      tabs.forEach(function (t, k) {
        var isSelected = (k === i);
        t.setAttribute('aria-selected', String(isSelected));
        t.tabIndex = isSelected ? 0 : -1;
      });

      target = center(tabs[i]);

      if (rm || !shouldAnimate) {
        x = target;
        v = 0;
        if (raf) { cancelAnimationFrame(raf); raf = 0; }
        root.style.setProperty('--x', x.toFixed(2) + 'px');
        return;
      }

      if (!raf) raf = requestAnimationFrame(step);
    }

    // Tìm tab active ban đầu
    var activeIndex = 0;
    tabs.forEach(function (t, i) {
      if (t.getAttribute('aria-selected') === 'true') {
        activeIndex = i;
      }
    });

    // Định vị tab active ngay khi trang vừa tải xong
    function syncInitialPosition() {
      target = x = center(tabs[activeIndex]);
      root.style.setProperty('--x', x.toFixed(2) + 'px');
    }

    syncInitialPosition();
    requestAnimationFrame(syncInitialPosition);
    setTimeout(syncInitialPosition, 100);

    // Xử lý sự kiện click & phím mũi tên
    tabs.forEach(function (t, i) {
      t.addEventListener('click', function () {
        activeIndex = i;
        select(i, true);
      });

      t.addEventListener('keydown', function (e) {
        var d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
        if (d) {
          e.preventDefault();
          var nextIndex = (i + d + tabs.length) % tabs.length;
          activeIndex = nextIndex;
          select(nextIndex, true);
          tabs[nextIndex].focus();
        }
      });
    });

    // Cập nhật vị trí khi xoay màn hình hoặc đổi kích thước
    window.addEventListener('resize', function () {
      syncInitialPosition();
    });

    window.addEventListener('orientationchange', function () {
      setTimeout(syncInitialPosition, 150);
    });

    // ==========================================================================
    // CỐ ĐỊNH THANH ĐIỀU HƯỚNG Ở ĐÁY MÀN HÌNH (LUÔN LUÔN HIỂN THỊ)
    // ==========================================================================
    root.classList.remove('is-hidden');
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMobileDock);
  } else {
    initMobileDock();
  }
})();

