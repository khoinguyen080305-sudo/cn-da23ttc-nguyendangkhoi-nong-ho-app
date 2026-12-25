<?php
// views/admin/doi_mat_khau.php
// Trang Đổi Mật Khẩu cho Quản Trị Viên — đồng nhất giao diện bảo mật với Nông Hộ & Người Mua

$loiMatKhau = $loiMatKhau ?? '';
$dsChoDuyet = $dsChoDuyet ?? [];
$dsNguoiDung = $dsNguoiDung ?? [];
$dsDanhMuc = $dsDanhMuc ?? [];

require_once __DIR__ . '/../layouts/header.php';
$nguoiDung = nguoi_dung_hien_tai();
?>

<div class="container py-4">
    <!-- TIÊU ĐỀ TÀI KHOẢN & ĐIỀU HƯỚNG QUẢN TRỊ -->
    <div class="row justify-content-center mb-4">
        <div class="col-12 col-xl-10">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 pb-3 border-bottom">
                <div>
                    <h1 class="h4 fw-bold mb-1" style="letter-spacing: -0.3px;">
                        <?= htmlspecialchars($nguoiDung['ho_ten']) ?>
                    </h1>
                    <div class="text-muted small d-flex flex-wrap align-items-center gap-2">
                        <a href="tel:<?= htmlspecialchars($nguoiDung['sdt']) ?>" class="text-decoration-none text-muted" title="Số điện thoại tài khoản">
                            <i class="bi bi-telephone-fill me-1" style="font-size: 0.72rem;"></i><?= htmlspecialchars($nguoiDung['sdt']) ?>
                        </a>
                        <span>•</span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle fw-medium">Quản trị viên</span>
                    </div>
                </div>

                <!-- THANH CHUYỂN TRANG QUẢN TRỊ (DESKTOP/TABLET) -->
                <nav class="nh-admin-tabs d-none d-md-inline-flex align-self-start" aria-label="Phân khu quản trị">
                    <a href="index.php?trang=admin_tong_quan&amp;muc=duyet_tai_khoan" class="nh-admin-tab">
                        <i class="bi bi-person-check"></i>
                        <span>Duyệt tài khoản</span>
                        <?php if (!empty($dsChoDuyet)): ?>
                            <span class="nh-admin-tab-badge is-pending"><?= count($dsChoDuyet) ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="index.php?trang=admin_tong_quan&amp;muc=thanh_vien" class="nh-admin-tab">
                        <i class="bi bi-people"></i>
                        <span>Quản lý tài khoản</span>
                        <span class="nh-admin-tab-badge is-muted"><?= count($dsNguoiDung) ?></span>
                    </a>
                    <a href="index.php?trang=admin_tong_quan&amp;muc=danh_muc" class="nh-admin-tab">
                        <i class="bi bi-grid"></i>
                        <span>Danh mục</span>
                        <span class="nh-admin-tab-badge is-muted"><?= count($dsDanhMuc) ?></span>
                    </a>
                </nav>

                <!-- NÚT QUAY LẠI NHANH TRÊN MOBILE -->
                <a href="index.php?trang=admin_tong_quan&amp;muc=duyet_tai_khoan"
                    class="btn btn-sm btn-outline-success rounded-pill fw-semibold d-inline-flex d-md-none align-items-center gap-1.5 align-self-start px-3"
                    style="min-height: 38px;">
                    <i class="bi bi-arrow-left"></i>
                    <span>Về bảng quản trị</span>
                </a>
            </div>
        </div>
    </div>

    <!-- KHỐI ĐỔI MẬT KHẨU ĐỒNG NHẤT GIAO DIỆN HỒ SƠ NÔNG HỘ & NGƯỜI MUA -->
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8 col-xl-7">
            <div class="u095-surface p-3 p-md-4">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <span class="fw-bold text-dark fs-6 d-inline-flex align-items-center gap-2">
                        <i class="bi bi-shield-lock text-success"></i>
                        <span>Bảo mật tài khoản</span>
                    </span>
                    <span class="badge bg-success-subtle text-success border border-success-subtle fw-medium" style="font-size: 0.85rem;">
                        Đổi mật khẩu
                    </span>
                </div>

                <!-- SỐ ĐIỆN THOẠI TÀI KHOẢN -->
                <div class="mb-3">
                    <label for="admin_sdt_hien_thi" class="form-label small fw-bold text-dark mb-1 d-flex align-items-center justify-content-between">
                        <span>Số điện thoại đăng nhập</span>
                        <span class="text-muted fw-normal" style="font-size: 0.85rem;"><i class="bi bi-lock-fill me-1"></i>Cố định</span>
                    </label>
                    <input type="text" id="admin_sdt_hien_thi"
                        class="form-control bg-light text-muted fw-bold nh-profile-field px-3 py-2"
                        value="<?= htmlspecialchars($nguoiDung['sdt']) ?>" readonly>
                </div>

                <?php if (!empty($loiMatKhau)): ?>
                    <div class="alert alert-danger py-2 px-3 rounded-3 small mb-3 text-center" role="alert">
                        <?= htmlspecialchars($loiMatKhau) ?>
                    </div>
                <?php endif; ?>

                <form action="index.php?trang=admin_doi_mat_khau" method="POST">
                    <?= the_csrf_input() ?>
                    <div class="row g-2.5">
                        <div class="col-12">
                            <label for="mat_khau_cu" class="form-label small fw-bold text-dark mb-1">
                                Mật khẩu hiện tại <span class="text-danger">*</span>
                            </label>
                            <div class="nh-pw-wrap">
                                <input type="password" class="form-control nh-profile-field px-3 py-2" id="mat_khau_cu"
                                    name="mat_khau_cu" placeholder="Nhập mật khẩu đang dùng" autocomplete="current-password" required>
                                <button type="button" class="nh-pw-toggle" onclick="batTatMatKhauAdmin('mat_khau_cu', this)"
                                    aria-label="Hiện hoặc ẩn mật khẩu hiện tại">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label for="mat_khau_moi" class="form-label small fw-bold text-dark mb-1">
                                Mật khẩu mới <span class="text-danger">*</span>
                            </label>
                            <div class="nh-pw-wrap">
                                <input type="password" class="form-control nh-profile-field px-3 py-2" id="mat_khau_moi"
                                    name="mat_khau_moi" minlength="8" placeholder="Từ 8 ký tự, có ký tự đặc biệt"
                                    autocomplete="new-password" required
                                    oninput="kiemTraDoManhMatKhau(this.value); kiemTraKhopMatKhau();">
                                <button type="button" class="nh-pw-toggle" onclick="batTatMatKhauAdmin('mat_khau_moi', this)"
                                    aria-label="Hiện hoặc ẩn mật khẩu mới">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label for="xac_nhan_mat_khau" class="form-label small fw-bold text-dark mb-1">
                                Xác nhận mật khẩu <span class="text-danger">*</span>
                            </label>
                            <div class="nh-pw-wrap">
                                <input type="password" class="form-control nh-profile-field px-3 py-2" id="xac_nhan_mat_khau"
                                    name="xac_nhan_mat_khau" minlength="8" placeholder="Nhập lại mật khẩu mới"
                                    autocomplete="new-password" required
                                    oninput="kiemTraKhopMatKhau();">
                                <button type="button" class="nh-pw-toggle" onclick="batTatMatKhauAdmin('xac_nhan_mat_khau', this)"
                                    aria-label="Hiện hoặc ẩn xác nhận mật khẩu">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="confirmPasswordMatchMsg" class="mt-1.5"></div>

                    <div class="nh-password-meter-wrap mt-2 mb-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <span id="pwStrengthLabel" class="text-dark fw-semibold" style="font-size: 0.85rem;">Độ mạnh mật khẩu</span>
                            <span id="pwStrengthStatus" class="fw-bold" style="font-size: 0.85rem; color: #64748b;">Chưa nhập</span>
                        </div>
                        <div class="nh-password-track">
                            <div id="pwStrengthBar" class="nh-password-bar"></div>
                        </div>
                        <div class="nh-pw-dots-list">
                            <span id="ruleLen" class="nh-pw-dot-item"><span class="nh-pw-dot"></span>8+ ký tự</span>
                            <span id="ruleUpper" class="nh-pw-dot-item"><span class="nh-pw-dot"></span>Chữ hoa</span>
                            <span id="ruleLower" class="nh-pw-dot-item"><span class="nh-pw-dot"></span>Chữ thường</span>
                            <span id="ruleNum" class="nh-pw-dot-item"><span class="nh-pw-dot"></span>Số</span>
                            <span id="ruleSpecial" class="nh-pw-dot-item"><span class="nh-pw-dot"></span>Ký tự @#$</span>
                        </div>
                    </div>

                    <div class="pt-3 mt-4 border-top d-flex flex-column-reverse flex-sm-row align-items-stretch align-items-sm-center justify-content-between gap-2">
                        <a href="index.php?trang=dang_xuat" class="nh-btn-logout-compact justify-content-center" style="min-height: 38px;">
                            <i class="bi bi-box-arrow-right"></i>Đăng xuất
                        </a>
                        <button type="submit" class="btn btn-clean px-4 py-2 fw-bold nh-profile-field">
                            Cập Nhật Mật Khẩu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    window.batTatMatKhauAdmin = function (inputId, btn) {
        var input = document.getElementById(inputId);
        if (!input || !btn) return;
        var icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            if (icon) { icon.className = 'bi bi-eye-slash'; }
        } else {
            input.type = 'password';
            if (icon) { icon.className = 'bi bi-eye'; }
        }
    };
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
