// 1. Hộp thông báo nhỏ hiện ở góc màn hình
function hienThiToast(loai, tieuDe, noiDung) {
    if (!noiDung && !tieuDe) return;
    
    let container = document.getElementById('nhToastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'nhToastContainer';
        container.className = 'nh-toast-container';
        container.setAttribute('aria-live', 'polite');
        document.body.appendChild(container);
    }

    // Thiết lập class màu sắc
    let typeClass = 'toast-info';
    let tieuDeMacDinh = 'Thông báo';

    switch (loai) {
        case 'success':
            typeClass = 'toast-success';
            tieuDeMacDinh = 'Thành công';
            break;
        case 'error':
            typeClass = 'toast-error';
            tieuDeMacDinh = 'Lỗi';
            break;
        case 'warning':
            typeClass = 'toast-warning';
            tieuDeMacDinh = 'Cảnh báo';
            break;
        case 'info':
        default:
            typeClass = 'toast-info';
            tieuDeMacDinh = 'Thông báo';
            break;
    }

    const toast = document.createElement('div');
    toast.className = `nh-toast ${typeClass}`;
    toast.setAttribute('role', loai === 'error' ? 'alert' : 'status');
    toast.innerHTML = `
        <div class="nh-toast-body">
            <div class="nh-toast-title">${tieuDe || tieuDeMacDinh}</div>
            <div class="nh-toast-desc">${noiDung}</div>
        </div>
        <button type="button" class="nh-toast-close" aria-label="Đóng thông báo" onclick="event.stopPropagation(); dongToast(this.closest('.nh-toast'))">
            <svg viewBox="0 0 14 14" width="14" height="14"><path d="M3.5 3.5l7 7M10.5 3.5l-7 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
        </button>
        <div class="nh-toast-progress" aria-hidden="true">
            <div class="nh-toast-bar"></div>
        </div>
    `;

    // Chạm vào hộp thông báo trên điện thoại để tắt nhanh
    toast.addEventListener('click', (e) => {
        if (!e.target.closest('a') && !e.target.closest('button')) {
            dongToast(toast);
        }
    });

    container.appendChild(toast);

    // Thời gian hiển thị 3.5s để người dùng kịp đọc thông báo rõ ràng
    let timeLeft = 3500;
    let startTime = Date.now();
    let autoCloseTimer = null;

    const startTimer = () => {
        autoCloseTimer = setTimeout(() => {
            dongToast(toast);
        }, timeLeft);
    };

    const pauseTimer = () => {
        if (autoCloseTimer) {
            clearTimeout(autoCloseTimer);
            autoCloseTimer = null;
            timeLeft -= (Date.now() - startTime);
            const bar = toast.querySelector('.nh-toast-bar');
            if (bar) bar.style.animationPlayState = 'paused';
        }
    };

    const resumeTimer = () => {
        if (!autoCloseTimer && timeLeft > 0) {
            startTime = Date.now();
            startTimer();
            const bar = toast.querySelector('.nh-toast-bar');
            if (bar) bar.style.animationPlayState = 'running';
        }
    };

    // Tạm dừng khi rê chuột trên desktop
    toast.addEventListener('mouseenter', pauseTimer);
    toast.addEventListener('mouseleave', resumeTimer);

    startTimer();
    toast._autoCloseTimer = autoCloseTimer;
}

function dongToast(toastEl) {
    if (!toastEl || toastEl.classList.contains('closing')) return;
    if (toastEl._autoCloseTimer) clearTimeout(toastEl._autoCloseTimer);
    toastEl.classList.add('closing');
    setTimeout(() => {
        if (toastEl.parentElement) {
            toastEl.parentElement.removeChild(toastEl);
        }
    }, 320);
}

/**
 * Tự động phân tích ngữ cảnh tác vụ
 */
