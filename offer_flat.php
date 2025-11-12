<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';
require_once 'includes/database.inc.php';
require_once 'includes/footer.php';
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once 'includes/header.php';
require_once 'includes/database.inc.php';
require_once 'includes/functions.php';
require_once 'includes/footer.php';



redirectIfNotLoggedIn();

if ($_SESSION['role'] !== 'owner') {
    header("Location: index.php");
    exit();
}

$pdo = getPDOConnection();
displayHeader("Offer Flat");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO flats (owner_id, address, city, postal_code, price, availability_start, availability_end, bedrooms, bathrooms, size, rent_conditions, heating, air_conditioning, access_control, parking, backyard, playground, storage, approved) VALUES (:owner_id, :address, :city, :postal, :price, :start, :end, :bedrooms, :bathrooms, :size, :cond, :heat, :ac, :access, :park, :yard, :play, :store, 0)");

    $stmt->execute([
        ':owner_id' => $_SESSION['user_id'],
        ':address' => $_POST['address'],
        ':city' => $_POST['city'],
        ':postal' => $_POST['postal_code'],
        ':price' => $_POST['price'],
        ':start' => $_POST['start_date'],
        ':end' => $_POST['end_date'],
        ':bedrooms' => $_POST['bedrooms'],
        ':bathrooms' => $_POST['bathrooms'],
        ':size' => $_POST['size'],
        ':cond' => $_POST['conditions'],
        ':heat' => isset($_POST['heating']),
        ':ac' => isset($_POST['air_conditioning']),
        ':access' => isset($_POST['access_control']),
        ':park' => isset($_POST['parking']),
        ':yard' => $_POST['backyard'],
        ':play' => isset($_POST['playground']),
        ':store' => isset($_POST['storage'])
    ]);

    $flat_id = $pdo->lastInsertId();

    for ($i = 1; $i <= 3; $i++) {
        $img = $_FILES["photo$i"];
        $path = "uploads/flat_{$flat_id}_{$i}.jpg";
        move_uploaded_file($img['tmp_name'], $path);
    }

    header("Location: offer_flat.php?success=1");
    exit;
}
?>

<main>
    <h2>Offer Flat</h2>
    <?php if (isset($_GET['success'])): ?>
        <p class="success">✅ Flat submitted successfully and is pending manager approval.</p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label class="required">Address: <input name="address" required></label>
        <label class="required">City: <input name="city" required></label>
        <label class="required">Postal Code: <input name="postal_code" required></label>
        <label class="required">Price: <input type="number" name="price" required></label>
        <label class="required">Available From: <input type="date" name="start_date" required></label>
        <label class="required">To: <input type="date" name="end_date" required></label>
        <label class="required">Bedrooms: <input type="number" name="bedrooms" required></label>
        <label class="required">Bathrooms: <input type="number" name="bathrooms" required></label>
        <label class="required">Size (sqm): <input type="number" name="size" required></label>
        <label class="required">Rent Conditions: <textarea name="conditions" required></textarea></label>

        <label><input type="checkbox" name="heating"> Heating</label>
        <label><input type="checkbox" name="air_conditioning"> Air Conditioning</label>
        <label><input type="checkbox" name="access_control"> Access Control</label>
        <label><input type="checkbox" name="parking"> Parking</label>
        <label>Backyard:
            <select name="backyard">
                <option value="none">None</option>
                <option value="individual">Individual</option>
                <option value="shared">Shared</option>
            </select>
        </label>
        <label><input type="checkbox" name="playground"> Playground</label>
        <label><input type="checkbox" name="storage"> Storage</label>

        <label class="required">Photo 1: <input type="file" name="photo1" required></label>
        <label class="required">Photo 2: <input type="file" name="photo2" required></label>
        <label class="required">Photo 3: <input type="file" name="photo3" required></label>

        <input type="submit" value="Submit Flat">
    </form>
</main>

<?php
displayFooter();
?>