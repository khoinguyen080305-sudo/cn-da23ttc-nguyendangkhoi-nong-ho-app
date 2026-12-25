<?php
// views/don_hang/danh_sach.php
// Quản lý quy trình 3 bước Đơn Hàng - Tối ưu Trải nghiệm Giá, Chiết khấu sỉ, Nhấn mạnh Giá Chốt Cuối Cùng & Bộ lọc thông minh
/** @var array $dsDonHang Danh sách đơn hàng từ Controller */
/** @var array $demTabs Số lượng đếm theo các tab từ Controller */
/** @var array $boLoc Mảng tiêu chí lọc từ Controller */
$dsDonHang = $dsDonHang ?? [];
$demTabs = $demTabs ?? ['moi' => 0, 'dang_xu_ly' => 0, 'da_xac_nhan' => 0, 'lich_su' => 0];
$boLoc = $boLoc ?? ['tu_khoa' => '', 'quy_mo' => '', 'xu_ly' => '', 'thoi_gian' => '', 'sap_xep' => 'moi_nhat'];

require_once __DIR__ . '/../layouts/header.php';
$nguoiDung = nguoi_dung_hien_tai();
$vaiTro = $nguoiDung['vai_tro'];
$tabHienTai = $_GET['tab'] ?? 'dang_xu_ly';

$dangLoc = !empty($boLoc['tu_khoa'])
    || !empty($boLoc['thoi_gian']);
?>

