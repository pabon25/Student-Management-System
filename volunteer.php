<?php include 'includes/header.php'; ?>

<section class="volunteer-form-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h2 class="text-center mb-4">Volunteer</h2>
                        <?php
                        if(isset($_POST['submit'])) {
                            $name = $_POST['name'];
                            $email = $_POST['email'];
                            $phone = $_POST['phone'];
                            $country = $_POST['country'];
                            $skills = $_POST['skills'];
                            $motivation = $_POST['motivation'];

                            $stmt = $pdo->prepare("INSERT INTO volunteers (name, email, phone, country, skills, motivation, status) VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
                            
                            if($stmt->execute([$name, $email, $phone, $country, $skills, $motivation])) {
                                echo '<div class="alert alert-success">Thank you for registering as a volunteer! We will contact you soon.</div>';
                            } else {
                                echo '<div class="alert alert-danger">There was an error. Please try again.</div>';
                            }
                        }
                        ?>
                        <form action="process-volunteer" method="POST" class="volunteer-form">
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" required>
                            </div>
                            <div class="mb-3">
                                <label for="country" class="form-label">Country</label>
                                <input type="text" class="form-control" id="country" name="country" required>
                            </div>
                            <div class="mb-3">
                                <label for="skills" class="form-label">Skills & Experience</label>
                                <textarea class="form-control" id="skills" name="skills" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="motivation" class="form-label">Why do you want to volunteer with APAD?</label>
                                <textarea class="form-control" id="motivation" name="motivation" rows="4" required></textarea>
                            </div>
                            <button type="submit" name="submit" class="btn btn-primary w-100">Submit Application</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>