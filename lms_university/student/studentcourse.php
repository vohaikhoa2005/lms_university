<?php
require_once '../config/database.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$student_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
$database = new Database();
$db = $database->getConnection();
$query = "SELECT c.*, u.first_name, u.last_name, e.enrollment_date FROM courses c JOIN enrollments e ON c.id = e.course_id JOIN users u ON c.instructor_id = u.id WHERE e.student_id = ? AND e.status = 'enrolled' ORDER BY c.title";
$stmt = $db->prepare($query);
$stmt->execute([$student_id]);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
include_once '../includes/student_navbar.php';
?>
<link href="../assets/css/dashboard.css" rel="stylesheet">
<div class="container-fluid">
	<div class="row">
		<?php include_once '../includes/student_sidebar.php'; ?>
		<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
			<h2 class="mb-4"><i class="fas fa-book"></i> My Courses</h2>
			<?php if (empty($courses)): ?>
				<div class="alert alert-info">You are not enrolled in any courses yet.</div>
			<?php else: ?>
				<div class="row g-4">
					<?php foreach ($courses as $i => $course): ?>
						<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2 d-flex">
							<div class="card flex-fill shadow-sm h-100 course-card">
								<img src="<?php echo !empty($course['image_path']) ? '../' . $course['image_path'] : 'https://cdn.pixabay.com/photo/2017/01/31/13/14/online-2025987_1280.png'; ?>" class="card-img-top" alt="Course Image">
								<div class="card-body d-flex flex-column">
									<h5 class="card-title mb-1" title="<?php echo htmlspecialchars($course['title']); ?>"><?php echo htmlspecialchars($course['title']); ?></h5>
									<div class="mb-2 text-muted">
										<?php echo htmlspecialchars($course['semester'] . ' ' . $course['year']); ?>
									</div>
									<div class="mb-2">
										Instructor: <?php echo htmlspecialchars($course['first_name'] . ' ' . $course['last_name']); ?>
									</div>
									<a href="learn.php?course_id=<?php echo $course['id']; ?>" class="btn btn-primary mt-auto w-100"><i class="fas fa-play"></i> Learn</a>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</main>
	</div>
</div>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
