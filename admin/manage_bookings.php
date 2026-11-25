<?php
require '../config/db.php';
require '../includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$error = '';
$success = '';

if (isset($_POST['update_booking'])) {
    $booking_id = (int)$_POST['booking_id'];
    $action = $_POST['action']; // 'Confirmed' or 'Cancelled'

    if ($action === 'Confirmed') {
        // Fetch this booking's room and dates first
        $bStmt = $pdo->prepare("SELECT * FROM bookings WHERE booking_id = ?");
        $bStmt->execute([$booking_id]);
        $target = $bStmt->fetch();

        // Check if another Confirmed booking already overlaps
        $checkOverlap = $pdo->prepare("
            SELECT COUNT(*) FROM bookings 
            WHERE room_id = ? AND booking_status = 'Confirmed' AND booking_id != ?
              AND check_in < ? AND check_out > ?
        ");
        $checkOverlap->execute([$target['room_id'], $booking_id, $target['check_out'], $target['check_in']]);

        if ($checkOverlap->fetchColumn() > 0) {
            $error = "Cannot confirm Booking #$booking_id: Another confirmed booking overlaps these dates.";
        } else {
            $upd = $pdo->prepare("UPDATE bookings SET booking_status = 'Confirmed' WHERE booking_id = ?");
            $upd->execute([$booking_id]);
            $success = "Booking #$booking_id has been confirmed.";
        }
    } elseif ($action === 'Cancelled') {
        $upd = $pdo->prepare("UPDATE bookings SET booking_status = 'Cancelled' WHERE booking_id = ?");
        $upd->execute([$booking_id]);
        $success = "Booking #$booking_id has been cancelled.";
    }
}

$bookings = $pdo->query("
    SELECT b.*, u.name AS guest_name, u.contact_number, r.room_name 
    FROM bookings b
    JOIN users u ON b.user_id = u.user_id
    JOIN rooms r ON b.room_id = r.room_id
    ORDER BY b.booking_date DESC
")->fetchAll();
?>

<h2 class="mb-4">Manage Guest Reservations</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Guest</th>
                <th>Contact</th>
                <th>Room</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Total (LKR)</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $b): ?>
                <tr>
                    <td>#<?= $b['booking_id'] ?></td>
                    <td><?= htmlspecialchars($b['guest_name']) ?></td>
                    <td><?= htmlspecialchars($b['contact_number']) ?></td>
                    <td><?= htmlspecialchars($b['room_name']) ?></td>
                    <td><?= htmlspecialchars($b['check_in']) ?></td>
                    <td><?= htmlspecialchars($b['check_out']) ?></td>
                    <td><?= number_format($b['total_amount'], 2) ?></td>
                    <td>
                        <span class="badge <?= $b['booking_status'] === 'Confirmed' ? 'bg-success' : ($b['booking_status'] === 'Cancelled' ? 'bg-danger' : 'bg-warning text-dark') ?>">
                            <?= $b['booking_status'] ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($b['booking_status'] === 'Pending'): ?>
                            <form method="POST" class="d-flex gap-1">
                                <input type="hidden" name="booking_id" value="<?= $b['booking_id'] ?>">
                                <button type="submit" name="update_booking" value="1" onclick="this.form.action.value='Confirmed'" class="btn btn-sm btn-success">Confirm</button>
                                <button type="submit" name="update_booking" value="1" onclick="this.form.action.value='Cancelled'" class="btn btn-sm btn-danger">Cancel</button>
                                <input type="hidden" name="action" value="">
                            </form>
                        <?php else: ?>
                            <span class="text-muted small">Processed</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require '../includes/footer.php'; ?>
