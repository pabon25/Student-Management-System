<?php
session_start();
require_once '../includes/config.php';

if(!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}

// Check user role - bloggers cannot access training
$stmt = $pdo->prepare("SELECT role FROM admin_users WHERE id = ?");
$stmt->execute([$_SESSION['admin_id']]);
$user_role = $stmt->fetch()['role'];

if($user_role == 'blogger') {
    header('Location: dashboard.php');
    exit();
}

// Handle form submissions for trainings
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_training'])) {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'] ?: null;
        $location = $_POST['location'];
        $capacity = $_POST['capacity'] ?: null;
        $status = $_POST['status'];

        // Handle image upload
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = "../uploads/trainings/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            $image = time() . '_' . basename($_FILES["image"]["name"]);
            move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image);
        }

        $stmt = $pdo->prepare("INSERT INTO trainings (title, description, start_date, end_date, location, capacity, status, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $start_date, $end_date, $location, $capacity, $status, $image]);
        header('Location: training.php');
        exit();
    }

    if (isset($_POST['edit_training'])) {
        $id = $_POST['id'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'] ?: null;
        $location = $_POST['location'];
        $capacity = $_POST['capacity'] ?: null;
        $status = $_POST['status'];

        // Handle image upload
        $image = $_POST['existing_image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = "../uploads/trainings/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            $image = time() . '_' . basename($_FILES["image"]["name"]);
            move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image);
        }

        $stmt = $pdo->prepare("UPDATE trainings SET title=?, description=?, start_date=?, end_date=?, location=?, capacity=?, status=?, image=? WHERE id=?");
        $stmt->execute([$title, $description, $start_date, $end_date, $location, $capacity, $status, $image, $id]);
        header('Location: training.php');
        exit();
    }

    if (isset($_POST['delete_training'])) {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM trainings WHERE id=?");
        $stmt->execute([$id]);
        header('Location: training.php');
        exit();
    }

    // Handle updates from modals for volunteer training progress
    if(isset($_POST['update_progress']) && isset($_POST['trainee_id'])){
        $tid = (int)$_POST['trainee_id'];
        $progress = (int)($_POST['progress'] ?? 0);
        $notes = $_POST['notes'] ?? '';
        $stmtU = $pdo->prepare("UPDATE volunteers SET status = 'In Training' WHERE id = ?");
        $stmtU->execute([$tid]);
    }
    if(isset($_POST['complete_training']) && isset($_POST['trainee_id'])){
        $tid = (int)$_POST['trainee_id'];
        $completion_notes = $_POST['completion_notes'] ?? '';
        $stmtC = $pdo->prepare("UPDATE volunteers SET status = 'Active' WHERE id = ?");
        $stmtC->execute([$tid]);
    }
}

