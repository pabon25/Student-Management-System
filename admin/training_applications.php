<?php
session_start();
require_once '../includes/config.php';

if(!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}

// Handle status updates
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if(isset($_POST['update_status']) && isset($_POST['application_id'])){
        $id = (int)$_POST['application_id'];
        $status = $_POST['status'];
        $stmt = $pdo->prepare("UPDATE training_applications SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
    }
}

// Ensure table exists (in case not created yet)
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

$stmt = $pdo->query("SELECT * FROM training_applications ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Applications - APAD Admin</title>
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
                <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="volunteers.php"><i class="fas fa-users"></i> Volunteers</a></li>
                <li class="nav-item"><a class="nav-link" href="blogs.php"><i class="fas fa-blog"></i> Manage Blogs</a></li>
                <li class="nav-item"><a class="nav-link" href="events.php"><i class="fas fa-calendar-alt"></i> Events</a></li>
                <li class="nav-item"><a class="nav-link active" href="training_applications.php"><i class="fas fa-file-alt"></i> Training Applications</a></li>
                <li class="nav-item"><a class="nav-link" href="training.php"><i class="fas fa-graduation-cap"></i> Training</a></li>
                <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
            </ul>
        </div>

        <div class="main-content p-4">
            <h2 class="mb-4">Training Applications</h2>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Location</th>
                                    <th>Education</th>
                                    <th>Resume</th>
                                    <th>Status</th>
                                    <th>Submitted</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $stmt->fetch()) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($row['location']); ?></td>
                                    <td><?php echo htmlspecialchars($row['education']); ?></td>
                                    <td>
                                        <?php if($row['resume']) { ?>
                                            <a href="../<?php echo $row['resume']; ?>" target="_blank">View</a>
                                        <?php } else { echo '—'; } ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                    <td>
                                        <form method="POST" style="display:inline-block;">
                                            <input type="hidden" name="application_id" value="<?php echo $row['id']; ?>">
                                            <select name="status" class="form-select form-select-sm" style="width:120px;display:inline-block;margin-right:6px;">
                                                <option value="New" <?php if($row['status']=='New') echo 'selected'; ?>>New</option>
                                                <option value="Reviewed" <?php if($row['status']=='Reviewed') echo 'selected'; ?>>Reviewed</option>
                                                <option value="Accepted" <?php if($row['status']=='Accepted') echo 'selected'; ?>>Accepted</option>
                                                <option value="Rejected" <?php if($row['status']=='Rejected') echo 'selected'; ?>>Rejected</option>
                                            </select>
                                            <button type="submit" name="update_status" class="btn btn-sm btn-primary">Update</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
