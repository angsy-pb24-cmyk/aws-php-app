<?php
include '../_base.php';  // This assumes _base.php is in the root directory.

$_title = 'Login';
$email = $password = '';

if (is_post()) {
    $email = post('email');
    $password = post('password');

    if (!$email || !$password) {
        $_err['login'] = 'Email and password are required.';
    } else {
        $error = login_user($email, $password);
        if ($error) {
            $_err['login'] = $error;
        } else {
            redirect('../index.php');


        }
    }
}
$_title = 'Login';
include '../_head.php';  // Correctly reference the _head.php file

?>

<h2>Login</h2>

<form method="post">
    <div>
        <label>Email:</label>
        <?php html_text('email'); ?>
    </div>

    <div>
        <label>Password:</label>
        <?php html_password('password'); ?>
    </div>

    <small style="color:red"><?php err('login'); ?></small>

    <button type="submit", style="color:green">Login</button>
</form>

<p>Don't have an account? <a href="register.php">Register here</a></p>

<?php include '../_foot.php';  // Correctly reference the _foot.php file ?>
