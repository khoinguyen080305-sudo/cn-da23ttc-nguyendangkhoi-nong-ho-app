<?php
// views/admin/tong_quan.php
// Bảng Điều Khiển Quản Trị chia 3 trang chuyên biệt:
// 1. duyet_tai_khoan (Duyệt tài khoản nông hộ)
// 2. thanh_vien (Quản lý toàn bộ tài khoản)
// 3. danh_muc (Quản lý danh mục nông sản)
$dsNguoiDung = $dsNguoiDung ?? [];
$dsDanhMuc = $dsDanhMuc ?? [];
$dsChoDuyet = $dsChoDuyet ?? [];
$mucHienTai = $mucHienTai ?? 'duyet_tai_khoan';

$tieuDeMuc = [
    'duyet_tai_khoan' => 'Duyệt Tài Khoản',
    'thanh_vien'      => 'Quản Lý Tài Khoản',
    'danh_muc'        => 'Danh Mục Nông Sản',
];
$nhanMuc = $tieuDeMuc[$mucHienTai] ?? $tieuDeMuc['duyet_tai_khoan'];

require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid px-lg-4 py-2 nh-admin-shell">
    <!-- TIÊU ĐỀ DUY NHẤT & THANH CHUYỂN TRANG QUẢN TRỊ (DESKTOP/TABLET) -->
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-2.5 mb-3">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <h1 class="h4 nh-admin-page-title mb-0"><?= htmlspecialchars($nhanMuc) ?></h1>
            <?php if ($mucHienTai === 'duyet_tai_khoan'): ?>
                <span class="badge <?= !empty($dsChoDuyet) ? 'bg-warning text-dark border border-warning-subtle' : 'bg-success-subtle text-success border border-success-subtle' ?> rounded-pill fs-6 px-2.5 py-1">
                    <?= count($dsChoDuyet) ?> chờ duyệt
                </span>
            <?php elseif ($mucHienTai === 'thanh_vien'): ?>
                <span id="adminTotalAccountsBadge" class="badge bg-success-subtle text-success border border-success-subtle rounded-pill fs-6 px-2.5 py-1">
                    <?= count($dsNguoiDung) ?> tài khoản
                </span>
            <?php else: ?>
                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill fs-6 px-2.5 py-1">
                    <?= count($dsDanhMuc) ?> danh mục
                </span>
            <?php endif; ?>
        </div>

        <!-- THANH CHUYỂN 3 PHẦN TRÊN DESKTOP / TABLET (MOBILE DÙNG THANH 3 NÚT BÊN DƯỚI) -->
        <nav class="nh-admin-tabs d-none d-md-inline-flex align-self-start align-self-lg-auto" aria-label="Phân khu quản trị">
            <a href="index.php?trang=admin_tong_quan&amp;muc=duyet_tai_khoan"
                class="nh-admin-tab <?= $mucHienTai === 'duyet_tai_khoan' ? 'is-active' : '' ?>">
                <i class="bi bi-person-check"></i>
                <span>Duyệt tài khoản</span>
                <?php if (!empty($dsChoDuyet)): ?>
                    <span class="nh-admin-tab-badge is-pending"><?= count($dsChoDuyet) ?></span>
                <?php endif; ?>
            </a>
            <a href="index.php?trang=admin_tong_quan&amp;muc=thanh_vien"
                class="nh-admin-tab <?= $mucHienTai === 'thanh_vien' ? 'is-active' : '' ?>">
                <i class="bi bi-people"></i>
                <span>Quản lý tài khoản</span>
            </a>
            <a href="index.php?trang=admin_tong_quan&amp;muc=danh_muc"
                class="nh-admin-tab <?= $mucHienTai === 'danh_muc' ? 'is-active' : '' ?>">
                <i class="bi bi-grid"></i>
                <span>Danh mục</span>
            </a>
        </nav>
    </div>

    <?php if ($mucHienTai === 'duyet_tai_khoan'): ?>
        <!-- ============================================================== -->
        <!-- TRANG 1: DUYỆT TÀI KHOẢN NÔNG HỘ ĐĂNG KÝ MỚI                   -->
        <!-- ============================================================== -->
        <div id="khoiChoDuyet" class="nh-admin-panel <?= !empty($dsChoDuyet) ? 'nh-admin-panel-pending' : '' ?> p-3 p-md-4 mb-3">
            <?php if (empty($dsChoDuyet)): ?>
                <div class="nh-admin-empty">
                    <div class="nh-admin-empty-icon" aria-hidden="true">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                    <h2 class="h5 fw-bold text-dark mb-1">Không có hồ sơ chờ duyệt</h2>
                    <p class="text-muted small mb-3 mx-auto" style="max-width: 360px;">
                        Tất cả tài khoản nhà vườn đăng ký mới đều đã được xử lý.
                    </p>
                    <a href="index.php?trang=admin_tong_quan&amp;muc=thanh_vien"
                        class="btn btn-outline-success rounded-pill px-4 fw-semibold">
                        <i class="bi bi-people me-1.5"></i>Xem danh sách tài khoản
                    </a>
                </div>
            <?php else: ?>
                <!-- GIAO DIỆN DESKTOP: BẢNG RỘNG DỄ NHÌN -->
                <div class="d-none d-md-block table-responsive">
                    <table class="table align-middle table-hover mb-0 admin-table">
                        <thead>
                            <tr>
                                <th style="width: 26%;">Nhà Vườn</th>
                                <th style="width: 17%;">Số Điện Thoại</th>
                                <th style="width: 12%;">Vai Trò</th>
                                <th style="width: 21%;">Địa Chỉ Vườn</th>
                                <th style="width: 11%;">Trạng Thái</th>
                                <th class="text-end" style="width: 13%; min-width: 200px;">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dsChoDuyet as $nh): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($nh['ho_ten']) ?></div>
                                        <div class="text-muted small">
                                            Đăng ký: <?= !empty($nh['ngay_tao']) ? dinh_dang_ngay($nh['ngay_tao']) : 'Gần đây' ?>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="tel:<?= htmlspecialchars($nh['sdt']) ?>" class="nh-phone-badge text-decoration-none" title="Gọi cho nông hộ <?= htmlspecialchars($nh['sdt']) ?>">
                                            <i class="bi bi-telephone-fill me-1" style="font-size: 0.72rem;"></i><?= htmlspecialchars($nh['sdt']) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <span class="status-pill bg-success-subtle text-success border border-success-subtle">Nông
                                            Hộ</span>
                                    </td>
                                    <td>
                                        <?php
                                        $diaChiChiTietNh = dinh_dang_dia_chi_day_du(
                                            $nh['dia_chi'] ?? '',
                                            $nh['phuong_xa'] ?? '',
                                            ''
                                        );
                                        $diaChiDayDuNh = dinh_dang_dia_chi_day_du(
                                            $nh['dia_chi'] ?? '',
                                            $nh['phuong_xa'] ?? '',
                                            $nh['tinh'] ?? ''
                                        );
                                        ?>
                                        <?php if (!empty($nh['tinh'])): ?>
                                            <div class="mb-1">
                                                <span class="badge bg-light text-dark border px-2 py-1">
                                                    <?= htmlspecialchars($nh['tinh']) ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (!empty($diaChiChiTietNh)): ?>
                                            <div class="text-muted small text-truncate" style="max-width: 240px;"
                                                title="<?= htmlspecialchars($diaChiDayDuNh) ?>">
                                                <?= htmlspecialchars($diaChiChiTietNh) ?>
                                            </div>
                                        <?php elseif (empty($nh['tinh'])): ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span
                                            class="status-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle">Chờ
                                            duyệt</span>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1.5 justify-content-end">
                                            <button type="button"
                                                class="btn btn-sm btn-success px-2.5 py-1.5 fw-bold text-nowrap rounded-pill"
                                                title="Phê duyệt cho phép nông hộ hoạt động"
                                                onclick="xacNhanDuyetNongHo(<?= $nh['ma_nguoi_dung'] ?>, '<?= htmlspecialchars(addslashes($nh['ho_ten'])) ?>')">
                                                Phê Duyệt
                                            </button>
                                            <button type="button"
                                                class="btn btn-sm btn-outline-danger px-2.5 py-1.5 fw-bold text-nowrap rounded-pill"
                                                title="Từ chối và xóa hồ sơ này khỏi CSDL"
                                                onclick="xacNhanTuChoiNongHo(<?= $nh['ma_nguoi_dung'] ?>, '<?= htmlspecialchars(addslashes($nh['ho_ten'])) ?>')">
                                                Từ Chối
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- GIAO DIỆN MOBILE: DẠNG THẺ GỌN GÀNG, KHÔNG CUỘN NGANG, ĐỦ THAO TÁC 1 CHẠM -->
                <div class="d-block d-md-none d-flex flex-column gap-2.5">
                    <?php foreach ($dsChoDuyet as $nh): ?>
                        <div class="admin-card-item">
                            <div class="admin-card-header">
                                <div>
                                    <div class="admin-card-title"><?= htmlspecialchars($nh['ho_ten']) ?></div>
                                    <div class="admin-card-sub">
                                        Đăng ký: <?= !empty($nh['ngay_tao']) ? dinh_dang_ngay($nh['ngay_tao']) : 'Gần đây' ?>
                                    </div>
                                </div>
                                <span class="status-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle">Chờ
                                    duyệt</span>
                            </div>

                            <div class="admin-card-tags">
                                <a href="tel:<?= htmlspecialchars($nh['sdt']) ?>" class="nh-phone-badge text-decoration-none" title="Gọi cho nông hộ <?= htmlspecialchars($nh['sdt']) ?>">
                                    <i class="bi bi-telephone-fill me-1" style="font-size: 0.72rem;"></i><?= htmlspecialchars($nh['sdt']) ?>
                                </a>
                                <span class="status-pill bg-success-subtle text-success border border-success-subtle">Nông Hộ</span>
                                <?php
                                $diaChiChiTietNhMobile = dinh_dang_dia_chi_day_du(
                                    $nh['dia_chi'] ?? '',
                                    $nh['phuong_xa'] ?? '',
                                    ''
                                );
                                $diaChiDayDuNhMobile = dinh_dang_dia_chi_day_du(
                                    $nh['dia_chi'] ?? '',
                                    $nh['phuong_xa'] ?? '',
                                    $nh['tinh'] ?? ''
                                );
                                ?>
                                <?php if (!empty($nh['tinh'])): ?>
                                    <span class="badge bg-light text-dark border">
                                        <?= htmlspecialchars($nh['tinh']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($diaChiChiTietNhMobile)): ?>
                                <div class="text-muted small mb-2 text-truncate" title="<?= htmlspecialchars($diaChiDayDuNhMobile) ?>">
                                    <i class="bi bi-geo-alt me-1 text-success"></i><?= htmlspecialchars($diaChiChiTietNhMobile) ?>
                                </div>
                            <?php endif; ?>

                            <div class="admin-card-actions">
                                <button type="button" class="btn btn-sm btn-success rounded-pill flex-fill"
                                    onclick="xacNhanDuyetNongHo(<?= $nh['ma_nguoi_dung'] ?>, '<?= htmlspecialchars(addslashes($nh['ho_ten'])) ?>')">
                                    Phê Duyệt
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill flex-fill"
                                    onclick="xacNhanTuChoiNongHo(<?= $nh['ma_nguoi_dung'] ?>, '<?= htmlspecialchars(addslashes($nh['ho_ten'])) ?>')">
                                    Từ Chối
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    <?php elseif ($mucHienTai === 'thanh_vien'): ?>
        <!-- ============================================================== -->
        <!-- TRANG 2: QUẢN LÝ TOÀN BỘ TÀI KHOẢN                             -->
        <!-- ============================================================== -->
        <div id="khoiThanhVien" class="nh-admin-panel p-3 p-md-4 mb-3">
            <?php $coBoLocAdmin = !empty($_GET['tu_khoa']) || !empty($_GET['vai_tro']) || !empty($_GET['trang_thai']); ?>
            <!-- BỘ LỌC DÀN HÀNG NGANG CÂN ĐỐI (TỰ ĐỘNG LỌC AJAX NGẦM) -->
            <form action="index.php" method="GET" class="nh-admin-filter-bar mb-3.5" id="formLocThanhVien">
                <input type="hidden" name="trang" value="admin_tong_quan">
                <input type="hidden" name="muc" value="thanh_vien">
                <div class="row g-2 align-items-center">
                    <!-- Ô TÌM KIẾM HỌ TÊN / SĐT / ĐỊA CHỈ -->
                    <div class="col-12 <?= $coBoLocAdmin ? 'col-md-5 col-lg-5' : 'col-md-6 col-lg-6' ?>">
                        <div class="nh-filter-search-box">
                            <i class="bi bi-search nh-filter-search-icon"></i>
                            <input type="text" name="tu_khoa" class="nh-filter-search-input"
                                placeholder="Tìm họ tên, SĐT, tỉnh thành..."
                                value="<?= htmlspecialchars($_GET['tu_khoa'] ?? '') ?>" autocomplete="off">
                            <?php if (!empty($_GET['tu_khoa'])): ?>
                                <button type="button" class="nh-filter-search-clear js-xoa-tu-khoa-admin"
                                    title="Xóa từ khóa" aria-label="Xóa từ khóa">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- LỌC VAI TRÒ (TỰ ĐỘNG NHẢY LỌC KHI CHỌN) -->
                    <div class="col-6 col-md-3 col-lg-3">
                        <select name="vai_tro" id="loc_vai_tro_admin"
                            class="form-select bg-white fw-semibold nh-filter-select">
                            <option value="">Tất cả vai trò</option>
                            <option value="nong_ho" <?= ($_GET['vai_tro'] ?? '') === 'nong_ho' ? 'selected' : '' ?>>Nông Hộ
                            </option>
                            <option value="nguoi_mua" <?= ($_GET['vai_tro'] ?? '') === 'nguoi_mua' ? 'selected' : '' ?>>Người
                                Mua</option>
                            <option value="admin" <?= ($_GET['vai_tro'] ?? '') === 'admin' ? 'selected' : '' ?>>Quản Trị
                            </option>
                        </select>
                    </div>

                    <!-- LỌC TRẠNG THÁI (TỰ ĐỘNG NHẢY LỌC KHI CHỌN) -->
                    <div class="col-6 col-md-3 col-lg-3">
                        <select name="trang_thai" id="loc_trang_thai_admin"
                            class="form-select bg-white fw-semibold nh-filter-select">
                            <option value="">Tất cả trạng thái</option>
                            <option value="da_duyet" <?= ($_GET['trang_thai'] ?? '') === 'da_duyet' ? 'selected' : '' ?>>Hoạt
                                động</option>
                            <option value="cho_duyet" <?= ($_GET['trang_thai'] ?? '') === 'cho_duyet' ? 'selected' : '' ?>>Chờ
                                duyệt</option>
                            <option value="khoa" <?= ($_GET['trang_thai'] ?? '') === 'khoa' ? 'selected' : '' ?>>Bị khóa
                            </option>
                        </select>
                    </div>

                    <!-- NÚT BỎ LỌC (CHỈ HIỆN KHI ĐANG CÓ ĐIỀU KIỆN LỌC) -->
                    <?php if ($coBoLocAdmin): ?>
                        <div class="col-12 col-md-auto d-flex justify-content-end ms-md-auto">
                            <a href="index.php?trang=admin_tong_quan&amp;muc=thanh_vien"
                                class="btn btn-outline-danger fw-semibold px-3 py-1.5 text-nowrap js-reset-loc-admin w-100 w-md-auto d-flex align-items-center justify-content-center gap-1.5 nh-btn-reset-filter"
                                title="Bỏ lọc, xem tất cả">
                                <i class="bi bi-x-circle"></i>
                                <span>Bỏ lọc</span>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </form>

            <!-- GIAO DIỆN DESKTOP: BẢNG TÀI KHOẢN RỘNG RÃI -->
            <div class="d-none d-md-block table-responsive">
                <table class="table align-middle table-hover mb-0 admin-table">
                    <thead>
                        <tr>
                            <th style="width: 26%;">Thành Viên</th>
                            <th style="width: 17%;">Số Điện Thoại</th>
                            <th style="width: 12%;">Vai Trò</th>
                            <th style="width: 21%;">Địa Chỉ</th>
                            <th style="width: 11%;">Trạng Thái</th>
                            <th class="text-end" style="width: 13%; min-width: 200px;">Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($dsNguoiDung)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <div class="fw-bold fs-6">Không tìm thấy thành viên nào phù hợp</div>
                                        <div class="small mt-1">Vui lòng thử lại với từ khóa hoặc điều kiện lọc khác.</div>
                                        <a href="index.php?trang=admin_tong_quan&amp;muc=thanh_vien"
                                            class="btn btn-sm btn-outline-secondary mt-3 rounded-pill js-reset-loc-admin">
                                            Xem Tất Cả Thành Viên
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($dsNguoiDung as $user): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark fs-6 text-truncate"
                                            title="<?= htmlspecialchars($user['ho_ten']) ?>">
                                            <?= htmlspecialchars($user['ho_ten']) ?>
                                        </div>
                                        <div class="text-muted small">
                                            Tham gia: <?= dinh_dang_ngay($user['ngay_tao']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column align-items-start gap-1">
                                            <a href="tel:<?= htmlspecialchars($user['sdt']) ?>" class="nh-phone-badge text-decoration-none" title="Gọi số <?= htmlspecialchars($user['sdt']) ?>">
                                                <i class="bi bi-telephone-fill me-1" style="font-size: 0.72rem;"></i><?= htmlspecialchars($user['sdt']) ?>
                                            </a>
                                            <?php if (!empty($user['phai_doi_mk'])): ?>
                                                <span class="badge bg-warning text-dark border border-warning-subtle small"
                                                    title="Đang dùng mật khẩu tạm, chờ đổi MK mới">
                                                    Chờ đổi MK
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($user['vai_tro'] === 'admin'): ?>
                                            <span class="status-pill bg-dark-subtle text-dark border border-secondary-subtle">Quản
                                                Trị</span>
                                        <?php elseif ($user['vai_tro'] === 'nong_ho'): ?>
                                            <span class="status-pill bg-success-subtle text-success border border-success-subtle">Nông
                                                Hộ</span>
                                        <?php else: ?>
                                            <span class="status-pill bg-primary-subtle text-primary border border-primary-subtle">Người
                                                Mua</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                        $diaChiChiTietUser = dinh_dang_dia_chi_day_du(
                                            $user['dia_chi'] ?? '',
                                            $user['phuong_xa'] ?? '',
                                            ''
                                        );
                                        $diaChiDayDuUser = dinh_dang_dia_chi_day_du(
                                            $user['dia_chi'] ?? '',
                                            $user['phuong_xa'] ?? '',
                                            $user['tinh'] ?? ''
                                        );
                                        ?>
                                        <?php if (!empty($user['tinh'])): ?>
                                            <div class="mb-1">
                                                <span class="badge bg-light text-dark border px-2 py-1">
                                                    <?= htmlspecialchars($user['tinh']) ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (!empty($diaChiChiTietUser)): ?>
                                            <div class="text-muted small text-truncate" style="max-width: 240px;"
                                                title="<?= htmlspecialchars($diaChiDayDuUser) ?>">
                                                <?= htmlspecialchars($diaChiChiTietUser) ?>
                                            </div>
                                        <?php elseif (empty($user['tinh'])): ?>
                                            <span class="text-muted ps-2">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($user['trang_thai'] === 'da_duyet'): ?>
                                            <span class="status-pill bg-success-subtle text-success border border-success-subtle">Hoạt
                                                động</span>
                                        <?php elseif ($user['trang_thai'] === 'cho_duyet'): ?>
                                            <span
                                                class="status-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle">Chờ
                                                duyệt</span>
                                        <?php else: ?>
                                            <span class="status-pill bg-danger-subtle text-danger border border-danger-subtle">Bị
                                                khóa</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <?php if ($user['vai_tro'] !== 'admin'): ?>
                                            <div class="d-inline-flex gap-1 justify-content-end align-items-center">
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-secondary px-2 py-1 fw-semibold text-nowrap rounded-pill"
                                                    title="Đổi số điện thoại đăng nhập khi người dùng yêu cầu"
                                                    onclick="moModalDoiSDT(<?= $user['ma_nguoi_dung'] ?>, '<?= htmlspecialchars(addslashes($user['ho_ten'])) ?>', '<?= htmlspecialchars($user['sdt']) ?>')">
                                                    Đổi SĐT
                                                </button>

                                                <button type="button"
                                                    class="btn btn-sm btn-warning text-dark px-2 py-1 fw-semibold text-nowrap shadow-none rounded-pill"
                                                    title="Cấp lại mật khẩu tạm khi người dùng quên"
                                                    onclick="capMatKhauTamChoUser(<?= $user['ma_nguoi_dung'] ?>, '<?= htmlspecialchars(addslashes($user['ho_ten'])) ?>', '<?= htmlspecialchars($user['sdt']) ?>')">
                                                    Cấp MK
                                                </button>

                                                <?php if ($user['trang_thai'] === 'cho_duyet'): ?>
                                                    <button type="button"
                                                        class="btn btn-sm btn-success px-2 py-1 fw-semibold text-nowrap rounded-pill"
                                                        title="Phê duyệt tài khoản nông hộ"
                                                        onclick="xacNhanDuyetNongHo(<?= $user['ma_nguoi_dung'] ?>, '<?= htmlspecialchars(addslashes($user['ho_ten'])) ?>')">
                                                        Duyệt
                                                    </button>
                                                <?php elseif ($user['trang_thai'] === 'khoa'): ?>
                                                    <button type="button"
                                                        class="btn btn-sm btn-success px-2 py-1 fw-semibold text-nowrap rounded-pill"
                                                        title="Mở khóa tài khoản"
                                                        onclick="doiTrangThaiUser(<?= $user['ma_nguoi_dung'] ?>, 'da_duyet', '<?= htmlspecialchars(addslashes($user['ho_ten'])) ?>')">
                                                        Mở
                                                    </button>
                                                <?php else: ?>
                                                    <button type="button"
                                                        class="btn btn-sm btn-outline-danger px-2 py-1 fw-semibold text-nowrap rounded-pill"
                                                        title="Khóa tài khoản"
                                                        onclick="doiTrangThaiUser(<?= $user['ma_nguoi_dung'] ?>, 'khoa', '<?= htmlspecialchars(addslashes($user['ho_ten'])) ?>')">
                                                        Khóa
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <span
                                                class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 small rounded-pill">—
                                                Quản trị viên —</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- GIAO DIỆN MOBILE: DẠNG THẺ THÀNH VIÊN VỪA VẶN MÀN HÌNH -->
            <div class="d-block d-md-none d-flex flex-column gap-2.5">
                <?php if (empty($dsNguoiDung)): ?>
                    <div class="text-center py-4 text-muted bg-light border" style="border-radius: 15px;">
                        <div>Không tìm thấy thành viên nào phù hợp</div>
                        <a href="index.php?trang=admin_tong_quan&amp;muc=thanh_vien"
                            class="btn btn-sm btn-outline-secondary mt-2 rounded-pill js-reset-loc-admin">
                            Xem tất cả
                        </a>
                    </div>
                <?php else: ?>
                    <?php foreach ($dsNguoiDung as $user): ?>
                        <div class="admin-card-item">
                            <div class="admin-card-header">
                                <div>
                                    <div class="admin-card-title"><?= htmlspecialchars($user['ho_ten']) ?></div>
                                    <div class="admin-card-sub">
                                        Tham gia: <?= dinh_dang_ngay($user['ngay_tao']) ?>
                                    </div>
                                </div>
                                <div class="d-flex flex-column align-items-end gap-1">
                                    <?php if ($user['vai_tro'] === 'admin'): ?>
                                        <span class="status-pill bg-dark-subtle text-dark border border-secondary-subtle">Quản
                                            Trị</span>
                                    <?php elseif ($user['vai_tro'] === 'nong_ho'): ?>
                                        <span class="status-pill bg-success-subtle text-success border border-success-subtle">Nông
                                            Hộ</span>
                                    <?php else: ?>
                                        <span class="status-pill bg-primary-subtle text-primary border border-primary-subtle">Người
                                            Mua</span>
                                    <?php endif; ?>

                                    <?php if ($user['trang_thai'] === 'da_duyet'): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle"
                                            style="font-size: 0.85rem;">Hoạt động</span>
                                    <?php elseif ($user['trang_thai'] === 'cho_duyet'): ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle"
                                            style="font-size: 0.85rem;">Chờ duyệt</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle"
                                            style="font-size: 0.85rem;">Bị khóa</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="admin-card-tags">
                                <a href="tel:<?= htmlspecialchars($user['sdt']) ?>" class="nh-phone-badge text-decoration-none" title="Gọi số <?= htmlspecialchars($user['sdt']) ?>">
                                    <i class="bi bi-telephone-fill me-1" style="font-size: 0.72rem;"></i><?= htmlspecialchars($user['sdt']) ?>
                                </a>
                                <?php if (!empty($user['phai_doi_mk'])): ?>
                                    <span class="badge bg-warning text-dark border border-warning-subtle">
                                        Chờ đổi MK
                                    </span>
                                <?php endif; ?>
                                <?php
                                $diaChiChiTietUserMobile = dinh_dang_dia_chi_day_du(
                                    $user['dia_chi'] ?? '',
                                    $user['phuong_xa'] ?? '',
                                    ''
                                );
                                $diaChiDayDuUserMobile = dinh_dang_dia_chi_day_du(
                                    $user['dia_chi'] ?? '',
                                    $user['phuong_xa'] ?? '',
                                    $user['tinh'] ?? ''
                                );
                                ?>
                                <?php if (!empty($user['tinh'])): ?>
                                    <span class="badge bg-light text-dark border">
                                        <?= htmlspecialchars($user['tinh']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($diaChiChiTietUserMobile)): ?>
                                <div class="text-muted small mb-2 text-truncate" title="<?= htmlspecialchars($diaChiDayDuUserMobile) ?>">
                                    <i class="bi bi-geo-alt me-1 text-success"></i><?= htmlspecialchars($diaChiChiTietUserMobile) ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($user['vai_tro'] !== 'admin'): ?>
                                <div class="admin-card-actions">
                                    <button type="button" class="btn btn-outline-secondary rounded-pill"
                                        onclick="moModalDoiSDT(<?= $user['ma_nguoi_dung'] ?>, '<?= htmlspecialchars(addslashes($user['ho_ten'])) ?>', '<?= htmlspecialchars($user['sdt']) ?>')">
                                        Đổi SĐT
                                    </button>
                                    <button type="button" class="btn btn-warning text-dark rounded-pill"
                                        onclick="capMatKhauTamChoUser(<?= $user['ma_nguoi_dung'] ?>, '<?= htmlspecialchars(addslashes($user['ho_ten'])) ?>', '<?= htmlspecialchars($user['sdt']) ?>')">
                                        Cấp MK
                                    </button>
                                    <?php if ($user['trang_thai'] === 'cho_duyet'): ?>
                                        <button type="button" class="btn btn-success rounded-pill"
                                            onclick="xacNhanDuyetNongHo(<?= $user['ma_nguoi_dung'] ?>, '<?= htmlspecialchars(addslashes($user['ho_ten'])) ?>')">
                                            Duyệt
                                        </button>
                                    <?php elseif ($user['trang_thai'] === 'khoa'): ?>
                                        <button type="button" class="btn btn-success rounded-pill"
                                            onclick="doiTrangThaiUser(<?= $user['ma_nguoi_dung'] ?>, 'da_duyet', '<?= htmlspecialchars(addslashes($user['ho_ten'])) ?>')">
                                            Mở
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-outline-danger rounded-pill"
                                            onclick="doiTrangThaiUser(<?= $user['ma_nguoi_dung'] ?>, 'khoa', '<?= htmlspecialchars(addslashes($user['ho_ten'])) ?>')">
                                            Khóa
                                        </button>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-1.5 border-top small text-muted">— Quản trị viên hệ thống —</div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    <?php else: ?>
        <!-- ============================================================== -->
        <!-- TRANG 3: QUẢN LÝ DANH MỤC NÔNG SẢN                             -->
        <!-- ============================================================== -->
        <div id="khoiDanhMuc" class="nh-admin-panel p-3 p-md-4 mb-3">
            <!-- FORM THÊM DANH MỤC GỌN GÀNG CÓ GỢI Ý & CHỐNG TRÙNG LẶP -->
            <div class="border-bottom pb-3 mb-3">
                <div class="position-relative w-100" style="max-width: 440px;">
                    <form id="formThemDMAdmin" action="index.php?trang=admin_them_danh_muc" method="POST"
                        class="d-flex align-items-center gap-2" onsubmit="return kiemTraFormThemDMAdmin(event)">
                        <?= the_csrf_input() ?>
                        <div class="position-relative flex-grow-1">
                            <input type="text" name="ten_danh_muc" id="inputTenDMAdmin" class="form-control fw-semibold"
                                placeholder="Nhập tên danh mục mới..." required autocomplete="off" style="min-width: 0;"
                                oninput="xuLyKiemTraDMAdmin(this.value)">
                        </div>
                        <button type="submit" id="btnThemDMAdmin"
                            class="btn btn-clean fw-bold text-nowrap px-3.5 py-2 rounded-pill">
                            <i class="bi bi-plus-lg me-1"></i>Thêm
                        </button>
                    </form>
                    <!-- VÙNG CẢNH BÁO TRÙNG LẶP & GỢI Ý THÔNG MINH CHO ADMIN -->
                    <div id="vungGoiYDMAdmin" class="mt-1" style="display: none;"></div>
                </div>
            </div>

            <?php if (empty($dsDanhMuc)): ?>
                <div class="nh-admin-empty">
                    <div class="nh-admin-empty-icon" aria-hidden="true">
                        <i class="bi bi-grid"></i>
                    </div>
                    <h2 class="h5 fw-bold text-dark mb-1">Chưa có danh mục nào</h2>
                    <p class="text-muted small mb-0">
                        Nhập tên danh mục ở khung phía trên để thêm danh mục nông sản đầu tiên.
                    </p>
                </div>
            <?php else: ?>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4 g-2.5 pt-1">
                    <?php foreach ($dsDanhMuc as $dm): ?>
                        <div class="col">
                            <div class="nh-admin-cat-item">
                                <div class="min-w-0">
                                    <div class="fw-bold text-dark text-truncate"
                                        title="<?= htmlspecialchars($dm['ten_danh_muc']) ?>">
                                        <?= htmlspecialchars($dm['ten_danh_muc']) ?>
                                    </div>
                                    <div class="text-muted small">
                                        <?= (int) $dm['so_san_pham'] ?> sản phẩm
                                        <?php if (!empty($dm['so_nhu_cau'])): ?>
                                            · <?= (int) $dm['so_nhu_cau'] ?> tin cần mua
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <button type="button"
                                    class="nh-admin-cat-del flex-shrink-0"
                                    aria-label="Xóa danh mục <?= htmlspecialchars($dm['ten_danh_muc']) ?>"
                                    title="Xóa danh mục <?= htmlspecialchars($dm['ten_danh_muc']) ?>"
                                    onclick="xacNhanXoaDanhMuc(<?= $dm['ma_danh_muc'] ?>, '<?= htmlspecialchars(addslashes($dm['ten_danh_muc'])) ?>', <?= (int) ($dm['tong_san_pham'] ?? $dm['so_san_pham']) ?>, <?= (int) ($dm['so_nhu_cau'] ?? 0) ?>)">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<style>
    /* ĐỒNG BỘ ĐỘ RỘNG & CANH LỀ BẢNG QUẢN TRỊ */
    .admin-table {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
    }

    .admin-table thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 14px;
        border-bottom: 2px solid #e2e8f0;
        border-top: none;
        white-space: nowrap;
    }

    .admin-table tbody td {
        padding: 13px 14px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .admin-table tbody tr:hover {
        background-color: #f8fafc;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 0.82rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .shadow-sm-hover {
        transition: all 0.2s ease;
    }

    .shadow-sm-hover:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }
