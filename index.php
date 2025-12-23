<?php
include '_base.php';

// ----------------------------------------------------------------------------

$_title = 'TARUMT Caffeteria - Home';
include '_head.php';
?>

<!-- Hero Section -->
<div class="hero-section" style="text-align:center; padding: 50px; background: #fff5e6; border-radius: 15px; margin: 20px;">
    <h1>Welcome to TARUMT Cafeteria</h1>
    <p>Order your favorite meals online and enjoy fast, convenient service!</p>
    <a href="product/product.php" class="btn btn-primary" style="padding: 10px 20px; font-size: 18px; background:#ff6f61; color:white; border-radius:8px;">Order Now</a>
</div>

<!-- Features Section -->
<div class="features" style="display: flex; justify-content: space-around; padding: 30px 0; flex-wrap: wrap; gap: 20px;">
    <div class="feature-box" style="text-align: center; max-width:250px;">
        <h3>Fresh Meals</h3>
        <p>All meals are prepared daily with the freshest ingredients.</p>
    </div>
    <div class="feature-box" style="text-align: center; max-width:250px;">
        <h3>Affordable Prices</h3>
        <p>Delicious meals that won’t break your wallet.</p>
    </div>
    <div class="feature-box" style="text-align: center; max-width:250px;">
        <h3>Quick Delivery</h3>
        <p>Your orders delivered fast, right to your desk or dorm!</p>
    </div>
</div>

<!-- Hero Decoration -->
<div class="hero-decoration" style="text-align:center; margin-top: 20px;">
    <hr style="width: 60px; border: 3px solid #ff6f61; margin: 10px auto; border-radius: 5px;">
    <div style="margin-top: 15px; font-size: 24px; color: #ff6f61;">
        <i class="fa-solid fa-burger" style="margin: 0 10px;"></i>
        <i class="fa-solid fa-utensils" style="margin: 0 10px;"></i>
        <i class="fa-solid fa-mug-saucer" style="margin: 0 10px;"></i>
        <i class="fa-solid fa-ice-cream" style="margin: 0 10px;"></i>
    </div>
</div>

<!-- Extra Features / Info Cards -->
<div class="extra-features" style="background-color:#f9f9f9; padding: 40px 0; display:flex; justify-content: space-around; flex-wrap: wrap; gap: 20px;">
    <div class="feature-card" style="background:white; padding:20px; width:250px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); text-align:center;">
        <h4>Variety of Choices</h4>
        <p>Breakfast, lunch, snacks, and beverages – something for everyone.</p>
    </div>
    <div class="feature-card" style="background:white; padding:20px; width:250px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); text-align:center;">
        <h4>Healthy Options</h4>
        <p>Nutritious meals to keep you energized throughout the day.</p>
    </div>
    <div class="feature-card" style="background:white; padding:20px; width:250px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); text-align:center;">
        <h4>Customer Support</h4>
        <p>Questions about your order? We are ready to help!</p>
    </div>
</div>




<?php
include '_foot.php';
