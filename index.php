<?php
require_once 'includes/ket_noi_db.php';
require_once 'includes/xu_ly_logic.php';

// Tải thống kê
$tong_nhan_vien = $pdo->query("SELECT COUNT(*) FROM nhan_vien")->fetchColumn();
$tong_phong_ban = $pdo->query("SELECT COUNT(*) FROM phong_ban")->fetchColumn();
$tong_chi_tra = $pdo->query("SELECT SUM(so_tien) FROM lich_su_luong_thuong")->fetchColumn() ?: 0;

// Lọc theo phòng ban
$category_filter = isset($_GET['category']) ? $_GET['category'] : 'all';
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

$sql = "SELECT nv.*, pb.ten_phong_ban FROM nhan_vien nv LEFT JOIN phong_ban pb ON nv.ma_phong_ban = pb.ma_phong_ban WHERE 1=1";
$params = [];

if ($category_filter !== 'all') {
    $sql .= " AND nv.ma_phong_ban = ?";
    $params[] = $category_filter;
}

if ($search_query !== '') {
    $sql .= " AND (nv.ho_ten LIKE ? OR nv.ma_nhan_vien LIKE ?)";
    $params[] = "%$search_query%";
    $params[] = "%$search_query%";
}

$sql .= " ORDER BY nv.id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$employees = $stmt->fetchAll();

require_once 'includes/dau_trang.php';
?>

<!-- ================================================================
    HERO SECTION
================================================================ -->
<section class="hero-section text-center position-relative overflow-hidden pt-5 mt-4" style="background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);">
    <div class="container position-relative z-1 py-5">
        <h1 class="display-4 fw-bolder text-dark mb-3 animate__animated animate__fadeInDown">
            <span class="text-primary">Staff</span>Flow
        </h1>
        <p class="lead text-muted mb-4 mx-auto animate__animated animate__fadeInUp animate__delay-1s" style="max-width: 600px;">
            Quản lý nhân sự hiện đại, tối ưu hoá quy trình chi trả lương thưởng và nâng cao hiệu suất làm việc của toàn bộ tổ chức.
        </p>
        
        <div class="row justify-content-center mt-5 mb-4 animate__animated animate__fadeInUp animate__delay-2s">
            <div class="col-6 col-md-3 mb-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 py-3 bg-white">
                    <h3 class="fw-bold text-primary mb-1"><?= number_format($tong_nhan_vien) ?></h3>
                    <span class="text-muted small text-uppercase fw-semibold">Nhân sự</span>
                </div>
            </div>
            <div class="col-6 col-md-3 mb-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 py-3 bg-white">
                    <h3 class="fw-bold text-success mb-1"><?= number_format($tong_phong_ban) ?></h3>
                    <span class="text-muted small text-uppercase fw-semibold">Phòng ban</span>
                </div>
            </div>
            <div class="col-12 col-md-4 mb-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 py-3 bg-white">
                    <h3 class="fw-bold text-warning mb-1"><?= formatVND($tong_chi_tra) ?></h3>
                    <span class="text-muted small text-uppercase fw-semibold">Tổng chi trả</span>
                </div>
            </div>
        </div>

        <form method="GET" action="index.php" class="d-flex justify-content-center mx-auto mb-4" style="max-width: 500px;">
            <div class="input-group shadow-sm rounded-pill overflow-hidden bg-white p-1 border">
                <span class="input-group-text bg-white border-0 text-muted ps-3"><i class="fas fa-search"></i></span>
                <input type="text" name="search" class="form-control border-0 shadow-none px-2" placeholder="Tìm kiếm theo tên hoặc mã..." value="<?= htmlspecialchars($search_query) ?>">
                <?php if ($category_filter !== 'all'): ?>
                    <input type="hidden" name="category" value="<?= htmlspecialchars($category_filter) ?>">
                <?php endif; ?>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-medium">Tìm</button>
            </div>
        </form>
    </div>
</section>

<!-- ================================================================
    DANH SÁCH NHÂN SỰ
