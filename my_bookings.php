<?php
require 'config/db.php';
require 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['cancel_booking_id'])) {
    $booking_id = (int)$_POST['cancel_booking_id'];
    $cancelStmt = $pdo->prepare("
        UPDATE bookings 
        SET booking_status = 'Cancelled' 
        WHERE booking_id = ? AND user_id = ? AND booking_status = 'Pending'
    ");
    $cancelStmt->execute([$booking_id, $_SESSION['user_id']]);
}

$stmt = $pdo->prepare("
    SELECT b.*, r.room_name, r.room_type 
    FROM bookings b
    JOIN rooms r ON b.room_id = r.room_id
    WHERE b.user_id = ?
    ORDER BY b.booking_date DESC
");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();
?>

<h2 class="mb-4">My Bookings</h2>

<?php if (empty($bookings)): ?>
    <div class="alert alert-info">You have no bookings yet. <a href="rooms.php">Browse rooms</a> to make your first reservation!</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>Booking ID</th>
                    <th>Room</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Guests</th>
                    <th>Total (LKR)</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td>#<?= $b['booking_id'] ?></td>
                        <td><?= htmlspecialchars($b['room_name']) ?> <small class="text-muted">(<?= htmlspecialchars($b['room_type']) ?>)</small></td>
                        <td><?= htmlspecialchars($b['check_in']) ?></td>
                        <td><?= htmlspecialchars($b['check_out']) ?></td>
                        <td><?= (int)$b['guests_count'] ?></td>
                        <td><?= number_format($b['total_amount'], 2) ?></td>
                        <td>
                            <?php
                            $badge = match($b['booking_status']) {
                                'Confirmed' => 'bg-success',
                                'Cancelled' => 'bg-danger',
                                default => 'bg-warning text-dark'
                            };
                            ?>
                            <span class="badge <?= $badge ?>"><?= $b['booking_status'] ?></span>
                        </td>
                        <td>
                            <?php if ($b['booking_status'] === 'Pending'): ?>
                                <form method="POST" onsubmit="return confirm('Cancel this pending booking?');">
                                    <input type="hidden" name="cancel_booking_id" value="<?= $b['booking_id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted small">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
