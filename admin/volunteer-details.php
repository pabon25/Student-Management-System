<?php
session_start();
require_once '../includes/config.php';

if(!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}

if(!isset($_GET['id'])) {
    header('Location: volunteers.php');
    exit();
}

$volunteer_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM volunteers WHERE id = ?");
$stmt->execute([$volunteer_id]);
$volunteer = $stmt->fetch();

if(!$volunteer) {
    header('Location: volunteers.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volunteer Details - APAD Admin</title>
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
                    <a class="nav-link active" href="volunteers.php">
                        <i class="fas fa-users"></i> Volunteers
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="blogs.php">
                        <i class="fas fa-blog"></i> Manage Blogs
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="training.php">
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
                <h2>Volunteer Details</h2>
                <a href="volunteers.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Volunteers
                </a>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h4><?php echo htmlspecialchars($volunteer['name']); ?></h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Personal Information</h6>
                                    <p><strong>Name:</strong> <?php echo htmlspecialchars($volunteer['name']); ?></p>
                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($volunteer['email']); ?></p>
                                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($volunteer['phone']); ?></p>
                                    <p><strong>Country:</strong> <?php echo htmlspecialchars($volunteer['country']); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <h6>Application Details</h6>
                                    <p><strong>Status:</strong>
                                        <span class="badge bg-<?php
                                            echo $volunteer['status'] == 'Pending' ? 'warning' :
                                                 ($volunteer['status'] == 'Approved' ? 'success' :
                                                 ($volunteer['status'] == 'In Training' ? 'info' :
                                                 ($volunteer['status'] == 'Active' ? 'primary' : 'secondary')));
                                        ?>">
                                            <?php echo htmlspecialchars($volunteer['status']); ?>
                                        </span>
                                    </p>
                                    <p><strong>Applied Date:</strong> <?php echo date('F d, Y', strtotime($volunteer['created_at'])); ?></p>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-12">
                                    <h6>Skills & Experience</h6>
                                    <p><?php echo nl2br(htmlspecialchars($volunteer['skills'])); ?></p>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-12">
                                    <h6>Motivation</h6>
                                    <p><?php echo nl2br(htmlspecialchars($volunteer['motivation'])); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>Actions</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" class="mb-3">
                                <input type="hidden" name="volunteer_id" value="<?php echo $volunteer['id']; ?>">
                                <div class="mb-3">
                                    <label class="form-label">Update Status</label>
                                    <select name="new_status" class="form-control">
                                        <option value="Pending" <?php echo $volunteer['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="Approved" <?php echo $volunteer['status'] == 'Approved' ? 'selected' : ''; ?>>Approved</option>
                                        <option value="In Training" <?php echo $volunteer['status'] == 'In Training' ? 'selected' : ''; ?>>In Training</option>
                                        <option value="Active" <?php echo $volunteer['status'] == 'Active' ? 'selected' : ''; ?>>Active</option>
                                        <option value="Inactive" <?php echo $volunteer['status'] == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </div>
                                <button type="submit" name="update_status" class="btn btn-primary w-100">Update Status</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>