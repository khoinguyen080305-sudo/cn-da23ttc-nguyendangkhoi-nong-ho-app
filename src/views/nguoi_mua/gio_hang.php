<?php
// views/nguoi_mua/gio_hang.php
// Quản lý giỏ hàng thu mua - Tối ưu Mobile Cards & Bảng Desktop
$dsGioHang = $dsGioHang ?? [];

require_once __DIR__ . '/../layouts/header.php';
$tongTienTamTinh = 0;
$coMonVuotKho = false;
$coMonChoBaoGia = false;
foreach ($dsGioHang as $item) {
    $m = quy_doi_don_vi($item['san_luong'], $item['don_vi_san_luong'], $item['don_vi_gia']);
    if ((float) $item['so_luong_dat'] > $m) {
        $coMonVuotKho = true;
    }
    $giaItem = (float) ($item['gia_ap_dung'] ?? 0);
    if ($giaItem <= 0) {
        $coMonChoBaoGia = true;
    } else {
        $tongTienTamTinh += ($giaItem * (float) $item['so_luong_dat']);
    }
}
?>

<div class="container-fluid px-2 px-sm-3 px-lg-4 py-2">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
        <h1 class="h4 nh-page-title mb-0">
            Giỏ Hàng Mua (<span id="gioHangPageCount"><?= count($dsGioHang) ?></span> món)
        </h1>
        <a href="index.php" class="btn btn-outline-success btn-sm fw-bold rounded-pill">
            Tiếp Tục Chọn
        </a>
    </div>

    <?php if (empty($dsGioHang)): ?>
        <div class="bg-white rounded-4 py-4 px-3 text-center border shadow-sm my-3">
            <div class="fw-bold text-dark fs-6 mb-1">Giỏ hàng của bạn đang trống</div>
            <p class="text-muted small mb-3">Chưa có nông sản nào được thêm vào giỏ. Khám phá các mặt hàng từ bà
                con ngay!</p>
            <a href="index.php" class="btn btn-clean px-3.5 py-1.5 fw-bold rounded-pill">
                Khám Phá Sàn Nông Sản
            </a>
        </div>
    <?php else: ?>
        <form action="index.php?trang=gui_don_hang" method="POST" id="formGuiDonHang">
            <?= the_csrf_input() ?>
            <?php foreach ($dsGioHang as $sp): ?>
                <input type="hidden" name="ghi_chu_<?= $sp['ma_san_pham'] ?>"
                    id="ghi_chu_submit_<?= $sp['ma_san_pham'] ?>"
                    data-gio-hang-id="<?= (int) $sp['ma_san_pham'] ?>"
                    value="<?= htmlspecialchars($sp['ghi_chu_dat'] ?? '') ?>">
            <?php endforeach; ?>
            <div class="row g-3">
                <!-- CỘT TRÁI: DANH SÁCH SẢN PHẨM TRONG GIỎ (CARD TRÊN MOBILE, TABLE TRÊN DESKTOP) -->
                <div class="col-lg-8">
                    <!-- 1. Giao diện danh sách giỏ hàng cho màn hình điện thoại -->
                    <div class="d-block d-lg-none">
                        <?php foreach ($dsGioHang as $sp):
                            $giaHienTai = (float) ($sp['gia_ap_dung'] ?? 0);
                            $giaNiemYet = (float) ($sp['gia'] ?? 0);
                            $laChoBaoGia = ($giaHienTai <= 0);
                            $soLuong = (float) $sp['so_luong_dat'];
                            $thanhTien = $giaHienTai * $soLuong;
                            $maxMua = quy_doi_don_vi($sp['san_luong'], $sp['don_vi_san_luong'], $sp['don_vi_gia']);
                            $anhHienThi = duong_dan_anh_sp($sp['anh'] ?? '');
                            $isVuotKho = ($soLuong > $maxMua);
                            $ttGioItem = dinh_dang_tinh_trang_sp($sp['tinh_trang'] ?? 'con_hang', $sp['ngay_thu_hoach'] ?? null, $sp['san_luong']);
                            $laDatTruoc = (($ttGioItem['tinh_trang_hien_tai'] ?? '') === 'sap_thu_hoach');
                            ?>
                            <div
                                class="card mb-3 border shadow-sm overflow-hidden <?= $isVuotKho ? 'border-danger' : 'border-light-subtle' ?>"
                                style="border-radius: 15px !important;"
                                data-gio-hang-id="<?= (int) $sp['ma_san_pham'] ?>">
                                <div class="card-body p-3">
                                    <!-- Nông sản & Nhà vườn -->
                                    <div class="d-flex align-items-center gap-2.5 mb-2 pb-2 border-bottom">
                                        <img src="<?= $anhHienThi ?>" alt="<?= htmlspecialchars($sp['ten']) ?>"
                                            class="rounded-3 border flex-shrink-0"
                                            style="width: 58px; height: 58px; object-fit: cover;"
                                            onerror="this.src='assets/images/nong_san_mac_dinh.svg'">
                                        <div class="flex-grow-1 min-w-0">
                                            <h2 class="h6 fw-bold mb-1 text-dark text-truncate" style="font-size: 0.98rem;">
                                                <?= htmlspecialchars($sp['ten']) ?>
                                            </h2>
                                            <?php if ($laDatTruoc): ?>
                                                <div class="mb-1">
                                                    <span class="nh-badge-preorder-inline">
                                                        Đặt trước<?= !empty($ttGioItem['ngay_dinh_dang']) ? ' • Thu hoạch ' . htmlspecialchars($ttGioItem['ngay_dinh_dang']) : '' ?>
                                                    </span>
                                                </div>
                                            <?php endif; ?>
                                            <div class="small text-muted text-truncate mb-0.5">
                                                <?= htmlspecialchars($sp['ten_nong_ho']) ?>
                                                (<?= htmlspecialchars($sp['tinh_nong_ho'] ?? 'Toàn quốc') ?>)
                                            </div>
                                            <div class="small text-muted" style="font-size: 0.82rem;">
                                                <?= $laDatTruoc ? 'Sản lượng dự kiến:' : 'Hiện có:' ?> <strong
                                                    class="text-dark"><?= dinh_dang_kho_thong_minh($sp['san_luong'], $sp['don_vi_san_luong']) ?></strong>
                                            </div>
                                        </div>
                                        <button type="button"
                                            class="btn btn-outline-danger btn-sm rounded-pill flex-shrink-0 fw-bold nh-icon-action-btn"
                                            title="Bỏ khỏi giỏ"
                                            aria-label="Xóa <?= htmlspecialchars($sp['ten']) ?> khỏi giỏ hàng"
                                            onclick="xacNhanXoaMon(<?= $sp['ma_san_pham'] ?>, '<?= htmlspecialchars(addslashes($sp['ten'])) ?>')">
                                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                                        </button>
                                    </div>

                                    <!-- Số lượng & Giá đề xuất -->
                                    <div class="row g-2 mb-2">
                                        <div class="col-6">
                                            <label for="sl_m_<?= $sp['ma_san_pham'] ?>" class="form-label small text-muted fw-bold mb-1">
                                                <?= $laDatTruoc ? 'Số lượng đặt trước:' : 'Số lượng mua:' ?>
                                            </label>
                                            <div class="input-group input-group-sm">
                                                <button type="button" class="btn btn-outline-secondary fw-bold px-2.5"
                                                    style="min-height: 38px;" aria-label="Giảm số lượng <?= htmlspecialchars($sp['ten']) ?>"
                                                    onclick="tangGiamSoLuongGioHang(<?= $sp['ma_san_pham'] ?>, -1)">−</button>
                                                <input type="number" inputmode="decimal" step="any" min="0.01" max="<?= (float) $maxMua ?>"
                                                    data-max="<?= (float) $maxMua ?>" data-id="<?= $sp['ma_san_pham'] ?>"
                                                    id="sl_m_<?= $sp['ma_san_pham'] ?>" value="<?= (float) $soLuong ?>"
                                                    class="form-control fw-bold text-center nh-input-sl <?= $isVuotKho ? 'is-invalid' : '' ?>"
                                                    style="min-height: 38px;"
                                                    oninput="dongBoSoLuong(<?= $sp['ma_san_pham'] ?>, this.value, 'mobile')"
                                                    onchange="xuLyDoiSoLuong(<?= $sp['ma_san_pham'] ?>, 'mobile')">
                                                <button type="button" class="btn btn-outline-secondary fw-bold px-2.5"
                                                    style="min-height: 38px;" aria-label="Tăng số lượng <?= htmlspecialchars($sp['ten']) ?>"
                                                    onclick="tangGiamSoLuongGioHang(<?= $sp['ma_san_pham'] ?>, 1)">+</button>
                                                <span
                                                    class="input-group-text bg-success bg-opacity-10 text-success fw-bold"><?= htmlspecialchars($sp['don_vi_gia']) ?></span>
                                            </div>
                                            <div id="canhBaoVuotKho_m_<?= $sp['ma_san_pham'] ?>"
                                                class="text-danger small mt-1 <?= $isVuotKho ? '' : 'd-none' ?>"
                                                style="font-size: 0.82rem;">
                                                Vườn chỉ còn tối đa <?= dinh_dang_so_luong($maxMua) ?>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <label for="gia_m_<?= $sp['ma_san_pham'] ?>" class="form-label small text-muted fw-bold mb-1">Giá đề xuất (đ):</label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" inputmode="decimal" step="any" min="0" id="gia_m_<?= $sp['ma_san_pham'] ?>"
                                                    value="<?= $giaHienTai > 0 ? (float) $giaHienTai : '' ?>"
                                                    placeholder="<?= $giaNiemYet > 0 ? 'Giá đề xuất' : 'Chờ báo giá' ?>" class="form-control fw-bold text-success"
                                                    oninput="dongBoGia(<?= $sp['ma_san_pham'] ?>, this.value, 'mobile')"
                                                    onchange="capNhatMon(<?= $sp['ma_san_pham'] ?>, 'mobile')">
                                                <span
                                                    class="input-group-text bg-light fw-bold text-muted small">/<?= htmlspecialchars($sp['don_vi_gia']) ?></span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Ghi chú đóng gói / giao hàng -->
                                    <div class="mb-2">
                                        <input type="text"
                                            id="ghi_chu_m_<?= $sp['ma_san_pham'] ?>"
                                            class="form-control form-control-sm"
                                            value="<?= htmlspecialchars($sp['ghi_chu_dat'] ?? '') ?>"
                                            aria-label="Ghi chú đóng gói, nơi giao cho <?= htmlspecialchars($sp['ten']) ?>"
                                            placeholder="<?= $laDatTruoc ? 'Ví dụ: Đặt giữ trước, hẹn cắt vào ngày thu hoạch...' : 'Ghi chú đóng gói, nơi giao (tùy chọn)...' ?>"
                                            oninput="dongBoGhiChu(<?= $sp['ma_san_pham'] ?>, this.value, 'mobile')">
                                    </div>

                                    <!-- Thành tiền -->
                                    <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                                        <span class="small text-muted fw-bold">Thành tiền:</span>
                                        <div id="thanhTienMobile_<?= (int) $sp['ma_san_pham'] ?>">
                                            <?php if ($laChoBaoGia): ?>
                                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1 rounded-pill fw-bold">Chờ báo giá</span>
                                            <?php else: ?>
                                                <span class="fw-bold text-success fs-5"><?= dinh_dang_tien($thanhTien) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- 2. GIAO DIỆN BẢNG TRÊN MÁY TÍNH / MÀN HÌNH LỚN -->
                    <div class="bg-white border shadow-sm p-3 d-none d-lg-block" style="border-radius: 15px !important;">
                        <div class="table-responsive">
                            <table class="table align-middle table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="min-width: 240px;">Nông Sản &amp; Nhà Vườn</th>
                                        <th style="width: 160px;">Số Lượng</th>
                                        <th style="min-width: 180px;">Giá Đề Xuất (đ)</th>
                                        <th style="min-width: 140px;">Tạm Tính</th>
                                        <th style="width: 50px;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($dsGioHang as $sp):
                                        $giaHienTai = (float) ($sp['gia_ap_dung'] ?? 0);
                                        $giaNiemYet = (float) ($sp['gia'] ?? 0);
                                        $laChoBaoGia = ($giaHienTai <= 0);
                                        $soLuong = (float) $sp['so_luong_dat'];
                                        $thanhTien = $giaHienTai * $soLuong;
                                        $maxMua = quy_doi_don_vi($sp['san_luong'], $sp['don_vi_san_luong'], $sp['don_vi_gia']);
                                        $anhHienThi = duong_dan_anh_sp($sp['anh'] ?? '');
                                        $isVuotKho = ($soLuong > $maxMua);
                                        $ttGioItem = dinh_dang_tinh_trang_sp($sp['tinh_trang'] ?? 'con_hang', $sp['ngay_thu_hoach'] ?? null, $sp['san_luong']);
                                        $laDatTruoc = (($ttGioItem['tinh_trang_hien_tai'] ?? '') === 'sap_thu_hoach');
                                        ?>
                                        <tr data-gio-hang-id="<?= (int) $sp['ma_san_pham'] ?>">
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="<?= $anhHienThi ?>" alt="<?= htmlspecialchars($sp['ten']) ?>"
                                                        class="rounded border"
                                                        style="width: 54px; height: 54px; object-fit: cover;"
                                                        onerror="this.src='assets/images/nong_san_mac_dinh.svg'">
                                                    <div>
                                                        <h2 class="h6 fw-bold text-dark mb-1 text-truncate"
                                                            style="max-width: 220px;">
                                                            <?= htmlspecialchars($sp['ten']) ?>
                                                        </h2>
                                                        <?php if ($laDatTruoc): ?>
                                                            <div class="mb-1">
                                                                <span class="nh-badge-preorder-inline">
                                                                    Đặt trước<?= !empty($ttGioItem['ngay_dinh_dang']) ? ' • Thu hoạch ' . htmlspecialchars($ttGioItem['ngay_dinh_dang']) : '' ?>
                                                                </span>
                                                            </div>
                                                        <?php endif; ?>
                                                        <div class="text-muted small">
                                                            <strong><?= htmlspecialchars($sp['ten_nong_ho']) ?></strong>
                                                            (<?= htmlspecialchars($sp['tinh_nong_ho'] ?? 'Toàn quốc') ?>)
                                                        </div>
                                                        <div class="text-muted small">
                                                            <?= $laDatTruoc ? 'Sản lượng dự kiến:' : 'Hiện có:' ?>
                                                            <strong><?= dinh_dang_kho_thong_minh($sp['san_luong'], $sp['don_vi_san_luong']) ?></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>

                                            <td style="min-width: 170px;">
                                                <div class="input-group">
                                                    <input type="number" inputmode="decimal" step="any" min="0.01" max="<?= (float) $maxMua ?>"
                                                        data-max="<?= (float) $maxMua ?>" data-id="<?= $sp['ma_san_pham'] ?>"
                                                        id="sl_<?= $sp['ma_san_pham'] ?>" value="<?= (float) $soLuong ?>"
                                                        aria-label="Số lượng mua <?= htmlspecialchars($sp['ten']) ?>"
                                                        class="form-control fw-bold text-center nh-input-sl <?= $isVuotKho ? 'is-invalid' : '' ?>"
                                                        oninput="dongBoSoLuong(<?= $sp['ma_san_pham'] ?>, this.value, 'desktop')"
                                                        onchange="xuLyDoiSoLuong(<?= $sp['ma_san_pham'] ?>, 'desktop')">
                                                    <span
                                                        class="input-group-text bg-success bg-opacity-10 text-success fw-bold"><?= htmlspecialchars($sp['don_vi_gia']) ?></span>
                                                </div>
                                                <div id="canhBaoVuotKho_<?= $sp['ma_san_pham'] ?>"
                                                    class="text-danger small mt-1 <?= $isVuotKho ? '' : 'd-none' ?>"
                                                    style="font-size: 0.82rem;">
                                                    Vườn chỉ còn tối đa <?= dinh_dang_so_luong($maxMua) ?>
                                                    <?= htmlspecialchars($sp['don_vi_gia']) ?>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="input-group mb-1">
                                                    <input type="number" inputmode="decimal" step="any" min="0" id="gia_<?= $sp['ma_san_pham'] ?>"
                                                        value="<?= $giaHienTai > 0 ? (float) $giaHienTai : '' ?>"
                                                        aria-label="Giá đề xuất cho <?= htmlspecialchars($sp['ten']) ?>"
                                                        placeholder="<?= $giaNiemYet > 0 ? 'Nhập giá' : 'Chờ báo giá' ?>" class="form-control fw-bold text-success"
                                                        oninput="dongBoGia(<?= $sp['ma_san_pham'] ?>, this.value, 'desktop'); capNhatTienPreviewGioHang(this, 'preview_gia_<?= $sp['ma_san_pham'] ?>', <?= (float) $giaNiemYet ?>)"
                                                        onchange="capNhatMon(<?= $sp['ma_san_pham'] ?>, 'desktop')">
                                                    <span
                                                        class="input-group-text bg-light fw-bold text-muted">/<?= htmlspecialchars($sp['don_vi_gia']) ?></span>
                                                </div>
                                                <div id="preview_gia_<?= $sp['ma_san_pham'] ?>">
                                                    <?php if ($laChoBaoGia): ?>
                                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2 py-0.5 fw-bold">Chờ báo giá</span>
                                                    <?php else: ?>
                                                        <span class="currency-preview-badge"><?= dinh_dang_tien($giaHienTai) ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>

                                            <td>
                                                <div id="thanhTienDesktop_<?= (int) $sp['ma_san_pham'] ?>">
                                                    <?php if ($laChoBaoGia): ?>
                                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1 rounded-pill fw-bold">Chờ báo giá</span>
                                                    <?php else: ?>
                                                        <div class="fw-bold text-success fs-5">
                                                            <?= dinh_dang_tien($thanhTien) ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </td>

                                            <td class="text-end">
                                                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill fw-bold nh-icon-action-btn"
                                                    title="Bỏ khỏi giỏ"
                                                    aria-label="Xóa <?= htmlspecialchars($sp['ten']) ?> khỏi giỏ hàng"
                                                    onclick="xacNhanXoaMon(<?= $sp['ma_san_pham'] ?>, '<?= htmlspecialchars(addslashes($sp['ten'])) ?>')">
                                                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr data-gio-hang-id="<?= (int) $sp['ma_san_pham'] ?>">
                                            <td colspan="5" class="pt-0 pb-3 border-bottom">
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light fw-bold text-muted">Ghi chú:</span>
                                                    <input type="text"
                                                        id="ghi_chu_<?= $sp['ma_san_pham'] ?>"
                                                        class="form-control"
                                                        value="<?= htmlspecialchars($sp['ghi_chu_dat'] ?? '') ?>"
                                                        aria-label="Ghi chú cho <?= htmlspecialchars($sp['ten']) ?>"
                                                        placeholder="<?= $laDatTruoc ? 'Ví dụ: Đặt giữ trước, hẹn cắt vào ngày thu hoạch...' : 'Ví dụ: Giao vào sáng sớm, đóng thùng xốp giúp tôi...' ?>"
                                                        oninput="dongBoGhiChu(<?= $sp['ma_san_pham'] ?>, this.value, 'desktop')">
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- CỘT PHẢI: TỔNG KẾT ĐƠN HÀNG & NÚT GỬI ĐƠN -->
                <div class="col-lg-4">
                    <div class="bg-white border shadow-sm p-3 p-md-4 sticky-top" style="top: 80px; border-radius: 15px !important;">
                        <h2 class="h5 fw-bold mb-3 text-dark border-bottom pb-2">
                            Tóm Tắt Đơn Thu Mua
                        </h2>

                        <div class="d-flex justify-content-between text-muted fs-6 mb-2">
                            <span>Số loại nông sản:</span>
                            <strong id="gioHangSoLoai" class="text-dark fs-5"><?= count($dsGioHang) ?> loại</strong>
                        </div>

                        <div class="mb-3 pt-3 border-top">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <span class="fw-bold text-dark fs-5">Tổng cộng dự kiến:</span>
                                <span id="gioHangTongTien" class="<?= $tongTienTamTinh > 0 ? 'fs-2 fw-bold text-success' : 'fs-5 fw-bold text-warning-emphasis' ?>">
                                    <?= $tongTienTamTinh > 0 ? dinh_dang_tien($tongTienTamTinh) : 'Chờ báo giá' ?>
                                </span>
                            </div>
                            <div id="gioHangChuThichBaoGia" class="text-end text-muted small mt-1 <?= ($coMonChoBaoGia && $tongTienTamTinh > 0) ? '' : 'd-none' ?>">Chưa tính các món chờ báo giá</div>
                        </div>

                        <?php
                        $ndHienTai = nguoi_dung_hien_tai();
                        $tinhMacDinh = trim($ndHienTai['tinh'] ?? '');
                        $phuongXaMacDinh = trim($ndHienTai['phuong_xa'] ?? '');
                        $diaChiMacDinh = trim($ndHienTai['dia_chi'] ?? '');
                        $diaChiDayDuMacDinh = dinh_dang_dia_chi_day_du($diaChiMacDinh, $phuongXaMacDinh, $tinhMacDinh);
                        $thieuDiaChi = ($tinhMacDinh === '' || $phuongXaMacDinh === '' || $diaChiMacDinh === '');
                        ?>
                        <div class="p-3 mb-3 bg-light border small" style="border-radius: 12px;">
                            <div class="d-flex align-items-center justify-content-between mb-1.5">
                                <span class="fw-bold text-dark">Địa chỉ nhận hàng:</span>
                                <button type="button" id="btnToggleSuaDiaChi"
                                    class="btn btn-link p-0 text-success text-decoration-none fw-bold small"
                                    onclick="toggleSuaDiaChiNhan()">
                                    <?= $thieuDiaChi ? 'Thu gọn' : 'Chỉnh sửa' ?>
                                </button>
                            </div>
                            <div class="fw-bold text-dark mb-0.5"><?= htmlspecialchars($ndHienTai['ho_ten'] ?? '') ?> -
                                <span class="text-muted"><?= htmlspecialchars($ndHienTai['sdt'] ?? '') ?></span>
                            </div>
                            <div id="hienThiDiaChiNhan" class="text-muted <?= $thieuDiaChi ? 'd-none' : '' ?>" style="line-height: 1.4;">
                                <?= htmlspecialchars($diaChiDayDuMacDinh ?: 'Chưa cập nhật địa chỉ') ?>
                            </div>
                            <div id="khungSuaDiaChiNhan" class="mt-2 <?= $thieuDiaChi ? '' : 'd-none' ?>">
                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <label for="tinh_nhan" class="form-label fw-semibold text-dark mb-1" style="font-size: 0.85rem;">Tỉnh / TP <span class="text-danger">*</span></label>
                                        <select name="tinh_nhan" id="tinh_nhan" class="form-select form-select-sm fw-semibold" style="border-radius: 8px;" required>
                                            <option value="">Chọn Tỉnh/TP</option>
                                            <?php if (!empty($tinhMacDinh) && !in_array($tinhMacDinh, TINH_THANH)): ?>
                                                <option value="<?= htmlspecialchars($tinhMacDinh) ?>" selected><?= htmlspecialchars($tinhMacDinh) ?></option>
                                            <?php endif; ?>
                                            <?php foreach (TINH_THANH as $t): ?>
                                                <option value="<?= htmlspecialchars($t) ?>" <?= $tinhMacDinh === $t ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($t) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label for="phuong_xa_nhan" class="form-label fw-semibold text-dark mb-1" style="font-size: 0.85rem;">Phường / Xã <span class="text-danger">*</span></label>
                                        <select name="phuong_xa_nhan" id="phuong_xa_nhan" class="form-select form-select-sm fw-semibold" style="border-radius: 8px;" required disabled>
                                            <option value="">Chọn Tỉnh/TP trước</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label for="dia_chi_nhan" class="form-label fw-semibold text-dark mb-1" style="font-size: 0.85rem;">Địa chỉ chi tiết nhận hàng <span class="text-danger">*</span></label>
                                    <input type="text" name="dia_chi_nhan" id="dia_chi_nhan"
                                        class="form-control form-control-sm" style="border-radius: 8px;"
                                        value="<?= htmlspecialchars($diaChiMacDinh) ?>"
                                        placeholder="Số nhà, đường, ấp/khu phố..." required>
                                </div>
                            </div>
                        </div>

                        <div class="p-3 mb-3 bg-light border small text-muted" style="border-radius: 12px;">
                            Đơn hàng sẽ được chuyển đến từng nông hộ tương ứng để hai bên thỏa thuận giá và chốt đơn.
                        </div>

                        <div id="thongBaoLoiGioHang"
                            class="alert alert-danger py-2 px-3 small mb-3 <?= $coMonVuotKho ? '' : 'd-none' ?>" style="border-radius: 12px;">
                            Có sản phẩm vượt quá sản lượng kho. Vui lòng điều chỉnh lại trước khi gửi đơn.
                        </div>

                        <button type="button" id="btnGuiDonHang"
                            class="btn btn-clean btn-lg w-100 py-2.5 fw-bold fs-6 rounded-pill shadow <?= $coMonVuotKho ? 'disabled opacity-50' : '' ?>"
                            onclick="xacNhanGuiDonHang()">
                            Gửi Đơn Thu Mua
                        </button>
                    </div>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<!-- FORM ẨN DÙNG ĐỂ CẬP NHẬT GIỎ HÀNG -->
