<?php include 'includes/header.php'; ?>

<section class="page-header">
    <div class="container">
        <h1>News & Updates</h1>
        <p class="lead">Latest news, announcements, and event highlights from APAD</p>
    </div>
</section>

<section class="news-section py-5">
    <div class="container">
        <div class="row">
            <?php
            // pagination setup
            $perPage = 6;
            $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
            $offset = ($page - 1) * $perPage;

            $totalStmt = $pdo->query("SELECT COUNT(*) as cnt FROM blogs");
            $total = $totalStmt->fetch()['cnt'] ?? 0;

            if($total > 0) {
                $stmt = $pdo->prepare("SELECT blogs.*, admin_users.username as author_name FROM blogs LEFT JOIN admin_users ON blogs.author_id = admin_users.id ORDER BY created_at DESC LIMIT ? OFFSET ?");
                $stmt->bindValue(1, $perPage, PDO::PARAM_INT);
                $stmt->bindValue(2, $offset, PDO::PARAM_INT);
                $stmt->execute();

                while($blog = $stmt->fetch()){
            ?>
            <div class="col-lg-6 col-xl-4 mb-4">
                <div class="news-card-modern">
                    <div class="news-image">
                        <?php if(!empty($blog['image'])): ?>
                            <img loading="lazy" src="uploads/blogs/<?php echo htmlspecialchars($blog['image']); ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>" class="img-fluid">
                        <?php else: ?>
                            <img src="images/anim7.jpg" alt="<?php echo htmlspecialchars($blog['title']); ?>" class="img-fluid">
                        <?php endif; ?>
                        <div class="news-date-overlay">
                            <span class="date-day"><?php echo date('d', strtotime($blog['created_at'])); ?></span>
                            <span class="date-month"><?php echo date('M', strtotime($blog['created_at'])); ?></span>
                        </div>
                    </div>
                    <div class="news-content-modern">
                        <div class="news-meta">
                            <span class="author">
                                <i class="fas fa-user"></i> <?php echo htmlspecialchars($blog['author_name'] ?? 'APAD Team'); ?>
                            </span>
                            <span class="date">
                                <i class="far fa-calendar-alt"></i> <?php echo date('F d, Y', strtotime($blog['created_at'])); ?>
                            </span>
                        </div>
                        <h4 class="news-title"><?php echo htmlspecialchars($blog['title']); ?></h4>
                        <p class="news-excerpt"><?php echo substr(strip_tags($blog['content']), 0, 150) . '...'; ?></p>
                        <a href="blog-details?id=<?php echo $blog['id']; ?>" class="btn btn-modern">Read More</a>
                    </div>
                </div>
            </div>
            <?php }
            } else {
                echo '<div class="col-12 text-center"><p class="lead">No news articles available at the moment. Check back soon!</p></div>';
            }
            ?>
        </div>

        <!-- Pagination -->
        <?php
        if($total > 0) {
            $totalPages = ceil($total / $perPage);
            if($totalPages > 1){
        ?>
        <nav class="mt-5">
            <ul class="pagination justify-content-center">
                <?php for($p=1; $p<=$totalPages; $p++): ?>
                    <li class="page-item<?php echo $p === $page ? ' active' : ''; ?>">
                        <a class="page-link" href="news.php?page=<?php echo $p; ?>"><?php echo $p; ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php
            }
        }
        ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
