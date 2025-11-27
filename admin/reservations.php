<?php
$page_title = "Manage Reservations";
require_once '../includes/functions.php';

// Require admin access
requireAdmin();

$current_user = getCurrentUser();

// Handle actions
$action = $_GET['action'] ?? '';
$reservation_id = $_GET['id'] ?? '';

if ($action && $reservation_id) {
    try {
        $db = getDB();
        
        switch ($action) {
            case 'fulfill':
                // Mark reservation as fulfilled
                $stmt = $db->prepare("UPDATE reservations SET status = 'fulfilled', updated_at = CURRENT_TIMESTAMP WHERE id = ?");
                $stmt->execute([$reservation_id]);
                redirectWithMessage('reservations.php', 'Reservation marked as fulfilled.', 'success');
                break;
                
            case 'cancel':
                // Cancel reservation and restore book availability
                $stmt = $db->prepare("SELECT book_id FROM reservations WHERE id = ?");
                $stmt->execute([$reservation_id]);
                $reservation = $stmt->fetch();
                
                if ($reservation) {
                    $db->beginTransaction();
                    
                    // Update reservation status
                    $stmt = $db->prepare("UPDATE reservations SET status = 'cancelled', updated_at = CURRENT_TIMESTAMP WHERE id = ?");
                    $stmt->execute([$reservation_id]);
                    
                    // Restore book availability
                    $stmt = $db->prepare("UPDATE books SET available_copies = available_copies + 1 WHERE id = ?");
                    $stmt->execute([$reservation['book_id']]);
                    
                    $db->commit();
                    redirectWithMessage('reservations.php', 'Reservation cancelled successfully.', 'success');
                }
                break;
        }
    } catch (Exception $e) {
        error_log("Admin reservation action error: " . $e->getMessage());
        redirectWithMessage('reservations.php', 'An error occurred while processing the action.', 'error');
    }
}

// Get filter parameters
$status_filter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;

// Build query
$where_conditions = [];
$params = [];

if (!empty($status_filter)) {
    $where_conditions[] = "r.status = ?";
    $params[] = $status_filter;
}

