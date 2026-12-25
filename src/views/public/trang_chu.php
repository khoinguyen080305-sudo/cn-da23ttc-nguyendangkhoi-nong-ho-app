<?php
// views/public/trang_chu.php
$dsDanhMuc = $dsDanhMuc ?? [];
$dsTinhThanh = $dsTinhThanh ?? [];
$dsNongHo = $dsNongHo ?? [];
$dsSanPham = $dsSanPham ?? [];
$tongSoSanPham = $tongSoSanPham ?? count($dsSanPham);
$tongSoTrang = $tongSoTrang ?? 1;
$trangHienTai = $trangHienTai ?? 1;
$tinhDangChon = $_GET['tinh'] ?? '';
$danhMucDangChon = (int) ($_GET['danh_muc'] ?? 0);
$nongHoDangChon = (int) ($_GET['nong_ho'] ?? 0);
$tinhTrangDangChon = trim($_GET['tinh_trang'] ?? ($_GET['trang_thai'] ?? ''));
$tuKhoa = trim($_GET['tu_khoa'] ?? '');
$sapXepRaw = trim($_GET['sap_xep'] ?? '');
$sapXepDangChon = in_array($sapXepRaw, ['gia_tang', 'gia_giam'], true) ? $sapXepRaw : '';

$tenNongHoDangChon = '';
$tinhNongHoDangChon = '';
if ($nongHoDangChon > 0) {
    foreach ($dsNongHo as $nh) {
        if ($nh['ma_nguoi_dung'] == $nongHoDangChon) {
            $tenNongHoDangChon = $nh['ho_ten'];
            $tinhNongHoDangChon = $nh['tinh'] ?? '';
            break;
        }
    }
}

$nhanTinhTrang = 'Tất cả';
if ($tinhTrangDangChon === 'con_hang') {
    $nhanTinhTrang = 'Còn hàng';
} elseif ($tinhTrangDangChon === 'sap_thu_hoach') {
    $nhanTinhTrang = 'Sắp thu hoạch';
} elseif ($tinhTrangDangChon === 'het_hang') {
    $nhanTinhTrang = 'Tạm hết hàng';
}

require_once __DIR__ . '/../layouts/header.php';
$nguoiDung = nguoi_dung_hien_tai();
$coBoLoc = !empty($tuKhoa) || !empty($tinhDangChon) || $danhMucDangChon > 0 || $nongHoDangChon > 0 || !empty($tinhTrangDangChon) || !empty($sapXepDangChon);

// Đếm số lượng tiêu chí lọc đang được chọn
$soLuongLocNangCao = ($nongHoDangChon > 0 ? 1 : 0) + (!empty($tinhDangChon) ? 1 : 0) + (!empty($tinhTrangDangChon) ? 1 : 0);
$coLocNangCao = $soLuongLocNangCao > 0;
?>

