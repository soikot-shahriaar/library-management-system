<?php
$page_title = "Edit Book";
require_once '../includes/functions.php';

// Require admin access
requireAdmin();

$book_id = intval($_GET['id'] ?? 0);
$errors = [];

// Get book data
try {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM books WHERE id = ? AND is_active = 1");
    $stmt->execute([$book_id]);
    $book = $stmt->fetch();
    
    if (!$book) {
        redirectWithMessage('books.php', 'Book not found.', 'error');
    }
} catch (Exception $e) {
    error_log("Get book error: " . $e->getMessage());
    redirectWithMessage('books.php', 'Error loading book.', 'error');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input
    $title = sanitizeInput($_POST['title'] ?? '');
    $author = sanitizeInput($_POST['author'] ?? '');
    $isbn = sanitizeInput($_POST['isbn'] ?? '');
    $category_id = intval($_POST['category_id'] ?? 0);
    $description = sanitizeInput($_POST['description'] ?? '');
    $publication_year = intval($_POST['publication_year'] ?? 0);
    $publisher = sanitizeInput($_POST['publisher'] ?? '');
    $total_copies = intval($_POST['total_copies'] ?? 1);
    $available_copies = intval($_POST['available_copies'] ?? $total_copies);
    
    // Validation
    if (empty($title)) {
        $errors[] = 'Title is required.';
    }
    
    if (empty($author)) {
        $errors[] = 'Author is required.';
    }
    
    if (!empty($isbn) && !validateISBN($isbn)) {
        $errors[] = 'Please enter a valid ISBN.';
    }
    
    if ($category_id <= 0) {
        $errors[] = 'Please select a category.';
    }
    
    if ($publication_year > 0 && ($publication_year < 1000 || $publication_year > date('Y'))) {
        $errors[] = 'Please enter a valid publication year.';
    }
    
    if ($total_copies < 1) {
        $errors[] = 'Total copies must be at least 1.';
    }
    
    if ($available_copies < 0 || $available_copies > $total_copies) {
        $errors[] = 'Available copies must be between 0 and total copies.';
    }
    
    // Check if ISBN already exists (excluding current book)
    if (!empty($isbn) && empty($errors)) {
        try {
            $stmt = $db->prepare("SELECT id FROM books WHERE isbn = ? AND is_active = 1 AND id != ?");
            $stmt->execute([$isbn, $book_id]);
            
            if ($stmt->fetch()) {
                $errors[] = 'A book with this ISBN already exists.';
            }
        } catch (Exception $e) {
            error_log("ISBN check error: " . $e->getMessage());
            $errors[] = 'An error occurred while checking ISBN.';
        }
    }
    
    // Update book if no errors
    if (empty($errors)) {
        try {
            $sql = "UPDATE books SET 
                    title = ?, author = ?, isbn = ?, category_id = ?, description = ?, 
                    publication_year = ?, publisher = ?, total_copies = ?, available_copies = ?, 
                    updated_at = CURRENT_TIMESTAMP 
                    WHERE id = ?";
            
            $params = [
                $title,
                $author,
                !empty($isbn) ? $isbn : null,
                $category_id,
                !empty($description) ? $description : null,
                $publication_year > 0 ? $publication_year : null,
                !empty($publisher) ? $publisher : null,
                $total_copies,
                $available_copies,
                $book_id
            ];
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            
            redirectWithMessage('books.php', 'Book updated successfully!', 'success');
            
        } catch (Exception $e) {
            error_log("Update book error: " . $e->getMessage());
            $errors[] = 'An error occurred while updating the book. Please try again.';
        }
    }
} else {
    // Pre-fill form with existing data
    $title = $book['title'];
    $author = $book['author'];
    $isbn = $book['isbn'];
    $category_id = $book['category_id'];
    $description = $book['description'];
    $publication_year = $book['publication_year'];
    $publisher = $book['publisher'];
    $total_copies = $book['total_copies'];
    $available_copies = $book['available_copies'];
}

