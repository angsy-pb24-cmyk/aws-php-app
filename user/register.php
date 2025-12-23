<?php
include '../_base.php';  // Include core setup

$_title = 'Register';
$fullname = $email = $password = $confirm = '';

if (is_post()) {
    // Retrieve and trim input
    $fullname = post('fullname');
    $email    = post('email');
    $password = post('password');
    $confirm  = post('confirm');

    // Basic validations
    if (!$fullname) {
        $_err['fullname'] = 'Full name is required.';
    }
    if (!$email || !is_email($email)) {
        $_err['email'] = 'A valid email is required.';
    }
    if (!$password) {
        $_err['password'] = 'Password is required.';
    }
    if ($password !== $confirm) {
        $_err['confirm'] = 'Passwords do not match.';
    }

    // If no validation errors, attempt registration
    if (empty($_err)) {
        // Register user with default photo
        $error = register_user($fullname, $email, $password, 'default.jpg');
        if ($error) {
            $_err['email'] = $error;
        } else {
            // Get new user's ID
            global $_db;
            $userId = $_db->lastInsertId();

            // Handle optional photo upload
            $file = get_file('photo');
            if ($file) {
                $uploads_dir = dirname(__DIR__) . '/images/profile_pics';
                if (!is_dir($uploads_dir)) {
                    mkdir($uploads_dir, 0777, true);
                }
                $ext       = pathinfo($file->name, PATHINFO_EXTENSION);
                $filename  = $userId . '_' . uniqid() . '.' . $ext;
                $target    = $uploads_dir . DIRECTORY_SEPARATOR . $filename;
                if (move_uploaded_file($file->tmp_name, $target)) {
                    // Update user's photo in database
                    $stm = $_db->prepare("UPDATE users SET photo = ? WHERE id = ?");
                    $stm->execute([$filename, $userId]);
                }
            }

            // Success message and redirect to login
            temp('success', 'Registration successful! Please log in.');
            redirect('/user/login.php');

        }
    }
}

include '../_head.php';  // Include header
?>

<h2>Register</h2>

<?php if ($msg = temp('success')): ?>
    <div style="color:green;"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <div>
        <label>Full Name:</label>
        <?php html_text('fullname'); ?>
        <small style="color:red;"><?php err('fullname'); ?></small>
    </div>

    <div>
        <label>Email:</label>
        <?php html_text('email'); ?>
        <small style="color:red;"><?php err('email'); ?></small>
    </div>

    <div>
        <label>Password:</label>
        <?php html_password('password'); ?>
        <small style="color:red;"><?php err('password'); ?></small>
    </div>

    <div>
        <label>Confirm Password:</label>
        <?php html_password('confirm'); ?>
        <small style="color:red;"><?php err('confirm'); ?></small>
    </div>

    <div>
        <label>Profile Photo (optional):</label>
        <input type="file" name="photo" accept="image/*">
    </div>

    <button type="submit">Register</button>
</form>

<p>Already have an account? <a href="login.php">Login here</a>.</p>

<?php include '../_foot.php'; ?>
