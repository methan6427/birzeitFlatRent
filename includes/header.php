<?php
// Buffer output so pages can still redirect or start a session after printing the header,
// whatever the host's output_buffering setting is.
if (ob_get_level() === 0) {
    ob_start();
}

function displayHeader($title) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Birzeit Flat Rent - <?= htmlspecialchars($title) ?></title>
        <link rel="stylesheet" href="../css/main.css">
    </head>
<body>
    <p class="demo-notice" role="note">Student project demo. Use made-up details here, never a real card number or a password you use elsewhere.</p>
    <header>
        <div class="logo">
            <img src="/uploads/logo.png" alt="Flat Logo" class="site-logo" />
            <h1>Birzeit Flat Rent</h1>
        </div>
        <div class="user-actions">
            <?php
            $photo_path = 'uploads/profiles/default-pfp.png';

            if (isset($_SESSION['user_id'])):
                $pdo = getPDOConnection();
                $stmt = $pdo->prepare("SELECT photo_path FROM users WHERE id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $user = $stmt->fetch();

                if (!empty($user['photo_path']) && file_exists('uploads/profiles/' . $user['photo_path'])) {
                    $photo_path = 'uploads/profiles/' . $user['photo_path'];
                }
            endif;
            ?>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="profile.php">Profile</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="index.php">Register</a>
            <?php endif; ?>
            <img src="<?= $photo_path ?>" alt="Profile Photo" class="header-profile-photo">
        </div>

    </header>
<div class="container">
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="search.php">Search Flats</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="profile.php">Profile</a></li>
                <?php if ($_SESSION['role'] === 'customer'): ?>
                    <li><a href="view_messages.php">Messages</a></li>
                <?php elseif ($_SESSION['role'] === 'owner'): ?>
                    <li><a href="offer_flat.php">Offer Flat</a></li>
                    <li><a href="view_messages.php">Messages</a></li>
                <?php endif; ?>
            <?php endif; ?>
        </ul>
    </nav>
    <main>
    <?php
}