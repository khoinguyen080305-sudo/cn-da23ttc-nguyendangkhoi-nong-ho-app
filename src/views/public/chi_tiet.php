<?php
// views/public/chi_tiet.php
// Khởi tạo giá trị mặc định 
$sanPham = $sanPham ?? [];
if (empty($sanPham)) {
    chuyen_huong('index.php');
}

require_once __DIR__ . '/../layouts/header.php';
$nguoiDung = nguoi_dung_hien_tai();
$anhHienThi = duong_dan_anh_sp($sanPham['anh'] ?? '');
$dsAnhChiTiet = lay_danh_sach_anh_sp($sanPham);
$dsAnhUrls = array_map('duong_dan_anh_sp', $dsAnhChiTiet);
$coNhieuAnh = count($dsAnhUrls) > 1;
$coTheQuyDoiDonVi = true;
$maxMua = quy_doi_don_vi($sanPham['san_luong'], $sanPham['don_vi_san_luong'], $sanPham['don_vi_gia'], $coTheQuyDoiDonVi);
$minMua = $coTheQuyDoiDonVi ? so_luong_dat_toi_thieu($sanPham['don_vi_san_luong'], $sanPham['don_vi_gia']) : 0.1;
$soLuongMacDinh = ($minMua > 1 && $maxMua >= $minMua) ? $minMua : 1;
$khacDonVi = (mb_strtolower(trim($sanPham['don_vi_san_luong']), 'UTF-8') !== mb_strtolower(trim($sanPham['don_vi_gia']), 'UTF-8'));
$giaGoc = ($sanPham['gia'] !== null && $sanPham['gia'] > 0) ? (float) $sanPham['gia'] : 0;
$ttChiTiet = dinh_dang_tinh_trang_sp($sanPham['tinh_trang'] ?? 'con_hang', $sanPham['ngay_thu_hoach'] ?? null, $sanPham['san_luong']);
$hetHang = ((float) $sanPham['san_luong'] <= 0 || ($ttChiTiet['tinh_trang_hien_tai'] ?? '') === 'het_hang');
$laSapThuHoach = (!$hetHang && ($ttChiTiet['tinh_trang_hien_tai'] ?? '') === 'sap_thu_hoach');
$laChuSoHuu = (co_vai_tro('nong_ho') && $sanPham['ma_nong_ho'] == ($nguoiDung['ma_nguoi_dung'] ?? 0));

// Xử lý chuẩn hóa địa chỉ nông hộ tránh lặp từ (ví dụ: "Vĩnh Long, Xã Bình Phú, Vĩnh Long")
$diaChiHienThi = dinh_dang_dia_chi_day_du(
    $sanPham['dia_chi'] ?? '',
    $sanPham['phuong_xa_nong_ho'] ?? '',
    $sanPham['tinh_nong_ho'] ?? ''
);
?>

