<?php
require_once '../config/database.php';
include_once '../includes/instructor_navbar.php';
// Lấy instructor_id từ session
$instructor_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
$database = new Database();
$db = $database->getConnection();

// Xử lý xóa khóa học
if (isset($_GET['delete'])) {
	$delete_id = intval($_GET['delete']);
	$stmt = $db->prepare("DELETE FROM courses WHERE id = ? AND instructor_id = ?");
	$stmt->execute([$delete_id, $instructor_id]);
	header('Location: course.php');
	exit();
}

// Xử lý thêm khóa học
if (isset($_POST['add_course'])) {
	$title = sanitizeInput($_POST['add_title']);
	$desc = sanitizeInput($_POST['add_desc']);
	$code = sanitizeInput($_POST['add_code']);
	$credits = intval($_POST['add_credits']);
	$semester = sanitizeInput($_POST['add_semester']);
	$year = intval($_POST['add_year']);
	$status = ($_POST['add_status'] === 'inactive') ? 'inactive' : 'active';
	$image_path = '';
	if (isset($_FILES['add_image']) && $_FILES['add_image']['error'] === UPLOAD_ERR_OK) {
		$ext = pathinfo($_FILES['add_image']['name'], PATHINFO_EXTENSION);
		$image_path = 'assets/images_course/' . uniqid('course_') . '.' . $ext;
		move_uploaded_file($_FILES['add_image']['tmp_name'], '../' . $image_path);
	}
	$stmt = $db->prepare("INSERT INTO courses (title, description, instructor_id, course_code, credits, semester, year, status, created_at, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)");
	$stmt->execute([$title, $desc, $instructor_id, $code, $credits, $semester, $year, $status, $image_path]);
	header('Location: course.php');
	exit();
}

// Xử lý sửa khóa học
if (isset($_POST['edit_course'])) {
	$id = intval($_POST['edit_id']);
	$title = sanitizeInput($_POST['edit_title']);
	$desc = sanitizeInput($_POST['edit_desc']);
	$code = sanitizeInput($_POST['edit_code']);
	$credits = intval($_POST['edit_credits']);
	$semester = sanitizeInput($_POST['edit_semester']);
	$year = intval($_POST['edit_year']);
	$status = ($_POST['edit_status'] === 'inactive') ? 'inactive' : 'active';
	$image_path = $_POST['old_image_path'];
	if (isset($_FILES['edit_image']) && $_FILES['edit_image']['error'] === UPLOAD_ERR_OK) {
		$ext = pathinfo($_FILES['edit_image']['name'], PATHINFO_EXTENSION);
		$image_path = 'assets/images_course/' . uniqid('course_') . '.' . $ext;
		move_uploaded_file($_FILES['edit_image']['tmp_name'], '../' . $image_path);
	}
	$stmt = $db->prepare("UPDATE courses SET title=?, description=?, course_code=?, credits=?, semester=?, year=?, status=?, image_path=? WHERE id=? AND instructor_id=?");
	$stmt->execute([$title, $desc, $code, $credits, $semester, $year, $status, $image_path, $id, $instructor_id]);
	header('Location: course.php');
	exit();
}

