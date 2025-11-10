<?php
session_start();
require_once '../includes/config.php';

if(!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("UPDATE donation_registrations SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    header('Location: donations.php');
    exit();
}

// Get all donation registrations
$stmt = $pdo->query("SELECT * FROM donation_registrations ORDER BY created_at DESC");
$donations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Registrations - APAD Admin</title>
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
                    <a class="nav-link" href="testimonials.php">
                        <i class="fas fa-comments"></i> Testimonials
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="partnerships.php">
                        <i class="fas fa-handshake"></i> Partnerships
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="donations.php">
                        <i class="fas fa-donate"></i> Donations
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
            <h2>Donation Registrations</h2>

            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5 class="card-title">Total Registrations</h5>
                            <h2><?php echo count($donations); ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h5 class="card-title">Pending</h5>
                            <h2><?php echo count(array_filter($donations, fn($d) => $d['status'] == 'pending')); ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h5 class="card-title">Contacted</h5>
                            <h2><?php echo count(array_filter($donations, fn($d) => $d['status'] == 'contacted')); ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5 class="card-title">Completed</h5>
                            <h2><?php echo count(array_filter($donations, fn($d) => $d['status'] == 'completed')); ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Amount</th>
                            <th>Frequency</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($donations as $donation): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($donation['name']); ?></td>
                            <td><?php echo htmlspecialchars($donation['email']); ?></td>
                            <td><?php echo htmlspecialchars($donation['phone']); ?></td>
                            <td>$<?php echo number_format($donation['amount'], 2); ?></td>
                            <td><?php echo ucfirst($donation['frequency']); ?></td>
                            <td>
                                <span class="badge bg-<?php
                                    echo $donation['status'] == 'pending' ? 'warning' :
                                         ($donation['status'] == 'contacted' ? 'info' :
                                         ($donation['status'] == 'completed' ? 'success' : 'secondary'));
                                ?>">
                                    <?php echo ucfirst($donation['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($donation['created_at'])); ?></td>
                            <td>
                                <button class="btn btn-sm btn-info" onclick="viewDetails(<?php echo $donation['id']; ?>)">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                        Update Status
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#" onclick="updateStatus(<?php echo $donation['id']; ?>, 'pending')">Pending</a></li>
                                        <li><a class="dropdown-item" href="#" onclick="updateStatus(<?php echo $donation['id']; ?>, 'contacted')">Contacted</a></li>
                                        <li><a class="dropdown-item" href="#" onclick="updateStatus(<?php echo $donation['id']; ?>, 'completed')">Completed</a></li>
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

    <!-- Donation Details Modal -->
    <div class="modal fade" id="donationModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Donation Registration Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="donationDetails">
                    <!-- Details will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function viewDetails(id) {
            fetch(`get_donation.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    const details = `
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Donor Information</h6>
                                <p><strong>Name:</strong> ${data.name}</p>
                                <p><strong>Email:</strong> ${data.email}</p>
                                <p><strong>Phone:</strong> ${data.phone}</p>
                            </div>
                            <div class="col-md-6">
                                <h6>Donation Information</h6>
                                <p><strong>Amount:</strong> $${data.amount}</p>
                                <p><strong>Frequency:</strong> ${data.frequency.charAt(0).toUpperCase() + data.frequency.slice(1)}</p>
                                <p><strong>Status:</strong>
                                    <span class="badge bg-${data.status == 'pending' ? 'warning' : (data.status == 'contacted' ? 'info' : (data.status == 'completed' ? 'success' : 'secondary'))}">
                                        ${data.status.charAt(0).toUpperCase() + data.status.slice(1)}
                                    </span>
                                </p>
                                <p><strong>Registered:</strong> ${new Date(data.created_at).toLocaleDateString()}</p>
                            </div>
                            ${data.message ? `<div class="col-12 mt-3"><h6>Message</h6><p>${data.message}</p></div>` : ''}
                        </div>
                    `;
                    document.getElementById('donationDetails').innerHTML = details;
                    new bootstrap.Modal(document.getElementById('donationModal')).show();
                });
        }

        function updateStatus(id, status) {
            if (confirm(`Are you sure you want to update this donation registration status to "${status}"?`)) {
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