<div class="container py-3 py-lg-4" style="max-width: 1040px;">
    <!-- THANH ĐIỀU HƯỚNG QUAY LẠI & BREADCRUMB -->
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <a href="javascript:history.back()"
            class="btn btn-sm btn-light border px-3 py-1.5 fw-bold shadow-sm text-dark text-decoration-none d-inline-flex align-items-center"
            style="border-radius: 15px !important; font-size: 0.85rem;">
            <i class="bi bi-chevron-left me-1 text-success fw-bold"></i>Quay lại
        </a>
    </div>

    <!-- THẺ CHÍNH CHI TIẾT SẢN PHẨM: ĐƠN GIẢN, TRỰC QUAN, DỄ HIỂU -->
    <div class="nh-detail-card-unified p-3 p-md-4" style="border-radius: 15px;">
        <div class="row g-4 align-items-start">

            <!-- CỘT TRÁI (5 CỘT): ẢNH NÔNG SẢN & CAM KẾT CHẤT LƯỢNG -->
            <div class="col-lg-5 col-md-5">
                <!-- KHUNG ẢNH NÔNG SẢN TOÀN DIỆN (HIỂN THỊ TRỌN VẸN 100% ẢNH, KHÔNG BỊ CẮT XÉN) -->
                <div class="nh-detail-img-box" id="nhDetailImgBox">
                    <!-- NỀN MỜ NGHỆ THUẬT LẤY TỪ CHÍNH ẢNH (TỰ ĐỘNG THÍCH ỨNG CẢ ẢNH DỌC LẪN ẢNH NGANG) -->
                    <div class="nh-detail-img-backdrop" id="imgDetailBackdrop"
                        style="background-image: url('<?= $anhHienThi ?>');"></div>

                    <!-- ẢNH CHÍNH HIỂN THỊ TOÀN DIỆN TRỌN VẸN NÔNG SẢN -->
                    <img src="<?= $anhHienThi ?>" alt="<?= htmlspecialchars($sanPham['ten']) ?>" id="imgDetailMain"
                        class="nh-detail-img-main" onerror="this.src='assets/images/nong_san_mac_dinh.svg'"
                        onclick="moXemAnhHienTai()">

                    <?php if ($coNhieuAnh): ?>
                        <!-- Nút mũi tên chuyển qua lại giữa các ảnh nông sản -->
                        <button type="button" class="nh-gallery-nav-btn nh-gallery-prev" onclick="chuyenAnhLienKe(-1)"
                            aria-label="Xem ảnh trước" title="Ảnh trước (Phím mũi tên trái)">
                            <i class="bi bi-chevron-left"></i>
                        </button>

                        <button type="button" class="nh-gallery-nav-btn nh-gallery-next" onclick="chuyenAnhLienKe(1)"
                            aria-label="Xem ảnh tiếp theo" title="Ảnh tiếp theo (Phím mũi tên phải)">
                            <i class="bi bi-chevron-right"></i>
                        </button>

                        <!-- Khung đếm số thứ tự ảnh hiện tại (ví dụ: 1 / 5) -->
                        <div class="nh-gallery-counter-pill" id="galleryCounterPill" title="Ảnh hiện tại / Tổng số ảnh">
                            <span id="galleryCurrentIdx">1</span> / <span><?= count($dsAnhUrls) ?></span>
                        </div>
                    <?php endif; ?>

                    <!-- NÚT XEM TOÀN MÀN HÌNH / PHÓNG TO GÓC DƯỚI PHẢI -->
                    <button type="button" class="nh-btn-zoom-img" onclick="moXemAnhHienTai()"
                        title="Nhấp để xem ảnh toàn diện">
                        <i class="bi bi-arrows-fullscreen"></i>
                    </button>

                    <!-- TEM CHỨNG NHẬN GÓC TRÊN TRÁI -->
                    <?php $dsCnChiTiet = dinh_dang_chung_nhan($sanPham['chung_nhan'] ?? ''); ?>
                    <?php if (!empty($dsCnChiTiet)): ?>
                        <div class="nh-detail-certs-wrap">
                            <?php foreach ($dsCnChiTiet as $cn): ?>
                                <span class="nh-badge-glass-cert <?= $cn['badge_class'] ?>"
                                    title="Chứng nhận <?= htmlspecialchars($cn['ten']) ?>">
                                    <?= htmlspecialchars($cn['ten']) ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- TRẠNG THÁI GÓC TRÊN PHẢI -->
                    <span class="nh-detail-status-badge <?= htmlspecialchars($ttChiTiet['tinh_trang_hien_tai']) ?>">
                        <?= htmlspecialchars($ttChiTiet['nhan_kem_ngay']) ?>
                    </span>
                </div>

                <!-- DẢI ẢNH THU NHỎ (THUMBNAILS GALLERY CHO TỐI ĐA 5 ẢNH) -->
                <?php if ($coNhieuAnh): ?>
                    <div class="nh-detail-thumbs-wrap mt-2.5 d-flex align-items-center gap-2 overflow-x-auto py-1"
                        id="nhDetailThumbsWrap">
                        <?php foreach ($dsAnhUrls as $idx => $duongDanThumb): ?>
                            <button type="button" class="nh-detail-thumb-item <?= $idx === 0 ? 'active' : '' ?>"
                                onclick="chuyenAnhTheoChiSo(<?= $idx ?>)" data-index="<?= $idx ?>"
                                title="Xem ảnh <?= $idx + 1 ?>">
                                <img src="<?= $duongDanThumb ?>" alt="Ảnh <?= $idx + 1 ?>"
                                    onerror="this.src='assets/images/nong_san_mac_dinh.svg'">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- CỘT PHẢI (7 CỘT): TIÊU ĐỀ, BẢNG GIÁ, ĐẶT MUA & THÔNG TIN NHÀ VƯỜN -->
            <div class="col-lg-7 col-md-7 ps-lg-2">
                <!-- DANH MỤC NÔNG SẢN -->
                <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
                    <span
                        class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill fw-bold"
                        style="font-size: 0.85rem;">
                        <?= htmlspecialchars($sanPham['ten_danh_muc']) ?>
                    </span>
                </div>

                <!-- TÊN NÔNG SẢN TO RÕ -->
                <h1 class="nh-page-title mb-3" style="font-size: 1.85rem; line-height: 1.25;">
                    <?= htmlspecialchars($sanPham['ten']) ?>
                </h1>

                <!-- BẢNG GIÁ & KHO SẠCH SẼ, NỔI BẬT ĐIỂM CHÍNH -->
                <div class="nh-detail-price-box <?= $laSapThuHoach ? 'is-preorder' : '' ?> mb-3">
                    <div class="row g-0 align-items-center">
                        <!-- GIÁ BÁN TẠI VƯỜN -->
                        <div class="col-6 pe-3">
                            <span class="small fw-semibold text-muted d-block mb-1" style="font-size: 0.82rem;">
                                <?= $laSapThuHoach ? 'Giá dự kiến tại vườn' : 'Giá tại vườn' ?>
                            </span>
                            <?php if ($sanPham['gia'] !== null && $sanPham['gia'] > 0): ?>
                                <div class="d-flex align-items-baseline gap-1 flex-wrap">
                                    <span class="nh-detail-price-val">
                                        <?= dinh_dang_tien($sanPham['gia']) ?>
                                    </span>
                                    <span class="text-muted fw-semibold small">/
                                        <?= htmlspecialchars($sanPham['don_vi_gia']) ?></span>
                                </div>
                            <?php else: ?>
                                <span
                                    class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 small fw-bold rounded-pill">
                                    Liên hệ báo giá
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- SỐ LƯỢNG HIỆN CÓ (TỰ ĐỘNG THÍCH ỨNG: < 1 TẤN HIỆN KG) -->
                        <div class="col-6 ps-3 ps-sm-4 nh-detail-stock-col">
                            <span class="small fw-semibold text-muted d-block mb-1" style="font-size: 0.82rem;">
                                <?= $laSapThuHoach ? 'Sản lượng dự kiến' : 'Hiện có' ?>
                            </span>
                            <?php $khoTM = tach_kho_thong_minh($sanPham['san_luong'], $sanPham['don_vi_san_luong']); ?>
                            <div class="nh-detail-stock-val">
                                <?= $khoTM['so_luong'] ?> <span
                                    class="fs-6 fw-semibold text-muted"><?= htmlspecialchars($khoTM['don_vi']) ?></span>
                            </div>
                            <?php if ($khacDonVi && mb_strtolower(trim($khoTM['don_vi']), 'UTF-8') !== mb_strtolower(trim($sanPham['don_vi_gia']), 'UTF-8')): ?>
                                <span class="text-muted small fw-normal d-block mt-0.5" style="font-size: 0.85rem;">(~
                                    <?= dinh_dang_so_luong($maxMua) ?>
                                    <?= htmlspecialchars($sanPham['don_vi_gia']) ?>)</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php if ($laSapThuHoach && !$laChuSoHuu && !co_vai_tro('admin')): ?>
                    <div class="nh-harvest-preorder-box mb-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-1">
                            <span class="fw-bold d-inline-flex align-items-center gap-1.5 nh-preorder-title">
                                <i class="bi bi-calendar-event-fill"></i>
                                Đặt hàng trước mùa vụ
                            </span>
                            <?php if (!empty($ttChiTiet['ngay_dinh_dang'])): ?>
                                <span class="nh-preorder-date-pill">
                                    Thu hoạch: <?= htmlspecialchars($ttChiTiet['ngay_dinh_dang']) ?>
                                    <?php if (($ttChiTiet['so_ngay_con_lai'] ?? 0) > 0): ?>
                                        (còn <?= (int) $ttChiTiet['so_ngay_con_lai'] ?> ngày)
                                    <?php endif; ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <p class="small mb-0 nh-preorder-desc">
                            Nông sản đang trong vườn, chưa cắt bán ngay. Bạn có thể đặt giữ sản lượng và thương lượng giá trước; nhà vườn sẽ chốt đơn và hẹn ngày cắt giao hàng.
                        </p>
                    </div>
                <?php endif; ?>

                <!-- KHU VỰC THAO TÁC THEO VAI TRÒ -->
                <div class="mb-3">
                    <?php if ($hetHang && !$laChuSoHuu && !co_vai_tro('admin')): ?>
                        <!-- THÔNG BÁO TẠM HẾT HÀNG CHO KHÁCH & NGƯỜI MUA (KHÔNG HIỆN NÚT MUA) -->
                        <div class="alert alert-warning border-0 p-3 mb-3 d-flex align-items-start gap-2.5 shadow-sm"
                            style="background: #fffbeb; border: 1.5px solid #fde68a !important; border-radius: 15px !important;">
                            <div class="w-100">
                                <h2 class="h6 fw-bold text-dark mb-1">Nông sản này hiện đã tạm hết hàng</h2>
                                <p class="small text-muted mb-2.5" style="line-height: 1.5;">
                                    Số lượng hiện có là <strong>0
                                        <?= htmlspecialchars($sanPham['don_vi_san_luong']) ?></strong>.
                                    Nhà vườn đang chuẩn bị cho vụ thu hoạch hoặc đợt cung ứng tiếp theo. Bạn có thể liên hệ
                                    trực tiếp nhà vườn để đặt trước hoặc khám phá các nông sản khác cùng danh mục.
                                </p>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php if (da_dang_nhap()): ?>
                                        <a href="tel:<?= htmlspecialchars($sanPham['sdt']) ?>"
                                            class="btn btn-sm btn-outline-success fw-bold"
                                            style="border-radius: 15px !important;">
                                            Gọi Nhà Vườn
                                        </a>
                                    <?php endif; ?>
                                    <a href="index.php" class="btn btn-sm btn-success fw-bold"
                                        style="border-radius: 15px !important;">
                                        Khám Phá Nông Sản Khác
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php elseif (co_vai_tro('nguoi_mua')): ?>
                        <!-- FORM ĐẶT MUA DÀNH CHO NGƯỜI MUA (CHUẨN THƯƠNG MẠI ĐIỆN TỬ, DỄ HIỂU NHẤT) -->
                        <form action="index.php?trang=them_gio_hang" method="POST" id="formDatHangChiTiet"
                            onsubmit="return kiemTraFormDatHang(event)">
                            <?= the_csrf_input() ?>
                            <input type="hidden" name="ma_san_pham" value="<?= $sanPham['ma_san_pham'] ?>">
                            <input type="hidden" name="gia_de_nghi" id="inputGiaDeNghi"
                                value="<?= $giaGoc > 0 ? $giaGoc : '' ?>">

                            <!-- KHỐI TÙY CHỌN MUA / ĐẶT HÀNG TRƯỚC GỌN GÀNG, LIỀN MẠCH -->
                            <div class="p-3 bg-light rounded-3 border mb-3 <?= $laSapThuHoach ? 'nh-preorder-form-panel' : '' ?>" style="border-radius: 16px !important;">
                                <!-- HÀNG 1: SỐ LƯỢNG -->
                                <div class="d-flex align-items-center justify-content-between gap-3 pb-2.5 border-bottom">
                                    <div>
                                        <label class="form-label small fw-bold text-dark mb-0">
                                            <?= $laSapThuHoach ? 'Số lượng đặt trước' : 'Số lượng mua' ?>
                                        </label>
                                        <span class="text-muted d-block" style="font-size: 0.85rem;">
                                            <?php if ($coTheQuyDoiDonVi): ?>
                                                Tối đa: <strong class="text-dark"><?= dinh_dang_so_luong($maxMua) ?></strong>
                                                <?= htmlspecialchars($sanPham['don_vi_gia']) ?>
                                                <?php if ($minMua > 1): ?>
                                                    · Tối thiểu <?= dinh_dang_so_luong($minMua) ?>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="text-warning-emphasis fw-semibold">Đơn vị kho và đơn vị tính giá khác nhau</span>
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                    <div class="text-end">
                                        <div class="nh-qty-control" id="khungSoLuongMua">
                                            <button type="button" class="nh-qty-btn" onclick="tangGiamSoLuong(-1)"
                                                aria-label="Giảm số lượng">
                                                <i class="bi bi-dash-lg"></i>
                                            </button>
                                            <input type="number" inputmode="decimal" step="any" min="<?= $minMua ?>" max="<?= $coTheQuyDoiDonVi ? $maxMua : 99999999 ?>" name="so_luong"
                                                id="inputSoLuongMua" class="nh-qty-input" value="<?= $soLuongMacDinh ?>" required
                                                oninput="capNhatTongTienUocTinh()">
                                            <button type="button" class="nh-qty-btn" onclick="tangGiamSoLuong(1)"
                                                aria-label="Tăng số lượng">
                                                <i class="bi bi-plus-lg"></i>
                                            </button>
                                        </div>
                                        <div id="canhBaoVuotSoLuong" class="text-danger small mt-1 d-none"
                                            style="font-size: 0.85rem;">
                                            Tối thiểu <?= dinh_dang_so_luong($minMua) ?>, tối đa <?= dinh_dang_so_luong($maxMua) ?>
                                            <?= htmlspecialchars($sanPham['don_vi_gia']) ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- HÀNG 2: GIÁ ĐỀ XUẤT THƯƠNG LƯỢNG -->
                                <div class="d-flex align-items-center justify-content-between gap-3 py-2.5 border-bottom">
                                    <div>
                                        <label for="inputGiaHienThi" class="form-label small fw-bold text-dark mb-0">
                                            <?= $laSapThuHoach ? 'Giá đặt trước' : 'Giá muốn mua' ?>
                                        </label>
                                        <?php if ($giaGoc <= 0): ?>
                                            <span class="text-muted d-block" style="font-size: 0.82rem;">Để trống nếu chờ nhà vườn báo giá</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-end">
                                        <div class="nh-price-input-group" id="khungGiaDeNghi">
                                            <input type="text" id="inputGiaHienThi" class="nh-price-field"
                                                aria-label="<?= ($laSapThuHoach ? 'Giá đặt trước' : 'Giá muốn mua') . ($giaGoc <= 0 ? ' (có thể để trống để chờ báo giá)' : '') ?>"
                                                value="<?= $giaGoc > 0 ? number_format($giaGoc, 0, ',', '.') : '' ?>"
                                                placeholder="<?= $giaGoc > 0 ? number_format($giaGoc, 0, ',', '.') : 'Thương lượng' ?>"
                                                oninput="dinhDangNhapGia(this)">
                                            <span class="nh-price-addon">đ /
                                                <?= htmlspecialchars($sanPham['don_vi_gia']) ?></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- HÀNG 3: TỔNG TIỀN TẠM TÍNH -->
                                <div class="d-flex align-items-center justify-content-between pt-2.5">
                                    <span class="fw-bold text-dark small"><?= $laSapThuHoach ? 'Ước tính đơn đặt:' : 'Tạm tính:' ?></span>
                                    <span class="fs-4 fw-extrabold <?= $laSapThuHoach ? 'nh-preorder-total-val' : 'text-success' ?>" id="nhanTongTienUocTinh">
                                        <?= $giaGoc > 0 ? dinh_dang_tien($giaGoc) : 'Chờ báo giá' ?>
                                    </span>
                                </div>
                            </div>

                            <!-- HÀNG 4: NÚT THÊM VÀO GIỎ HÀNG / ĐẶT HÀNG TRƯỚC TO RÕ DUY NHẤT -->
                            <button type="submit" id="btnThemGioHang"
                                class="btn <?= $laSapThuHoach ? 'nh-btn-preorder-lg' : 'btn-clean' ?> btn-lg w-100 py-2.5 fw-bold fs-6 shadow-sm d-flex align-items-center justify-content-center gap-2"
                                style="border-radius: 15px !important;">
                                <?php if ($laSapThuHoach && !$laChuSoHuu && !co_vai_tro('admin')): ?>
                                    <i class="bi bi-calendar-check-fill"></i> Thêm Vào Giỏ Đặt Trước
                                <?php else: ?>
                                    <i class="bi bi-cart-plus-fill"></i> Thêm Vào Giỏ Hàng
                                <?php endif; ?>
                            </button>
                        </form>

                    <?php elseif (co_vai_tro('nong_ho')): ?>
                        <!-- VAI TRÒ NÔNG HỘ -->
                        <?php if ($sanPham['ma_nong_ho'] == $nguoiDung['ma_nguoi_dung']): ?>
                            <div class="nh-role-box-nongho" style="border-radius: 15px !important;">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <div>
                                        <div class="fw-bold text-dark fs-6">Nông sản thuộc vườn của bạn</div>
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap gap-2 pt-2 border-top border-success-subtle mt-2">
                                    <a href="index.php?trang=nong_ho_form_san_pham&id=<?= $sanPham['ma_san_pham'] ?>"
                                        class="btn btn-clean fw-bold px-3.5 py-2 shadow-sm"
                                        style="border-radius: 15px !important;">
                                        Chỉnh Sửa
                                    </a>
                                    <a href="index.php?trang=nong_ho_san_pham" class="btn btn-outline-success fw-bold px-3 py-2"
                                        style="border-radius: 15px !important;">
                                        Nông Sản Của Tôi
                                    </a>
                                    <a href="index.php?trang=don_hang" class="btn btn-light border fw-bold px-3 py-2 text-dark"
                                        style="border-radius: 15px !important;">
                                        Đơn Đặt Hàng
                                    </a>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="nh-role-box-nongho bg-light border-secondary-subtle"
                                style="border-radius: 15px !important;">
                                <div class="fw-bold text-dark fs-6 mb-1">Góc kết nối nhà vườn đồng nghiệp</div>
                                <div class="text-muted small mb-2">
                                    Bạn đang đăng nhập tài khoản <strong>Nông Hộ</strong>. Để đặt mua hàng, vui lòng sử dụng tài
                                    khoản <strong>Người Mua</strong>.
                                </div>
                                <a href="index.php?nong_ho=<?= $sanPham['ma_nong_ho'] ?>"
                                    class="btn btn-light border fw-bold px-3 py-1.5 small"
                                    style="border-radius: 15px !important;">
                                    Xem Các Nông Sản Của Vườn Này
                                </a>
                            </div>
                        <?php endif; ?>

                    <?php elseif (co_vai_tro('admin')): ?>
                        <!-- VAI TRÒ ADMIN -->
                        <div class="nh-role-box-admin" style="border-radius: 15px !important;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="fw-bold text-dark fs-6">
                                    Chế Độ Quản Trị Viên
                                </div>
                                <span
                                    class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 rounded-pill small fw-bold">
                                    Công khai trên sàn
                                </span>
                            </div>
                            <div class="small text-muted mb-2">
                                Nông hộ: <?= htmlspecialchars($sanPham['ten_nong_ho']) ?> (SĐT:
                                <a href="tel:<?= htmlspecialchars($sanPham['sdt']) ?>" class="text-success fw-bold text-decoration-none" title="Gọi cho nhà vườn">
                                    <i class="bi bi-telephone-fill me-0.5" style="font-size: 0.72rem;"></i><?= htmlspecialchars($sanPham['sdt']) ?>
                                </a>)
                            </div>
                            <div class="d-flex flex-wrap gap-2 pt-1">
                                <a href="index.php?trang=admin_tong_quan&tu_khoa=<?= urlencode($sanPham['sdt']) ?>"
                                    class="btn btn-primary fw-bold px-3.5 py-1.5 small shadow-sm"
                                    style="border-radius: 15px !important;">
                                    Quản Lý Tài Khoản Nông Hộ Này
                                </a>
                                <a href="index.php?trang=admin_tong_quan"
                                    class="btn btn-outline-secondary fw-bold px-3 py-1.5 small"
                                    style="border-radius: 15px !important;">
                                    Về Quản trị
                                </a>
                            </div>
                        </div>

                    <?php else: ?>
                        <!-- KHÁCH CHƯA ĐĂNG NHẬP -->
                        <div class="nh-role-box-guest" style="border-radius: 15px !important;">
                            <div class="d-flex align-items-start gap-3 flex-wrap flex-sm-nowrap">
                                <div class="flex-grow-1">
                                    <h2 class="h6 fw-bold text-dark mb-1">
                                        <?= $laSapThuHoach ? 'Bạn muốn đặt hàng trước nông sản này?' : 'Bạn muốn thu mua nông sản này?' ?>
                                    </h2>
                                    <p class="text-muted small mb-3">
                                        <?= $laSapThuHoach
                                            ? 'Bạn cần đăng nhập bằng tài khoản <strong>Người Mua</strong> để đặt giữ sản lượng trước mùa vụ và thương lượng giá với nhà vườn.'
                                            : 'Bạn cần phải đăng nhập bằng tài khoản <strong>Người Mua</strong> để thương lượng giá và đặt hàng trực tiếp từ nhà vườn.' ?>
                                    </p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="index.php?trang=dang_nhap"
                                            class="btn btn-clean px-4 py-2 fw-bold shadow-sm text-nowrap"
                                            style="border-radius: 15px !important;">
                                            Đăng Nhập
                                        </a>
                                        <a href="index.php?trang=dang_ky"
                                            class="btn btn-outline-success px-3.5 py-2 fw-bold text-nowrap"
                                            style="border-radius: 15px !important;">
                                            Đăng Ký
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (!co_vai_tro('admin') && !$laChuSoHuu): ?>
                <!-- THẺ NÔNG HỘ / NHÀ VƯỜN CUNG CẤP (XUẤT XỨ UY TÍN) -->
                <div class="nh-farmer-compact mb-3" style="border-radius: 15px !important;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-2.5 overflow-hidden">
                            <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center flex-shrink-0 fw-bold"
                                style="width: 40px; height: 40px; font-size: 1rem;">
                                <?= mb_strtoupper(mb_substr($sanPham['ten_nong_ho'] ?? 'N', 0, 1, 'UTF-8'), 'UTF-8') ?>
                            </div>
                            <div class="overflow-hidden">
                                <div class="fw-bold text-dark text-truncate" style="font-size: 0.98rem;">
                                    <?= htmlspecialchars($sanPham['ten_nong_ho']) ?>
                                </div>
                                <div class="text-muted small text-truncate" style="font-size: 0.85rem;"
                                    title="<?= htmlspecialchars($diaChiHienThi) ?>">
                                    <?= htmlspecialchars($diaChiHienThi) ?>
                                </div>
                            </div>
                        </div>
                        <span
                            class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill small fw-bold flex-shrink-0">
                            Đã duyệt
                        </span>
                    </div>

                    <?php if (!empty($sanPham['don_thanh_cong']) && $sanPham['don_thanh_cong'] > 0): ?>
                        <div class="small text-muted py-1 border-top">
                            Đã bán thành công: <strong class="text-dark"><?= (int) $sanPham['don_thanh_cong'] ?> đơn
                                hàng</strong>
                        </div>
                    <?php endif; ?>

                    <!-- HOTLINE NHÀ VƯỜN -->
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                        <?php if (da_dang_nhap()): ?>
                            <a href="tel:<?= htmlspecialchars($sanPham['sdt']) ?>"
                                class="btn btn-sm btn-outline-success px-3 py-1 fw-bold text-decoration-none"
                                style="border-radius: 15px !important;">
                                Gọi ngay: <?= htmlspecialchars($sanPham['sdt']) ?>
                            </a>
                        <?php else: ?>
                            <div class="small">
                                <span class="text-dark fw-bold"><?= che_so_dien_thoai($sanPham['sdt']) ?></span>
                                <a href="index.php?trang=dang_nhap" class="ms-1 text-success fw-bold text-decoration-none">
                                    (Đăng nhập)
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    // TĂNG GIẢM SỐ LƯỢNG MUA 1 CHẠM
    function tangGiamSoLuong(delta) {
        const input = document.getElementById('inputSoLuongMua');
        if (!input) return;

        let hienTai = parseFloat(input.value) || 0;
        let moi = Math.round((hienTai + delta) * 100) / 100;

        let min = parseFloat(input.min) || 0.1;
        let max = parseFloat(input.max) || 99999999;

        if (moi < min) moi = min;
        if (moi > max) moi = max;

        input.value = moi;
        capNhatTongTienUocTinh();
    }

    // ĐỊNH DẠNG Ô NHẬP GIÁ TIỀN TỰ ĐỘNG THÊM DẤU CHẤM HÀNG NGHÌN (12000 -> 12.000)
    function dinhDangNhapGia(el) {
        let raw = el.value.replace(/\D/g, '');
        let num = parseInt(raw, 10);

        const hiddenInput = document.getElementById('inputGiaDeNghi');
        if (isNaN(num) || num <= 0) {
            if (hiddenInput) hiddenInput.value = '';
            el.value = '';
        } else {
            if (hiddenInput) hiddenInput.value = num;
            el.value = new Intl.NumberFormat('vi-VN').format(num);
        }
        capNhatTongTienUocTinh();
    }

    // CẬP NHẬT TỔNG TIỀN VÀ TRẠNG THÁI NÚT BẤM (GỌN GÀNG, KHÔNG RỐI MẮT)
    function capNhatTongTienUocTinh() {
        const elTongTien = document.getElementById('nhanTongTienUocTinh');
        const inputSl = document.getElementById('inputSoLuongMua');
        const inputGiaRaw = document.getElementById('inputGiaDeNghi');
        const khungSl = document.getElementById('khungSoLuongMua');
        const baoLoiSl = document.getElementById('canhBaoVuotSoLuong');
        const btnSubmit = document.getElementById('btnThemGioHang');

        if (!inputSl) return;

        const laSapThuHoach = <?= $laSapThuHoach ? 'true' : 'false' ?>;
        const coGiaNiemYet = <?= $giaGoc > 0 ? 'true' : 'false' ?>;
        const donViGia = <?= json_encode($sanPham['don_vi_gia'] ?? '') ?>;
        const coTheQuyDoiDonVi = <?= $coTheQuyDoiDonVi ? 'true' : 'false' ?>;
        const min = parseFloat(inputSl.min) || 0.1;
        const max = parseFloat(inputSl.max) || 99999999;
        let sl = parseFloat(inputSl.value);
        let gia = inputGiaRaw ? parseFloat(inputGiaRaw.value) : 0;

        let vuotKho = (coTheQuyDoiDonVi && !isNaN(sl) && sl > max);
        let duoiToiThieu = (!isNaN(sl) && sl > 0 && sl < min);
        let slHopLe = (!isNaN(sl) && sl >= min && !vuotKho);
        let giaHopLe = (!isNaN(gia) && gia > 0);

        // 1. Cảnh báo số lượng: chỉ 1 dòng ngắn gọn duy nhất dưới ô nhập
        if (khungSl && baoLoiSl) {
            if (vuotKho || duoiToiThieu) {
                khungSl.classList.add('is-invalid');
                baoLoiSl.classList.remove('d-none');
            } else {
                khungSl.classList.remove('is-invalid');
                baoLoiSl.classList.add('d-none');
            }
        }

        // 2. Tính tiền & hiển thị trạng thái nút bấm
        if (!coTheQuyDoiDonVi) {
            if (elTongTien) elTongTien.innerHTML = '<span class="text-muted fs-6">--</span>';
            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.classList.add('opacity-50');
                btnSubmit.innerHTML = 'Đơn vị kho & giá chưa tương thích';
            }
        } else if (vuotKho) {
            if (elTongTien) elTongTien.innerHTML = '<span class="text-muted fs-6">--</span>';
            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.classList.add('opacity-50');
                btnSubmit.innerHTML = 'Kho chỉ còn tối đa ' + new Intl.NumberFormat('vi-VN').format(max) + ' ' + donViGia;
            }
        } else if (duoiToiThieu) {
            if (elTongTien) elTongTien.innerHTML = '<span class="text-muted fs-6">--</span>';
            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.classList.add('opacity-50');
                btnSubmit.innerHTML = 'Đặt tối thiểu ' + new Intl.NumberFormat('vi-VN').format(min) + ' ' + donViGia;
            }
        } else if (!slHopLe) {
            if (elTongTien) elTongTien.innerHTML = '<span class="text-muted fs-6">--</span>';
            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.classList.add('opacity-50');
                btnSubmit.innerHTML = 'Vui lòng nhập số lượng';
            }
        } else if (!giaHopLe) {
            if (!coGiaNiemYet) {
                if (elTongTien) elTongTien.innerHTML = '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2.5 py-1 fs-6 fw-bold">Chờ báo giá</span>';
                if (btnSubmit) {
                    btnSubmit.disabled = false;
                    btnSubmit.classList.remove('opacity-50');
                    btnSubmit.innerHTML = laSapThuHoach
                        ? '<i class="bi bi-calendar-check-fill"></i> Thêm Vào Giỏ Đặt Trước'
                        : '<i class="bi bi-cart-plus-fill"></i> Thêm Vào Giỏ Hàng';
                }
            } else {
                if (elTongTien) elTongTien.innerHTML = '<span class="text-muted fs-6">Vui lòng nhập giá</span>';
                if (btnSubmit) {
                    btnSubmit.disabled = true;
                    btnSubmit.classList.add('opacity-50');
                    btnSubmit.innerHTML = laSapThuHoach ? 'Vui lòng nhập giá đặt' : 'Vui lòng nhập giá mua';
                }
            }
        } else {
            let tong = sl * gia;
            let formatted = new Intl.NumberFormat('vi-VN').format(Math.round(tong)) + ' đ';
            if (elTongTien) elTongTien.innerHTML = formatted;
            if (btnSubmit) {
                btnSubmit.disabled = false;
                btnSubmit.classList.remove('opacity-50');
                btnSubmit.innerHTML = laSapThuHoach
                    ? '<i class="bi bi-calendar-check-fill"></i> Thêm Vào Giỏ Đặt Trước'
                    : '<i class="bi bi-cart-plus-fill"></i> Thêm Vào Giỏ Hàng';
            }
        }
    }

    // BẢO VỆ CHẶN SUBMIT TRUYỀN THỐNG & NÂNG CẤP THÊM GIỎ HÀNG NGẦM AJAX (KHÔNG TẢI LẠI TRANG)
    function kiemTraFormDatHang(event) {
        if (event) event.preventDefault();

        const inputSl = document.getElementById('inputSoLuongMua');
        const inputGia = document.getElementById('inputGiaDeNghi');
        const form = document.getElementById('formDatHangChiTiet');
        const btnSubmit = document.getElementById('btnThemGioHang');
        if (!inputSl || !form || !btnSubmit) return false;

        const coGiaNiemYet = <?= $giaGoc > 0 ? 'true' : 'false' ?>;
        let sl = parseFloat(inputSl.value);
        let min = parseFloat(inputSl.min) || 0.1;
        let max = parseFloat(inputSl.max) || 99999999;
        let gia = inputGia ? parseFloat(inputGia.value) : 0;

        if (isNaN(sl) || sl < min || sl > max) {
            if (typeof hienThiToast === 'function') {
                hienThiToast('error', 'Số lượng không hợp lệ', 'Vui lòng kiểm tra lại số lượng đặt mua (tối thiểu ' + min + ', tối đa ' + max + ').');
            }
            return false;
        }
        if (coGiaNiemYet && (isNaN(gia) || gia <= 0)) {
            if (typeof hienThiToast === 'function') {
                hienThiToast('error', 'Giá mua không hợp lệ', 'Vui lòng nhập giá mua hợp lệ.');
            }
            return false;
        }

        // Gửi ngầm qua AJAX Fetch không tải lại trang
        const originalBtnHtml = btnSubmit.innerHTML;
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Đang thêm...';

        const formData = new FormData(form);
        formData.append('ajax', '1');

        fetch('index.php?trang=them_gio_hang&ajax=1', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
            .then(function (res) {
                return res.json();
            })
            .then(function (data) {
                if (data.thanh_cong) {
                    // Cập nhật số lượng trên icon giỏ hàng header
                    const cartBadge = document.getElementById('headerCartCount');
                    if (cartBadge && typeof data.so_luong_gio !== 'undefined') {
                        cartBadge.textContent = data.so_luong_gio;
                        cartBadge.style.display = data.so_luong_gio > 0 ? '' : 'none';
                    }
                    if (typeof hienThiToast === 'function') {
                        hienThiToast('success', 'Giỏ hàng', data.thong_bao || 'Đã thêm vào giỏ hàng thành công!');
                    }
                    const laSapThuHoach = <?= $laSapThuHoach ? 'true' : 'false' ?>;
                    btnSubmit.innerHTML = laSapThuHoach ? 'Đã Thêm Đơn Đặt Trước!' : 'Đã Thêm Vào Giỏ!';
                    setTimeout(function () {
                        btnSubmit.innerHTML = originalBtnHtml;
                        btnSubmit.disabled = false;
                    }, 2000);
                } else {
                    if (typeof hienThiToast === 'function') {
                        hienThiToast('error', 'Thông báo', data.thong_bao || 'Có lỗi xảy ra.');
                    }
                    btnSubmit.disabled = false;
                    btnSubmit.innerHTML = originalBtnHtml;
                }
            })
            .catch(function (err) {
                console.error('Lỗi thêm giỏ hàng AJAX:', err);
                // Dự phòng: nếu lỗi mạng thì gửi form thêm giỏ hàng bình thường
                form.submit();
            });

        return false;
    }

    // ==============================================================================
    // Xử lý chuyển ảnh, vuốt màn hình điện thoại và phóng to ảnh nông sản
    // ==============================================================================
    const dsAnhSanPham = <?= json_encode($dsAnhUrls, JSON_UNESCAPED_SLASHES) ?>;
    let chiSoAnhHienTai = 0;
    let duongDanAnhHienTai = dsAnhSanPham[0] || '<?= $anhHienThi ?>';
    const tenNongSanHienTai = '<?= htmlspecialchars(addslashes($sanPham['ten'])) ?>';

    function capNhatGiaoDienAnh(index, buoc = 0) {
        if (!dsAnhSanPham || dsAnhSanPham.length === 0) return;

        // Vòng lặp xoay vòng tuần hoàn (0 <-> length - 1)
        if (index < 0) {
            index = dsAnhSanPham.length - 1;
        } else if (index >= dsAnhSanPham.length) {
            index = 0;
        }
        chiSoAnhHienTai = index;
        duongDanAnhHienTai = dsAnhSanPham[chiSoAnhHienTai];

        const mainImg = document.getElementById('imgDetailMain');
        const backdrop = document.getElementById('imgDetailBackdrop');
        const counterIdx = document.getElementById('galleryCurrentIdx');
        const modalImg = document.getElementById('anhPhongToChiTiet');

        if (mainImg) {
            mainImg.classList.add('fade-switch');
            const imgLoader = new Image();
            imgLoader.src = duongDanAnhHienTai;
            const finishSwitch = () => {
                mainImg.src = duongDanAnhHienTai;
                mainImg.classList.remove('fade-switch');
            };
            imgLoader.onload = finishSwitch;
            imgLoader.onerror = finishSwitch;
            setTimeout(() => mainImg.classList.remove('fade-switch'), 220);
        }

        if (backdrop) {
            backdrop.style.backgroundImage = `url('${duongDanAnhHienTai}')`;
        }

        if (counterIdx) {
            counterIdx.textContent = (chiSoAnhHienTai + 1);
        }

        if (modalImg && modalImg.src) {
            modalImg.src = duongDanAnhHienTai;
        }

        // Cập nhật trạng thái thumbnail active & cuộn vào giữa
        const thumbButtons = document.querySelectorAll('.nh-detail-thumb-item');
        thumbButtons.forEach((btn, idx) => {
            if (idx === chiSoAnhHienTai) {
                btn.classList.add('active');
                btn.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            } else {
                btn.classList.remove('active');
            }
        });
    }

    function chuyenAnhLienKe(buoc) {
        capNhatGiaoDienAnh(chiSoAnhHienTai + buoc, buoc);
    }

    function chuyenAnhTheoChiSo(index) {
        capNhatGiaoDienAnh(index);
    }

    function chuyenAnhChiTiet(url, btnEl) {
        const idx = dsAnhSanPham.indexOf(url);
        if (idx !== -1) {
            capNhatGiaoDienAnh(idx);
        } else {
            duongDanAnhHienTai = url;
            const mainImg = document.getElementById('imgDetailMain');
            const backdrop = document.getElementById('imgDetailBackdrop');
            if (mainImg) mainImg.src = url;
            if (backdrop) backdrop.style.backgroundImage = `url('${url}')`;
            document.querySelectorAll('.nh-detail-thumb-item').forEach(btn => btn.classList.remove('active'));
            if (btnEl) btnEl.classList.add('active');
        }
    }

    function moXemAnhHienTai() {
        moXemAnhToanManHinh(duongDanAnhHienTai, tenNongSanHienTai);
    }

    // MỞ XEM ẢNH NÔNG SẢN KÍCH THƯỚC GỐC TOÀN MÀN HÌNH
    function moXemAnhToanManHinh(url, ten) {
        const modalEl = document.getElementById('modalXemAnhNongSan');
        const imgEl = document.getElementById('anhPhongToChiTiet');
        if (modalEl && imgEl) {
            imgEl.src = url;
            imgEl.alt = ten;
            const modal = new bootstrap.Modal(modalEl);
            modal.show();
        }
    }

    // Khởi chạy tính tiền & thiết lập điều hướng cảm ứng vuốt + bàn phím
    document.addEventListener('DOMContentLoaded', function () {
        capNhatTongTienUocTinh();

        // Hỗ trợ vuốt trái/phải trên điện thoại để đổi ảnh
        function bindSwipe(el) {
            if (!el || dsAnhSanPham.length <= 1) return;
            let startX = 0, startY = 0, endX = 0, endY = 0;
            el.addEventListener('touchstart', function (e) {
                if (e.touches.length === 1) {
                    startX = e.touches[0].clientX;
                    startY = e.touches[0].clientY;
                    endX = startX;
                    endY = startY;
                }
            }, { passive: true });

            el.addEventListener('touchmove', function (e) {
                if (e.touches.length === 1) {
                    endX = e.touches[0].clientX;
                    endY = e.touches[0].clientY;
                }
            }, { passive: true });

            el.addEventListener('touchend', function () {
                const diffX = endX - startX;
                const diffY = endY - startY;
                if (Math.abs(diffX) > 40 && Math.abs(diffX) > Math.abs(diffY)) {
                    if (diffX < 0) {
                        chuyenAnhLienKe(1); // Vuốt sang trái -> Ảnh tiếp theo
                    } else {
                        chuyenAnhLienKe(-1); // Vuốt sang phải -> Ảnh trước
                    }
                }
            }, { passive: true });
        }

        bindSwipe(document.getElementById('nhDetailImgBox'));
        bindSwipe(document.getElementById('modalXemAnhNongSan'));

        // BẮT SỰ KIỆN PHÍM MŨI TÊN BÀN PHÍM
        document.addEventListener('keydown', function (e) {
            const activeEl = document.activeElement;
            if (activeEl && (activeEl.tagName === 'INPUT' || activeEl.tagName === 'TEXTAREA')) {
                return;
            }
            if (dsAnhSanPham.length > 1) {
                if (e.key === 'ArrowLeft') {
                    e.preventDefault();
                    chuyenAnhLienKe(-1);
                } else if (e.key === 'ArrowRight') {
                    e.preventDefault();
                    chuyenAnhLienKe(1);
                }
            }
        });
    });
</script>

<!-- Hộp thoại phóng to xem rõ ảnh nông sản -->
<div class="modal fade" id="modalXemAnhNongSan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0 shadow-none">
            <div class="modal-body p-2 text-center position-relative">
                <button type="button" class="btn btn-dark rounded-circle position-absolute top-0 end-0 m-2 shadow"
                    data-bs-dismiss="modal" aria-label="Đóng" style="z-index: 12; width: 40px; height: 40px;">
                    <i class="bi bi-x-lg"></i>
                </button>

                <?php if ($coNhieuAnh): ?>
                    <!-- Nút mũi tên đổi ảnh khi đang xem phóng to -->
                    <button type="button" class="nh-modal-nav-btn nh-modal-prev" onclick="chuyenAnhLienKe(-1)"
                        aria-label="Xem ảnh trước">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <button type="button" class="nh-modal-nav-btn nh-modal-next" onclick="chuyenAnhLienKe(1)"
                        aria-label="Xem ảnh tiếp theo">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                <?php endif; ?>

                <img id="anhPhongToChiTiet" src="" alt="" class="img-fluid rounded-4 shadow-lg"
                    style="max-height: 85vh; object-fit: contain; background: rgba(15,23,42,0.92);">
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>