function nhXacDinhChuDeModal(tieuDe = '', thongDiep = '', nutNhan = '', mauNut = '') {
    const textAll = `${tieuDe} ${thongDiep} ${nutNhan} ${mauNut}`.toLowerCase();

    // 1. Tác vụ Ẩn nông sản / Đổi trạng thái hiển thị
    if (textAll.includes('tạm ẩn') || textAll.includes('ẩn nông sản') || (textAll.includes('ẩn') && !textAll.includes('hiện'))) {
        return {
            theme: 'warning',
            icon: 'bi-eye-slash-fill'
        };
    }
    // 2. Tác vụ Hiện lại nông sản công khai
    if (textAll.includes('hiển thị trở lại') || textAll.includes('hiện trở lại') || textAll.includes('hiện nông sản')) {
        return {
            theme: 'success',
            icon: 'bi-eye-fill'
        };
    }

    // 3. Tác vụ Xóa / Bỏ khỏi giỏ / Xóa tin nhu cầu
    if (textAll.includes('bỏ nông sản') || textAll.includes('bỏ khỏi giỏ') || textAll.includes('xóa tin') || textAll.includes('xóa')) {
        return {
            theme: 'danger',
            icon: 'bi-trash3-fill'
        };
    }

    // 4. Tác vụ Hủy đơn hàng / Từ chối
    if (textAll.includes('hủy') || textAll.includes('từ chối')) {
        return {
            theme: 'danger',
            icon: 'bi-x-circle-fill'
        };
    }

    // 5. Tác vụ Khóa tài khoản
    if (textAll.includes('khóa tài khoản') || (textAll.includes('khóa') && !textAll.includes('mở khóa'))) {
        return {
            theme: 'danger',
            icon: 'bi-lock-fill'
        };
    }

    // 6. Tác vụ Mở khóa tài khoản
    if (textAll.includes('mở khóa')) {
        return {
            theme: 'success',
            icon: 'bi-unlock-fill'
        };
    }

    // 7. Tác vụ Cấp mật khẩu tạm
    if (textAll.includes('mật khẩu') || textAll.includes('cấp mk')) {
        return {
            theme: 'warning',
            icon: 'bi-key-fill'
        };
    }

    // 8. Tác vụ Hoàn tất giao hàng / Giao dịch thành công
    if (textAll.includes('hoàn tất') || textAll.includes('giao hàng') || textAll.includes('xác nhận xong')) {
        return {
            theme: 'success',
            icon: 'bi-truck'
        };
    }

    // 9. Tác vụ Gửi đơn thu mua / Đặt hàng
    if (textAll.includes('gửi đơn') || textAll.includes('thu mua') || textAll.includes('đặt hàng')) {
        return {
            theme: 'success',
            icon: 'bi-bag-check-fill'
        };
    }

    // 10. Tác vụ Phê duyệt / Đồng ý giá / Xác nhận đơn
    if (textAll.includes('phê duyệt') || textAll.includes('duyệt') || textAll.includes('đồng ý') || textAll.includes('xác nhận')) {
        return {
            theme: 'success',
            icon: 'bi-check-circle-fill'
        };
    }

    // Dự phòng theo class nút bấm nếu không khớp từ khóa
    if (mauNut.includes('danger')) {
        return { theme: 'danger', icon: 'bi-exclamation-triangle-fill' };
    }
    if (mauNut.includes('warning')) {
        return { theme: 'warning', icon: 'bi-exclamation-triangle-fill' };
    }
    if (mauNut.includes('success')) {
        return { theme: 'success', icon: 'bi-check-circle-fill' };
    }

    return {
        theme: 'info',
        icon: 'bi-question-circle-fill'
    };
}

// 2. Hộp thoại xác nhận thao tác (thay cho hàm confirm mặc định của trình duyệt)
let callbackXacNhan = null;

