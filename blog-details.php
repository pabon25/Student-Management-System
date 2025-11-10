<?php include 'includes/header.php'; ?>

<?php
if(isset($_GET['id'])) {
    $blog_id = $_GET['id'];

    // Get blog details
    $stmt = $pdo->prepare("SELECT blogs.*, admin_users.username as author_name
                          FROM blogs
                          LEFT JOIN admin_users ON blogs.author_id = admin_users.id
                          WHERE blogs.id = ?");
    $stmt->execute([$blog_id]);
    $blog = $stmt->fetch();

    if(!$blog) {
        header('Location: index.php');
        exit();
    }
} else {
    header('Location: index.php');
    exit();
}
?>

<section class="page-header">
    <div class="container">
        <h1><?php echo htmlspecialchars($blog['title']); ?></h1>
        <p class="lead">
            <i class="fas fa-user"></i> <?php echo htmlspecialchars($blog['author_name']); ?> |
            <i class="fas fa-calendar"></i> <?php echo date('F d, Y', strtotime($blog['created_at'])); ?>
        </p>
    </div>
</section>

<section class="blog-detail py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="blog-content-card">
                    <?php if(!empty($blog['image'])): ?>
                        <div class="blog-featured-image mb-4">
                            <img src="uploads/blogs/<?php echo $blog['image']; ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>" class="img-fluid rounded shadow">
                        </div>
                    <?php endif; ?>

                    <div class="blog-content">
                        <?php echo nl2br(htmlspecialchars($blog['content'])); ?>
                    </div>

                    <div class="blog-meta mt-4 pt-4 border-top">
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-0">
                                    <strong>Author:</strong> <?php echo htmlspecialchars($blog['author_name']); ?>
                                </p>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <p class="mb-0">
                                    <strong>Published:</strong> <?php echo date('F d, Y \a\t g:i A', strtotime($blog['created_at'])); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="news" class="btn btn-modern">
                        <i class="fas fa-arrow-left"></i> Back to News
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.blog-content-card {
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.blog-featured-image img {
    width: 100%;
    height: 400px;
    object-fit: cover;
}

.blog-content {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #333;
}

.blog-meta {
    color: #666;
    font-size: 0.9rem;
}
</style>

<?php include 'includes/footer.php'; ?>