</style>

<!-- Hộp thoại xác nhận thao tác quản trị (thay cho confirm mặc định) -->
<div class="modal fade" id="modalXacNhanAdmin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 380px;">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
            <div class="modal-body p-4 text-center">
                <div class="nh-modal-icon-badge mb-3" id="xacNhanAdminIconBadge">
                    <i id="xacNhanAdminIcon" class="bi bi-question-circle-fill"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2 fs-5" id="xacNhanAdminTieuDe">Xác nhận</h5>
                <div class="text-muted mb-4 fs-6" id="xacNhanAdminNoiDung"></div>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light border px-3 py-2 fw-semibold rounded-pill flex-fill"
                        data-bs-dismiss="modal">Hủy</button>
                    <button type="button" class="btn px-3 py-2 fw-bold rounded-pill flex-fill shadow-sm"
                        id="xacNhanAdminBtnOk">Đồng ý</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hộp thoại báo kết quả thao tác quản trị -->
<div class="modal fade" id="modalThongBaoAdmin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 380px;">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
            <div class="modal-body p-4 text-center">
                <div class="nh-modal-icon-badge theme-info mb-3" id="thongBaoAdminIconBadge">
                    <i id="thongBaoAdminIcon" class="bi bi-info-circle-fill"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2 fs-5" id="thongBaoAdminTieuDe">Thông báo</h5>
                <div class="text-muted mb-4 fs-6" id="thongBaoAdminNoiDung"></div>
                <button type="button" class="btn btn-clean px-4 py-2 fw-bold rounded-pill w-100 shadow-sm"
                    data-bs-dismiss="modal">Đã hiểu</button>
            </div>
        </div>
    </div>
