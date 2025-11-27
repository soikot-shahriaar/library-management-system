<?php
$page_title = "Browse Books";
require_once 'includes/functions.php';

// Get search parameters
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));

// Get books and count
$books = searchBooks($search, $category, $page);
$total_books = countBooks($search, $category);

// Calculate pagination
$total_pages = ceil($total_books / BOOKS_PER_PAGE);

// Get categories for filter
$categories = getCategories();

require_once 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-book-half"></i> Browse Books</h1>
    <?php if (isLoggedIn()): ?>
    <div class="btn-group" role="group">
        <?php if (isAdmin()): ?>
        <a href="admin/books.php" class="btn btn-outline-primary">
            <i class="bi bi-gear"></i> Manage Books
        </a>
        <?php endif; ?>
        <a href="user/reservations.php" class="btn btn-outline-info">
            <i class="bi bi-bookmark"></i> My Reservations
        </a>
    </div>
    <?php endif; ?>
</div>

<!-- Search and Filter -->
<div class="search-container">
    <form method="GET" id="searchForm" class="row g-3">
        <div class="col-md-6">
            <label for="searchInput" class="form-label">Search Books</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control" id="searchInput" name="search" 
                       placeholder="Search by title, author..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
        </div>
        <div class="col-md-4">
            <label for="categoryFilter" class="form-label">Category</label>
            <select class="form-select" id="categoryFilter" name="category">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?php echo htmlspecialchars($cat['name']); ?>" 
                        <?php echo $category === $cat['name'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat['name']); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <div class="btn-group w-100" role="group">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Search
                </button>
                <a href="catalog.php" class="btn btn-outline-secondary" id="clearSearch">
                    <i class="bi bi-x"></i>
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Results Summary -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <?php if (!empty($search) || !empty($category)): ?>
        <span class="text-muted">
            Found <?php echo number_format($total_books); ?> books
            <?php if (!empty($search)): ?>
                for "<?php echo htmlspecialchars($search); ?>"
            <?php endif; ?>
            <?php if (!empty($category)): ?>
                in <?php echo htmlspecialchars($category); ?>
            <?php endif; ?>
        </span>
        <?php else: ?>
        <span class="text-muted">
            Showing <?php echo number_format($total_books); ?> books
        </span>
        <?php endif; ?>
    </div>
    <div class="btn-group btn-group-sm" role="group">
        <input type="radio" class="btn-check" name="view" id="card-view" checked>
        <label class="btn btn-outline-secondary" for="card-view">
            <i class="bi bi-grid"></i> Cards
        </label>
        <input type="radio" class="btn-check" name="view" id="list-view">
        <label class="btn btn-outline-secondary" for="list-view">
            <i class="bi bi-list"></i> List
        </label>
    </div>
</div>

