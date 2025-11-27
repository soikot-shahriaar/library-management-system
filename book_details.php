<?php
require_once 'includes/functions.php';

$book_id = intval($_GET['id'] ?? 0);

// Get book details
try {
    $book = getBookById($book_id);
    
    if (!$book) {
        redirectWithMessage('catalog.php', 'Book not found.', 'error');
    }
    
    $page_title = $book['title'];
} catch (Exception $e) {
    error_log("Book details error: " . $e->getMessage());
    redirectWithMessage('catalog.php', 'Error loading book details.', 'error');
}

require_once 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="catalog.php">Browse Books</a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars(truncateText($book['title'], 30)); ?></li>
        </ol>
    </nav>
    <div class="btn-group" role="group">
        <a href="catalog.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Catalog
        </a>
        <?php if (isAdmin()): ?>
        <a href="admin/book_edit.php?id=<?php echo $book['id']; ?>" class="btn btn-outline-primary">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 text-center mb-4">
                        <!-- Book Cover Placeholder -->
                        <div class="bg-light border rounded p-4 mb-3" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-book text-muted" style="font-size: 4rem;"></i>
                        </div>
                        
                        <!-- Availability Status -->
                        <?php
                        $available = $book['available_copies'];
                        $total = $book['total_copies'];
                        
                        if ($available == 0) {
                            $class = 'availability-unavailable';
                            $text = 'Not Available';
                            $icon = 'x-circle';
                        } elseif ($available < 2) {
                            $class = 'availability-limited';
                            $text = 'Limited Availability';
                            $icon = 'exclamation-triangle';
                        } else {
                            $class = 'availability-available';
                            $text = 'Available';
                            $icon = 'check-circle';
                        }
                        ?>
                        <div class="book-availability <?php echo $class; ?> d-block mb-2">
                            <i class="bi bi-<?php echo $icon; ?>"></i> <?php echo $text; ?>
                        </div>
                        <small class="text-muted d-block mb-3"><?php echo $available; ?> of <?php echo $total; ?> copies available</small>
                        
                        <?php if (isLoggedIn() && $available > 0): ?>
                        <a href="user/reserve.php?book_id=<?php echo $book['id']; ?>" class="btn btn-primary">
                            <i class="bi bi-bookmark-plus"></i> Reserve This Book
                        </a>
                        <?php elseif (!isLoggedIn()): ?>
                        <a href="login.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>" class="btn btn-outline-primary">
                            <i class="bi bi-box-arrow-in-right"></i> Login to Reserve
                        </a>
                        <?php endif; ?>
                    </div>
                    
                    <div class="col-md-9">
                        <h1 class="mb-3"><?php echo htmlspecialchars($book['title']); ?></h1>
                        <h4 class="text-muted mb-4">by <?php echo htmlspecialchars($book['author']); ?></h4>
                        
                        <?php if (!empty($book['description'])): ?>
                        <div class="mb-4">
                            <h5>Description</h5>
                            <p class="text-justify"><?php echo nl2br(htmlspecialchars($book['description'])); ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <div class="row">
                            <div class="col-sm-6 mb-3">
                                <h6>Category</h6>
                                <span class="badge bg-secondary fs-6">
                                    <i class="bi bi-tag"></i> <?php echo htmlspecialchars($book['category_name'] ?? 'Uncategorized'); ?>
                                </span>
                            </div>
                            
                            <?php if (!empty($book['publication_year'])): ?>
                            <div class="col-sm-6 mb-3">
                                <h6>Publication Year</h6>
                                <span class="badge bg-light text-dark fs-6">
                                    <i class="bi bi-calendar"></i> <?php echo $book['publication_year']; ?>
                                </span>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($book['publisher'])): ?>
                            <div class="col-sm-6 mb-3">
                                <h6>Publisher</h6>
                                <p class="mb-0">
                                    <i class="bi bi-building"></i> <?php echo htmlspecialchars($book['publisher']); ?>
                                </p>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($book['isbn'])): ?>
                            <div class="col-sm-6 mb-3">
                                <h6>ISBN</h6>
                                <p class="mb-0">
                                    <code><?php echo htmlspecialchars($book['isbn']); ?></code>
                                </p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Book Information Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-info-circle"></i> Book Information</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <td class="text-muted">Total Copies:</td>
                        <td><strong><?php echo $book['total_copies']; ?></strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Available:</td>
                        <td><strong><?php echo $book['available_copies']; ?></strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Reserved:</td>
                        <td><strong><?php echo $book['total_copies'] - $book['available_copies']; ?></strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Added:</td>
                        <td><?php echo formatDate($book['created_at']); ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Updated:</td>
                        <td><?php echo formatDate($book['updated_at']); ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Related Books -->
        <?php
        // Get related books from the same category
        try {
            $db = getDB();
            $stmt = $db->prepare("SELECT * FROM book_catalog WHERE category_name = ? AND id != ? ORDER BY RAND() LIMIT 3");
            $stmt->execute([$book['category_name'], $book['id']]);
            $related_books = $stmt->fetchAll();
        } catch (Exception $e) {
            $related_books = [];
        }
        ?>
        
        <?php if (!empty($related_books)): ?>
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-collection"></i> Related Books</h6>
            </div>
            <div class="card-body">
                <?php foreach ($related_books as $related): ?>
                <div class="d-flex mb-3 <?php echo end($related_books) !== $related ? 'border-bottom pb-3' : ''; ?>">
                    <div class="flex-shrink-0 me-3">
                        <div class="bg-light border rounded p-2" style="width: 50px; height: 60px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-book text-muted"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">
                            <a href="book_details.php?id=<?php echo $related['id']; ?>" class="text-decoration-none">
                                <?php echo htmlspecialchars(truncateText($related['title'], 40)); ?>
                            </a>
                        </h6>
                        <small class="text-muted">by <?php echo htmlspecialchars($related['author']); ?></small>
                        <br>
                        <small class="<?php echo $related['available_copies'] > 0 ? 'text-success' : 'text-danger'; ?>">
                            <?php echo $related['available_copies'] > 0 ? 'Available' : 'Not Available'; ?>
                        </small>
                    </div>
                </div>
                <?php endforeach; ?>
                <div class="text-center">
                    <a href="catalog.php?category=<?php echo urlencode($book['category_name']); ?>" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-arrow-right"></i> View All in <?php echo htmlspecialchars($book['category_name']); ?>
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Share and Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-3"><i class="bi bi-share"></i> Share This Book</h6>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-secondary" onclick="copyToClipboard(window.location.href)">
                        <i class="bi bi-link-45deg"></i> Copy Link
                    </button>
                    <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                        <i class="bi bi-printer"></i> Print
                    </button>
                    <?php if (isLoggedIn()): ?>
                    <a href="user/reservations.php" class="btn btn-outline-info">
                        <i class="bi bi-bookmark"></i> My Reservations
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

