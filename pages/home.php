<?php
$products = [
    ["name" => "Wireless Headphones", "price" => 10000, "category" => "Electronics", "emoji" => "🎧"],
    ["name" => "Leather Sneakers",    "price" => 45000,  "category" => "Footwear",    "emoji" => "👟"],
    ["name" => "Smart Watch Pro",     "price" => 13000, "category" => "Electronics", "emoji" => "⌚"],
    ["name" => "Linen Tote Bag",      "price" => 35000,  "category" => "Accessories", "emoji" => "👜"],
    ["name" => "Ceramic Mug Set",     "price" => 700,  "category" => "Home",        "emoji" => "☕"],
    ["name" => "Minimalist Wallet",   "price" => 6000,  "category" => "Accessories", "emoji" => "👛"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=dev ice-width, initial-scale=1">
    <title>Shop</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: sans-serif; background: #f4f4f4; color: #222; }
 
        nav { background: #fff; border-bottom: 1px solid #ddd; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        nav h1 { font-size: 1.2rem; }
        nav a { text-decoration: none; color: #222; font-size: 0.9rem; margin-left: 1.5rem; }
        nav a:hover { text-decoration: underline; }
 
        .hero { background: #222; color: #fff; padding: 4rem 2rem; text-align: center; }
        .hero h2 { font-size: 2rem; margin-bottom: 0.75rem; }
        .hero p { color: #aaa; margin-bottom: 1.5rem; }
        .hero a { background: #fff; color: #222; padding: 0.6rem 1.5rem; text-decoration: none; font-size: 0.9rem; border-radius: 4px; }
        .hero a:hover { background: #e0e0e0; }
 
        main { max-width: 1000px; margin: 2.5rem auto; padding: 0 1.5rem; }
        main h3 { font-size: 1.1rem; margin-bottom: 1.25rem; }
 
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; }
        .card { background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 1.25rem; text-align: center; }
        .card .icon { font-size: 2.5rem; margin-bottom: 0.75rem; }
        .card .cat { font-size: 0.72rem; color: #888; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 0.3rem; }
        .card .name { font-size: 0.95rem; font-weight: 600; margin-bottom: 0.5rem; }
        .card .price { font-size: 1rem; color: #333; margin-bottom: 0.9rem; }
        .card button { background: #222; color: #fff; border: none; border-radius: 4px; padding: 0.5rem 1.2rem; font-size: 0.82rem; cursor: pointer; }
        .card button:hover { background: #444; }
 
        footer { text-align: center; padding: 2rem; font-size: 0.8rem; color: #999; border-top: 1px solid #ddd; margin-top: 3rem; }
 
        @media (max-width: 640px) { .grid { grid-template-columns: 1fr 1fr; } }
    </style>
</head>
<body>
 
<nav>
    <h1>Wkej Shop</h1>
    <div>
        <a href="#">Home</a>
        <a href="#">About</a>
        <a href="dashbord.php">dashboard</a>
        <a href="signup.php">signup</a>
    </div>
</nav>
 
<div class="hero">
    <h2>Welcome to our Store</h2>
    <p>Find quality products at great prices.</p>
    <a href="#products">Browse Products</a>
</div>
 
<main id="products">
    <h3>Featured Products</h3>
    <div class="grid">
        <?php foreach ($products as $p): ?>
        <div class="card">
            <div class="icon"><?= $p['emoji'] ?></div>
            <div class="cat"><?= $p['category'] ?></div>
            <div class="name"><?= $p['name'] ?></div>
            <div class="price"><?= number_format($p['price'], 2) ?>fcf</div>
            <button onclick="alert('Added to cart!')">Add to Cart</button>
        </div>
        <?php endforeach; ?>
    </div>
</main>
 
<footer>&copy; <?= date('Y') ?> Wkej Shop</footer>
 
</body>
</html>