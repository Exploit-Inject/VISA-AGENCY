<?php
/**
 * Blog Listing Page - AeroVisa & Travels
 */

define('SECURE_ACCESS', true);
$page_title = "Travel Blog";
$active_page = "blog";

require_once __DIR__ . '/includes/header.php';

// Parse query variables
$search_query = isset($_GET['search']) ? clean($_GET['search']) : '';
$category_slug = isset($_GET['category']) ? clean($_GET['category']) : '';

// 1. Fetch Blog Categories for Sidebar & Filtering
try {
    $cat_stmt = $pdo->query("SELECT c.*, COUNT(b.id) as post_count FROM blog_categories c LEFT JOIN blogs b ON b.category_id = c.id WHERE b.status = 'Published' GROUP BY c.id ORDER BY c.name ASC");
    $categories = $cat_stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to fetch blog categories: " . $e->getMessage());
    $categories = [];
}

// 2. Fetch Blog Posts based on Filters
try {
    $sql = "SELECT b.*, c.name as category_name, c.slug as category_slug 
            FROM blogs b 
            LEFT JOIN blog_categories c ON b.category_id = c.id 
            WHERE b.status = 'Published'";
    $params = [];

    if (!empty($search_query)) {
        $sql .= " AND (b.title LIKE ? OR b.content LIKE ? OR b.tags LIKE ?)";
        $search_term = "%$search_query%";
        $params[] = $search_term;
        $params[] = $search_term;
        $params[] = $search_term;
    }

    if (!empty($category_slug)) {
        $sql .= " AND c.slug = ?";
        $params[] = $category_slug;
    }

    $sql .= " ORDER BY b.created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $blogs = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to fetch blog posts: " . $e->getMessage());
    $blogs = [];
}

// 3. Fetch Recent Posts for Sidebar
try {
    $recent_stmt = $pdo->query("SELECT id, title, slug, created_at, featured_image FROM blogs WHERE status = 'Published' ORDER BY created_at DESC LIMIT 5");
    $recent_posts = $recent_stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to fetch recent blogs: " . $e->getMessage());
    $recent_posts = [];
}
?>

<!-- Header Banner -->
<section class="py-8 sm:py-12 lg:py-14 text-center bg-soft border-bottom">
    <div class="container px-3 sm:px-4 py-2">
        <span class="text-primary-color uppercase fw-bold small tracking-widest d-block mb-2">Travel Chronicles</span>
        <h1 class="fw-bold text-2xl sm:text-4xl lg:text-5xl mb-3"><?php echo clean($site_name); ?> Chronicles & Guides</h1>
        <p class="text-muted max-w-lg mx-auto mb-0 text-sm sm:text-base">Immigration secrets, flight mapping tips, and destination insights written by our travel writers.</p>
    </div>
</section>

<!-- Blog Section -->
<section class="section-padding">
    <div class="container px-3 sm:px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
            
            <!-- Left Column: Blog Grid List -->
            <div class="lg:col-span-8">
                <?php if (!empty($blogs)): ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 lg:gap-6">
                        <?php foreach ($blogs as $blog): ?>
                            <div class="h-full">
                                <div class="blog-card flex flex-col">
                                    <div class="blog-card-img-wrapper">
                                        <?php if (!empty($blog['featured_image']) && file_exists(__DIR__ . '/' . $blog['featured_image'])): ?>
                                            <img src="<?php echo clean($blog['featured_image']); ?>" class="blog-card-img" alt="<?php echo clean($blog['title']); ?>" width="360" height="220">
                                        <?php else: ?>
                                            <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=600&q=80" class="blog-card-img" alt="<?php echo clean($blog['title']); ?>" width="360" height="220">
                                        <?php endif; ?>
                                    </div>
                                    <div class="blog-card-content flex flex-col flex-grow p-4 sm:p-5 lg:p-6">
                                        <div class="flex flex-wrap justify-between items-center gap-2 mb-2">
                                            <span class="blog-date mb-0"><i class="bi bi-calendar3 me-1"></i><?php echo date('M d, Y', strtotime($blog['created_at'])); ?></span>
                                            <?php if (!empty($blog['category_name'])): ?>
                                                <span class="badge bg-green text-dark rounded-sm font-medium text-xs"><?php echo clean($blog['category_name']); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <h3 class="blog-title fw-bold text-lg sm:text-xl mb-3">
                                            <a href="blog/<?php echo clean($blog['slug']); ?>"><?php echo clean($blog['title']); ?></a>
                                        </h3>
                                        <p class="text-muted small mb-4"><?php echo substr(strip_tags($blog['content']), 0, 120) . '...'; ?></p>
                                        <a href="blog/<?php echo clean($blog['slug']); ?>" class="text-primary-color fw-semibold small mt-auto">Read More <span class="visually-hidden">about <?php echo clean($blog['title']); ?></span> <i class="bi bi-arrow-right ms-1"></i></a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-journal-x text-muted display-3 mb-3 d-block"></i>
                        <h4 class="fw-bold">No Articles Found</h4>
                        <p class="text-muted">No articles matched your criteria. Try adjusting your search query or Category filters.</p>
                        <a href="blog" class="btn btn-secondary-custom mt-3">Reset Filters</a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right Column: Sidebar -->
            <div class="lg:col-span-4">
                
                <!-- Widget: Search -->
                <div class="blog-sidebar-widget shadow-sm bg-light">
                    <h2 class="fw-bold fs-5">Search Blogs</h2>
                    <form action="blog.php" method="GET">
                        <?php if (!empty($category_slug)): ?>
                            <input type="hidden" name="category" value="<?php echo $category_slug; ?>">
                        <?php endif; ?>
                        <div class="input-group">
                            <input type="text" name="search" class="form-control form-control-custom" placeholder="Keywords..." value="<?php echo $search_query; ?>">
                            <button class="btn btn-primary" type="submit" style="background-color: var(--primary); border: none; border-radius: 0 8px 8px 0;" aria-label="Search"><i class="bi bi-search"></i></button>
                        </div>
                    </form>
                </div>

                <!-- Widget: Categories -->
                <div class="blog-sidebar-widget shadow-sm bg-light">
                    <h2 class="fw-bold fs-5">Categories</h2>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2 pb-2 border-bottom">
                            <a href="blog.php" class="text-dark d-flex justify-content-between align-items-center">
                                <span>All Articles</span>
                                <span class="badge bg-secondary rounded-pill">Total</span>
                            </a>
                        </li>
                        <?php foreach ($categories as $cat): ?>
                            <li class="mb-2 pb-2 border-bottom">
                                <a href="blog.php?category=<?php echo clean($cat['slug']); ?>" class="text-dark d-flex justify-content-between align-items-center <?php echo $category_slug === $cat['slug'] ? 'text-primary fw-bold' : ''; ?>">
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
                                        <img src="<?php echo clean($post['featured_image']); ?>" style="width: 100%; height: 100%; object-fit: cover;" alt="" width="60" height="60">
                                    <?php else: ?>
                                        <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=100&q=80" style="width: 100%; height: 100%; object-fit: cover;" alt="" width="60" height="60">
                                    <?php endif; ?>
                                </div>
                                <div class="lh-sm">
                                    <a href="blog/<?php echo clean($post['slug']); ?>" class="text-dark small fw-semibold d-block mb-1"><?php echo clean($post['title']); ?></a>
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
