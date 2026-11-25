<?php
require 'config/db.php';
require 'includes/header.php';

$check_in  = $_GET['check_in'] ?? '';
$check_out = $_GET['check_out'] ?? '';
$guests    = isset($_GET['guests']) && $_GET['guests'] !== '' ? (int)$_GET['guests'] : 1;
$room_type = trim($_GET['room_type'] ?? '');
$max_price = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (float)$_GET['max_price'] : 0;

$sql = "SELECT * FROM rooms WHERE room_status = 'active' AND max_guests >= :guests";
$params = [':guests' => $guests];

if ($room_type !== '') {
    $sql .= " AND room_type = :room_type";
    $params[':room_type'] = $room_type;
}

if ($max_price > 0) {
    $sql .= " AND price_per_night <= :max_price";
    $params[':max_price'] = $max_price;
}

if ($check_in && $check_out && $check_out > $check_in) {
    $sql .= " AND room_id NOT IN (
                SELECT room_id FROM bookings 
                WHERE booking_status = 'Confirmed'
                  AND check_in < :check_out 
                  AND check_out > :check_in
              )";
    $params[':check_in'] = $check_in;
    $params[':check_out'] = $check_out;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rooms = $stmt->fetchAll();

// Fetch distinct room types for the dropdown filter
$types = $pdo->query("SELECT DISTINCT room_type FROM rooms WHERE room_status = 'active'")->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="mb-4">
    <div class="text-uppercase small fw-semibold" style="letter-spacing: 0.16em; color: #8C6D3F;">Accommodations</div>
    <h1 class="display-5 mb-1">Rooms &amp; Coastal Suites</h1>
    <p class="text-muted">Select your dates and preferences to view available stays above Mirissa Bay.</p>
</div>

<!-- Filter & Availability Bar -->
<form method="GET" class="card p-4 mb-5 shadow-sm">
    <div class="row g-3 align-items-end">
        <div class="col-md-2">
            <label class="form-label small text-uppercase text-muted fw-semibold">Check-in</label>
            <input type="date" name="check_in" id="search_check_in" value="<?= htmlspecialchars($check_in) ?>" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label small text-uppercase text-muted fw-semibold">Check-out</label>
            <input type="date" name="check_out" id="search_check_out" value="<?= htmlspecialchars($check_out) ?>" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label small text-uppercase text-muted fw-semibold">Guests</label>
            <input type="number" name="guests" value="<?= $guests ?>" min="1" max="10" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label small text-uppercase text-muted fw-semibold">Room Type</label>
            <select name="room_type" class="form-select">
                <option value="">All Types</option>
                <?php foreach ($types as $t): ?>
                    <option value="<?= htmlspecialchars($t) ?>" <?= $room_type === $t ? 'selected' : '' ?>>
                        <?= htmlspecialchars($t) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small text-uppercase text-muted fw-semibold">Max Price (LKR)</label>
            <input type="number" name="max_price" value="<?= $max_price > 0 ? $max_price : '' ?>" placeholder="e.g. 25000" class="form-control">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-forest rounded-pill w-100">Filter</button>
            <a href="rooms.php" class="btn btn-outline-secondary rounded-pill">Reset</a>
        </div>
    </div>
</form>

<!-- Room Cards Grid -->
<div class="row g-4">
    <?php if (empty($rooms)): ?>
        <div class="col-12">
            <div class="alert alert-warning rounded-4">No rooms match your selected dates or filter criteria. Try adjusting your dates or resetting filters.</div>
        </div>
    <?php else: ?>
        <?php foreach ($rooms as $room): ?>
            <div class="col-md-4">
                <div class="card h-100 overflow-hidden shadow-sm">
                    <img src="<?= htmlspecialchars($room['image_path']) ?>" 
                         onerror="this.src='https://placehold.co'"
                         class="card-img-top" 
                         alt="<?= htmlspecialchars($room['room_name']) ?>" 
                         style="height: 220px; object-fit: cover;">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-uppercase fw-semibold" style="letter-spacing: 0.14em; color: #8C6D3F;">
                                <?= htmlspecialchars($room['room_type']) ?>
                            </span>
                            <span class="badge rounded-pill bg-light text-dark border">Up to <?= (int)$room['max_guests'] ?> guests</span>
                        </div>
                        <h3 class="h4 mb-2"><?= htmlspecialchars($room['room_name']) ?></h3>
                        <p class="text-muted small mb-3"><?= htmlspecialchars($room['description']) ?></p>
                        <p class="small mb-4"><strong>Amenities:</strong> <?= htmlspecialchars($room['facilities']) ?></p>
                        
                        <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold fs-6">LKR <?= number_format($room['price_per_night']) ?></span>
                                <small class="text-muted d-block">per night</small>
                            </div>
                            <a href="booking.php?room_id=<?= $room['room_id'] ?>&check_in=<?= urlencode($check_in) ?>&check_out=<?= urlencode($check_out) ?>&guests=<?= $guests ?>" 
                               class="btn btn-forest rounded-pill px-4">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>