<div class="container-fluid px-2 px-sm-3 px-lg-4 py-2">
    <!-- TIÊU ĐỀ & VAI TRÒ -->
    <div class="d-flex align-items-center justify-content-between gap-2 mb-2.5">
        <h1 class="h4 nh-page-title mb-0">
            Quản Lý Đơn Hàng
        </h1>
    </div>

    <!-- BỘ CÔNG CỤ QUẢN LÝ ĐƠN HÀNG: SEGMENTED TABS + Ô TÌM KIẾM & LỌC THỜI GIAN TRÊN CÙNG 1 HÀNG -->
    <div class="nh-sp-toolbar rounded-4 border shadow-sm p-2 p-sm-2.5 mb-3.5">
        <div class="row g-2 align-items-center">
            <!-- 1. Thanh chọn 3 tab trạng thái đơn hàng -->
            <div class="col-12 col-lg-auto">
                <div class="nh-sp-filter-track" id="filterOrderTabs">
                    <a href="index.php?trang=don_hang&tab=dang_xu_ly<?= !empty($boLoc['tu_khoa']) ? '&tu_khoa=' . urlencode($boLoc['tu_khoa']) : '' ?><?= !empty($boLoc['thoi_gian']) ? '&thoi_gian=' . urlencode($boLoc['thoi_gian']) : '' ?>"
                        class="nh-filter-btn text-decoration-none <?= $tabHienTai === 'dang_xu_ly' ? 'active' : '' ?>">
                        <span>Chờ chốt đơn</span>
                        <span
                            class="nh-filter-num <?= ($tabHienTai !== 'dang_xu_ly' && ($demTabs['moi'] ?? 0) > 0) ? 'bg-danger text-white border-0' : '' ?>">
                            <?= (int) ($demTabs['dang_xu_ly'] ?? 0) ?>
                        </span>
                    </a>

                    <a href="index.php?trang=don_hang&tab=da_xac_nhan<?= !empty($boLoc['tu_khoa']) ? '&tu_khoa=' . urlencode($boLoc['tu_khoa']) : '' ?><?= !empty($boLoc['thoi_gian']) ? '&thoi_gian=' . urlencode($boLoc['thoi_gian']) : '' ?>"
                        class="nh-filter-btn text-decoration-none <?= $tabHienTai === 'da_xac_nhan' ? 'active' : '' ?>">
                        <span>Đã chốt</span>
                        <span class="nh-filter-num"><?= (int) ($demTabs['da_xac_nhan'] ?? 0) ?></span>
                    </a>

                    <a href="index.php?trang=don_hang&tab=lich_su<?= !empty($boLoc['tu_khoa']) ? '&tu_khoa=' . urlencode($boLoc['tu_khoa']) : '' ?><?= !empty($boLoc['thoi_gian']) ? '&thoi_gian=' . urlencode($boLoc['thoi_gian']) : '' ?>"
                        class="nh-filter-btn text-decoration-none <?= $tabHienTai === 'lich_su' ? 'active' : '' ?>">
                        <span>Lịch sử</span>
                        <span class="nh-filter-num"><?= (int) ($demTabs['lich_su'] ?? 0) ?></span>
                    </a>
                </div>
            </div>

            <!-- 2. Ô TÌM KIẾM TỰ ĐỘNG + BỘ LỌC THỜI GIAN TRÊN CÙNG 1 HÀNG -->
            <?php $doiTuongTimKiem = ($vaiTro === 'nong_ho') ? 'người mua' : 'nhà vườn'; ?>
            <div class="col-12 col-lg d-flex align-items-center gap-2">
                <div class="position-relative flex-grow-1 nh-search-input-group">
                    <input type="text" id="nhInputTimKiemDonHang" class="form-control form-control-sm bg-light pe-5"
                        style="padding-left: 16px; border-radius: 15px;" placeholder="Tìm tên nông sản, <?= $doiTuongTimKiem ?>..."
                        aria-label="Tìm tên nông sản hoặc <?= $doiTuongTimKiem ?>"
                        value="<?= htmlspecialchars($boLoc['tu_khoa'] ?? '') ?>" oninput="xuLyTimKiemDonHang()"
                        autocomplete="off">
                    <button type="button" id="btnXoaTimKiemDonHang"
                        class="nh-inline-clear-btn position-absolute end-0 top-50 translate-middle-y me-1 <?= empty($boLoc['tu_khoa']) ? 'd-none' : '' ?>"
                        title="Xóa từ khóa" aria-label="Xóa từ khóa tìm kiếm"
                        onclick="xoaTuKhoaDonHang()"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
                </div>

                <form action="index.php" method="GET" id="formLocDonHang" class="m-0 flex-shrink-0"
                    style="min-width: 150px;">
                    <input type="hidden" name="trang" value="don_hang">
                    <input type="hidden" name="tab" value="<?= htmlspecialchars($tabHienTai) ?>">
                    <input type="hidden" name="tu_khoa" id="hiddenTuKhoa"
                        value="<?= htmlspecialchars($boLoc['tu_khoa'] ?? '') ?>">
                    <select name="thoi_gian" id="loc_thoi_gian"
                        class="form-select form-select-sm nh-filter-select rounded-pill" onchange="this.form.submit()"
                        aria-label="Lọc theo thời gian">
                        <option value="">Tất cả thời gian</option>
                        <option value="hom_nay" <?= ($boLoc['thoi_gian'] ?? '') === 'hom_nay' ? 'selected' : '' ?>>Hôm nay
                        </option>
                        <option value="7_ngay" <?= ($boLoc['thoi_gian'] ?? '') === '7_ngay' ? 'selected' : '' ?>>7 ngày qua
                        </option>
                        <option value="thang_nay" <?= ($boLoc['thoi_gian'] ?? '') === 'thang_nay' ? 'selected' : '' ?>>
                            Tháng này</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- DẢI CHIP HIỂN THỊ CÁC TIÊU CHÍ ĐANG LỌC -->
        <?php if ($dangLoc): ?>
            <div class="mt-2 pt-2 border-top d-flex flex-wrap align-items-center gap-1.5">
                <span class="text-muted small fw-bold" style="font-size: 0.8rem;">
                    Tìm thấy <strong class="text-success"><?= count($dsDonHang) ?></strong> đơn:
                </span>
                <?php if (!empty($boLoc['tu_khoa'])): ?>
                    <span class="nh-filter-chip">
                        Từ khóa: "<?= htmlspecialchars($boLoc['tu_khoa']) ?>"
                        <a href="index.php?trang=don_hang&tab=<?= htmlspecialchars($tabHienTai) ?><?= !empty($boLoc['thoi_gian']) ? '&thoi_gian=' . urlencode($boLoc['thoi_gian']) : '' ?>"
                            class="text-danger text-decoration-none ms-1 fw-bold">×</a>
                    </span>
                <?php endif; ?>
                <?php if (!empty($boLoc['thoi_gian'])): ?>
                    <span class="nh-filter-chip">
                        <?= $boLoc['thoi_gian'] === 'hom_nay' ? 'Hôm nay' : ($boLoc['thoi_gian'] === '7_ngay' ? '7 ngày qua' : 'Tháng này') ?>
                        <a href="index.php?trang=don_hang&tab=<?= htmlspecialchars($tabHienTai) ?><?= !empty($boLoc['tu_khoa']) ? '&tu_khoa=' . urlencode($boLoc['tu_khoa']) : '' ?>"
                            class="text-danger text-decoration-none ms-1 fw-bold">×</a>
                    </span>
                <?php endif; ?>

                <a href="index.php?trang=don_hang&tab=<?= htmlspecialchars($tabHienTai) ?>"
                    class="btn btn-sm btn-outline-danger rounded-pill fw-bold px-2.5 py-0.5 ms-auto text-decoration-none d-inline-flex align-items-center gap-1"
                    style="font-size: 0.85rem;" title="Xóa toàn bộ bộ lọc">
                    <i class="bi bi-arrow-counterclockwise"></i> Đặt lại
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- KHỐI THÔNG BÁO KHI TÌM KIẾM KHÔNG THẤY KẾT QUẢ NÀO -->
    <div id="nhDonHangKhongTimThay"
        class="d-none bg-white rounded-4 border shadow-sm py-4 px-3 text-center my-3 text-muted">
        <div class="fw-bold text-dark fs-6 mb-1">Chưa tìm thấy đơn hàng phù hợp</div>
        <p class="text-muted mb-0 small">Không có đơn hàng nào khớp với từ khóa tìm kiếm của bạn trong mục này.</p>
    </div>

    <!-- DANH SÁCH ĐƠN HÀNG TRONG TAB HIỆN TẠI -->
    <?php if (empty($dsDonHang)): ?>
        <div class="bg-white rounded-4 border shadow-sm py-4 px-3 text-center my-3 text-muted">
            <div class="fw-bold text-dark fs-6 mb-1">Chưa có đơn hàng nào phù hợp</div>
            <p class="text-muted mb-0 small">
                <?= $dangLoc ? 'Không tìm thấy đơn hàng theo tiêu chí bộ lọc. Hãy thử đặt lại bộ lọc.' : 'Các giao dịch phát sinh sẽ hiển thị tại đây.' ?>
            </p>
            <?php if ($dangLoc): ?>
                <a href="index.php?trang=don_hang&tab=<?= htmlspecialchars($tabHienTai) ?>"
                    class="btn btn-outline-success btn-sm rounded-pill mt-3 fw-bold">
                    Xem tất cả đơn
                </a>
            <?php endif; ?>
        </div>
    <?php else: ?>

        <!-- 1. Giao diện thẻ đơn hàng cho màn hình điện thoại -->
        <div class="d-block d-md-none mb-4">
            <?php foreach ($dsDonHang as $dh):
                $tienHangCoSo = round((float) $dh['gia'] * (float) $dh['so_luong']);
                $tongTien = (!empty($dh['tong_tien']) && (float) $dh['tong_tien'] > 0)
                    ? (float) $dh['tong_tien']
                    : $tienHangCoSo;

                $soTienGiam = ($tienHangCoSo > $tongTien) ? round($tienHangCoSo - $tongTien) : 0;
                $coGiam = ($soTienGiam > 0);

                $anhHienThi = duong_dan_anh_sp($dh['anh_san_pham'] ?? ($dh['anh'] ?? ''));
                $trangThaiInfo = TRANG_THAI_DON[$dh['trang_thai']] ?? ['nhan' => $dh['trang_thai'], 'mau' => 'secondary'];
                $laDonMoi = ($dh['trang_thai'] === 'moi');
                $sdtDoiTac = ($vaiTro === 'nong_ho') ? $dh['sdt_nguoi_mua'] : $dh['sdt_nong_ho'];
                $tenDoiTac = ($vaiTro === 'nong_ho') ? $dh['ten_nguoi_mua'] : $dh['ten_nong_ho'];
                $diaChiNguoiMuaText = dinh_dang_dia_chi_day_du(
                    $dh['dia_chi_nguoi_mua'] ?? '',
                    $dh['phuong_xa_nguoi_mua'] ?? '',
                    $dh['tinh_nguoi_mua'] ?? ''
                );
                $diaChiNongHoText = dinh_dang_dia_chi_day_du(
                    $dh['dia_chi_nong_ho'] ?? '',
                    $dh['phuong_xa_nong_ho'] ?? '',
                    $dh['tinh_nong_ho'] ?? ''
                );
                $diaChiDoiTacText = ($vaiTro === 'nong_ho') ? $diaChiNguoiMuaText : $diaChiNongHoText;

                $daChotGia = in_array($dh['trang_thai'], ['da_xac_nhan', 'hoan_thanh']);
                $coTheQDKho = co_the_quy_doi_don_vi($dh['don_vi'], $dh['don_vi_san_luong']);
                $soLuongQuyDoiKho = quy_doi_don_vi($dh['so_luong'], $dh['don_vi'], $dh['don_vi_san_luong']);
                $khoKhongDu = ($tabHienTai === 'dang_xu_ly' && $coTheQDKho && $soLuongQuyDoiKho > (float) ($dh['san_luong_kho'] ?? 0));
                $khacQuyCach = ($tabHienTai === 'dang_xu_ly' && !$coTheQDKho);
                $tenSpSafe = htmlspecialchars(addslashes(str_replace(["\r", "\n"], [' ', ' '], $dh['ten_san_pham'] ?? '')), ENT_QUOTES, 'UTF-8');
                $ghiChuSafe = htmlspecialchars(addslashes(str_replace(["\r", "\n"], [' ', ' '], $dh['ghi_chu'] ?? '')), ENT_QUOTES, 'UTF-8');
                $thongTinGhiChu = phan_tich_ghi_chu_don_hang($dh['ghi_chu'] ?? '');

                $maDonDayDu = 'DH' . str_pad($dh['ma_don_hang'], 4, '0', STR_PAD_LEFT);
                $searchData = mb_strtolower(trim(
                    $maDonDayDu . ' ' .
                    '#' . $dh['ma_don_hang'] . ' ' .
                    ($dh['ten_san_pham'] ?? '') . ' ' .
                    ($tenDoiTac ?? '') . ' ' .
                    ($sdtDoiTac ?? '') . ' ' .
                    $diaChiNguoiMuaText . ' ' .
                    $diaChiNongHoText . ' ' .
                    ($dh['ghi_chu'] ?? '') . ' ' .
                    ($dh['don_vi'] ?? '') . ' ' .
                    ($trangThaiInfo['nhan'] ?? '')
                ), 'UTF-8');
                ?>
                <div class="nh-item-don-hang-mobile card mb-3 border shadow-sm"
                    data-search="<?= htmlspecialchars($searchData, ENT_QUOTES, 'UTF-8') ?>"
                    style="border-radius: 15px !important;">
                    <div class="card-body p-3">
                        <!-- Hàng 1: Nhãn trạng thái bên trái + ngày đặt bên phải -->
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div>
                                <?php if ($laDonMoi): ?>
                                    <span class="badge bg-danger text-white px-2 py-0.5 fw-bold" style="font-size: 0.8rem;">
                                        MỚI
                                    </span>
                                <?php elseif ($dh['trang_thai'] === 'da_bao_gia' && $vaiTro === 'nguoi_mua'): ?>
                                    <span class="badge bg-primary text-white px-2 py-0.5 fw-bold" style="font-size: 0.8rem;">
                                        GIÁ MỚI
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-<?= $trangThaiInfo['mau'] ?> px-2 py-0.5 fw-bold"
                                        style="font-size: 0.8rem;">
                                        <?= $trangThaiInfo['nhan'] ?>
                                    </span>
                                <?php endif; ?>
                                <?php if ($khoKhongDu && $vaiTro === 'nong_ho'): ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle ms-1"
                                        style="font-size: 0.85rem;">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i>Vườn không đủ hàng (còn
                                        <?= dinh_dang_so_luong($dh['san_luong_kho']) ?>             <?= $dh['don_vi_san_luong'] ?>)
                                    </span>
                                <?php elseif ($khacQuyCach && $vaiTro === 'nong_ho'): ?>
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle ms-1"
                                        style="font-size: 0.85rem;" title="Đơn vị khách đặt khác đơn vị vườn đang để">
                                        <i class="bi bi-info-circle-fill me-1"></i>Khác đơn vị
                                        (<?= htmlspecialchars($dh['don_vi']) ?> vs <?= htmlspecialchars($dh['don_vi_san_luong']) ?>)
                                    </span>
                                <?php endif; ?>
                            </div>
                            <span class="text-muted small">
                                Ngày đặt: <strong><?= dinh_dang_ngay($dh['ngay_tao']) ?></strong>
                            </span>
                        </div>

                        <!-- Hàng 2: Ảnh + Tên nông sản -->
                        <div class="d-flex align-items-center gap-2.5 mb-2">
                            <img src="<?= $anhHienThi ?>" alt="<?= htmlspecialchars($dh['ten_san_pham']) ?>"
                                class="rounded-3 border flex-shrink-0" style="width: 44px; height: 44px; object-fit: cover;"
                                onerror="this.src='assets/images/nong_san_mac_dinh.svg'">
                            <div class="flex-grow-1 min-w-0">
                                <h2 class="h6 fw-bold text-dark mb-0 text-truncate">
                                    <?= htmlspecialchars($dh['ten_san_pham']) ?>
                                </h2>
                                <?php if ($thongTinGhiChu['la_dat_truoc']): ?>
                                    <div class="mt-1">
                                        <?= nhan_dat_truoc_mua_vu_badge($thongTinGhiChu['chi_tiet']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Hàng 3: Dòng thông số gọn gàng: Số lượng | Đơn giá | Nông hộ giảm (nếu có) | Thành tiền -->
                        <div class="small text-muted mb-2">
                            Số lượng: <strong class="text-dark fs-6"><?= dinh_dang_so_luong($dh['so_luong']) ?>
                                <?= htmlspecialchars($dh['don_vi']) ?></strong> |
                            Đơn giá: <strong
                                class="text-dark"><?= dinh_dang_tien($dh['gia']) ?></strong>/<?= htmlspecialchars($dh['don_vi_gia']) ?>
                            <?php if ($coGiam): ?>
                                | Nông hộ giảm: <strong class="text-danger">-<?= dinh_dang_tien($soTienGiam) ?></strong>
                            <?php endif; ?>
                            | Thành tiền: <strong class="text-success fs-6"><?= dinh_dang_tien($tongTien) ?></strong>
                        </div>

                        <!-- Hàng 4: Người mua / Đối tác & Địa chỉ đồng bộ 2 bên -->
                        <div class="small text-muted mb-3">
                            <div><?= $vaiTro === 'nong_ho' ? 'Người mua:' : 'Nhà vườn:' ?> <strong class="text-dark"><?= htmlspecialchars($tenDoiTac) ?></strong></div>
                            <?php if (!empty($diaChiDoiTacText)): ?>
                                <div class="mt-0.5 text-secondary">
                                    Địa chỉ: <span class="fw-semibold text-dark"><?= htmlspecialchars($diaChiDoiTacText) ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if ($thongTinGhiChu['ghi_chu_con_lai'] !== ''): ?>
                                <div class="mt-0.5 text-secondary">Ghi chú: <span
                                        class="fw-semibold text-dark"><?= htmlspecialchars($thongTinGhiChu['ghi_chu_con_lai']) ?></span></div>
                            <?php endif; ?>
                        </div>

                        <!-- Hàng 5: Nút liên hệ full-width dạng viên thuốc -->
                        <?php if (!empty($sdtDoiTac)): ?>
                            <a href="tel:<?= htmlspecialchars($sdtDoiTac) ?>"
                                class="btn btn-outline-success w-100 py-2 fw-bold rounded-pill d-flex align-items-center justify-content-center mb-2 shadow-xs"
                                style="font-size: 0.88rem;">
                                <i class="bi bi-telephone-fill me-1.5"></i>
                                <span>Liên hệ: <?= htmlspecialchars($sdtDoiTac) ?></span>
                            </a>
                        <?php endif; ?>

                        <!-- Hàng 6: Các nút hành động thao tác -->
                        <div class="d-flex flex-wrap gap-1.5 justify-content-end pt-2 border-top">
                            <?php if ($tabHienTai === 'dang_xu_ly'): ?>
                                <?php if ($vaiTro === 'nong_ho' && $dh['trang_thai'] === 'moi'): ?>
                                    <?php if ($khoKhongDu): ?>
                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger px-3 py-2 fw-bold flex-grow-1 d-inline-flex align-items-center justify-content-center gap-1"
                                            style="border-radius: 12px !important; min-height: 42px;"
                                            onclick="hienThiToast('warning', 'Vườn không đủ hàng', 'Số lượng còn lại trong vườn hiện không đủ để chốt đơn này. Bạn hãy cập nhật lại số lượng, báo giá lại hoặc hủy đơn.')">
                                            <i class="bi bi-exclamation-triangle-fill"></i>
                                            <span>Không Đủ Hàng</span>
                                        </button>
                                    <?php else: ?>
                                        <button type="button"
                                            class="btn btn-sm btn-clean px-3 py-2 fw-bold flex-grow-1 shadow-sm d-inline-flex align-items-center justify-content-center gap-1"
                                            style="border-radius: 12px !important; min-height: 42px;"
                                            onclick="moModalChotDon(<?= $dh['ma_don_hang'] ?>, '<?= ma_hien_thi('don_hang', $dh['ma_don_hang']) ?>', '<?= $tenSpSafe ?>', '<?= htmlspecialchars($dh['don_vi_gia']) ?>', <?= (float) $dh['gia'] ?>, <?= (float) $dh['so_luong'] ?>, '<?= htmlspecialchars($dh['don_vi']) ?>', '<?= $ghiChuSafe ?>', <?= $tongTien ?>, <?= $tienHangCoSo ?>, <?= (float) ($dh['san_luong_kho'] ?? 0) ?>, '<?= htmlspecialchars($dh['don_vi_san_luong'] ?? 'kg') ?>')">
                                            <i class="bi bi-check-circle-fill"></i>
                                            <span>Chốt Đơn</span>
                                        </button>
                                    <?php endif; ?>
                                    <button type="button"
                                        class="btn btn-sm btn-warning text-dark px-3 py-2 fw-bold shadow-sm d-inline-flex align-items-center justify-content-center gap-1"
                                        style="border-radius: 12px !important; min-height: 42px;"
                                        onclick="moModalBaoGia(<?= $dh['ma_don_hang'] ?>, '<?= ma_hien_thi('don_hang', $dh['ma_don_hang']) ?>', '<?= $tenSpSafe ?>', '<?= htmlspecialchars($dh['don_vi_gia']) ?>', <?= (float) $dh['gia'] ?>, <?= (float) $dh['so_luong'] ?>, '<?= htmlspecialchars($dh['don_vi']) ?>', '<?= $ghiChuSafe ?>', <?= $tongTien ?>, <?= $tienHangCoSo ?>)">
                                        <i class="bi bi-pencil-square"></i>
                                        <span>Báo Giá Lại</span>
                                    </button>
                                    <button type="button"
                                        class="btn btn-sm btn-outline-danger px-2.5 py-2 fw-bold d-inline-flex align-items-center justify-content-center"
                                        style="border-radius: 12px !important; min-width: 42px; min-height: 42px;" title="Từ chối / Hủy đơn"
                                        onclick="xacNhanHuyDon(<?= $dh['ma_don_hang'] ?>, '<?= ma_hien_thi('don_hang', $dh['ma_don_hang']) ?>')">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                <?php elseif ($vaiTro === 'nguoi_mua' && $dh['trang_thai'] === 'da_bao_gia'): ?>
                                    <button type="button"
                                        class="btn btn-sm btn-clean px-3 py-1.5 fw-bold flex-grow-1 shadow-sm d-inline-flex align-items-center justify-content-center gap-1"
                                        style="border-radius: 12px !important;"
                                        onclick="xacNhanDonHang(<?= $dh['ma_don_hang'] ?>, '<?= ma_hien_thi('don_hang', $dh['ma_don_hang']) ?>')">
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>Đồng Ý Giá Mới</span>
                                    </button>
                                    <button type="button"
                                        class="btn btn-sm btn-outline-danger px-3 py-1.5 fw-bold d-inline-flex align-items-center justify-content-center gap-1"
                                        style="border-radius: 12px !important;"
                                        onclick="xacNhanHuyDon(<?= $dh['ma_don_hang'] ?>, '<?= ma_hien_thi('don_hang', $dh['ma_don_hang']) ?>')">
                                        <i class="bi bi-x-lg"></i>
                                        <span>Hủy</span>
                                    </button>
                                <?php else: ?>
                                    <span class="text-muted small py-1.5 me-auto" style="font-size: 0.84rem;">Đang chờ <?= $vaiTro === 'nong_ho' ? 'người mua' : 'nhà vườn' ?> trả lời...</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger px-2.5 py-1.5 fw-bold"
                                        style="border-radius: 12px !important;" title="Hủy đơn"
                                        onclick="xacNhanHuyDon(<?= $dh['ma_don_hang'] ?>, '<?= ma_hien_thi('don_hang', $dh['ma_don_hang']) ?>')">
                                        Hủy
                                    </button>
                                <?php endif; ?>

                            <?php elseif ($tabHienTai === 'da_xac_nhan'): ?>
                                <?php if ($vaiTro === 'nong_ho'): ?>
                                    <button type="button"
                                        class="btn btn-sm btn-clean px-3.5 py-2 fw-bold w-100 shadow-sm d-inline-flex align-items-center justify-content-center gap-1.5"
                                        style="border-radius: 12px !important;"
                                        onclick="xacNhanHoanThanh(<?= $dh['ma_don_hang'] ?>, '<?= ma_hien_thi('don_hang', $dh['ma_don_hang']) ?>')">
                                        <i class="bi bi-box-seam-fill"></i>
                                        <span>Giao Hàng Xong</span>
                                    </button>
                                <?php else: ?>
                                    <span class="text-success fw-bold small py-1.5 me-auto">
                                        Đơn đã chốt giá - Đang giao nhận ngoài vườn
                                    </span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-muted small py-1">Giao dịch đã kết thúc</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- 2. GIAO DIỆN BẢNG TO TRÊN MÁY TÍNH / MÀN HÌNH LỚN -->
        <div class="bg-white rounded-3 border shadow-sm p-3 d-none d-md-block mb-4">
            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0">
                    <thead>
                        <tr class="table-light">
                            <th>Ngày Đặt</th>
                            <th style="min-width: 220px;">Nông Sản</th>
                            <th>Số Lượng</th>
                            <th style="min-width: 190px;">Giá Mua Bán</th>
                            <th style="min-width: 170px;">Thành Tiền</th>
                            <th><?= $vaiTro === 'nong_ho' ? 'Người Mua' : 'Nhà Vườn' ?></th>
                            <th>Trạng Thái</th>
                            <th class="text-end" style="min-width: 200px;">Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dsDonHang as $dh):
                            $tienHangCoSo = round((float) $dh['gia'] * (float) $dh['so_luong']);
                            $tongTien = (!empty($dh['tong_tien']) && (float) $dh['tong_tien'] > 0)
                                ? (float) $dh['tong_tien']
                                : $tienHangCoSo;

                            $soTienGiam = ($tienHangCoSo > $tongTien) ? round($tienHangCoSo - $tongTien) : 0;
                            $coGiam = ($soTienGiam > 0);

                            $anhHienThi = duong_dan_anh_sp($dh['anh_san_pham'] ?? ($dh['anh'] ?? ''));
                            $trangThaiInfo = TRANG_THAI_DON[$dh['trang_thai']] ?? ['nhan' => $dh['trang_thai'], 'mau' => 'secondary'];
                            $laDonMoi = ($dh['trang_thai'] === 'moi');

                            $daChotGia = in_array($dh['trang_thai'], ['da_xac_nhan', 'hoan_thanh']);
                            $coTheQDKho = co_the_quy_doi_don_vi($dh['don_vi'], $dh['don_vi_san_luong']);
                            $soLuongQuyDoiKho = quy_doi_don_vi($dh['so_luong'], $dh['don_vi'], $dh['don_vi_san_luong']);
                            $khoKhongDu = ($tabHienTai === 'dang_xu_ly' && $coTheQDKho && $soLuongQuyDoiKho > (float) ($dh['san_luong_kho'] ?? 0));
                            $khacQuyCach = ($tabHienTai === 'dang_xu_ly' && !$coTheQDKho);
                            $tenSpSafe = htmlspecialchars(addslashes(str_replace(["\r", "\n"], [' ', ' '], $dh['ten_san_pham'] ?? '')), ENT_QUOTES, 'UTF-8');
                            $ghiChuSafe = htmlspecialchars(addslashes(str_replace(["\r", "\n"], [' ', ' '], $dh['ghi_chu'] ?? '')), ENT_QUOTES, 'UTF-8');
                            $thongTinGhiChu = phan_tich_ghi_chu_don_hang($dh['ghi_chu'] ?? '');

                            $sdtDoiTac = ($vaiTro === 'nong_ho') ? ($dh['sdt_nguoi_mua'] ?? '') : ($dh['sdt_nong_ho'] ?? '');
                            $tenDoiTac = ($vaiTro === 'nong_ho') ? ($dh['ten_nguoi_mua'] ?? '') : ($dh['ten_nong_ho'] ?? '');
                            $diaChiNguoiMuaText = dinh_dang_dia_chi_day_du(
                                $dh['dia_chi_nguoi_mua'] ?? '',
                                $dh['phuong_xa_nguoi_mua'] ?? '',
                                $dh['tinh_nguoi_mua'] ?? ''
                            );
                            $diaChiNongHoText = dinh_dang_dia_chi_day_du(
                                $dh['dia_chi_nong_ho'] ?? '',
                                $dh['phuong_xa_nong_ho'] ?? '',
                                $dh['tinh_nong_ho'] ?? ''
                            );
                            $maDonDayDu = 'DH' . str_pad($dh['ma_don_hang'], 4, '0', STR_PAD_LEFT);
                            $searchData = mb_strtolower(trim(
                                $maDonDayDu . ' ' .
                                '#' . $dh['ma_don_hang'] . ' ' .
                                ($dh['ten_san_pham'] ?? '') . ' ' .
                                ($tenDoiTac ?? '') . ' ' .
                                ($sdtDoiTac ?? '') . ' ' .
                                $diaChiNguoiMuaText . ' ' .
                                $diaChiNongHoText . ' ' .
                                ($dh['ghi_chu'] ?? '') . ' ' .
                                ($dh['don_vi'] ?? '') . ' ' .
                                ($trangThaiInfo['nhan'] ?? '')
                            ), 'UTF-8');
                            ?>
                            <tr class="nh-item-don-hang-desktop <?= $laDonMoi ? 'table-warning border-start border-4 border-danger' : ($daChotGia ? 'border-start border-3 border-success' : '') ?>"
                                data-search="<?= htmlspecialchars($searchData, ENT_QUOTES, 'UTF-8') ?>">
                                <td>
                                    <div class="fw-bold text-dark fs-6 mb-1">
                                        <?= dinh_dang_ngay($dh['ngay_tao']) ?>
                                    </div>
                                    <div class="d-flex align-items-center gap-1 flex-wrap">
                                        <?php if ($laDonMoi): ?>
                                            <span class="badge bg-danger text-white fw-bold shadow-sm px-2 py-0.5"
                                                style="font-size: 0.8rem;">
                                                MỚI
                                            </span>
                                        <?php elseif ($dh['trang_thai'] === 'da_bao_gia' && $vaiTro === 'nguoi_mua'): ?>
                                            <span class="badge bg-primary text-white fw-bold shadow-sm px-2 py-0.5"
                                                style="font-size: 0.8rem;">
                                                GIÁ MỚI
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?= $anhHienThi ?>" alt="<?= htmlspecialchars($dh['ten_san_pham']) ?>"
                                            class="rounded border" style="width: 48px; height: 48px; object-fit: cover;"
                                            onerror="this.src='assets/images/nong_san_mac_dinh.svg'">
                                        <div>
                                            <h2 class="h6 fw-bold text-dark mb-0 text-truncate" style="max-width: 180px;">
                                                <?= htmlspecialchars($dh['ten_san_pham']) ?>
                                            </h2>
                                            <?php if ($thongTinGhiChu['la_dat_truoc']): ?>
                                                <div class="mt-1">
                                                    <?= nhan_dat_truoc_mua_vu_badge($thongTinGhiChu['chi_tiet']) ?>
                                                </div>
                                            <?php endif; ?>
                                            <?php if ($thongTinGhiChu['ghi_chu_con_lai'] !== ''): ?>
                                                <div class="text-secondary small mt-0.5" style="max-width: 220px;"
                                                    title="<?= htmlspecialchars($thongTinGhiChu['ghi_chu_con_lai']) ?>">
                                                    Ghi chú: <span
                                                        class="fw-semibold text-dark"><?= htmlspecialchars($thongTinGhiChu['ghi_chu_con_lai']) ?></span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <strong class="text-dark fs-6"><?= dinh_dang_so_luong($dh['so_luong']) ?></strong>
                                    <span class="text-muted fw-bold"><?= htmlspecialchars($dh['don_vi']) ?></span>
                                    <?php if ($khoKhongDu && $vaiTro === 'nong_ho'): ?>
                                        <div class="badge bg-danger-subtle text-danger border border-danger-subtle mt-1 text-wrap text-start"
                                            style="font-size: 0.85rem;">
                                            <i class="bi bi-exclamation-triangle-fill me-1"></i>Không đủ hàng (còn
                                            <?= dinh_dang_so_luong($dh['san_luong_kho']) ?>             <?= $dh['don_vi_san_luong'] ?>)
                                        </div>
                                    <?php elseif ($khacQuyCach && $vaiTro === 'nong_ho'): ?>
                                        <div class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle mt-1 text-wrap text-start"
                                            style="font-size: 0.85rem;" title="Đơn vị khách đặt khác đơn vị vườn đang để">
                                            <i class="bi bi-info-circle-fill me-1"></i>Khác đơn vị
                                            (<?= htmlspecialchars($dh['don_vi']) ?> vs
                                            <?= htmlspecialchars($dh['don_vi_san_luong']) ?>)
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if ($dh['gia'] > 0): ?>
                                        <div>
                                            <strong class="text-success fs-6"><?= dinh_dang_tien($dh['gia']) ?></strong>
                                            <span
                                                class="text-muted small fw-normal">/<?= htmlspecialchars($dh['don_vi_gia']) ?></span>
                                        </div>
                                    <?php else: ?>
                                        <span
                                            class="badge bg-warning bg-opacity-25 text-dark border border-warning fs-6 rounded-pill nh-card-quote">Chờ
                                            báo giá</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if ($daChotGia): ?>
                                        <h6 class="fw-bold text-success mb-0 fs-5">
                                            <?= dinh_dang_tien($tongTien) ?>
                                        </h6>
                                    <?php else: ?>
                                        <strong class="text-dark fs-6"><?= dinh_dang_tien($tongTien) ?></strong>
                                    <?php endif; ?>
                                    <?php if ($coGiam): ?>
                                        <small class="text-danger d-block fw-semibold mt-0.5" style="font-size: 0.85rem;">
                                            Nông hộ giảm: -<?= dinh_dang_tien($soTienGiam) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if ($vaiTro === 'nong_ho'): ?>
                                        <div class="fw-bold text-dark text-truncate" style="max-width: 210px;">
                                            <?= htmlspecialchars($dh['ten_nguoi_mua']) ?>
                                        </div>
                                        <?php if (!empty($diaChiNguoiMuaText)): ?>
                                            <div class="text-muted small text-truncate mt-0.5" style="max-width: 220px;"
                                                title="<?= htmlspecialchars($diaChiNguoiMuaText) ?>">
                                                <i class="bi bi-geo-alt-fill text-danger me-1"
                                                    style="font-size: 0.72rem;"></i><?= htmlspecialchars($diaChiNguoiMuaText) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div class="mt-1">
                                            <a href="tel:<?= htmlspecialchars($dh['sdt_nguoi_mua']) ?>"
                                                class="nh-phone-badge text-decoration-none">
                                                Gọi <?= htmlspecialchars($dh['sdt_nguoi_mua']) ?>
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <div class="fw-bold text-dark text-truncate" style="max-width: 210px;">
                                            <?= htmlspecialchars($dh['ten_nong_ho']) ?>
                                        </div>
                                        <?php if (!empty($diaChiNongHoText)): ?>
                                            <div class="text-muted small text-truncate mt-0.5" style="max-width: 220px;"
                                                title="Địa chỉ: <?= htmlspecialchars($diaChiNongHoText) ?>">
                                                <i class="bi bi-geo-alt-fill text-danger me-1"
                                                    style="font-size: 0.72rem;"></i><?= htmlspecialchars($diaChiNongHoText) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div class="mt-1">
                                            <a href="tel:<?= htmlspecialchars($dh['sdt_nong_ho']) ?>"
                                                class="nh-phone-badge text-decoration-none">
                                                Gọi <?= htmlspecialchars($dh['sdt_nong_ho']) ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="badge bg-<?= $trangThaiInfo['mau'] ?> px-2 py-1 fs-6">
                                        <?= $trangThaiInfo['nhan'] ?>
                                    </span>
                                </td>

                                <td class="text-end">
                                    <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                        <?php if ($tabHienTai === 'dang_xu_ly'): ?>
                                            <?php if ($vaiTro === 'nong_ho' && $dh['trang_thai'] === 'moi'): ?>
                                                <?php if ($khoKhongDu): ?>
                                                    <button type="button"
                                                        class="btn btn-sm btn-outline-danger px-3 py-1 fw-bold d-inline-flex align-items-center gap-1"
                                                        style="border-radius: 15px !important;"
                                                        onclick="hienThiToast('warning', 'Vườn không đủ hàng', 'Số lượng còn lại trong vườn hiện không đủ để chốt đơn này. Bạn hãy cập nhật lại số lượng, báo giá lại hoặc hủy đơn.')">
                                                        <i class="bi bi-exclamation-triangle-fill"></i>
                                                        <span>Không Đủ Hàng</span>
                                                    </button>
                                                <?php else: ?>
                                                    <button type="button" class="btn btn-sm btn-success px-3 py-1 fw-bold"
                                                        style="border-radius: 15px !important;"
                                                        onclick="moModalChotDon(<?= $dh['ma_don_hang'] ?>, '<?= ma_hien_thi('don_hang', $dh['ma_don_hang']) ?>', '<?= $tenSpSafe ?>', '<?= htmlspecialchars($dh['don_vi_gia']) ?>', <?= (float) $dh['gia'] ?>, <?= (float) $dh['so_luong'] ?>, '<?= htmlspecialchars($dh['don_vi']) ?>', '<?= $ghiChuSafe ?>', <?= $tongTien ?>, <?= $tienHangCoSo ?>, <?= (float) ($dh['san_luong_kho'] ?? 0) ?>, '<?= htmlspecialchars($dh['don_vi_san_luong'] ?? 'kg') ?>')">
                                                        Chốt Đơn
                                                    </button>
                                                <?php endif; ?>
                                                <button type="button" class="btn btn-sm btn-warning text-dark px-3 py-1 fw-bold"
                                                    style="border-radius: 15px !important;"
                                                    onclick="moModalBaoGia(<?= $dh['ma_don_hang'] ?>, '<?= ma_hien_thi('don_hang', $dh['ma_don_hang']) ?>', '<?= $tenSpSafe ?>', '<?= htmlspecialchars($dh['don_vi_gia']) ?>', <?= (float) $dh['gia'] ?>, <?= (float) $dh['so_luong'] ?>, '<?= htmlspecialchars($dh['don_vi']) ?>', '<?= $ghiChuSafe ?>', <?= $tongTien ?>, <?= $tienHangCoSo ?>)">
                                                    Báo Giá Lại
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger fw-bold nh-icon-action-btn"
                                                    title="Hủy đơn" aria-label="Hủy đơn hàng <?= ma_hien_thi('don_hang', $dh['ma_don_hang']) ?>" style="border-radius: 15px !important;"
                                                    onclick="xacNhanHuyDon(<?= $dh['ma_don_hang'] ?>, '<?= ma_hien_thi('don_hang', $dh['ma_don_hang']) ?>')">
                                                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                                                </button>
                                            <?php elseif ($vaiTro === 'nguoi_mua' && $dh['trang_thai'] === 'da_bao_gia'): ?>
                                                <button type="button" class="btn btn-sm btn-success px-3 py-1 fw-bold"
                                                    style="border-radius: 15px !important;"
                                                    onclick="xacNhanDonHang(<?= $dh['ma_don_hang'] ?>, '<?= ma_hien_thi('don_hang', $dh['ma_don_hang']) ?>')">
                                                    Đồng Ý Giá Mới
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger px-3 py-1 fw-bold"
                                                    style="border-radius: 15px !important;"
                                                    onclick="xacNhanHuyDon(<?= $dh['ma_don_hang'] ?>, '<?= ma_hien_thi('don_hang', $dh['ma_don_hang']) ?>')">
                                                    Hủy
                                                </button>
                                            <?php else: ?>
                                                <span class="text-muted py-1 d-inline-block small me-2">Đang chờ <?= $vaiTro === 'nong_ho' ? 'người mua' : 'nhà vườn' ?> trả lời...</span>
                                                <button type="button" class="btn btn-sm btn-outline-danger fw-bold nh-icon-action-btn"
                                                    title="Hủy đơn" aria-label="Hủy đơn hàng <?= ma_hien_thi('don_hang', $dh['ma_don_hang']) ?>" style="border-radius: 15px !important;"
                                                    onclick="xacNhanHuyDon(<?= $dh['ma_don_hang'] ?>, '<?= ma_hien_thi('don_hang', $dh['ma_don_hang']) ?>')">
                                                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                                                </button>
                                            <?php endif; ?>

                                        <?php elseif ($tabHienTai === 'da_xac_nhan'): ?>
                                            <?php if ($vaiTro === 'nong_ho'): ?>
                                                <button type="button"
                                                    class="btn btn-sm btn-clean px-3 py-1 fw-bold rounded-pill shadow-sm"
                                                    onclick="xacNhanHoanThanh(<?= $dh['ma_don_hang'] ?>, '<?= ma_hien_thi('don_hang', $dh['ma_don_hang']) ?>')">
                                                    Giao Hàng Xong
                                                </button>
                                            <?php else: ?>
                                                <span
                                                    class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 rounded-pill fw-bold">
                                                    Đang giao nhận ngoài vườn
                                                </span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted py-1 small">Giao dịch đã kết thúc</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Hộp thoại nông hộ nhập giá báo lại cho người mua -->
