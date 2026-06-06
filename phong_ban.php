<?php // === Khởi tạo và lọc chiến dịch theo Danh mục ===
require_once 'includes/xu_ly_logic.php'; 
$cat_id = isset($_GET['id']) ? $_GET['id'] : 'all';
if (!array_key_exists($cat_id, $phong_ban)) {    $cat_id = 'all';}
$cat_name = $phong_ban[$cat_id];$danh_sach_loc = [];
if ($cat_id === 'all') {    $danh_sach_loc = $danh_sach_nhan_vien;} else {    foreach ($danh_sach_nhan_vien as $camp) {        if ($camp['ma_phong_ban'] === $cat_id) {            $danh_sach_loc[] = $camp;        }    }}
// Lọc thêm theo từ khóa tìm kiếm nếu có
$search = isset($_GET['search']) ? trim($_GET['search']) : '';if ($search !== '') {    $temp_list = [];    foreach ($danh_sach_loc as $camp) {        if (mb_stripos($camp['ma_nhan_vien'], $search) !== false ||            mb_stripos($camp['ho_ten'], $search) !== false ||            mb_stripos($camp['chuc_vu'], $search) !== false) {            $temp_list[] = $camp;        }    }    $danh_sach_loc = $temp_list;}
// === Giao diện danh sách dự án ===
require_once 'includes/dau_trang.php'; ?>
    <section class="py-5 bg-light mt-5">        <div class="container-fluid px-lg-5 pt-4">
            <!-- Breadcrumb điều hướng -->            <nav aria-label="breadcrumb" class="mb-4">                <ol class="breadcrumb">                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-primary">Trang chủ</a></li>                    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($cat_name) ?></li>                </ol>

if ($cat_id === 'all') {
    $danh_sach_loc = $danh_sach_nhan_vien;
} else {
    foreach ($danh_sach_nhan_vien as $camp) {
        if ($camp['ma_phong_ban'] === $cat_id) {
            $danh_sach_loc[] = $camp;
        }
    }
}

// Lọc thêm theo từ khóa tìm kiếm nếu có
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if ($search !== '') {
    $temp_list = [];
                        <!-- 2. Thông tin Admin chi trả -->                        <div class="mb-4">                            <label class="form-label fw-semibold">2. Tên Admin thực hiện</label>                            <input type="text" class="form-control mb-2 shadow-none bg-light" name="tenAdmin" id="donorName" placeholder="Tên Admin" value="<?= isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : '' ?>">                            <div class="form-check mt-2">                                <input class="form-check-input shadow-none" type="checkbox" name="chiTraTuDong" id="isAnonymous">                                <label class="form-check-label text-muted small" for="isAnonymous">Chi trả tự động qua hệ thống (Ẩn danh)</label>                            </div>                        </div>
                        <!-- 3. Ghi chú chi trả -->                        <div class="mb-4">                            <label class="form-label fw-semibold">3. Ghi chú chi trả / Lý do chi thưởng</label>                            <textarea class="form-control shadow-none bg-light" name="ghiChuChiTra" rows="2" placeholder="Lý do chi thưởng, phụ cấp hoặc ghi chú trả lương..."></textarea>                        </div>
                        <!-- Nút xác nhận chi trả -->                        <button type="submit" name="btnChiTra" class="btn btn-primary w-100 py-3 rounded-pill fw-bold btn-submit-donate">                            <i class="fas fa-lock me-2"></i> Xác Nhận Chi Trả                        </button>                        <p class="text-center text-muted mt-3 mb-0 small"><i class="fas fa-shield-alt me-1"></i> Giao dịch bảo mật nội bộ</p>                    </form>                </div>            </div>        </div>    </div>
<?php require_once 'includes/cuoi_trang.php'; ?>




















































































































































































                            </div>
                        </div>

                        <!-- 3. Ghi chú chi trả -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">3. Ghi chú chi trả / Lý do chi thưởng</label>
                            <textarea class="form-control shadow-none bg-light" name="ghiChuChiTra" rows="2" placeholder="Lý do chi thưởng, phụ cấp hoặc ghi chú trả lương..."></textarea>
                        </div>

                        <!-- Nút xác nhận chi trả -->
                        <button type="submit" name="btnChiTra" class="btn btn-primary w-100 py-3 rounded-pill fw-bold btn-submit-donate">
                            <i class="fas fa-lock me-2"></i> Xác Nhận Chi Trả
                        </button>
                        <p class="text-center text-muted mt-3 mb-0 small"><i class="fas fa-shield-alt me-1"></i> Giao dịch bảo mật nội bộ</p>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php
require_once 'includes/cuoi_trang.php';
?>
