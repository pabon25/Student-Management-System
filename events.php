<?php include 'includes/header.php'; ?>

<section class="page-header">
    <div class="container">
        <h1>Our Programs</h1>
        <p class="lead">Join us in our community events and initiatives</p>
    </div>
</section>

<section class="events-section py-5">
    <div class="container">
        <div class="row">
            <?php
            $stmt = $pdo->query("SELECT * FROM events ORDER BY date DESC");
            $events = $stmt->fetchAll();

            if(!empty($events)){
                foreach($events as $event) {
            ?>
            <div class="col-lg-6 col-xl-4 mb-4">
                <div class="event-card-modern">
                    <div class="event-image">
                        <?php if(!empty($event['image'])): ?>
                            <img src="uploads/events/<?php echo $event['image']; ?>" alt="<?php echo $event['title']; ?>" class="img-fluid">
                        <?php else: ?>
                            <img src="images/anim2.jpg" alt="<?php echo $event['title']; ?>" class="img-fluid">
                        <?php endif; ?>
                        <div class="event-date-badge">
                            <span class="day"><?php echo date('d', strtotime($event['date'])); ?></span>
                            <span class="month"><?php echo date('M', strtotime($event['date'])); ?></span>
                        </div>
                    </div>
                    <div class="event-content-modern">
                        <h4 class="event-title"><?php echo htmlspecialchars($event['title']); ?></h4>
                        <div class="event-meta-modern">
                            <span class="meta-item">
                                <i class="fas fa-clock"></i> <?php echo date('h:i A', strtotime($event['time'])); ?>
                            </span>
                            <span class="meta-item">
                                <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['location']); ?>
                            </span>
                        </div>
                        <p class="event-description"><?php echo substr(htmlspecialchars($event['description']), 0, 150) . '...'; ?></p>
                        <a href="#" class="btn btn-modern">Learn More</a>
                    </div>
                </div>
            </div>
            <?php }
            } else {
                echo '<div class="col-12 text-center"><p class="lead">No events available at the moment. Check back soon!</p></div>';
            }
            ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>