<div class="modal fade" id="modalBaoGiaNongHo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px !important; overflow: hidden;">
            <form action="index.php?trang=don_hang_bao_gia" method="POST">
                <?= the_csrf_input() ?>
                <input type="hidden" name="ma_don_hang" id="bgMaDonHang">
                <input type="hidden" id="bgGiaBanDauInput">
                <input type="hidden" id="bgTongTienInput">

                <div class="modal-header py-3 px-3.5 border-bottom bg-transparent">
                    <h6 class="modal-title fw-bold text-dark mb-0 fs-6">
                        Báo giá lại
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>

                <div class="modal-body p-3 p-sm-4">
                    <!-- Thông tin tóm tắt đơn hàng -->
                    <div class="p-3 bg-light rounded-3 border mb-3" style="border-radius: 14px !important;">
                        <div class="d-flex justify-content-between align-items-center mb-1.5">
                            <div class="fw-bold text-dark fs-6" id="bgTenSP"></div>
                        </div>
                        <span id="bgMaHienThi" class="d-none"></span>
                        <div class="d-flex flex-wrap align-items-center gap-2 small text-muted">
                            <span>Đặt mua: <strong class="text-dark" id="bgSoLuongHienThi">0 kg</strong></span>
                            <span class="text-muted opacity-50">|</span>
                            <span>Đơn giá hiện tại: <strong class="text-dark" id="bgGiaGocHienThi">0
                                    đ/kg</strong></span>
                        </div>
                        <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center small">
                            <span class="text-muted">Tiền hàng ban đầu:</span>
                            <strong class="text-dark fw-bold" id="bgTongTienBanDauHienThi">0 đ</strong>
                        </div>
                    </div>

                    <!-- Mức giá báo lại -->
                    <div class="mb-3">
                        <label for="bgGiaMoi" class="form-label small fw-bold text-dark mb-1">
                            Mức giá báo lại (đ/<span id="bgDonViGia">kg</span>) <span class="text-danger">*</span>
                        </label>
                        <input type="number" inputmode="decimal" step="any" min="1" name="gia_moi" id="bgGiaMoi"
                            class="form-control form-control-lg fw-bold text-success fs-5 px-3 py-2"
                            style="border-radius: 12px;" required placeholder="Nhập mức giá báo lại..."
                            oninput="capNhatPreview('bg')">
                    </div>

                    <!-- Tiền bớt cho khách (nếu có) -->
                    <div class="mb-3">
                        <label for="bgGiaTriGiam" class="form-label small fw-bold text-dark mb-1">
                            Tiền bớt cho khách (nếu có)
                        </label>
                        <div class="position-relative">
                            <input type="number" inputmode="decimal" step="1000" min="0" name="tien_giam" id="bgGiaTriGiam"
                                class="form-control form-control-lg px-3 py-2 fw-semibold pe-5"
                                style="border-radius: 12px;" placeholder="0" oninput="capNhatPreview('bg')">
                            <span
                                class="position-absolute end-0 top-50 translate-middle-y me-3 text-muted fw-bold small pe-none">VNĐ</span>
                        </div>
                    </div>

                    <!-- Khung tổng thanh toán -->
                    <div class="p-3 mb-3 nh-modal-preview-box">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted small fw-semibold d-block">Tổng tiền khách trả:</span>
                                <span class="fw-bold fs-6 text-dark">Sau điều chỉnh</span>
                            </div>
                            <strong class="text-success fs-3 fw-bold" id="previewTongTienMoi">0 đ</strong>
                        </div>
                        <div id="previewSoTienGiam" class="text-end small mt-1"></div>
                    </div>

                    <!-- Ghi chú cho khách -->
                    <div class="mb-1">
                        <label for="bgGhiChu" class="form-label small fw-bold text-dark mb-1">
                            Ghi chú cho khách <span class="text-muted fw-normal">(không bắt buộc)</span>
                        </label>
                        <input type="text" name="ghi_chu" id="bgGhiChu" class="form-control px-3 py-2"
                            style="border-radius: 12px;" placeholder="Ví dụ: Giao sáng mai, hàng tuyển loại 1...">
                    </div>
                </div>

                <div
                    class="modal-footer py-2.5 px-3.5 border-top bg-light bg-opacity-50 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light border px-3.5 py-1.5 fw-semibold text-secondary"
                        style="border-radius: 15px !important;" data-bs-dismiss="modal">
                        Đóng
                    </button>
                    <button type="submit"
                        class="btn btn-clean px-4 py-1.5 fw-bold shadow-sm d-inline-flex align-items-center gap-1.5"
                        style="border-radius: 15px !important;">
                        <i class="bi bi-send-fill small"></i> Gửi báo giá
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Hộp thoại xác nhận chốt đơn và nhập tiền bớt (nếu có) -->
<div class="modal fade" id="modalChotDonNongHo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px !important; overflow: hidden;">
            <form action="index.php?trang=don_hang_xac_nhan" method="POST">
                <?= the_csrf_input() ?>
                <input type="hidden" name="ma_don_hang" id="cdMaDonHang">
                <input type="hidden" id="cdGiaBanDauInput">
                <input type="hidden" id="cdTongTienInput">

                <div class="modal-header py-3 px-3.5 border-bottom bg-transparent">
                    <h6 class="modal-title fw-bold text-dark mb-0 fs-6">
                        Xác nhận đơn
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>

                <div class="modal-body p-3 p-sm-4">
                    <!-- Thông tin tóm tắt đơn hàng -->
                    <div class="p-3 bg-light rounded-3 border mb-3" style="border-radius: 14px !important;">
                        <div class="d-flex justify-content-between align-items-center mb-1.5">
                            <div class="fw-bold text-dark fs-6" id="cdTenSP"></div>
                        </div>
                        <span id="cdMaHienThi" class="d-none"></span>
                        <div class="d-flex flex-wrap align-items-center gap-2 small text-muted">
                            <span>Đặt mua: <strong class="text-dark" id="cdSoLuongHienThi">0 kg</strong></span>
                            <span class="text-muted opacity-50">|</span>
                            <span>Giá khách đặt: <strong class="text-dark" id="cdGiaBanDauHienThi">0
                                    đ/kg</strong></span>
                            <span class="text-muted opacity-50">|</span>
                            <span>Hiện có: <strong class="text-dark" id="cdTonKhoHienThi">0 kg</strong></span>
                        </div>
                        <div id="cdAlertKho"
                            class="alert alert-danger py-2 px-3 small rounded-3 mt-2 mb-0 d-none d-flex align-items-center gap-2">
                            <i class="bi bi-exclamation-triangle-fill flex-shrink-0 fs-6"></i>
                            <span id="cdAlertKhoNoiDung">Số lượng còn lại trong vườn không đủ để chốt đơn này.</span>
                        </div>
                        <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center small">
                            <span class="text-muted">Tiền hàng ban đầu:</span>
                            <strong class="text-dark fw-bold" id="cdTongTienBanDauHienThi">0 đ</strong>
                        </div>
                    </div>

                    <!-- Mức giá chốt cuối cùng -->
                    <div class="mb-3">
                        <label for="cdGiaChot" class="form-label small fw-bold text-dark mb-1">
                            Mức giá chốt đơn (đ/<span id="cdDonViGia">kg</span>) <span class="text-danger">*</span>
                        </label>
                        <input type="number" inputmode="decimal" step="any" min="1" name="gia_chot" id="cdGiaChot"
                            class="form-control form-control-lg fw-bold text-success fs-5 px-3 py-2"
                            style="border-radius: 12px;" required placeholder="Nhập giá chốt cho khách..."
                            oninput="capNhatPreview('cd')">
                    </div>

                    <!-- Tiền bớt cho khách (nếu có) -->
                    <div class="mb-3">
                        <label for="cdGiaTriGiam" class="form-label small fw-bold text-dark mb-1">
                            Tiền bớt cho khách (nếu có)
                        </label>
                        <div class="position-relative">
                            <input type="number" inputmode="decimal" step="1000" min="0" name="tien_giam" id="cdGiaTriGiam"
                                class="form-control form-control-lg px-3 py-2 fw-semibold pe-5"
                                style="border-radius: 12px;" placeholder="0" oninput="capNhatPreview('cd')">
                            <span
                                class="position-absolute end-0 top-50 translate-middle-y me-3 text-muted fw-bold small pe-none">VNĐ</span>
                        </div>
                    </div>

                    <!-- Khung tổng thanh toán -->
                    <div class="p-3 mb-3 nh-modal-preview-box">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted small fw-semibold d-block">Tổng tiền khách trả:</span>
                                <span class="fw-bold fs-6 text-dark">Sau khi chốt</span>
                            </div>
                            <strong class="text-success fs-3 fw-bold" id="cdPreviewTongTien">0 đ</strong>
                        </div>
                        <div id="cdPreviewSoTienGiam" class="text-end small mt-1"></div>
                    </div>

                    <!-- Ghi chú cho khách -->
                    <div class="mb-1">
                        <label for="cdGhiChu" class="form-label small fw-bold text-dark mb-1">
                            Ghi chú cho khách <span class="text-muted fw-normal">(không bắt buộc)</span>
                        </label>
                        <input type="text" name="ghi_chu" id="cdGhiChu" class="form-control px-3 py-2"
                            style="border-radius: 12px;" placeholder="Ví dụ: Giao sáng mai, hàng mới hái...">
                    </div>
                </div>

                <div
                    class="modal-footer py-2.5 px-3.5 border-top bg-light bg-opacity-50 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light border px-3.5 py-1.5 fw-semibold text-secondary"
                        style="border-radius: 15px !important;" data-bs-dismiss="modal">
                        Đóng
                    </button>
                    <button type="submit" id="btnXacNhanChotDon"
                        class="btn btn-clean px-4 py-1.5 fw-bold shadow-sm d-inline-flex align-items-center gap-1.5"
                        style="border-radius: 15px !important;">
                        <i class="bi bi-check-lg fs-5"></i> Xác nhận đơn
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Biến lưu thông tin đơn hiện tại
    let modalCurrentGiaGoc = 0;
    let modalCurrentSoLuong = 0;
    let modalCurrentDonViGia = 'kg';

    let cdCurrentGiaBanDau = 0;
    let cdCurrentSoLuong = 0;
    let cdCurrentDonViGia = 'kg';

    // Mở hộp thoại chốt đơn (nông hộ có thể nhập thêm tiền bớt cho khách)
    function moModalChotDon(maDonHang, maHienThi, tenSanPham, donViGia, giaHienTai, soLuong, donVi, ghiChuHienTai, tongTienHienTai, tienHangCoSo, sanLuongKho, donViKho) {
        document.getElementById('cdMaDonHang').value = maDonHang;
        document.getElementById('cdMaHienThi').textContent = maHienThi;
        document.getElementById('cdTenSP').textContent = tenSanPham;
        document.getElementById('cdDonViGia').textContent = donViGia;

        sanLuongKho = Number(sanLuongKho) || 0;
        donViKho = donViKho || donVi || 'kg';

        const elTonKho = document.getElementById('cdTonKhoHienThi');
        if (elTonKho) {
            elTonKho.textContent = sanLuongKho.toLocaleString('vi-VN') + ' ' + donViKho;
        }

        // Quy đổi số lượng đặt mua sang đơn vị kho để so sánh tồn kho (tấn, kg, nửa ký và chục, trái)
        let soLuongCanKho = Number(soLuong) || 0;
        const d1 = (donVi || '').toLowerCase().trim();
        const d2 = donViKho.toLowerCase().trim();

        const heSoKhoiLuongKg = function (dv) {
            if (dv === 'tấn' || dv === 'tan') return 1000;
            if (dv === 'kg' || dv === 'kilogram' || dv === 'ký') return 1;
            if (dv === 'nửa ký' || dv === 'nua ky' || dv === 'nửa_ký' || dv === 'nua_ky') return 0.5;
            return null;
        };
        const nhomDem = ['chục', 'chuc', 'trái', 'trai', 'quả', 'qua'];
        const hs1 = heSoKhoiLuongKg(d1);
        const hs2 = heSoKhoiLuongKg(d2);
        const laDemD1 = nhomDem.includes(d1);
        const laDemD2 = nhomDem.includes(d2);
        const coTheQuyDoi = (d1 === d2) || (hs1 !== null && hs2 !== null) || (laDemD1 && laDemD2);

        if (d1 === d2) {
            soLuongCanKho = Number(soLuong) || 0;
        } else if (hs1 !== null && hs2 !== null) {
            soLuongCanKho = ((Number(soLuong) || 0) * hs1) / hs2;
        } else if ((d1 === 'chục' || d1 === 'chuc') && ['trái', 'trai', 'quả', 'qua'].includes(d2)) {
            soLuongCanKho *= 12;
        } else if (['trái', 'trai', 'quả', 'qua'].includes(d1) && (d2 === 'chục' || d2 === 'chuc')) {
            soLuongCanKho /= 12;
        }

        const elAlertKho = document.getElementById('cdAlertKho');
        const elAlertKhoNoiDung = document.getElementById('cdAlertKhoNoiDung');
        const btnChot = document.getElementById('btnXacNhanChotDon');

        if (!coTheQuyDoi) {
            // Chặn chốt tự động khi đơn vị đặt và đơn vị kho không cùng nhóm quy đổi
            if (elAlertKho && elAlertKhoNoiDung) {
                elAlertKho.classList.remove('d-none', 'alert-warning');
                elAlertKho.classList.add('alert-danger');
                elAlertKhoNoiDung.innerHTML = '<strong><i class="bi bi-exclamation-triangle-fill me-1"></i>Đơn vị chưa tương thích:</strong> Khách đặt theo <strong>' + donVi + '</strong> nhưng vườn đang để kho theo <strong>' + donViKho + '</strong>. Vui lòng cập nhật lại đơn vị sản phẩm hoặc hủy đơn này để tránh trừ sai kho.';
            }
            if (btnChot) {
                btnChot.disabled = true;
                btnChot.classList.add('opacity-50');
                btnChot.title = 'Đơn vị đặt và đơn vị kho không cùng nhóm quy đổi';
            }
        } else if (sanLuongKho <= 0 || soLuongCanKho > sanLuongKho) {
            if (elAlertKho && elAlertKhoNoiDung) {
                elAlertKho.classList.remove('d-none', 'alert-warning');
                elAlertKho.classList.add('alert-danger');
                elAlertKhoNoiDung.textContent = 'Vườn hiện chỉ còn ' + sanLuongKho.toLocaleString('vi-VN') + ' ' + donViKho + ', không đủ giao cho đơn (' + Number(soLuong).toLocaleString('vi-VN') + ' ' + donVi + '). Không thể chốt đơn.';
            }
            if (btnChot) {
                btnChot.disabled = true;
                btnChot.classList.add('opacity-50');
                btnChot.title = 'Vườn không đủ hàng';
            }
        } else {
            if (elAlertKho) {
                elAlertKho.classList.add('d-none');
            }
            if (btnChot) {
                btnChot.disabled = false;
                btnChot.classList.remove('opacity-50');
                btnChot.title = '';
            }
        }

        cdCurrentGiaBanDau = Number(giaHienTai) > 0 ? Number(giaHienTai) : 0;
        cdCurrentSoLuong = Number(soLuong) > 0 ? Number(soLuong) : 1;
        cdCurrentDonViGia = donViGia;

        document.getElementById('cdSoLuongHienThi').textContent = Number(soLuong).toLocaleString('vi-VN') + ' ' + donVi;
        document.getElementById('cdGiaBanDauHienThi').textContent = Number(cdCurrentGiaBanDau).toLocaleString('vi-VN') + ' đ/' + donViGia;

        const tienHangHienTai = (tienHangCoSo && Number(tienHangCoSo) > 0)
            ? Math.round(Number(tienHangCoSo))
            : Math.round(cdCurrentGiaBanDau * cdCurrentSoLuong);

        const elTongBanDau = document.getElementById('cdTongTienBanDauHienThi');
        if (elTongBanDau) {
            elTongBanDau.textContent = tienHangHienTai.toLocaleString('vi-VN') + ' đ';
        }

        // Kiểm tra xem đơn đã có bớt tiền sẵn chưa
        let valBớtSanCo = 0;
        if (tongTienHienTai && Number(tongTienHienTai) > 0 && Number(tongTienHienTai) < tienHangHienTai) {
            valBớtSanCo = tienHangHienTai - Math.round(Number(tongTienHienTai));
        }

        document.getElementById('cdGiaTriGiam').value = valBớtSanCo > 0 ? valBớtSanCo : '';
        document.getElementById('cdGiaBanDauInput').value = cdCurrentGiaBanDau;
        document.getElementById('cdGiaChot').value = cdCurrentGiaBanDau;
        document.getElementById('cdGhiChu').value = ghiChuHienTai ? ghiChuHienTai : '';

        capNhatPreview('cd');

        const elModal = document.getElementById('modalChotDonNongHo');
        const modal = bootstrap.Modal.getOrCreateInstance ? bootstrap.Modal.getOrCreateInstance(elModal) : new bootstrap.Modal(elModal);
        modal.show();
    }

    // Mở hộp thoại nhập đơn giá báo lại
    function moModalBaoGia(maDonHang, maHienThi, tenSanPham, donViGia, giaHienTai, soLuong, donVi, ghiChuHienTai, tongTienHienTai, tienHangCoSo) {
        document.getElementById('bgMaDonHang').value = maDonHang;
        document.getElementById('bgMaHienThi').textContent = maHienThi;
        document.getElementById('bgTenSP').textContent = tenSanPham;
        document.getElementById('bgDonViGia').textContent = donViGia;

        modalCurrentGiaGoc = Number(giaHienTai) > 0 ? Number(giaHienTai) : 0;
        modalCurrentSoLuong = Number(soLuong) > 0 ? Number(soLuong) : 1;
        modalCurrentDonViGia = donViGia;

        document.getElementById('bgSoLuongHienThi').textContent = Number(soLuong).toLocaleString('vi-VN') + ' ' + donVi;
        document.getElementById('bgGiaGocHienThi').textContent = Number(modalCurrentGiaGoc).toLocaleString('vi-VN') + ' đ/' + donViGia;

        const tienHangHienTai = (tienHangCoSo && Number(tienHangCoSo) > 0)
            ? Math.round(Number(tienHangCoSo))
            : Math.round(modalCurrentGiaGoc * modalCurrentSoLuong);

        const elTongBanDau = document.getElementById('bgTongTienBanDauHienThi');
        if (elTongBanDau) {
            elTongBanDau.textContent = tienHangHienTai.toLocaleString('vi-VN') + ' đ';
        }

        let valBớtSanCo = 0;
        if (tongTienHienTai && Number(tongTienHienTai) > 0 && Number(tongTienHienTai) < tienHangHienTai) {
            valBớtSanCo = tienHangHienTai - Math.round(Number(tongTienHienTai));
        }

        document.getElementById('bgGiaTriGiam').value = valBớtSanCo > 0 ? valBớtSanCo : '';
        document.getElementById('bgGiaBanDauInput').value = modalCurrentGiaGoc;
        document.getElementById('bgGiaMoi').value = modalCurrentGiaGoc;
        document.getElementById('bgGhiChu').value = ghiChuHienTai ? ghiChuHienTai : '';

        capNhatPreview('bg');

        const elModal = document.getElementById('modalBaoGiaNongHo');
        const modal = bootstrap.Modal.getOrCreateInstance ? bootstrap.Modal.getOrCreateInstance(elModal) : new bootstrap.Modal(elModal);
        modal.show();
    }

    // Khi người dùng gõ vào ô "Số tiền muốn bớt" (VNĐ) hoặc "Mức giá chốt/báo lại" (đ/kg)
    function dongBoMucGiamSangGia(prefix) {
        capNhatPreview(prefix);
    }

    function dongBoGiaSangMucGiam(prefix) {
        capNhatPreview(prefix);
    }

    // Cập nhật khung xem trước tính toán: lấy tiền hàng theo giá thương lượng trừ số tiền bớt = thành tiền cuối
    function capNhatPreview(prefix) {
        const soLuong = (prefix === 'cd') ? cdCurrentSoLuong : modalCurrentSoLuong;

        const inputGia = document.getElementById(prefix === 'cd' ? 'cdGiaChot' : 'bgGiaMoi');
        const inputGiam = document.getElementById(prefix + 'GiaTriGiam');
        const inputTongTien = document.getElementById(prefix + 'TongTienInput');
        const boxTongTien = document.getElementById(prefix === 'cd' ? 'cdPreviewTongTien' : 'previewTongTienMoi');
        const boxSoTienGiam = document.getElementById(prefix === 'cd' ? 'cdPreviewSoTienGiam' : 'previewSoTienGiam');

        // Giá chốt hoặc giá báo lại do nông hộ nhập
        const gia = Number(inputGia ? inputGia.value : 0) || 0;
        // Số tiền muốn bớt (VNĐ): do nông hộ nhập
        const valBớt = Math.max(0, Math.round(Number(inputGiam ? inputGiam.value : 0) || 0));

        // Tiền hàng tính theo giá thương lượng
        const tienHang = Math.round(gia * soLuong);
        // Thành tiền sau khi trừ tiền bớt
        const tongThanhToanSauGiam = Math.max(0, tienHang - valBớt);

        if (inputTongTien) {
            inputTongTien.value = tongThanhToanSauGiam;
        }

        // Cập nhật số tiền hiển thị
        boxTongTien.textContent = tongThanhToanSauGiam.toLocaleString('vi-VN') + ' đ';

        // Phía dưới tổng thanh toán: cảnh báo nếu tiền bớt >= tiền hàng, hoặc hiện số tiền nông hộ giảm nếu có bớt
        if (tienHang > 0 && valBớt >= tienHang) {
            boxSoTienGiam.innerHTML = `<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1 fw-bold">Số tiền bớt phải nhỏ hơn ${tienHang.toLocaleString('vi-VN')} đ</span>`;
        } else if (valBớt > 0) {
            boxSoTienGiam.innerHTML = `<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1 fw-bold">Nông hộ giảm: -${valBớt.toLocaleString('vi-VN')} đ</span>`;
        } else {
            boxSoTienGiam.innerHTML = '';
        }
    }

    // Xác nhận đơn hàng (Dành cho Người Mua chấp nhận báo giá mới)
    function xacNhanDonHang(maDonHang, maHienThi) {
        moModalXacNhan(
            'Xác Nhận Đơn Hàng',
            'Đồng ý nhận đơn theo mức giá mới này?',
            function () {
                guiYeuCauPost('index.php?trang=don_hang_xac_nhan', { id: maDonHang });
            },
            'Đồng Ý Giá Mới',
            'btn-success'
        );
    }

    // Xác nhận hoàn thành đơn
    function xacNhanHoanThanh(maDonHang, maHienThi) {
        moModalXacNhan(
            'Hoàn Tất Giao Hàng',
            'Xác nhận đơn hàng đã giao dịch thành công?',
            function () {
                guiYeuCauPost('index.php?trang=don_hang_hoan_thanh', { id: maDonHang });
            },
            'Xác Nhận Xong',
            'btn-success'
        );
    }

    // Xác nhận hủy đơn
    function xacNhanHuyDon(maDonHang, maHienThi) {
        moModalXacNhan(
            'Hủy Đơn Hàng',
            'Bạn có chắc chắn muốn hủy đơn hàng này?',
            function () {
                guiYeuCauPost('index.php?trang=don_hang_huy', { id: maDonHang });
            },
            'Hủy Đơn',
            'btn-danger'
        );
    }

    // Tự động tìm kiếm tức thì theo từ khóa nhập vào (không cần bấm kính lúp hay lọc)
    function xuLyTimKiemDonHang() {
        const input = document.getElementById('nhInputTimKiemDonHang');
        const btnXoa = document.getElementById('btnXoaTimKiemDonHang');
        const tuKhoa = input ? input.value.trim().toLowerCase() : '';

        if (btnXoa) {
            if (tuKhoa.length > 0) {
                btnXoa.classList.remove('d-none');
            } else {
                btnXoa.classList.add('d-none');
            }
        }

        const mobileCards = document.querySelectorAll('.nh-item-don-hang-mobile');
        const desktopRows = document.querySelectorAll('.nh-item-don-hang-desktop');
        const khongTimThay = document.getElementById('nhDonHangKhongTimThay');

        let soHienThiMobile = 0;
        let soHienThiDesktop = 0;

        mobileCards.forEach(card => {
            const data = (card.getAttribute('data-search') || '').toLowerCase();
            if (tuKhoa === '' || data.includes(tuKhoa)) {
                card.classList.remove('d-none');
                soHienThiMobile++;
            } else {
                card.classList.add('d-none');
            }
        });

        desktopRows.forEach(row => {
            const data = (row.getAttribute('data-search') || '').toLowerCase();
            if (tuKhoa === '' || data.includes(tuKhoa)) {
                row.classList.remove('d-none');
                soHienThiDesktop++;
            } else {
                row.classList.add('d-none');
            }
        });

        if (khongTimThay) {
            if (soHienThiMobile === 0 && soHienThiDesktop === 0 && (mobileCards.length > 0 || desktopRows.length > 0)) {
                khongTimThay.classList.remove('d-none');
            } else {
                khongTimThay.classList.add('d-none');
            }
        }
    }

    // Xóa từ khóa tìm kiếm và phục hồi toàn bộ danh sách đơn hàng
    function xoaTuKhoaDonHang() {
        const input = document.getElementById('nhInputTimKiemDonHang');
        if (input) {
            input.value = '';
            input.focus();
            xuLyTimKiemDonHang();
        }
    }

    // Đồng bộ từ khóa tìm kiếm vào hidden input của form lọc khi gõ
    const origXuLyTimKiem = xuLyTimKiemDonHang;
    xuLyTimKiemDonHang = function () {
        const input = document.getElementById('nhInputTimKiemDonHang');
        const hiddenInput = document.getElementById('hiddenTuKhoa');
        if (hiddenInput && input) {
            hiddenInput.value = input.value;
        }
        origXuLyTimKiem();
    };

    document.addEventListener('DOMContentLoaded', function () {
        xuLyTimKiemDonHang();

        // Khởi tạo ô chọn lọc đơn hàng theo mốc thời gian
        if (typeof khoiTaoCustomSelectChoForm === 'function') {
            khoiTaoCustomSelectChoForm('loc_thoi_gian');
        }
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>