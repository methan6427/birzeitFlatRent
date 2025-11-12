<?php
require_once 'includes/header.php';
require_once 'includes/database.inc.php';
require_once 'includes/functions.php';
require_once 'includes/footer.php';

session_start();
$pdo = getPDOConnection();
displayHeader("Flat Details");

$flat_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM flats WHERE id = :id");
$stmt->execute([':id' => $flat_id]);
$flat = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$flat) {
    header("Location: search.php");
    exit();
}

// Check if flat is available
$is_available = $flat['approved'] == 1
    && date('Y-m-d') >= $flat['availability_start']
    && date('Y-m-d') <= $flat['availability_end'];
?>

    <main>
        <div class="flat-detail-container">
            <h2><?= htmlspecialchars($flat['title']) ?></h2>

            <div class="flat-images">
                <figure class="main-image">
                    <img src="uploads/flat_<?= $flat_id ?>_1.jpg" alt="Main view of the flat" '">
                    <figcaption>Main View</figcaption>
                </figure>
                <figure class="secondary-image">
                    <img src="uploads/flat_<?= $flat_id ?>_2.jpg" alt="Living area" ">
                    <figcaption>Living Area</figcaption>
                </figure>
                <figure class="secondary-image">
                    <img src="uploads/flat_<?= $flat_id ?>_3.jpg" alt="Bedroom" ">
                    <figcaption>Bedroom</figcaption>
                </figure>
            </div>

            <div class="flat-detail-content">
                <div class="flat-info">
                    <div class="flat-header">
                        <h3><?= htmlspecialchars($flat['address']) ?>, <?= htmlspecialchars($flat['city']) ?></h3>
                        <div class="price-badge">$<?= number_format($flat['price']) ?>/month</div>
                    </div>

                    <div class="flat-meta">
                        <span><i class="fas fa-bed"></i> <?= $flat['bedrooms'] ?> Bedrooms</span>
                        <span><i class="fas fa-bath"></i> <?= $flat['bathrooms'] ?> Bathrooms</span>
                        <span><i class="fas fa-ruler-combined"></i> <?= $flat['size'] ?> sqm</span>
                    </div>

                    <div class="flat-description">
                        <h4>Description</h4>
                        <p><?= nl2br(htmlspecialchars($flat['description'])) ?></p>
                    </div>

                    <div class="flat-features">
                        <h4>Features</h4>
                        <ul>
                            <li><?= $flat['heating'] ? '<i class="fas fa-check"></i> Heating' : '<i class="fas fa-times"></i> No Heating' ?></li>
                            <li><?= $flat['air_conditioning'] ? '<i class="fas fa-check"></i> Air Conditioning' : '<i class="fas fa-times"></i> No AC' ?></li>
                            <li><?= $flat['access_control'] ? '<i class="fas fa-check"></i> Access Control' : '<i class="fas fa-times"></i> No Access Control' ?></li>
                            <?php if ($flat['parking']): ?>
                                <li><i class="fas fa-check"></i> Parking Available</li>
                            <?php endif; ?>
                            <?php if ($flat['backyard'] !== 'none'): ?>
                                <li><i class="fas fa-check"></i> <?= ucfirst($flat['backyard']) ?> Backyard</li>
                            <?php endif; ?>
                            <?php if ($flat['playground']): ?>
                                <li><i class="fas fa-check"></i> Playground</li>
                            <?php endif; ?>
                            <?php if ($flat['storage']): ?>
                                <li><i class="fas fa-check"></i> Storage</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

                <div class="flat-actions">
                    <div class="action-card">
                        <h4>Rent Conditions</h4>
                        <p><?= nl2br(htmlspecialchars($flat['rent_conditions'])) ?></p>

                        <div class="availability <?= $is_available ? 'available' : 'unavailable' ?>">
                            <?= $is_available ? 'Available Now' : 'Currently Unavailable' ?>
                        </div>

                        <div class="action-buttons">
                            <a href="preview_request.php?id=<?= $flat_id ?>" class="button">Request Viewing</a>

                                <a href="rent_flat.php?id=<?= $flat_id ?>" class="button primary">Rent This Flat</a>

                            <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'owner'): ?>
                                <a href="edit_flat.php?id=<?= $flat_id ?>" class="button secondary">Edit Listing</a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="nearby-places">
                        <h4>Nearby Places</h4>
                        <ul>
                            <li>
                                <i class="fas fa-shopping-cart"></i>
                                <a href="https://www.google.com/maps" target="_blank">Supermarket - 0.3 miles</a>
                            </li>
                            <li>
                                <i class="fas fa-school"></i>
                                <a href="https://www.google.com/maps" target="_blank">School - 0.5 miles</a>
                            </li>
                            <li>
                                <i class="fas fa-bus"></i>
                                <a href="https://www.google.com/maps" target="_blank">Bus Stop - 0.1 miles</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>

<?php
displayFooter();
?>