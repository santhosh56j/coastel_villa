<?php
require 'config/db.php';
require 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM rooms WHERE room_status = 'active' LIMIT 3");
$featured_rooms = $stmt->fetchAll();
?>

<!-- Full-Bleed Hero Banner -->
<section class="hero-wrapper" style="background-image: url('assets/images/villa/hero.jpg'), linear-gradient(135deg, #1b3b34, #2c5249);">
    <div class="container">
        <div class="hero-content">
            <div class="hero-kicker">Your private edge of the island</div>
            <h1 class="hero-title">Where the ocean<br><em>slows you down.</em></h1>
            <p class="fs-6 text-white-50 mb-4" style="max-width: 460px;">
                An intimate coastal villa above Mirissa Bay, made for salt-air mornings, unhurried afternoons and sunsets worth staying for.
            </p>
            <a href="rooms.php" class="btn btn-light rounded-pill px-4 py-2 fw-medium">
                Find your room &rarr;
            </a>
        </div>
    </div>
</section>

<!-- Floating Pill Availability Search Bar -->
<div class="container floating-search-container">
    <form action="rooms.php" method="GET" class="pill-search-bar">
        <div class="row g-3 align-items-center">
            <div class="col-lg-3 pill-divider">
                <div class="pill-field">
                    <label for="search_check_in">Check In</label>
                    <input type="date" name="check_in" id="search_check_in" required>
                </div>
            </div>
            <div class="col-lg-3 pill-divider">
                <div class="pill-field">
                    <label for="search_check_out">Check Out</label>
                    <input type="date" name="check_out" id="search_check_out" required>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="pill-field">
                    <label>Guests</label>
                    <div class="d-flex align-items-center justify-content-between pe-lg-3">
                        <span><strong id="guest_label">2</strong> guests</span>
                        <input type="hidden" name="guests" id="guest_input" value="2">
                        <div class="d-flex gap-2">
                            <button type="button" class="guest-stepper-btn" onclick="changeGuests(-1)">&minus;</button>
                            <button type="button" class="guest-stepper-btn" onclick="changeGuests(1)">+</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 text-lg-end">
                <button type="submit" class="btn btn-forest rounded-pill w-100 py-3 fw-medium">Search rooms</button>
            </div>
        </div>
    </form>
</div>

<!-- Editorial Villa Story Section -->
<section id="villa" class="container py-5 my-4">
    <div class="row align-items-center g-5">
        <div class="col-lg-4">
            <div class="text-uppercase small fw-semibold mb-2" style="letter-spacing: 0.16em; color: #8C6D3F;">A slower kind of stay</div>
            <h2 class="display-5 mb-0">Close to everything, far from the rush.</h2>
        </div>
        <div class="col-lg-4">
            <p class="text-muted mb-0 lh-lg">
                Set into the hillside above Mirissa, Tide &amp; Palm brings together Sri Lankan craftsmanship, thoughtful hosting and the easy rhythm of the southern coast.
            </p>
        </div>
        <div class="col-lg-4">
            <div class="row text-start">
                <div class="col-6">
                    <div class="serif-font display-5 text-dark">6</div>
                    <div class="small text-uppercase text-muted" style="letter-spacing: 0.12em;">Private Rooms</div>
                </div>
                <div class="col-6">
                    <div class="serif-font display-5 text-dark">80m</div>
                    <div class="small text-uppercase text-muted" style="letter-spacing: 0.12em;">To the Ocean</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Rooms Preview -->
<section id="experiences" class="container pb-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <div class="text-uppercase small fw-semibold" style="letter-spacing: 0.16em; color: #8C6D3F;">Accommodations</div>
            <h2 class="h1 mb-0">Curated Coastal Suites</h2>
        </div>
        <a href="rooms.php" class="text-decoration-none fw-medium" style="color: var(--forest-green);">View all rooms &rarr;</a>
    </div>
    <div class="row g-4">
        <?php foreach ($featured_rooms as $room): ?>
            <div class="col-md-4">
                <div class="card h-100 overflow-hidden shadow-sm">
                    <div class="card-body p-4 d-flex flex-column">
                        <span class="small text-uppercase mb-2" style="letter-spacing: 0.14em; color: #8C6D3F;"><?= htmlspecialchars($room['room_type']) ?></span>
                        <h3 class="h4 mb-2"><?= htmlspecialchars($room['room_name']) ?></h3>
                        <p class="text-muted small mb-3"><?= htmlspecialchars($room['description']) ?></p>
                        <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">LKR <?= number_format($room['price_per_night']) ?> <small class="text-muted fw-normal">/ night</small></span>
                            <a href="booking.php?room_id=<?= $room['room_id'] ?>" class="btn btn-forest btn-sm rounded-pill px-3">Reserve</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<script>
function changeGuests(delta) {
    const input = document.getElementById('guest_input');
    const label = document.getElementById('guest_label');
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > 10) val = 10;
    input.value = val;
    label.textContent = val;
}
</script>

<?php require 'includes/footer.php'; ?>
