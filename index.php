<?php
$page_title = "Home";
require_once 'includes/functions.php';

// Get some statistics for the homepage
try {
    $db = getDB();
    
    // Get total books count
    $stmt = $db->query("SELECT COUNT(*) FROM books WHERE is_active = 1");
    $total_books = $stmt->fetchColumn();
    
    // Get available books count
    $stmt = $db->query("SELECT COUNT(*) FROM books WHERE is_active = 1 AND available_copies > 0");
    $available_books = $stmt->fetchColumn();
    
    // Get total categories
    $stmt = $db->query("SELECT COUNT(*) FROM categories");
    $total_categories = $stmt->fetchColumn();
    
    // Get recent books (last 5 added)
    $stmt = $db->query("SELECT * FROM book_catalog ORDER BY created_at DESC LIMIT 5");
    $recent_books = $stmt->fetchAll();
    
    // Get popular categories
    $stmt = $db->query("SELECT c.name, COUNT(b.id) as book_count FROM categories c LEFT JOIN books b ON c.id = b.category_id WHERE b.is_active = 1 GROUP BY c.id, c.name ORDER BY book_count DESC LIMIT 6");
    $popular_categories = $stmt->fetchAll();
    
} catch (Exception $e) {
    error_log("Homepage stats error: " . $e->getMessage());
    $total_books = $available_books = $total_categories = 0;
    $recent_books = $popular_categories = [];
}

require_once 'includes/header.php';
?>

<!-- Hero Section -->
<div class="row mb-5">
    <div class="col-12">
        <div class="card border-0 position-relative overflow-hidden">
            <div class="card-body text-center py-5 px-4" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));">
                <!-- Background Pattern -->
                <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10">
                    <div class="d-flex justify-content-center align-items-center h-100">
                        <i class="bi bi-book" style="font-size: 20rem;"></i>
                    </div>
                </div>
                
                <div class="position-relative">
                    <div class="mb-4">
                        <div class="bg-white bg-opacity-20 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-book text-white" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                    
                    <h1 class="display-4 fw-bold text-white mb-3">
                        Welcome to <?php echo APP_NAME; ?>
                    </h1>
                    
                    <p class="lead text-white-50 mb-4 fs-5">
                        Discover, explore, and manage your digital library with ease. 
                        Browse through our extensive collection of books across various categories.
                    </p>
                    
                    <?php if (!isLoggedIn()): ?>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="register.php" class="btn btn-light btn-lg px-4 py-3 fw-semibold">
                            <i class="bi bi-person-plus me-2"></i> Get Started
                        </a>
                        <a href="catalog.php" class="btn btn-outline-light btn-lg px-4 py-3 fw-semibold">
                            <i class="bi bi-book-half me-2"></i> Browse Books
                        </a>
                    </div>
                    <?php else: ?>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="catalog.php" class="btn btn-light btn-lg px-4 py-3 fw-semibold">
                            <i class="bi bi-book-half me-2"></i> Browse Books
                        </a>
                        <?php if (isAdmin()): ?>
                        <a href="admin/dashboard.php" class="btn btn-outline-light btn-lg px-4 py-3 fw-semibold">
                            <i class="bi bi-gear me-2"></i> Admin Dashboard
                        </a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Section -->
<div class="row mb-5 g-4">
    <div class="col-lg-3 col-md-6">
        <div class="card dashboard-card h-100 border-0">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="bi bi-book text-primary" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <div class="dashboard-stat mb-2"><?php echo number_format($total_books); ?></div>
                <div class="dashboard-label">Total Books</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card dashboard-card h-100 border-0">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="bi bi-check-circle text-success" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <div class="dashboard-stat mb-2"><?php echo number_format($available_books); ?></div>
                <div class="dashboard-label">Available Books</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card dashboard-card h-100 border-0">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="bi bi-tags text-info" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <div class="dashboard-stat mb-2"><?php echo number_format($total_categories); ?></div>
                <div class="dashboard-label">Categories</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card dashboard-card h-100 border-0">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="bi bi-bookmark text-warning" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <div class="dashboard-stat mb-2"><?php echo number_format($total_books - $available_books); ?></div>
                <div class="dashboard-label">Reserved Books</div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Books Section -->
