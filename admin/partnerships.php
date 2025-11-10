<?php
session_start();
require_once '../includes/config.php';

if(!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}

// Check user role - bloggers cannot access partnerships
$stmt = $pdo->prepare("SELECT role FROM admin_users WHERE id = ?");
$stmt->execute([$_SESSION['admin_id']]);
$user_role = $stmt->fetch()['role'];

if($user_role == 'blogger') {
    header('Location: dashboard.php');
    exit();
}

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("UPDATE partnership_requests SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    header('Location: partnerships.php');
    exit();
}

// Get all partnership requests
$stmt = $pdo->query("SELECT * FROM partnership_requests ORDER BY created_at DESC");
$partnerships = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partnership Requests - APAD Admin</title>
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
                    <a class="nav-link" href="training.php">
                        <i class="fas fa-graduation-cap"></i> Training
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="events.php">
                        <i class="fas fa-calendar-alt"></i> Events
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="partnerships.php">
                        <i class="fas fa-handshake"></i> Partnerships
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
            <h2>Partnership Requests</h2>

            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5 class="card-title">Total Requests</h5>
                            <h2><?php echo count($partnerships); ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h5 class="card-title">Pending</h5>
                            <h2><?php echo count(array_filter($partnerships, fn($p) => $p['status'] == 'pending')); ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h5 class="card-title">Reviewed</h5>
                            <h2><?php echo count(array_filter($partnerships, fn($p) => $p['status'] == 'reviewed')); ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5 class="card-title">Approved</h5>
                            <h2><?php echo count(array_filter($partnerships, fn($p) => $p['status'] == 'approved')); ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Organization</th>
                            <th>Contact Person</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($partnerships as $partnership): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($partnership['organization_name']); ?></td>
                            <td><?php echo htmlspecialchars($partnership['contact_person']); ?></td>
                            <td><?php echo htmlspecialchars($partnership['email']); ?></td>
                            <td><?php echo htmlspecialchars(substr($partnership['message'], 0, 50)) . (strlen($partnership['message']) > 50 ? '...' : ''); ?></td>
                            <td>
                                <span class="badge bg-<?php
                                    echo $partnership['status'] == 'pending' ? 'warning' :
                                         ($partnership['status'] == 'reviewed' ? 'info' :
                                         ($partnership['status'] == 'approved' ? 'success' : 'danger'));
                                ?>">
                                    <?php echo ucfirst($partnership['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($partnership['created_at'])); ?></td>
                            <td>
                                <button class="btn btn-sm btn-info" onclick="viewDetails(<?php echo $partnership['id']; ?>)">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                        Update Status
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#" onclick="updateStatus(<?php echo $partnership['id']; ?>, 'pending')">Pending</a></li>
                                        <li><a class="dropdown-item" href="#" onclick="updateStatus(<?php echo $partnership['id']; ?>, 'reviewed')">Reviewed</a></li>
                                        <li><a class="dropdown-item" href="#" onclick="updateStatus(<?php echo $partnership['id']; ?>, 'approved')">Approved</a></li>
                                        <li><a class="dropdown-item" href="#" onclick="updateStatus(<?php echo $partnership['id']; ?>, 'rejected')">Rejected</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Partnership Details Modal -->
    <div class="modal fade" id="partnershipModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Partnership Request Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="partnershipDetails">
                    <!-- Details will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function viewDetails(id) {
            fetch(`get_partnership.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    const details = `
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Organization Information</h6>
                                <p><strong>Organization:</strong> ${data.organization_name}</p>
                                <p><strong>Contact Person:</strong> ${data.contact_person}</p>
                                <p><strong>Email:</strong> ${data.email}</p>
                            </div>
                            <div class="col-md-6">
                                <h6>Request Information</h6>
                                <p><strong>Status:</strong>
                                    <span class="badge bg-${data.status == 'pending' ? 'warning' : (data.status == 'reviewed' ? 'info' : (data.status == 'approved' ? 'success' : 'danger'))}">
                                        ${data.status.charAt(0).toUpperCase() + data.status.slice(1)}
                                    </span>
                                </p>
                                <p><strong>Submitted:</strong> ${new Date(data.created_at).toLocaleDateString()}</p>
                            </div>
                            <div class="col-12 mt-3">
                                <h6>Message</h6>
                                <p>${data.message}</p>
                            </div>
                        </div>
                    `;
                    document.getElementById('partnershipDetails').innerHTML = details;
                    new bootstrap.Modal(document.getElementById('partnershipModal')).show();
                });
        }

        function updateStatus(id, status) {
            if (confirm(`Are you sure you want to update this partnership request status to "${status}"?`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="id" value="${id}">
                    <input type="hidden" name="status" value="${status}">
                    <input type="hidden" name="update_status" value="1">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>