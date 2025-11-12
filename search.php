<?php

session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
require_once 'includes/header.php';
require_once 'includes/functions.php';
require_once 'includes/database.inc.php';
require_once 'includes/footer.php';


$pdo = getPDOConnection();
displayHeader("Search Flats");

// Get filters
$filters = [];
$sql = "SELECT * FROM flats WHERE approved = 1";

if (!empty($_GET['price'])) {
    $sql .= " AND price <= :price";
    $filters[':price'] = (float)$_GET['price'];
}

if (!empty($_GET['location'])) {
    $sql .= " AND city LIKE :location";
    $filters[':location'] = '%' . $_GET['location'] . '%';
}

if (!empty($_GET['bedrooms'])) {
    $sql .= " AND bedrooms = :bedrooms";
    $filters[':bedrooms'] = (int)$_GET['bedrooms'];
}

if (!empty($_GET['bathrooms'])) {
    $sql .= " AND bathrooms = :bathrooms";
    $filters[':bathrooms'] = (int)$_GET['bathrooms'];
}

if (isset($_GET['furnished'])) {
    $sql .= " AND rent_conditions LIKE '%furnished%'";
}

$sql .= " ORDER BY price ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($filters);
$flats = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="search-section">
    <form method="GET" class="search-form">
        <label>Max Price: <input type="number" name="price" min="0"></label>
        <label>Location: <input type="text" name="location"></label>
        <label>Bedrooms: <input type="number" name="bedrooms" min="0"></label>
        <label>Bathrooms: <input type="number" name="bathrooms" min="0"></label>
        <label><input type="checkbox" name="furnished"> Furnished</label>
        <input type="submit" value="Search">
    </form>

    <?php if (!empty($flats)): ?>
    <table class="search-results">
        <thead>
            <tr>
                <th>Ref</th>
                <th>Price</th>
                <th>Available From</th>
                <th>Location</th>
                <th>Bedrooms</th>
                <th>Photo</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($flats as $index => $flat): ?>
            <tr class="<?= $index % 2 === 0 ? 'even' : 'odd' ?>">
                <td><?= htmlspecialchars($flat['ref_number']) ?></td>
                <td>$<?= htmlspecialchars($flat['price']) ?></td>
                <td><?= htmlspecialchars($flat['availability_start']) ?></td>
                <td><?= htmlspecialchars($flat['city']) ?></td>
                <td><?= htmlspecialchars($flat['bedrooms']) ?></td>
                <td>
                    <a href="flat_detail.php?id=<?= $flat['id'] ?>" target="_blank">
                        <img src="uploads/flat_<?= $flat['id'] ?>_1.jpg" alt="Flat Photo" width="60">
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p>No flats found matching your criteria.</p>
    <?php endif; ?>
</section>

<?php
displayFooter();
?>