</div>

<!-- Hộp thoại hiện mật khẩu tạm vừa cấp cho thành viên -->
<div class="modal fade" id="modalHienThiMKTam" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content border-0 shadow-sm rounded-4">
            <div class="modal-header py-3 bg-light border-0">
                <h6 class="modal-title fw-bold text-dark mb-0 fs-5">Mật Khẩu Tạm Đã Cấp</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="text-muted mb-1 fs-6">Thành viên: <strong id="mkTamHoTen" class="text-dark"></strong></div>
                <div class="text-muted mb-3 fs-6">SĐT: <span class="fw-bold text-dark" id="mkTamTaiKhoan"></span></div>

                <div class="p-3 bg-light rounded-3 border mb-3">
                    <div class="text-muted small mb-1">Mật khẩu mới:</div>
                    <div class="fs-2 fw-bold text-danger user-select-all" id="mkTamGiaTri"></div>
                </div>

                <div class="text-muted small">
                    Hệ thống sẽ bắt buộc đổi mật khẩu mới khi đăng nhập.
                </div>
            </div>
            <div class="modal-footer py-3 bg-light border-0 justify-content-center">
                <button type="button" class="btn btn-clean px-4 py-2 fw-bold rounded-pill" data-bs-dismiss="modal">Đã
                    Sao Chép &amp; Đóng</button>
            </div>
        </div>
    </div>
