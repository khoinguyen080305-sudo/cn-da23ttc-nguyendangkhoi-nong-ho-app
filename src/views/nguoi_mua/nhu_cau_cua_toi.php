<?php
// views/nguoi_mua/nhu_cau_cua_toi.php
// Quản lý tin nhu cầu thu mua của Người Mua - Tối ưu Mobile Cards & Bảng Desktop
$dsDanhMuc = $dsDanhMuc ?? [];
$dsNhuCau = $dsNhuCau ?? [];

require_once __DIR__ . '/../layouts/header.php';
$nguoiDung = nguoi_dung_hien_tai();
?>

<div class="container-fluid px-2 px-sm-3 px-lg-4 py-2">
    <!-- TIÊU ĐỀ -->
    <div class="mb-3">
        <h1 class="h4 nh-page-title mb-1">
            Nhu Cầu Thu Mua Của Bạn
        </h1>
    </div>

    <div class="row g-3 g-lg-4">
        <!-- CỘT TRÁI: FORM ĐĂNG TIN NHU CẦU THU MUA -->
        <div class="col-lg-5 col-xl-4">
            <div class="bg-white p-3 p-md-4 border shadow-sm" style="border-radius: 15px !important;">
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                    <h2 class="h5 fw-bold mb-0 text-dark" style="font-size: 1.1rem;">Đăng Nhu Cầu Mới</h2>
                </div>

                <form action="index.php?trang=nhu_cau_cua_toi" method="POST">
                    <?= the_csrf_input() ?>
                    <!-- DANH MỤC NÔNG SẢN -->
                    <div class="mb-3">
                        <label for="ma_danh_muc" class="form-label small fw-bold text-dark mb-1">
                            Danh mục nông sản <span class="text-danger">*</span>
                        </label>
                        <?php $maDanhMucHienTai = $_POST['ma_danh_muc'] ?? ''; ?>
                        <select name="ma_danh_muc" id="ma_danh_muc" class="form-select form-select-lg fw-bold"
                            style="border-radius: 12px;" required>
                            <option value="">Chọn danh mục</option>
                            <?php foreach ($dsDanhMuc as $dm): ?>
                                <option value="<?= $dm['ma_danh_muc'] ?>" <?= ($maDanhMucHienTai == $dm['ma_danh_muc']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($dm['ten_danh_muc']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- TÊN NÔNG SẢN CỤ THỂ -->
                    <div class="mb-3">
                        <label for="ten_nong_san" class="form-label small fw-bold text-dark mb-1">
                            Tên nông sản cụ thể <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="ten_nong_san" id="ten_nong_san"
                            class="form-control form-control-lg fw-semibold" style="border-radius: 12px;"
                            value="<?= htmlspecialchars($_POST['ten_nong_san'] ?? '') ?>"
                            placeholder="Ví dụ: Bưởi da xanh..." required>
                    </div>

                    <!-- SỐ LƯỢNG & ĐƠN VỊ TÍNH -->
                    <div class="row g-2 mb-3 align-items-start">
                        <div class="col-7">
                            <label for="so_luong" class="form-label small fw-bold text-dark mb-1">
                                Số lượng cần <span class="text-danger">*</span>
                            </label>
                            <input type="number" inputmode="decimal" step="any" min="0.01" name="so_luong" id="so_luong"
                                class="form-control form-control-lg fw-bold" style="border-radius: 12px;"
                                value="<?= htmlspecialchars($_POST['so_luong'] ?? '') ?>"
                                placeholder="Ví dụ: 500" required>
                        </div>
                        <div class="col-5">
                            <label for="don_vi" class="form-label small fw-bold text-dark mb-1">
                                Đơn vị <span class="text-danger">*</span>
                            </label>
                            <?php $donViHienTai = $_POST['don_vi'] ?? 'kg'; ?>
                            <select name="don_vi" id="don_vi" class="form-select form-select-lg fw-bold"
                                style="border-radius: 12px;" required>
                                <?php foreach (DON_VI as $maDv => $tenDv): ?>
                                    <option value="<?= $maDv ?>" <?= ($donViHienTai === $maDv) ? 'selected' : '' ?>>
                                        <?= $tenDv ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- MỨC GIÁ MUA TỐI ĐA -->
                    <div class="mb-3">
                        <label for="gia_toi_da" class="form-label small fw-bold text-dark mb-1">
                            Giá mua tối đa (đ/ đơn vị)
                        </label>
                        <?php $giaToiDaPost = isset($_POST['gia_toi_da']) && (float)$_POST['gia_toi_da'] > 0 ? (float)$_POST['gia_toi_da'] : null; ?>
                        <input type="number" inputmode="decimal" step="any" min="0" name="gia_toi_da" id="gia_toi_da"
                            class="form-control form-control-lg fw-bold text-success" style="border-radius: 12px;"
                            value="<?= htmlspecialchars($_POST['gia_toi_da'] ?? '') ?>"
                            placeholder="Bỏ trống nếu chờ báo giá"
                            oninput="capNhatTienPreview(this, 'previewGiaToiDa')">
                        <div id="previewGiaToiDa" class="mt-1">
                            <?php if ($giaToiDaPost !== null): ?>
                                <span class="currency-preview-badge"><i class="bi bi-cash-stack me-1"></i><?= dinh_dang_tien($giaToiDaPost) ?></span>
                            <?php else: ?>
                                <span class="currency-preview-badge small">Liên hệ báo giá</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- TỈNH THÀNH TIẾP NHẬN HÀNG -->
                    <div class="mb-3">
                        <label for="tinh" class="form-label small fw-bold text-dark mb-1">
                            Tỉnh/ Nơi nhận hàng <span class="text-danger">*</span>
                        </label>
                        <select name="tinh" id="tinh" class="form-select form-select-lg fw-bold"
                            style="border-radius: 12px;" required>
                            <option value="">Chọn Tỉnh/TP nhận hàng</option>
                            <?php
                            $tinhMacDinh = $_POST['tinh'] ?? ($nguoiDung['tinh'] ?? '');
                            if (!empty($tinhMacDinh) && !in_array($tinhMacDinh, TINH_THANH)):
                                ?>
                                <option value="<?= htmlspecialchars($tinhMacDinh) ?>" selected>
                                    <?= htmlspecialchars($tinhMacDinh) ?> (Hiện tại)
                                </option>
                            <?php endif; ?>
                            <?php foreach (TINH_THANH as $tinh): ?>
                                <option value="<?= htmlspecialchars($tinh) ?>" <?= $tinhMacDinh === $tinh ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($tinh) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- THỜI HẠN CẦN NÔNG SẢN -->
                    <div class="mb-4">
                        <label for="han_can" class="form-label small fw-bold text-dark mb-1">
                            Hạn chót gom hàng <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="han_can" id="han_can" class="form-control form-control-lg fw-bold"
                            style="border-radius: 12px;" min="<?= date('Y-m-d') ?>"
                            value="<?= htmlspecialchars($_POST['han_can'] ?? '') ?>" required>
                    </div>

                    <button type="submit" class="btn btn-clean btn-lg w-100 py-2.5 fw-bold fs-6 shadow-sm"
                        style="border-radius: 15px !important;">
                        Đăng Tin Thu Mua
                    </button>
                </form>
            </div>
        </div>

        <!-- CỘT PHẢI: DANH SÁCH CÁC TIN NHU CẦU ĐÃ ĐĂNG -->
        <div class="col-lg-7 col-xl-8">
            <div class="bg-white p-3 p-md-4 border shadow-sm" style="border-radius: 15px !important;">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                    <h2 class="h5 fw-bold mb-0 text-dark">
                        Tin Nhu Cầu Đã Đăng (<span id="soLuongNhuCau"><?= count($dsNhuCau) ?></span>)
                    </h2>
                </div>

                <div id="khungDanhSachNhuCau">
                <?php if (empty($dsNhuCau)): ?>
                    <div class="text-center py-4 text-muted">
                        <div class="fw-bold text-dark fs-6 mb-1">Bạn chưa đăng tin nhu cầu nào</div>
                        <p class="mb-0 small">Điền thông tin phía trên để thông báo cho nông hộ về sản lượng bạn cần mua.
                        </p>
                    </div>
                <?php else: ?>
                    <!-- 1. GIAO DIỆN THẺ DI ĐỘNG -->
                    <div class="d-block d-md-none">
                        <?php foreach ($dsNhuCau as $nc): ?>
                            <div class="card mb-3 border shadow-sm" style="border-radius: 15px !important;" data-nhu-cau-id="<?= (int) $nc['ma_nhu_cau'] ?>">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                        <span class="badge bg-light text-dark border">
                                            <?= htmlspecialchars($nc['tinh']) ?>
                                        </span>
                                        <?= nhan_han_gom_badge($nc['han_can'], true) ?>
                                    </div>

                                    <h3 class="h6 fw-bold text-dark mb-1">
                                        Cần mua: <span
                                            class="text-success"><?= htmlspecialchars($nc['ten_nong_san'] ?? $nc['ten_danh_muc']) ?></span>
                                    </h3>
                                    <div class="small text-muted mb-3">
                                        Số lượng: <strong class="text-dark fs-6"><?= dinh_dang_so_luong($nc['so_luong']) ?>
                                            <?= htmlspecialchars($nc['don_vi']) ?></strong> |
                                        Giá tối đa: <strong
                                            class="text-success"><?= dinh_dang_tien($nc['gia_toi_da']) ?></strong>
                                    </div>

                                    <button type="button"
                                        class="btn btn-outline-danger w-100 py-2 fw-bold rounded-pill shadow-xs d-flex align-items-center justify-content-center"
                                        onclick="xacNhanXoaNhuCau(<?= $nc['ma_nhu_cau'] ?>, '<?= ma_hien_thi('nhu_cau', $nc['ma_nhu_cau']) ?>')">
                                        <i class="bi bi-trash3 me-1.5"></i>
                                        <span>Xóa Tin Nhu Cầu Này</span>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- 2. GIAO DIỆN BẢNG TRÊN MÁY TÍNH -->
                    <div class="table-responsive d-none d-md-block">
                        <table class="table align-middle table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Nông Sản &amp; Số Lượng</th>
                                    <th>Giá Tối Đa</th>
                                    <th>Khu Vực Nhận</th>
                                    <th>Hạn Chót</th>
                                    <th class="text-end">Xóa</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dsNhuCau as $idxNc => $nc): ?>
                                    <tr data-nhu-cau-id="<?= (int) $nc['ma_nhu_cau'] ?>">
                                        <td>
                                            <span class="text-muted fw-bold nh-stt-nc">
                                                #<?= $idxNc + 1 ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark fs-6">
                                                <?= htmlspecialchars($nc['ten_nong_san'] ?? $nc['ten_danh_muc']) ?>
                                            </div>
                                            <?php if (!empty($nc['ten_nong_san'])): ?>
                                                <div class="small text-muted mb-1">
                                                    Danh mục: <?= htmlspecialchars($nc['ten_danh_muc']) ?>
                                                </div>
                                            <?php endif; ?>
                                            <div class="text-success fw-bold">
                                                <?= dinh_dang_so_luong($nc['so_luong']) ?>
                                                <?= htmlspecialchars($nc['don_vi']) ?>
                                            </div>
                                        </td>
                                        <td>
                                            <strong class="text-dark fs-6">
                                                <?= dinh_dang_tien($nc['gia_toi_da']) ?>
                                            </strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border fs-6">
                                                <?= htmlspecialchars($nc['tinh']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?= nhan_han_gom_badge($nc['han_can'], false) ?>
                                        </td>
                                        <td class="text-end">
                                            <button type="button"
                                                class="btn btn-outline-danger btn-sm px-3 py-1 fw-bold rounded-pill"
                                                title="Xóa tin này"
                                                onclick="xacNhanXoaNhuCau(<?= $nc['ma_nhu_cau'] ?>, '<?= ma_hien_thi('nhu_cau', $nc['ma_nhu_cau']) ?>')">
                                                Xóa
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Khởi tạo các ô chọn danh mục, đơn vị và tỉnh thành
    function khoiTaoDropdownsNhuCau() {
        if (typeof khoiTaoCustomSelectChoForm === 'function') {
            khoiTaoCustomSelectChoForm('ma_danh_muc');
            khoiTaoCustomSelectChoForm('don_vi');
            khoiTaoCustomSelectChoForm('tinh');
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', khoiTaoDropdownsNhuCau);
    } else {
        khoiTaoDropdownsNhuCau();
    }

    // Hỏi xác nhận rồi xóa tin nhu cầu bằng AJAX để không tải lại trang
    function xacNhanXoaNhuCau(maNhuCau, maHienThi) {
        moModalXacNhan(
            'Xóa Tin Nhu Cầu Thu Mua',
            'Bạn có chắc chắn muốn xóa tin nhu cầu thu mua này?',
            function () {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const formData = new FormData();
                formData.append('id', maNhuCau);
                formData.append('ajax', '1');
                formData.append('csrf_token', token);

                fetch('index.php?trang=xoa_nhu_cau', {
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
                            hienThiToast('error', 'Lỗi', (data && data.message) || 'Không thể xóa tin nhu cầu.');
                        }
                        return;
                    }

                    // Xóa phần tử tương ứng ở cả mobile card và desktop table
                    document.querySelectorAll('[data-nhu-cau-id="' + maNhuCau + '"]').forEach(function (el) {
                        el.remove();
                    });

                    // Cập nhật lại số lượng và STT
                    const sttEls = document.querySelectorAll('#khungDanhSachNhuCau .nh-stt-nc');
                    sttEls.forEach(function (el, idx) {
                        el.textContent = '#' + (idx + 1);
                    });

                    const conLai = document.querySelectorAll('#khungDanhSachNhuCau tr[data-nhu-cau-id]').length;
                    const countEl = document.getElementById('soLuongNhuCau');
                    if (countEl) countEl.textContent = conLai;

                    if (conLai === 0) {
                        const khung = document.getElementById('khungDanhSachNhuCau');
                        if (khung) {
                            khung.innerHTML = '<div class="text-center py-4 text-muted">'
                                + '<div class="fw-bold text-dark fs-6 mb-1">Bạn chưa đăng tin nhu cầu nào</div>'
                                + '<p class="mb-0 small">Điền thông tin phía trên để thông báo cho nông hộ về sản lượng bạn cần mua.</p>'
                                + '</div>';
                        }
                    }

                    if (typeof hienThiToast === 'function') {
                        hienThiToast('info', 'Đã xóa', data.message || 'Đã xóa tin nhu cầu thu mua.');
                    }
                })
                .catch(function () {
                    if (typeof hienThiToast === 'function') {
                        hienThiToast('error', 'Lỗi kết nối', 'Không thể kết nối đến máy chủ. Vui lòng thử lại.');
                    }
                });
            },
            'Xóa Tin',
            'btn-danger'
        );
    }
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>