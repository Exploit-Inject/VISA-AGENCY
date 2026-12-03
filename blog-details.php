<?php
/**
 * Single Blog Post Details Page - AeroVisa & Travels
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

// Validate and parse blog slug
$blog_slug = isset($_GET['slug']) ? clean($_GET['slug']) : '';

if (empty($blog_slug)) {
    header("Location: " . BASE_URL . "blog.php");
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT b.*, c.name as category_name, c.slug as category_slug 
                           FROM blogs b 
                           LEFT JOIN blog_categories c ON b.category_id = c.id 
                           WHERE b.slug = ? AND b.status = 'Published'");
    $stmt->execute([$blog_slug]);
    $blog = $stmt->fetch();
} catch (PDOException $e) {
    error_log("Failed to fetch blog post details: " . $e->getMessage());
    $blog = false;
}

if (!$blog) {
    // If post not found, render a custom 404 message
    $page_title = "Article Not Found";
    require_once __DIR__ . '/includes/header.php';
    echo '
    <section class="section-padding text-center">
        <div class="container py-5">
            <i class="bi bi-file-earmark-break text-danger display-1 mb-4"></i>
            <h2 class="fw-bold">Article Not Found</h2>
            <p class="text-muted mb-4">The article you requested could not be retrieved or has been archived by the administrator.</p>
            <a href="' . BASE_URL . 'blog" class="btn btn-primary-custom px-4 py-2 text-white">Back to Blog List</a>
        </div>
    </section>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// Map SEO details
$page_title = clean($blog['title']);
$meta_description = !empty($blog['meta_description']) ? clean($blog['meta_description']) : substr(strip_tags($blog['content']), 0, 150);
$page_og_image = !empty($blog['featured_image']) ? BASE_URL . clean($blog['featured_image']) : '';

require_once __DIR__ . '/includes/header.php';

// Fetch sidebar parameters
try {
    $categories = $pdo->query("SELECT c.*, COUNT(b.id) as post_count FROM blog_categories c LEFT JOIN blogs b ON b.category_id = c.id WHERE b.status = 'Published' GROUP BY c.id ORDER BY c.name ASC")->fetchAll();
    $recent_posts = $pdo->query("SELECT id, title, slug, created_at, featured_image FROM blogs WHERE status = 'Published' ORDER BY created_at DESC LIMIT 5")->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to load blog sidebar params: " . $e->getMessage());
    $categories = [];
    $recent_posts = [];
}
?>

<!-- Header Banner -->
<section class="py-8 sm:py-10 lg:py-12 bg-soft border-bottom">
    <div class="container px-3 sm:px-4">
        <div class="w-full">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-3 flex-wrap">
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>blog">Blog</a></li>
                    <?php if (!empty($blog['category_name'])): ?>
                        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>blog.php?category=<?php echo clean($blog['category_slug']); ?>"><?php echo clean($blog['category_name']); ?></a></li>
                    <?php endif; ?>
                </ol>
            </nav>
            <h1 class="fw-bold text-2xl sm:text-3xl lg:text-5xl mb-3 leading-tight max-w-4xl"><?php echo clean($blog['title']); ?></h1>
            
            <div class="flex flex-wrap items-center gap-2 sm:gap-3 text-muted small">
                <span><i class="bi bi-calendar3 me-2"></i><?php echo date('F d, Y', strtotime($blog['created_at'])); ?></span>
                <span>•</span>
                <span><i class="bi bi-tag me-2"></i><?php echo !empty($blog['category_name']) ? clean($blog['category_name']) : 'Uncategorized'; ?></span>
            </div>
        </div>
    </div>
</section>

<!-- Blog Single Details Layout -->
<section class="section-padding">
    <div class="container px-3 sm:px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
            
            <!-- Left Column: Article Body Content -->
            <div class="lg:col-span-8 min-w-0">
                <article class="blog-details-post">
                    
                    <!-- Featured Image -->
                    <div class="mb-4 shadow-sm rounded-2xl overflow-hidden">
                        <?php if (!empty($blog['featured_image']) && file_exists(__DIR__ . '/' . $blog['featured_image'])): ?>
                            <img src="<?php echo BASE_URL . clean($blog['featured_image']); ?>" class="w-full h-auto max-h-[240px] sm:max-h-[380px] lg:max-h-[480px] object-cover mb-0" alt="<?php echo clean($blog['title']); ?>" width="800" height="480">
                        <?php else: ?>
                            <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=800&q=80" class="w-full h-auto max-h-[240px] sm:max-h-[380px] lg:max-h-[480px] object-cover mb-0" alt="<?php echo clean($blog['title']); ?>" width="800" height="480">
                        <?php endif; ?>
                    </div>

                    <!-- Article Main Body (Rich HTML Text) -->
                    <div class="blog-details-content lh-lg mt-4 text-dark">
                        <?php 
                        // HTML content is saved via Admin TinyMCE/Quill. Clean output of basic scripting threats.
                        // We output HTML directly since it supports text alignments, images, bold text, lists, etc.
                        echo $blog['content']; 
                        ?>
                    </div>

                    <!-- Article Tags & Social Shares -->
                    <div class="flex flex-col sm:flex-row flex-wrap justify-between items-start sm:items-center gap-4 border-top border-bottom py-4 my-8">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="small fw-semibold text-muted"><i class="bi bi-tags me-1"></i>Tags:</span>
                            <?php 
                            if (!empty($blog['tags'])):
                                $tags = explode(',', $blog['tags']);
                                foreach ($tags as $tag):
                            ?>
                                    <span class="badge bg-green text-dark rounded-sm px-2 py-1 small"><?php echo clean(trim($tag)); ?></span>
                            <?php 
                                endforeach;
                            endif; 
                            ?>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="small fw-semibold text-muted">Share:</span>
                            <!-- Twitter -->
                            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode($current_url); ?>&text=<?php echo urlencode($blog['title']); ?>" target="_blank" rel="noopener" class="btn btn-light border rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;" aria-label="Share on Twitter"><i class="bi bi-twitter-x"></i></a>
                            <!-- Facebook -->
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($current_url); ?>" target="_blank" rel="noopener" class="btn btn-light border rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;" aria-label="Share on Facebook"><i class="bi bi-facebook"></i></a>
                            <!-- LinkedIn -->
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode($current_url); ?>" target="_blank" rel="noopener" class="btn btn-light border rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;" aria-label="Share on LinkedIn"><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Right Column: Sidebar -->
            <div class="lg:col-span-4 min-w-0">
                
                <!-- Widget: Search -->
                <div class="blog-sidebar-widget shadow-sm bg-light">
                    <h2 class="fw-bold fs-5">Search Blogs</h2>
                    <form action="<?php echo BASE_URL; ?>blog.php" method="GET">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control form-control-custom" placeholder="Keywords...">
                            <button class="btn btn-primary" type="submit" style="background-color: var(--primary); border: none; border-radius: 0 8px 8px 0;" aria-label="Search"><i class="bi bi-search"></i></button>
                        </div>
                    </form>
                </div>

                <!-- Widget: Categories -->
                <div class="blog-sidebar-widget shadow-sm bg-light">
                    <h2 class="fw-bold fs-5">Categories</h2>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($categories as $cat): ?>
                            <li class="mb-2 pb-2 border-bottom">
                                <a href="<?php echo BASE_URL; ?>blog.php?category=<?php echo clean($cat['slug']); ?>" class="text-dark d-flex justify-content-between align-items-center <?php echo $blog['category_slug'] === $cat['slug'] ? 'text-primary fw-bold' : ''; ?>">
                                    <span><?php echo clean($cat['name']); ?></span>
                                    <span class="badge bg-white text-dark border rounded-pill"><?php echo $cat['post_count']; ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Widget: Recent Posts -->
                <div class="blog-sidebar-widget shadow-sm bg-light">
                    <h2 class="fw-bold fs-5">Recent Articles</h2>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($recent_posts as $post): ?>
                            <li class="d-flex align-items-center mb-3">
                                <div style="width: 60px; height: 60px; overflow: hidden; border-radius: 8px;" class="me-3 flex-shrink-0">
                                    <?php if (!empty($post['featured_image']) && file_exists(__DIR__ . '/' . $post['featured_image'])): ?>
                                        <img src="<?php echo BASE_URL . clean($post['featured_image']); ?>" style="width: 100%; height: 100%; object-fit: cover;" alt="" width="60" height="60">
                                    <?php else: ?>
                                        <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=100&q=80" style="width: 100%; height: 100%; object-fit: cover;" alt="" width="60" height="60">
                                    <?php endif; ?>
                                </div>
                                <div class="lh-sm">
                                    <a href="<?php echo BASE_URL; ?>blog/<?php echo clean($post['slug']); ?>" class="text-dark small fw-semibold d-block mb-1"><?php echo clean($post['title']); ?></a>
                                    <span class="text-muted small" style="font-size: 0.75rem;"><i class="bi bi-calendar3 me-1"></i><?php echo date('M d, Y', strtotime($post['created_at'])); ?></span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

            </div>

        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
