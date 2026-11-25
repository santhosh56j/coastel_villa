<?php
require 'config/db.php';
require 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userStmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$userStmt->execute([$_SESSION['user_id']]);
$currentUser = $userStmt->fetch();

$rooms = $pdo->query("SELECT * FROM rooms WHERE room_status = 'active'")->fetchAll();

$selected_room_id = $_GET['room_id'] ?? '';
$check_in = $_GET['check_in'] ?? '';
$check_out = $_GET['check_out'] ?? '';
$guests = $_GET['guests'] ?? 1;

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_id = (int)$_POST['room_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $guests = (int)$_POST['guests'];

    $rStmt = $pdo->prepare("SELECT * FROM rooms WHERE room_id = ? AND room_status = 'active'");
    $rStmt->execute([$room_id]);
    $room = $rStmt->fetch();

    if (!$room) {
        $error = "Invalid room selected.";
    } elseif ($check_in < date('Y-m-d') || $check_out <= $check_in) {
        $error = "Please select valid check-in and check-out dates.";
    } elseif ($guests < 1 || $guests > $room['max_guests']) {
        $error = "Guest count exceeds this room's maximum occupancy ({$room['max_guests']}).";
    } else {
        $overlapStmt = $pdo->prepare("
            SELECT COUNT(*) FROM bookings 
            WHERE room_id = ? AND booking_status = 'Confirmed'
              AND check_in < ? AND check_out > ?
        ");
        $overlapStmt->execute([$room_id, $check_out, $check_in]);

        if ($overlapStmt->fetchColumn() > 0) {
            $error = "Sorry, this room is already booked and confirmed for those dates.";
        } else {
            $d1 = new DateTime($check_in);
            $d2 = new DateTime($check_out);
            $nights = $d1->diff($d2)->days;
            $total_amount = $nights * $room['price_per_night'];

            $insert = $pdo->prepare("
                INSERT INTO bookings (user_id, room_id, check_in, check_out, guests_count, total_amount, booking_status)
                VALUES (?, ?, ?, ?, ?, ?, 'Pending')
            ");
            $insert->execute([$_SESSION['user_id'], $room_id, $check_in, $check_out, $guests, $total_amount]);
            $success = "Booking request submitted! Total: LKR " . number_format($total_amount, 2) . ". View status in My Bookings.";
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm p-4">
            <h3 class="mb-3">Book Your Coastal Stay</h3>
            <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?> <a href="my_bookings.php" class="alert-link">Go to My Bookings</a></div>
            <?php endif; ?>

            <form method="POST">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Guest Name</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($currentUser['name']) ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="<?= htmlspecialchars($currentUser['email']) ?>" readonly>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Select Room</label>
                    <select name="room_id" id="room_select" class="form-select" required>
                        <?php foreach ($rooms as $r): ?>
                            <option value="<?= $r['room_id'] ?>" 
                                    data-price="<?= $r['price_per_night'] ?>"
                                    <?= ($r['room_id'] == $selected_room_id) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($r['room_name']) ?> (Max <?= $r['max_guests'] ?> guests - LKR <?= number_format($r['price_per_night'], 2) ?>/night)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Check-in Date</label>
                        <input type="date" name="check_in" id="book_check_in" value="<?= htmlspecialchars($check_in) ?>" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Check-out Date</label>
                        <input type="date" name="check_out" id="book_check_out" value="<?= htmlspecialchars($check_out) ?>" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Number of Guests</label>
                        <input type="number" name="guests" value="<?= (int)$guests ?>" min="1" max="10" class="form-control" required>
                    </div>
                </div>
                <div id="date_error" class="text-danger small mb-2"></div>

                <div class="alert alert-info d-flex justify-content-between align-items-center">
                    <span>Duration: <strong><span id="nights_display">0</span> night(s)</strong></span>
                    <span class="fs-5">Estimated Total: <strong>LKR <span id="total_display">0.00</span></strong></span>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-lg">Confirm Booking Request</button>
            </form>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