================================================================ -->
<section class="py-5 bg-white">
    <div class="container pb-5">
        
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
            <h3 class="fw-bold mb-0 text-dark"><i class="fas fa-users text-primary me-2"></i> Danh sách nhân sự</h3>
            <?php if(isset($_SESSION['user_id'])): ?>
            <a href="them_nhan_vien.php" class="btn btn-primary rounded-pill px-3 shadow-sm fw-medium"><i class="fas fa-plus me-1"></i> Thêm Mới</a>
            <?php endif; ?>
        </div>

        <?php if (empty($employees)): ?>
            <div class="text-center py-5">
                <i class="fas fa-user-slash fa-4x text-muted mb-3 opacity-50"></i>
                <h4 class="text-muted fw-medium">Không tìm thấy nhân sự nào</h4>
                <p class="text-muted mb-0">Hãy thử tìm kiếm với từ khóa khác hoặc thêm nhân sự mới.</p>
            </div>
        <?php else: ?>
            <div class="row g-4 project-grid">
                <?php foreach($employees as $nv): ?>
                    <div class="col-12 col-md-6 col-xl-4 project-item">
                        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden position-relative">
                            
                            <?php if($nv['nhan_vien_xuat_sac']): ?>
                                <span class="badge bg-danger position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill shadow-sm"><i class="fas fa-star me-1"></i> Xuất sắc</span>
                            <?php endif; ?>

                            <div class="bg-light pt-4 pb-2 text-center border-bottom position-relative">
                                <img src="<?= htmlspecialchars($nv['anh_dai_dien']) ?>" alt="Avatar" class="rounded-circle object-fit-cover shadow-sm mb-3 border border-3 border-white bg-white" width="90" height="90">
                                <h5 class="fw-bold text-dark mb-1"><?= htmlspecialchars($nv['ho_ten']) ?></h5>
                                <p class="text-muted small mb-0"><i class="fas fa-id-badge text-primary me-1"></i><?= htmlspecialchars($nv['ma_nhan_vien']) ?></p>
                            </div>

                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-medium border border-primary-subtle"><i class="fas fa-building me-1"></i> <?= htmlspecialchars($nv['ten_phong_ban']) ?></span>
                                    <span class="text-muted small fw-medium"><i class="fas fa-briefcase me-1"></i> <?= htmlspecialchars($nv['chuc_vu']) ?></span>
                                </div>

                                <div class="row text-center bg-light rounded-3 py-3 mb-4 g-1">
                                    <div class="col-6 border-end">
                                        <p class="text-muted small mb-1">Lương Cơ Bản</p>
                                        <h6 class="fw-bold text-success mb-0"><?= formatVND($nv['luong_co_ban']) ?></h6>
                                    </div>
                                    <div class="col-6">
                                        <p class="text-muted small mb-1">Thưởng Nhận</p>
                                        <h6 class="fw-bold text-warning mb-0"><?= formatVND($nv['tong_luong_thuong_da_nhan']) ?></h6>
                                    </div>
                                </div>

                                <?php
                                    $kpi = ($nv['luong_co_ban'] > 0) ? min(100, round(($nv['tong_luong_thuong_da_nhan'] / $nv['luong_co_ban']) * 100)) : 0;
                                ?>
                                <div class="mb-2 d-flex justify-content-between align-items-center">
                                    <span class="text-muted small fw-semibold">Tiến độ KPI</span>
                                    <span class="fw-bold text-primary small"><?= $kpi ?>%</span>
                                </div>
                                <div class="progress rounded-pill bg-light mb-4" style="height: 8px;">
                                    <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated rounded-pill" role="progressbar" style="width: <?= $kpi ?>%;"></div>
                                </div>

                                <?php if(isset($_SESSION['user_id'])): ?>
                                    <div class="d-flex justify-content-between gap-2 border-top pt-3">
                                        <button class="btn btn-outline-success btn-sm flex-grow-1 fw-medium rounded-pill btn-chitra" data-id="<?= $nv['id'] ?>" data-ten="<?= htmlspecialchars($nv['ho_ten']) ?>"><i class="fas fa-money-bill-wave me-1"></i> Chi Trả</button>
                                        <a href="sua_nhan_vien.php?id=<?= $nv['id'] ?>" class="btn btn-outline-warning btn-sm fw-medium rounded-pill px-3"><i class="fas fa-edit"></i></a>
                                        <button class="btn btn-outline-danger btn-sm fw-medium rounded-pill px-3 btn-xoa" data-id="<?= $nv['id'] ?>" data-ten="<?= htmlspecialchars($nv['ho_ten']) ?>"><i class="fas fa-trash"></i></button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<!-- Modal Chi Trả Lương -->
