<?php
// views/nong_ho/san_pham.php
// Quản lý danh sách nông sản của Nông Hộ - Tối ưu hiển thị đa thiết bị (Mobile, Tablet, Desktop)
$dsSanPham = $dsSanPham ?? [];

require_once __DIR__ . '/../layouts/header.php';
$nguoiDung = nguoi_dung_hien_tai();
$soDangBan = 0;
$soHetHang = 0;
$soDangAn = 0;
foreach ($dsSanPham as $spItem) {
    $ttCheck = dinh_dang_tinh_trang_sp($spItem['tinh_trang'] ?? null, $spItem['ngay_thu_hoach'] ?? null, $spItem['san_luong']);
    $spHetHang = (($ttCheck['tinh_trang_hien_tai'] ?? '') === 'het_hang');
    if ($spItem['an'] == 1) {
        $soDangAn++;
    } elseif ($spHetHang) {
        $soHetHang++;
    } else {
        $soDangBan++;
    }
}
?>

<div class="container-fluid px-2 px-sm-3 px-lg-4 py-3">
    <!-- 1. TIÊU ĐỀ & NÚT THÊM MỚI (ĐỒNG BỘ 1 HÀNG TRỰC QUAN TRÊN CẢ MOBILE & DESKTOP) -->
    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2 min-w-0">
            <h1 class="h4 nh-page-title mb-0 text-truncate" style="font-size: calc(1.05rem + 0.35vw);">
                Nông Sản Của Bạn
            </h1>
            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill fw-semibold px-2 py-0.5 fs-7">
                <?= count($dsSanPham) ?>
            </span>
        </div>
        <div>
            <?php if (($nguoiDung['trang_thai'] ?? '') === 'cho_duyet'): ?>
                <button type="button" class="btn btn-secondary disabled rounded-pill px-3 py-1.5 fw-semibold small text-nowrap"
                    title="Đang chờ duyệt tài khoản">
                    Chờ duyệt
                </button>
            <?php else: ?>
                <a href="index.php?trang=nong_ho_form_san_pham"
                    class="btn btn-clean px-3 py-1.5 fw-bold rounded-pill shadow-sm d-inline-flex align-items-center gap-1.5 text-nowrap"
                    style="font-size: 0.88rem;">
                    <span>Đăng Bán</span>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (empty($dsSanPham)): ?>
        <div class="bg-white rounded-4 border shadow-sm py-4 px-3 text-center my-4">
            <div class="fw-bold text-dark fs-6 mb-1">Vườn của bạn chưa có nông sản nào</div>
            <p class="text-muted small mb-3" style="max-width: 460px; margin: 0 auto;">
                Hãy đăng bán các mặt hàng đang có trong vườn để các thương lái, vựa thu mua và nhà phân phối có thể liên hệ
                đặt hàng.
            </p>
        </div>
    <?php else: ?>

        <!-- 2. BỘ CÔNG CỤ ĐIỀU HƯỚNG: SEGMENTED TABS LỌC + TÌM KIẾM + CHUYỂN CHẾ ĐỘ XEM -->
        <div class="nh-sp-toolbar rounded-4 border shadow-sm p-2 p-sm-2.5 mb-3.5">
            <div class="row g-2 align-items-center">
                <!-- Thanh lọc sản phẩm theo trạng thái (Tất cả, Đang bán, Tạm hết hàng, Đang ẩn) -->
                <div class="col-12 col-md-auto">
                    <div class="nh-sp-filter-track" id="filterStatusGroup">
                        <button type="button" class="nh-filter-btn active"
                            data-filter="tat_ca" onclick="locTheoTrangThai('tat_ca')">
                            <span>Tất cả</span>
                            <span class="nh-filter-num"><?= count($dsSanPham) ?></span>
                        </button>
                        <button type="button" class="nh-filter-btn"
                            data-filter="dang_ban" onclick="locTheoTrangThai('dang_ban')">
                            <span>Đang bán</span>
                            <span class="nh-filter-num"><?= $soDangBan ?></span>
                        </button>
                        <button type="button" class="nh-filter-btn"
                            data-filter="het_hang" onclick="locTheoTrangThai('het_hang')">
                            <span>Tạm hết hàng</span>
                            <span class="nh-filter-num"><?= $soHetHang ?></span>
                        </button>
                        <button type="button" class="nh-filter-btn"
                            data-filter="dang_an" onclick="locTheoTrangThai('dang_an')">
                            <span>Đang ẩn</span>
                            <span class="nh-filter-num"><?= $soDangAn ?></span>
                        </button>
                    </div>
                </div>

                <!-- Ô TÌM KIẾM -->
                <div class="col-12 col-md d-flex align-items-center justify-content-md-end">
                    <div class="position-relative flex-grow-1 nh-search-input-group">
                        <input type="text" id="nhInputTimKiem"
                            class="form-control form-control-sm bg-light pe-3"
                            style="padding-left: 16px; border-radius: 15px;"
                            placeholder="Tìm tên nông sản, danh mục..." oninput="xuLyTimKiem()">
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. GIAO DIỆN CHÍNH: LƯỚI THẺ RESPONSIVE HIỂN THỊ ĐẸP TRÊN MỌI THIẾT BỊ -->
        <!-- Mobile (<576px): 1 cột | Tablet (576px-991px): 2 cột | Desktop (992px-1399px): 3 cột | Màn hình lớn (>=1400px): 4 cột -->
        <div id="nhSanPhamGrid" class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xxl-4 g-3 g-md-3.5 mb-4">
            <?php foreach ($dsSanPham as $sp):
                $anhHienThi = duong_dan_anh_sp($sp['anh'] ?? '');
                $khoTM = tach_kho_thong_minh($sp['san_luong'], $sp['don_vi_san_luong']);
                $dsCnItem = dinh_dang_chung_nhan($sp['chung_nhan'] ?? '');
                $laDangAn = ($sp['an'] == 1);
                $ttNongHo = dinh_dang_tinh_trang_sp($sp['tinh_trang'] ?? null, $sp['ngay_thu_hoach'] ?? null, $sp['san_luong']);
                $laHetHang = (($ttNongHo['tinh_trang_hien_tai'] ?? '') === 'het_hang');
                $trangThaiFilter = $laDangAn ? 'dang_an' : ($laHetHang ? 'het_hang' : 'dang_ban');
                $tuKhoaSearch = mb_strtolower($sp['ten'] . ' ' . $sp['ten_danh_muc'] . ' sp-' . $sp['ma_san_pham'] . ' ' . ($sp['chung_nhan'] ?? ''));
                ?>
                <div class="col nh-item-san-pham" data-sp-id="<?= (int) $sp['ma_san_pham'] ?>"
                    data-trangthai="<?= $trangThaiFilter ?>"
                    data-het-hang="<?= $laHetHang ? '1' : '0' ?>"
                    data-search="<?= htmlspecialchars($tuKhoaSearch) ?>">
                    <div
                        class="card nh-sp-card h-100 rounded-4 overflow-hidden position-relative <?= $laDangAn ? 'nh-sp-card-hidden' : '' ?>">
                        <!-- BỐ CỤC THẺ: MOBILE DẠNG NGANG GỌN GÀNG, DESKTOP DẠNG DỌC CHUẨN GRID -->
                        <div class="nh-sp-card-main-wrap">
                            <!-- KHU VỰC ẢNH VÀ TEM TRẠNG THÁI NỔI BẬT -->
                            <div class="nh-sp-card-img-wrap position-relative">
                                <a href="index.php?trang=chi_tiet&id=<?= $sp['ma_san_pham'] ?>"
                                    class="d-block w-100 h-100 text-decoration-none">
                                    <img src="<?= $anhHienThi ?>" alt="<?= htmlspecialchars($sp['ten']) ?>" class="nh-sp-card-img"
                                        loading="lazy" onerror="this.src='assets/images/nong_san_mac_dinh.svg'">
                                </a>

                                <!-- TEM TRẠNG THÁI BÁN (GÓC TRÊN TRÁI) -->
                                <div class="nh-sp-badge-status-wrap">
                                    <?php if ($laDangAn): ?>
                                        <span class="badge bg-secondary bg-opacity-95 text-white rounded-pill px-2 py-1 shadow-sm fw-bold nh-sp-status-badge">
                                            Đang ẩn
                                        </span>
                                    <?php elseif ($laHetHang): ?>
                                        <span class="badge bg-danger bg-opacity-95 text-white rounded-pill px-2 py-1 shadow-sm fw-bold nh-sp-status-badge">
                                            Hết hàng
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-success bg-opacity-95 text-white rounded-pill px-2 py-1 shadow-sm fw-bold nh-sp-status-badge">
                                            Đang bán
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <!-- TEM TÌNH TRẠNG KHO / MÙA VỤ (GÓC TRÊN PHẢI TRÊN DESKTOP) -->
                                <?php if (!$laHetHang || $laDangAn): ?>
                                    <div class="nh-sp-badge-crop-wrap">
                                        <span class="badge bg-white text-<?= $ttNongHo['mau'] ?> border border-<?= $ttNongHo['mau'] ?>-subtle rounded-pill px-2 py-1 shadow-sm fw-bold">
                                            <?= htmlspecialchars($ttNongHo['nhan']) ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- PHẦN NỘI DUNG CHI TIẾT -->
                            <div class="nh-sp-card-body d-flex flex-column flex-grow-1">
                                <!-- DANH MỤC & CHỨNG NHẬN -->
                                <div class="d-flex align-items-center gap-1.5 flex-wrap mb-1.5 nh-sp-meta-tags">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-0.5 fw-bold nh-sp-tag-cat">
                                        <?= htmlspecialchars($sp['ten_danh_muc']) ?>
                                    </span>
                                    <?php if (!empty($dsCnItem)): ?>
                                        <?php foreach ($dsCnItem as $cn): ?>
                                            <span class="badge <?= $cn['badge_class'] ?> rounded-pill px-2 py-0.5 fw-bold nh-sp-tag-cert">
                                                <?= htmlspecialchars($cn['ten']) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>

                                <!-- TÊN NÔNG SẢN -->
                                <h2 class="h6 fw-bold text-dark nh-sp-card-title mb-1.5" title="<?= htmlspecialchars($sp['ten']) ?>">
                                    <a href="index.php?trang=chi_tiet&id=<?= $sp['ma_san_pham'] ?>"
                                        class="text-dark text-decoration-none">
                                        <?= htmlspecialchars($sp['ten']) ?>
                                    </a>
                                </h2>

                                <!-- HỘP THÔNG SỐ: KHO SẴN CÓ VÀ GIÁ BÁN NIÊM YẾT -->
                                <div class="nh-sp-stats-box rounded-3 mb-2 mt-auto">
                                    <div class="row g-2 align-items-center text-center">
                                        <div class="col-6 border-end nh-sp-stat-item">
                                            <span class="text-muted d-block nh-sp-stat-label">Hiện có</span>
                                            <div class="text-dark fw-bold text-truncate nh-sp-stat-val">
                                                <span class="nh-stat-num text-dark"><?= $khoTM['so_luong'] ?></span>
                                                <span class="nh-stat-unit text-muted"><?= htmlspecialchars($khoTM['don_vi']) ?></span>
                                            </div>
                                        </div>
                                        <div class="col-6 nh-sp-stat-item">
                                            <span class="text-muted d-block nh-sp-stat-label">Giá bán</span>
                                            <div class="text-truncate nh-sp-stat-val">
                                                <?php if ($sp['gia'] !== null && $sp['gia'] > 0): ?>
                                                    <span class="nh-stat-num text-success"><?= dinh_dang_tien($sp['gia']) ?></span>
                                                    <span class="nh-stat-unit text-muted">/<?= htmlspecialchars($sp['don_vi_gia']) ?></span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning bg-opacity-25 text-dark border border-warning px-2 py-0.5 rounded-pill fw-bold small nh-card-quote">Báo giá</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CÁC NÚT THAO TÁC (CHỈNH SỬA, ẨN/HIỆN, XEM TRANG) -->
                        <div class="nh-sp-card-actions d-flex align-items-center gap-2 pt-2 border-top">
                            <!-- NÚT SỬA NÔNG SẢN -->
                            <a href="index.php?trang=nong_ho_form_san_pham&id=<?= $sp['ma_san_pham'] ?>"
                                class="btn btn-clean btn-sm flex-grow-1 py-1.5 px-2.5 fw-bold rounded-pill shadow-sm d-inline-flex align-items-center justify-content-center"
                                title="Chỉnh sửa nông sản">
                                <span>Sửa</span>
                            </a>

                            <!-- NÚT TẠM ẨN / HIỆN LẠI -->
                            <?php if ($laDangAn): ?>
                                <button type="button"
                                    class="btn btn-outline-success btn-sm px-3 py-1.5 fw-bold rounded-pill d-inline-flex align-items-center justify-content-center text-nowrap nh-btn-an-hien"
                                    data-ten="<?= htmlspecialchars($sp['ten']) ?>"
                                    title="Hiển thị nông sản trở lại sàn"
                                    onclick="xacNhanAnHien(<?= $sp['ma_san_pham'] ?>, 0, this.getAttribute('data-ten'))">
                                    <span>Hiện</span>
                                </button>
                            <?php else: ?>
                                <button type="button"
                                    class="btn btn-outline-secondary btn-sm px-3 py-1.5 fw-bold rounded-pill d-inline-flex align-items-center justify-content-center text-nowrap nh-btn-an-hien"
                                    data-ten="<?= htmlspecialchars($sp['ten']) ?>"
                                    title="Tạm ẩn khỏi sàn công khai"
                                    onclick="xacNhanAnHien(<?= $sp['ma_san_pham'] ?>, 1, this.getAttribute('data-ten'))">
                                    <span>Ẩn</span>
                                </button>
                            <?php endif; ?>

                            <!-- XEM TRÊN SÀN CÔNG KHAI -->
                            <a href="index.php?trang=chi_tiet&id=<?= $sp['ma_san_pham'] ?>"
                                class="btn btn-light border btn-sm px-2.5 py-1.5 rounded-pill text-muted fw-bold d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                title="Xem bài đăng trên sàn">
                                <span>Xem</span>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- 4. KHUNG BÁO KHÔNG CÓ KẾT QUẢ KHI TÌM KIẾM HOẶC LỌC -->
        <div id="nhKhongTimThay" class="bg-white rounded-4 border shadow-sm py-4 px-3 text-center my-4 d-none">
            <div class="fw-bold text-dark fs-6 mb-1">Không tìm thấy nông sản phù hợp</div>
            <p class="text-muted small mb-3">Vui lòng thử từ khóa khác hoặc xóa bộ lọc để xem lại tất cả mặt hàng.</p>
            <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3 py-1.5 fw-bold"
                onclick="datLaiBoLoc()">
                Xem Tất Cả Nông Sản
            </button>
        </div>

    <?php endif; ?>