<?php if (!empty($recent_books)): ?>
<div class="row mb-5">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">
                <i class="bi bi-clock-history text-primary me-2"></i> Recently Added Books
            </h2>
            <a href="catalog.php" class="btn btn-outline-primary">
                <i class="bi bi-arrow-right me-1"></i> View All
            </a>
        </div>
        <div class="row g-4">
            <?php foreach ($recent_books as $book): ?>
            <div class="col-lg-4 col-md-6">
                <div class="card book-card h-100 border-0">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start justify-content-between mb-3">
                            <div class="bg-primary bg-opacity-10 rounded p-2">
                                <i class="bi bi-book text-primary"></i>
                            </div>
                            <span class="book-availability <?php echo $book['available_copies'] > 0 ? 'availability-available' : 'availability-unavailable'; ?>">
                                <?php echo $book['available_copies'] > 0 ? 'Available' : 'Not Available'; ?>
                            </span>
                        </div>
                        
                        <h5 class="card-title mb-2"><?php echo htmlspecialchars($book['title']); ?></h5>
                        <h6 class="card-subtitle mb-3">by <?php echo htmlspecialchars($book['author']); ?></h6>
                        
                        <div class="mb-3">
                            <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                <i class="bi bi-tag me-1"></i> <?php echo htmlspecialchars($book['category_name'] ?? 'Uncategorized'); ?>
                            </span>
                        </div>
                        
                        <?php if (!empty($book['description'])): ?>
                        <p class="card-text text-muted mb-3"><?php echo htmlspecialchars(truncateText($book['description'], 120)); ?></p>
                        <?php endif; ?>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="bi bi-calendar me-1"></i> Added <?php echo formatDate($book['created_at'], 'M j'); ?>
                            </small>
                            <a href="book_details.php?id=<?php echo $book['id']; ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye me-1"></i> View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Categories Section -->
<?php if (!empty($popular_categories)): ?>
<div class="row mb-5">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">
                <i class="bi bi-tags text-primary me-2"></i> Browse by Category
            </h2>
            <a href="catalog.php" class="btn btn-outline-primary">
                <i class="bi bi-arrow-right me-1"></i> View All
            </a>
        </div>
        <div class="row g-4">
            <?php foreach ($popular_categories as $category): ?>
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="bi bi-tag text-primary" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                        <h5 class="card-title text-primary mb-2"><?php echo htmlspecialchars($category['name']); ?></h5>
                        <p class="card-text mb-3">
                            <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                <?php echo number_format($category['book_count']); ?> books
                            </span>
                        </p>
                        <a href="catalog.php?category=<?php echo urlencode($category['name']); ?>" 
                           class="btn btn-outline-primary">
                            <i class="bi bi-arrow-right me-1"></i> Browse
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Features Section -->
<div class="row mb-5">
    <div class="col-12">
        <h2 class="text-center mb-5">
            <i class="bi bi-star text-primary me-2"></i> Why Choose Our Library?
        </h2>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 text-center">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="bi bi-search text-primary" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                        <h5 class="card-title">Advanced Search</h5>
                        <p class="card-text text-muted">Find books by title, author, or category with our powerful search functionality.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 text-center">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="bi bi-phone text-success" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                        <h5 class="card-title">Mobile Friendly</h5>
                        <p class="card-text text-muted">Access your library from any device with our responsive design.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 text-center">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="bi bi-shield-check text-warning" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                        <h5 class="card-title">Secure</h5>
                        <p class="card-text text-muted">Your data is protected with industry-standard security measures.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 text-center">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="bi bi-lightning text-info" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                        <h5 class="card-title">Fast & Reliable</h5>
                        <p class="card-text text-muted">Quick access to your favorite books with minimal loading times.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!isLoggedIn()): ?>
<!-- Call to Action -->
<div class="row">
    <div class="col-12">
        <div class="card border-0" style="background: linear-gradient(135deg, var(--light-color), #e2e8f0);">
            <div class="card-body text-center py-5 px-4">
                <h3 class="mb-3">Ready to Get Started?</h3>
                <p class="lead mb-4 text-muted">Join our library community and start exploring our vast collection of books.</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="register.php" class="btn btn-primary btn-lg px-4 py-3 fw-semibold">
                        <i class="bi bi-person-plus me-2"></i> Register Now
                    </a>
                    <a href="login.php" class="btn btn-outline-primary btn-lg px-4 py-3 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>

