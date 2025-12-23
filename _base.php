<?php

session_start();

// ============================================================================
// Global Variables
// ============================================================================
$_err = [];
$_user = $_SESSION['user'] ?? null;

// ============================================================================
// Request Helpers
// ============================================================================
function is_get() {
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}

function is_post() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function get($key, $default = null) {
    $value = $_GET[$key] ?? $default;
    return is_array($value) ? array_map('trim', $value) : trim($value);
}

function post($key, $default = null) {
    $value = $_POST[$key] ?? $default;
    return is_array($value) ? array_map('trim', $value) : trim($value);
}

function req($key, $default = null) {
    $value = $_REQUEST[$key] ?? $default;
    return is_array($value) ? array_map('trim', $value) : trim($value);
}

// ============================================================================
// Redirect & Flash Message
// ============================================================================
function redirect($url = null) {
    $url ??= $_SERVER['REQUEST_URI'];
    header("Location: $url");
    exit;
}

function temp($key, $value = null) {
    if ($value !== null) {
        $_SESSION["temp_$key"] = $value;
    } else {
        $val = $_SESSION["temp_$key"] ?? null;
        unset($_SESSION["temp_$key"]);
        return $val;
    }
}

// ============================================================================
// Upload Helpers
// ============================================================================
function get_file($key) {
    $f = $_FILES[$key] ?? null;
    return ($f && $f['error'] === 0) ? (object)$f : null;
}

function save_photo($user, $directory = 'images/profile_pics') {
    // Ensure the uploads directory exists
    if (!is_dir($directory)) {
        mkdir($directory, 0777, true);  // Create the directory if it doesn't exist
    }

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['photo']['tmp_name'];
        $name = $_FILES['photo']['name'];
        $ext = pathinfo($name, PATHINFO_EXTENSION);
        
        // Generate a unique name for the image
        $new_name = $user->id . '.' . $ext;

        // Path where the image will be saved
        $target_path = $directory . DIRECTORY_SEPARATOR . $new_name;

        // Move the uploaded file to the target directory
        if (move_uploaded_file($tmp_name, $target_path)) {
            // Update the user's photo path in the database (if necessary)
            $user->photo = $new_name;
            // Save the user object or perform additional actions if needed
        } else {
            throw new Exception("Failed to upload photo.");
        }
    } else {
        throw new Exception("No file uploaded or error in the upload.");
    }
}



// ============================================================================
// Validations
// ============================================================================
function is_email($value) {
    return filter_var($value, FILTER_VALIDATE_EMAIL);
}

function is_money($value) {
    return preg_match('/^\-?\d+(\.\d{1,2})?$/', $value);
}

// ============================================================================
// HTML Helpers
// ============================================================================
function encode($value) {
    return htmlentities($value);
}

function html_text($key, $attr = '') {
    $value = encode($GLOBALS[$key] ?? '');
    echo "<input type='text' id='$key' name='$key' value='$value' $attr>";
}

function html_password($key, $attr = '') {
    $value = encode($GLOBALS[$key] ?? '');
    echo "<input type='password' id='$key' name='$key' value='$value' $attr>";
}

function html_hidden($key, $attr = '') {
    $value = encode($GLOBALS[$key] ?? '');
    echo "<input type='hidden' id='$key' name='$key' value='$value' $attr>";
}

function html_textarea($key, $attr = '') {
    $value = encode($GLOBALS[$key] ?? '');
    echo "<textarea id='$key' name='$key' $attr>$value</textarea>";
}

function html_select($key, $items, $default = '- Select One -', $attr = '') {
    $value = encode($GLOBALS[$key] ?? '');
    echo "<select id='$key' name='$key' $attr>";
    if ($default !== null) echo "<option value=''>$default</option>";
    foreach ($items as $id => $text) {
        $state = $id == $value ? 'selected' : '';
        echo "<option value='$id' $state>$text</option>";
    }
    echo '</select>';
}

// ============================================================================
// Error Display
// ============================================================================
function err($key) {
    global $_err;
    echo $_err[$key] ?? '<span></span>';
}

// ============================================================================
// Database Connection
// ============================================================================
try {
    $_db = new PDO('mysql:host=localhost;dbname=creative_art', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
    ]);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// ============================================================================
// Unique/Exists Check
// ============================================================================
function is_unique($value, $table, $field) {
    global $_db;
    $stm = $_db->prepare("SELECT COUNT(*) FROM $table WHERE $field = ?");
    $stm->execute([$value]);
    return $stm->fetchColumn() == 0;
}

function is_exists($value, $table, $field) {
    global $_db;
    $stm = $_db->prepare("SELECT COUNT(*) FROM $table WHERE $field = ?");
    $stm->execute([$value]);
    return $stm->fetchColumn() > 0;
}

// ============================================================================
// User Authentication
// ============================================================================
function register_user($fullname, $email, $password, $photo = 'default.jpg', $is_admin = 0) {
    global $_db;

    if (!is_unique($email, 'users', 'email')) {
        return 'Email already exists.';
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stm = $_db->prepare("INSERT INTO users (fullname, email, password, photo, is_admin) VALUES (?, ?, ?, ?, ?)");
    $stm->execute([$fullname, $email, $hash, $photo, $is_admin]);

    // After inserting, get the inserted user's ID to avoid 'undefined property' error
    $userId = $_db->lastInsertId();

    // Return success or the user object
    return null; // success
}


function login_user($email, $password) {
    global $_db;

    $stm = $_db->prepare("SELECT * FROM users WHERE email = ?");
    $stm->execute([$email]);
    $user = $stm->fetch();

    if ($user && password_verify($password, $user->password)) {
        $_SESSION['user'] = (object)[
            'id'       => $user->id,
            'name'     => $user->fullname,
            'email'    => $user->email,
            'photo'    => $user->photo,
            'is_admin' => (bool)$user->is_admin,        // ← add this
            'role'     => $user->is_admin ? 'Admin' : 'Member'
        ];
        
        return null;
    }

    return 'Invalid email or password.';
}

function login($user, $url = '/') {
    $_SESSION['user'] = $user;
    redirect($url);
}

function logout($url = '/') {
    unset($_SESSION['user']);
    redirect($url);
}

function auth(...$roles) {
    global $_user;
    if ($_user && (!$roles || in_array($_user->role, $roles))) {
        return;
    }
    redirect('/login.php');
}

function is_logged_in() {
    return isset($_SESSION['user']);
}

// ============================================================================
// Shopping Cart
// ============================================================================
function get_cart() {
    return $_SESSION['cart'] ?? [];
}

function set_cart($cart = []) {
    $_SESSION['cart'] = $cart;
}

function update_cart($prodID, $quantity) {
    $cart = get_cart();
    if ($quantity > 0) {
        $cart[$prodID] = $quantity;
    } else {
        unset($cart[$prodID]);
    }
    set_cart($cart);
}

