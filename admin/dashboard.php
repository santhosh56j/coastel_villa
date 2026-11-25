<?php
require '../config/db.php';
require '../includes/header.php';

// Strict Admin Access Control
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Fetch summary statistics
$totalRooms = $pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn();
$pendingBookings = $pdo->query("SELECT COUNT(*) FROM bookings WHERE booking_status = 'Pending'")->fetchColumn();
$confirmedBookings = $pdo->query("SELECT COUNT(*) FROM bookings WHERE booking_status = 'Confirmed'")->fetchColumn();
$totalRevenue = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM bookings WHERE booking_status = 'Confirmed'")->fetchColumn();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Administrator Dashboard</h2>
    <div>
        <a href="manage_rooms.php" class="btn btn-primary">Manage Rooms</a>
        <a href="manage_bookings.php" class="btn btn-success">Manage Bookings</a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary p-3 shadow-sm">
            <h5>Total Rooms</h5>
            <p class="display-6 fw-bold mb-0"><?= $totalRooms ?></p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-dark bg-warning p-3 shadow-sm">
            <h5>Pending Requests</h5>
            <p class="display-6 fw-bold mb-0"><?= $pendingBookings ?></p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success p-3 shadow-sm">
            <h5>Confirmed Stays</h5>
            <p class="display-6 fw-bold mb-0"><?= $confirmedBookings ?></p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-dark p-3 shadow-sm">
            <h5>Confirmed Revenue</h5>
            <p class="fs-4 fw-bold mb-0 mt-2">LKR <?= number_format($totalRevenue, 2) ?></p>
        </div>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
