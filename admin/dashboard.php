<?php
$page_title = "Admin Dashboard";
require_once '../includes/functions.php';

// Require admin access
requireAdmin();

// Get dashboard statistics
try {
    $db = getDB();
    
    // Get total books
    $stmt = $db->query("SELECT COUNT(*) FROM books WHERE is_active = 1");
    $total_books = $stmt->fetchColumn();
    
    // Get available books
    $stmt = $db->query("SELECT COUNT(*) FROM books WHERE is_active = 1 AND available_copies > 0");
    $available_books = $stmt->fetchColumn();
    
    // Get total users
    $stmt = $db->query("SELECT COUNT(*) FROM users WHERE is_active = 1 AND role = 'user'");
    $total_users = $stmt->fetchColumn();
    
    // Get total categories
    $stmt = $db->query("SELECT COUNT(*) FROM categories");
    $total_categories = $stmt->fetchColumn();
    
    // Get total reservations
    $stmt = $db->query("SELECT COUNT(*) FROM reservations");
    $total_reservations = $stmt->fetchColumn();
    
    // Get active reservations
    $stmt = $db->query("SELECT COUNT(*) FROM reservations WHERE status = 'active'");
    $active_reservations = $stmt->fetchColumn();
    
    // Get recent books
    $stmt = $db->query("SELECT * FROM book_catalog ORDER BY created_at DESC LIMIT 5");
    $recent_books = $stmt->fetchAll();
    
    // Get low stock books (less than 2 available copies)
    $stmt = $db->query("SELECT * FROM book_catalog WHERE available_copies < 2 AND available_copies > 0 ORDER BY available_copies ASC LIMIT 5");
    $low_stock_books = $stmt->fetchAll();
    
    // Get books by category
    $stmt = $db->query("SELECT c.name, COUNT(b.id) as book_count FROM categories c LEFT JOIN books b ON c.id = b.category_id WHERE b.is_active = 1 GROUP BY c.id, c.name ORDER BY book_count DESC");
    $category_stats = $stmt->fetchAll();
    
} catch (Exception $e) {
    error_log("Dashboard error: " . $e->getMessage());
    $total_books = $available_books = $total_users = $total_categories = $total_reservations = $active_reservations = 0;
    $recent_books = $low_stock_books = $category_stats = [];
}

require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-speedometer2"></i> Admin Dashboard</h1>
    <div class="btn-group" role="group">
        <a href="books.php" class="btn btn-primary">
            <i class="bi bi-book"></i> Manage Books
        </a>
        <a href="reservations.php" class="btn btn-outline-primary">
            <i class="bi bi-bookmark"></i> Reservations
        </a>
        <a href="books.php" class="btn btn-outline-primary">
            <i class="bi bi-book"></i> Manage Books
        </a>
        <a href="reservations.php" class="btn btn-outline-primary">
            <i class="bi bi-bookmark"></i> Reservations
        </a>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-2 mb-3">
        <div class="card dashboard-card h-100">
            <div class="card-body text-center">
                <div class="dashboard-stat"><?php echo number_format($total_books); ?></div>
                <div class="dashboard-label">Total Books</div>
                <i class="bi bi-book text-primary" style="font-size: 2rem;"></i>
                <div class="mt-2">
                    <a href="books.php" class="btn btn-sm btn-outline-primary">Manage</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2 mb-3">
        <div class="card dashboard-card h-100">
            <div class="card-body text-center">
                <div class="dashboard-stat"><?php echo number_format($available_books); ?></div>
                <div class="dashboard-label">Available Books</div>
                <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                <div class="mt-2">
                    <a href="books.php?filter=available" class="btn btn-sm btn-outline-success">View</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2 mb-3">
        <div class="card dashboard-card h-100">
            <div class="card-body text-center">
                <div class="dashboard-stat"><?php echo number_format($total_users); ?></div>
                <div class="dashboard-label">Registered Users</div>
                <i class="bi bi-people text-info" style="font-size: 2rem;"></i>
                <div class="mt-2">
                    <a href="books.php" class="btn btn-sm btn-outline-info">Manage</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2 mb-3">
        <div class="card dashboard-card h-100">
            <div class="card-body text-center">
                <div class="dashboard-stat"><?php echo number_format($total_categories); ?></div>
                <div class="dashboard-label">Categories</div>
                <i class="bi bi-tags text-warning" style="font-size: 2rem;"></i>
                <div class="mt-2">
                    <a href="books.php" class="btn btn-sm btn-outline-warning">Manage</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2 mb-3">
        <div class="card dashboard-card h-100">
            <div class="card-body text-center">
                <div class="dashboard-stat"><?php echo number_format($total_reservations); ?></div>
                <div class="dashboard-label">Total Reservations</div>
                <i class="bi bi-bookmark text-secondary" style="font-size: 2rem;"></i>
                <div class="mt-2">
                    <a href="reservations.php" class="btn btn-sm btn-outline-secondary">View All</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2 mb-3">
        <div class="card dashboard-card h-100">
            <div class="card-body text-center">
                <div class="dashboard-stat"><?php echo number_format($active_reservations); ?></div>
                <div class="dashboard-label">Active Reservations</div>
                <i class="bi bi-clock text-warning" style="font-size: 2rem;"></i>
                <div class="mt-2">
                    <a href="reservations.php?status=active" class="btn btn-sm btn-outline-warning">View Active</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Books -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recently Added Books</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($recent_books)): ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($recent_books as $book): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-start">
                        <div class="ms-2 me-auto">
                            <div class="fw-bold"><?php echo htmlspecialchars($book['title']); ?></div>
                            <small class="text-muted">
                                by <?php echo htmlspecialchars($book['author']); ?> • 
                                <?php echo htmlspecialchars($book['category_name'] ?? 'Uncategorized'); ?>
                            </small>
                        </div>
                        <span class="badge bg-primary rounded-pill">
                            <?php echo $book['available_copies']; ?>/<?php echo $book['total_copies']; ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-center mt-3">
                    <a href="books.php" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-arrow-right"></i> View All Books
                    </a>
                </div>
                <?php else: ?>
                <p class="text-muted text-center">No books found.</p>
                <div class="text-center">
                    <a href="book_add.php" class="btn btn-primary">
                        <i class="bi bi-plus"></i> Add First Book
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Low Stock Alert -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-exclamation-triangle text-warning"></i> Low Stock Alert</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($low_stock_books)): ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($low_stock_books as $book): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-start">
                        <div class="ms-2 me-auto">
                            <div class="fw-bold"><?php echo htmlspecialchars($book['title']); ?></div>
                            <small class="text-muted">
                                by <?php echo htmlspecialchars($book['author']); ?>
                            </small>
                        </div>
                        <span class="badge bg-warning rounded-pill">
                            <?php echo $book['available_copies']; ?> left
                        </span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-center mt-3">
                    <a href="books.php?filter=low_stock" class="btn btn-outline-warning btn-sm">
                        <i class="bi bi-arrow-right"></i> View All Low Stock
                    </a>
                </div>
                <?php else: ?>
                <p class="text-muted text-center">All books are well stocked!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Category Statistics -->
<?php if (!empty($category_stats)): ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Books by Category</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php foreach ($category_stats as $stat): ?>
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="d-flex justify-content-between align-items-center p-2 border rounded">
                            <span class="fw-bold"><?php echo htmlspecialchars($stat['name']); ?></span>
                            <span class="badge bg-secondary"><?php echo number_format($stat['book_count']); ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-center mt-3">
                    <a href="books.php" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-arrow-right"></i> Manage Books
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>

