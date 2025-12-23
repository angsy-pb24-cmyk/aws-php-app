<?php
include '../_base.php';

// get user data
$user_id = $_SESSION['user']->id;
$stmt = $_db->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_OBJ);

// Update user profile
if (is_post()) {
    $username = req('username');
    $email = req('email');
    $password = req('password');
    
    
    if ($_FILES['photo']['error'] == 0) {
        $photo_name = $_FILES['photo']['name'];
        $photo_tmp_name = $_FILES['photo']['tmp_name'];
        $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/images/profile_pics/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $photo_path = $upload_dir . $photo_name;
    
        if (move_uploaded_file($photo_tmp_name, $photo_path)) {
            $profile_pic_db_path = 'images/profile_pics/' . $photo_name;
            $stmt = $_db->prepare('UPDATE users SET photo = ? WHERE id = ?');
            $stmt->execute([$profile_pic_db_path, $user_id]);
        } else {
            $error_message = "Failed to upload the photo.";
        }
    }
    

    // Update username email and password
    $update_query = 'UPDATE users SET fullname = ?, email = ?';
    $params = [$username, $email];

    if ($password) {
        
        $hashed_password = sha1($password);
        $update_query .= ', password = ?';
        $params[] = $hashed_password;
    }

    $update_query .= ' WHERE id = ?';
    $params[] = $user_id;

    // update query
    try {
        $stmt = $_db->prepare($update_query);
        $stmt->execute($params);
        
        redirect('/user/profile.php');
    } catch (Exception $e) {
        
        $error_message = "Error updating profile: " . $e->getMessage();
    }
}

$_title = 'Update Profile';
include '../_head.php';
?>

<div class="container">


    <form method="post" enctype="multipart/form-data">
        <div>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= ($user->fullname) ?>" required>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= ($user->email) ?>" required>
        </div>

        <div>
            <label for="password">New Password (Leave blank to keep current)</label>
            <input type="password" id="password" name="password">
        </div>

        <div>
            <label for="photo">Profile Picture</label>
            <input type="file" id="photo" name="photo">
            <br>
            <?php if (!empty($user->profile_pic)): ?>
            <img src="/<?= htmlspecialchars($user->profile_pic) ?>" style="width: 100px; height: 100px; border-radius: 50%;">
            <?php endif; ?>

        </div>

        <div>
            <button type="submit" class="btn">Update Profile</button>
        </div>
    </form>
</div>

<?php
include '../_foot.php';
?>