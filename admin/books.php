<?php
$page_title = "Manage Books";
require_once '../includes/functions.php';

// Require admin access
requireAdmin();

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    try {
        $db = getDB();
        $stmt = $db->prepare("UPDATE books SET is_active = 0 WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        redirectWithMessage('books.php', 'Book deleted successfully.', 'success');
    } catch (Exception $e) {
        error_log("Delete book error: " . $e->getMessage());
        redirectWithMessage('books.php', 'Error deleting book.', 'error');
    }
}

// Get search parameters
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$filter = $_GET['filter'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));

// Build query based on filters
$where_conditions = ["b.is_active = 1"];
$params = [];

if (!empty($search)) {
    $where_conditions[] = "(b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

if (!empty($category)) {
    $where_conditions[] = "c.name = ?";
    $params[] = $category;
}

switch ($filter) {
    case 'available':
        $where_conditions[] = "b.available_copies > 0";
        break;
    case 'unavailable':
        $where_conditions[] = "b.available_copies = 0";
        break;
    case 'low_stock':
        $where_conditions[] = "b.available_copies < 2 AND b.available_copies > 0";
        break;
}

$where_clause = implode(' AND ', $where_conditions);

try {
    $db = getDB();
    
    // Get total count for pagination
    $count_sql = "SELECT COUNT(*) FROM books b LEFT JOIN categories c ON b.category_id = c.id WHERE $where_clause";
    $stmt = $db->prepare($count_sql);
    $stmt->execute($params);
    $total_books = $stmt->fetchColumn();
    
    // Calculate pagination
    $total_pages = ceil($total_books / BOOKS_PER_PAGE);
    $offset = ($page - 1) * BOOKS_PER_PAGE;
    
    // Get books
    $sql = "SELECT b.*, c.name as category_name FROM books b 
            LEFT JOIN categories c ON b.category_id = c.id 
            WHERE $where_clause 
            ORDER BY b.created_at DESC 
            LIMIT " . BOOKS_PER_PAGE . " OFFSET $offset";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $books = $stmt->fetchAll();
    
    // Get categories for filter
    $categories = getCategories();
    
} catch (Exception $e) {
    error_log("Books page error: " . $e->getMessage());
    $books = [];
    $categories = [];
    $total_books = 0;
    $total_pages = 0;
}

require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-book"></i> Manage Books</h1>
    <div class="btn-group" role="group">
        <a href="book_add.php" class="btn btn-primary">
            <i class="bi bi-plus"></i> Add Book
        </a>
        <a href="dashboard.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Dashboard
        </a>
    </div>
</div>

<!-- Search and Filter -->
<div class="search-container">
    <form method="GET" id="searchForm" class="row g-3">
        <div class="col-md-4">
            <label for="search" class="form-label">Search Books</label>
            <input type="text" class="form-control" id="search" name="search" 
                   placeholder="Title, author, or ISBN..." value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <div class="col-md-3">
            <label for="category" class="form-label">Category</label>
            <select class="form-select" id="category" name="category">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?php echo htmlspecialchars($cat['name']); ?>" 
                        <?php echo $category === $cat['name'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat['name']); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label for="filter" class="form-label">Filter</label>
            <select class="form-select" id="filter" name="filter">
                <option value="">All Books</option>
                <option value="available" <?php echo $filter === 'available' ? 'selected' : ''; ?>>Available</option>
                <option value="unavailable" <?php echo $filter === 'unavailable' ? 'selected' : ''; ?>>Unavailable</option>
                <option value="low_stock" <?php echo $filter === 'low_stock' ? 'selected' : ''; ?>>Low Stock</option>
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <div class="btn-group w-100" role="group">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i>
                </button>
                <a href="books.php" class="btn btn-outline-secondary">
                    <i class="bi bi-x"></i>
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Results Summary -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <span class="text-muted">
            Showing <?php echo number_format(min(BOOKS_PER_PAGE, $total_books)); ?> of <?php echo number_format($total_books); ?> books
        </span>
    </div>
    <div class="btn-group btn-group-sm" role="group">
        <input type="radio" class="btn-check" name="view" id="table-view" checked>
        <label class="btn btn-outline-secondary" for="table-view">
            <i class="bi bi-table"></i> Table
        </label>
        <input type="radio" class="btn-check" name="view" id="card-view">
        <label class="btn btn-outline-secondary" for="card-view">
            <i class="bi bi-grid"></i> Cards
        </label>
    </div>
</div>

<!-- Books Table -->
<?php if (!empty($books)): ?>
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>ISBN</th>
                <th>Availability</th>
                <th>Added</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $book): ?>
            <tr>
                <td>
                    <div class="fw-bold"><?php echo htmlspecialchars($book['title']); ?></div>
                    <?php if (!empty($book['description'])): ?>
                    <small class="text-muted"><?php echo htmlspecialchars(truncateText($book['description'], 60)); ?></small>
                    <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($book['author']); ?></td>
                <td>
                    <span class="badge bg-secondary">
                        <?php echo htmlspecialchars($book['category_name'] ?? 'Uncategorized'); ?>
                    </span>
                </td>
                <td>
                    <?php if (!empty($book['isbn'])): ?>
                    <code><?php echo htmlspecialchars($book['isbn']); ?></code>
                    <?php else: ?>
                    <span class="text-muted">—</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php
                    $available = $book['available_copies'];
                    $total = $book['total_copies'];
                    $percentage = $total > 0 ? ($available / $total) * 100 : 0;
                    
                    if ($available == 0) {
                        $class = 'bg-danger';
                        $text = 'Unavailable';
                    } elseif ($available < 2) {
                        $class = 'bg-warning';
                        $text = 'Low Stock';
                    } else {
                        $class = 'bg-success';
                        $text = 'Available';
                    }
                    ?>
                    <div class="d-flex align-items-center">
                        <span class="badge <?php echo $class; ?> me-2"><?php echo $text; ?></span>
                        <small class="text-muted"><?php echo $available; ?>/<?php echo $total; ?></small>
                    </div>
                </td>
                <td>
                    <small class="text-muted"><?php echo formatDate($book['created_at']); ?></small>
                </td>
                <td>
                    <div class="btn-group btn-group-sm" role="group">
                        <a href="book_edit.php?id=<?php echo $book['id']; ?>" 
                           class="btn btn-outline-primary" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="book_view.php?id=<?php echo $book['id']; ?>" 
                           class="btn btn-outline-info" title="View">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="books.php?action=delete&id=<?php echo $book['id']; ?>" 
                           class="btn btn-outline-danger" title="Delete"
                           data-confirm-delete="Are you sure you want to delete '<?php echo htmlspecialchars($book['title']); ?>'?">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<?php if ($total_pages > 1): ?>
<nav aria-label="Books pagination">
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
    <i class="bi bi-book text-muted" style="font-size: 4rem;"></i>
    <h3 class="mt-3 text-muted">No books found</h3>
    <p class="text-muted">
        <?php if (!empty($search) || !empty($category) || !empty($filter)): ?>
        Try adjusting your search criteria or <a href="books.php">view all books</a>.
        <?php else: ?>
        Start building your library by adding your first book.
        <?php endif; ?>
    </p>
    <a href="book_add.php" class="btn btn-primary">
        <i class="bi bi-plus"></i> Add Book
    </a>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>