</div>

<script>
    // Biến trạng thái bộ lọc client-side
    let boLocHienTai = 'tat_ca';

    // Lọc nhanh theo trạng thái: Tất cả / Đang bán / Đang ẩn
    function locTheoTrangThai(trangThai) {
        boLocHienTai = trangThai;

        // Cập nhật giao diện nút tab lọc
        const buttons = document.querySelectorAll('#filterStatusGroup .nh-filter-btn');
        buttons.forEach(btn => {
            if (btn.getAttribute('data-filter') === trangThai) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });

        apDungBoLocVaTimKiem();
    }

    // Tìm kiếm tức thì theo từ khóa
    function xuLyTimKiem() {
        apDungBoLocVaTimKiem();
    }

    // Áp dụng đồng thời bộ lọc trạng thái và từ khóa tìm kiếm
    function apDungBoLocVaTimKiem() {
        const inputSearch = document.getElementById('nhInputTimKiem');
        const tuKhoa = inputSearch ? inputSearch.value.trim().toLowerCase() : '';
        const items = document.querySelectorAll('.nh-item-san-pham');
        const khongTimThay = document.getElementById('nhKhongTimThay');

        let soHienThiGrid = 0;

        items.forEach(item => {
            const itemTrangThai = item.getAttribute('data-trangthai') || '';
            const itemSearch = item.getAttribute('data-search') || '';

            // Kiểm tra khớp trạng thái
            const khopTrangThai = (boLocHienTai === 'tat_ca' || boLocHienTai === itemTrangThai);
            // Kiểm tra khớp từ khóa
            const khopTuKhoa = (tuKhoa === '' || itemSearch.includes(tuKhoa));

            if (khopTrangThai && khopTuKhoa) {
                item.classList.remove('d-none');
                soHienThiGrid++;
            } else {
                item.classList.add('d-none');
            }
        });

        if (khongTimThay) {
            if (soHienThiGrid === 0 && items.length > 0) {
                khongTimThay.classList.remove('d-none');
            } else {
                khongTimThay.classList.add('d-none');
            }
        }
    }

    // Đặt lại bộ lọc và tìm kiếm
    function datLaiBoLoc() {
        const inputSearch = document.getElementById('nhInputTimKiem');
        if (inputSearch) inputSearch.value = '';
        locTheoTrangThai('tat_ca');
    }

    // Hỏi xác nhận rồi ẩn hoặc hiện lại nông sản bằng AJAX
    function xacNhanAnHien(maSanPham, trangThaiAn, tenSanPham) {
        const hanhDong = trangThaiAn === 1 ? 'tạm ẩn khỏi sàn công khai' : 'cho phép hiển thị trở lại sàn';
        const nutNhan = trangThaiAn === 1 ? 'Ẩn Nông Sản' : 'Hiện Trở Lại';
        const mauNut = trangThaiAn === 1 ? 'btn-warning' : 'btn-success';

        moModalXacNhan(
            'Thay Đổi Hiển Thị',
            `Bạn có chắc chắn muốn <strong>${hanhDong}</strong> đối với nông sản <strong>${tenSanPham}</strong>?`,
            function () {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const formData = new FormData();
                formData.append('id', maSanPham);
                formData.append('an', trangThaiAn);
                formData.append('ajax', '1');
                formData.append('csrf_token', token);

                fetch('index.php?trang=nong_ho_an_hien', {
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
                            hienThiToast('error', 'Lỗi', (data && data.message) || 'Không thể cập nhật trạng thái.');
                        }
                        return;
                    }

                    const item = document.querySelector('.nh-item-san-pham[data-sp-id="' + maSanPham + '"]');
                    if (item) {
                        const laAn = (trangThaiAn === 1);
                        const laHetHang = item.getAttribute('data-het-hang') === '1';
                        item.setAttribute('data-trangthai', laAn ? 'dang_an' : (laHetHang ? 'het_hang' : 'dang_ban'));
                        const card = item.querySelector('.nh-sp-card');
                        if (card) card.classList.toggle('nh-sp-card-hidden', laAn);

                        const badge = item.querySelector('.nh-sp-status-badge');
                        if (badge) {
                            const badgeClass = laAn ? 'bg-secondary' : (laHetHang ? 'bg-danger' : 'bg-success');
                            badge.className = 'badge ' + badgeClass + ' bg-opacity-95 text-white rounded-pill px-2 py-1 shadow-sm fw-bold nh-sp-status-badge';
                            badge.textContent = laAn ? 'Đang ẩn' : (laHetHang ? 'Hết hàng' : 'Đang bán');
                        }

                        const btn = item.querySelector('.nh-btn-an-hien');
                        if (btn) {
                            btn.className = 'btn ' + (laAn ? 'btn-outline-success' : 'btn-outline-secondary') + ' btn-sm px-3 py-1.5 fw-bold rounded-pill d-inline-flex align-items-center justify-content-center text-nowrap nh-btn-an-hien';
                            btn.title = laAn ? 'Hiển thị nông sản trở lại sàn' : 'Tạm ẩn khỏi sàn công khai';
                            btn.setAttribute('onclick', 'xacNhanAnHien(' + maSanPham + ', ' + (laAn ? 0 : 1) + ', this.getAttribute(\'data-ten\'))');
                            const span = btn.querySelector('span');
                            if (span) span.textContent = laAn ? 'Hiện' : 'Ẩn';
                        }
                    }

                    // Cập nhật lại số lượng trên các tab lọc
                    const allItems = document.querySelectorAll('.nh-item-san-pham');
                    let demBan = 0, demHet = 0, demAn = 0;
                    allItems.forEach(function (el) {
                        const tt = el.getAttribute('data-trangthai');
                        if (tt === 'dang_an') demAn++;
                        else if (tt === 'het_hang') demHet++;
                        else demBan++;
                    });
                    const numBan = document.querySelector('#filterStatusGroup [data-filter="dang_ban"] .nh-filter-num');
                    const numHet = document.querySelector('#filterStatusGroup [data-filter="het_hang"] .nh-filter-num');
                    const numAn = document.querySelector('#filterStatusGroup [data-filter="dang_an"] .nh-filter-num');
                    if (numBan) numBan.textContent = demBan;
                    if (numHet) numHet.textContent = demHet;
                    if (numAn) numAn.textContent = demAn;

                    apDungBoLocVaTimKiem();

                    if (typeof hienThiToast === 'function') {
                        hienThiToast('info', 'Trạng thái hiển thị', data.message);
                    }
                })
                .catch(function () {
                    if (typeof hienThiToast === 'function') {
                        hienThiToast('error', 'Lỗi kết nối', 'Không thể kết nối đến máy chủ. Vui lòng thử lại.');
                    }
                });
            },
            nutNhan,
            mauNut
        );
    }
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>