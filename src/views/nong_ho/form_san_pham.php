<?php
// views/nong_ho/form_san_pham.php
// Form Thêm mới / Cập nhật Nông Sản của Nông Hộ
// Khởi tạo giá trị mặc định để IDE không báo lỗi đỏ biến chưa định nghĩa
/** @var array $sanPham */
$sanPham = (isset($sanPham) && is_array($sanPham)) ? $sanPham : [];
$dsDanhMuc = $dsDanhMuc ?? [];
$loi = $loi ?? '';

require_once __DIR__ . '/../layouts/header.php';

$laChinhSua = !empty($sanPham['ma_san_pham']);
$tieuDeTrang = $laChinhSua ? 'Chỉnh Sửa Nông Sản' : 'Đăng Bán Nông Sản';

$chungNhanDaChon = [];
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (isset($_POST['chung_nhan']) && is_array($_POST['chung_nhan'])) {
        $chungNhanDaChon = $_POST['chung_nhan'];
    }
} elseif ($laChinhSua && !empty($sanPham['chung_nhan'])) {
    $chungNhanDaChon = explode(',', $sanPham['chung_nhan']);
}
?>

<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="bg-white p-3 p-sm-4 border shadow-sm" style="border-radius: 15px !important;">
                <!-- TIÊU ĐỀ & ĐIỀU HƯỚNG QUAY LẠI -->
                <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                    <div>
                        <h1 class="h4 nh-page-title mb-1">
                            <?= $tieuDeTrang ?>
                        </h1>
                    </div>
                    <a href="index.php?trang=nong_ho_san_pham"
                        class="btn btn-sm btn-light border px-3 py-1.5 fw-bold text-dark d-inline-flex align-items-center shadow-sm text-decoration-none"
                        style="border-radius: 15px !important; font-size: 0.85rem;">
                        <i class="bi bi-chevron-left me-1 text-success fw-bold"></i>Quay lại
                    </a>
                </div>

                <?php if (!empty($loi)): ?>
                    <div class="alert alert-danger py-2 fs-6 mb-3" style="border-radius: 12px;">
                        <?= htmlspecialchars($loi) ?>
                    </div>
                <?php endif; ?>

                <form
                    action="index.php?trang=nong_ho_form_san_pham<?= $laChinhSua ? '&id=' . ($sanPham['ma_san_pham'] ?? 0) : '' ?>"
                    method="POST" enctype="multipart/form-data">
                    <?= the_csrf_input() ?>

                    <!-- 1. DANH MỤC NÔNG SẢN (ĐƯA LÊN TRƯỚC ĐỂ RÀO ĐƠN VỊ VÀ GỢI Ý TÊN) -->
                    <div class="mb-3">
                        <label for="ma_danh_muc" class="form-label fw-bold text-dark fs-6">
                            Danh mục nông sản <span class="text-danger">*</span>
                        </label>
                        <select name="ma_danh_muc" id="ma_danh_muc" class="form-select form-select-lg fw-bold" required
                            onchange="xuLyDoiDanhMuc(this)">
                            <option value="">Chọn danh mục nông sản</option>
                            <?php
                            $idDangChon = $_POST['ma_danh_muc'] ?? ($sanPham['ma_danh_muc'] ?? 0);
                            $tenDanhMucDangChon = '';
                            ?>
                            <?php foreach ($dsDanhMuc as $dm): ?>
                                <?php
                                $daChon = ($idDangChon == $dm['ma_danh_muc']);
                                if ($daChon)
                                    $tenDanhMucDangChon = $dm['ten_danh_muc'];
                                ?>
                                <option value="<?= $dm['ma_danh_muc'] ?>"
                                    data-ten="<?= htmlspecialchars($dm['ten_danh_muc']) ?>" <?= $daChon ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($dm['ten_danh_muc']) ?>
                                </option>
                            <?php endforeach; ?>
                            <option value="-1" class="text-success fw-bold" <?= (isset($_POST['ma_danh_muc']) && $_POST['ma_danh_muc'] == '-1') ? 'selected' : '' ?>>
                                + Thêm danh mục mới...
                            </option>
                        </select>

                        <!-- Ô NHẬP TÊN DANH MỤC MỚI KHI NÔNG DÂN CHỌN "+ Thêm danh mục nông sản mới..." -->
                        <div id="khoiThemDanhMucMoi"
                            class="mt-2 <?= (isset($_POST['ma_danh_muc']) && $_POST['ma_danh_muc'] == '-1') ? '' : 'd-none' ?>">
                            <div class="input-group">
                                <span class="input-group-text bg-success bg-opacity-10 text-success fw-bold">
                                    Tên danh mục mới
                                </span>
                                <input type="text" name="ten_danh_muc_moi" id="ten_danh_muc_moi"
                                    class="form-control fw-bold" placeholder="Ví dụ: Trái cây nhiệt đới"
                                    value="<?= htmlspecialchars($_POST['ten_danh_muc_moi'] ?? '') ?>" autocomplete="off"
                                    oninput="xuLyNhapDanhMucMoi(this.value)">
                            </div>
                            <!-- VÙNG GỢI Ý DANH MỤC CÓ SẴN TRÁNH TRÙNG LẶP CHO NÔNG DÂN -->
                            <div id="vungGoiYDanhMucNongHo" class="mt-2" style="display: none;"></div>
                        </div>
                    </div>

                    <!-- 2. TÊN NÔNG SẢN -->
                    <div class="mb-3">
                        <label for="ten" class="form-label fw-bold text-dark fs-6">
                            Tên nông sản <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control form-control-lg fw-bold" id="ten" name="ten"
                            value="<?= htmlspecialchars($_POST['ten'] ?? ($sanPham['ten'] ?? '')) ?>"
                            placeholder="Ví dụ: Sầu riêng Ri6..." required>
                    </div>

                    <!-- 3. SẢN LƯỢNG KHO & ĐƠN VỊ TÍNH -->
                    <div class="mb-3">
                        <span id="badgeNhomDonViKho" class="d-none"></span>
                        <div class="row g-2">
                            <div class="col-7">
                                <label for="san_luong" class="form-label fw-bold text-dark fs-6 mb-1">
                                    Sản lượng hiện có <span class="text-danger">*</span>
                                </label>
                                <input type="number" inputmode="decimal" step="any" min="0" name="san_luong" id="san_luong"
                                    class="form-control form-control-lg fw-bold" style="border-radius: 12px;"
                                    value="<?= htmlspecialchars($_POST['san_luong'] ?? ($sanPham['san_luong'] ?? '')) ?>"
                                    placeholder="Ví dụ: 450" oninput="xuLyNhapSanLuong(this.value)" required>
                            </div>
                            <div class="col-5">
                                <label for="don_vi_san_luong" class="form-label fw-bold text-dark fs-6 mb-1">
                                    Đơn vị tính <span class="text-danger">*</span>
                                </label>
                                <select name="don_vi_san_luong" id="don_vi_san_luong" class="form-select form-select-lg fw-bold" style="border-radius: 12px;"
                                    onchange="dongBoDonViGiaTheoKho(this.value)" required>
                                    <?php
                                    $dvKho = $_POST['don_vi_san_luong'] ?? ($sanPham['don_vi_san_luong'] ?? 'kg');
                                    ?>
                                    <?php foreach (DON_VI as $maDv => $tenDv): ?>
                                        <option value="<?= $maDv ?>" <?= $dvKho === $maDv ? 'selected' : '' ?>><?= $tenDv ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- 4. GIÁ BÁN & ĐƠN VỊ TÍNH GIÁ -->
                    <div class="mb-3">
                        <span id="badgeNhomDonViGia" class="d-none"></span>
                        <div class="d-flex align-items-center justify-content-between mb-1.5 flex-wrap gap-2">
                            <label class="form-label fw-bold text-dark fs-6 mb-0">
                                Giá bán tại vườn
                            </label>

                            <!-- Ô TICK LIÊN HỆ BÁO GIÁ -->
                            <?php
                            $laLienHe = false;
                            if ($laChinhSua && (!isset($sanPham['gia']) || $sanPham['gia'] === null || $sanPham['gia'] <= 0)) {
                                $laLienHe = true;
                            }
                            if (isset($_POST['la_lien_he']) && $_POST['la_lien_he'] == '1') {
                                $laLienHe = true;
                            }
                            ?>
                            <div class="form-check form-check-inline m-0">
                                <input class="form-check-input" type="checkbox" name="la_lien_he" id="checkLienHe" value="1"
                                    <?= $laLienHe ? 'checked' : '' ?> onchange="chuyenCheDoGia(this.checked)">
                                <label class="form-check-label fw-semibold text-secondary" for="checkLienHe" style="font-size: 0.85rem; cursor: pointer;">
                                    Liên hệ báo giá
                                </label>
                            </div>
                        </div>

                        <div class="row g-2 align-items-start">
                            <div class="col-7">
                                <input type="number" inputmode="decimal" step="any" min="0" name="gia" id="inputGia"
                                    class="form-control form-control-lg fw-bold text-success" style="border-radius: 12px;"
                                    value="<?= htmlspecialchars($_POST['gia'] ?? ($sanPham['gia'] ?? '')) ?>"
                                    placeholder="Ví dụ: 35000" <?= $laLienHe ? 'disabled' : '' ?>
                                    oninput="capNhatTienPreviewSanPham(this, 'previewGiaBan')">
                                <!-- HIỂN THỊ PHÂN CHIA HÀNG NGHÌN TIẾNG VIỆT KHI CÓ GIÁ TRỊ -->
                                <div id="previewGiaBan" class="mt-1">
                                    <?php
                                    $giaHienTai = $_POST['gia'] ?? ($sanPham['gia'] ?? null);
                                    if (!empty($giaHienTai) && (float)$giaHienTai > 0 && !$laLienHe):
                                    ?>
                                        <span class="currency-preview-badge fs-6"><i class="bi bi-cash-stack me-1"></i><?= dinh_dang_tien($giaHienTai) ?></span>
                                    <?php elseif ($laLienHe): ?>
                                        <span class="badge bg-warning text-dark fs-6 px-2.5 py-1 rounded-pill">Liên hệ báo giá</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-5">
                                <select name="don_vi_gia" id="don_vi_gia" class="form-select form-select-lg fw-bold" style="border-radius: 12px;"
                                    required>
                                    <?php
                                    $dvGia = $_POST['don_vi_gia'] ?? ($sanPham['don_vi_gia'] ?? 'kg');
                                    ?>
                                    <?php foreach (DON_VI as $maDv => $tenDv): ?>
                                        <option value="<?= $maDv ?>" <?= $dvGia === $maDv ? 'selected' : '' ?>>Mỗi <?= $maDv ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- 5. TÌNH TRẠNG & NGÀY THU HOẠCH -->
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label for="tinh_trang" class="form-label fw-bold text-dark fs-6 mb-1">
                                Tình trạng <span class="text-danger">*</span>
                            </label>
                            <?php
                            $ttHienTai = $_POST['tinh_trang'] ?? ($sanPham['tinh_trang'] ?? 'con_hang');
                            ?>
                            <select name="tinh_trang" id="tinh_trang" class="form-select form-select-lg fw-bold" style="border-radius: 12px;"
                                onchange="chuyenTinhTrang(this.value)">
                                <option value="con_hang" <?= $ttHienTai === 'con_hang' ? 'selected' : '' ?>>Còn hàng
                                </option>
                                <option value="sap_thu_hoach" <?= $ttHienTai === 'sap_thu_hoach' ? 'selected' : '' ?>>Sắp
                                    thu hoạch</option>
                                <option value="het_hang" <?= $ttHienTai === 'het_hang' ? 'selected' : '' ?>>Tạm hết hàng
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6" id="khoiNgayThuHoach"
                            style="<?= $ttHienTai === 'sap_thu_hoach' ? '' : 'display: none;' ?>">
                            <label for="ngay_thu_hoach" class="form-label fw-bold text-dark fs-6 mb-1">Ngày dự kiến thu hoạch</label>
                            <input type="date" name="ngay_thu_hoach" id="ngay_thu_hoach" class="form-control form-control-lg fw-bold" style="border-radius: 12px;"
                                value="<?= htmlspecialchars($_POST['ngay_thu_hoach'] ?? ($sanPham['ngay_thu_hoach'] ?? '')) ?>"
                                <?= $ttHienTai === 'sap_thu_hoach' ? '' : 'disabled' ?>>
                        </div>
                    </div>

                    <!-- 6. CHỨNG NHẬN CHẤT LƯỢNG -->
                    <div class="mb-3">
                        <label class="form-label d-block fw-bold text-dark fs-6 mb-2">Chứng nhận (Chọn nếu có):</label>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach (CHUNG_NHAN as $maCn => $tenCn): ?>
                                <?php
                                $daCheck = in_array($maCn, $chungNhanDaChon);
                                ?>
                                <input type="checkbox" class="btn-check" name="chung_nhan[]" id="cn_<?= $maCn ?>"
                                    value="<?= $maCn ?>" <?= $daCheck ? 'checked' : '' ?>>
                                <label class="btn btn-outline-success px-3 py-1.5 rounded-pill fw-bold" for="cn_<?= $maCn ?>">
                                    <?= $tenCn ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- 7. HÌNH ẢNH NÔNG SẢN (HỖ TRỢ TỐI ĐA 5 ẢNH & TỰ ĐỘNG NÉN CANVAS WEBP/JPEG <= 400x400px) -->
                    <div class="mb-4">
                        <label
                            class="form-label fw-bold text-dark d-flex align-items-center justify-content-between mb-2 flex-wrap gap-1 fs-6">
                            <span>Hình ảnh sản phẩm</span>
                        </label>

                        <?php
                        $dsAnhHienTai = $laChinhSua ? lay_danh_sach_anh_sp($sanPham) : [];
                        // Lọc bỏ ảnh mặc định hệ thống
                        $dsAnhHienTai = array_filter($dsAnhHienTai, function ($a) {
                            return !empty($a) && (duong_dan_anh_sp($a) !== 'assets/images/nong_san_mac_dinh.svg');
                        });
                        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && $laChinhSua) {
                            $dsGiuPost = (isset($_POST['anh_cu_giu_lai']) && is_array($_POST['anh_cu_giu_lai']))
                                ? array_map('basename', $_POST['anh_cu_giu_lai'])
                                : [];
                            $dsAnhHienTai = array_values(array_intersect($dsAnhHienTai, $dsGiuPost));
                        }
                        $coAnhThat = !empty($dsAnhHienTai);
                        ?>

                        <?php if ($laChinhSua && $coAnhThat): ?>
                            <!-- Thẻ hiển thị các ảnh thực tế hiện tại của nông sản -->
                            <div class="mb-3" id="khoiAnhCuWrap">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="fw-bold small text-dark">Ảnh thực tế đang sử dụng
                                        (<span id="demAnhCuHienTai"><?= count($dsAnhHienTai) ?></span>/5 ảnh):</span>
                                    <span class="text-muted small" style="font-size: 0.82rem;">Bấm "Xóa" nếu muốn bỏ ảnh</span>
                                </div>
                                <div class="row g-2" id="gridAnhCu">
                                    <?php foreach ($dsAnhHienTai as $idxCu => $anhCu): ?>
                                        <?php $urlCu = duong_dan_anh_sp($anhCu); ?>
                                        <div class="col-6 col-sm-4 col-md-3 item-anh-cu" id="itemAnhCu_<?= $idxCu ?>">
                                            <div
                                                class="card h-100 border position-relative overflow-hidden shadow-sm" style="border-radius: 12px;">
                                                <img src="<?= $urlCu ?>" class="card-img-top"
                                                    style="height: 90px; object-fit: cover;" alt="Ảnh nông sản"
                                                    onerror="this.src='assets/images/nong_san_mac_dinh.svg'">
                                                <input type="hidden" name="anh_cu_giu_lai[]"
                                                    value="<?= htmlspecialchars($anhCu) ?>" class="input-anh-cu-val">
                                                <div
                                                    class="card-body p-1.5 d-flex align-items-center justify-content-between bg-white">
                                                    <span class="badge bg-light text-dark border px-1.5 py-0.5"
                                                        style="font-size: 0.8rem;">
                                                        <?= $idxCu === 0 ? 'Ảnh chính' : 'Ảnh ' . ($idxCu + 1) ?>
                                                    </span>
                                                    <button type="button"
                                                        class="btn btn-outline-danger btn-sm py-0.5 px-2 rounded-pill fw-bold"
                                                        style="font-size: 0.8rem;"
                                                        onclick="xoaAnhCu('itemAnhCu_<?= $idxCu ?>')" title="Gỡ bỏ ảnh này">
                                                        Xóa
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Khu vực chọn ảnh nông sản (tối đa 5 ảnh, tự nén nhẹ trước khi gửi) -->
                        <div class="ux u032-wrapper" id="u032UploadWrapper">
                            <button class="u032-zone" type="button" id="u032DropZone"
                                aria-label="Bấm hoặc kéo thả ảnh vào đây để chọn tệp">
                                <svg class="u032-dash" aria-hidden="true">
                                    <rect width="100%" height="100%" rx="22" />
                                </svg>
                                <span class="u032-orb" aria-hidden="true">
                                    <svg viewBox="0 0 28 28">
                                        <path
                                             d="M8.5 20.5H7a5 5 0 0 1-.6-10 7 7 0 0 1 13.4-1.6A5.5 5.5 0 0 1 21 20.5h-1.5M14 13v10M10.5 16.5L14 13l3.5 3.5" />
                                    </svg>
                                </span>
                                <b class="u032-title" id="u032TitleText">Bấm vào đây để chọn ảnh <em>từ điện thoại hoặc máy tính</em></b>
                                                          </button>

                            <!-- INPUT FILE NATIVE MULTIPLE ẨN ĐỂ FORM PHP NHẬN $_FILES['anh'] -->
                            <input class="u032-file" type="file" id="anh" name="anh[]" multiple accept="image/*"
                                tabindex="-1" aria-hidden="true">

                            <!-- BỘ ĐẾM SỐ LƯỢNG ẢNH & NÚT HỦY -->
                            <div class="d-flex align-items-center justify-content-between mt-2 px-1">
                                <span class="small text-muted" id="nhacNhoSoLuongAnh">
                                    Có thể thêm tối đa: <strong class="text-success" id="soLuongCoTheThem">5</strong>
                                    ảnh
                                </span>
                                <button type="button"
                                    class="btn btn-link btn-sm text-danger p-0 text-decoration-none d-none"
                                    id="btnXoaTatCaAnhMoi" onclick="xoaTatCaAnhMoi()">
                                    Hủy tất cả ảnh mới
                                </button>
                            </div>

                            <!-- DANH SÁCH THẺ XEM TRƯỚC CÁC ẢNH MỚI VỪA CHỌN (KÈM THÔNG TIN ĐÃ NÉN) -->
                            <ul class="u032-list mt-2" id="u032FileList" aria-live="polite"></ul>
                        </div>
                    </div>

                    <!-- NÚT LƯU FORM ĐỒNG BỘ -->
                    <button type="submit" class="btn btn-clean btn-lg w-100 py-2.5 fw-bold fs-6 rounded-pill shadow">
                        <?= $laChinhSua ? 'Lưu Thay Đổi' : 'Đăng Bán Nông Sản' ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // ==============================================================================
    // CẤU HÌNH VÀ DỮ LIỆU ĐƠN VỊ TÍNH THEO DANH MỤC NÔNG SẢN
    // ==============================================================================
    const TAT_CA_DON_VI = <?= json_encode(DON_VI, JSON_UNESCAPED_UNICODE) ?>;
    const CAU_HINH_NHOM = <?= json_encode(DANH_MUC_DON_VI, JSON_UNESCAPED_UNICODE) ?>;
    let donViKhoHienTai = <?= json_encode($_POST['don_vi_san_luong'] ?? ($sanPham['don_vi_san_luong'] ?? '')) ?>;
    let donViGiaHienTai = <?= json_encode($_POST['don_vi_gia'] ?? ($sanPham['don_vi_gia'] ?? '')) ?>;

    function boDauTiengVietJS(str) {
        if (!str) return '';
        str = str.toLowerCase();
        str = str.replace(/à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ/g, "a");
        str = str.replace(/è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ/g, "e");
        str = str.replace(/ì|í|ị|ỉ|ĩ/g, "i");
        str = str.replace(/ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ/g, "o");
        str = str.replace(/ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ/g, "u");
        str = str.replace(/ỳ|ý|ỵ|ỷ|ỹ/g, "y");
        str = str.replace(/đ/g, "d");
        return str.trim();
    }

    function timNhomTheoTen(tenDanhMuc) {
        if (!tenDanhMuc) return null;
        const tenKD = boDauTiengVietJS(tenDanhMuc);
        for (const key in CAU_HINH_NHOM) {
            const nhom = CAU_HINH_NHOM[key];
            for (const tk of nhom.tu_khoa) {
                const tkKD = boDauTiengVietJS(tk);
                if (tenKD.includes(tkKD)) {
                    return nhom;
                }
            }
        }
        return null;
    }

    function renderOptions(selectEl, dsKeys, selectedKey, laGia = false) {
        if (!selectEl) return;
        const giaTriCu = selectEl.value || selectedKey;
        selectEl.innerHTML = '';

        let daCoSelected = false;

        // Chỉ hiển thị các đơn vị phổ biến thuộc danh mục nông sản được chọn
        dsKeys.forEach(k => {
            if (TAT_CA_DON_VI[k]) {
                const opt = document.createElement('option');
                opt.value = k;
                opt.textContent = laGia ? ('Mỗi ' + k) : TAT_CA_DON_VI[k];
                if (k === giaTriCu) {
                    opt.selected = true;
                    daCoSelected = true;
                }
                selectEl.appendChild(opt);
            }
        });

        // Nếu đang chỉnh sửa sản phẩm cũ mà đơn vị cũ khác nhóm gợi ý, giữ lại để không mất dữ liệu của nông hộ
        if (!daCoSelected && giaTriCu && TAT_CA_DON_VI[giaTriCu]) {
            const opt = document.createElement('option');
            opt.value = giaTriCu;
            opt.textContent = laGia ? ('Mỗi ' + giaTriCu) : TAT_CA_DON_VI[giaTriCu];
            opt.selected = true;
            selectEl.appendChild(opt);
            daCoSelected = true;
        }

        // Nếu chưa có mục nào được chọn, chọn ngay đơn vị đầu tiên
        if (!daCoSelected && selectEl.firstElementChild) {
            selectEl.firstElementChild.selected = true;
        }

        if (typeof dongBoCustomSelect === 'function') {
            dongBoCustomSelect(selectEl.id);
        }
    }

    const NHOM_KHOI_LUONG_NH = ['tấn', 'kg', 'nửa ký'];
    const NHOM_DEM_NH = ['trái', 'chục'];
    let dsDonViGiaGoiYHienTai = [];

    function layDsDonViGiaTuongThich(donViKho, dsGoiYDanhMuc) {
        const k = (donViKho || '').trim();
        let nhomTuongThich = null;
        if (NHOM_KHOI_LUONG_NH.includes(k)) {
            nhomTuongThich = NHOM_KHOI_LUONG_NH;
        } else if (NHOM_DEM_NH.includes(k)) {
            nhomTuongThich = NHOM_DEM_NH;
        } else if (k && TAT_CA_DON_VI[k]) {
            nhomTuongThich = [k];
        } else {
            return (dsGoiYDanhMuc && dsGoiYDanhMuc.length) ? dsGoiYDanhMuc : Object.keys(TAT_CA_DON_VI);
        }

        const ketQua = [];
        (dsGoiYDanhMuc || []).forEach(dv => {
            if (nhomTuongThich.includes(dv) && !ketQua.includes(dv)) ketQua.push(dv);
        });
        nhomTuongThich.forEach(dv => {
            if (TAT_CA_DON_VI[dv] && !ketQua.includes(dv)) ketQua.push(dv);
        });
        return ketQua;
    }

    function dongBoDonViGiaTheoKho(donViKho) {
        const selectGia = document.getElementById('don_vi_gia');
        if (!selectGia) return;
        donViKhoHienTai = donViKho || donViKhoHienTai;
        const dsGiaHopLe = layDsDonViGiaTuongThich(donViKho, dsDonViGiaGoiYHienTai);
        const giaTriHienTai = selectGia.value || donViGiaHienTai;
        const chonMoi = dsGiaHopLe.includes(giaTriHienTai)
            ? giaTriHienTai
            : (dsGiaHopLe.includes(donViGiaHienTai) ? donViGiaHienTai : (dsGiaHopLe[0] || donViKho));

        renderOptions(selectGia, dsGiaHopLe, chonMoi, true);
        donViGiaHienTai = selectGia.value;
        if (typeof dongBoCustomSelect === 'function') {
            dongBoCustomSelect('don_vi_gia');
        }
    }

    function capNhatDonViTheoDanhMuc(tenDanhMuc, laThayDoiTuNguoiDung = false) {
        const nhom = timNhomTheoTen(tenDanhMuc);
        const selectKho = document.getElementById('don_vi_san_luong');
        const selectGia = document.getElementById('don_vi_gia');
        const inputTen = document.getElementById('ten');
        const badgeKho = document.getElementById('badgeNhomDonViKho');
        const badgeGia = document.getElementById('badgeNhomDonViGia');

        let dsKho = [];
        let dsGia = [];

        if (nhom) {
            dsKho = nhom.don_vi_kho;
            dsGia = nhom.don_vi_gia;
            if (inputTen) {
                inputTen.placeholder = nhom.placeholder;
            }
            if (badgeKho) badgeKho.textContent = 'Gợi ý cho: ' + nhom.ten;
            if (badgeGia) badgeGia.textContent = 'Gợi ý cho: ' + nhom.ten;

            // Nếu người dùng chủ động đổi danh mục, cập nhật lại đơn vị mặc định
            if (laThayDoiTuNguoiDung) {
                donViKhoHienTai = nhom.don_vi_kho_mac_dinh;
                donViGiaHienTai = nhom.don_vi_gia_mac_dinh;
            }
        } else {
            // Danh mục mới hoặc chưa chọn: hiển thị toàn bộ đơn vị
            dsKho = Object.keys(TAT_CA_DON_VI);
            dsGia = Object.keys(TAT_CA_DON_VI);
            if (inputTen) {
                inputTen.placeholder = 'Ví dụ: Xoài cát, Dưa hấu...';
            }
            if (badgeKho) badgeKho.textContent = 'Tất cả đơn vị';
            if (badgeGia) badgeGia.textContent = 'Tất cả đơn vị';
        }

        dsDonViGiaGoiYHienTai = dsGia;
        renderOptions(selectKho, dsKho, donViKhoHienTai, false);
        const dsGiaHopLe = layDsDonViGiaTuongThich(selectKho ? selectKho.value : donViKhoHienTai, dsGia);
        renderOptions(selectGia, dsGiaHopLe, donViGiaHienTai, true);

        if (typeof dongBoCustomSelect === 'function') {
            dongBoCustomSelect('don_vi_san_luong');
            dongBoCustomSelect('don_vi_gia');
        }
    }

    // Danh sách danh mục hiện có để kiểm tra trùng lặp & gợi ý
    const dsDanhMucNongHo = <?= json_encode(array_map(function ($d) {
        return [
            'id' => (int) $d['ma_danh_muc'],
            'ten' => $d['ten_danh_muc']
        ];
    }, $dsDanhMuc), JSON_UNESCAPED_UNICODE) ?>;

    function chuanHoaKhongDauNongHo(str) {
        if (!str) return '';
        return str.toString().toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[đĐ]/g, 'd')
            .replace(/\s+/g, ' ')
            .trim();
    }

    // Xử lý khi đổi lựa chọn trên dropdown danh mục nông sản
    function xuLyDoiDanhMuc(selectEl) {
        const khoiMoi = document.getElementById('khoiThemDanhMucMoi');
        const inputMoi = document.getElementById('ten_danh_muc_moi');
        const vungGoiY = document.getElementById('vungGoiYDanhMucNongHo');

        if (selectEl.value === '-1') {
            khoiMoi.classList.remove('d-none');
            if (inputMoi) {
                inputMoi.focus();
                capNhatDonViTheoDanhMuc(inputMoi.value, true);
                xuLyNhapDanhMucMoi(inputMoi.value);
            }
        } else {
            khoiMoi.classList.add('d-none');
            if (vungGoiY) {
                vungGoiY.style.display = 'none';
                vungGoiY.innerHTML = '';
            }
            if (inputMoi) {
                inputMoi.value = '';
            }
            const opt = selectEl.options[selectEl.selectedIndex];
            const ten = opt ? (opt.getAttribute('data-ten') || opt.textContent) : '';
            capNhatDonViTheoDanhMuc(ten, true);
        }

        if (typeof dongBoCustomSelect === 'function') {
            dongBoCustomSelect('ma_danh_muc');
        }
    }

    // Xử lý khi nông dân gõ tên danh mục mới
    function xuLyNhapDanhMucMoi(val) {
        capNhatDonViTheoDanhMuc(val, false);

        const rawVal = (val || '').trim().replace(/\s+/g, ' ');
        const valKhongDau = chuanHoaKhongDauNongHo(rawVal);
        const vungGoiY = document.getElementById('vungGoiYDanhMucNongHo');

        if (!vungGoiY) return;

        if (!rawVal) {
            vungGoiY.style.display = 'none';
            vungGoiY.innerHTML = '';
            return;
        }

        // 1. Kiểm tra xem có trùng chính xác với danh mục nào đã có không
        const trungChinhXac = dsDanhMucNongHo.find(dm =>
            dm.ten.trim().toLowerCase() === rawVal.toLowerCase()
        );

        if (trungChinhXac) {
            vungGoiY.style.display = 'block';
            vungGoiY.innerHTML = `
            <div class="alert alert-info py-2 px-3 mb-0 d-flex align-items-center justify-content-between flex-wrap gap-2 border-primary border-opacity-25 shadow-sm rounded-3">
                <div class="small text-dark">
                    Hệ thống đã có sẵn danh mục <b>"${trungChinhXac.ten}"</b> rồi!
                </div>
                <button type="button" class="btn btn-sm btn-primary fw-bold rounded-pill" onclick="chonNganhCoSan(${trungChinhXac.id})">
                    Chọn danh mục này luôn
                </button>
            </div>
        `;
            return;
        }

        // 2. Tìm các danh mục gần giống hoặc chứa từ khóa
        const dsTuongTu = dsDanhMucNongHo.filter(dm => {
            const tenKhongDau = chuanHoaKhongDauNongHo(dm.ten);
            return (valKhongDau.length >= 2 && tenKhongDau.includes(valKhongDau)) ||
                (tenKhongDau.length >= 2 && valKhongDau.includes(tenKhongDau));
        });

        if (dsTuongTu.length > 0) {
            vungGoiY.style.display = 'block';
            let html = `
            <div class="p-2 bg-white border border-warning rounded-3 small shadow-sm">
                <div class="text-muted mb-1 d-flex align-items-center gap-1">
                    <span>Có phải bạn muốn chọn danh mục đã có sẵn:</span>
                </div>
                <div class="d-flex align-items-center gap-1 flex-wrap">
        `;
            dsTuongTu.forEach(dm => {
                html += `
                <button type="button" class="btn btn-sm btn-outline-success py-0 px-2 rounded-pill small fw-semibold" 
                        onclick="chonNganhCoSan(${dm.id})">
                    ${dm.ten}
                </button>
            `;
            });
            html += `
                </div>
            </div>
        `;
            vungGoiY.innerHTML = html;
        } else {
            vungGoiY.style.display = 'none';
            vungGoiY.innerHTML = '';
        }
    }

    // Bấm chọn nhanh danh mục có sẵn từ gợi ý
    function chonNganhCoSan(id) {
        const selectDm = document.getElementById('ma_danh_muc');
        if (selectDm) {
            selectDm.value = id;
            xuLyDoiDanhMuc(selectDm);
            if (typeof dongBoCustomSelect === 'function') {
                dongBoCustomSelect('ma_danh_muc');
            }
        }
    }

    // Khởi chạy khi tài liệu tải xong
    document.addEventListener('DOMContentLoaded', function () {
        const selectDm = document.getElementById('ma_danh_muc');
        if (selectDm) {
            if (selectDm.value === '-1') {
                const inputMoi = document.getElementById('ten_danh_muc_moi');
                capNhatDonViTheoDanhMuc(inputMoi ? inputMoi.value : '', false);
            } else if (selectDm.value) {
                const opt = selectDm.options[selectDm.selectedIndex];
                const ten = opt ? (opt.getAttribute('data-ten') || opt.textContent) : '';
                capNhatDonViTheoDanhMuc(ten, false);
            } else {
                capNhatDonViTheoDanhMuc('', false);
            }
        }

        // Khởi tạo các ô chọn danh mục và đơn vị tính
        khoiTaoCustomSelectChoForm('ma_danh_muc');
        khoiTaoCustomSelectChoForm('don_vi_san_luong');
        khoiTaoCustomSelectChoForm('don_vi_gia');
        khoiTaoCustomSelectChoForm('tinh_trang');
    });

    // ==============================================================================
    // Xử lý chọn tối đa 5 ảnh nông sản, xem trước và nén ảnh bằng Canvas
    // TÍCH HỢP TỰ ĐỘNG NÉN CANVAS (CANVAS IMAGE COMPRESSION) <= 400x400px (WEBP/JPEG)
    // ==============================================================================
    let danhSachTepMoi = []; // Mảng chứa các đối tượng File mới đã nén tối ưu

    function demSoAnhCu() {
        return document.querySelectorAll('.item-anh-cu').length;
    }

    function capNhatSoLuongCoTheThem() {
        const soCu = demSoAnhCu();
        const tongHienTai = soCu + danhSachTepMoi.length;
        const conLai = Math.max(0, 5 - tongHienTai);

        const spanDem = document.getElementById('soLuongCoTheThem');
        if (spanDem) spanDem.textContent = conLai;

        const spanDemCu = document.getElementById('demAnhCuHienTai');
        if (spanDemCu) spanDemCu.textContent = soCu;

        const btnHuyTatCa = document.getElementById('btnXoaTatCaAnhMoi');
        if (btnHuyTatCa) {
            if (danhSachTepMoi.length > 0) {
                btnHuyTatCa.classList.remove('d-none');
            } else {
                btnHuyTatCa.classList.add('d-none');
            }
        }
    }

    // Xóa 1 ảnh cũ đang có của sản phẩm
    function xoaAnhCu(itemId) {
        const el = document.getElementById(itemId);
        if (!el) return;

        // Hiệu ứng mờ dần rồi xóa khỏi DOM
        el.style.transition = 'all 0.25s ease';
        el.style.opacity = '0';
        el.style.transform = 'scale(0.85)';
        setTimeout(() => {
            el.remove();
            capNhatSoLuongCoTheThem();

            // Nếu không còn ảnh cũ nào thì ẩn khối ảnh cũ
            const grid = document.getElementById('gridAnhCu');
            if (grid && grid.children.length === 0) {
                const wrap = document.getElementById('khoiAnhCuWrap');
                if (wrap) wrap.remove();
            }

            if (typeof hienThiToast === 'function') {
                hienThiToast('info', 'Đã gỡ ảnh', 'Ảnh cũ đã được gỡ. Nhớ bấm "Lưu thay đổi" để hoàn tất.');
            }
        }, 250);
    }

    // Hủy toàn bộ ảnh mới vừa chọn
    function xoaTatCaAnhMoi() {
        danhSachTepMoi = [];
        const fileInput = document.getElementById('anh');
        if (fileInput) fileInput.value = '';
        const fileList = document.getElementById('u032FileList');
        if (fileList) fileList.innerHTML = '';
        capNhatSoLuongCoTheThem();
    }

    /**
     * Thuật toán nén ảnh tự động bằng HTML5 Canvas:
     * - Kích thước tối đa: 400x400px (tự động giữ đúng tỉ lệ khung hình gốc)
     * - Nén sang định dạng WebP (85%) cho nhẹ; nếu trình duyệt cũ không hỗ trợ thì dùng JPEG
     * - Giảm dung lượng từ 5MB-10MB (ảnh chụp điện thoại) xuống chỉ còn 20KB-50KB!
     */
    function nenAnhBangCanvas(fileGoc, maxW = 400, maxH = 400, quality = 0.85) {
        return new Promise((resolve) => {
            // Nếu không phải ảnh thì giữ nguyên
            if (!fileGoc.type.startsWith('image/')) {
                resolve(fileGoc);
                return;
            }

            const img = new Image();
            const urlTemp = URL.createObjectURL(fileGoc);

            img.onload = function () {
                URL.revokeObjectURL(urlTemp);

                let w = img.width;
                let h = img.height;

                // Tính toán kích thước mới: tối đa 400x400px mà vẫn giữ nguyên tỉ lệ khung hình
                if (w > maxW || h > maxH) {
                    if (w / h > maxW / maxH) {
                        h = Math.round((h * maxW) / w);
                        w = maxW;
                    } else {
                        w = Math.round((w * maxH) / h);
                        h = maxH;
                    }
                }

                const canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d');

                // Bật khử răng cưa và làm mịn ảnh chất lượng cao
                ctx.imageSmoothingEnabled = true;
                ctx.imageSmoothingQuality = 'high';

                // Kiểm tra hỗ trợ định dạng WebP trên Canvas
                let hoTroWebp = false;
                try {
                    hoTroWebp = canvas.toDataURL('image/webp').indexOf('data:image/webp') === 0;
                } catch (e) {
                    hoTroWebp = false;
                }

                const mimeXuat = hoTroWebp ? 'image/webp' : 'image/jpeg';
                const duoiXuat = hoTroWebp ? 'webp' : 'jpg';

                // Nếu xuất JPEG thì tô nền trắng để tránh ảnh PNG trong suốt bị nền đen
                if (!hoTroWebp) {
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, w, h);
                }

                // Vẽ ảnh đã thu nhỏ lên Canvas
                ctx.drawImage(img, 0, 0, w, h);

                // Xuất ra Blob nhị phân nén
                canvas.toBlob(function (blob) {
                    if (!blob) {
                        resolve(fileGoc);
                        return;
                    }

                    const tenKhongDuoi = fileGoc.name.replace(/\.[^/.]+$/, '');
                    const tenMoi = `${tenKhongDuoi}.${duoiXuat}`;

                    const fileNen = new File([blob], tenMoi, {
                        type: mimeXuat,
                        lastModified: Date.now()
                    });

                    // Đính kèm thông số nén để hiển thị thông tin trực quan cho người dùng
                    fileNen.tenGoc = fileGoc.name;
                    fileNen.dungLuongGoc = fileGoc.size;
                    fileNen.kichThuocMoi = `${w}x${h}px`;
                    fileNen.dinhDangMoi = duoiXuat.toUpperCase();

                    resolve(fileNen);
                }, mimeXuat, quality);
            };

            img.onerror = function () {
                URL.revokeObjectURL(urlTemp);
                resolve(fileGoc); // Fallback nếu không nén được
            };

            img.src = urlTemp;
        });
    }

    (function khoiTaoLucianMultiUpload() {
        const wrapper = document.getElementById('u032UploadWrapper');
        const dropZone = document.getElementById('u032DropZone');
        const fileInput = document.getElementById('anh');
        const fileList = document.getElementById('u032FileList');
        const titleText = document.getElementById('u032TitleText');
        const descText = document.getElementById('u032DescText');

        if (!wrapper || !dropZone || !fileInput || !fileList) return;

        function dinhDangDungLuong(bytes) {
            if (!bytes) return '0 KB';
            if (bytes >= 1048576) {
                return (bytes / 1048576).toFixed(1) + ' MB';
            }
            return Math.max(1, Math.round(bytes / 1024)) + ' KB';
        }

        function dongBoVaoInputFile() {
            try {
                const dt = new DataTransfer();
                danhSachTepMoi.forEach(f => dt.items.add(f));
                fileInput.files = dt.files;
            } catch (e) {
                // Dự phòng nếu trình duyệt cũ không hỗ trợ DataTransfer
            }
        }

        let nhUploadBlobUrls = [];

        function thuHoiBlobUrls() {
            nhUploadBlobUrls.forEach(u => {
                try { URL.revokeObjectURL(u); } catch (e) {}
            });
            nhUploadBlobUrls = [];
        }

        function thoatHtmlTep(str) {
            return String(str ?? '').replace(/[&<>"']/g, function (c) {
                return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c];
            });
        }

        function veLaiDanhSachAnhMoi() {
            thuHoiBlobUrls();
            fileList.innerHTML = '';
            const soCu = demSoAnhCu();

            danhSachTepMoi.forEach((file, index) => {
                const urlPreview = URL.createObjectURL(file);
                nhUploadBlobUrls.push(urlPreview);
                const laAnhChinh = (soCu === 0 && index === 0);
                const tenAnToan = thoatHtmlTep(file.name);

                // Hiển thị kích thước nén và so sánh với dung lượng gốc
                let thongTinNen = `<span class="text-success fw-bold">${dinhDangDungLuong(file.size)} (${file.dinhDangMoi || 'WebP'} &bull; ${file.kichThuocMoi || '400px'})</span>`;
                if (file.dungLuongGoc && file.dungLuongGoc > file.size) {
                    thongTinNen += ` <span class="text-muted ms-1" style="font-size: 0.8rem;"><del>${dinhDangDungLuong(file.dungLuongGoc)}</del></span>`;
                }

                const li = document.createElement('li');
                li.className = 'u032-row done';
                li.innerHTML = `
                <img src="${urlPreview}" alt="Xem trước" class="u032-thumb">
                <div class="u032-meta">
                    <b title="${tenAnToan}">${tenAnToan}</b>
                    <small class="d-flex align-items-center flex-wrap gap-1 mt-0.5">
                        ${thongTinNen}
                        <span class="badge ${laAnhChinh ? 'bg-success text-white' : 'bg-light text-dark border'} px-1.5 py-0.5 ms-1" style="font-size: 0.8rem;">
                            ${laAnhChinh ? 'Ảnh chính' : 'Ảnh mới ' + (index + 1)}
                        </span>
                    </small>
                </div>
                <button type="button" class="u032-remove-btn fw-bold" title="Hủy ảnh này">
                    ✕
                </button>
                <span class="u032-bar" style="--p: 1;"></span>
            `;

                // Bắt sự kiện xóa từng ảnh
                li.querySelector('.u032-remove-btn').addEventListener('click', function (e) {
                    e.stopPropagation();
                    danhSachTepMoi.splice(index, 1);
                    dongBoVaoInputFile();
                    veLaiDanhSachAnhMoi();
                    capNhatSoLuongCoTheThem();
                });

                fileList.appendChild(li);
            });

            capNhatSoLuongCoTheThem();
        }

        async function xuLyCacTepDuocChon(danhSachTep) {
            if (!danhSachTep || !danhSachTep.length) return;

            const soCu = demSoAnhCu();
            let choTrong = 5 - soCu - danhSachTepMoi.length;

            if (choTrong <= 0) {
                const thongBao = `Mỗi nông sản chỉ đăng tối đa 5 ảnh (${soCu} ảnh cũ + ${danhSachTepMoi.length} ảnh mới). Bạn hãy xóa bớt ảnh trước khi thêm nhé.`;
                if (typeof hienThiToast === 'function') {
                    hienThiToast('warning', 'Đã đủ số lượng ảnh', thongBao);
                } else if (typeof moModalThongBao === 'function') {
                    moModalThongBao('Đã đủ số lượng ảnh', thongBao);
                }
                return;
            }

            const cacTepArr = Array.from(danhSachTep);
            let daBoQuaDoVuot = false;
            let daBoQuaDoLoi = false;
            let soLuongVuaNen = 0;

            // Hiển thị trạng thái đang nén ảnh trên Dropzone
            if (titleText) {
                titleText.innerHTML = `<span class="spinner-border spinner-border-sm text-success me-1.5" role="status"></span> Đang tự động nén tối ưu ảnh về chuẩn WebP &le; 400x400px...`;
            }

            for (const file of cacTepArr) {
                if (choTrong <= 0) {
                    daBoQuaDoVuot = true;
                    break;
                }

                // Kiểm tra định dạng tệp có phải hình ảnh không
                if (!file.type.startsWith('image/')) {
                    daBoQuaDoLoi = true;
                    continue;
                }

                // Kiểm tra tránh chọn trùng tên và cùng kích thước (dựa trên thông tin tệp gốc trước nén)
                const daCo = danhSachTepMoi.some(f => (f.tenGoc || f.name) === file.name && (f.dungLuongGoc || f.size) === file.size);
                if (!daCo) {
                    try {
                        // NÉN ẢNH CANVAS TỰ ĐỘNG VỀ CHUẨN WEBP/JPEG <= 400x400px
                        const fileNen = await nenAnhBangCanvas(file, 400, 400, 0.85);
                        danhSachTepMoi.push(fileNen);
                        choTrong--;
                        soLuongVuaNen++;
                    } catch (err) {
                        console.error('Lỗi khi nén ảnh:', err);
                        danhSachTepMoi.push(file);
                        choTrong--;
                    }
                }
            }

            // Khôi phục tiêu đề gốc của Dropzone
            if (titleText) {
                titleText.innerHTML = `Kéo thả ảnh vào đây hoặc <em>chọn từ điện thoại/máy tính</em>`;
            }

            dongBoVaoInputFile();
            veLaiDanhSachAnhMoi();

            if (soLuongVuaNen > 0 && typeof hienThiToast === 'function') {
                hienThiToast('success', 'Nén ảnh siêu tốc', `Đã nén tối ưu ${soLuongVuaNen} ảnh về chuẩn WebP (&le; 400x400px) siêu nhẹ, tiết kiệm 95% bộ nhớ!`);
            }

            if (daBoQuaDoVuot && typeof hienThiToast === 'function') {
                hienThiToast('info', 'Giới hạn tối đa 5 ảnh', 'Chỉ lấy đủ số lượng ảnh còn trống (tối đa 5 ảnh).');
            } else if (daBoQuaDoLoi && typeof hienThiToast === 'function') {
                hienThiToast('warning', 'Tệp không hợp lệ', 'Một số tệp bị bỏ qua do không phải định dạng hình ảnh.');
            }
        }

        // Mở hộp thoại chọn tệp khi bấm vào khu vực dropzone
        dropZone.addEventListener('click', function () {
            fileInput.click();
        });

        // Bắt sự kiện chọn tệp qua nút browse
        fileInput.addEventListener('change', function () {
            if (fileInput.files && fileInput.files.length > 0) {
                xuLyCacTepDuocChon(fileInput.files);
            }
        });

        // Xử lý kéo thả (Drag and Drop)
        let dragDepth = 0;

        dropZone.addEventListener('dragenter', function (e) {
            e.preventDefault();
            e.stopPropagation();
            dragDepth++;
            wrapper.classList.add('is-over');
        });

        dropZone.addEventListener('dragover', function (e) {
            e.preventDefault();
            e.stopPropagation();
        });

        dropZone.addEventListener('dragleave', function (e) {
            e.preventDefault();
            e.stopPropagation();
            dragDepth--;
            if (dragDepth <= 0) {
                dragDepth = 0;
                wrapper.classList.remove('is-over');
            }
        });

        dropZone.addEventListener('drop', function (e) {
            e.preventDefault();
            e.stopPropagation();
            dragDepth = 0;
            wrapper.classList.remove('is-over');

            if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                xuLyCacTepDuocChon(e.dataTransfer.files);
            }
        });

        // Khởi tạo ban đầu
        capNhatSoLuongCoTheThem();
    })();

    // Cập nhật xem trước tiền tệ trực quan (chỉ hiển thị khi có số tiền > 0 hoặc khi tick liên hệ)
    function capNhatTienPreviewSanPham(input, previewId) {
        const previewEl = document.getElementById(previewId);
        if (!previewEl) return;
        const checkLienHe = document.getElementById('checkLienHe');
        if (checkLienHe && checkLienHe.checked) {
            previewEl.innerHTML = '<span class="badge bg-warning text-dark fs-6 px-2.5 py-1 rounded-pill">Liên hệ báo giá</span>';
            return;
        }
        let giaTri = (input.value || '').toString().replace(/[^0-9]/g, '');
        if (!giaTri || parseInt(giaTri) <= 0) {
            previewEl.innerHTML = '';
            return;
        }
        let formatted = new Intl.NumberFormat('vi-VN').format(parseInt(giaTri)) + ' đ';
        previewEl.innerHTML = `<span class="currency-preview-badge fs-6"><i class="bi bi-cash-stack me-1"></i>${formatted}</span>`;
    }

    // Chuyển đổi trạng thái ô nhập giá khi tick "Liên hệ báo giá"
    function chuyenCheDoGia(laLienHe) {
        const inputGia = document.getElementById('inputGia');
        const previewEl = document.getElementById('previewGiaBan');

        if (laLienHe) {
            inputGia.disabled = true;
            inputGia.value = '';
            previewEl.innerHTML = '<span class="badge bg-warning text-dark fs-6 px-2.5 py-1 rounded-pill">Liên hệ báo giá</span>';
        } else {
            inputGia.disabled = false;
            capNhatTienPreviewSanPham(inputGia, 'previewGiaBan');
        }
    }

    // Tự động chuyển tình trạng sang Tạm hết hàng khi nhập sản lượng = 0
    function xuLyNhapSanLuong(giaTri) {
        if (giaTri === '' || giaTri === null) return;
        const so = parseFloat(giaTri);
        const selectTT = document.getElementById('tinh_trang');
        if (!isNaN(so) && so <= 0 && selectTT && selectTT.value !== 'het_hang') {
            selectTT.value = 'het_hang';
            chuyenTinhTrang('het_hang');
        }
    }

    // Bật tắt ngày thu hoạch dự kiến
    function chuyenTinhTrang(giaTri) {
        const khoi = document.getElementById('khoiNgayThuHoach');
        const inputNgay = document.getElementById('ngay_thu_hoach');
        if (giaTri === 'sap_thu_hoach') {
            khoi.style.display = 'block';
            if (inputNgay) {
                inputNgay.disabled = false;
            }
        } else {
            khoi.style.display = 'none';
            if (inputNgay) {
                inputNgay.disabled = true;
            }
        }

        if (typeof dongBoCustomSelect === 'function') {
            dongBoCustomSelect('tinh_trang');
        }
    }
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>