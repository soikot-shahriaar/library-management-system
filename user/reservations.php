<?php
$page_title = "My Reservations";
require_once '../includes/functions.php';

// Require login
requireLogin();

$current_user = getCurrentUser();

// Get user's reservations
try {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT r.*, b.title, b.author, b.isbn, c.name as category_name 
        FROM reservations r 
        JOIN books b ON r.book_id = b.id 
        LEFT JOIN categories c ON b.category_id = c.id 
        WHERE r.user_id = ? 
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([$current_user['id']]);
    $reservations = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Reservations error: " . $e->getMessage());
    $reservations = [];
}

require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-bookmark"></i> My Reservations</h1>
    <div class="btn-group" role="group">
        <a href="../catalog.php" class="btn btn-primary">
            <i class="bi bi-plus"></i> Reserve More Books
        </a>
        <a href="../index.php" class="btn btn-outline-secondary">
            <i class="bi bi-house"></i> Home
        </a>
    </div>
</div>

<?php if (!empty($reservations)): ?>
<div class="row">
    <?php foreach ($reservations as $reservation): ?>
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($reservation['title']); ?></h5>
                <h6 class="card-subtitle mb-2 text-muted">by <?php echo htmlspecialchars($reservation['author']); ?></h6>
                
                <div class="mb-2">
                    <span class="badge bg-secondary">
                        <i class="bi bi-tag"></i> <?php echo htmlspecialchars($reservation['category_name'] ?? 'Uncategorized'); ?>
                    </span>
                    <?php
                    $status_class = '';
                    $status_icon = '';
                    switch ($reservation['status']) {
                        case 'active':
                            $status_class = 'bg-primary';
                            $status_icon = 'clock';
                            break;
                        case 'fulfilled':
                            $status_class = 'bg-success';
                            $status_icon = 'check-circle';
                            break;
                        case 'cancelled':
                            $status_class = 'bg-danger';
                            $status_icon = 'x-circle';
                            break;
                    }
                    ?>
                    <span class="badge <?php echo $status_class; ?>">
                        <i class="bi bi-<?php echo $status_icon; ?>"></i> <?php echo ucfirst($reservation['status']); ?>
                    </span>
                </div>
                
                <?php if (!empty($reservation['notes'])): ?>
                <p class="card-text"><?php echo htmlspecialchars($reservation['notes']); ?></p>
                <?php endif; ?>
                
                <div class="card-text">
                    <small class="text-muted">
                        <i class="bi bi-calendar"></i> Reserved: <?php echo formatDate($reservation['reservation_date']); ?>
                    </small>
                </div>
            </div>
            <div class="card-footer bg-transparent">
                <div class="btn-group w-100" role="group">
                    <a href="../book_details.php?id=<?php echo $reservation['book_id']; ?>" 
                       class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-eye"></i> View Book
                    </a>
                    <?php if ($reservation['status'] === 'active'): ?>
                    <a href="cancel_reservation.php?id=<?php echo $reservation['id']; ?>" 
                       class="btn btn-outline-danger btn-sm"
                       data-confirm="Are you sure you want to cancel this reservation?">
                        <i class="bi bi-x"></i> Cancel
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Reservation Summary -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-bar-chart"></i> Reservation Summary</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <?php
                    $active_count = count(array_filter($reservations, function($r) { return $r['status'] === 'active'; }));
                    $fulfilled_count = count(array_filter($reservations, function($r) { return $r['status'] === 'fulfilled'; }));
                    $cancelled_count = count(array_filter($reservations, function($r) { return $r['status'] === 'cancelled'; }));
                    ?>
                    <div class="col-md-3">
                        <div class="h4 text-primary"><?php echo $active_count; ?></div>
                        <div class="text-muted">Active</div>
                    </div>
                    <div class="col-md-3">
                        <div class="h4 text-success"><?php echo $fulfilled_count; ?></div>
                        <div class="text-muted">Fulfilled</div>
                    </div>
                    <div class="col-md-3">
                        <div class="h4 text-danger"><?php echo $cancelled_count; ?></div>
                        <div class="text-muted">Cancelled</div>
                    </div>
                    <div class="col-md-3">
                        <div class="h4 text-info"><?php echo count($reservations); ?></div>
                        <div class="text-muted">Total</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
<div class="text-center py-5">
    <i class="bi bi-bookmark text-muted" style="font-size: 4rem;"></i>
    <h3 class="mt-3 text-muted">No Reservations Yet</h3>
    <p class="text-muted">You haven't reserved any books yet. Start exploring our catalog!</p>
    <a href="../catalog.php" class="btn btn-primary">
        <i class="bi bi-book-half"></i> Browse Books
    </a>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>