<form id="formCapNhatGioHang" action="index.php?trang=cap_nhat_gio_hang" method="POST" style="display:none;">
    <?= the_csrf_input() ?>
    <input type="hidden" name="ma_san_pham" id="formCapNhatMaSP">
    <input type="hidden" name="so_luong" id="formCapNhatSoLuong">
    <input type="hidden" name="gia_de_nghi" id="formCapNhatGia">
</form>

<script>
    // Đồng bộ giá trị giữa mobile và desktop inputs
    function dongBoSoLuong(maSanPham, giaTri, nguon) {
        if (nguon === 'mobile') {
            const desktopInput = document.getElementById('sl_' + maSanPham);
            if (desktopInput) desktopInput.value = giaTri;
        } else if (nguon === 'desktop') {
            const mobileInput = document.getElementById('sl_m_' + maSanPham);
            if (mobileInput) mobileInput.value = giaTri;
        } else {
            const desktopInput = document.getElementById('sl_' + maSanPham);
            const mobileInput = document.getElementById('sl_m_' + maSanPham);
            if (desktopInput) desktopInput.value = giaTri;
            if (mobileInput) mobileInput.value = giaTri;
        }
        kiemTraSoLuongItem(maSanPham);
    }

    function dongBoGia(maSanPham, giaTri, nguon) {
        if (nguon === 'mobile') {
            const desktopInput = document.getElementById('gia_' + maSanPham);
            if (desktopInput) desktopInput.value = giaTri;
        } else if (nguon === 'desktop') {
            const mobileInput = document.getElementById('gia_m_' + maSanPham);
            if (mobileInput) mobileInput.value = giaTri;
        }
    }

    function dongBoGhiChu(maSanPham, giaTri, nguon) {
        const submitInput = document.getElementById('ghi_chu_submit_' + maSanPham);
        if (submitInput) submitInput.value = giaTri;
        if (nguon === 'mobile') {
            const desktopInput = document.getElementById('ghi_chu_' + maSanPham);
            if (desktopInput) desktopInput.value = giaTri;
        } else if (nguon === 'desktop') {
            const mobileInput = document.getElementById('ghi_chu_m_' + maSanPham);
            if (mobileInput) mobileInput.value = giaTri;
        }
    }

    function dongBoTatCaGhiChuTruocKhiGui() {
        const isDesktop = window.innerWidth >= 992;
        document.querySelectorAll('input[id^="ghi_chu_submit_"]').forEach(function (submitEl) {
            const id = submitEl.id.replace('ghi_chu_submit_', '');
            const mobileEl = document.getElementById('ghi_chu_m_' + id);
            const desktopEl = document.getElementById('ghi_chu_' + id);
            const primaryEl = isDesktop ? (desktopEl || mobileEl) : (mobileEl || desktopEl);
            const fallbackEl = isDesktop ? mobileEl : desktopEl;
            submitEl.value = (primaryEl && primaryEl.value) ? primaryEl.value : ((fallbackEl && fallbackEl.value) || submitEl.value || '');
        });
    }

    function tangGiamSoLuongGioHang(maSanPham, delta) {
        const mobileInput = document.getElementById('sl_m_' + maSanPham);
        if (!mobileInput) return;
        const max = parseFloat(mobileInput.getAttribute('data-max')) || 999999;
        const cur = parseFloat(mobileInput.value) || 0;
        let next = Math.round((cur + delta) * 100) / 100;
        if (next < 0.1) next = 0.1;
        if (next > max) next = max;
        mobileInput.value = next;
        dongBoSoLuong(maSanPham, next, 'mobile');
        xuLyDoiSoLuong(maSanPham, 'mobile');
    }

    function thoatHtmlGioHang(str) {
        return String(str ?? '').replace(/[&<>"']/g, function (c) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c];
        });
    }

    // Cập nhật preview tiền VND khi gõ (đặt tên riêng tránh bị app.js ghi đè)
    function capNhatTienPreviewGioHang(input, previewId, giaNiemYet = 0) {
        const previewEl = document.getElementById(previewId);
        if (!previewEl) return;
        const val = parseFloat(input.value) || 0;
        if (val > 0) {
            previewEl.innerHTML = `<span class="currency-preview-badge">${new Intl.NumberFormat('vi-VN').format(val)} đ</span>`;
        } else if (Number(giaNiemYet) > 0) {
            previewEl.innerHTML = `<span class="currency-preview-badge text-muted">Theo giá nhà vườn đăng</span>`;
        } else {
            previewEl.innerHTML = `<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2 py-0.5 fw-bold">Chờ báo giá</span>`;
        }
    }

    // Kiểm tra ngay khi người dùng gõ số lượng xem có vượt hàng trong vườn không
    function kiemTraSoLuongItem(maSanPham) {
        const input = document.getElementById('sl_' + maSanPham);
        const inputM = document.getElementById('sl_m_' + maSanPham);
        const canhBao = document.getElementById('canhBaoVuotKho_' + maSanPham);
        const canhBaoM = document.getElementById('canhBaoVuotKho_m_' + maSanPham);

        const targetInput = input || inputM;
        if (!targetInput) return false;

        const val = parseFloat(targetInput.value) || 0;
        const max = parseFloat(targetInput.getAttribute('data-max')) || 0;
        const vuotKho = (val > max || val <= 0);

        if (input) {
            if (vuotKho) input.classList.add('is-invalid');
            else input.classList.remove('is-invalid');
        }
        if (inputM) {
            if (vuotKho) inputM.classList.add('is-invalid');
            else inputM.classList.remove('is-invalid');
        }

        if (canhBao) {
            if (vuotKho && val > max) canhBao.classList.remove('d-none');
            else canhBao.classList.add('d-none');
        }
        if (canhBaoM) {
            if (vuotKho && val > max) canhBaoM.classList.remove('d-none');
            else canhBaoM.classList.add('d-none');
        }

        kiemTraTongTheGioHang();
        return val <= max && val > 0;
    }

    // Kiểm tra toàn bộ giỏ hàng và khóa/mở nút gửi đơn
    function kiemTraTongTheGioHang() {
        const checkedIds = new Set();
        const slInputs = document.querySelectorAll('.nh-input-sl');
        let hopLe = true;

        slInputs.forEach(input => {
            const id = input.getAttribute('data-id');
            if (id && !checkedIds.has(id)) {
                checkedIds.add(id);
                const val = parseFloat(input.value) || 0;
                const max = parseFloat(input.getAttribute('data-max')) || 0;
                if (val <= 0 || val > max) {
                    hopLe = false;
                }
            }
        });

        const btnGui = document.getElementById('btnGuiDonHang');
        const alertBox = document.getElementById('thongBaoLoiGioHang');

        if (btnGui) {
            if (!hopLe) {
                btnGui.classList.add('disabled', 'opacity-50');
                btnGui.setAttribute('aria-disabled', 'true');
            } else {
                btnGui.classList.remove('disabled', 'opacity-50');
                btnGui.removeAttribute('aria-disabled');
            }
        }

        if (alertBox) {
            if (!hopLe) {
                alertBox.classList.remove('d-none');
            } else {
                alertBox.classList.add('d-none');
            }
        }

        return hopLe;
    }

    // Xử lý khi thay đổi số lượng: chỉ submit cập nhật nếu số lượng hợp lệ
    function xuLyDoiSoLuong(maSanPham, nguon) {
        const hopLe = kiemTraSoLuongItem(maSanPham);
        if (hopLe) {
            capNhatMon(maSanPham, nguon);
        }
    }

    // Cập nhật số lượng hoặc giá đề xuất trong giỏ qua AJAX (giữ nguyên toàn bộ ghi chú & trạng thái đang gõ)
    function capNhatMon(maSanPham, nguon) {
        let inputSl = (nguon === 'mobile')
            ? (document.getElementById('sl_m_' + maSanPham) || document.getElementById('sl_' + maSanPham))
            : (document.getElementById('sl_' + maSanPham) || document.getElementById('sl_m_' + maSanPham));

        let inputGia = (nguon === 'mobile')
            ? (document.getElementById('gia_m_' + maSanPham) || document.getElementById('gia_' + maSanPham))
            : (document.getElementById('gia_' + maSanPham) || document.getElementById('gia_m_' + maSanPham));

        if (!inputSl) return;

        const val = parseFloat(inputSl.value) || 0;
        const max = parseFloat(inputSl.getAttribute('data-max')) || 0;
        if (val > max || val <= 0) {
            kiemTraSoLuongItem(maSanPham);
            return;
        }

        dongBoTatCaGhiChuTruocKhiGui();

        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const formData = new FormData();
        formData.append('csrf_token', token);
        formData.append('ajax', '1');
        formData.append('ma_san_pham', maSanPham);
        formData.append('so_luong', inputSl.value);
        formData.append('gia_de_nghi', inputGia ? inputGia.value : '');

        document.querySelectorAll('input[id^="ghi_chu_submit_"]').forEach(function (submitEl) {
            const idMon = submitEl.id.replace('ghi_chu_submit_', '');
            formData.append('ghi_chu_tat_ca[' + idMon + ']', submitEl.value || '');
        });

        fetch('index.php?trang=cap_nhat_gio_hang&ajax=1', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (!data || !data.success) {
                if (data && data.so_luong_cu !== undefined && parseFloat(data.so_luong_cu) > 0) {
                    dongBoSoLuong(maSanPham, data.so_luong_cu, 'sync');
                }
                if (typeof hienThiToast === 'function') {
                    hienThiToast('error', 'Cập nhật giỏ hàng', (data && data.message) || 'Không thể cập nhật số lượng.');
                }
                return;
            }

            const htmlChoBaoGia = '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1 rounded-pill fw-bold">Chờ báo giá</span>';
            const elMobile = document.getElementById('thanhTienMobile_' + maSanPham);
            const elDesktop = document.getElementById('thanhTienDesktop_' + maSanPham);

            if (data.co_gia_mon) {
                const txtAnToan = thoatHtmlGioHang(data.thanh_tien_text);
                if (elMobile) elMobile.innerHTML = `<span class="fw-bold text-success fs-5">${txtAnToan}</span>`;
                if (elDesktop) elDesktop.innerHTML = `<div class="fw-bold text-success fs-5">${txtAnToan}</div>`;
            } else {
                if (elMobile) elMobile.innerHTML = htmlChoBaoGia;
                if (elDesktop) elDesktop.innerHTML = htmlChoBaoGia;
            }

            const tongTienEl = document.getElementById('gioHangTongTien');
            if (tongTienEl && data.tong_tien_text) {
                tongTienEl.textContent = data.tong_tien_text;
                if (Number(data.tong_tien) > 0) {
                    tongTienEl.className = 'fs-2 fw-bold text-success';
                } else {
                    tongTienEl.className = 'fs-5 fw-bold text-warning-emphasis';
                }
            }

            const chuThichEl = document.getElementById('gioHangChuThichBaoGia');
            if (chuThichEl) {
                chuThichEl.classList.toggle('d-none', !(data.co_mon_cho_bao_gia && Number(data.tong_tien) > 0));
            }
        })
        .catch(function () {
            // Dự phòng: nếu lỗi AJAX thì gửi form bình thường để không mất ghi chú
            const formAn = document.getElementById('formCapNhatGioHang');
            formAn.querySelectorAll('.nh-hidden-ghi-chu-tmp').forEach(el => el.remove());
            document.querySelectorAll('input[id^="ghi_chu_submit_"]').forEach(function (submitEl) {
                const idMon = submitEl.id.replace('ghi_chu_submit_', '');
                const h = document.createElement('input');
                h.type = 'hidden';
                h.className = 'nh-hidden-ghi-chu-tmp';
                h.name = 'ghi_chu_tat_ca[' + idMon + ']';
                h.value = submitEl.value || '';
                formAn.appendChild(h);
            });
            document.getElementById('formCapNhatMaSP').value = maSanPham;
            document.getElementById('formCapNhatSoLuong').value = inputSl.value;
            document.getElementById('formCapNhatGia').value = inputGia ? inputGia.value : '';
            formAn.submit();
        });
    }

    // Hỏi xác nhận trước khi xóa món khỏi giỏ bằng AJAX
    function xacNhanXoaMon(maSanPham, tenSanPham) {
        moModalXacNhan(
            'Bỏ Nông Sản Khỏi Giỏ',
            `Bạn có chắc chắn muốn bỏ nông sản <strong>${thoatHtmlGioHang(tenSanPham)}</strong> khỏi giỏ hàng thu mua?`,
            function () {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const formData = new FormData();
                formData.append('id', maSanPham);
                formData.append('ajax', '1');
                formData.append('csrf_token', token);

                fetch('index.php?trang=xoa_gio_hang', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': token
                    },
                    body: formData
                })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (!data || !data.success) {
                        if (typeof hienThiToast === 'function') {
                            hienThiToast('error', 'Lỗi', (data && data.message) || 'Không thể xóa sản phẩm khỏi giỏ.');
                        }
                        return;
                    }

                    if (data.so_loai === 0) {
                        window.location.reload();
                        return;
                    }

                    document.querySelectorAll('[data-gio-hang-id="' + maSanPham + '"]').forEach(function (el) {
                        el.remove();
                    });

                    const pageCountEl = document.getElementById('gioHangPageCount');
                    if (pageCountEl) pageCountEl.textContent = data.so_loai;

                    const soLoaiEl = document.getElementById('gioHangSoLoai');
                    if (soLoaiEl) soLoaiEl.textContent = data.so_loai + ' loại';

                    const tongTienEl = document.getElementById('gioHangTongTien');
                    if (tongTienEl && data.tong_tien_text) tongTienEl.textContent = data.tong_tien_text;

                    const badgeGio = document.getElementById('headerCartCount');
                    if (badgeGio) {
                        badgeGio.textContent = data.so_loai;
                        badgeGio.style.display = data.so_loai > 0 ? '' : 'none';
                    }

                    const mobileDockBadge = document.querySelector('#nhMobileDock a[href*="trang=gio_hang"] .u041-bd');
                    if (mobileDockBadge) {
                        if (data.so_loai > 0) {
                            mobileDockBadge.textContent = data.so_loai;
                        } else {
                            mobileDockBadge.remove();
                        }
                    }

                    if (typeof kiemTraTongTheGioHang === 'function') {
                        kiemTraTongTheGioHang();
                    }

                    if (typeof hienThiToast === 'function') {
                        hienThiToast('info', 'Giỏ hàng', data.message || 'Đã bỏ sản phẩm khỏi giỏ hàng.');
                    }
                })
                .catch(function () {
                    if (typeof hienThiToast === 'function') {
                        hienThiToast('error', 'Lỗi kết nối', 'Không thể kết nối đến máy chủ. Vui lòng thử lại.');
                    }
                });
            },
            'Bỏ Khỏi Giỏ',
            'btn-danger'
        );
    }

    // Bật/tắt khung sửa nhanh địa chỉ nhận hàng ngay tại giỏ hàng
    function toggleSuaDiaChiNhan() {
        const khungSua = document.getElementById('khungSuaDiaChiNhan');
        const hienThi = document.getElementById('hienThiDiaChiNhan');
        const btn = document.getElementById('btnToggleSuaDiaChi');
        if (!khungSua || !hienThi || !btn) return;

        const dangAn = khungSua.classList.contains('d-none');
        if (dangAn) {
            khungSua.classList.remove('d-none');
            hienThi.classList.add('d-none');
            btn.textContent = 'Thu gọn';
        } else {
            const tinhVal = (document.getElementById('tinh_nhan')?.value || '').trim();
            const xaVal = (document.getElementById('phuong_xa_nhan')?.value || '').trim();
            const diaChiVal = (document.getElementById('dia_chi_nhan')?.value || '').trim();
            const parts = [diaChiVal, xaVal, tinhVal].filter(Boolean);
            hienThi.textContent = parts.length ? parts.join(', ') : 'Chưa cập nhật địa chỉ';
            khungSua.classList.add('d-none');
            hienThi.classList.remove('d-none');
            btn.textContent = 'Chỉnh sửa';
        }
    }

    // Hỏi xác nhận trước khi gửi đơn đặt hàng tới nhà vườn
    function xacNhanGuiDonHang() {
        if (!kiemTraTongTheGioHang()) {
            const alertBox = document.getElementById('thongBaoLoiGioHang');
            if (alertBox) {
                alertBox.classList.remove('d-none');
                alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return;
        }

        const tinhEl = document.getElementById('tinh_nhan');
        const xaEl = document.getElementById('phuong_xa_nhan');
        const diaChiEl = document.getElementById('dia_chi_nhan');
        const tinhVal = (tinhEl?.value || '').trim();
        const xaVal = (xaEl?.value || '').trim();
        const diaChiVal = (diaChiEl?.value || '').trim();

        if (!tinhVal || !xaVal || !diaChiVal) {
            const khungSua = document.getElementById('khungSuaDiaChiNhan');
            const hienThi = document.getElementById('hienThiDiaChiNhan');
            const btn = document.getElementById('btnToggleSuaDiaChi');
            if (khungSua) khungSua.classList.remove('d-none');
            if (hienThi) hienThi.classList.add('d-none');
            if (btn) btn.textContent = 'Thu gọn';
            if (typeof hienThiToast === 'function') {
                hienThiToast('warning', 'Thiếu địa chỉ nhận hàng', 'Vui lòng chọn Tỉnh/TP, Phường/Xã và nhập địa chỉ chi tiết nhận hàng.');
            }
            if (!tinhVal && tinhEl) tinhEl.focus();
            else if (!xaVal && xaEl) xaEl.focus();
            else if (diaChiEl) diaChiEl.focus();
            return;
        }

        const diaChiGui = [diaChiVal, xaVal, tinhVal].filter(Boolean).join(', ');
        moModalXacNhan(
            'Xác Nhận Gửi Đơn Thu Mua',
            `Hệ thống sẽ gửi yêu cầu đặt hàng đến các nông hộ liên quan.<br><span class="text-muted small">Địa chỉ nhận: <strong>${thoatHtmlGioHang(diaChiGui)}</strong></span>`,
            function () {
                dongBoTatCaGhiChuTruocKhiGui();
                document.getElementById('formGuiDonHang').submit();
            },
            'Gửi Đơn Ngay',
            'btn-success'
        );
    }

    document.addEventListener('DOMContentLoaded', function () {
        kiemTraTongTheGioHang();
        if (typeof khoiTaoDiaChiLienKet === 'function' && document.getElementById('tinh_nhan') && document.getElementById('phuong_xa_nhan')) {
            khoiTaoDiaChiLienKet({
                tinhId: 'tinh_nhan',
                phuongXaId: 'phuong_xa_nhan',
                initialTinh: <?= json_encode($tinhMacDinh ?? '') ?>,
                initialPhuongXa: <?= json_encode($phuongXaMacDinh ?? '') ?>
            });
        }
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>