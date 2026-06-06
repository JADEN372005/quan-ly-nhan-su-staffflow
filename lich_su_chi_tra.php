<?php
// === Khởi tạo và kiểm tra đăng nhập ===
require_once 'includes/ket_noi_db.php';
require_once 'includes/xu_ly_logic.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: dang_nhap.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$donations = [];
$total_amount = 0;

// === Tải lịch sử chi trả từ CSDL (JOIN) ===
try {
    $stmt = $pdo->prepare("
        SELECT d.*, nv.ho_ten, nv.anh_dai_dien
        FROM lich_su_luong_thuong d
        JOIN nhan_vien nv ON d.nhan_vien_id = nv.id
        WHERE d.admin_id = ?
        ORDER BY d.ngay_giao_dich DESC
    ");
    $stmt->execute([$user_id]);
    $donations = $stmt->fetchAll();

    foreach ($donations as $d) {
        $total_amount += $d['so_tien'];
    }
} catch (PDOException $e) {
    // Log error
}

require_once 'includes/dau_trang.php';
?>

<!-- ================================================================
    LỊCH SỬ CHI TRẢ (TRANSACTION HISTORY)
================================================================ -->
<section class="py-5 bg-light" style="min-height: 80vh;">
    <div class="container mt-5 pt-4">
        
        <div class="d-flex justify-content-between align-items-end mb-4 border-bottom pb-3">
            <div>
                <h2 class="fw-bold text-dark mb-1"><i class="fas fa-history text-warning me-2"></i> Lịch sử chi trả</h2>
                <p class="text-muted mb-0">Theo dõi các giao dịch lương thưởng đã duyệt bởi bạn</p>
            </div>
            <div class="text-end">
                <span class="text-muted small d-block">Tổng tiền đã xuất quỹ</span>
                <span class="fs-3 fw-bold text-success"><?= formatVND($total_amount) ?></span>
            </div>
        </div>

        <?php if (empty($donations)): ?>
            <div class="text-center py-5">
                <div class="display-1 text-muted mb-3 opacity-25"><i class="fas fa-box-open"></i></div>
                <h4 class="text-muted fw-medium">Chưa có dữ liệu giao dịch</h4>
                <p class="text-muted mb-4">Bạn chưa thực hiện bất kỳ giao dịch trả lương hoặc thưởng nào.</p>
                <a href="index.php" class="btn btn-primary rounded-pill px-4"><i class="fas fa-arrow-left me-2"></i> Trở về Dashboard</a>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 px-4 text-muted fw-semibold">Thời gian</th>
                                <th class="py-3 px-4 text-muted fw-semibold">Nhân sự nhận</th>
                                <th class="py-3 px-4 text-muted fw-semibold">Số tiền</th>
                                <th class="py-3 px-4 text-muted fw-semibold">Lý do / Ghi chú</th>
                                <th class="py-3 px-4 text-muted fw-semibold">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($donations as $d): ?>
                            <tr>
                                <!-- Thời gian -->
                                <td class="py-3 px-4">
                                    <span class="fw-medium text-dark d-block"><?= date('d/m/Y', strtotime($d['ngay_giao_dich'])) ?></span>
                                    <span class="text-muted small"><i class="far fa-clock me-1"></i><?= date('H:i', strtotime($d['ngay_giao_dich'])) ?></span>
                                </td>

                                <!-- Nhân sự nhận -->
                                <td class="py-3 px-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="<?= htmlspecialchars($d['anh_dai_dien']) ?>" alt="Avatar" class="rounded-circle object-fit-cover shadow-sm" width="45" height="45">
                                        <span class="fw-bold text-dark"><?= htmlspecialchars($d['ho_ten']) ?></span>
                                    </div>
                                </td>

                                <!-- Số tiền -->
                                <td class="py-3 px-4">
                                    <span class="fw-bold text-success fs-5"><?= formatVND($d['so_tien']) ?></span>
                                </td>

                                <!-- Lý do / Ghi chú -->
                                <td class="py-3 px-4">
                                    <span class="text-muted text-wrap" style="max-width: 250px; display: inline-block;">
                                        <?= !empty($d['ghi_chu']) ? htmlspecialchars($d['ghi_chu']) : '<em class="opacity-50">Không có ghi chú</em>' ?>
                                    </span>
                                </td>

                                <!-- Trạng thái / Hình thức -->
                                <td class="py-3 px-4">
                                    <?php if($d['chi_tra_tu_dong']): ?>
                                        <span class="badge bg-secondary rounded-pill px-3 py-2 fw-normal"><i class="fas fa-robot me-1"></i> Tự động</span>
                                    <?php else: ?>
                                        <span class="badge bg-success rounded-pill px-3 py-2 fw-normal"><i class="fas fa-user-check me-1"></i> Admin duyệt</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php
require_once 'includes/cuoi_trang.php';
?>