<!-- Books Display -->
<?php if (!empty($books)): ?>
<div id="books-container">
    <!-- Card View -->
    <div id="card-view-container" class="row">
        <?php foreach ($books as $book): ?>
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card book-card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($book['title']); ?></h5>
                    <h6 class="card-subtitle mb-2">by <?php echo htmlspecialchars($book['author']); ?></h6>
                    
                    <div class="mb-2">
                        <span class="badge bg-secondary">
                            <i class="bi bi-tag"></i> <?php echo htmlspecialchars($book['category_name'] ?? 'Uncategorized'); ?>
                        </span>
                        <?php if (!empty($book['publication_year'])): ?>
                        <span class="badge bg-light text-dark">
                            <i class="bi bi-calendar"></i> <?php echo $book['publication_year']; ?>
                        </span>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (!empty($book['description'])): ?>
                    <p class="card-text"><?php echo htmlspecialchars(truncateText($book['description'], 120)); ?></p>
                    <?php endif; ?>
                    
                    <?php if (!empty($book['isbn'])): ?>
                    <p class="card-text">
                        <small class="text-muted">
                            <i class="bi bi-upc"></i> ISBN: <?php echo htmlspecialchars($book['isbn']); ?>
                        </small>
                    </p>
                    <?php endif; ?>
                    
                    <?php if (!empty($book['publisher'])): ?>
                    <p class="card-text">
                        <small class="text-muted">
                            <i class="bi bi-building"></i> <?php echo htmlspecialchars($book['publisher']); ?>
                        </small>
                    </p>
                    <?php endif; ?>
                </div>
                <div class="card-footer bg-transparent">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <?php
                            $available = $book['available_copies'];
                            $total = $book['total_copies'];
                            
                            if ($available == 0) {
                                $class = 'availability-unavailable';
                                $text = 'Not Available';
                                $icon = 'x-circle';
                            } elseif ($available < 2) {
                                $class = 'availability-limited';
                                $text = 'Limited';
                                $icon = 'exclamation-triangle';
                            } else {
                                $class = 'availability-available';
                                $text = 'Available';
                                $icon = 'check-circle';
                            }
                            ?>
                            <span class="book-availability <?php echo $class; ?>">
                                <i class="bi bi-<?php echo $icon; ?>"></i> <?php echo $text; ?>
                            </span>
                            <br>
                            <small class="text-muted"><?php echo $available; ?>/<?php echo $total; ?> copies</small>
                        </div>
                        <div>
                            <a href="book_details.php?id=<?php echo $book['id']; ?>" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-eye"></i> Details
                            </a>
                            <?php if (isLoggedIn() && $available > 0): ?>
                            <a href="user/reserve.php?book_id=<?php echo $book['id']; ?>" class="btn btn-primary btn-sm">
                                <i class="bi bi-bookmark-plus"></i> Reserve
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- List View -->
    <div id="list-view-container" class="d-none">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Category</th>
                        <th>Year</th>
                        <th>Availability</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $book): ?>
                    <tr>
                        <td>
                            <div class="fw-bold"><?php echo htmlspecialchars($book['title']); ?></div>
                            <small class="text-muted">by <?php echo htmlspecialchars($book['author']); ?></small>
                            <?php if (!empty($book['description'])): ?>
                            <br><small class="text-muted"><?php echo htmlspecialchars(truncateText($book['description'], 80)); ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge bg-secondary">
                                <?php echo htmlspecialchars($book['category_name'] ?? 'Uncategorized'); ?>
                            </span>
                        </td>
                        <td>
                            <?php echo $book['publication_year'] ?? '—'; ?>
                        </td>
                        <td>
                            <?php
                            $available = $book['available_copies'];
                            $total = $book['total_copies'];
                            
                            if ($available == 0) {
                                $class = 'bg-danger';
                                $text = 'Unavailable';
                            } elseif ($available < 2) {
                                $class = 'bg-warning';
                                $text = 'Limited';
                            } else {
                                $class = 'bg-success';
                                $text = 'Available';
                            }
                            ?>
                            <span class="badge <?php echo $class; ?>"><?php echo $text; ?></span>
                            <br><small class="text-muted"><?php echo $available; ?>/<?php echo $total; ?></small>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="book_details.php?id=<?php echo $book['id']; ?>" 
                                   class="btn btn-outline-primary" title="View Details">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if (isLoggedIn() && $available > 0): ?>
                                <a href="user/reserve.php?book_id=<?php echo $book['id']; ?>" 
                                   class="btn btn-primary" title="Reserve">
                                    <i class="bi bi-bookmark-plus"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
<?php if ($total_pages > 1): ?>
<nav aria-label="Books pagination" class="mt-4">
    <ul class="pagination justify-content-center">
        <?php if ($page > 1): ?>
        <li class="page-item">
            <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>">
                <i class="bi bi-chevron-left"></i> Previous
            </a>
        </li>
        <?php endif; ?>
        
        <?php
        $start = max(1, $page - 2);
        $end = min($total_pages, $page + 2);
        
        if ($start > 1): ?>
        <li class="page-item">
            <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => 1])); ?>">1</a>
        </li>
        <?php if ($start > 2): ?>
        <li class="page-item disabled"><span class="page-link">...</span></li>
        <?php endif; ?>
        <?php endif; ?>
        
        <?php for ($i = $start; $i <= $end; $i++): ?>
        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
            <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>">
                <?php echo $i; ?>
            </a>
        </li>
        <?php endfor; ?>
        
        <?php if ($end < $total_pages): ?>
        <?php if ($end < $total_pages - 1): ?>
        <li class="page-item disabled"><span class="page-link">...</span></li>
        <?php endif; ?>
        <li class="page-item">
            <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $total_pages])); ?>">
                <?php echo $total_pages; ?>
            </a>
        </li>
        <?php endif; ?>
        
        <?php if ($page < $total_pages): ?>
        <li class="page-item">
            <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>">
                Next <i class="bi bi-chevron-right"></i>
            </a>
        </li>
        <?php endif; ?>
    </ul>
</nav>
<?php endif; ?>

<?php else: ?>
<div class="text-center py-5">
    <i class="bi bi-search text-muted" style="font-size: 4rem;"></i>
    <h3 class="mt-3 text-muted">No books found</h3>
    <p class="text-muted">
        <?php if (!empty($search) || !empty($category)): ?>
        Try adjusting your search criteria or <a href="catalog.php">browse all books</a>.
        <?php else: ?>
        The library catalog is currently empty.
        <?php endif; ?>
    </p>
    <?php if (!empty($search) || !empty($category)): ?>
    <a href="catalog.php" class="btn btn-primary">
        <i class="bi bi-arrow-left"></i> Browse All Books
    </a>
    <?php endif; ?>
</div>
<?php endif; ?>

<script>
// View toggle functionality
document.getElementById('card-view').addEventListener('change', function() {
    if (this.checked) {
        document.getElementById('card-view-container').classList.remove('d-none');
        document.getElementById('list-view-container').classList.add('d-none');
    }
});

document.getElementById('list-view').addEventListener('change', function() {
    if (this.checked) {
        document.getElementById('card-view-container').classList.add('d-none');
        document.getElementById('list-view-container').classList.remove('d-none');
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>

