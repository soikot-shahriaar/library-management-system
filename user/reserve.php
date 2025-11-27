<?php
/**
 * Reserve Book
 * Library Management System
 */

require_once '../includes/functions.php';

// Require login
requireLogin();

$current_user = getCurrentUser();
$book_id = $_GET['book_id'] ?? null;
$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reserve_book'])) {
    $book_id = $_POST['book_id'] ?? null;
    $notes = trim($_POST['notes'] ?? '');
    
    if (!$book_id) {
        $error = 'Invalid book ID.';
    } else {
        try {
            $db = getDB();
            
            // Check if book exists and is available
            $stmt = $db->prepare("SELECT * FROM books WHERE id = ? AND is_active = 1");
            $stmt->execute([$book_id]);
            $book = $stmt->fetch();
            
            if (!$book) {
                $error = 'Book not found or not available.';
            } elseif ($book['available_copies'] <= 0) {
                $error = 'This book is not available for reservation at the moment.';
            } else {
                // Check if user already has an active reservation for this book
                $stmt = $db->prepare("SELECT COUNT(*) FROM reservations WHERE user_id = ? AND book_id = ? AND status = 'active'");
                $stmt->execute([$current_user['id'], $book_id]);
                $existing_reservation = $stmt->fetchColumn();
                
                if ($existing_reservation > 0) {
                    $error = 'You already have an active reservation for this book.';
                } else {
                    // Create reservation
                    $stmt = $db->prepare("INSERT INTO reservations (user_id, book_id, notes, status) VALUES (?, ?, ?, 'active')");
                    $stmt->execute([$current_user['id'], $book_id, $notes]);
                    
                    // Update available copies
                    $stmt = $db->prepare("UPDATE books SET available_copies = available_copies - 1 WHERE id = ?");
                    $stmt->execute([$book_id]);
                    
                    $success = 'Book reserved successfully! You can view your reservations in your account.';
                }
            }
        } catch (Exception $e) {
            error_log("Reservation error: " . $e->getMessage());
            $error = 'An error occurred while processing your reservation. Please try again.';
        }
    }
}

// Get book details for display
$book = null;
if ($book_id) {
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM book_catalog WHERE id = ?");
        $stmt->execute([$book_id]);
        $book = $stmt->fetch();
    } catch (Exception $e) {
        $error = 'Error loading book details.';
    }
}

if (!$book) {
    header('Location: ../catalog.php');
    exit();
}

$page_title = "Reserve Book";
require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-bookmark-plus"></i> Reserve Book</h1>
    <div class="btn-group" role="group">
        <a href="../book_details.php?id=<?php echo $book['id']; ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Book
        </a>
        <a href="../catalog.php" class="btn btn-outline-primary">
            <i class="bi bi-book-half"></i> Browse More
        </a>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success">
        <i class="bi bi-check-circle"></i> <?php echo $success; ?>
        <br><br>
        <a href="reservations.php" class="btn btn-success">
            <i class="bi bi-bookmark"></i> View My Reservations
        </a>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <!-- Book Details -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-book"></i> Book Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="bg-light border rounded p-3 text-center">
                            <i class="bi bi-book text-primary" style="font-size: 3rem;"></i>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <h4><?php echo htmlspecialchars($book['title']); ?></h4>
                        <h6 class="text-muted">by <?php echo htmlspecialchars($book['author']); ?></h6>
                        
                        <div class="mb-3">
                            <span class="badge bg-secondary">
                                <i class="bi bi-tag"></i> <?php echo htmlspecialchars($book['category_name'] ?? 'Uncategorized'); ?>
                            </span>
                            <span class="badge <?php echo $book['available_copies'] > 0 ? 'bg-success' : 'bg-danger'; ?>">
                                <i class="bi bi-<?php echo $book['available_copies'] > 0 ? 'check-circle' : 'x-circle'; ?>"></i>
                                <?php echo $book['available_copies'] > 0 ? 'Available' : 'Not Available'; ?>
                            </span>
                        </div>
                        
                        <?php if (!empty($book['description'])): ?>
                            <p class="text-muted"><?php echo htmlspecialchars($book['description']); ?></p>
                        <?php endif; ?>
                        
                        <div class="row">
                            <div class="col-sm-6">
                                <small class="text-muted">
                                    <i class="bi bi-collection"></i> Available: <?php echo $book['available_copies']; ?> of <?php echo $book['total_copies']; ?>
                                </small>
                            </div>
                            <?php if (!empty($book['publication_year'])): ?>
                            <div class="col-sm-6">
                                <small class="text-muted">
                                    <i class="bi bi-calendar"></i> Published: <?php echo $book['publication_year']; ?>
                                </small>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Reservation Form -->
        <?php if ($book['available_copies'] > 0 && !$success): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-bookmark-plus"></i> Reserve This Book</h5>
            </div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes (Optional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" 
                                  placeholder="Add any special requests or notes for your reservation..."><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>
                        <div class="form-text">You can add notes about your reservation, such as preferred pickup time or special requirements.</div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        <strong>Reservation Policy:</strong>
                        <ul class="mb-0 mt-2">
                            <li>You can only have one active reservation per book</li>
                            <li>Reservations are held for 7 days</li>
                            <li>You will be notified when the book is ready for pickup</li>
                        </ul>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex">
                        <button type="submit" name="reserve_book" class="btn btn-primary">
                            <i class="bi bi-bookmark-plus"></i> Confirm Reservation
                        </button>
                        <a href="../book_details.php?id=<?php echo $book['id']; ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="col-lg-4">
        <!-- Reservation Info -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-info-circle"></i> Reservation Information</h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="bi bi-person text-primary"></i>
                        <strong>Reserved by:</strong><br>
                        <?php echo htmlspecialchars($current_user['first_name'] . ' ' . $current_user['last_name']); ?>
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-calendar text-primary"></i>
                        <strong>Reservation Date:</strong><br>
                        <?php echo date('M d, Y'); ?>
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-clock text-primary"></i>
                        <strong>Status:</strong><br>
                        <span class="badge bg-primary">Active</span>
                    </li>
                </ul>
                
                <hr>
                
                <h6>What happens next?</h6>
                <ol class="small">
                    <li>Your reservation will be processed</li>
                    <li>You'll receive a confirmation</li>
                    <li>Book will be held for 7 days</li>
                    <li>Pick up at the library counter</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?> 