function moModalXacNhan(tieuDe, thongDiep, onXacNhan, nutNhan = 'Đồng ý', mauNut = 'btn-success', tuyChon = {}) {
    callbackXacNhan = onXacNhan;
    
    // Tự động phân tích ngữ cảnh để thiết lập icon & màu sắc chuẩn
    const cauHinh = nhXacDinhChuDeModal(tieuDe, thongDiep, nutNhan, mauNut);
    const theme = tuyChon.theme || cauHinh.theme;
    const iconClass = tuyChon.icon || cauHinh.icon;

    let modal = document.getElementById('nhCustomConfirmModal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'nhCustomConfirmModal';
        modal.className = 'nh-modal-backdrop';
        modal.innerHTML = `
            <div class="nh-modal-box">
                <div class="nh-modal-icon-badge" id="nhConfirmIconBadge">
                    <i id="nhConfirmIcon" class="bi"></i>
                </div>
                <h5 class="fw-bold mb-2 fs-5" id="nhConfirmTitle" style="color: #0f172a; letter-spacing: -0.3px;">Xác nhận</h5>
                <div class="text-secondary small mb-4 lh-base" id="nhConfirmMessage" style="font-size: 0.92rem;"></div>
                <div class="d-flex align-items-center justify-content-center gap-2 pt-1">
                    <button type="button" class="btn btn-light border px-3 py-2 fw-semibold rounded-pill flex-fill text-secondary shadow-sm" onclick="dongModalXacNhan()" style="font-size: 0.92rem;">
                        Hủy bỏ
                    </button>
                    <button type="button" class="btn px-4 py-2 fw-bold rounded-pill flex-fill shadow-sm" id="nhConfirmBtnOk" onclick="thucHienXacNhan()" style="font-size: 0.92rem;">
                        Đồng ý
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);

        // Bấm ra vùng nền mờ bên ngoài thì đóng hộp thoại
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                dongModalXacNhan();
            }
        });
    }

    // Cập nhật nội dung tiêu đề và thông điệp
    document.getElementById('nhConfirmTitle').textContent = tieuDe;
    document.getElementById('nhConfirmMessage').innerHTML = thongDiep;

    // Đổi icon và màu sắc theo loại thông báo
    const badgeEl = document.getElementById('nhConfirmIconBadge');
    badgeEl.className = `nh-modal-icon-badge theme-${theme}`;
    const iconEl = document.getElementById('nhConfirmIcon');
    iconEl.className = `bi ${iconClass}`;

    // Cập nhật nút bấm
    const btnOk = document.getElementById('nhConfirmBtnOk');
    btnOk.className = `btn px-4 py-2 fw-bold rounded-pill flex-fill shadow-sm ${mauNut}`;
    btnOk.textContent = nutNhan;

    modal.style.display = 'flex';
}

function dongModalXacNhan() {
    const modal = document.getElementById('nhCustomConfirmModal');
    if (modal) modal.style.display = 'none';
    callbackXacNhan = null;
}

function thucHienXacNhan() {
    if (typeof callbackXacNhan === 'function') {
        callbackXacNhan();
    }
    dongModalXacNhan();
}

// Gửi yêu cầu POST an toàn kèm mã bảo mật CSRF Token (thay thế cho việc chuyển hướng GET)
function guiYeuCauPost(url, thamSo = {}) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = url;
    form.style.display = 'none';

    // Đính kèm CSRF Token từ thẻ meta nếu chưa có
    if (!thamSo['csrf_token']) {
        const metaCsrf = document.querySelector('meta[name="csrf-token"]');
        if (metaCsrf) {
            thamSo['csrf_token'] = metaCsrf.getAttribute('content');
        }
    }

    for (const key in thamSo) {
        if (Object.prototype.hasOwnProperty.call(thamSo, key)) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = thamSo[key];
            form.appendChild(input);
        }
    }

    document.body.appendChild(form);
    form.submit();
}

// Bấm vào thông báo: Tự động đánh dấu đã đọc thông báo này & Chuyển ngay đến mục tương ứng
function chuyenDenThongBao(el, event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }
    if (!el) return;

    const id = el.getAttribute('data-id');
    const url = el.getAttribute('data-url');
    const isUnread = el.getAttribute('data-unread') === '1';

    const dieuHuong = () => {
        if (url && url !== '#' && url !== 'javascript:void(0);') {
            window.location.href = url;
        }
    };

    if (isUnread && id) {
        // Cập nhật giao diện ngay lập tức để người dùng không cảm thấy độ trễ
        el.setAttribute('data-unread', '0');
        el.classList.remove('is-unread');
        const dot = el.querySelector('.nh-tb-unread-dot');
        if (dot) dot.remove();

        // Giảm số đếm thông báo chưa đọc trên thanh menu
        const badgeHeader = document.getElementById('badgeThongBaoHeader');
        if (badgeHeader) {
            let count = parseInt(badgeHeader.textContent) || 0;
            count = Math.max(0, count - 1);
            if (count === 0) {
                badgeHeader.style.setProperty('display', 'none', 'important');
            } else {
                badgeHeader.textContent = count > 99 ? '99+' : count;
            }
        }

        // Cập nhật nhãn trong menu
        const badgeMenu = document.getElementById('badgeSoLuongTrongMenu');
        if (badgeMenu) {
            let countMenu = parseInt(badgeMenu.textContent) || 0;
            countMenu = Math.max(0, countMenu - 1);
            if (countMenu === 0) {
                badgeMenu.classList.add('d-none');
            } else {
                badgeMenu.textContent = countMenu + ' mới';
            }
        }

        // Gửi AJAX POST đánh dấu thông báo này là đã đọc (dùng keepalive để không bị hủy khi đổi trang)
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const formData = new FormData();
        formData.append('csrf_token', token);
        formData.append('ma_thong_bao', id);

        fetch('index.php?trang=doc_thong_bao', {
            method: 'POST',
            body: formData,
            keepalive: true,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        }).finally(() => {
            dieuHuong();
        });
    } else {
        dieuHuong();
    }
}

// Đánh dấu toàn bộ thông báo hệ thống là đã đọc (AJAX)
function danhDauTatCaDaDoc(event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const formData = new FormData();
    formData.append('csrf_token', token);

    fetch('index.php?trang=doc_thong_bao', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.thanh_cong) {
            // Ẩn chấm đỏ thông báo khi đã đọc hết
            const badgeHeader = document.getElementById('badgeThongBaoHeader');
            if (badgeHeader) badgeHeader.style.display = 'none';

            // Ẩn nhãn số lượng mới và nút "Đánh dấu đã đọc" trong menu dropdown
            const badgeMenu = document.getElementById('badgeSoLuongTrongMenu');
            if (badgeMenu) badgeMenu.classList.add('d-none');
            const btnDoc = document.getElementById('btnDanhDauDaDoc');
            if (btnDoc) btnDoc.classList.add('d-none');

            // Cập nhật các dòng thông báo về trạng thái đã đọc
            const items = document.querySelectorAll('.nh-item-thong-bao');
            items.forEach(el => {
                el.classList.remove('is-unread', 'bg-success', 'bg-opacity-10');
                const dot = el.querySelector('.nh-tb-unread-dot');
                if (dot) dot.style.display = 'none';
                const ic = el.querySelector('i.bi-envelope-fill');
                if (ic) {
                    ic.classList.remove('bi-envelope-fill');
                    ic.classList.add('bi-envelope-open');
                }
                const icWrap = el.querySelector('.rounded-circle.bg-success');
                if (icWrap) {
                    icWrap.classList.remove('bg-success', 'text-white');
                    icWrap.classList.add('bg-secondary', 'bg-opacity-25', 'text-secondary');
                }
            });
        }
    })
    .catch(err => console.error('Lỗi đánh dấu đã đọc thông báo:', err));
}

// 3. HÀM PHÂN CHIA TIỀN TỆ TRỰC QUAN (LIVE CURRENCY PREVIEW)
// Chỉ đăng ký hàm mặc định nếu trang hiện tại chưa tự định nghĩa hàm riêng
if (typeof window.capNhatTienPreview !== 'function') {
    window.capNhatTienPreview = function (input, previewId) {
        const previewEl = document.getElementById(previewId);
        if (!previewEl) return;

        let giaTri = (input.value || '').toString().replace(/[^0-9]/g, '');
        if (!giaTri || parseInt(giaTri, 10) <= 0) {
            previewEl.innerHTML = '<span class="text-muted">Liên hệ báo giá</span>';
            return;
        }

        let formatted = new Intl.NumberFormat('vi-VN').format(parseInt(giaTri, 10)) + ' đ';
        previewEl.innerHTML = `<span class="currency-preview-badge"><i class="bi bi-cash-stack me-1"></i>${formatted}</span>`;
    };
}

// 4. HÀM THÊM VÀO GIỎ HÀNG QUA AJAX (CHỈ DÀNH CHO NGƯỜI MUA)
function themVaoGio(maSanPham, soLuong = 1, giaDeNghi = null) {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const formData = new FormData();
    formData.append('csrf_token', token);
    formData.append('ma_san_pham', maSanPham);
    formData.append('so_luong', soLuong);
    formData.append('ajax', '1');
    if (giaDeNghi !== null) formData.append('gia_de_nghi', giaDeNghi);

    fetch('index.php?trang=them_gio_hang&ajax=1', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(res => {
        if (!res.ok) {
            throw new Error('HTTP ' + res.status);
        }
        return res.json();
    })
    .then(data => {
        if (data.thanh_cong) {
            hienThiToast('success', 'Giỏ hàng', data.thong_bao || 'Đã thêm nông sản vào giỏ hàng thành công.');
            // Cập nhật số lượng món đang có trên biểu tượng giỏ hàng
            const badge = document.getElementById('headerCartCount');
            if (badge && data.so_luong_gio !== undefined) {
                badge.textContent = data.so_luong_gio;
                badge.style.display = data.so_luong_gio > 0 ? 'inline-block' : 'none';
            }
        } else {
            hienThiToast('error', 'Giỏ hàng', data.thong_bao || 'Không thể thêm vào giỏ hàng.');
        }
    })
    .catch(err => {
        console.error('Lỗi thêm giỏ hàng:', err);
        hienThiToast('error', 'Lỗi kết nối', 'Không thể kết nối đến máy chủ. Vui lòng kiểm tra lại mạng hoặc đăng nhập lại.');
    });
}

// 6. CHỨC NĂNG ẨN / HIỆN MẬT KHẨU TOÀN HỆ THỐNG
function toggleHienMatKhau(idInput, nutBam) {
    const oNhap = document.getElementById(idInput);
    if (!oNhap) return;
    const icon = nutBam ? nutBam.querySelector('i') : null;
    if (oNhap.type === 'password') {
        oNhap.type = 'text';
        if (icon) {
            icon.className = 'bi bi-eye-slash fs-5';
        }
    } else {
        oNhap.type = 'password';
        if (icon) {
            icon.className = 'bi bi-eye fs-5';
        }
    }
}

// 7. HÀM ĐO ĐỘ MẠNH MẬT KHẨU (0 - 100%) CHUẨN NGUYÊN TẮC BẢO MẬT
function kiemTraDoManhMatKhau(matKhau) {
    const bar = document.getElementById('pwStrengthBar');
    const label = document.getElementById('pwStrengthLabel');
    const statusText = document.getElementById('pwStrengthStatus');
    const badgeLen = document.getElementById('ruleLen');
    const badgeUpper = document.getElementById('ruleUpper');
    const badgeLower = document.getElementById('ruleLower');
    const badgeCase = document.getElementById('ruleCase');
    const badgeNum = document.getElementById('ruleNum');
    const badgeSpecial = document.getElementById('ruleSpecial');

    if (!bar) return;

    const tatCaBadge = [badgeLen, badgeUpper, badgeLower, badgeCase, badgeNum, badgeSpecial];

    if (!matKhau || matKhau.length === 0) {
        bar.style.width = '0%';
        bar.style.backgroundColor = '#e2e8f0';
        if (label) label.innerHTML = 'Độ mạnh: <span class="text-muted fw-bold">0%</span>';
        if (statusText) {
            statusText.textContent = 'Chưa nhập';
            statusText.style.color = '#64748b';
        }
        tatCaBadge.forEach(function (el) { if (el) el.classList.remove('passed'); });
        return;
    }

    const isLen = matKhau.length >= 8;
    const isUpper = /[A-Z]/.test(matKhau);
    const isLower = /[a-z]/.test(matKhau);
    const isCase = isUpper && isLower;
    const isNum = /[0-9]/.test(matKhau);
    const isSpecial = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(matKhau) || /[\W_]/.test(matKhau);

    if (badgeLen) badgeLen.classList.toggle('passed', isLen);
    if (badgeUpper) badgeUpper.classList.toggle('passed', isUpper);
    if (badgeLower) badgeLower.classList.toggle('passed', isLower);
    if (badgeCase) badgeCase.classList.toggle('passed', isCase);
    if (badgeNum) badgeNum.classList.toggle('passed', isNum);
    if (badgeSpecial) badgeSpecial.classList.toggle('passed', isSpecial);

    let score = 0;
    if (isLen) score += 20;
    if (isUpper) score += 20;
    if (isLower) score += 20;
    if (isNum) score += 20;
    if (isSpecial) score += 20;

    bar.style.width = score + '%';

    let mau = '#dc2626'; // Đỏ
    let text = 'Còn yếu';
    if (score >= 40 && score < 80) {
        mau = '#d97706'; // Vàng cam
        text = 'Tạm ổn';
    } else if (score === 80) {
        mau = '#0284c7'; // Xanh dương
        text = 'Khá mạnh';
    } else if (score === 100) {
        mau = '#15803d'; // Xanh lá
        text = 'An toàn';
    }

    if (!isLen || !isSpecial) {
        if (score >= 80) {
            mau = '#d97706';
            text = !isLen ? 'Cần đủ 8 ký tự' : 'Thiếu ký tự đặc biệt';
        }
    }

    bar.style.backgroundColor = mau;
    if (label) {
        label.innerHTML = `Độ mạnh: <strong style="color: ${mau};">${score}% — ${text}</strong>`;
    }
    if (statusText) {
        statusText.textContent = text;
        statusText.style.color = mau;
    }
}

// 8. KIỂM TRA TRÙNG KHỚP XÁC NHẬN MẬT KHẨU
function kiemTraKhopMatKhau() {
    const pw = document.getElementById('mat_khau') || document.getElementById('mat_khau_moi');
    const confirm = document.getElementById('xac_nhan_mat_khau');
    const msg = document.getElementById('confirmPasswordMatchMsg');

    if (!pw || !confirm || !msg) return;

    if (!confirm.value) {
        msg.innerHTML = '';
        return;
    }

    if (pw.value === confirm.value) {
        msg.innerHTML = '<span class="text-success small fw-bold"><i class="bi bi-check-circle-fill me-1"></i> Mật khẩu trùng khớp chính xác</span>';
    } else {
        msg.innerHTML = '<span class="text-danger small fw-bold"><i class="bi bi-x-circle-fill me-1"></i> Mật khẩu xác nhận chưa trùng khớp</span>';
    }
}

// 9. KÉO THẢ & CUỘN MƯỢT MÀ DÃY DANH MỤC (DRAG-TO-SCROLL & NAVIGATION)
document.addEventListener('DOMContentLoaded', function () {
    const catRow = document.getElementById('nhCategoriesRow');
    if (!catRow) return;

    const btnLeft = document.getElementById('btnCatScrollLeft');
    const btnRight = document.getElementById('btnCatScrollRight');

    // Cập nhật trạng thái hiển thị 2 nút mũi tên trượt trái / phải
    function capNhatNutCuon() {
        if (!btnLeft || !btnRight) return;
        const maxScroll = catRow.scrollWidth - catRow.clientWidth;
        if (maxScroll <= 5) {
            btnLeft.classList.add('d-none-nav');
            btnRight.classList.add('d-none-nav');
            return;
        }
        if (catRow.scrollLeft <= 5) {
            btnLeft.classList.add('d-none-nav');
        } else {
            btnLeft.classList.remove('d-none-nav');
        }

        if (catRow.scrollLeft >= maxScroll - 5) {
            btnRight.classList.add('d-none-nav');
        } else {
            btnRight.classList.remove('d-none-nav');
        }
    }

    // Bấm nút mũi tên trượt trái / phải
    if (btnLeft) {
        btnLeft.addEventListener('click', function (e) {
            e.preventDefault();
            catRow.scrollBy({ left: -220, behavior: 'smooth' });
        });
    }

    if (btnRight) {
        btnRight.addEventListener('click', function (e) {
            e.preventDefault();
            catRow.scrollBy({ left: 220, behavior: 'smooth' });
        });
    }

    catRow.addEventListener('scroll', capNhatNutCuon, { passive: true });
    window.addEventListener('resize', capNhatNutCuon, { passive: true });
    setTimeout(capNhatNutCuon, 150);

    // Kéo trượt bằng chuột (Mouse Drag-to-Scroll)
    let isDown = false;
    let startX = 0;
    let scrollLeft = 0;
    let isDragging = false;

    catRow.addEventListener('mousedown', function (e) {
        isDown = true;
        isDragging = false;
        catRow.classList.add('is-dragging');
        startX = e.pageX - catRow.offsetLeft;
        scrollLeft = catRow.scrollLeft;
    });

    catRow.addEventListener('mouseleave', function () {
        if (!isDown) return;
        isDown = false;
        catRow.classList.remove('is-dragging');
    });

    catRow.addEventListener('mouseup', function () {
        if (!isDown) return;
        isDown = false;
        catRow.classList.remove('is-dragging');
    });

    catRow.addEventListener('mousemove', function (e) {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - catRow.offsetLeft;
        const walk = (x - startX) * 1.5; // Hệ số kéo trượt theo tay chuột
        if (Math.abs(walk) > 5) {
            isDragging = true;
        }
        catRow.scrollLeft = scrollLeft - walk;
    });

    // Ngăn chặn chuyển trang nếu người dùng đang thao tác kéo (drag)
    catRow.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function (e) {
            if (isDragging) {
                e.preventDefault();
                e.stopImmediatePropagation();
            }
        });
    });

    // Hỗ trợ cuộn ngang bằng con lăn chuột (Mouse wheel to horizontal scroll)
    catRow.addEventListener('wheel', function (e) {
        if (Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
            e.preventDefault();
            catRow.scrollLeft += e.deltaY;
        }
    }, { passive: false });
});

// TỰ ĐỘNG GHI NHỚ & KHÔI PHỤC VỊ TRÍ CUỘN CHUỘT KHI SUBMIT FORM (TRÁNH BỊ VĂNG LÊN ĐẦU TRANG)
(function khoiPhucCuonTrangTuDong() {
    // Lưu tọa độ trước khi form submit reload trang
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form || form.target === '_blank' || form.hasAttribute('data-no-scroll')) return;
        try {
            sessionStorage.setItem('nh_last_scroll_pos', window.scrollY.toString());
            sessionStorage.setItem('nh_last_scroll_path', window.location.pathname + window.location.search);
            sessionStorage.setItem('nh_last_scroll_time', Date.now().toString());
        } catch (err) {}
    });

    // Khôi phục lại tọa độ khi trang tải xong
    document.addEventListener('DOMContentLoaded', function () {
        try {
            var savedPos = sessionStorage.getItem('nh_last_scroll_pos');
            var savedPath = sessionStorage.getItem('nh_last_scroll_path');
            var savedTime = sessionStorage.getItem('nh_last_scroll_time');

            // Chỉ khôi phục nếu hành động vừa diễn ra trong vòng 12 giây
            if (savedPos && savedTime && (Date.now() - parseInt(savedTime, 10)) < 12000) {
                var currentPath = window.location.pathname + window.location.search;
                if (savedPath === currentPath || document.querySelector('.alert, .nh-toast, #nhToastContainer') || (savedPath && currentPath && (savedPath.includes('admin_tong_quan') || savedPath.includes('nong_ho_san_pham')))) {
                    var y = parseFloat(savedPos);
                    if (!isNaN(y) && y > 80) {
                        window.scrollTo({ top: y, behavior: 'instant' });
                    }
                }
            }
            sessionStorage.removeItem('nh_last_scroll_pos');
            sessionStorage.removeItem('nh_last_scroll_path');
            sessionStorage.removeItem('nh_last_scroll_time');
        } catch (err) {}
    });
})();

// ==============================================================================
// NÚT CUỘN LÊN ĐẦU TRANG THÔNG MINH (BACK TO TOP) & CHẠM LOGO ĐỂ LÊN ĐẦU TRANG
// ==============================================================================
document.addEventListener('DOMContentLoaded', function () {
    var btnBackToTop = document.getElementById('nhBtnBackToTop');
    
    if (btnBackToTop) {
        var isScrolling = false;
        var kiemTraCuon = function () {
            var scrollY = window.pageYOffset || document.documentElement.scrollTop || 0;
            if (scrollY > 280) {
                btnBackToTop.classList.add('nh-show');
            } else {
                btnBackToTop.classList.remove('nh-show');
            }
            isScrolling = false;
        };

        window.addEventListener('scroll', function () {
            if (!isScrolling) {
                window.requestAnimationFrame(kiemTraCuon);
                isScrolling = true;
            }
        }, { passive: true });

        // Chạy kiểm tra 1 lần ban đầu
        kiemTraCuon();

        btnBackToTop.addEventListener('click', function (e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // Tiện ích phụ: Khi đang ở trang chủ, nếu bấm vào Logo thì cuộn mượt lên đầu thay vì tải lại trang
    var logoLink = document.querySelector('header.nh-header a[href="index.php"]');
    if (logoLink) {
        logoLink.addEventListener('click', function (e) {
            var currentSearch = window.location.search;
            var isTrangChu = !currentSearch || currentSearch === '?trang=trang_chu' || currentSearch === '';
            var scrollY = window.pageYOffset || document.documentElement.scrollTop || 0;

            if (isTrangChu && scrollY > 150) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }
        });
    }
});
// Xử lý danh sách chọn (dropdown) tùy biến cho các form và bộ lọc
const cacHamDongBoSelect = {};

function dongBoCustomSelect(selectId) {
    if (typeof cacHamDongBoSelect[selectId] === 'function') {
        cacHamDongBoSelect[selectId]();
    }
}

function nhBoDauTiengViet(str) {
    return (str || '')
        .toString()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/đ/g, 'd')
        .replace(/Đ/g, 'D')
        .toLowerCase()
        .trim();
}

function khoiTaoCustomSelectChoForm(selectId, options = {}) {
    const select = document.getElementById(selectId);
    if (!select) return;

    // Ẩn select gốc an toàn cho form POST & validation
    select.style.position = 'absolute';
    select.style.opacity = '0';
    select.style.pointerEvents = 'none';
    select.style.height = '1px';
    select.style.width = '1px';
    select.style.overflow = 'hidden';

    // Tạo wrapper nếu chưa có
    let wrapper = select.nextElementSibling;
    if (!wrapper || !wrapper.classList.contains('nh-form-select-wrapper')) {
        wrapper = document.createElement('div');
        wrapper.className = 'nh-form-select-wrapper';
        wrapper.id = 'wrapper_' + selectId;
        select.parentNode.insertBefore(wrapper, select.nextSibling);
    }

    const isFilterPill = select.classList.contains('nh-filter-select') || select.classList.contains('rounded-pill');

    function capNhatGiaoDien() {
        let selectedOpt = select.options[select.selectedIndex];
        if (!selectedOpt && select.options.length > 0) {
            selectedOpt = select.options[0];
        }
        const selectedVal = selectedOpt ? selectedOpt.value : '';
        const selectedText = selectedOpt ? selectedOpt.textContent.trim() : '';
        const isDisabled = !!select.disabled;
        const isSearchable = !isDisabled && (
            options.searchable === true ||
            select.dataset.searchable === 'true' ||
            select.options.length > 12
        );

        // Đánh dấu trạng thái đang lọc giá trị cụ thể (viền xanh lá)
        const isValActive = (!isDisabled && selectedVal !== '' && selectedVal !== '0');

        let itemsHtml = '';
        for (let i = 0; i < select.options.length; i++) {
            const opt = select.options[i];
            const val = opt.value;
            const text = opt.textContent.trim();
            const isSelected = (val === selectedVal);
            const isSpecial = (val === '-1'); // Thêm danh mục mới

            // TUYỆT ĐỐI KHÔNG CHÈN ICON: CHỈ TEXT + DẤU TÍCH XANH KHI ĐƯỢC CHỌN
            itemsHtml += `
                <div class="nh-form-select-item ${isSelected ? 'active' : ''} ${isSpecial ? 'is-special' : ''}" 
                     data-value="${val.replace(/"/g, '&quot;')}" 
                     data-search="${nhBoDauTiengViet(text).replace(/"/g, '&quot;')}"
                     role="option" 
                     aria-selected="${isSelected ? 'true' : 'false'}">
                    <span class="nh-custom-select-text">${text}</span>
                    ${isSelected ? '<i class="bi bi-check2 nh-form-select-check"></i>' : ''}
                </div>
            `;
        }

        const searchPlaceholder = options.searchPlaceholder || select.dataset.searchPlaceholder || 'Gõ để tìm nhanh...';
        const searchBoxHtml = isSearchable ? `
            <div class="nh-form-select-search-wrap">
                <i class="bi bi-search nh-form-select-search-icon" aria-hidden="true"></i>
                <input type="text" class="nh-form-select-search" placeholder="${searchPlaceholder}" autocomplete="off" aria-label="${searchPlaceholder}">
            </div>
        ` : '';

        wrapper.innerHTML = `
            <button type="button" class="nh-form-select-trigger ${isFilterPill ? 'is-filter-pill' : ''} ${isValActive ? 'is-active-val' : ''}" ${isDisabled ? 'disabled aria-disabled="true"' : ''} aria-haspopup="listbox" aria-expanded="false">
                <span class="nh-custom-select-text">${selectedText || '-- Chọn --'}</span>
                <i class="bi bi-chevron-down nh-custom-select-arrow"></i>
            </button>
            <div class="nh-form-select-menu" role="listbox">
                ${searchBoxHtml}
                <div class="nh-form-select-list">
                    ${itemsHtml}
                    <div class="nh-form-select-empty d-none">Không tìm thấy kết quả phù hợp</div>
                </div>
            </div>
        `;

        const btnTrigger = wrapper.querySelector('.nh-form-select-trigger');
        const menu = wrapper.querySelector('.nh-form-select-menu');
        const searchInput = wrapper.querySelector('.nh-form-select-search');
        const emptyMsg = wrapper.querySelector('.nh-form-select-empty');

        if (searchInput) {
            searchInput.addEventListener('click', function (e) {
                e.stopPropagation();
            });
            searchInput.addEventListener('input', function () {
                const kw = nhBoDauTiengViet(this.value);
                let visibleCount = 0;
                wrapper.querySelectorAll('.nh-form-select-item').forEach(function (it) {
                    const hay = it.getAttribute('data-search') || '';
                    const match = (!kw || hay.indexOf(kw) !== -1);
                    it.classList.toggle('d-none', !match);
                    if (match) visibleCount++;
                });
                if (emptyMsg) {
                    emptyMsg.classList.toggle('d-none', visibleCount > 0);
                }
            });
        }

        btnTrigger.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (isDisabled) return;
            const dangMo = menu.classList.contains('is-open');
            dongTatCaCustomSelect();
            if (!dangMo) {
                if (searchInput) {
                    searchInput.value = '';
                    wrapper.querySelectorAll('.nh-form-select-item').forEach(it => it.classList.remove('d-none'));
                    if (emptyMsg) emptyMsg.classList.add('d-none');
                }
                menu.classList.add('is-open');
                wrapper.classList.add('is-open');
                btnTrigger.setAttribute('aria-expanded', 'true');

                // Tự động kiểm tra viền màn hình hoặc container cha tránh bị tràn góc phải
                menu.style.left = '0';
                menu.style.right = 'auto';
                const rect = menu.getBoundingClientRect();
                const parentBox = wrapper.closest('.card, .bg-white, form, .container, .container-fluid');
                const maxRight = parentBox ? Math.min(window.innerWidth - 12, parentBox.getBoundingClientRect().right - 8) : (window.innerWidth - 12);
                if (rect.right > maxRight) {
                    menu.style.left = 'auto';
                    menu.style.right = '0';
                }

                if (searchInput && window.matchMedia && window.matchMedia('(pointer: fine)').matches) {
                    setTimeout(() => searchInput.focus(), 20);
                }
            }
        });

        const items = wrapper.querySelectorAll('.nh-form-select-item');
        items.forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const val = this.getAttribute('data-value');
                select.value = val;
                
                // Gọi handler đặc thù theo từng ô nếu có
                if (typeof window.xuLyDoiDanhMuc === 'function' && selectId === 'ma_danh_muc') {
                    window.xuLyDoiDanhMuc(select);
                } else if (typeof window.chuyenTinhTrang === 'function' && selectId === 'tinh_trang') {
                    window.chuyenTinhTrang(val);
                }

                // Kích hoạt sự kiện onchange của select gốc (nếu là form lọc thì tự động submit)
                if (typeof select.onchange === 'function') {
                    select.onchange();
                } else {
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                }

                capNhatGiaoDien();
                dongTatCaCustomSelect();
            });
        });
    }

    if (!select.dataset.nhSelectBound) {
        select.dataset.nhSelectBound = '1';
        select.addEventListener('invalid', function(e) {
            e.preventDefault();
            const trigger = wrapper.querySelector('.nh-form-select-trigger');
            if (trigger) {
                trigger.style.borderColor = '#ef4444';
                trigger.focus();
            }
        });
        select.addEventListener('change', function() {
            const trigger = wrapper.querySelector('.nh-form-select-trigger');
            if (trigger && select.value) {
                trigger.style.borderColor = '';
            }
        });
    }

    cacHamDongBoSelect[selectId] = capNhatGiaoDien;
    capNhatGiaoDien();
}

function dongTatCaCustomSelect() {
    document.querySelectorAll('.nh-form-select-menu.is-open').forEach(menu => {
        menu.classList.remove('is-open');
        const wrapper = menu.closest('.nh-form-select-wrapper');
        if (wrapper) wrapper.classList.remove('is-open');
        const trigger = wrapper ? wrapper.querySelector('.nh-form-select-trigger') : null;
        if (trigger) trigger.setAttribute('aria-expanded', 'false');
    });
}

/**
 * Liên kết Tỉnh/TP -> Phường/Xã theo dữ liệu 34 tỉnh thành mới (assets/data/dvhc_34_tinh_xa.json)
 */
function taiDuLieuDiaGioi34(jsonUrl) {
    if (!window.__nhDvhc34Promise) {
        window.__nhDvhc34Promise = fetch(jsonUrl || 'assets/data/dvhc_34_tinh_xa.json', { cache: 'force-cache' })
            .then(function (res) {
                if (!res.ok) throw new Error('Không tải được danh mục xã/phường');
                return res.json();
            })
            .catch(function (err) {
                console.warn('Lỗi tải danh mục hành chính:', err);
                return {};
            });
    }
    return window.__nhDvhc34Promise;
}

function khoiTaoDiaChiLienKet(config) {
    const tinhEl = document.getElementById(config.tinhId);
    const xaEl = document.getElementById(config.phuongXaId);
    if (!tinhEl || !xaEl) return;

    const initialTinh = (config.initialTinh !== undefined ? config.initialTinh : tinhEl.value) || '';
    const initialXa = (config.initialPhuongXa !== undefined ? config.initialPhuongXa : xaEl.value) || '';
    const placeholderChuaChonTinh = config.placeholderChuaChonTinh || 'Chọn Tỉnh/TP trước';
    const placeholderChonXa = config.placeholderChonXa || 'Chọn Phường/Xã';

    // Khởi tạo custom select cho cả 2 ô trước
    khoiTaoCustomSelectChoForm(config.tinhId, {
        searchable: true,
        searchPlaceholder: 'Tìm Tỉnh/TP...'
    });
    khoiTaoCustomSelectChoForm(config.phuongXaId, {
        searchable: true,
        searchPlaceholder: 'Tìm Phường/Xã...'
    });

    function napDanhSachXa(duLieu, tenTinh, giaTriChon) {
        const tinhTrim = (tenTinh || '').trim();
        xaEl.innerHTML = '';

        if (!tinhTrim) {
            const optEmpty = document.createElement('option');
            optEmpty.value = '';
            optEmpty.textContent = placeholderChuaChonTinh;
            xaEl.appendChild(optEmpty);
            xaEl.disabled = true;
            dongBoCustomSelect(config.phuongXaId);
            return;
        }

        const dsXa = Array.isArray(duLieu[tinhTrim]) ? duLieu[tinhTrim] : [];
        xaEl.disabled = false;

        const optDefault = document.createElement('option');
        optDefault.value = '';
        optDefault.textContent = placeholderChonXa;
        xaEl.appendChild(optDefault);

        const valTarget = (giaTriChon || '').trim();
        if (valTarget && dsXa.indexOf(valTarget) === -1) {
            const optLegacy = document.createElement('option');
            optLegacy.value = valTarget;
            optLegacy.textContent = valTarget + ' (Hiện tại)';
            optLegacy.selected = true;
            xaEl.appendChild(optLegacy);
        }

        dsXa.forEach(function (tenXa) {
            const opt = document.createElement('option');
            opt.value = tenXa;
            opt.textContent = tenXa;
            if (valTarget && tenXa === valTarget) {
                opt.selected = true;
            }
            xaEl.appendChild(opt);
        });

        dongBoCustomSelect(config.phuongXaId);
    }

    taiDuLieuDiaGioi34(config.jsonUrl).then(function (duLieu) {
        if (initialTinh && !tinhEl.value) {
            tinhEl.value = initialTinh;
            dongBoCustomSelect(config.tinhId);
        }
        napDanhSachXa(duLieu, tinhEl.value || initialTinh, initialXa);

        if (!tinhEl.dataset.nhDiaChiBound) {
            tinhEl.dataset.nhDiaChiBound = '1';
            tinhEl.addEventListener('change', function () {
                napDanhSachXa(duLieu, tinhEl.value, '');
                if (typeof config.onChange === 'function') {
                    config.onChange(tinhEl.value, xaEl.value);
                }
            });
            xaEl.addEventListener('change', function () {
                if (typeof config.onChange === 'function') {
                    config.onChange(tinhEl.value, xaEl.value);
                }
            });
        }
    });
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('.nh-form-select-wrapper')) {
        dongTatCaCustomSelect();
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        dongTatCaCustomSelect();
    }
});

// Hiện lại thông báo đã lưu tạm trong sessionStorage sau khi chuyển trang
document.addEventListener('DOMContentLoaded', function () {
    try {
        const pendingToast = sessionStorage.getItem('nh_pending_toast');
        if (pendingToast) {
            sessionStorage.removeItem('nh_pending_toast');
            const toastData = JSON.parse(pendingToast);
            if (toastData && typeof hienThiToast === 'function') {
                hienThiToast(toastData.loai || 'info', toastData.tieu_de || 'Thông báo', toastData.noi_dung || '');
            }
        }
    } catch (e) {}
});
