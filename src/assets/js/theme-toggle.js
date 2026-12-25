// Lucian UX/UI Prompt #219 · MIT License (c) 2026 Seokwoooo · https://lucianlabs.dev/uxui-prompt/#219
/**
 * ==============================================================================
 * BỘ ĐIỀU KHIỂN GIAO DIỆN SÁNG / TỐI (THEME TOGGLE CONTROLLER)
 * Chức năng chuyển đổi giao diện Sáng / Tối và lưu lựa chọn vào trình duyệt
 * Dự án: THÔNG VỤ - Nông sản sạch mùa vụ
 * ==============================================================================
 */

(function () {
  'use strict';

  function layCheDoHienTai() {
    const daLuu = localStorage.getItem('theme');
    if (daLuu === 'dark' || daLuu === 'light') {
      return daLuu;
    }
    // Mặc định theo cài đặt hệ thống của thiết bị
    if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
      return 'dark';
    }
    return 'light';
  }

  function apDungGiaoDien(cheDo, luuStorage) {
    const laToi = (cheDo === 'dark');

    if (laToi) {
      document.documentElement.setAttribute('data-theme', 'dark');
    } else {
      document.documentElement.removeAttribute('data-theme');
    }

    if (luuStorage) {
      try {
        localStorage.setItem('theme', cheDo);
      } catch (err) {}
    }

    // Cập nhật trạng thái nút chuyển Sáng / Tối trên thanh menu
    const cacNut219 = document.querySelectorAll('.nh-theme-btn-u219, #btnThemeToggle');
    cacNut219.forEach(function (btn) {
      btn.setAttribute('aria-pressed', String(laToi));
      btn.setAttribute('title', laToi ? 'Chuyển sang chế độ Sáng' : 'Chuyển sang chế độ Tối');
      btn.setAttribute('aria-label', laToi ? 'Chuyển sang chế độ Sáng' : 'Chuyển sang chế độ Tối');
    });

    // Cập nhật thêm nếu trang có nút gạt Sáng / Tối phụ
    const cacCongTac = document.querySelectorAll('.u021');
    cacCongTac.forEach(function (root) {
      root.classList.toggle('is-night', laToi);
      const sw = root.querySelector('.u021-sw');
      if (sw) {
        sw.setAttribute('aria-checked', String(laToi));
        sw.setAttribute('title', laToi ? 'Chuyển sang chế độ Sáng' : 'Chuyển sang chế độ Tối');
      }
    });
  }

  function doiCheDo() {
    const dangLaToi = (document.documentElement.getAttribute('data-theme') === 'dark');
    const cheDoMoi = dangLaToi ? 'light' : 'dark';

    // Hiệu ứng chuyển cảnh View Transition mượt mà nếu trình duyệt hỗ trợ
    if (document.startViewTransition && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      document.startViewTransition(function () {
        apDungGiaoDien(cheDoMoi, true);
      });
    } else {
      apDungGiaoDien(cheDoMoi, true);
    }
  }

  function khoiTaoThemeToggle() {
    const cheDoBanDau = layCheDoHienTai();
    apDungGiaoDien(cheDoBanDau, false);

    // Bắt sự kiện bấm nút chuyển chế độ Sáng / Tối
    document.addEventListener('click', function (e) {
      const btn = e.target.closest('.nh-theme-btn-u219, #btnThemeToggle, .u021-sw');
      if (!btn) return;

      e.preventDefault();
      doiCheDo();
    });

    // Lắng nghe thay đổi theme từ hệ thống khi người dùng chưa tự chọn cố định
    if (window.matchMedia) {
      window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function (e) {
        if (!localStorage.getItem('theme')) {
          apDungGiaoDien(e.matches ? 'dark' : 'light', false);
        }
      });
    }
  }

  // Khởi chạy ngay khi DOM đã sẵn sàng
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', khoiTaoThemeToggle);
  } else {
    khoiTaoThemeToggle();
  }
})();