<div class="container-fluid px-2 px-sm-3 px-lg-4">
    <!-- 1. BANNER -->
    <div class="nh-app-hero mb-3 mb-md-4">
        <div class="nh-hero-card">
            <div class="nh-hero-inner">
                <!-- CỘT NỘI DUNG CHỮ BÊN TRÁI -->
                <div class="nh-hero-text-block">
                    <!-- Hàng trên: Tag Nông Sản -->
                    <div class="d-flex align-items-center mb-2 w-100">
                        <div class="nh-hero-tag-wrap m-0">
                            <span class="nh-hero-tag">
                                Nông Sản Việt
                            </span>
                            <span class="nh-hero-sunrays">
                                <span></span><span></span><span></span>
                            </span>
                        </div>
                    </div>

                    <!-- Tiêu đề 2 dòng: Trắng + Vàng Amber -->
                    <h1 class="nh-hero-title">
                        <span class="d-inline-block text-nowrap">Kết Nối Thị Trường Và</span><br>
                        <span class="text-gold d-inline-block text-nowrap">Tiêu Thụ Sản Phẩm</span>
                    </h1>

                    <!-- KHU VỰC NÚT THAO TÁC TRONG BANNER -->
                    <?php if (!co_vai_tro('admin')): ?>
                        <?php if (!da_dang_nhap()): ?>
                            <!-- TRƯỜNG HỢP 1: KHÁCH CHƯA ĐĂNG NHẬP -->
                            <div class="nh-hero-actions-unified two-btns">
                                <button type="button" class="btn nh-btn-hero-primary" onclick="moModalHuongDan()"
                                    title="Xem hướng dẫn sử dụng nhanh">
                                    <span>Hướng Dẫn Sử Dụng</span>
                                </button>
                                <a href="index.php?trang=dang_ky" class="btn nh-btn-hero-secondary"
                                    title="Đăng ký tài khoản miễn phí">
                                    <span>Tham Gia Ngay</span>
                                </a>
                            </div>
                        <?php else: ?>
                            <!-- TRƯỜNG HỢP 2: ĐÃ ĐĂNG NHẬP NÔNG HỘ HOẶC NGƯỜI MUA -->
                            <div class="nh-hero-actions-unified one-btn">
                                <button type="button" class="btn nh-btn-hero-primary" onclick="moModalHuongDan()"
                                    title="Xem cẩm nang hướng dẫn sử dụng">
                                    <span>Hướng Dẫn Sử Dụng</span>
                                </button>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
                <div class="nh-hero-visual-spacer d-none d-md-block"></div>
            </div>
        </div>
    </div>

    <!-- 2. BỘ LỌC TÌM KIẾM & DANH MỤC-->
    <div class="nh-filter-card mb-3" id="khu_vuc_nong_san">
        <form action="index.php" method="GET" id="formBoLoc">
            <?php if ($danhMucDangChon > 0): ?>
                <input type="hidden" name="danh_muc" value="<?= $danhMucDangChon ?>">
            <?php endif; ?>
            <?php if (!empty($sapXepDangChon)): ?>
                <input type="hidden" name="sap_xep" value="<?= htmlspecialchars($sapXepDangChon) ?>">
            <?php endif; ?>
            <?php if ($nongHoDangChon > 0): ?>
                <input type="hidden" name="nong_ho" value="<?= $nongHoDangChon ?>">
            <?php endif; ?>
            <?php if (!empty($tinhDangChon)): ?>
                <input type="hidden" name="tinh" value="<?= htmlspecialchars($tinhDangChon) ?>">
            <?php endif; ?>
            <?php if (!empty($tinhTrangDangChon)): ?>
                <input type="hidden" name="tinh_trang" value="<?= htmlspecialchars($tinhTrangDangChon) ?>">
            <?php endif; ?>

            <!-- HÀNG 1: Ô TÌM KIẾM GỘP CHUNG NÚT TÌM KIẾM + NÚT LỌC THÊM -->
            <div class="nh-search-bar-row">
                <div class="nh-search-box-integrated flex-grow-1">
                    <input type="text" name="tu_khoa" class="form-control nh-search-input" placeholder="Tìm nông sản..."
                        aria-label="Tìm kiếm nông sản"
                        value="<?= htmlspecialchars($tuKhoa) ?>" autocomplete="off">
                    <?php if (!empty($tuKhoa)): ?>
                        <a href="index.php?<?= http_build_query(array_diff_key($_GET, ['tu_khoa' => ''])) ?>"
                            class="nh-search-clear" title="Xóa từ khóa" aria-label="Xóa từ khóa tìm kiếm">
                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                        </a>
                    <?php endif; ?>
                    <!-- Nút Tìm kiếm -->
                    <button class="nh-btn-search-submit" type="submit" title="Tìm kiếm">
                        <i class="bi bi-search"></i>
                        <span class="d-none d-sm-inline">Tìm kiếm</span>
                    </button>
                </div>

                <!-- NÚT BẬT / TẮT BỘ LỌC -->
                <button class="nh-btn-filter-toggle <?= $coLocNangCao ? 'active' : '' ?>" type="button"
                    data-bs-toggle="collapse" data-bs-target="#boLocNangCao"
                    aria-expanded="<?= $coLocNangCao ? 'true' : 'false' ?>" aria-controls="boLocNangCao"
                    title="<?= $coLocNangCao ? 'Đang bật bộ lọc' : 'Mở rộng thêm tiêu chí lọc' ?>">
                    <i class="bi bi-sliders"></i>
                    <span class="d-none d-sm-inline">Lọc thêm</span>
                    <span class="d-inline d-sm-none">Lọc</span>
                    <?php if ($soLuongLocNangCao > 0): ?>
                        <span class="badge bg-success rounded-pill px-1.5 py-0.5"
                            style="font-size: 0.8rem;"><?= $soLuongLocNangCao ?></span>
                    <?php endif; ?>
                    <i class="bi bi-chevron-down nh-chevron-arrow"></i>
                </button>
            </div>

            <!-- HÀNG 2: 3 CỘT LỌC -->
            <div class="collapse <?= $coLocNangCao ? 'show' : '' ?>" id="boLocNangCao">
                <div class="row g-2 g-md-3 nh-filter-dropdowns-row">
                    <!-- CỘT 1: NHÀ VƯỜN -->
                    <div class="col-12 col-sm-4">
                        <label class="nh-filter-col-label">Nhà vườn</label>
                        <div class="nh-custom-select-wrapper">
                            <button type="button"
                                class="nh-custom-select-trigger <?= $nongHoDangChon > 0 ? 'active' : '' ?>"
                                id="btnNongHoFilter"
                                onclick="toggleFilterPopover(event, 'nongHoFilterMenu', 'btnNongHoFilter')"
                                aria-expanded="false" aria-haspopup="true">
                                <span
                                    class="nh-custom-select-text"><?= !empty($tenNongHoDangChon) ? htmlspecialchars($tenNongHoDangChon) : 'Tất cả' ?></span>
                                <i class="bi bi-chevron-down nh-custom-select-arrow"></i>
                            </button>
                            <div class="nh-cat-dropdown-menu nh-custom-select-menu" id="nongHoFilterMenu" role="menu">
                                <div class="nh-cat-dropdown-list">
                                    <a href="index.php?<?= http_build_query(array_merge(array_diff_key($_GET, ['nong_ho' => '']), ['trang_sp' => 1])) ?>"
                                        class="nh-cat-item <?= $nongHoDangChon == 0 ? 'active' : '' ?>" role="menuitem">
                                        <span class="nh-cat-item-name">Tất cả</span>
                                        <?php if ($nongHoDangChon == 0): ?>
                                            <i class="bi bi-check2 nh-cat-item-check"></i>
                                        <?php endif; ?>
                                    </a>
                                    <?php foreach ($dsNongHo as $nh): ?>
                                        <?php $dangChon = ($nongHoDangChon == $nh['ma_nguoi_dung']); ?>
                                        <a href="index.php?<?= http_build_query(array_merge($_GET, ['nong_ho' => $nh['ma_nguoi_dung'], 'trang_sp' => 1])) ?>"
                                            class="nh-cat-item <?= $dangChon ? 'active' : '' ?>" role="menuitem">
                                            <span class="nh-cat-item-name"><?= htmlspecialchars($nh['ho_ten']) ?></span>
                                            <?php if ($dangChon): ?>
                                                <i class="bi bi-check2 nh-cat-item-check"></i>
                                            <?php endif; ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CỘT 2: TỈNH THÀNH -->
                    <div class="col-6 col-sm-4">
                        <label class="nh-filter-col-label">Tỉnh thành</label>
                        <div class="nh-custom-select-wrapper">
                            <button type="button"
                                class="nh-custom-select-trigger <?= !empty($tinhDangChon) ? 'active' : '' ?>"
                                id="btnTinhFilter"
                                onclick="toggleFilterPopover(event, 'tinhFilterMenu', 'btnTinhFilter')"
                                aria-expanded="false" aria-haspopup="true">
                                <span
                                    class="nh-custom-select-text"><?= !empty($tinhDangChon) ? htmlspecialchars($tinhDangChon) : 'Tất cả' ?></span>
                                <i class="bi bi-chevron-down nh-custom-select-arrow"></i>
                            </button>
                            <div class="nh-cat-dropdown-menu nh-custom-select-menu" id="tinhFilterMenu" role="menu">
                                <div class="nh-cat-dropdown-list">
                                    <a href="index.php?<?= http_build_query(array_merge(array_diff_key($_GET, ['tinh' => '']), ['trang_sp' => 1])) ?>"
                                        class="nh-cat-item <?= empty($tinhDangChon) ? 'active' : '' ?>" role="menuitem">
                                        <span class="nh-cat-item-name">Tất cả</span>
                                        <?php if (empty($tinhDangChon)): ?>
                                            <i class="bi bi-check2 nh-cat-item-check"></i>
                                        <?php endif; ?>
                                    </a>
                                    <?php foreach ($dsTinhThanh as $t): ?>
                                        <?php $dangChon = ($tinhDangChon === $t); ?>
                                        <a href="index.php?<?= http_build_query(array_merge($_GET, ['tinh' => $t, 'trang_sp' => 1])) ?>"
                                            class="nh-cat-item <?= $dangChon ? 'active' : '' ?>" role="menuitem">
                                            <span class="nh-cat-item-name"><?= htmlspecialchars($t) ?></span>
                                            <?php if ($dangChon): ?>
                                                <i class="bi bi-check2 nh-cat-item-check"></i>
                                            <?php endif; ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CỘT 3: MÙA VỤ -->
                    <div class="col-6 col-sm-4">
                        <label class="nh-filter-col-label">Mùa vụ</label>
                        <div class="nh-custom-select-wrapper">
                            <button type="button"
                                class="nh-custom-select-trigger <?= !empty($tinhTrangDangChon) ? 'active' : '' ?>"
                                id="btnTinhTrangFilter"
                                onclick="toggleFilterPopover(event, 'tinhTrangFilterMenu', 'btnTinhTrangFilter')"
                                aria-expanded="false" aria-haspopup="true">
                                <span class="nh-custom-select-text"><?= htmlspecialchars($nhanTinhTrang) ?></span>
                                <i class="bi bi-chevron-down nh-custom-select-arrow"></i>
                            </button>
                            <div class="nh-cat-dropdown-menu nh-custom-select-menu" id="tinhTrangFilterMenu"
                                role="menu">
                                <div class="nh-cat-dropdown-list">
                                    <a href="index.php?<?= http_build_query(array_merge(array_diff_key($_GET, ['tinh_trang' => '', 'trang_thai' => '']), ['trang_sp' => 1])) ?>"
                                        class="nh-cat-item <?= empty($tinhTrangDangChon) ? 'active' : '' ?>"
                                        role="menuitem">
                                        <span class="nh-cat-item-name">Tất cả</span>
                                        <?php if (empty($tinhTrangDangChon)): ?>
                                            <i class="bi bi-check2 nh-cat-item-check"></i>
                                        <?php endif; ?>
                                    </a>
                                    <a href="index.php?<?= http_build_query(array_merge($_GET, ['tinh_trang' => 'con_hang', 'trang_sp' => 1])) ?>"
                                        class="nh-cat-item <?= $tinhTrangDangChon === 'con_hang' ? 'active' : '' ?>"
                                        role="menuitem">
                                        <span class="nh-cat-item-name">Còn hàng</span>
                                        <?php if ($tinhTrangDangChon === 'con_hang'): ?>
                                            <i class="bi bi-check2 nh-cat-item-check"></i>
                                        <?php endif; ?>
                                    </a>
                                    <a href="index.php?<?= http_build_query(array_merge($_GET, ['tinh_trang' => 'sap_thu_hoach', 'trang_sp' => 1])) ?>"
                                        class="nh-cat-item <?= $tinhTrangDangChon === 'sap_thu_hoach' ? 'active' : '' ?>"
                                        role="menuitem">
                                        <span class="nh-cat-item-name">Sắp thu hoạch</span>
                                        <?php if ($tinhTrangDangChon === 'sap_thu_hoach'): ?>
                                            <i class="bi bi-check2 nh-cat-item-check"></i>
                                        <?php endif; ?>
                                    </a>
                                    <a href="index.php?<?= http_build_query(array_merge($_GET, ['tinh_trang' => 'het_hang', 'trang_sp' => 1])) ?>"
                                        class="nh-cat-item <?= $tinhTrangDangChon === 'het_hang' ? 'active' : '' ?>"
                                        role="menuitem">
                                        <span class="nh-cat-item-name">Tạm hết hàng</span>
                                        <?php if ($tinhTrangDangChon === 'het_hang'): ?>
                                            <i class="bi bi-check2 nh-cat-item-check"></i>
                                        <?php endif; ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <!-- HÀNG 3: BỘ CHỌN DANH MỤC VÀ SẮP XẾP -->
        <?php
        // 1. Lọc danh sách danh mục có sản phẩm hoặc đang được chọn
        $dsDanhMucHopLe = [];
        foreach ($dsDanhMuc as $dm) {
            if (($dm['so_san_pham'] ?? 0) > 0 || $danhMucDangChon == $dm['ma_danh_muc']) {
                $dsDanhMucHopLe[] = $dm;
            }
        }

        // 2. Sắp xếp danh mục theo thứ tự số lượng sản phẩm giảm dần
        usort($dsDanhMucHopLe, function ($a, $b) {
            $soA = (int) ($a['so_san_pham'] ?? 0);
            $soB = (int) ($b['so_san_pham'] ?? 0);
            if ($soA === $soB) {
                return strcmp($a['ten_danh_muc'] ?? '', $b['ten_danh_muc'] ?? '');
            }
            return $soB <=> $soA;
        });

        // 3. Lấy thông tin danh mục đang được chọn nếu có
        $tenDanhMucDangChon = '';
        $soSanPhamDanhMucDangChon = 0;
        if ($danhMucDangChon > 0) {
            foreach ($dsDanhMucHopLe as $dm) {
                if ($dm['ma_danh_muc'] == $danhMucDangChon) {
                    $tenDanhMucDangChon = $dm['ten_danh_muc'];
                    $soSanPhamDanhMucDangChon = $dm['so_san_pham'] ?? 0;
                    break;
                }
            }
        }
        // 4. Lấy thông tin sắp xếp giá
        $nhanSapXep = 'Sắp xếp giá';
        $iconSapXep = 'bi-arrow-down-up';
        $laSapXepActive = false;

        if ($sapXepDangChon === 'gia_tang') {
            $nhanSapXep = 'Giá: Thấp → Cao';
            $iconSapXep = 'bi-sort-numeric-down';
            $laSapXepActive = true;
        } elseif ($sapXepDangChon === 'gia_giam') {
            $nhanSapXep = 'Giá: Cao → Thấp';
            $iconSapXep = 'bi-sort-numeric-down-alt';
            $laSapXepActive = true;
        }
        ?>

        <div class="nh-cat-selector-bar" id="khuVucDanhMuc">
            <!-- 1. NÚT MENU "SẮP XẾP GIÁ" KIỂU B (XỔ RA DROPDOWN: THẤP ĐẾN CAO / CAO ĐẾN THẤP) -->
            <div class="nh-cat-dropdown-wrapper" id="sortDropdownWrapper">
                <button type="button" class="nh-cat-dropdown-btn <?= $laSapXepActive ? 'active' : '' ?>"
                    id="btnSortDropdown" onclick="toggleSortDropdown(event)" aria-expanded="false" aria-haspopup="true"
                    title="Bấm để chọn cách sắp xếp giá nông sản">
                    <span><?= htmlspecialchars($nhanSapXep) ?></span>
                    <i class="bi bi-chevron-down nh-cat-arrow"></i>
                </button>

                <!-- MENU DROPDOWN SẮP XẾP GIÁ -->
                <div class="nh-cat-dropdown-menu" id="sortDropdownMenu" role="menu">
                    <div class="nh-cat-dropdown-list">
                        <!-- Tùy chọn 1: Mới nhất (Mặc định) -->
                        <?php $dangChonMoiNhat = empty($sapXepDangChon) || $sapXepDangChon === 'moi_nhat'; ?>
                        <a href="index.php?<?= http_build_query(array_merge($_GET, ['sap_xep' => '', 'trang_sp' => 1])) ?>"
                            class="nh-cat-item <?= $dangChonMoiNhat ? 'active' : '' ?>" role="menuitem">
                            <span class="nh-cat-item-name">Mới nhất (Mặc định)</span>
                            <?php if ($dangChonMoiNhat): ?>
                                <i class="bi bi-check2 nh-cat-item-check"></i>
                            <?php endif; ?>
                        </a>

                        <!-- Tùy chọn 2: Giá từ Thấp đến Cao -->
                        <?php $dangChonGiaTang = ($sapXepDangChon === 'gia_tang'); ?>
                        <a href="index.php?<?= http_build_query(array_merge($_GET, ['sap_xep' => 'gia_tang', 'trang_sp' => 1])) ?>"
                            class="nh-cat-item <?= $dangChonGiaTang ? 'active' : '' ?>" role="menuitem">
                            <span class="nh-cat-item-name">Giá: Thấp đến Cao</span>
                            <?php if ($dangChonGiaTang): ?>
                                <i class="bi bi-check2 nh-cat-item-check"></i>
                            <?php endif; ?>
                        </a>

                        <!-- Tùy chọn 3: Giá từ Cao đến Thấp -->
                        <?php $dangChonGiaGiam = ($sapXepDangChon === 'gia_giam'); ?>
                        <a href="index.php?<?= http_build_query(array_merge($_GET, ['sap_xep' => 'gia_giam', 'trang_sp' => 1])) ?>"
                            class="nh-cat-item <?= $dangChonGiaGiam ? 'active' : '' ?>" role="menuitem">
                            <span class="nh-cat-item-name">Giá: Cao đến Thấp</span>
                            <?php if ($dangChonGiaGiam): ?>
                                <i class="bi bi-check2 nh-cat-item-check"></i>
                            <?php endif; ?>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 2. NÚT MENU "DANH MỤC" KẾ BÊN (XỔ RA DROPDOWN SẮP XẾP SẢN PHẨM NHIỀU NHẤT TRƯỚC) -->
            <div class="nh-cat-dropdown-wrapper" id="catDropdownWrapper">
                <button type="button" class="nh-cat-dropdown-btn <?= $danhMucDangChon > 0 ? 'active' : '' ?>"
                    id="btnCatDropdown" onclick="toggleCatDropdown(event)" aria-expanded="false" aria-haspopup="true"
                    title="Bấm để chọn danh mục nông sản">
                    <span><?= !empty($tenDanhMucDangChon) ? htmlspecialchars($tenDanhMucDangChon) . ' (' . $soSanPhamDanhMucDangChon . ')' : 'Danh mục' ?></span>
                    <i class="bi bi-chevron-down nh-cat-arrow"></i>
                </button>

                <!-- MENU DROPDOWN XỔ XUỐNG -->
                <div class="nh-cat-dropdown-menu" id="catDropdownMenu" role="menu">
                    <div class="nh-cat-dropdown-list">
                        <!-- Tùy chọn xem tất cả bên trong dropdown -->
                        <a href="index.php?<?= http_build_query(array_merge($_GET, ['danh_muc' => 0, 'trang_sp' => 1])) ?>"
                            class="nh-cat-item <?= $danhMucDangChon === 0 ? 'active' : '' ?>" role="menuitem">
                            <span class="nh-cat-item-name">Tất cả</span>
                            <?php if ($danhMucDangChon === 0): ?>
                                <i class="bi bi-check2 nh-cat-item-check"></i>
                            <?php endif; ?>
                        </a>

                        <!-- Danh sách danh mục được sắp xếp số sản phẩm giảm dần -->
                        <?php foreach ($dsDanhMucHopLe as $dm): ?>
                            <?php $dangChon = ($danhMucDangChon == $dm['ma_danh_muc']); ?>
                            <a href="index.php?<?= http_build_query(array_merge($_GET, ['danh_muc' => $dm['ma_danh_muc'], 'trang_sp' => 1])) ?>"
                                class="nh-cat-item <?= $dangChon ? 'active' : '' ?>" role="menuitem">
                                <span class="nh-cat-item-name"><?= htmlspecialchars($dm['ten_danh_muc']) ?></span>
                                <div class="nh-cat-item-right">
                                    <span class="nh-cat-item-count"><?= $dm['so_san_pham'] ?> mặt hàng</span>
                                    <?php if ($dangChon): ?>
                                        <i class="bi bi-check2 nh-cat-item-check"></i>
                                    <?php endif; ?>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- HÀNG 4: TAGS ĐANG LỌC NẾU CÓ -->
        <?php if ($coBoLoc): ?>
            <div class="d-flex align-items-center flex-wrap gap-2 mt-3 pt-2.5 border-top">
                <span class="small text-muted fw-bold me-1 text-nowrap">Đang lọc:</span>

                <?php if (!empty($tuKhoa)): ?>
                    <span class="badge bg-light text-dark border rounded-pill fw-semibold py-1.5 px-3">
                        Từ khóa: <strong>"<?= htmlspecialchars($tuKhoa) ?>"</strong>
                        <a href="index.php?<?= http_build_query(array_diff_key($_GET, ['tu_khoa' => ''])) ?>"
                            class="text-danger text-decoration-none ms-1" aria-label="Bỏ lọc từ khóa"><span aria-hidden="true">&times;</span></a>
                    </span>
                <?php endif; ?>

                <?php if ($nongHoDangChon > 0 && !empty($tenNongHoDangChon)): ?>
                    <span class="badge bg-light text-dark border rounded-pill fw-semibold py-1.5 px-3">
                        Vườn: <strong><?= htmlspecialchars($tenNongHoDangChon) ?></strong>
                        <a href="index.php?<?= http_build_query(array_diff_key($_GET, ['nong_ho' => ''])) ?>"
                            class="text-danger text-decoration-none ms-1" aria-label="Bỏ lọc nhà vườn"><span aria-hidden="true">&times;</span></a>
                    </span>
                <?php endif; ?>

                <?php if (!empty($tinhDangChon)): ?>
                    <span class="badge bg-light text-dark border rounded-pill fw-semibold py-1.5 px-3">
                        Tỉnh: <strong><?= htmlspecialchars($tinhDangChon) ?></strong>
                        <a href="index.php?<?= http_build_query(array_diff_key($_GET, ['tinh' => ''])) ?>"
                            class="text-danger text-decoration-none ms-1" aria-label="Bỏ lọc tỉnh thành"><span aria-hidden="true">&times;</span></a>
                    </span>
                <?php endif; ?>

                <?php if (!empty($tinhTrangDangChon)): ?>
                    <?php $infoTt = dinh_dang_tinh_trang_sp($tinhTrangDangChon); ?>
                    <span class="badge bg-light text-dark border rounded-pill fw-semibold py-1.5 px-3">
                        Tình trạng: <strong><?= htmlspecialchars($infoTt['nhan']) ?></strong>
                        <a href="index.php?<?= http_build_query(array_diff_key($_GET, ['tinh_trang' => '', 'trang_thai' => ''])) ?>"
                            class="text-danger text-decoration-none ms-1" aria-label="Bỏ lọc mùa vụ"><span aria-hidden="true">&times;</span></a>
                    </span>
                <?php endif; ?>

                <?php if (!empty($sapXepDangChon)): ?>
                    <span class="badge bg-light text-dark border rounded-pill fw-semibold py-1.5 px-3">
                        Xếp giá: <strong><?= $sapXepDangChon === 'gia_tang' ? 'Thấp → Cao' : 'Cao → Thấp' ?></strong>
                        <a href="index.php?<?= http_build_query(array_diff_key($_GET, ['sap_xep' => ''])) ?>"
                            class="text-danger text-decoration-none ms-1" aria-label="Bỏ sắp xếp giá"><span aria-hidden="true">&times;</span></a>
                    </span>
                <?php endif; ?>

                <a href="index.php"
                    class="small text-danger fw-bold ms-auto text-decoration-none d-inline-flex align-items-center">
                    <i class="bi bi-trash3 me-1"></i>Xóa tất cả
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- 3. KHU VỰC KẾT QUẢ NÔNG SẢN (HỖ TRỢ CẬP NHẬT NGẦM AJAX KHÔNG LOAD LẠI TRANG) -->
    <div id="khuVucKetQuaNongSan">
        <div class="d-flex justify-content-between align-items-center mb-2 px-1">
            <div class="d-flex align-items-center gap-2">
                <h2 class="h5 fw-bold mb-0 text-dark">
                    <?php if ($nongHoDangChon > 0 && !empty($tenNongHoDangChon)): ?>
                        Nông Sản Vườn: <span class="text-success"><?= htmlspecialchars($tenNongHoDangChon) ?></span>
                    <?php else: ?>
                        Nông Sản Mở Bán
                    <?php endif; ?>
                </h2>
                <span
                    class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-0.5 fw-bold small">
                    <?= $tongSoSanPham ?> mặt hàng
                </span>
            </div>
        </div>

        <!-- 4. LƯỚI NÔNG SẢN: 2 CỘT TRÊN MOBILE, 3 CỘT TABLET, 4 CỘT DESKTOP -->
        <?php if (empty($dsSanPham)): ?>
            <div class="bg-white rounded-4 py-4 px-3 text-center border my-3 shadow-sm">
                <div class="fw-bold text-dark fs-6 mb-1">Chưa tìm thấy nông sản phù hợp</div>
                <p class="text-muted small mb-3">Hiện chưa có mặt hàng nào phù hợp với kết quả lọc tìm kiếm của bạn.</p>
                <a href="index.php" class="btn btn-clean btn-sm px-3.5 py-1.5 rounded-pill fw-bold">Xem toàn bộ nông sản</a>
            </div>
        <?php else: ?>
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-2 g-sm-3 mb-4">
                <?php foreach ($dsSanPham as $sp): ?>
                    <div class="col">
                        <div class="nh-card-product h-100 d-flex flex-column">
                            <!-- KHUNG ẢNH NÔNG SẢN -->
                            <div class="nh-card-thumb-wrap">
                                <?php $anhHienThi = duong_dan_anh_sp($sp['anh'] ?? ''); ?>
                                <a href="index.php?trang=chi_tiet&id=<?= $sp['ma_san_pham'] ?>" class="d-block w-100 h-100"
                                    title="<?= htmlspecialchars($sp['ten']) ?>">
                                    <img src="<?= $anhHienThi ?>" alt="<?= htmlspecialchars($sp['ten']) ?>"
                                        class="nh-card-thumb" loading="lazy"
                                        onerror="this.src='assets/images/nong_san_mac_dinh.svg'">
                                </a>

                                <!-- TEM TRẠNG THÁI MÙA VỤ GÓC TRÊN TRÁI -->
                                <?php
                                $ttSpInfo = dinh_dang_tinh_trang_sp($sp['tinh_trang'] ?? 'con_hang', $sp['ngay_thu_hoach'] ?? null, $sp['san_luong']);
                                ?>
                                <span class="nh-badge-glass-status <?= htmlspecialchars($ttSpInfo['tinh_trang_hien_tai']) ?>">
                                    <?= htmlspecialchars($ttSpInfo['nhan']) ?>
                                </span>

                                <!-- SẢN LƯỢNG HIỆN CÓ GÓC DƯỚI PHẢI -->
                                <span class="nh-badge-glass-stock">
                                    Còn: <?= dinh_dang_kho_thong_minh($sp['san_luong'], $sp['don_vi_san_luong']) ?>
                                </span>
                            </div>

                            <!-- THÔNG TIN NÔNG SẢN -->
                            <div class="nh-card-body p-2 p-sm-3 d-flex flex-column flex-grow-1">
                                <!-- Danh mục & Tỉnh thành -->
                                <div class="d-flex align-items-center justify-content-between mb-1 gap-1">
                                    <span
                                        class="badge bg-success-subtle text-success border border-success-subtle rounded-pill fw-bold text-truncate nh-card-category"
                                        title="<?= htmlspecialchars($sp['ten_danh_muc']) ?>">
                                        <?= htmlspecialchars($sp['ten_danh_muc']) ?>
                                    </span>
                                    <div class="text-muted d-flex align-items-center gap-1 text-truncate nh-card-location"
                                        title="<?= htmlspecialchars($sp['tinh_nong_ho'] ?? 'Toàn quốc') ?>">
                                        <b><span
                                                class="text-truncate"><?= htmlspecialchars($sp['tinh_nong_ho'] ?? 'Toàn quốc') ?></span></b>
                                    </div>
                                </div>

                                <!-- Tên Nông Sản -->
                                <h3 class="nh-card-title mb-1" title="<?= htmlspecialchars($sp['ten']) ?>">
                                    <a href="index.php?trang=chi_tiet&id=<?= $sp['ma_san_pham'] ?>"
                                        class="text-decoration-none nh-product-title-link">
                                        <?= htmlspecialchars($sp['ten']) ?>
                                    </a>
                                </h3>

                                <!-- Tên Nông Hộ và Chứng nhận (Nếu có) -->
                                <div
                                    class="d-flex align-items-center justify-content-between text-muted mb-2 gap-1 nh-card-farm">
                                    <div class="text-truncate" title="<?= htmlspecialchars($sp['ten_nong_ho']) ?>">
                                        <b><span><?= htmlspecialchars($sp['ten_nong_ho']) ?></span></b>
                                    </div>
                                    <?php if (!empty($sp['chung_nhan'])): ?>
                                        <?php $dsCnCard = dinh_dang_chung_nhan($sp['chung_nhan']); ?>
                                        <?php if (!empty($dsCnCard[0])): ?>
                                            <span
                                                class="badge <?= $dsCnCard[0]['badge_class'] ?> rounded-pill fw-bold flex-shrink-0 nh-card-cert"
                                                title="<?= htmlspecialchars($dsCnCard[0]['ten']) ?>">
                                                <?= htmlspecialchars($dsCnCard[0]['ten']) ?>
                                            </span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>

                                <!-- GIÁ BÁN VÀ NÚT MUA -->
                                <div class="mt-auto pt-2 border-top nh-card-price-row">
                                    <div class="nh-price-box">
                                        <?php if ($sp['gia'] !== null && $sp['gia'] > 0): ?>
                                            <span class="nh-price-val"><?= dinh_dang_tien($sp['gia']) ?></span>
                                            <span class="nh-price-unit">/<?= htmlspecialchars($sp['don_vi_gia']) ?></span>
                                        <?php else: ?>
                                            <span
                                                class="badge bg-warning bg-opacity-25 text-dark border border-warning px-2.5 py-1 fw-bold rounded-pill nh-card-quote">
                                                Báo giá
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <?php
                                    $hetHang = ((float) $sp['san_luong'] <= 0 || ($ttSpInfo['tinh_trang_hien_tai'] ?? '') === 'het_hang');
                                    $sapThuHoach = (!$hetHang && ($ttSpInfo['tinh_trang_hien_tai'] ?? '') === 'sap_thu_hoach');
                                    ?>
                                    <?php if ($hetHang): ?>
                                        <a href="index.php?trang=chi_tiet&id=<?= $sp['ma_san_pham'] ?>" class="nh-btn-card-sold-out"
                                            title="Nông sản này hiện đã tạm hết hàng (Bấm để xem chi tiết)">
                                            <span>Tạm hết hàng</span>
                                        </a>
                                    <?php elseif ($sapThuHoach): ?>
                                        <a href="index.php?trang=chi_tiet&id=<?= $sp['ma_san_pham'] ?>" class="nh-btn-card-preorder"
                                            title="Xem chi tiết &amp; Đặt hàng trước <?= htmlspecialchars($sp['ten']) ?>">
                                            <span>Đặt hàng</span>
                                        </a>
                                    <?php else: ?>
                                        <a href="index.php?trang=chi_tiet&id=<?= $sp['ma_san_pham'] ?>" class="nh-btn-card-buy"
                                            title="Xem chi tiết &amp; Đặt mua <?= htmlspecialchars($sp['ten']) ?>">
                                            <span>Mua</span>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- PHÂN TRANG -->
            <?php if ($tongSoTrang > 1): ?>
                <nav class="mt-3 mb-4" aria-label="Phân trang danh sách nông sản">
                    <ul class="nh-pagination">
                        <li class="nh-page-item <?= $trangHienTai <= 1 ? 'disabled' : '' ?>">
                            <a class="nh-page-link"
                                href="index.php?<?= http_build_query(array_merge($_GET, ['trang_sp' => max(1, $trangHienTai - 1)])) ?>"
                                title="Trang trước">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                        </li>
                        <?php for ($p = 1; $p <= $tongSoTrang; $p++): ?>
                            <li class="nh-page-item <?= $p === $trangHienTai ? 'active' : '' ?>">
                                <a class="nh-page-link"
                                    href="index.php?<?= http_build_query(array_merge($_GET, ['trang_sp' => $p])) ?>">
                                    <?= $p ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        <li class="nh-page-item <?= $trangHienTai >= $tongSoTrang ? 'disabled' : '' ?>">
                            <a class="nh-page-link"
                                href="index.php?<?= http_build_query(array_merge($_GET, ['trang_sp' => min($tongSoTrang, $trangHienTai + 1)])) ?>"
                                title="Trang sau">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </li>
                    </ul>
                    <div class="nh-pagination-info">
                        Trang <?= $trangHienTai ?> / <?= $tongSoTrang ?>
                    </div>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<!-- ==========================================================================
     MODAL HƯỚNG DẪN SỬ DỤNG
     - Đăng nhập Nông hộ: Chỉ hiện cẩm nang Nông hộ (ẩn Người mua & bộ chuyển tab)
     - Đăng nhập Người mua: Chỉ hiện cẩm nang Người mua (ẩn Nông hộ & bộ chuyển tab)
     - Chưa đăng nhập (khách): Hiện cả 2 cẩm nang kèm bộ chuyển tab linh hoạt
     ========================================================================== -->