$query = "SELECT * FROM courses WHERE instructor_id = ? ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute([$instructor_id]);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container-fluid">
	<div class="row">
		<?php include_once '../includes/instructor_sidebar.php'; ?>
		<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
			<div class="d-flex justify-content-between align-items-center mb-4">
				<h2 class="mb-0"><i class="fas fa-book"></i> Course Management</h2>
				<button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addCourseModal"><i class="fas fa-plus"></i> Add Course</button>
			</div>
			<div class="table-responsive">
				<table class="table table-bordered table-hover align-middle">
					<thead class="table-dark">
						<tr>
							<th scope="col">#</th>
							<th scope="col">Image</th>
							<th scope="col">Title</th>
							<th scope="col">Course Code</th>
							<th scope="col">Credits</th>
							<th scope="col">Semester</th>
							<th scope="col">Year</th>
							<th scope="col">Status</th>
							<th scope="col">Created At</th>
							<th scope="col">Actions</th>
						</tr>
					</thead>
					<tbody>
						<?php if (count($courses) > 0): ?>
							<?php foreach ($courses as $i => $course): ?>
								<tr>
									<th scope="row"><?php echo $i+1; ?></th>
									<td>
										<img src="<?php echo !empty($course['image_path']) ? '../' . $course['image_path'] : 'https://cdn.pixabay.com/photo/2017/01/31/13/14/online-2025987_1280.png'; ?>" alt="Course Image" style="width:60px;height:60px;object-fit:cover;border-radius:8px;box-shadow:0 2px 8px #0001;">
									</td>
									<td><?php echo htmlspecialchars($course['title']); ?></td>
									<td><?php echo htmlspecialchars($course['course_code']); ?></td>
									<td><?php echo htmlspecialchars($course['credits']); ?></td>
									<td><?php echo htmlspecialchars($course['semester']); ?></td>
									<td><?php echo htmlspecialchars($course['year']); ?></td>
									<td><span class="badge bg-<?php echo $course['status']==='active'?'success':'secondary'; ?> text-capitalize"><?php echo $course['status']; ?></span></td>
									<td><?php echo formatDate($course['created_at']); ?></td>
									<td>
										<button class="btn btn-sm btn-primary me-1" data-bs-toggle="modal" data-bs-target="#editCourseModal<?php echo $course['id']; ?>"><i class="fas fa-edit"></i> Edit</button>
										<a href="?delete=<?php echo $course['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this course?');"><i class="fas fa-trash"></i> Delete</a>
									</td>
								</tr>
								<!-- Edit Modal -->
								<div class="modal fade" id="editCourseModal<?php echo $course['id']; ?>" tabindex="-1" aria-labelledby="editCourseModalLabel<?php echo $course['id']; ?>" aria-hidden="true">
								  <div class="modal-dialog">
								    <div class="modal-content">
								      <form method="POST" enctype="multipart/form-data">
								        <div class="modal-header">
								          <h5 class="modal-title" id="editCourseModalLabel<?php echo $course['id']; ?>"><i class="fas fa-edit"></i> Edit Course</h5>
								          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
								        </div>
								        <div class="modal-body">
								          <input type="hidden" name="edit_id" value="<?php echo $course['id']; ?>">
								          <input type="hidden" name="old_image_path" value="<?php echo htmlspecialchars($course['image_path']); ?>">
								          <div class="mb-3">
								            <label class="form-label">Title</label>
								            <input type="text" class="form-control" name="edit_title" value="<?php echo htmlspecialchars($course['title']); ?>" required>
								          </div>
								          <div class="mb-3">
								            <label class="form-label">Description</label>
								            <textarea class="form-control" name="edit_desc" rows="2"><?php echo htmlspecialchars($course['description']); ?></textarea>
								          </div>
								          <div class="mb-3">
								            <label class="form-label">Course Code</label>
								            <input type="text" class="form-control" name="edit_code" value="<?php echo htmlspecialchars($course['course_code']); ?>" required>
								          </div>
								          <div class="mb-3">
								            <label class="form-label">Credits</label>
								            <input type="number" class="form-control" name="edit_credits" value="<?php echo htmlspecialchars($course['credits']); ?>" required>
								          </div>
								          <div class="mb-3">
								            <label class="form-label">Semester</label>
								            <input type="text" class="form-control" name="edit_semester" value="<?php echo htmlspecialchars($course['semester']); ?>">
								          </div>
								          <div class="mb-3">
								            <label class="form-label">Year</label>
								            <input type="number" class="form-control" name="edit_year" value="<?php echo htmlspecialchars($course['year']); ?>">
								          </div>
								          <div class="mb-3">
								            <label class="form-label">Status</label>
								            <select class="form-select" name="edit_status">
								              <option value="active" <?php if($course['status']==='active') echo 'selected'; ?>>Active</option>
								              <option value="inactive" <?php if($course['status']==='inactive') echo 'selected'; ?>>Inactive</option>
								            </select>
								          </div>
								          <div class="mb-3">
								            <label class="form-label">Image</label>
								            <input type="file" class="form-control" name="edit_image" accept="image/*">
								            <?php if (!empty($course['image_path'])): ?>
								              <img src="<?php echo '../' . $course['image_path']; ?>" alt="Current Image" style="width:50px;height:50px;object-fit:cover;margin-top:5px;">
								            <?php endif; ?>
								          </div>
								        </div>
								        <div class="modal-footer">
								          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
								          <button type="submit" class="btn btn-primary" name="edit_course">Save Changes</button>
								        </div>
								      </form>
								    </div>
								  </div>
								</div>
							<?php endforeach; ?>
						<?php else: ?>
							<tr><td colspan="10" class="text-center text-muted">No courses found.</td></tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>

			<!-- Add Modal -->
			<div class="modal fade" id="addCourseModal" tabindex="-1" aria-labelledby="addCourseModalLabel" aria-hidden="true">
			  <div class="modal-dialog">
			    <div class="modal-content">
			      <form method="POST" enctype="multipart/form-data">
			        <div class="modal-header">
			          <h5 class="modal-title" id="addCourseModalLabel"><i class="fas fa-plus"></i> Add Course</h5>
			          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			        </div>
			        <div class="modal-body">
			          <div class="mb-3">
			            <label class="form-label">Title</label>
			            <input type="text" class="form-control" name="add_title" required>
			          </div>
			          <div class="mb-3">
			            <label class="form-label">Description</label>
			            <textarea class="form-control" name="add_desc" rows="2"></textarea>
			          </div>
			          <div class="mb-3">
			            <label class="form-label">Course Code</label>
			            <input type="text" class="form-control" name="add_code" required>
			          </div>
			          <div class="mb-3">
			            <label class="form-label">Credits</label>
			            <input type="number" class="form-control" name="add_credits" required>
			          </div>
			          <div class="mb-3">
			            <label class="form-label">Semester</label>
			            <input type="text" class="form-control" name="add_semester">
			          </div>
			          <div class="mb-3">
			            <label class="form-label">Year</label>
			            <input type="number" class="form-control" name="add_year">
			          </div>
			          <div class="mb-3">
			            <label class="form-label">Status</label>
			            <select class="form-select" name="add_status">
			              <option value="active">Active</option>
			              <option value="inactive">Inactive</option>
			            </select>
			          </div>
			          <div class="mb-3">
			            <label class="form-label">Image</label>
			            <input type="file" class="form-control" name="add_image" accept="image/*">
			          </div>
			        </div>
			        <div class="modal-footer">
			          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
			          <button type="submit" class="btn btn-success" name="add_course">Add Course</button>
			        </div>
			      </form>
			    </div>
			  </div>
			</div>
		</main>
	</div>
</div>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
