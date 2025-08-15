<?php
require_once '../config/database.php';
include_once '../includes/admin_navbar.php';

$database = new Database();
$db = $database->getConnection();

// Xử lý xóa user
if (isset($_GET['delete'])) {
	$delete_id = intval($_GET['delete']);
	$stmt = $db->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
	$stmt->execute([$delete_id]);
	header('Location: manageusers.php');
	exit();
}

// Xử lý thêm user
if (isset($_POST['add_user'])) {
	$username = sanitizeInput($_POST['add_username']);
	$email = sanitizeInput($_POST['add_email']);
	$first_name = sanitizeInput($_POST['add_first_name']);
	$last_name = sanitizeInput($_POST['add_last_name']);
	$role = ($_POST['add_role'] === 'instructor') ? 'instructor' : 'student';
	$password = password_hash($_POST['add_password'], PASSWORD_DEFAULT);
	$stmt = $db->prepare("INSERT INTO users (username, email, password, first_name, last_name, role) VALUES (?, ?, ?, ?, ?, ?)");
	$stmt->execute([$username, $email, $password, $first_name, $last_name, $role]);
	header('Location: manageusers.php');
	exit();
}

// Xử lý sửa user
if (isset($_POST['edit_user'])) {
	$id = intval($_POST['edit_id']);
	$username = sanitizeInput($_POST['edit_username']);
	$email = sanitizeInput($_POST['edit_email']);
	$first_name = sanitizeInput($_POST['edit_first_name']);
	$last_name = sanitizeInput($_POST['edit_last_name']);
	$role = ($_POST['edit_role'] === 'instructor') ? 'instructor' : 'student';
	$password = $_POST['edit_password'];
	if (!empty($password)) {
		$password_hashed = password_hash($password, PASSWORD_DEFAULT);
		$stmt = $db->prepare("UPDATE users SET username=?, email=?, first_name=?, last_name=?, role=?, password=? WHERE id=? AND role != 'admin'");
		$stmt->execute([$username, $email, $first_name, $last_name, $role, $password_hashed, $id]);
	} else {
		$stmt = $db->prepare("UPDATE users SET username=?, email=?, first_name=?, last_name=?, role=? WHERE id=? AND role != 'admin'");
		$stmt->execute([$username, $email, $first_name, $last_name, $role, $id]);
	}
	header('Location: manageusers.php');
	exit();
}
?>
<div class="container-fluid">
	<div class="row">
		<?php include_once '../includes/admin_sidebar.php'; ?>
		<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
					<div class="d-flex justify-content-between align-items-center mb-4">
						<h2 class="mb-0"><i class="fas fa-users"></i> User Management</h2>
						<button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal"><i class="fas fa-user-plus"></i> Add User</button>
					</div>
			<?php
			$query = "SELECT id, username, email, first_name, last_name, role, created_at FROM users WHERE role != 'admin' ORDER BY created_at DESC";
			$stmt = $db->prepare($query);
			$stmt->execute();
			$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
			?>
			<div class="table-responsive">
				<table class="table table-striped table-hover align-middle">
					<thead class="table-dark">
						<tr>
							<th scope="col">#</th>
							<th scope="col">Username</th>
							<th scope="col">Email</th>
							<th scope="col">Full Name</th>
							<th scope="col">Role</th>
							<th scope="col">Created At</th>
										<th scope="col">Actions</th>
									</tr>
					</thead>
					<tbody>
						<?php if (count($users) > 0): ?>
							<?php foreach ($users as $i => $user): ?>
								<tr>
									<th scope="row"><?php echo $i+1; ?></th>
									<td><?php echo htmlspecialchars($user['username']); ?></td>
									<td><?php echo htmlspecialchars($user['email']); ?></td>
									<td><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></td>
									<td><span class="badge bg-<?php echo $user['role']==='student'?'primary':'success'; ?> text-capitalize"><?php echo $user['role']; ?></span></td>
									<td><?php echo formatDate($user['created_at']); ?></td>
													<td>
														<button class="btn btn-sm btn-primary me-1" data-bs-toggle="modal" data-bs-target="#editUserModal<?php echo $user['id']; ?>"><i class="fas fa-edit"></i> Edit</button>
														<a href="?delete=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?');"><i class="fas fa-trash"></i> Delete</a>
													</td>
												</tr>
			<!-- Add User Modal -->
			<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
				<div class="modal-dialog">
					<div class="modal-content">
						<form method="POST" action="">
							<div class="modal-header">
								<h5 class="modal-title" id="addUserModalLabel"><i class="fas fa-user-plus"></i> Add User</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
							</div>
							<div class="modal-body">
								<div class="mb-3">
									<label for="add_username" class="form-label">Username</label>
									<input type="text" class="form-control" id="add_username" name="add_username" required>
								</div>
								<div class="mb-3">
									<label for="add_email" class="form-label">Email</label>
									<input type="email" class="form-control" id="add_email" name="add_email" required>
								</div>
								<div class="mb-3">
									<label for="add_first_name" class="form-label">First Name</label>
									<input type="text" class="form-control" id="add_first_name" name="add_first_name" required>
								</div>
								<div class="mb-3">
									<label for="add_last_name" class="form-label">Last Name</label>
									<input type="text" class="form-control" id="add_last_name" name="add_last_name" required>
								</div>
								<div class="mb-3">
									<label for="add_role" class="form-label">Role</label>
									<select class="form-select" id="add_role" name="add_role" required>
										<option value="student">Student</option>
										<option value="instructor">Instructor</option>
									</select>
								</div>
								<div class="mb-3">
									<label for="add_password" class="form-label">Password</label>
									<input type="password" class="form-control" id="add_password" name="add_password" required>
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
								<button type="submit" class="btn btn-success" name="add_user">Add User</button>
							</div>
						</form>
					</div>
				</div>
			</div>

			<!-- Edit User Modals -->
			<?php foreach ($users as $user): ?>
			<div class="modal fade" id="editUserModal<?php echo $user['id']; ?>" tabindex="-1" aria-labelledby="editUserModalLabel<?php echo $user['id']; ?>" aria-hidden="true">
				<div class="modal-dialog">
					<div class="modal-content">
						<form method="POST" action="">
							<div class="modal-header">
								<h5 class="modal-title" id="editUserModalLabel<?php echo $user['id']; ?>"><i class="fas fa-edit"></i> Edit User</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
							</div>
							<div class="modal-body">
								<input type="hidden" name="edit_id" value="<?php echo $user['id']; ?>">
								<div class="mb-3">
									<label class="form-label">Username</label>
									<input type="text" class="form-control" name="edit_username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
								</div>
								<div class="mb-3">
									<label class="form-label">Email</label>
									<input type="email" class="form-control" name="edit_email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
								</div>
								<div class="mb-3">
									<label class="form-label">First Name</label>
									<input type="text" class="form-control" name="edit_first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
								</div>
								<div class="mb-3">
									<label class="form-label">Last Name</label>
									<input type="text" class="form-control" name="edit_last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
								</div>
								<div class="mb-3">
									<label class="form-label">Role</label>
									<select class="form-select" name="edit_role" required>
										<option value="student" <?php if($user['role']==='student') echo 'selected'; ?>>Student</option>
										<option value="instructor" <?php if($user['role']==='instructor') echo 'selected'; ?>>Instructor</option>
									</select>
								</div>
								<div class="mb-3">
									<label class="form-label">Password (leave blank to keep current)</label>
									<input type="password" class="form-control" name="edit_password">
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
								<button type="submit" class="btn btn-primary" name="edit_user">Save Changes</button>
							</div>
						</form>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
							<?php endforeach; ?>
						<?php else: ?>
							<tr><td colspan="6" class="text-center text-muted">No users found.</td></tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</main>
	</div>
</div>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