<?php
$laNongHo = co_vai_tro('nong_ho');
$laNguoiMua = co_vai_tro('nguoi_mua');

if ($laNongHo) {
    $hienThiNongHo = true;
    $hienThiNguoiMua = false;
    $hienBoChuyenTab = false;
} elseif ($laNguoiMua) {
    $hienThiNongHo = false;
    $hienThiNguoiMua = true;
    $hienBoChuyenTab = false;
} else {
    // Khách chưa đăng nhập (hoặc vai trò khác như admin xem thử)
    $hienThiNongHo = true;
    $hienThiNguoiMua = true;
    $hienBoChuyenTab = true;
}
?>
<div class="nh-guide-backdrop" id="modalHuongDan" onclick="dongModalHuongDanKhiClickNgoai(event)" role="dialog"
    aria-modal="true" aria-labelledby="guideTitle">
    <div class="nh-guide-card">
        <!-- NÚT ĐÓNG Ở GÓC TRÊN BÊN PHẢI (CHUẨN CẢM ỨNG >= 36px) -->
        <button type="button" class="nh-guide-close-btn" onclick="dongModalHuongDan()" aria-label="Đóng hướng dẫn">
            <i class="bi bi-x-lg"></i>
        </button>

        <!-- PHẦN ĐẦU: TIÊU ĐỀ & GIỚI THIỆU -->
        <div class="nh-guide-header">
            <div class="nh-guide-badge">
                <?php if ($laNongHo): ?>
                    <span>Cho Nông Hộ</span>
                <?php elseif ($laNguoiMua): ?>
                    <span>Cho Người Mua</span>
                <?php else: ?>
                    <span>Cẩm Nang Bỏ Túi</span>
                <?php endif; ?>
            </div>
            <h2 class="nh-guide-title" id="guideTitle">
                <?php if ($laNongHo): ?>
                    Hướng Dẫn Cho Nông Hộ
                <?php elseif ($laNguoiMua): ?>
                    Hướng Dẫn Cho Người Mua
                <?php else: ?>
                    Hướng Dẫn Sử Dụng
                <?php endif; ?>
            </h2>
        </div>

        <?php if ($hienBoChuyenTab): ?>
            <!-- BỘ CHUYỂN TAB VAI TRÒ (CHỈ HIỂN THỊ KHI CHƯA ĐĂNG NHẬP ĐỂ KHÁCH TỰ DO CHUYỂN ĐỔI) -->
            <div class="nh-guide-role-switch">
                <button type="button" class="nh-guide-tab-btn active" id="tabNongHo" onclick="chuyenTabHuongDan('nong_ho')">
                    <span>Cho Nông Hộ</span>
                </button>
                <button type="button" class="nh-guide-tab-btn" id="tabNguoiMua" onclick="chuyenTabHuongDan('nguoi_mua')">
                    <span>Cho Người Mua</span>
                </button>
            </div>
        <?php endif; ?>

        <?php if ($hienThiNongHo): ?>
            <!-- NỘI DUNG 1: CÁC BƯỚC DÀNH CHO NÔNG HỘ -->
            <div class="nh-guide-content active" id="contentHuongDanNongHo">
                <div class="nh-guide-step-list">
                    <!-- Bước 1 -->
                    <div class="nh-guide-step-item">
                        <div class="nh-guide-step-num">1</div>
                        <div class="nh-guide-step-body">
                            <div class="nh-guide-step-title">
                                <?= $laNongHo ? 'Tài Khoản Và Thông Tin Vườn' : 'Tạo Tài Khoản Nông Hộ' ?>
                            </div>
                            <div class="nh-guide-step-text">
                                <?= $laNongHo
                                    ? 'Cập nhật đầy đủ thông tin nhà vườn, số điện thoại liên hệ và địa chỉ để tạo niềm tin với khách mua.'
                                    : 'Đăng ký tài khoản với vai trò <strong>Nông Hộ</strong>, cập nhật tên vườn và địa chỉ vườn của bạn.' ?>
                            </div>
                        </div>
                    </div>

                    <!-- Bước 2 -->
                    <div class="nh-guide-step-item">
                        <div class="nh-guide-step-num">2</div>
                        <div class="nh-guide-step-body">
                            <div class="nh-guide-step-title">Đăng Bán Nông Sản</div>
                            <div class="nh-guide-step-text">Chụp ảnh nông sản tươi ngon, nhập số lượng sẵn có và giá bán hợp
                                lý để dễ tiếp cận khách mua.</div>
                        </div>
                    </div>

                    <!-- Bước 3 -->
                    <div class="nh-guide-step-item">
                        <div class="nh-guide-step-num">3</div>
                        <div class="nh-guide-step-body">
                            <div class="nh-guide-step-title">Xác Nhận Đơn Và Giao Hàng</div>
                            <div class="nh-guide-step-text">Theo dõi thông báo đơn đặt hàng, chuẩn bị nông sản chất lượng và
                                gửi đến tay người mua an toàn.</div>
                        </div>
                    </div>
                </div>

                <!-- Nút hành động nhanh cho Nông Hộ -->
                <div class="nh-guide-actions">
                    <?php if (!da_dang_nhap()): ?>
                        <a href="index.php?trang=dang_ky" class="nh-guide-cta-btn">
                            <span>Đăng Ký Nông Hộ Ngay</span>
                            <i class="bi bi-arrow-right-short"></i>
                        </a>
                    <?php elseif ($laNongHo): ?>
                        <a href="index.php?trang=nong_ho_form_san_pham" class="nh-guide-cta-btn">
                            <span>Đăng Bán Nông Sản Mới</span>
                            <i class="bi bi-arrow-right-short"></i>
                        </a>
                    <?php else: ?>
                        <button type="button" class="nh-guide-cta-btn secondary" onclick="dongModalHuongDan()">
                            <span>Đã hiểu, đóng lại</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($hienThiNguoiMua): ?>
            <!-- NỘI DUNG 2: CÁC BƯỚC DÀNH CHO NGƯỜI MUA -->
            <div class="nh-guide-content <?= $laNguoiMua ? 'active' : '' ?>" id="contentHuongDanNguoiMua">
                <div class="nh-guide-step-list">
                    <!-- Bước 1 -->
                    <div class="nh-guide-step-item">
                        <div class="nh-guide-step-num buyer">1</div>
                        <div class="nh-guide-step-body">
                            <div class="nh-guide-step-title">Tìm Nông Sản Tươi Ngon</div>
                            <div class="nh-guide-step-text">Duyệt theo danh mục trái cây, rau củ hoặc lọc nhà vườn gần bạn
                                để tìm nông sản ngon với giá gốc.</div>
                        </div>
                    </div>

                    <!-- Bước 2 -->
                    <div class="nh-guide-step-item">
                        <div class="nh-guide-step-num buyer">2</div>
                        <div class="nh-guide-step-body">
                            <div class="nh-guide-step-title">Đặt Mua Và Thỏa Thuận</div>
                            <div class="nh-guide-step-text">Chọn số lượng mong muốn, đặt mua trực tiếp hoặc gửi tin nhắn
                                trao đổi số lượng lớn với nhà vườn.</div>
                        </div>
                    </div>

                    <!-- Bước 3 -->
                    <div class="nh-guide-step-item">
                        <div class="nh-guide-step-num buyer">3</div>
                        <div class="nh-guide-step-body">
                            <div class="nh-guide-step-title">Nhận Hàng</div>
                            <div class="nh-guide-step-text">Kiểm tra độ tươi ngon khi nhận hàng để ủng
                                hộ bà con nông dân uy tín.</div>
                        </div>
                    </div>
                </div>

                <!-- Nút hành động nhanh cho Người Mua -->
                <div class="nh-guide-actions">
                    <?php if (!da_dang_nhap()): ?>
                        <a href="index.php?trang=dang_ky" class="nh-guide-cta-btn">
                            <span>Đăng Ký Mua Nông Sản</span>
                            <i class="bi bi-arrow-right-short"></i>
                        </a>
                    <?php else: ?>
                        <button type="button" class="nh-guide-cta-btn buyer-cta"
                            onclick="dongModalHuongDan(); cuonDenKhuVucNongSan();">
                            <span>Khám Phá Nông Sản Ngay</span>
                            <i class="bi bi-arrow-down-short"></i>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- ==========================================================================
     JAVASCRIPT ĐIỀU KHIỂN MODAL HƯỚNG DẪN SỬ DỤNG
     ========================================================================== -->