// Ensure training_applications table exists
$pdo->exec("CREATE TABLE IF NOT EXISTS training_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200),
    email VARCHAR(150),
    phone VARCHAR(50),
    location VARCHAR(255),
    education VARCHAR(255),
    skills TEXT,
    motivation TEXT,
    resume VARCHAR(255),
    status ENUM('New','Reviewed','Accepted','Rejected') DEFAULT 'New',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Get all trainings
$stmt = $pdo->query("SELECT * FROM trainings ORDER BY start_date DESC");
$trainings = $stmt->fetchAll();

// Get accepted training applications (current trainees)
$stmt_trainees = $pdo->query("SELECT * FROM training_applications WHERE status = 'Accepted' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Management - APAD Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar bg-dark text-white">
            <h3 class="p-3">APAD Admin</h3>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="volunteers.php">
                        <i class="fas fa-users"></i> Volunteers
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="blogs.php">
                        <i class="fas fa-blog"></i> Manage Blogs
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="training.php">
                        <i class="fas fa-graduation-cap"></i> Training
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Training Management</h2>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTrainingModal">
                    <i class="fas fa-plus"></i> Add New Training
                </button>
            </div>

            <!-- Tabs for Trainings and Trainees -->
            <ul class="nav nav-tabs mb-4" id="trainingTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="trainings-tab" data-bs-toggle="tab" data-bs-target="#trainings" type="button" role="tab">Upcoming Trainings</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="trainees-tab" data-bs-toggle="tab" data-bs-target="#trainees" type="button" role="tab">Current Trainees</button>
                </li>
            </ul>

            <div class="tab-content" id="trainingTabsContent">
                <!-- Trainings Tab -->
                <div class="tab-pane fade show active" id="trainings" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Start Date</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($trainings as $training): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($training['title']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($training['start_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($training['location']); ?></td>
                                    <td><span class="badge bg-<?php echo $training['status'] == 'Upcoming' ? 'primary' : ($training['status'] == 'Ongoing' ? 'warning' : 'success'); ?>"><?php echo $training['status']; ?></span></td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" onclick="editTraining(<?php echo $training['id']; ?>)">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="deleteTraining(<?php echo $training['id']; ?>)">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Trainees Tab -->
                <div class="tab-pane fade" id="trainees" role="tabpanel">
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Total Trainees</h5>
                                    <h2><?php echo $stmt_trainees->rowCount(); ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Training Progress Table -->
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title mb-4">Current Trainees</h3>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Location</th>
                                            <th>Education</th>
                                            <th>Application Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($trainee = $stmt_trainees->fetch()) { ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($trainee['name']); ?></td>
                                            <td><?php echo htmlspecialchars($trainee['email']); ?></td>
                                            <td><?php echo htmlspecialchars($trainee['phone']); ?></td>
                                            <td><?php echo htmlspecialchars($trainee['location']); ?></td>
                                            <td><?php echo htmlspecialchars($trainee['education']); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($trainee['created_at'])); ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailsModal<?php echo $trainee['id']; ?>">
                                                    View Details
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- Application Details Modal -->
                                        <div class="modal fade" id="detailsModal<?php echo $trainee['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Application Details - <?php echo htmlspecialchars($trainee['name']); ?></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <h6>Personal Information</h6>
                                                                <p><strong>Name:</strong> <?php echo htmlspecialchars($trainee['name']); ?></p>
                                                                <p><strong>Email:</strong> <?php echo htmlspecialchars($trainee['email']); ?></p>
                                                                <p><strong>Phone:</strong> <?php echo htmlspecialchars($trainee['phone']); ?></p>
                                                                <p><strong>Location:</strong> <?php echo htmlspecialchars($trainee['location']); ?></p>
                                                                <p><strong>Education:</strong> <?php echo htmlspecialchars($trainee['education']); ?></p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <h6>Application Details</h6>
                                                                <p><strong>Application Date:</strong> <?php echo date('M d, Y H:i', strtotime($trainee['created_at'])); ?></p>
                                                                <p><strong>Status:</strong> <span class="badge bg-success">Accepted</span></p>
                                                                <?php if($trainee['resume']) { ?>
                                                                    <p><strong>Resume:</strong> <a href="../<?php echo $trainee['resume']; ?>" target="_blank">View Resume</a></p>
                                                                <?php } ?>
                                                            </div>
                                                        </div>
                                                        <div class="row mt-3">
                                                            <div class="col-12">
                                                                <h6>Skills & Experience</h6>
                                                                <p><?php echo nl2br(htmlspecialchars($trainee['skills'])); ?></p>
                                                            </div>
                                                        </div>
                                                        <div class="row mt-3">
                                                            <div class="col-12">
                                                                <h6>Motivation</h6>
                                                                <p><?php echo nl2br(htmlspecialchars($trainee['motivation'])); ?></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>

    <!-- Add Training Modal -->
    <div class="modal fade" id="addTrainingModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Training</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="4" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Start Date</label>
                                    <input type="date" class="form-control" name="start_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">End Date (Optional)</label>
                                    <input type="date" class="form-control" name="end_date">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Location</label>
                                    <input type="text" class="form-control" name="location" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Capacity (Optional)</label>
                                    <input type="number" class="form-control" name="capacity" min="1">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-control" name="status" required>
                                <option value="Upcoming">Upcoming</option>
                                <option value="Ongoing">Ongoing</option>
                                <option value="Completed">Completed</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_training" class="btn btn-primary">Add Training</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Training Modal -->
    <div class="modal fade" id="editTrainingModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Training</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="edit_training_id">
                    <input type="hidden" name="existing_image" id="edit_training_existing_image">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" id="edit_training_title" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" id="edit_training_description" rows="4" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Start Date</label>
                                    <input type="date" class="form-control" name="start_date" id="edit_training_start_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">End Date (Optional)</label>
                                    <input type="date" class="form-control" name="end_date" id="edit_training_end_date">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Location</label>
                                    <input type="text" class="form-control" name="location" id="edit_training_location" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Capacity (Optional)</label>
                                    <input type="number" class="form-control" name="capacity" id="edit_training_capacity" min="1">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-control" name="status" id="edit_training_status" required>
                                <option value="Upcoming">Upcoming</option>
                                <option value="Ongoing">Ongoing</option>
                                <option value="Completed">Completed</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                            <small class="text-muted">Leave empty to keep current image</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="edit_training" class="btn btn-primary">Update Training</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Training Confirmation Modal -->
    <div class="modal fade" id="deleteTrainingModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Training</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this training? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="id" id="delete_training_id">
                        <button type="submit" name="delete_training" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editTraining(id) {
            fetch(`get_training.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit_training_id').value = data.id;
                    document.getElementById('edit_training_title').value = data.title;
                    document.getElementById('edit_training_description').value = data.description;
                    document.getElementById('edit_training_start_date').value = data.start_date;
                    document.getElementById('edit_training_end_date').value = data.end_date || '';
                    document.getElementById('edit_training_location').value = data.location;
                    document.getElementById('edit_training_capacity').value = data.capacity || '';
                    document.getElementById('edit_training_status').value = data.status;
                    document.getElementById('edit_training_existing_image').value = data.image;
                    new bootstrap.Modal(document.getElementById('editTrainingModal')).show();
                });
        }

        function deleteTraining(id) {
            document.getElementById('delete_training_id').value = id;
            new bootstrap.Modal(document.getElementById('deleteTrainingModal')).show();
        }
    </script>
</body>
</html>