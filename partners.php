<?php include 'includes/header.php'; ?>

<section class="page-header">
    <div class="container">
        <h1>Our Partners</h1>
        <p class="lead">Collaborating for a better Africa</p>
    </div>
</section>

<section class="partners-intro py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2>Building Strong Partnerships</h2>
                <p class="lead">We work with organizations that share our vision for a peaceful and developed Africa. Together, we amplify our impact and create lasting positive change across communities.</p>
                <div class="partnership-stats">
                    <div class="stat-item">
                        <span class="stat-number">50+</span>
                        <span class="stat-text">Partner Organizations</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">15</span>
                        <span class="stat-text">Countries</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">100+</span>
                        <span class="stat-text">Joint Projects</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="images/anim2.jpg" alt="Partnership" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<section class="partners-categories py-5 bg-light">
    <div class="container">
        <!-- Our Partners -->
        <div class="partners-category">
            <div class="category-header">
                <h3>Our Partners</h3>
                <p>Organizations working alongside us to create positive change</p>
            </div>
            <div class="partners-grid">
                <?php
                $stmt = $pdo->query("SELECT * FROM partners ORDER BY created_at DESC");
                $partners = $stmt->fetchAll();

                if(!empty($partners)){
                    foreach($partners as $partner) {
                ?>
                <div class="partner-card-modern">
                    <div class="partner-logo">
                        <?php if(!empty($partner['logo'])): ?>
                            <img src="uploads/partners/<?php echo $partner['logo']; ?>" alt="<?php echo htmlspecialchars($partner['name']); ?>" class="img-fluid">
                        <?php else: ?>
                            <img src="images/logo.png" alt="<?php echo htmlspecialchars($partner['name']); ?>" class="img-fluid">
                        <?php endif; ?>
                    </div>
                    <div class="partner-info">
                        <h4><?php echo htmlspecialchars($partner['name']); ?></h4>
                        <p><?php echo htmlspecialchars(substr($partner['description'], 0, 100)) . '...'; ?></p>
                    </div>
                </div>
                <?php }
                } else {
                    echo '<div class="col-12 text-center"><p class="lead">No partners available at the moment.</p></div>';
                }
                ?>
            </div>
        </div>
    </div>
</section>

<section class="partnership-opportunities py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <h3>Partnership Opportunities</h3>
                <p>We welcome partnerships with organizations that align with our mission. Here are ways we can collaborate:</p>
                <div class="opportunities-list">
                    <div class="opportunity-item">
                        <div class="opportunity-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div class="opportunity-content">
                            <h5>Program Implementation</h5>
                            <p>Joint execution of development programs in communities</p>
                        </div>
                    </div>
                    <div class="opportunity-item">
                        <div class="opportunity-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="opportunity-content">
                            <h5>Funding Support</h5>
                            <p>Financial partnerships to scale our impact</p>
                        </div>
                    </div>
                    <div class="opportunity-item">
                        <div class="opportunity-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="opportunity-content">
                            <h5>Capacity Building</h5>
                            <p>Knowledge sharing and joint training initiatives</p>
                        </div>
                    </div>
                    <div class="opportunity-item">
                        <div class="opportunity-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <div class="opportunity-content">
                            <h5>Advocacy & Awareness</h5>
                            <p>Collaborative campaigns for policy change</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="partnership-form-card">
                    <h4>Become a Partner</h4>
                    <p>Join us in our mission to create lasting positive change across Africa.</p>

                    <?php if(isset($_GET['success'])): ?>
                        <div class="alert alert-success">Thank you for your interest! Your partnership request has been submitted successfully. We'll review it and get back to you soon.</div>
                    <?php endif; ?>

                    <form class="partnership-form" method="POST" action="process-partnership">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <input type="text" class="form-control" name="organization_name" placeholder="Organization Name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <input type="email" class="form-control" name="email" placeholder="Email Address" required>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" name="contact_person" placeholder="Contact Person" required>
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control" name="message" rows="4" placeholder="Tell us about your organization and how you'd like to partner with us" required></textarea>
                        </div>
                        <button type="submit" name="submit_partnership" class="btn btn-modern btn-lg w-100">Submit Partnership Request</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>