if (!empty($search)) {
    $where_conditions[] = "(b.title LIKE ? OR b.author LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Get reservations
try {
    $db = getDB();
    
    // Count total
    $count_sql = "SELECT COUNT(*) FROM reservations r 
                  JOIN books b ON r.book_id = b.id 
                  JOIN users u ON r.user_id = u.id 
                  $where_clause";
    $stmt = $db->prepare($count_sql);
    $stmt->execute($params);
    $total_reservations = $stmt->fetchColumn();
    
    // Get reservations
    $sql = "SELECT r.*, b.title, b.author, b.isbn, c.name as category_name,
                   u.first_name, u.last_name, u.email, u.username
            FROM reservations r 
            JOIN books b ON r.book_id = b.id 
            LEFT JOIN categories c ON b.category_id = c.id
            JOIN users u ON r.user_id = u.id 
            $where_clause
            ORDER BY r.created_at DESC 
            LIMIT ? OFFSET ?";
    
    $params[] = $limit;
    $params[] = $offset;
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $reservations = $stmt->fetchAll();
    
    $total_pages = ceil($total_reservations / $limit);
    
} catch (Exception $e) {
    error_log("Admin reservations error: " . $e->getMessage());
    $reservations = [];
    $total_reservations = 0;
    $total_pages = 0;
}

require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-bookmark"></i> Manage Reservations</h1>
    <div class="btn-group" role="group">
        <a href="dashboard.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
        <a href="books.php" class="btn btn-outline-primary">
            <i class="bi bi-book"></i> Manage Books
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="get" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Search</label>
                <input type="text" class="form-control" id="search" name="search" 
                       value="<?php echo htmlspecialchars($search); ?>" 
                       placeholder="Book title, author, or user name...">
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">All Statuses</option>
                    <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active</option>
                    <option value="fulfilled" <?php echo $status_filter === 'fulfilled' ? 'selected' : ''; ?>>Fulfilled</option>
                    <option value="cancelled" <?php echo $status_filter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Filter
                    </button>
                </div>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <a href="reservations.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Statistics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-primary"><?php echo number_format($total_reservations); ?></h5>
                <p class="card-text">Total Reservations</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-warning">
                    <?php 
                    $active_count = count(array_filter($reservations, function($r) { return $r['status'] === 'active'; }));
                    echo number_format($active_count);
                    ?>
                </h5>
                <p class="card-text">Active</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-success">
                    <?php 
                    $fulfilled_count = count(array_filter($reservations, function($r) { return $r['status'] === 'fulfilled'; }));
                    echo number_format($fulfilled_count);
                    ?>
                </h5>
                <p class="card-text">Fulfilled</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-danger">
                    <?php 
                    $cancelled_count = count(array_filter($reservations, function($r) { return $r['status'] === 'cancelled'; }));
                    echo number_format($cancelled_count);
                    ?>
                </h5>
                <p class="card-text">Cancelled</p>
            </div>
        </div>
    </div>
</div>

<!-- Reservations Table -->
<?php if (!empty($reservations)): ?>
<div class="card">
    <div class="card-header">
        <h6 class="mb-0">Reservations (<?php echo number_format($total_reservations); ?> total)</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>User</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Notes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $reservation): ?>
                    <tr>
                        <td>
                            <div class="fw-bold"><?php echo htmlspecialchars($reservation['title']); ?></div>
                            <small class="text-muted">by <?php echo htmlspecialchars($reservation['author']); ?></small>
                            <br>
                            <small class="text-muted">
                                <i class="bi bi-tag"></i> <?php echo htmlspecialchars($reservation['category_name'] ?? 'Uncategorized'); ?>
                            </small>
                        </td>
                        <td>
                            <div class="fw-bold"><?php echo htmlspecialchars($reservation['first_name'] . ' ' . $reservation['last_name']); ?></div>
                            <small class="text-muted"><?php echo htmlspecialchars($reservation['email']); ?></small>
                            <br>
                            <small class="text-muted">@<?php echo htmlspecialchars($reservation['username']); ?></small>
                        </td>
                        <td>
                            <?php
                            $status_class = '';
                            $status_icon = '';
                            switch ($reservation['status']) {
                                case 'active':
                                    $status_class = 'bg-warning';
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
                        </td>
                        <td>
                            <div><?php echo formatDate($reservation['reservation_date']); ?></div>
                            <small class="text-muted"><?php echo formatDate($reservation['created_at'], 'M j, Y g:i A'); ?></small>
                        </td>
                        <td>
                            <?php if (!empty($reservation['notes'])): ?>
                                <small><?php echo htmlspecialchars(truncateText($reservation['notes'], 50)); ?></small>
                            <?php else: ?>
                                <small class="text-muted">No notes</small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <?php if ($reservation['status'] === 'active'): ?>
                                <a href="reservations.php?action=fulfill&id=<?php echo $reservation['id']; ?>" 
                                   class="btn btn-success" title="Mark as Fulfilled"
                                   onclick="return confirm('Mark this reservation as fulfilled?')">
                                    <i class="bi bi-check-circle"></i>
                                </a>
                                <a href="reservations.php?action=cancel&id=<?php echo $reservation['id']; ?>" 
                                   class="btn btn-danger" title="Cancel Reservation"
                                   onclick="return confirm('Cancel this reservation? This will restore book availability.')">
                                    <i class="bi bi-x-circle"></i>
                                </a>
                                <?php endif; ?>
                                <a href="../book_details.php?id=<?php echo $reservation['book_id']; ?>" 
                                   class="btn btn-outline-primary" title="View Book">
                                    <i class="bi bi-eye"></i>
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
        <nav aria-label="Reservations pagination" class="mt-4">
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page - 1; ?>&status=<?php echo urlencode($status_filter); ?>&search=<?php echo urlencode($search); ?>">
                        <i class="bi bi-chevron-left"></i> Previous
                    </a>
                </li>
                <?php endif; ?>
                
                <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>&status=<?php echo urlencode($status_filter); ?>&search=<?php echo urlencode($search); ?>">
                        <?php echo $i; ?>
                    </a>
                </li>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page + 1; ?>&status=<?php echo urlencode($status_filter); ?>&search=<?php echo urlencode($search); ?>">
                        Next <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>
<?php else: ?>
<div class="text-center py-5">
    <i class="bi bi-bookmark text-muted" style="font-size: 4rem;"></i>
    <h3 class="mt-3 text-muted">No Reservations Found</h3>
    <p class="text-muted">
        <?php if (!empty($search) || !empty($status_filter)): ?>
            No reservations match your current filters. Try adjusting your search criteria.
        <?php else: ?>
            There are no reservations in the system yet.
        <?php endif; ?>
    </p>
    <a href="reservations.php" class="btn btn-primary">
        <i class="bi bi-arrow-clockwise"></i> View All Reservations
    </a>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?> 