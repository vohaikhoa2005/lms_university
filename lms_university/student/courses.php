<?php
// Trang danh sách khóa học của sinh viên
include_once '../includes/student_navbar.php';
require_once '../config/database.php';

// Kết nối database
$db = new Database();
$conn = $db->getConnection();

// Lấy danh sách khóa học kèm thông tin giảng viên
$sql = "SELECT c.*, u.first_name, u.last_name FROM courses c JOIN users u ON c.instructor_id = u.id WHERE c.status = 'active' ORDER BY c.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<link href="../assets/css/dashboard.css" rel="stylesheet">
<style>
.card-img-top.course-img-full {
    height: 180px;
    width: 100%;
    object-fit: contain;
    background: #f8f9fa;
    border-radius: 0.5rem 0.5rem 0 0;
    padding: 8px;
}
</style>
<div class="container-fluid">
	<div class="row">
		<?php include_once '../includes/student_sidebar.php'; ?>
		<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
			<h2 class="mb-4"><i class="fas fa-book"></i> All Courses</h2>
			<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-4">
			<?php if (!empty($courses)):
			foreach ($courses as $index => $course): ?>
			<div class="col d-flex">
			<div class="card flex-fill shadow-sm h-100 w-100" style="min-width:240px;max-width:100%;">
			<img src="<?php echo !empty($course['image_path']) ? '../' . $course['image_path'] : 'https://cdn.pixabay.com/photo/2017/01/31/13/14/online-2025987_1280.png'; ?>" class="card-img-top bg-white" alt="Course Image" style="height:160px;width:100%;object-fit:contain;border-radius:0.7rem 0.7rem 0 0;padding:10px;box-shadow:0 2px 8px #0001;">
			<div class="card-body d-flex flex-column">
			<h5 class="card-title mb-1" style="font-size:1.25rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="<?php echo htmlspecialchars($course['title']); ?>"><?php echo htmlspecialchars($course['title']); ?></h5>
			<div class="mb-2" style="font-size:0.98rem;color:#555;min-height:38px;">
				<?php echo nl2br(htmlspecialchars($course['description'])); ?>
			</div>
			<div class="mb-2 text-muted" style="font-size:1rem;">
			<?php echo htmlspecialchars($course['semester'] . ' ' . $course['year']); ?>
			</div>
			<div class="mb-2" style="font-size:1rem;">
			Instructor: <?php echo htmlspecialchars($course['first_name'] . ' ' . $course['last_name']); ?>
			</div>
			<?php if (isset($course['price'])): ?>
			<div class="mb-2" style="font-size:1.1rem;color:#d35400;font-weight:600;">
			<i class="fas fa-money-bill-wave"></i> <?php echo number_format($course['price'], 0, ',', '.'); ?> 
			</div>
			<?php endif; ?>
			<?php if (isset($course['credits'])): ?>
			<div class="mb-2" style="font-size:0.98rem;">
			<i class="fas fa-star"></i> Credits: <?php echo htmlspecialchars($course['credits']); ?> $
			</div>
			<?php endif; ?>
			<a href="enroll.php?course_id=<?php echo $course['id']; ?>" class="btn btn-success mt-auto w-100" style="font-size:1.1rem;"><i class="fas fa-plus"></i> Add Course</a>
			</div>
			</div>
			</div>
			<?php endforeach; else: ?>
					<div class="col-12">
						<div class="alert alert-info">Hiện chưa có khóa học nào.</div>
					</div>
				<?php endif; ?>
			</div>
		</main>
	</div>
</div>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
