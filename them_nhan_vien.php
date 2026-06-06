<?php
require_once 'includes/ket_noi_db.php';
require_once 'includes/xu_ly_logic.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = 'Vui lòng đăng nhập để thêm nhân sự mới.';
    header('Location: dang_nhap.php');
    exit;
}

// Tải danh sách phòng ban từ Database
$db_categories = [];
try {
    $stmt = $pdo->query("SELECT ma_phong_ban, ten_phong_ban FROM phong_ban");
    $db_categories = $stmt->fetchAll();
} catch (PDOException $e) {
    // error logging
}

require_once 'includes/dau_trang.php';
?>

<section class="py-5 bg-light mt-5" style="min-height: 90vh;">
    <div class="container px-lg-5 pt-4">
        
        <div class="mb-4">
            <a href="index.php" class="text-decoration-none text-muted fw-semibold hover-dark">
                <i class="fas fa-arrow-left me-2"></i> Quay lại trang chủ
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-12 col-lg-8 col-xl-7">
                <div class="card border-0 rounded-4 shadow-lg overflow-hidden" style="background: rgba(255, 255, 255, 0.9);">
                    
                    <div class="card-header bg-primary text-white text-center py-4 border-0 position-relative overflow-hidden" style="background: linear-gradient(135deg, var(--primary-color) 0%, #ff7675 100%) !important;">
                        <i class="fas fa-user-plus fa-3x mb-2 text-white"></i>
                        <h2 class="fw-bold mb-0">Thêm Nhân Sự Mới</h2>
                        <p class="mb-0 text-white-50 small mt-1">Quản lý và đồng hành cùng sự phát triển của doanh nghiệp</p>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <div id="alertContainer"></div>

                        <form id="addEmployeeForm" enctype="multipart/form-data">
                            
                            <!-- Thông tin cơ bản -->
                            <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom"><i class="fas fa-info-circle text-primary me-2"></i>Thông tin cơ bản</h5>
                            
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold text-dark">Mã nhân viên <span class="text-danger">*</span></label>
                                    <input type="text" name="ma_nhan_vien" class="form-control rounded-3" required placeholder="VD: NV001">
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold text-dark">Họ và tên <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control rounded-3" required placeholder="Nhập tên nhân viên">
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark">Phòng ban <span class="text-danger">*</span></label>
                                    <select name="category" class="form-select rounded-3" required>
                                        <option value="">-- Chọn phòng ban --</option>
                                        <?php foreach($db_categories as $cat): ?>
                                            <option value="<?= htmlspecialchars($cat['ma_phong_ban']) ?>"><?= htmlspecialchars($cat['ten_phong_ban']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark">Chức vụ <span class="text-danger">*</span></label>
                                    <input type="text" name="organization" class="form-control rounded-3" required placeholder="VD: Nhân viên / Trưởng phòng">
                                </div>
                            </div>

                            <!-- Thông tin liên hệ & Công việc -->
                            <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom mt-4"><i class="fas fa-briefcase text-primary me-2"></i>Chi tiết công việc</h5>

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-dark">Email liên hệ <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" name="organization_logo" class="form-control border-start-0 ps-0" required placeholder="email@congty.com">
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark">Lương cơ bản (VNĐ) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="text" id="goalInput" name="goal" class="form-control" required placeholder="10,000,000">
                                        <span class="input-group-text bg-light">VNĐ</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark">Số ngày phép <span class="text-danger">*</span></label>
                                    <input type="number" name="days_left" class="form-control" required min="0" value="12">
                                </div>
                            </div>

                            <!-- Phân loại & Hình ảnh -->
                            <div class="row g-4 mb-4 align-items-center">
                                <div class="col-md-6">
                                    <div class="form-check form-switch fs-5">
                                        <input class="form-check-input shadow-sm" type="checkbox" name="is_urgent" id="is_urgent" value="1">
                                        <label class="form-check-label ms-2 text-dark fs-6 mt-1" for="is_urgent">
                                            Đánh dấu <span class="badge bg-danger rounded-pill px-2">Nhân viên Xuất Sắc</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark">Ảnh đại diện</label>
                                    <input type="file" name="image" id="imageInput" class="form-control" accept="image/*">
                                </div>
                            </div>

                            <!-- Ảnh xem trước -->
                            <div class="mb-4 text-center d-none" id="imagePreviewContainer">
                                <p class="text-muted small mb-2">Xem trước ảnh:</p>
                                <div class="position-relative d-inline-block">
                                    <img id="imagePreview" src="" alt="Preview" class="rounded-circle object-fit-cover shadow-sm border border-3 border-white" width="120" height="120">
                                    <button type="button" class="btn btn-danger btn-sm rounded-circle position-absolute top-0 end-0 shadow" id="btnRemoveImage" style="transform: translate(25%, -25%);">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="d-grid mt-5">
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold shadow-sm" id="btnSubmit">
                                    <i class="fas fa-save me-2"></i> Lưu Nhân Sự Mới
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // Định dạng số tiền
    const goalInput = document.getElementById('goalInput');
    if (goalInput) {
        goalInput.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            if (value !== '') {
                this.value = new Intl.NumberFormat('vi-VN').format(value);
            }
        });
    }

    // Xem trước ảnh đại diện
    const imageInput = document.getElementById('imageInput');
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');
    const imagePreview = document.getElementById('imagePreview');
    const btnRemoveImage = document.getElementById('btnRemoveImage');

    if (imageInput) {
        imageInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreviewContainer.classList.remove('d-none');
                }
                reader.readAsDataURL(file);
            }
        });
    }

    if (btnRemoveImage) {
        btnRemoveImage.addEventListener('click', function(e) {
            e.preventDefault();
            imageInput.value = '';
            imagePreview.src = '';
            imagePreviewContainer.classList.add('d-none');
        });
    }

    // Xử lý Form Submit qua AJAX
    const form = document.getElementById('addEmployeeForm');
    const btnSubmit = document.getElementById('btnSubmit');

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Đang lưu...';

        const formData = new FormData(this);

        fetch('api/them_nhan_vien.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Thành công!',
                    html: data.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = 'index.php';
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi',
                    text: data.message
                });
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = '<i class="fas fa-save me-2"></i> Lưu Nhân Sự Mới';
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Lỗi',
                text: 'Không thể kết nối đến máy chủ.'
            });
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = '<i class="fas fa-save me-2"></i> Lưu Nhân Sự Mới';
        });
    });
});
</script>

<?php require_once 'includes/cuoi_trang.php'; ?>