// Get categories
$categories = getCategories();

require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-pencil-square"></i> Edit Book</h1>
    <div class="btn-group" role="group">
        <a href="book_view.php?id=<?php echo $book_id; ?>" class="btn btn-outline-info">
            <i class="bi bi-eye"></i> View
        </a>
        <a href="books.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Books
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-book"></i> Book Information</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle"></i>
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <form method="POST" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?php echo htmlspecialchars($title ?? ''); ?>" required>
                            <div class="invalid-feedback">
                                Please enter the book title.
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="publication_year" class="form-label">Publication Year</label>
                            <input type="number" class="form-control" id="publication_year" name="publication_year" 
                                   value="<?php echo $publication_year ?? ''; ?>" 
                                   min="1000" max="<?php echo date('Y'); ?>">
                            <div class="invalid-feedback">
                                Please enter a valid year.
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="author" class="form-label">Author <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="author" name="author" 
                                   value="<?php echo htmlspecialchars($author ?? ''); ?>" required>
                            <div class="invalid-feedback">
                                Please enter the author name.
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="publisher" class="form-label">Publisher</label>
                            <input type="text" class="form-control" id="publisher" name="publisher" 
                                   value="<?php echo htmlspecialchars($publisher ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="isbn" class="form-label">ISBN</label>
                            <input type="text" class="form-control" id="isbn" name="isbn" 
                                   value="<?php echo htmlspecialchars($isbn ?? ''); ?>" 
                                   placeholder="978-0-123456-78-9">
                            <div class="invalid-feedback">
                                Please enter a valid ISBN (10 or 13 digits).
                            </div>
                            <small class="text-muted">10 or 13 digit ISBN (optional)</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <option value="">Select a category</option>
                                <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" 
                                        <?php echo ($category_id ?? 0) == $category['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">
                                Please select a category.
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" 
                                  placeholder="Brief description of the book..."><?php echo htmlspecialchars($description ?? ''); ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="total_copies" class="form-label">Total Copies <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="total_copies" name="total_copies" 
                                   value="<?php echo $total_copies ?? 1; ?>" min="1" required>
                            <div class="invalid-feedback">
                                Please enter the total number of copies.
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="available_copies" class="form-label">Available Copies <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="available_copies" name="available_copies" 
                                   value="<?php echo $available_copies ?? ($total_copies ?? 1); ?>" min="0" required>
                            <div class="invalid-feedback">
                                Please enter the number of available copies.
                            </div>
                            <small class="text-muted">Cannot exceed total copies</small>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="books.php" class="btn btn-outline-secondary">
                            <i class="bi bi-x"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check"></i> Update Book
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Book History -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-clock-history"></i> Book History</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted">Created:</small><br>
                        <strong><?php echo formatDate($book['created_at'], 'M j, Y g:i A'); ?></strong>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Last Updated:</small><br>
                        <strong><?php echo formatDate($book['updated_at'], 'M j, Y g:i A'); ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Sync available copies with total copies
document.getElementById('total_copies').addEventListener('input', function() {
    const totalCopies = parseInt(this.value) || 0;
    const availableCopiesField = document.getElementById('available_copies');
    const currentAvailable = parseInt(availableCopiesField.value) || 0;
    
    // Update max attribute
    availableCopiesField.max = totalCopies;
    
    // If current available exceeds new total, adjust it
    if (currentAvailable > totalCopies) {
        availableCopiesField.value = totalCopies;
    }
});

// Validate available copies doesn't exceed total
document.getElementById('available_copies').addEventListener('input', function() {
    const totalCopies = parseInt(document.getElementById('total_copies').value) || 0;
    const availableCopies = parseInt(this.value) || 0;
    
    if (availableCopies > totalCopies) {
        this.setCustomValidity('Available copies cannot exceed total copies');
    } else {
        this.setCustomValidity('');
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>

