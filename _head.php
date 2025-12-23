<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TARUMT Caffeteria</title>

    <link rel="stylesheet" href="/css/app.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="/js/app.js"></script>
    <style>
        /* --- Modern Header Styles --- */
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background-color: #343a40;
            color: #fff;
        }

        header h1 a {
            text-decoration: none;
            color: #fff;
            font-size: 1.8em;
            font-weight: bold;
        }

        header .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        header .user-info img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #28a745;
        }

        header .user-info div {
            text-align: right;
            font-size: 0.9em;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            background-color: #495057;
            padding: 10px 30px;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 4px;
            transition: background-color 0.3s;
            font-weight: 500;
        }

        nav a:hover {
            background-color: #28a745;
        }

      /* Remove special cart color */
nav a.cart-count {
    color: #fff;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 4px;
            transition: background-color 0.3s;
            font-weight: 500;
}




        @media (max-width: 768px) {
            header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            nav {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Flash message -->
    <div id="info"><?= temp('info') ?></div>

    <header>
        <h1><a href="/">TARUMT Cafeteria</a></h1>

        <?php if ($_user): ?>
            <div class="user-info">
                <div>
                    <?= htmlspecialchars($_user->name) ?><br>
                    <small><?= htmlspecialchars($_user->role) ?></small>
                </div>
                <img src="/<?= htmlspecialchars($_user->photo) ?>" alt="Profile Photo">
            </div>
        <?php endif ?>
    </header>

   <nav>
    <a href="/">Home</a>

    <?php if ($_user && $_user->email !== 'rider@gmail.com'): ?>
        <a href="/product/product.php">Product List</a>
    <?php endif ?>

    <?php if ($_user && $_user->role === 'Admin'): ?>
        <a href="/admin/manageProduct.php">Manage Product</a>
    <?php endif; ?>

    <?php if ($_user && $_user->role !== 'Admin' && $_user->email !== 'rider@gmail.com'): ?>
        <a href="/order/cart.php" class="cart-count">
            Shopping Cart
            <?php
                $cart = get_cart();
                $count = count($cart);
                if ($count) echo "($count)";
            ?>
        </a>
        <a href="/order/history.php">Order History</a>
    <?php endif ?>

    <?php if ($_user && $_user->email === 'rider@gmail.com'): ?>
        <a href="/rider/rider_dashboard.php">Rider Dashboard</a>
    <?php endif; ?>

    <!-- 🔥 THIS PUSHES EVERYTHING AFTER IT TO THE RIGHT -->
    <span class="nav-spacer"></span>

    <?php if ($_user): ?>
        <a href="/user/profile.php">Profile</a>
        <a href="/user/logout.php">Logout</a>
    <?php else: ?>
        <a href="/user/register.php">Register</a>
        <a href="/user/login.php">Login</a>
    <?php endif ?>
</nav>


    <main>
