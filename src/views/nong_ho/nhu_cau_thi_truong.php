<?php
// views/nong_ho/nhu_cau_thi_truong.php
// Xem nhu cầu thu mua thị trường & Gợi ý ghép nối thông minh % cho Nông Hộ - Tối ưu Mobile UX
$dsGhepNoi = $dsGhepNoi ?? [];
$dsThiTruong = $dsThiTruong ?? [];

require_once __DIR__ . '/../layouts/header.php';
$nguoiDung = nguoi_dung_hien_tai();
$tabNhuCau = $_GET['tab_nc'] ?? 'ghep_noi';

// Gom danh sách nông sản vườn đang có khách hỏi mua để tạo thanh lọc 1 chạm
$dsSanPhamCoNhuCau = [];
foreach ($dsGhepNoi as $gnItem) {
    $cacSpKhop = $gnItem['ds_san_pham_khop'] ?? [];
    if (empty($cacSpKhop) && !empty($gnItem['san_pham_khop'])) {
        $spK = $gnItem['san_pham_khop'];
        $cacSpKhop[(int) $spK['ma_san_pham']] = $spK;
    }
    foreach ($cacSpKhop as $idSpKhop => $spItemKhop) {
        $idSpInt = (int) $idSpKhop;
        if (!isset($dsSanPhamCoNhuCau[$idSpInt])) {
            $dsSanPhamCoNhuCau[$idSpInt] = [
                'id'     => $idSpInt,
                'ten'    => $spItemKhop['ten'] ?? '',
                'so_tin' => 0,
            ];
        }
        $dsSanPhamCoNhuCau[$idSpInt]['so_tin']++;
    }
}

$sanPhamLocId = (int) ($_GET['san_pham_id'] ?? 0);
if ($sanPhamLocId > 0 && !isset($dsSanPhamCoNhuCau[$sanPhamLocId])) {
    $sanPhamLocId = 0;
}
?>

