<?php
// views/nong_ho/ho_so.php
// Hồ Sơ & Báo Cáo Thống Kê Hoạt Động Dành Cho Nhà Vườn / Nông Hộ

$loi = $loi ?? '';
$tabHienTai = $tabHienTai ?? ($_GET['tab'] ?? 'thong_ke');
$thoiGian = $thoiGian ?? ($_GET['thoi_gian'] ?? 'thang_nay');

require_once __DIR__ . '/../layouts/header.php';
$nguoiDung = nguoi_dung_hien_tai();

// Đảm bảo dữ liệu thống kê an toàn
$kpi = $thongKe['kpi'] ?? [];
$topSanPham = $thongKe['top_san_pham'] ?? [];
$kho = $thongKe['kho'] ?? [];
$bieuDo = $thongKe['bieu_do'] ?? ['labels' => [], 'values' => [], 'counts' => []];
?>

<!-- Lucian UX/UI Prompt #039, #047, #098 · MIT License (c) 2026 Seokwoooo · https://lucianlabs.dev/uxui-prompt/ -->
<div class="container py-4">
    <!-- Tiêu đề và thanh chuyển giữa 2 tab Thống kê / Hồ sơ vườn -->
    <div class="row justify-content-center mb-4">
        <div class="col-12 col-xl-10">
            <div
                class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 pb-3 border-bottom">
                <div>
                    <h1 class="h4 fw-bold mb-1" style="letter-spacing: -0.3px;">
                        <?= htmlspecialchars($nguoiDung['ho_ten']) ?>
                    </h1>
                    <div class="text-muted small d-flex flex-wrap align-items-center gap-2">
                        <a href="tel:<?= htmlspecialchars($nguoiDung['sdt']) ?>" class="text-decoration-none text-muted" title="Số điện thoại tài khoản">
                            <i class="bi bi-telephone-fill me-1" style="font-size: 0.72rem;"></i><?= htmlspecialchars($nguoiDung['sdt']) ?>
                        </a>
                        <span>•</span>
                        <span><?= htmlspecialchars($nguoiDung['tinh'] ?: 'Chưa cập nhật tỉnh') ?></span>
                        <span>•</span>
                        <?php if ($nguoiDung['trang_thai'] === 'da_duyet'): ?>
                            <span class="badge bg-success-subtle text-success border border-success-subtle fw-medium">Đã
                                duyệt</span>
                        <?php else: ?>
                            <span
                                class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle fw-medium">Chờ
                                duyệt</span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Thanh nút chuyển 2 tab chính -->
                <nav class="ux u039-nav theme-farmer" id="nhFarmerProfileNav" role="tablist"
                    aria-label="Điều hướng hồ sơ nông hộ">
                    <span class="u039-pill" aria-hidden="true"></span>
                    <a href="index.php?trang=nong_ho_ho_so&tab=thong_ke&thoi_gian=<?= urlencode($thoiGian) ?>"
                        class="u039-tab <?= $tabHienTai === 'thong_ke' ? 'active' : '' ?>" role="tab"
                        aria-selected="<?= $tabHienTai === 'thong_ke' ? 'true' : 'false' ?>">
                        <span class="d-none d-sm-inline">Báo Cáo &amp; Thống Kê</span><span class="d-sm-none">Báo Cáo</span>
                    </a>
                    <a href="index.php?trang=nong_ho_ho_so&tab=thong_tin"
                        class="u039-tab <?= $tabHienTai === 'thong_tin' ? 'active' : '' ?>" role="tab"
                        aria-selected="<?= $tabHienTai === 'thong_tin' ? 'true' : 'false' ?>">
                        <span class="d-none d-sm-inline">Thông Tin Nhà Vườn</span><span class="d-sm-none">Hồ Sơ Vườn</span>
                    </a>
                </nav>
            </div>
        </div>
    </div>

    <?php if ($tabHienTai === 'thong_ke'): ?>
        <!-- ============================================================== -->
        <!-- TAB 1: BÁO CÁO & THỐNG KÊ DOANH THU, ĐƠN HÀNG, SẢN PHẨM BÁN CHẠY -->
        <!-- ============================================================== -->
        <div class="row justify-content-center">
            <div class="col-12 col-xl-10">
                <!-- Thanh chọn lọc theo 5 mốc thời gian -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                    <div>
                        <div class="fw-bold fs-6 text-dark d-flex align-items-center gap-2">
                            <span>Tình hình bán hàng</span>
                        </div>
                        <div class="text-muted small">Tính theo các đơn hàng đã giao xong
                        </div>
                    </div>

                    <div class="u047-seg-wrap">
                        <div class="ux u047-seg theme-farmer" id="nhFarmerTimeSeg" role="radiogroup"
                            aria-label="Mốc thời gian">
                            <span class="u047-knob" aria-hidden="true"></span>
                            <a href="index.php?trang=nong_ho_ho_so&tab=thong_ke&thoi_gian=hom_nay"
                                class="u047-opt <?= $thoiGian === 'hom_nay' ? 'active' : '' ?>" role="radio"
                                aria-checked="<?= $thoiGian === 'hom_nay' ? 'true' : 'false' ?>">Hôm nay</a>
                            <a href="index.php?trang=nong_ho_ho_so&tab=thong_ke&thoi_gian=7_ngay"
                                class="u047-opt <?= $thoiGian === '7_ngay' ? 'active' : '' ?>" role="radio"
                                aria-checked="<?= $thoiGian === '7_ngay' ? 'true' : 'false' ?>">7 ngày</a>
                            <a href="index.php?trang=nong_ho_ho_so&tab=thong_ke&thoi_gian=thang_nay"
                                class="u047-opt <?= $thoiGian === 'thang_nay' ? 'active' : '' ?>" role="radio"
                                aria-checked="<?= $thoiGian === 'thang_nay' ? 'true' : 'false' ?>">Tháng này</a>
                            <a href="index.php?trang=nong_ho_ho_so&tab=thong_ke&thoi_gian=nam_nay"
                                class="u047-opt <?= $thoiGian === 'nam_nay' ? 'active' : '' ?>" role="radio"
                                aria-checked="<?= $thoiGian === 'nam_nay' ? 'true' : 'false' ?>">Năm nay</a>
                            <a href="index.php?trang=nong_ho_ho_so&tab=thong_ke&thoi_gian=tat_ca"
                                class="u047-opt <?= $thoiGian === 'tat_ca' ? 'active' : '' ?>" role="radio"
                                aria-checked="<?= $thoiGian === 'tat_ca' ? 'true' : 'false' ?>">Tất cả</a>
                        </div>
                    </div>
                </div>

                <!-- 4 ô chỉ số thống kê của nhà vườn -->
                <div class="row g-3 mb-4">
                    <!-- Ô 1: Tổng doanh thu đã giao xong -->
                    <div class="col-6 col-lg-3">
                        <div class="ux u098-card">
                            <div class="u098-header">
                                <span class="u098-lbl">Tiền bán được</span>
                            </div>
                            <div class="u098-val-row">
                                <span class="u098-num"
                                    style="color: #15803d;"><?= dinh_dang_tien($kpi['tong_doanh_thu'] ?? 0) ?></span>
                            </div>
                            <div class="u098-sub">
                                Tiền bán hàng đã giao xong
                            </div>
                        </div>
                    </div>

                    <!-- Ô 2: Số đơn bán thành công -->
                    <div class="col-6 col-lg-3">
                        <div class="ux u098-card">
                            <div class="u098-header">
                                <span class="u098-lbl">Đơn thành công</span>
                            </div>
                            <div class="u098-val-row">
                                <span class="u098-num"
                                    style="color: #0284c7;"><?= number_format($kpi['so_don_thanh_cong'] ?? 0) ?></span>
                                <span class="u098-unit">đơn</span>
                            </div>
                            <div class="u098-sub">
                                Tổng đơn giao dịch thành công
                            </div>
                        </div>
                    </div>

                    <!-- Ô 3: Số đơn đang chờ / đã chốt -->
                    <div class="col-6 col-lg-3">
                        <a href="index.php?trang=don_hang&tab=dang_xu_ly" class="u098-card-link">
                            <div class="ux u098-card">
                                <div class="u098-header">
                                    <span class="u098-lbl">Đang xử lý</span>
                                    <span class="u098-action-cue">Xem ngay <i class="bi bi-arrow-right"></i></span>
                                </div>
                                <div class="u098-val-row">
                                    <span class="u098-num" style="color: #d97706;"><?= number_format($kpi['so_don_dang_xu_ly'] ?? 0) ?></span>
                                    <span class="u098-unit">đơn</span>
                                </div>
                                <div class="u098-sub">
                                    Chờ báo giá / xác nhận chốt
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Ô 4: Số mặt hàng đang mở bán -->
                    <div class="col-6 col-lg-3">
                        <a href="index.php?trang=nong_ho_san_pham" class="u098-card-link">
                            <div class="ux u098-card">
                                <div class="u098-header">
                                    <span class="u098-lbl">Nông sản</span>
                                    <span class="u098-action-cue">Xem ngay <i class="bi bi-arrow-right"></i></span>
                                </div>
                                <div class="u098-val-row">
                                    <span class="u098-num"
                                        style="color: #6366f1;"><?= number_format($kho['so_loai_sp'] ?? 0) ?></span>
                                    <span class="u098-unit">loại</span>
                                </div>
                                <div class="u098-sub">
                                    Đang mở bán trên sàn
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Khu vực biểu đồ doanh thu và top nông sản bán chạy -->
                <div class="row g-3">
                    <!-- CỘT TRÁI: BIỂU ĐỒ DOANH THU THEO THỜI GIAN -->
                    <div class="col-12 col-lg-8">
                        <div class="u095-surface">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div>
                                    <h2 class="h6 fw-bold mb-0 text-dark">
                                        Biểu Đồ Doanh Thu
                                    </h2>
                                </div>
                                <span class="badge bg-light text-muted border px-2.5 py-1.5">
                                    Đơn vị: VNĐ
                                </span>
                            </div>

                            <?php $coDuLieuBieuDo = array_sum($bieuDo['values'] ?? []) > 0; ?>
                            <div style="position: relative; height: 310px; width: 100%;">
                                <?php if ($coDuLieuBieuDo): ?>
                                    <canvas id="bieuDoDoanhThu"></canvas>
                                <?php else: ?>
                                    <div class="h-100 d-flex flex-column align-items-center justify-content-center text-center text-muted px-3 rounded-3 bg-light border">
                                        <i class="bi bi-bar-chart-line fs-2 mb-2 text-success opacity-75"></i>
                                        <div class="fw-semibold text-dark mb-1">Chưa có đơn hàng hoàn tất trong mốc thời gian này</div>
                                        <div class="small">Thử chọn mốc thời gian dài hơn (như Tháng này hoặc Tất cả) để xem lịch sử doanh thu.</div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- CỘT PHẢI: TOP NÔNG SẢN BÁN CHẠY NHẤT -->
                    <div class="col-12 col-lg-4">
                        <div class="u095-surface d-flex flex-column">
                            <div class="mb-3">
                                <h2 class="h6 fw-bold mb-0 text-dark">
                                    Nông Sản Bán Chạy Nhất
                                </h2>
                                <div class="text-muted small" style="font-size: 0.82rem;">
                                    Xếp hạng theo số tiền bán được
                                </div>
                            </div>

                            <div class="flex-grow-1">
                                <?php if (empty($topSanPham)): ?>
                                    <div class="text-center py-4 text-muted">
                                        <span class="small">Chưa có giao dịch hoàn thành trong mốc thời gian này</span>
                                    </div>
                                <?php else: ?>
                                    <div class="u039-list">
                                        <?php foreach ($topSanPham as $index => $sp): ?>
                                            <div class="u039-row">
                                                <div
                                                    class="u039-rank <?= $index === 0 ? 'rank-1' : ($index === 1 ? 'rank-2' : ($index === 2 ? 'rank-3' : 'rank-other')) ?>">
                                                    <?= $index + 1 ?>
                                                </div>
                                                <div class="flex-grow-1 min-w-0">
                                                    <div class="fw-bold text-dark text-truncate" style="font-size: 0.92rem;"
                                                        title="<?= htmlspecialchars($sp['ten']) ?>">
                                                        <?= htmlspecialchars($sp['ten']) ?>
                                                    </div>
                                                    <div class="text-muted small" style="font-size: 0.82rem;">
                                                        Đã bán: <strong><?= dinh_dang_so_luong($sp['tong_so_luong']) ?></strong>
                                                        <?= htmlspecialchars($sp['don_vi_gia']) ?>
                                                    </div>
                                                </div>
                                                <div class="text-end flex-shrink-0">
                                                    <div class="fw-bold text-success" style="font-size: 0.92rem;">
                                                        <?= dinh_dang_tien($sp['tong_tien']) ?>
                                                    </div>
                                                    <div class="text-muted" style="font-size: 0.8rem;">
                                                        <?= (int) $sp['so_don'] ?> đơn
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TÍCH HỢP CHART.JS VẼ BIỂU ĐỒ DOANH THU -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
        <script>
            (function () {
                var isDark = document.documentElement.getAttribute('data-theme') === 'dark' || localStorage.getItem('theme') === 'dark';
                var gridColor = isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.06)';
                var textColor = isDark ? '#94a3b8' : '#64748b';

                var labels = <?= json_encode($bieuDo['labels'] ?? []) ?>;
                var values = <?= json_encode($bieuDo['values'] ?? []) ?>;
                var counts = <?= json_encode($bieuDo['counts'] ?? []) ?>;

                var ctx = document.getElementById('bieuDoDoanhThu');
                if (!ctx) return;

                var gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 280);
                gradient.addColorStop(0, 'rgba(21, 128, 61, 0.32)');
                gradient.addColorStop(1, 'rgba(21, 128, 61, 0.01)');

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Doanh thu',
                            data: values,
                            borderColor: '#15803d',
                            backgroundColor: gradient,
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.3,
                            pointBackgroundColor: '#15803d',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: isDark ? '#1e293b' : '#0f172a',
                                titleColor: '#ffffff',
                                bodyColor: '#ffffff',
                                padding: 10,
                                cornerRadius: 8,
                                callbacks: {
                                    label: function (context) {
                                        var val = context.parsed.y || 0;
                                        var idx = context.dataIndex;
                                        var soDon = counts[idx] || 0;
                                        return ' Doanh thu: ' + new Intl.NumberFormat('vi-VN').format(val) + ' đ (' + soDon + ' đơn)';
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    color: textColor,
                                    font: {
                                        size: 11.5,
                                        weight: '500'
                                    }
                                }
                            },
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: gridColor
                                },
                                ticks: {
                                    color: textColor,
                                    font: {
                                        size: 11
                                    },
                                    callback: function (value) {
                                        if (value >= 1000000) {
                                            return (value / 1000000).toFixed(1) + ' tr';
                                        } else if (value >= 1000) {
                                            return (value / 1000).toFixed(0) + ' k';
                                        }
                                        return value;
                                    }
                                }
                            }
                        }
                    }
                });
            })();
        </script>

    <?php else: ?>
        <!-- ============================================================== -->
        <!-- TAB 2: THÔNG TIN CÁ NHÂN & CẬP NHẬT NHÀ VƯỜN                    -->
        <!-- ============================================================== -->
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-7">
                <div class="u095-surface p-3 p-md-4">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                        <span class="fw-bold text-dark fs-6">Thông tin nhà vườn</span>
                        <?php if ($nguoiDung['trang_thai'] === 'da_duyet'): ?>
                            <span class="badge bg-success-subtle text-success border border-success-subtle fw-medium" style="font-size: 0.85rem;">Đã duyệt</span>
                        <?php else: ?>
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle fw-medium" style="font-size: 0.85rem;">Đang chờ duyệt</span>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($loi)): ?>
                        <div class="alert alert-danger py-2.5 px-3 rounded-3 fs-6 mb-3 text-center">
                            <?= htmlspecialchars($loi) ?>
                        </div>
                    <?php endif; ?>

                    <form action="index.php?trang=nong_ho_ho_so&tab=thong_tin" method="POST">
                        <?= the_csrf_input() ?>
                        <div class="row g-3">
                            <!-- SỐ ĐIỆN THOẠI TÀI KHOẢN -->
                            <div class="col-12">
                                <label class="form-label small fw-bold text-dark mb-1 d-flex align-items-center justify-content-between">
                                    <span>Số điện thoại đăng nhập</span>
                                    <span class="text-muted fw-normal" style="font-size: 0.85rem;"><i class="bi bi-lock-fill me-0.5"></i>Cố định</span>
                                </label>
                                <input type="text"
                                    class="form-control bg-light text-muted fw-bold nh-profile-field px-3 py-2"
                                    value="<?= htmlspecialchars($nguoiDung['sdt']) ?>" readonly>
                                <div class="form-text text-muted" style="font-size: 0.85rem;">
                                    Số điện thoại dùng để đăng nhập. Gọi 0900.000.001 nếu bạn cần đổi số.
                                </div>
                            </div>

                            <!-- TÊN NHÀ VƯỜN / HỢP TÁC XÃ -->
                            <!-- TÊN NHÀ VƯỜN -->
                            <div class="col-12">
                                <label for="ho_ten" class="form-label small fw-bold text-dark mb-1">
                                    Tên nhà vườn<span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control fw-bold nh-profile-field px-3 py-2" id="ho_ten"
                                    name="ho_ten" value="<?= htmlspecialchars($_POST['ho_ten'] ?? $nguoiDung['ho_ten']) ?>"
                                    placeholder="Ví dụ: Nông Hộ Thanh Huy - Vườn Sầu Riêng" required>
                            </div>

                            <!-- TỈNH / THÀNH ĐẶT VƯỜN -->
                            <div class="col-sm-6">
                                <label for="tinh" class="form-label small fw-bold text-dark mb-1">
                                    Tỉnh/ Thành phố<span class="text-danger">*</span>
                                </label>
                                <select class="form-select fw-bold nh-profile-field px-3 py-2" id="tinh" name="tinh" required>
                                    <option value="">Chọn Tỉnh/TP</option>
                                    <?php 
                                    $tinhHienTai = $_POST['tinh'] ?? ($nguoiDung['tinh'] ?? '');
                                    $phuongXaHienTai = $_POST['phuong_xa'] ?? ($nguoiDung['phuong_xa'] ?? '');
                                    if (!empty($tinhHienTai) && !in_array($tinhHienTai, TINH_THANH)): 
                                    ?>
                                        <option value="<?= htmlspecialchars($tinhHienTai) ?>" selected><?= htmlspecialchars($tinhHienTai) ?> (Hiện tại)</option>
                                    <?php endif; ?>
                                    <?php foreach (TINH_THANH as $tinh): ?>
                                        <option value="<?= htmlspecialchars($tinh) ?>" <?= $tinhHienTai === $tinh ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($tinh) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- PHƯỜNG / XÃ ĐẶT VƯỜN -->
                            <div class="col-sm-6">
                                <label for="phuong_xa" class="form-label small fw-bold text-dark mb-1">
                                    Phường/ Xã<span class="text-danger">*</span>
                                </label>
                                <select class="form-select fw-bold nh-profile-field px-3 py-2" id="phuong_xa" name="phuong_xa" required disabled>
                                    <option value="">Chọn Tỉnh/TP trước</option>
                                </select>
                            </div>

                            <!-- ĐỊA CHỈ CHI TIẾT VƯỜN -->
                            <div class="col-12">
                                <label for="dia_chi" class="form-label small fw-bold text-dark mb-1">
                                    Địa chỉ chi tiết vườn<span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control fw-bold nh-profile-field px-3 py-2" id="dia_chi"
                                    name="dia_chi"
                                    value="<?= htmlspecialchars($_POST['dia_chi'] ?? $nguoiDung['dia_chi']) ?>"
                                    placeholder="Số nhà, ấp/thôn, tên đường..." required>
                            </div>
                        </div>

                        <!-- NÚT LƯU THAY ĐỔI -->
                        <div class="mt-4 pt-2">
                            <button type="submit"
                                class="btn btn-clean btn-lg w-100 py-2.5 fw-bold fs-6 nh-profile-field shadow">
                                Lưu Cập Nhật Thông Tin Vườn
                            </button>
                        </div>
                    </form>

                    <!-- BẢO MẬT & ĐĂNG XUẤT NẰM CHUNG TRONG KHỐI HỒ SƠ -->
                    <div class="pt-3 mt-4 border-top">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <span class="fw-bold text-dark d-inline-flex align-items-center gap-2">
                                <i class="bi bi-shield-lock text-success"></i>
                                <span>Bảo mật tài khoản</span>
                            </span>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button"
                                    class="btn btn-sm btn-outline-success fw-semibold px-3 nh-profile-field"
                                    style="min-height: 38px;"
                                    data-bs-toggle="collapse" data-bs-target="#khungDoiMatKhauNongHo"
                                    aria-expanded="<?= !empty($loiMatKhau) ? 'true' : 'false' ?>"
                                    aria-controls="khungDoiMatKhauNongHo">
                                    <i class="bi bi-key me-1"></i>Đổi mật khẩu
                                </button>
                            </div>
                        </div>

                        <div class="collapse <?= !empty($loiMatKhau) ? 'show' : '' ?>" id="khungDoiMatKhauNongHo">
                            <div class="pt-3 mt-3 border-top">
                                <?php if (!empty($loiMatKhau)): ?>
                                    <div class="alert alert-danger py-2 px-3 rounded-3 small mb-3 text-center">
                                        <?= htmlspecialchars($loiMatKhau) ?>
                                    </div>
                                <?php endif; ?>

                                <form action="index.php?trang=nong_ho_ho_so&tab=thong_tin" method="POST">
                                    <?= the_csrf_input() ?>
                                    <input type="hidden" name="hanh_dong" value="doi_mat_khau">
                                    <div class="row g-2.5">
                                        <div class="col-12">
                                            <label for="mat_khau_cu" class="form-label small fw-bold text-dark mb-1">
                                                Mật khẩu hiện tại <span class="text-danger">*</span>
                                            </label>
                                            <div class="nh-pw-wrap">
                                                <input type="password" class="form-control nh-profile-field px-3 py-2" id="mat_khau_cu"
                                                    name="mat_khau_cu" placeholder="Nhập mật khẩu đang dùng" required>
                                                <button type="button" class="nh-pw-toggle" onclick="batTatMatKhauHoSo('mat_khau_cu', this)" aria-label="Hiện hoặc ẩn mật khẩu">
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
                                                    name="mat_khau_moi" minlength="8" placeholder="Từ 8 ký tự, có ký tự đặc biệt" required
                                                    oninput="kiemTraDoManhMatKhau(this.value); kiemTraKhopMatKhau();">
                                                <button type="button" class="nh-pw-toggle" onclick="batTatMatKhauHoSo('mat_khau_moi', this)" aria-label="Hiện hoặc ẩn mật khẩu">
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
                                                    name="xac_nhan_mat_khau" minlength="8" placeholder="Nhập lại mật khẩu mới" required
                                                    oninput="kiemTraKhopMatKhau();">
                                                <button type="button" class="nh-pw-toggle" onclick="batTatMatKhauHoSo('xac_nhan_mat_khau', this)" aria-label="Hiện hoặc ẩn mật khẩu">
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
                                    <div class="mt-3 d-flex justify-content-end">
                                        <button type="submit" class="btn btn-clean w-100 w-sm-auto px-4 py-2 fw-bold nh-profile-field">
                                            Cập Nhật Mật Khẩu
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Đoạn JS xử lý chuyển tab và chọn mốc thời gian -->
<script>
    (function () {
        function setupPill(containerId, pillSelector, itemSelector) {
            var container = document.getElementById(containerId);
            if (!container) return;
            var pill = container.querySelector(pillSelector);
            var activeItem = container.querySelector(itemSelector + '.active');
            if (!pill || !activeItem) return;

            function updatePosition() {
                var cRect = container.getBoundingClientRect();
                var aRect = activeItem.getBoundingClientRect();
                if (cRect.width === 0 || aRect.width === 0) return;
                var left = aRect.left - cRect.left;
                var width = aRect.width;
                pill.style.setProperty('--x', left + 'px');
                pill.style.setProperty('--w', width + 'px');
                pill.style.opacity = '1';
                container.setAttribute('data-ready', 'true');
            }

            updatePosition();
            requestAnimationFrame(updatePosition);
            window.addEventListener('load', updatePosition);
            window.addEventListener('resize', updatePosition);

            // Cho phép dùng phím mũi tên trái/phải để chuyển tab
            var items = Array.prototype.slice.call(container.querySelectorAll(itemSelector));
            items.forEach(function (item, idx) {
                item.addEventListener('keydown', function (e) {
                    if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                        e.preventDefault();
                        var next = items[(idx + 1) % items.length];
                        if (next) next.focus();
                    } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                        e.preventDefault();
                        var prev = items[(idx - 1 + items.length) % items.length];
                        if (prev) prev.focus();
                    }
                });
            });
        }

        setupPill('nhFarmerProfileNav', '.u039-pill', '.u039-tab');
        setupPill('nhFarmerTimeSeg', '.u047-knob', '.u047-opt');

        // Khởi tạo Custom Dropdown liên kết Tỉnh/TP -> Phường/Xã nếu ở Tab thông tin
        function khoiTaoTinhNongHo() {
            if (typeof khoiTaoDiaChiLienKet === 'function' && document.getElementById('tinh') && document.getElementById('phuong_xa')) {
                khoiTaoDiaChiLienKet({
                    tinhId: 'tinh',
                    phuongXaId: 'phuong_xa',
                    initialTinh: <?= json_encode($tinhHienTai ?? '') ?>,
                    initialPhuongXa: <?= json_encode($phuongXaHienTai ?? '') ?>
                });
            }
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', khoiTaoTinhNongHo);
        } else {
            khoiTaoTinhNongHo();
        }

        window.batTatMatKhauHoSo = function (inputId, btn) {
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
    })();
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>