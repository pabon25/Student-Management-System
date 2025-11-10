<?php include 'includes/header.php'; ?>

<section class="page-header">
    <div class="container">
        <h1>Training Programs</h1>
        <p class="lead">Empowering communities through skill development and capacity building</p>
    </div>
</section>

<section class="training-programs py-5">
    <div class="container">
        <div class="row">
            <?php
            $stmt = $pdo->query("SELECT * FROM trainings ORDER BY start_date ASC");
            $trainings = $stmt->fetchAll();

            if(!empty($trainings)){
                foreach($trainings as $training) {
            ?>
            <div class="col-lg-6 col-xl-4 mb-4">
                <div class="training-card-modern">
                    <div class="training-image">
                        <?php if(!empty($training['image'])): ?>
                            <img src="uploads/trainings/<?php echo $training['image']; ?>" alt="<?php echo $training['title']; ?>" class="img-fluid">
                        <?php else: ?>
                            <img src="images/anim10.jpg" alt="<?php echo $training['title']; ?>" class="img-fluid">
                        <?php endif; ?>
                        <div class="training-status-badge <?php echo strtolower($training['status']); ?>">
                            <?php echo $training['status']; ?>
                        </div>
                    </div>
                    <div class="training-content-modern">
                        <h4 class="training-title"><?php echo htmlspecialchars($training['title']); ?></h4>
                        <div class="training-meta-modern">
                            <span class="meta-item">
                                <i class="fas fa-calendar-alt"></i> <?php echo date('M d, Y', strtotime($training['start_date'])); ?>
                                <?php if($training['end_date']): ?>
                                    - <?php echo date('M d, Y', strtotime($training['end_date'])); ?>
                                <?php endif; ?>
                            </span>
                            <span class="meta-item">
                                <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($training['location']); ?>
                            </span>
                            <?php if($training['capacity']): ?>
                            <span class="meta-item">
                                <i class="fas fa-users"></i> Capacity: <?php echo $training['capacity']; ?>
                            </span>
                            <?php endif; ?>
                        </div>
                        <p class="training-description"><?php echo substr(htmlspecialchars($training['description']), 0, 150) . '...'; ?></p>
                        <div class="training-actions">
                            <?php if($training['status'] == 'Upcoming'): ?>
                                <a href="#application-form" class="btn btn-modern">Apply Now</a>
                            <?php endif; ?>
                            <a href="#" class="btn btn-outline-primary">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php }
            } else {
                echo '<div class="col-12 text-center"><p class="lead">No training programs available at the moment. Check back soon!</p></div>';
            }
            ?>
        </div>
    </div>
</section>

<section id="application-form" class="training-application py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="application-card">
                    <h3 class="text-center mb-4">Apply for Training</h3>
                    <p class="text-center text-muted mb-4">Join our upcoming training programs. Fill out the form below and we'll review your application.</p>

                    <?php if(isset($_GET['success'])): ?>
                        <div class="alert alert-success">Your application was submitted successfully. We'll contact you soon!</div>
                    <?php endif; ?>

                    <?php if(isset($_GET['error'])): ?>
                        <div class="alert alert-danger">Sorry, there was an error submitting your application. Please try again.</div>
                    <?php endif; ?>

                    <form action="process-training" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Email *</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="phone" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Location</label>
                                    <input type="text" name="location" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Highest Education</label>
                            <input type="text" name="education" class="form-control" placeholder="e.g., High School Diploma, Bachelor's Degree">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Skills / Experience</label>
                            <textarea name="skills" class="form-control" rows="3" placeholder="Describe your current skills and relevant experience"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Why do you want to join this training? *</label>
                            <textarea name="motivation" class="form-control" rows="4" required placeholder="Tell us about your goals and how this training will help you"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Attach Resume/CV (optional)</label>
                            <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx">
                            <small class="text-muted">Accepted formats: PDF, DOC, DOCX (Max 5MB)</small>
                        </div>
                        <div class="text-center">
                            <button type="submit" name="apply_training" class="btn btn-modern btn-lg">Submit Application</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