</div>

<!-- Hộp thoại đổi số điện thoại cho thành viên -->
<div class="modal fade" id="modalDoiSDT" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content border-0 shadow-sm rounded-4">
            <div class="modal-header py-3 bg-light border-0">
                <h6 class="modal-title fw-bold text-dark mb-0 fs-5">Đổi Số Điện Thoại</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php?trang=admin_doi_sdt" method="POST">
                <?= the_csrf_input() ?>
                <div class="modal-body p-4">
                    <input type="hidden" name="ma_nguoi_dung" id="doiSdtMaUser">
                    <div class="text-muted mb-1 fs-6">Thành viên: <strong id="doiSdtHoTen" class="text-dark"></strong>
                    </div>
                    <div class="text-muted mb-3 fs-6">SĐT hiện tại: <span class="fw-bold text-dark"
                            id="doiSdtCu"></span></div>

                    <div class="mb-3">
                        <label for="sdt_moi" class="form-label small fw-bold text-dark mb-1">
                            Số điện thoại mới (10 số) <span class="text-danger">*</span>
                        </label>
                        <input type="tel" class="form-control fw-bold rounded-pill px-3 py-2" id="sdt_moi"
                            name="sdt_moi" placeholder="Ví dụ: 0912345678" maxlength="10" required
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    </div>
                </div>
                <div class="modal-footer py-3 bg-light border-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4"
                        data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">Lưu Số Mới</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Biến lưu callback xác nhận hành động
    let adminXacNhanCallback = null;

    // Mở hộp thoại xác nhận trước khi thực hiện thao tác quan trọng
    function moModalXacNhanAdmin(tieuDe, thongDiep, onXacNhan, nutNhan = 'Đồng ý', mauNut = 'btn-success') {
        adminXacNhanCallback = onXacNhan;
        document.getElementById('xacNhanAdminTieuDe').textContent = tieuDe;
        document.getElementById('xacNhanAdminNoiDung').innerHTML = thongDiep;

        // Tự động chọn icon và màu sắc phù hợp tác vụ quản trị
        const cauHinh = (typeof nhXacDinhChuDeModal === 'function')
            ? nhXacDinhChuDeModal(tieuDe, thongDiep, nutNhan, mauNut)
            : { theme: 'info', icon: 'bi-question-circle-fill' };

        const badgeEl = document.getElementById('xacNhanAdminIconBadge');
        if (badgeEl) badgeEl.className = `nh-modal-icon-badge theme-${cauHinh.theme} mb-3`;
        const iconEl = document.getElementById('xacNhanAdminIcon');
        if (iconEl) iconEl.className = `bi ${cauHinh.icon}`;

        const btnOk = document.getElementById('xacNhanAdminBtnOk');
        btnOk.className = `btn px-3 py-2 fw-bold rounded-pill flex-fill shadow-sm ${mauNut}`;
        btnOk.textContent = nutNhan;
        btnOk.onclick = function () {
            if (typeof adminXacNhanCallback === 'function') {
                adminXacNhanCallback();
            }
            const modalEl = document.getElementById('modalXacNhanAdmin');
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();
        };

        const modal = new bootstrap.Modal(document.getElementById('modalXacNhanAdmin'));
        modal.show();
    }

    // Mở hộp thoại báo kết quả sau khi gọi AJAX
    function moThongBaoAdmin(tieuDe, thongDiep) {
        document.getElementById('thongBaoAdminTieuDe').textContent = tieuDe;
        document.getElementById('thongBaoAdminNoiDung').innerHTML = thongDiep;

        const isError = (tieuDe || '').toLowerCase().includes('lỗi') || (tieuDe || '').toLowerCase().includes('không thể');
        const badgeEl = document.getElementById('thongBaoAdminIconBadge');
        if (badgeEl) badgeEl.className = `nh-modal-icon-badge theme-${isError ? 'danger' : 'info'} mb-3`;
        const iconEl = document.getElementById('thongBaoAdminIcon');
        if (iconEl) iconEl.className = `bi ${isError ? 'bi-exclamation-triangle-fill' : 'bi-info-circle-fill'}`;

        const modal = new bootstrap.Modal(document.getElementById('modalThongBaoAdmin'));
        modal.show();
    }

    // Mở hộp thoại nhập số điện thoại mới cho thành viên
    function moModalDoiSDT(id, hoTen, sdt) {
        document.getElementById('doiSdtMaUser').value = id;
        document.getElementById('doiSdtHoTen').textContent = hoTen;
        document.getElementById('doiSdtCu').textContent = sdt;
        document.getElementById('sdt_moi').value = '';
        const modal = new bootstrap.Modal(document.getElementById('modalDoiSDT'));
        modal.show();
    }

    // Phê duyệt nông hộ
    function xacNhanDuyetNongHo(id, hoTen) {
        moModalXacNhanAdmin(
            'Phê duyệt nông hộ',
            `Duyệt hồ sơ nhà vườn <strong>${hoTen}</strong>?`,
            function () {
                sessionStorage.setItem('nh_last_scroll_pos', window.scrollY.toString());
                sessionStorage.setItem('nh_last_scroll_time', Date.now().toString());
                guiYeuCauPost('index.php?trang=admin_duyet_nong_ho', { id: id });
            },
            'Phê Duyệt',
            'btn-success'
        );
    }

    // Từ chối và xóa hồ sơ nông hộ
    function xacNhanTuChoiNongHo(id, hoTen) {
        moModalXacNhanAdmin(
            'Từ chối hồ sơ',
            `Xóa nhà vườn <strong>${hoTen}</strong> khỏi hệ thống?`,
            function () {
                sessionStorage.setItem('nh_last_scroll_pos', window.scrollY.toString());
                sessionStorage.setItem('nh_last_scroll_time', Date.now().toString());
                guiYeuCauPost('index.php?trang=admin_tu_choi_nong_ho', { id: id });
            },
            'Xóa',
            'btn-danger'
        );
    }

    // Khóa hoặc mở khóa tài khoản
    function doiTrangThaiUser(id, trangThai, hoTen) {
        const isKhoa = (trangThai === 'khoa');
        moModalXacNhanAdmin(
            isKhoa ? 'Khóa tài khoản' : 'Mở khóa tài khoản',
            isKhoa ? `Khóa tài khoản <strong>${hoTen}</strong>?` : `Mở khóa cho <strong>${hoTen}</strong>?`,
            function () {
                sessionStorage.setItem('nh_last_scroll_pos', window.scrollY.toString());
                sessionStorage.setItem('nh_last_scroll_time', Date.now().toString());
                guiYeuCauPost('index.php?trang=admin_doi_trang_thai', { id: id, trang_thai: trangThai });
            },
            isKhoa ? 'Khóa' : 'Mở khóa',
            isKhoa ? 'btn-danger' : 'btn-success'
        );
    }

    // Gửi yêu cầu cấp mật khẩu tạm bằng AJAX rồi hiện hộp thoại kết quả
    function capMatKhauTamChoUser(id, hoTen, sdt) {
        moModalXacNhanAdmin(
            'Cấp mật khẩu tạm',
            `Tạo mật khẩu tạm cho <strong>${hoTen}</strong>?`,
            function () {
                const tokenCsrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const formData = new FormData();
                formData.append('csrf_token', tokenCsrf);
                formData.append('ma_nguoi_dung', id);

                fetch('index.php?trang=admin_cap_mk_tam', {
                    method: 'POST',
                    body: formData
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.thanh_cong) {
                            document.getElementById('mkTamHoTen').textContent = data.ho_ten;
                            document.getElementById('mkTamTaiKhoan').textContent = data.sdt || data.tai_khoan;
                            document.getElementById('mkTamGiaTri').textContent = data.mat_khau_tam;

                            const modal = new bootstrap.Modal(document.getElementById('modalHienThiMKTam'));
                            modal.show();
                        } else {
                            moThongBaoAdmin('Lỗi', data.thong_bao || 'Không thể cấp mật khẩu tạm.');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        moThongBaoAdmin('Lỗi', 'Không thể kết nối đến máy chủ.');
                    });
            },
            'Cấp MK',
            'btn-warning text-dark'
        );
    }

    // Xóa danh mục nông sản
    function xacNhanXoaDanhMuc(id, tenDanhMuc, soLuongSP, soNhuCau = 0) {
        if (soLuongSP > 0) {
            moThongBaoAdmin('Không thể xóa', `Danh mục <strong>${tenDanhMuc}</strong> đang có ${soLuongSP} nông sản (bao gồm cả sản phẩm đang ẩn).`);
            return;
        }
        if (soNhuCau > 0) {
            moThongBaoAdmin('Không thể xóa', `Danh mục <strong>${tenDanhMuc}</strong> đang được gán cho ${soNhuCau} tin nhu cầu thu mua.`);
            return;
        }

        moModalXacNhanAdmin(
            'Xóa danh mục',
            `Xóa danh mục <strong>${tenDanhMuc}</strong>?`,
            function () {
                sessionStorage.setItem('nh_last_scroll_pos', window.scrollY.toString());
                sessionStorage.setItem('nh_last_scroll_time', Date.now().toString());
                guiYeuCauPost('index.php?trang=admin_xoa_danh_muc', { id: id });
            },
            'Xóa',
            'btn-danger'
        );
    }

    // ==============================================================================
    // HỆ THỐNG LỌC AJAX KHÔNG RELOAD TRANG CHO BẢNG QUẢN TRỊ ADMIN
    // Tự động nhảy lọc khi chọn dropdown hoặc gõ tìm kiếm, không cần nút Lọc
    // ==============================================================================
    var dangXuLyLocAdmin = false;
    var debounceTimKiemAdmin = null;

    function xuLyLocAdminAjax(url, giuFocusTuKhoa) {
        if (dangXuLyLocAdmin) return;
        dangXuLyLocAdmin = true;

        var khoi = document.getElementById('khoiThanhVien');
        if (!khoi) {
            window.location.href = url;
            return;
        }

        var viTriConTro = null;
        var inputHienTai = document.querySelector('#khoiThanhVien input[name="tu_khoa"]');
        if (giuFocusTuKhoa && inputHienTai && document.activeElement === inputHienTai) {
            viTriConTro = inputHienTai.selectionStart;
        }

        // Hiệu ứng mờ nhẹ báo hiệu đang tải ngầm
        khoi.style.transition = 'opacity 0.2s ease';
        khoi.style.opacity = '0.55';
        khoi.style.pointerEvents = 'none';

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(function (res) {
                if (!res.ok) throw new Error('Network error');
                return res.text();
            })
            .then(function (html) {
                var parser = new DOMParser();
                var doc = parser.parseFromString(html, 'text/html');
                var newKhoi = doc.getElementById('khoiThanhVien');

                if (newKhoi) {
                    khoi.innerHTML = newKhoi.innerHTML;
                    var badgeMoi = doc.getElementById('adminTotalAccountsBadge');
                    var badgeCu = document.getElementById('adminTotalAccountsBadge');
                    if (badgeMoi && badgeCu) {
                        badgeCu.textContent = badgeMoi.textContent;
                    }
                    // Cập nhật URL trình duyệt không reload trang
                    if (window.history && window.history.pushState) {
                        window.history.pushState(null, '', url);
                    }
                    // Khởi tạo lại Custom Select sau khi thay thế nội dung AJAX
                    if (typeof khoiTaoCustomSelectChoForm === 'function') {
                        khoiTaoCustomSelectChoForm('loc_vai_tro_admin');
                        khoiTaoCustomSelectChoForm('loc_trang_thai_admin');
                    }

                    // Khôi phục con trỏ nếu đang gõ tìm kiếm
                    if (giuFocusTuKhoa) {
                        var inputMoi = document.querySelector('#khoiThanhVien input[name="tu_khoa"]');
                        if (inputMoi) {
                            inputMoi.focus();
                            if (viTriConTro !== null) {
                                inputMoi.setSelectionRange(viTriConTro, viTriConTro);
                            }
                        }
                    }
                } else {
                    window.location.href = url;
                }
            })
            .catch(function (err) {
                console.error('Lỗi lọc AJAX admin:', err);
                window.location.href = url;
            })
            .finally(function () {
                dangXuLyLocAdmin = false;
                var curKhoi = document.getElementById('khoiThanhVien');
                if (curKhoi) {
                    curKhoi.style.opacity = '1';
                    curKhoi.style.pointerEvents = '';
                }
            });
    }

    // Lắng nghe sự kiện đổi bộ chọn dropdown trong #khoiThanhVien (Vai trò / Trạng thái -> tự nhảy lọc ngay)
    document.addEventListener('change', function (e) {
        var select = e.target.closest('#khoiThanhVien select[name="vai_tro"], #khoiThanhVien select[name="trang_thai"]');
        if (select && select.form) {
            var form = select.form;
            var formData = new FormData(form);
            var params = new URLSearchParams(formData);
            var actionUrl = form.getAttribute('action') || 'index.php';
            var targetUrl = actionUrl.split('?')[0] + '?' + params.toString();
            xuLyLocAdminAjax(targetUrl);
        }
    });

    // Lắng nghe sự kiện gõ từ khóa tìm kiếm (Tự động lọc sau 400ms không cần nhấn nút Lọc)
    document.addEventListener('input', function (e) {
        var input = e.target.closest('#khoiThanhVien input[name="tu_khoa"]');
        if (input && input.form) {
            clearTimeout(debounceTimKiemAdmin);
            debounceTimKiemAdmin = setTimeout(function () {
                var form = input.form;
                var formData = new FormData(form);
                var params = new URLSearchParams(formData);
                var actionUrl = form.getAttribute('action') || 'index.php';
                var targetUrl = actionUrl.split('?')[0] + '?' + params.toString();
                xuLyLocAdminAjax(targetUrl, true);
            }, 400);
        }
    });

    // Lắng nghe click nút Xóa từ khóa nhanh
    document.addEventListener('click', function (e) {
        var btnXoa = e.target.closest('#khoiThanhVien .js-xoa-tu-khoa-admin');
        if (btnXoa) {
            e.preventDefault();
            var form = btnXoa.closest('form');
            if (form) {
                var input = form.querySelector('input[name="tu_khoa"]');
                if (input) input.value = '';
                var formData = new FormData(form);
                var params = new URLSearchParams(formData);
                var actionUrl = form.getAttribute('action') || 'index.php';
                var targetUrl = actionUrl.split('?')[0] + '?' + params.toString();
                xuLyLocAdminAjax(targetUrl);
            }
        }
    });

    // Lắng nghe sự kiện submit form (nhấn Enter khi tìm kiếm)
    document.addEventListener('submit', function (e) {
        var form = e.target.closest('#formLocThanhVien');
        if (form) {
            e.preventDefault();
            clearTimeout(debounceTimKiemAdmin);
            var formData = new FormData(form);
            var params = new URLSearchParams(formData);
            var actionUrl = form.getAttribute('action') || 'index.php';
            var targetUrl = actionUrl.split('?')[0] + '?' + params.toString();
            xuLyLocAdminAjax(targetUrl);
        }
    });

    // Lắng nghe click nút Bỏ lọc / Xem tất cả thành viên
    document.addEventListener('click', function (e) {
        var resetLink = e.target.closest('#khoiThanhVien a.js-reset-loc-admin');
        if (resetLink && resetLink.href && !resetLink.getAttribute('href').startsWith('javascript:')) {
            e.preventDefault();
            xuLyLocAdminAjax(resetLink.href);
        }
    });

    // Hỗ trợ nút Back / Forward trên trình duyệt
    window.addEventListener('popstate', function () {
        if (!window.location.search.includes('admin_tong_quan')) return;
        if (document.getElementById('khoiThanhVien') && window.location.search.includes('muc=thanh_vien')) {
            xuLyLocAdminAjax(window.location.href);
        } else {
            window.location.reload();
        }
    });

    // ==============================================================================
    // XỬ LÝ CHỐNG TRÙNG LẶP & GỢI Ý DANH MỤC THÔNG MINH CHO QUẢN TRỊ VIÊN
    // ==============================================================================
    const dsDanhMucAdmin = <?= json_encode(array_map(function ($d) {
        return [
            'id' => (int) $d['ma_danh_muc'],
            'ten' => $d['ten_danh_muc'],
            'so_sp' => (int) $d['so_san_pham']
        ];
    }, $dsDanhMuc), JSON_UNESCAPED_UNICODE) ?>;

    function chuanHoaKhongDauAdmin(str) {
        if (!str) return '';
        return str.toString().toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[đĐ]/g, 'd')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function xuLyKiemTraDMAdmin(val) {
        const rawVal = (val || '').trim().replace(/\s+/g, ' ');
        const valKhongDau = chuanHoaKhongDauAdmin(rawVal);
        const vungGoiY = document.getElementById('vungGoiYDMAdmin');
        const btnThem = document.getElementById('btnThemDMAdmin');
        const inputDM = document.getElementById('inputTenDMAdmin');

        if (!vungGoiY || !btnThem || !inputDM) return;

        if (!rawVal) {
            vungGoiY.style.display = 'none';
            vungGoiY.innerHTML = '';
            inputDM.classList.remove('is-invalid');
            btnThem.disabled = false;
            btnThem.classList.remove('opacity-50');
            return;
        }

        // 1. Kiểm tra trùng lặp chính xác tuyệt đối (không phân biệt hoa/thường)
        const trungChinhXac = dsDanhMucAdmin.find(dm =>
            dm.ten.trim().toLowerCase() === rawVal.toLowerCase()
        );

        if (trungChinhXac) {
            inputDM.classList.add('is-invalid');
            btnThem.disabled = true;
            btnThem.classList.add('opacity-50');
            vungGoiY.style.display = 'block';
            vungGoiY.innerHTML = `
            <div class="p-2 bg-danger bg-opacity-10 border border-danger rounded text-danger small d-flex align-items-center justify-content-between">
                <span>
                    Đã có danh mục <b>"${trungChinhXac.ten}"</b> (${trungChinhXac.so_sp} sản phẩm).
                </span>
                <span class="badge bg-danger text-white rounded-pill">Trùng tên</span>
            </div>
        `;
            return;
        }

        // 2. Không trùng chính xác -> bật lại nút Thêm
        inputDM.classList.remove('is-invalid');
        btnThem.disabled = false;
        btnThem.classList.remove('opacity-50');

        // 3. Tìm các danh mục gần giống hoặc chứa từ khóa
        const dsTuongTu = dsDanhMucAdmin.filter(dm => {
            const tenKhongDau = chuanHoaKhongDauAdmin(dm.ten);
            return tenKhongDau.includes(valKhongDau) || valKhongDau.includes(tenKhongDau);
        });

        if (dsTuongTu.length > 0) {
            vungGoiY.style.display = 'block';
            let htmlGoiY = `
            <div class="p-2 bg-light border rounded small text-muted">
                <div class="d-flex align-items-center gap-1 mb-1">
                    <span class="fw-semibold text-dark">Danh mục gần giống đã có:</span>
                </div>
                <div class="d-flex align-items-center gap-1 flex-wrap">
        `;
            dsTuongTu.forEach(dm => {
                htmlGoiY += `
                <button type="button" class="btn btn-sm btn-outline-success py-0 px-2 rounded-pill small fw-semibold" 
                        title="Bấm để điền nhanh" 
                        onclick="chonGoiYAdmin('${dm.ten.replace(/'/g, "\\'")}')">
                    ${dm.ten} (${dm.so_sp})
                </button>
            `;
            });
            htmlGoiY += `
                </div>
            </div>
        `;
            vungGoiY.innerHTML = htmlGoiY;
        } else {
            vungGoiY.style.display = 'none';
            vungGoiY.innerHTML = '';
        }
    }

    function chonGoiYAdmin(ten) {
        const inputDM = document.getElementById('inputTenDMAdmin');
        if (inputDM) {
            inputDM.value = ten;
            xuLyKiemTraDMAdmin(ten);
            inputDM.focus();
        }
    }

    function kiemTraFormThemDMAdmin(e) {
        const inputDM = document.getElementById('inputTenDMAdmin');
        if (!inputDM) return true;
        const rawVal = (inputDM.value || '').trim().replace(/\s+/g, ' ');
        if (!rawVal) {
            e.preventDefault();
            inputDM.classList.add('is-invalid');
            moThongBaoAdmin('Thiếu tên danh mục', 'Vui lòng nhập tên danh mục trước khi thêm.');
            inputDM.focus();
            return false;
        }

        const trungChinhXac = dsDanhMucAdmin.find(dm =>
            dm.ten.trim().toLowerCase() === rawVal.toLowerCase()
        );

        if (trungChinhXac) {
            e.preventDefault();
            inputDM.classList.add('is-invalid');
            moThongBaoAdmin('Trùng tên danh mục', `Danh mục <strong>"${trungChinhXac.ten}"</strong> đã có trong hệ thống.`);
            inputDM.focus();
            return false;
        }

        return true;
    }

    // Khởi tạo bộ lọc danh sách tài khoản (vai trò, trạng thái)
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof khoiTaoCustomSelectChoForm === 'function') {
            if (document.getElementById('loc_vai_tro_admin')) {
                khoiTaoCustomSelectChoForm('loc_vai_tro_admin');
            }
            if (document.getElementById('loc_trang_thai_admin')) {
                khoiTaoCustomSelectChoForm('loc_trang_thai_admin');
            }
        }
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>