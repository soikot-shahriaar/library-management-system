<?php
/**
 * Cancel Reservation
 * Library Management System
 */

require_once '../includes/functions.php';

// Require login
requireLogin();

$current_user = getCurrentUser();
$reservation_id = $_GET['id'] ?? null;
$error = '';
$success = '';

if (!$reservation_id) {
    redirectWithMessage('reservations.php', 'Invalid reservation ID.', 'error');
}

try {
    $db = getDB();
    
    // Get reservation details and verify ownership
    $stmt = $db->prepare("
        SELECT r.*, b.title, b.author 
        FROM reservations r 
        JOIN books b ON r.book_id = b.id 
        WHERE r.id = ? AND r.user_id = ? AND r.status = 'active'
    ");
    $stmt->execute([$reservation_id, $current_user['id']]);
    $reservation = $stmt->fetch();
    
    if (!$reservation) {
        redirectWithMessage('reservations.php', 'Reservation not found or cannot be cancelled.', 'error');
    }
    
    // Handle cancellation confirmation
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_cancel'])) {
        // Update reservation status
        $stmt = $db->prepare("UPDATE reservations SET status = 'cancelled', updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([$reservation_id]);
        
        // Increase available copies
        $stmt = $db->prepare("UPDATE books SET available_copies = available_copies + 1 WHERE id = ?");
        $stmt->execute([$reservation['book_id']]);
        
        redirectWithMessage('reservations.php', 'Reservation cancelled successfully.', 'success');
    }
    
} catch (Exception $e) {
    error_log("Cancel reservation error: " . $e->getMessage());
    redirectWithMessage('reservations.php', 'An error occurred while cancelling the reservation.', 'error');
}

$page_title = "Cancel Reservation";
require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-x-circle"></i> Cancel Reservation</h1>
    <a href="reservations.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back to Reservations
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Confirm Cancellation</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>Are you sure you want to cancel this reservation?</strong>
                    <br>This action cannot be undone.
                </div>
                
                <!-- Reservation Details -->
                <div class="card mb-3">
                    <div class="card-body">
                        <h6 class="card-title"><?php echo htmlspecialchars($reservation['title']); ?></h6>
                        <p class="card-text text-muted">by <?php echo htmlspecialchars($reservation['author']); ?></p>
                        
                        <div class="row">
                            <div class="col-sm-6">
                                <small class="text-muted">
                                    <i class="bi bi-calendar"></i> Reserved: <?php echo formatDate($reservation['reservation_date']); ?>
                                </small>
                            </div>
                            <div class="col-sm-6">
                                <small class="text-muted">
                                    <i class="bi bi-clock"></i> Status: <span class="badge bg-primary">Active</span>
                                </small>
                            </div>
                        </div>
                        
                        <?php if (!empty($reservation['notes'])): ?>
                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="bi bi-chat"></i> Notes: <?php echo htmlspecialchars($reservation['notes']); ?>
                            </small>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Cancellation Form -->
                <form method="post">
                    <div class="d-grid gap-2 d-md-flex">
                        <button type="submit" name="confirm_cancel" class="btn btn-danger">
                            <i class="bi bi-x-circle"></i> Yes, Cancel Reservation
                        </button>
                        <a href="reservations.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> No, Keep Reservation
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?> 