<script>
    /**
     * 1. Mở hộp thoại hướng dẫn sử dụng và tạm khóa cuộn trang nền
     */
    function moModalHuongDan() {
        var modal = document.getElementById('modalHuongDan');
        if (modal) {
            modal.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }
    }

    /**
     * 2. Đóng hộp thoại hướng dẫn và cho cuộn trang lại bình thường
     */
    function dongModalHuongDan() {
        var modal = document.getElementById('modalHuongDan');
        if (modal) {
            modal.classList.remove('is-open');
            document.body.style.overflow = '';
        }
    }

    /**
     * 3. Đóng hộp thoại khi người dùng bấm ra vùng nền mờ bên ngoài
     */
    function dongModalHuongDanKhiClickNgoai(event) {
        if (event.target && event.target.id === 'modalHuongDan') {
            dongModalHuongDan();
        }
    }

    /**
     * 4. Đóng hộp thoại khi bấm phím ESC
     */
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' || event.key === 'Esc' || event.keyCode === 27) {
            dongModalHuongDan();
        }
    });

    /**
     * 5. Chuyển đổi qua lại giữa tab Nông Hộ và Người Mua
     */
    function chuyenTabHuongDan(vaiTro) {
        var tabNongHo = document.getElementById('tabNongHo');
        var tabNguoiMua = document.getElementById('tabNguoiMua');
        var contentNongHo = document.getElementById('contentHuongDanNongHo');
        var contentNguoiMua = document.getElementById('contentHuongDanNguoiMua');

        if (!tabNongHo || !tabNguoiMua || !contentNongHo || !contentNguoiMua) return;

        if (vaiTro === 'nong_ho') {
            tabNongHo.classList.add('active');
            tabNguoiMua.classList.remove('active');
            contentNongHo.classList.add('active');
            contentNguoiMua.classList.remove('active');
        } else {
            tabNguoiMua.classList.add('active');
            tabNongHo.classList.remove('active');
            contentNguoiMua.classList.add('active');
            contentNongHo.classList.remove('active');
        }
    }

    /**
     * 6. Cuộn mượt đến danh sách sản phẩm nông sản
     */
    function cuonDenKhuVucNongSan() {
        var khuVuc = document.getElementById('khu_vuc_nong_san');
        if (khuVuc) {
            khuVuc.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    /**
     * Tự động căn chỉnh vị trí Dropdown Popover (Danh mục, Sắp xếp giá, Nhà vườn, Tỉnh thành, Mùa vụ)
     */
    function fitDropdownToScreen(menu) {
        if (!menu) return;
        var parentWrapper = menu.closest('.nh-cat-dropdown-wrapper, .nh-custom-select-wrapper') || menu.parentElement;
        if (!parentWrapper) return;

        // Nếu là menu Mùa vụ hoặc menu ở cột ngoài cùng bên phải: luôn cố định canh lề phải, mở vào trong
        if (menu.id === 'tinhTrangFilterMenu' || (menu.parentElement && menu.parentElement.closest('.col-6:last-child, .col-sm-4:last-child'))) {
            menu.style.left = 'auto';
            menu.style.right = '0px';
            menu.style.maxWidth = 'min(300px, calc(100vw - 24px))';
            return;
        }

        // Reset vị trí inline
        menu.style.left = '0px';
        menu.style.right = 'auto';

        var winWidth = window.innerWidth || document.documentElement.clientWidth;
        var pad = 12; // Khoảng đệm tối thiểu 12px so với mép màn hình
        var maxAllowedW = winWidth - (pad * 2);

        menu.style.maxWidth = maxAllowedW + 'px';

        var wrapperRect = parentWrapper.getBoundingClientRect();
        var menuWidth = menu.offsetWidth;

        // Tọa độ X trên màn hình mong muốn (mặc định theo lề trái của nút bấm)
        var targetX = wrapperRect.left;
        var maxTargetX = winWidth - pad - menuWidth;

        if (targetX > maxTargetX) {
            targetX = maxTargetX;
        }
        if (targetX < pad) {
            targetX = pad;
        }

        // Chuyển đổi tọa độ X trên màn hình thành CSS left tương đối so với parentWrapper
        var relativeLeft = targetX - wrapperRect.left;
        menu.style.left = relativeLeft + 'px';
        menu.style.right = 'auto';
    }

    /**
     * Bật / Tắt Menu Popover Lọc (Dùng chung cho cả 5 menu: Sắp xếp, Danh mục, Nhà vườn, Tỉnh thành, Mùa vụ)
     */
    function toggleFilterPopover(event, menuId, btnId) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }

        // Đóng tất cả các menu popover khác đang mở
        document.querySelectorAll('.nh-cat-dropdown-menu.is-open').forEach(function (m) {
            if (m.id !== menuId) {
                m.classList.remove('is-open');
                var b = m.parentElement ? m.parentElement.querySelector('.nh-cat-dropdown-btn, .nh-custom-select-trigger') : null;
                if (b) b.setAttribute('aria-expanded', 'false');
                var w = m.closest('.nh-cat-dropdown-wrapper, .nh-custom-select-wrapper');
                if (w) w.classList.remove('is-open');
            }
        });

        var menu = document.getElementById(menuId);
        var btn = document.getElementById(btnId);
        if (!menu || !btn) return;

        var isOpen = menu.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        var wrapper = menu.closest('.nh-cat-dropdown-wrapper, .nh-custom-select-wrapper');
        if (wrapper) {
            if (isOpen) wrapper.classList.add('is-open');
            else wrapper.classList.remove('is-open');
        }

        if (isOpen) {
            fitDropdownToScreen(menu);
        }
    }

    function toggleCatDropdown(event) {
        toggleFilterPopover(event, 'catDropdownMenu', 'btnCatDropdown');
    }

    function toggleSortDropdown(event) {
        toggleFilterPopover(event, 'sortDropdownMenu', 'btnSortDropdown');
    }

    // Tự động căn lại vị trí khi xoay ngang/dọc điện thoại hoặc đổi kích thước
    window.addEventListener('resize', function () {
        var openMenu = document.querySelector('.nh-cat-dropdown-menu.is-open');
        if (openMenu) {
            fitDropdownToScreen(openMenu);
        }
    });

    // Đóng tất cả menu khi click ra bên ngoài
    document.addEventListener('click', function (event) {
        if (!event.target.closest('.nh-cat-dropdown-wrapper') && !event.target.closest('.nh-custom-select-wrapper')) {
            document.querySelectorAll('.nh-cat-dropdown-menu.is-open').forEach(function (m) {
                m.classList.remove('is-open');
                var b = m.parentElement ? m.parentElement.querySelector('.nh-cat-dropdown-btn, .nh-custom-select-trigger') : null;
                if (b) b.setAttribute('aria-expanded', 'false');
                var w = m.closest('.nh-cat-dropdown-wrapper, .nh-custom-select-wrapper');
                if (w) w.classList.remove('is-open');
            });
        }
    });

    // Đóng tất cả menu khi nhấn ESC
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' || event.key === 'Esc' || event.keyCode === 27) {
            document.querySelectorAll('.nh-cat-dropdown-menu.is-open').forEach(function (m) {
                m.classList.remove('is-open');
                var b = m.parentElement ? m.parentElement.querySelector('.nh-cat-dropdown-btn, .nh-custom-select-trigger') : null;
                if (b) b.setAttribute('aria-expanded', 'false');
                var w = m.closest('.nh-cat-dropdown-wrapper, .nh-custom-select-wrapper');
                if (w) w.classList.remove('is-open');
            });
        }
    });

    // ==============================================================================
    // 8. HỆ THỐNG LỌC & PHÂN TRANG NGẦM AJAX (GIỮ NGUYÊN VỊ TRÍ MÀN HÌNH, KHÔNG RELOAD TRANG)
    // ==============================================================================
    var dangXuLyAjax = false;

    function xuLyLocAjax(url, cuonLenDauDanhSach) {
        if (dangXuLyAjax) return;
        dangXuLyAjax = true;

        var filterCard = document.getElementById('khu_vuc_nong_san');
        var ketQua = document.getElementById('khuVucKetQuaNongSan');

        // Ghi nhớ xem bảng "Lọc thêm" (#boLocNangCao) trước đó có đang mở không
        var boLocNangCao = document.getElementById('boLocNangCao');
        var dangMoLocNangCao = boLocNangCao && boLocNangCao.classList.contains('show');

        // Đóng các dropdown popover đang mở
        document.querySelectorAll('.nh-cat-dropdown-menu.is-open').forEach(function (m) {
            m.classList.remove('is-open');
            var b = m.parentElement ? m.parentElement.querySelector('.nh-cat-dropdown-btn, .nh-custom-select-trigger') : null;
            if (b) b.setAttribute('aria-expanded', 'false');
            var w = m.closest('.nh-cat-dropdown-wrapper, .nh-custom-select-wrapper');
            if (w) w.classList.remove('is-open');
        });

        // Hiệu ứng mờ nhẹ báo hiệu đang nạp dữ liệu mượt mà
        if (ketQua) {
            ketQua.style.transition = 'opacity 0.2s ease';
            ketQua.style.opacity = '0.4';
            ketQua.style.pointerEvents = 'none';
        }

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(function (response) {
                if (!response.ok) throw new Error('Network error');
                return response.text();
            })
            .then(function (html) {
                var parser = new DOMParser();
                var doc = parser.parseFromString(html, 'text/html');

                var newFilterCard = doc.getElementById('khu_vuc_nong_san');
                var newKetQua = doc.getElementById('khuVucKetQuaNongSan');

                if (newFilterCard && filterCard) {
                    filterCard.innerHTML = newFilterCard.innerHTML;

                    // Khôi phục trạng thái mở của "Lọc thêm" nếu trước đó người dùng đang mở
                    var restoredBoLoc = filterCard.querySelector('#boLocNangCao');
                    var restoredBtn = filterCard.querySelector('.nh-btn-filter-toggle');
                    if (dangMoLocNangCao && restoredBoLoc) {
                        restoredBoLoc.classList.add('show');
                        if (restoredBtn) {
                            restoredBtn.setAttribute('aria-expanded', 'true');
                        }
                    }
                }

                if (newKetQua && ketQua) {
                    ketQua.innerHTML = newKetQua.innerHTML;
                }

                // Cập nhật đường link trên thanh URL mà KHÔNG reload trang (Back/Forward vẫn chuẩn)
                window.history.pushState({ ajaxUrl: url }, '', url);

                // Nếu người dùng bấm đổi trang ở thanh phân trang dưới cùng -> cuộn mượt lên đầu danh sách
                if (cuonLenDauDanhSach && ketQua) {
                    ketQua.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            })
            .catch(function (error) {
                console.warn('Lỗi tải AJAX, chuyển hướng truyền thống:', error);
                window.location.href = url;
            })
            .finally(function () {
                dangXuLyAjax = false;
                if (ketQua) {
                    ketQua.style.opacity = '1';
                    ketQua.style.pointerEvents = '';
                }
            });
    }

    // Lắng nghe sự kiện click các link lọc & thẻ tag bên trong #khu_vuc_nong_san
    document.addEventListener('click', function (e) {
        // 1. Click các mục trong dropdown lọc hoặc thẻ chip xóa lọc
        var linkLoc = e.target.closest('#khu_vuc_nong_san a');
        if (linkLoc && linkLoc.href) {
            if (linkLoc.target === '_blank' || linkLoc.getAttribute('href').startsWith('javascript:')) return;
            e.preventDefault();
            xuLyLocAjax(linkLoc.href, false);
            return;
        }

        // 2. Click các nút chuyển trang trong phân trang (#khuVucKetQuaNongSan)
        var linkPhanTrang = e.target.closest('#khuVucKetQuaNongSan .nh-page-link');
        if (linkPhanTrang && linkPhanTrang.href) {
            e.preventDefault();
            if (linkPhanTrang.parentElement && linkPhanTrang.parentElement.classList.contains('disabled')) return;
            xuLyLocAjax(linkPhanTrang.href, true);
            return;
        }
    });

    // Lắng nghe submit ô tìm kiếm từ khóa bên trong #formBoLoc
    document.addEventListener('submit', function (e) {
        var form = e.target.closest('#formBoLoc');
        if (!form) return;
        e.preventDefault();

        var formData = new FormData(form);
        var params = new URLSearchParams(formData);
        params.set('trang_sp', '1');

        var actionUrl = form.getAttribute('action') || 'index.php';
        var targetUrl = actionUrl.split('?')[0] + '?' + params.toString();
        xuLyLocAjax(targetUrl, false);
    });

    // Hỗ trợ nút Back / Forward trên trình duyệt
    window.addEventListener('popstate', function (e) {
        xuLyLocAjax(window.location.href, false);
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>