<div class="modal fade" id="modalChiTra" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-success text-white border-0 p-4">
                <h5 class="modal-title fw-bold"><i class="fas fa-hand-holding-usd me-2"></i>Chi Trả Lương / Thưởng</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <form id="formChiTra" method="POST" action="index.php">
                    <input type="hidden" name="btnChiTra" value="1">
                    <input type="hidden" name="nhanVienId" id="chitra_id">
                    
                    <div class="mb-4 text-center">
                        <h6 class="text-muted mb-1">Nhân sự nhận:</h6>
                        <h4 class="fw-bold text-success mb-0" id="chitra_ten">...</h4>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Số tiền chi trả (VNĐ) <span class="text-danger">*</span></label>
                        <input type="text" name="soTienChiTra" id="chitra_sotien" class="form-control form-control-lg fw-bold text-success rounded-3" required placeholder="0">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Lý do / Ghi chú</label>
                        <textarea name="ghiChuChiTra" class="form-control rounded-3" rows="3" placeholder="VD: Thưởng dự án tháng 5"></textarea>
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" name="anDanh" id="chitra_andanh" value="1">
                        <label class="form-check-label ms-2 text-muted" for="chitra_andanh">Ẩn danh người chi trả (Ghi nhận tự động)</label>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg rounded-pill fw-bold shadow-sm"><i class="fas fa-check-circle me-2"></i>Xác nhận Chi Trả</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // Format input số tiền chi trả
    const chiTraInput = document.getElementById('chitra_sotien');
    if (chiTraInput) {
        chiTraInput.addEventListener('input', function() {
            let val = this.value.replace(/\D/g, '');
            if (val) this.value = new Intl.NumberFormat('vi-VN').format(val);
        });
    }

    // Modal chi trả
    const chiTraBtns = document.querySelectorAll('.btn-chitra');
    chiTraBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('chitra_id').value = this.getAttribute('data-id');
            document.getElementById('chitra_ten').innerText = this.getAttribute('data-ten');
            document.getElementById('chitra_sotien').value = '';
            new bootstrap.Modal(document.getElementById('modalChiTra')).show();
        });
    });

    // Xóa nhân viên
    const deleteBtns = document.querySelectorAll('.btn-xoa');
    deleteBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const ten = this.getAttribute('data-ten');
            
            Swal.fire({
                title: 'Xóa nhân sự?',
                html: `Bạn có chắc chắn muốn xóa nhân sự <b>${ten}</b> không? Mọi dữ liệu sẽ không thể khôi phục!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-trash me-1"></i> Xóa ngay',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Đang xóa...',
                        didOpen: () => { Swal.showLoading(); }
                    });
                    
                    fetch('api/xoa_nhan_vien.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: 'id=' + id
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Thành công!', data.message, 'success').then(() => location.reload());
                        } else {
                            Swal.fire('Lỗi', data.message, 'error');
                        }
                    })
                    .catch(() => Swal.fire('Lỗi', 'Không thể kết nối máy chủ.', 'error'));
                }
            });
        });
    });

    // Hiển thị alert nếu có (từ logic PHP cũ)
    <?php if(isset($alertMessage) && $alertMessage != ''): ?>
    Swal.fire({
        icon: '<?= $alertType ?>' === 'danger' ? 'error' : 'success',
        title: '<?= $alertType ?>' === 'danger' ? 'Lỗi' : 'Thành công',
        text: '<?= $alertMessage ?>',
        timer: 3000,
        showConfirmButton: false
    });
    <?php endif; ?>
});
</script>

<?php require_once 'includes/cuoi_trang.php'; ?>
