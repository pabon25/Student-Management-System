<?php include 'includes/header.php'; ?>

<section class="page-header">
    <div class="container">
        <h1>Our Impact</h1>
        <p class="lead">Creating lasting change in communities across Africa</p>
    </div>
</section>

<section class="impact-stats-section py-5">
    <div class="container">
        <div class="impact-stats-grid">
            <div class="impact-stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number">
                    <span class="counter">50,000+</span>
                </div>
                <div class="stat-label">Lives Impacted</div>
            </div>
            <div class="impact-stat-card">
                <div class="stat-icon">
                    <i class="fas fa-project-diagram"></i>
                </div>
                <div class="stat-number">
                    <span class="counter">100+</span>
                </div>
                <div class="stat-label">Projects Completed</div>
            </div>
            <div class="impact-stat-card">
                <div class="stat-icon">
                    <i class="fas fa-globe-africa"></i>
                </div>
                <div class="stat-number">
                    <span class="counter">15</span>
                </div>
                <div class="stat-label">Countries Reached</div>
            </div>
            <div class="impact-stat-card">
                <div class="stat-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <div class="stat-number">
                    <span class="counter">1000+</span>
                </div>
                <div class="stat-label">Volunteers Engaged</div>
            </div>
        </div>
    </div>
</section>

<section class="impact-stories-section py-5 bg-light">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2>Success Stories</h2>
            <p class="lead">Real stories of transformation and hope from communities we've served</p>
        </div>

        <div class="impact-stories-grid">
            <!-- Story 1 -->
            <div class="impact-story-card">
                <div class="story-image">
                    <img src="images/anim7.jpg" alt="Education Impact" class="img-fluid">
                    <div class="story-category">Education</div>
                </div>
                <div class="story-content">
                    <h4>Transforming Education in Rural Communities</h4>
                    <div class="story-location">
                        <i class="fas fa-map-marker-alt"></i> Rural Tanzania
                    </div>
                    <p>Through our educational initiatives, we've helped establish 10 new schools and improved facilities in 20 existing schools, providing quality education to over 5,000 children in rural Tanzania.</p>
                    <div class="story-metrics">
                        <div class="metric">
                            <span class="metric-value">75%</span>
                            <span class="metric-label">Enrollment Increase</span>
                        </div>
                        <div class="metric">
                            <span class="metric-value">1:30</span>
                            <span class="metric-label">Teacher-Student Ratio</span>
                        </div>
                        <div class="metric">
                            <span class="metric-value">15</span>
                            <span class="metric-label">Computer Labs</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Story 2 -->
            <div class="impact-story-card">
                <div class="story-image">
                    <img src="images/anim8.jpg" alt="Healthcare Impact" class="img-fluid">
                    <div class="story-category">Healthcare</div>
                </div>
                <div class="story-content">
                    <h4>Improving Healthcare Access</h4>
                    <div class="story-location">
                        <i class="fas fa-map-marker-alt"></i> Rural Kenya
                    </div>
                    <p>Our mobile health clinics have brought essential healthcare services to remote communities, serving over 10,000 patients and providing vital maternal care services.</p>
                    <div class="story-metrics">
                        <div class="metric">
                            <span class="metric-value">40%</span>
                            <span class="metric-label">Mortality Reduction</span>
                        </div>
                        <div class="metric">
                            <span class="metric-value">25</span>
                            <span class="metric-label">Villages Served</span>
                        </div>
                        <div class="metric">
                            <span class="metric-value">100</span>
                            <span class="metric-label">Health Workers</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Story 3 -->
            <div class="impact-story-card">
                <div class="story-image">
                    <img src="images/anim9.jpg" alt="Peace Building Impact" class="img-fluid">
                    <div class="story-category">Peace Building</div>
                </div>
                <div class="story-content">
                    <h4>Building Peace Through Youth Engagement</h4>
                    <div class="story-location">
                        <i class="fas fa-map-marker-alt"></i> Rwanda
                    </div>
                    <p>Our youth peace ambassador program has trained over 500 young leaders in conflict resolution and community building, creating lasting impact in their communities.</p>
                    <div class="story-metrics">
                        <div class="metric">
                            <span class="metric-value">25</span>
                            <span class="metric-label">Peace Clubs</span>
                        </div>
                        <div class="metric">
                            <span class="metric-value">60%</span>
                            <span class="metric-label">Conflict Reduction</span>
                        </div>
                        <div class="metric">
                            <span class="metric-value">15</span>
                            <span class="metric-label">Exchange Programs</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="testimonials-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2>What People Say</h2>
            <p class="lead">Hear from the communities and individuals we've impacted</p>
        </div>

        <div class="testimonials-carousel">
            <?php
            $stmt = $pdo->query("SELECT * FROM testimonials ORDER BY is_featured DESC, created_at DESC");
            $testimonials = $stmt->fetchAll();

            if(!empty($testimonials)){
                foreach($testimonials as $testimonial) {
            ?>
            <div class="testimonial-item">
                <div class="testimonial-card-modern">
                    <div class="testimonial-avatar">
                        <?php if(!empty($testimonial['image'])): ?>
                            <img src="uploads/testimonials/<?php echo $testimonial['image']; ?>" alt="<?php echo $testimonial['name']; ?>" class="img-fluid rounded-circle">
                        <?php else: ?>
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($testimonial['name']); ?>&size=80&background=228B22&color=fff&font-size=0.6" alt="<?php echo $testimonial['name']; ?>" class="img-fluid rounded-circle">
                        <?php endif; ?>
                    </div>
                    <div class="testimonial-content">
                        <p>"<?php echo htmlspecialchars($testimonial['message']); ?>"</p>
                        <div class="testimonial-rating">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star<?php echo $i <= $testimonial['rating'] ? '' : '-o'; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <div class="testimonial-author">
                            <strong><?php echo htmlspecialchars($testimonial['name']); ?></strong>
                            <span><?php echo htmlspecialchars($testimonial['role']); ?>, <?php echo htmlspecialchars($testimonial['location']); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php }
            } else {
                echo '<div class="col-12 text-center"><p class="lead">No testimonials available at the moment.</p></div>';
            }
            ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