<div class="container-fluid px-2 px-sm-3 px-lg-4 py-2">
    <!-- TIÊU ĐỀ & VỊ TRÍ NÔNG HỘ -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-2.5">
        <div>
            <h1 class="h4 nh-page-title mb-1">
                Khách Đang Cần Mua
            </h1>
        </div>

    </div>

    <!-- BỘ TABS CHUYỂN ĐỔI CHUẨN ĐỒNG BỘ VỚI ĐƠN HÀNG -->
    <div class="nh-sp-toolbar rounded-4 border shadow-sm p-2 p-sm-2.5 mb-3.5">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md-auto">
                <div class="nh-sp-filter-track" id="filterNhuCauTabs">
                    <a href="index.php?trang=nong_ho_nhu_cau&tab_nc=ghep_noi"
                        class="nh-filter-btn text-decoration-none <?= $tabNhuCau === 'ghep_noi' ? 'active' : '' ?>">
                        <span>Hợp với vườn bạn</span>
                        <span class="nh-filter-num"><?= count($dsGhepNoi) ?></span>
                    </a>
                    <a href="index.php?trang=nong_ho_nhu_cau&tab_nc=thi_truong"
                        class="nh-filter-btn text-decoration-none <?= $tabNhuCau === 'thi_truong' ? 'active' : '' ?>">
                        <span>Tất cả tin cần mua</span>
                        <span class="nh-filter-num"><?= count($dsThiTruong) ?></span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- NỘI DUNG THEO TAB -->
    <?php if ($tabNhuCau === 'ghep_noi'): ?>
        <!-- TAB 1: GỢI Ý GHÉP NỐI THÔNG MINH (%) -->
        <div class="bg-white border shadow-sm p-3 p-md-4 mb-4" style="border-radius: 15px !important;">
            <div
                class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between border-bottom pb-2.5 mb-3 gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-warning text-dark px-2.5 py-1 fw-bold fs-6 rounded-pill">
                        TIN MUA PHÙ HỢP
                    </span>
                </div>
            </div>

            <?php if (empty($dsGhepNoi)): ?>
                <div class="text-center py-4 text-muted">
                    <div class="fw-bold text-dark fs-6 mb-1">Chưa có tin cần mua nào phù hợp với vườn của bạn</div>
                    <p class="text-muted mb-3 small">Khi có người mua đăng tin cần loại nông sản bạn đang trồng, hệ thống sẽ gợi ý ngay tại đây.</p>
                    <a href="index.php?trang=nong_ho_nhu_cau&tab_nc=thi_truong"
                        class="btn btn-outline-success fw-bold rounded-pill px-3 py-1.5 btn-sm">
                        Xem tất cả tin cần mua
                    </a>
                </div>
            <?php else: ?>
                <?php if (!empty($dsSanPhamCoNhuCau)): ?>
                    <div class="mb-3" id="khungLocTheoSanPham">
                        <div class="small fw-semibold text-muted mb-1.5">Lọc nhanh theo nông sản vườn bạn:</div>
                        <div class="nh-product-chip-bar" role="group" aria-label="Lọc tin cần mua theo nông sản của vườn">
                            <button type="button"
                                class="nh-product-chip <?= $sanPhamLocId === 0 ? 'is-active' : '' ?>"
                                data-sp-id="0"
                                aria-pressed="<?= $sanPhamLocId === 0 ? 'true' : 'false' ?>"
                                onclick="locNhuCauTheoSanPham(0, this)">
                                <span>Tất cả</span>
                                <span class="nh-product-chip-count"><?= count($dsGhepNoi) ?></span>
                            </button>
                            <?php foreach ($dsSanPhamCoNhuCau as $spChip):
                                $isChipActive = ($sanPhamLocId === (int) $spChip['id']);
                                ?>
                                <button type="button"
                                    class="nh-product-chip <?= $isChipActive ? 'is-active' : '' ?>"
                                    data-sp-id="<?= (int) $spChip['id'] ?>"
                                    aria-pressed="<?= $isChipActive ? 'true' : 'false' ?>"
                                    onclick="locNhuCauTheoSanPham(<?= (int) $spChip['id'] ?>, this)">
                                    <span><?= htmlspecialchars($spChip['ten']) ?></span>
                                    <span class="nh-product-chip-count"><?= (int) $spChip['so_tin'] ?></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3" id="luoiTinGhepNoi">
                    <?php foreach ($dsGhepNoi as $gn):
                        $phanTram = (int) ($gn['ti_le_phu_hop'] ?? $gn['ty_le_matching'] ?? 0);
                        $spKhop = $gn['san_pham_khop'] ?? null;
                        $dsIdsKhop = $gn['ds_ma_san_pham_khop'] ?? (!empty($spKhop['ma_san_pham']) ? [(int) $spKhop['ma_san_pham']] : []);
                        $anTheoBoLocBanDau = ($sanPhamLocId > 0 && !in_array($sanPhamLocId, $dsIdsKhop, true));

                        if ($phanTram >= 80) {
                            $bannerClass = 'nh-match-banner-high';
                            $cardBorder = 'border: 2px solid #10b981;';
                            $tieuDeKhop = 'RẤT PHÙ HỢP (' . $phanTram . '%)';
                        } elseif ($phanTram >= 50) {
                            $bannerClass = 'nh-match-banner-medium';
                            $cardBorder = 'border: 2px solid #f59e0b;';
                            $tieuDeKhop = 'KHÁ PHÙ HỢP (' . $phanTram . '%)';
                        } else {
                            $bannerClass = 'nh-match-banner-low';
                            $cardBorder = 'border: 1px solid #94a3b8;';
                            $tieuDeKhop = 'TIỀM NĂNG (' . $phanTram . '%)';
                        }
                        $cungTinh = (!empty($nguoiDung['tinh']) && !empty($gn['tinh']) && mb_strtolower(trim($nguoiDung['tinh'])) === mb_strtolower(trim($gn['tinh'])));
                        ?>
                        <div class="col nh-ghep-noi-item <?= $anTheoBoLocBanDau ? 'd-none' : '' ?>"
                            data-sp-ids=",<?= htmlspecialchars(implode(',', $dsIdsKhop), ENT_QUOTES, 'UTF-8') ?>,">
                            <div class="card mb-3 border shadow-sm h-100" style="border-radius: 15px !important;">
                                <div class="card-body p-3 d-flex flex-column">
                                    <!-- Hàng 1: Mức độ phù hợp (%) và tỉnh bên trái, hạn gom bên phải -->
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                        <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                            <span class="badge <?= $bannerClass ?> text-white fw-bold px-2 py-0.5 rounded-pill"
                                                style="font-size: 0.85rem;">
                                                Phù hợp <?= $phanTram ?>%
                                            </span>
                                            <span class="badge bg-light text-dark border" style="font-size: 0.85rem;">
                                                <?= htmlspecialchars($gn['tinh']) ?>
                                                <?php if ($cungTinh): ?>
                                                    <span class="text-success ms-0.5">· Cùng tỉnh</span>
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                        <?= nhan_han_gom_badge($gn['han_can'], true) ?>
                                    </div>

                                    <!-- Hàng 2: Tên nông sản cần mua -->
                                    <h2 class="h6 fw-bold text-dark mb-1.5">
                                        Cần mua: <span
                                            class="text-success"><?= htmlspecialchars($gn['ten_nong_san'] ?? $gn['ten_danh_muc']) ?></span>
                                    </h2>

                                    <!-- Hộp thông tin khớp vườn của bạn (nếu có) -->
                                    <?php if (!empty($spKhop)): ?>
                                        <div
                                            class="p-2 rounded-3 bg-success bg-opacity-10 border border-success border-opacity-25 mb-2 small">
                                            <div class="d-flex align-items-center flex-wrap gap-1">
                                                <span>Nông sản vườn bạn: <strong class="text-dark"><?= htmlspecialchars($spKhop['ten']) ?></strong></span>
                                                <span class="text-muted">· Hiện có: <strong
                                                        class="text-dark"><?= dinh_dang_kho_thong_minh($spKhop['san_luong'], $spKhop['don_vi_san_luong']) ?></strong></span>
                                                <?php
                                                $coTheQD = co_the_quy_doi_don_vi($spKhop['don_vi_san_luong'], $gn['don_vi']);
                                                if ($coTheQD):
                                                    $slKhoQuyDoi = quy_doi_don_vi($spKhop['san_luong'], $spKhop['don_vi_san_luong'], $gn['don_vi']);
                                                    if ($slKhoQuyDoi >= $gn['so_luong']):
                                                        ?>
                                                        <span class="badge bg-success text-white">Đủ hàng</span>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="badge bg-warning text-dark"
                                                        title="Khác đơn vị tính (vd: thùng và kg), nhớ thống nhất lại trước khi chốt"><i
                                                            class="bi bi-info-circle me-1"></i>Khác đơn vị</span>
                                                <?php endif; ?>
                                            </div>
                                            <?php if (!empty($spKhop['gia']) && (float) $spKhop['gia'] > 0):
                                                $dvGiaSp = !empty($spKhop['don_vi_gia']) ? $spKhop['don_vi_gia'] : $spKhop['don_vi_san_luong'];
                                                ?>
                                                <div class="text-muted mt-1" style="font-size: 0.8rem;">
                                                    Giá bán của vườn: <strong
                                                        class="text-success"><?= dinh_dang_tien($spKhop['gia']) ?>/<?= htmlspecialchars($dvGiaSp) ?></strong>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Hàng 3: Dòng thông số gọn gàng ngăn cách bằng | -->
                                    <div class="small text-muted mb-2">
                                        Số lượng: <strong class="text-dark fs-6"><?= dinh_dang_so_luong($gn['so_luong']) ?>
                                            <?= htmlspecialchars($gn['don_vi']) ?></strong> |
                                        Giá tối đa: <strong
                                            class="text-success"><?= dinh_dang_tien($gn['gia_toi_da']) ?></strong><?= !empty($gn['gia_toi_da']) ? '<span class="text-muted small">/' . htmlspecialchars($gn['don_vi']) . '</span>' : '' ?>
                                    </div>

                                    <!-- Hàng 4: Người mua / Đơn vị thu mua -->
                                    <div class="small text-muted mb-3 mt-auto">
                                        <div>Người mua: <strong
                                                class="text-dark"><?= htmlspecialchars($gn['ten_nguoi_mua']) ?></strong></div>
                                        <?php if (!empty($gn['dia_chi_nguoi_mua'])): ?>
                                            <div class="text-muted text-truncate" style="font-size: 0.8rem;">
                                                <?= htmlspecialchars($gn['dia_chi_nguoi_mua']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Hàng 5: Nút liên hệ full-width -->
                                    <a href="tel:<?= htmlspecialchars($gn['sdt_nguoi_mua']) ?>"
                                        class="btn btn-outline-success w-100 py-2 fw-bold rounded-pill d-flex align-items-center justify-content-center shadow-xs">
                                        Liên hệ: <?= htmlspecialchars($gn['sdt_nguoi_mua']) ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <!-- TAB 2: TOÀN BỘ NHU CẦU THU MUA THỊ TRƯỜNG -->
        <div class="bg-white border shadow-sm p-3 p-md-4 mb-4" style="border-radius: 15px !important;">
            <div class="d-flex align-items-center justify-content-between border-bottom pb-2.5 mb-3">
                <h2 class="h5 fw-bold mb-0 text-dark">
                    Tất Cả Nhu Cầu Thu Mua (<?= count($dsThiTruong) ?> nhu cầu)
                </h2>
            </div>

            <?php if (empty($dsThiTruong)): ?>
                <div class="text-center py-5 text-muted">
                    <p class="mb-0">Hiện tại thị trường chưa có tin nhu cầu nào.</p>
                </div>
            <?php else: ?>
                <!-- 1. Giao diện thẻ danh sách nhu cầu cho màn hình điện thoại -->
                <div class="d-block d-md-none">
                    <?php foreach ($dsThiTruong as $tt): ?>
                        <div class="card mb-3 border shadow-sm" style="border-radius: 15px !important;">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                    <span class="badge bg-light text-dark border">
                                        <?= htmlspecialchars($tt['tinh']) ?>
                                    </span>
                                    <?= nhan_han_gom_badge($tt['han_can'], true) ?>
                                </div>

                                <h3 class="h6 fw-bold text-dark mb-1">
                                    Cần mua: <span
                                        class="text-success"><?= htmlspecialchars($tt['ten_nong_san'] ?? $tt['ten_danh_muc']) ?></span>
                                </h3>
                                <div class="small text-muted mb-2">
                                    Số lượng: <strong class="text-dark fs-6"><?= dinh_dang_so_luong($tt['so_luong']) ?>
                                        <?= htmlspecialchars($tt['don_vi']) ?></strong> |
                                    Giá tối đa: <strong class="text-success"><?= dinh_dang_tien($tt['gia_toi_da']) ?></strong><?= !empty($tt['gia_toi_da']) ? '<span class="text-muted small">/' . htmlspecialchars($tt['don_vi']) . '</span>' : '' ?>
                                </div>

                                <div class="small text-muted mb-3">
                                    <div>Người mua: <strong class="text-dark"><?= htmlspecialchars($tt['ten_nguoi_mua']) ?></strong>
                                    </div>
                                </div>

                                <a href="tel:<?= htmlspecialchars($tt['sdt_nguoi_mua']) ?>"
                                    class="btn btn-outline-success w-100 py-2 fw-bold rounded-pill d-flex align-items-center justify-content-center">
                                    Liên hệ: <?= htmlspecialchars($tt['sdt_nguoi_mua']) ?>
                                </a>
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
                                <th>Nông Sản &amp; Số Lượng Cần</th>
                                <th>Giá Khách Trả</th>
                                <th>Khu Vực Nhận</th>
                                <th>Hạn Gom</th>
                                <th>Người Mua</th>
                                <th class="text-end">Liên Hệ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dsThiTruong as $idxTt => $tt): ?>
                                <tr>
                                    <td>
                                        <span class="text-muted fw-bold">
                                            #<?= $idxTt + 1 ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark fs-6">
                                            <?= htmlspecialchars($tt['ten_nong_san'] ?? $tt['ten_danh_muc']) ?>
                                        </div>
                                        <?php if (!empty($tt['ten_nong_san'])): ?>
                                            <div class="small text-muted">
                                                Danh mục: <?= htmlspecialchars($tt['ten_danh_muc']) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div class="text-success fw-bold">
                                            <?= dinh_dang_so_luong($tt['so_luong']) ?>             <?= htmlspecialchars($tt['don_vi']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <strong class="text-dark fs-6">
                                            <?= dinh_dang_tien($tt['gia_toi_da']) ?>
                                        </strong>
                                        <?php if (!empty($tt['gia_toi_da'])): ?>
                                            <span class="text-muted small">/<?= htmlspecialchars($tt['don_vi']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border fs-6">
                                            <?= htmlspecialchars($tt['tinh']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= nhan_han_gom_badge($tt['han_can'], false) ?>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark text-truncate" style="max-width: 160px;">
                                            <?= htmlspecialchars($tt['ten_nguoi_mua']) ?>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <a href="tel:<?= htmlspecialchars($tt['sdt_nguoi_mua']) ?>"
                                            class="btn btn-sm btn-outline-success rounded-pill fw-bold px-3 py-1">
                                            <?= htmlspecialchars($tt['sdt_nguoi_mua']) ?>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php if ($tabNhuCau === 'ghep_noi' && !empty($dsGhepNoi)): ?>
<script>
    function locNhuCauTheoSanPham(spId, btnEl) {
        const chips = document.querySelectorAll('#khungLocTheoSanPham .nh-product-chip');
        chips.forEach(function (chip) {
            const laChon = (Number(chip.getAttribute('data-sp-id')) === Number(spId));
            chip.classList.toggle('is-active', laChon);
            chip.setAttribute('aria-pressed', laChon ? 'true' : 'false');
        });

        const items = document.querySelectorAll('#luoiTinGhepNoi .nh-ghep-noi-item');
        items.forEach(function (item) {
            if (Number(spId) === 0) {
                item.classList.remove('d-none');
                return;
            }
            const dsIds = item.getAttribute('data-sp-ids') || '';
            const khop = dsIds.indexOf(',' + spId + ',') !== -1;
            item.classList.toggle('d-none', !khop);
        });

        // Cập nhật URL nhẹ nhàng để chia sẻ hoặc F5 không mất bộ lọc
        if (window.history && window.history.replaceState) {
            const url = new URL(window.location.href);
            if (Number(spId) > 0) {
                url.searchParams.set('san_pham_id', String(spId));
            } else {
                url.searchParams.delete('san_pham_id');
            }
            window.history.replaceState(null, '', url.toString());
        }

        if (btnEl && typeof btnEl.scrollIntoView === 'function') {
            btnEl.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }
    }
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>