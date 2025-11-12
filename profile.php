<?php
require_once 'includes/header.php';
require_once 'includes/database.inc.php';
require_once 'includes/functions.php';
require_once 'includes/footer.php';

session_start();
redirectIfNotLoggedIn();

$pdo = getPDOConnection();
displayHeader("Profile");

$user_id = $_SESSION['user_id'];
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update profile info
    $stmt = $pdo->prepare("UPDATE users SET name = :name, address = :address, phone = :phone, mobile = :mobile, email = :email WHERE id = :id");
    $stmt->execute([
        ':name' => $_POST['name'],
        ':address' => $_POST['address'],
        ':phone' => $_POST['phone'],
        ':mobile' => $_POST['mobile'],
        ':email' => $_POST['email'],
        ':id' => $user_id
    ]);

    // Handle file upload
    if (!empty($_FILES['profile_photo']['name'])) {
        $upload_dir = 'uploads/profiles/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // Delete old photo if exists
        $stmt = $pdo->prepare("SELECT photo_path FROM users WHERE id = :id");
        $stmt->execute([':id' => $user_id]);
        $old_photo = $stmt->fetchColumn();

        if ($old_photo && file_exists($upload_dir . $old_photo)) {
            unlink($upload_dir . $old_photo);
        }

        // Process new photo
        $file_ext = pathinfo($_FILES['profile_photo']['name'], PATHINFO_EXTENSION);
        $filename = 'user_' . $user_id . '.' . $file_ext;
        $destination = $upload_dir . $filename;

        // Validate and move uploaded file
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array(strtolower($file_ext), $allowed_types)) {
            if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $destination)) {
                // Update database with new photo filename
                $stmt = $pdo->prepare("UPDATE users SET photo_path = :photo_path WHERE id = :id");
                $stmt->execute([':photo_path' => $filename, ':id' => $user_id]);
                $message = '<div class="alert alert-success">Profile and photo updated successfully!</div>';
            } else {
                $message = '<div class="alert alert-error">Error uploading photo.</div>';
            }
        } else {
            $message = '<div class="alert alert-error">Invalid file type. Only JPG, JPEG, PNG, GIF allowed.</div>';
        }
    } else {
        $message = '<div class="alert alert-success">Profile updated successfully!</div>';
    }
}

// Get current user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([':id' => $user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Get photo path or use default
$photo_path = (!empty($user['photo_path']) && file_exists('uploads/profiles/' . $user['photo_path']))
    ? 'uploads/profiles/' . $user['photo_path']
    : 'uploads/profiles/default-pfp.png';
?>

    <main>
        <h2>Your Profile</h2>

        <?php echo $message; ?>

        <div class="profile-photo-container">
            <img src="<?= $photo_path ?>" alt="Profile Photo" class="profile-photo" id="profilePhotoPreview">

            <form method="POST" enctype="multipart/form-data" id="photoUploadForm">
                <input type="file" name="profile_photo" id="profile_photo" accept="image/*" style="display: none;">
                <label for="profile_photo" class="button">Change Photo</label>

                <div class="form-group">
                    <label>Name: <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required></label>
                    <label>Address: <textarea name="address" required><?= htmlspecialchars($user['address']) ?></textarea></label>
                    <label>Phone: <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>"></label>
                    <label>Mobile: <input type="text" name="mobile" value="<?= htmlspecialchars($user['mobile']) ?>" required></label>
                    <label>Email: <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required></label>
                    <input type="submit" value="Update Profile" class="button primary">
                </div>
            </form>
        </div>
    </main>

    <script>
        // Preview image before upload
        document.getElementById('profile_photo').addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profilePhotoPreview').src = e.target.result;
                }
                reader.readAsDataURL(this.files[0]);
            }
        });
    </script>

<?php
displayFooter();
?>