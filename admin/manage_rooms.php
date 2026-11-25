<?php
require '../config/db.php';
require '../includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$msg = '';

// Add New Room
if (isset($_POST['add_room'])) {
    $stmt = $pdo->prepare("INSERT INTO rooms (room_name, room_type, description, facilities, price_per_night, max_guests, room_status) VALUES (?, ?, ?, ?, ?, ?, 'active')");
    $stmt->execute([
        trim($_POST['room_name']),
        trim($_POST['room_type']),
        trim($_POST['description']),
        trim($_POST['facilities']),
        (float)$_POST['price_per_night'],
        (int)$_POST['max_guests']
    ]);
    $msg = "New room added successfully!";
}

// Toggle Active / Inactive Status
if (isset($_POST['toggle_status'])) {
    $room_id = (int)$_POST['room_id'];
    $new_status = $_POST['current_status'] === 'active' ? 'inactive' : 'active';
    $stmt = $pdo->prepare("UPDATE rooms SET room_status = ? WHERE room_id = ?");
    $stmt->execute([$new_status, $room_id]);
    $msg = "Room status updated.";
}

// Update Price
if (isset($_POST['update_price'])) {
    $stmt = $pdo->prepare("UPDATE rooms SET price_per_night = ? WHERE room_id = ?");
    $stmt->execute([(float)$_POST['price_per_night'], (int)$_POST['room_id']]);
    $msg = "Room price updated.";
}

$rooms = $pdo->query("SELECT * FROM rooms ORDER BY room_id DESC")->fetchAll();
?>

<h2 class="mb-4">Manage Rooms</h2>
<?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

<!-- Add Room Form -->
<div class="card p-4 mb-4 shadow-sm">
    <h5 class="mb-3">Add New Room</h5>
    <form method="POST" class="row g-3">
        <div class="col-md-4">
            <input type="text" name="room_name" class="form-control" placeholder="Room Name (e.g., Palm Suite)" required>
        </div>
        <div class="col-md-4">
            <input type="text" name="room_type" class="form-control" placeholder="Room Type (e.g., Ocean View)" required>
        </div>
        <div class="col-md-2">
            <input type="number" step="0.01" name="price_per_night" class="form-control" placeholder="Price (LKR)" required>
        </div>
        <div class="col-md-2">
            <input type="number" name="max_guests" class="form-control" placeholder="Max Guests" min="1" required>
        </div>
        <div class="col-md-6">
            <input type="text" name="facilities" class="form-control" placeholder="Facilities (Wi-Fi, AC, Balcony...)" required>
        </div>
        <div class="col-md-4">
            <input type="text" name="description" class="form-control" placeholder="Short description" required>
        </div>
        <div class="col-md-2">
            <button type="submit" name="add_room" class="btn btn-primary w-100">Add Room</button>
        </div>
    </form>
</div>

<!-- Room List Table -->
<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Room Name</th>
                <th>Type</th>
                <th>Max Guests</th>
                <th>Price / Night (LKR)</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rooms as $r): ?>
                <tr>
                    <td><?= $r['room_id'] ?></td>
                    <td><?= htmlspecialchars($r['room_name']) ?></td>
                    <td><?= htmlspecialchars($r['room_type']) ?></td>
                    <td><?= $r['max_guests'] ?></td>
                    <td>
                        <form method="POST" class="d-flex gap-1">
                            <input type="hidden" name="room_id" value="<?= $r['room_id'] ?>">
                            <input type="number" step="0.01" name="price_per_night" value="<?= $r['price_per_night'] ?>" class="form-control form-control-sm" style="width: 120px;">
                            <button type="submit" name="update_price" class="btn btn-sm btn-outline-primary">Save</button>
                        </form>
                    </td>
                    <td>
                        <span class="badge <?= $r['room_status'] === 'active' ? 'bg-success' : 'bg-secondary' ?>">
                            <?= ucfirst($r['room_status']) ?>
                        </span>
                    </td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="room_id" value="<?= $r['room_id'] ?>">
                            <input type="hidden" name="current_status" value="<?= $r['room_status'] ?>">
                            <button type="submit" name="toggle_status" class="btn btn-sm btn-warning">
                                <?= $r['room_status'] === 'active' ? 'Deactivate' : 'Activate' ?>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require '../includes/footer.php'; ?>
