<?php
$stats = [
    ["label" => "Total Sales",   "value" => "12,480,000fcf", "icon" => "💰"],
    ["label" => "Orders",        "value" => "284",     "icon" => "📦"],
    ["label" => "Customers",     "value" => "1,043",   "icon" => "👤"],
    ["label" => "Products",      "value" => "6",       "icon" => "🛒"],
];
 
$orders = [
    ["id" => "#1021", "customer" => "Alice M.",  "product" => "Smart Watch Pro",     "amount" => "$249.00", "status" => "Delivered"],
    ["id" => "#1020", "customer" => "Bob K.",    "product" => "Wireless Headphones", "amount" => "$129.99", "status" => "Pending"],
    ["id" => "#1019", "customer" => "Clara J.",  "product" => "Leather Sneakers",    "amount" => "$89.00",  "status" => "Shipped"],
    ["id" => "#1018", "customer" => "David N.",  "product" => "Ceramic Mug Set",     "amount" => "$34.99",  "status" => "Delivered"],
    ["id" => "#1017", "customer" => "Eva T.",    "product" => "Linen Tote Bag",      "amount" => "$45.00",  "status" => "Cancelled"],
];
 
$status_colors = ["Delivered" => "#2a7a3b", "Pending" => "#b07a00", "Shipped" => "#1a5a9a", "Cancelled" => "#9a2a2a"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: sans-serif; background: #f4f4f4; color: #222; display: flex; min-height: 100vh; }
 
        /* SIDEBAR */
        aside { width: 200px; background: #222; color: #fff; display: flex; flex-direction: column; padding: 1.5rem 0; flex-shrink: 0; }
        aside h2 { font-size: 1rem; padding: 0 1.25rem 1.5rem; border-bottom: 1px solid #444; }
        aside nav a { display: block; padding: 0.75rem 1.25rem; font-size: 0.88rem; color: #ccc; text-decoration: none; }
        aside nav a:hover, aside nav a.active { background: #333; color: #fff; }
        aside nav a.active { border-left: 3px solid #fff; }
 
        /* MAIN */
        .main { flex: 1; display: flex; flex-direction: column; }
        header { background: #fff; border-bottom: 1px solid #ddd; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        header h1 { font-size: 1.1rem; }
        header a { font-size: 0.82rem; color: #555; text-decoration: none; }
        header a:hover { text-decoration: underline; }
 
        content { padding: 2rem; }
        .content { padding: 2rem; }
 
        /* STAT CARDS */
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 2rem; }
        .stat-card { background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 1.25rem; display: flex; align-items: center; gap: 1rem; }
        .stat-icon { font-size: 1.8rem; }
        .stat-val { font-size: 1.3rem; font-weight: 700; }
        .stat-lbl { font-size: 0.75rem; color: #888; margin-top: 0.15rem; }
 
        /* TABLE */
        .section-title { font-size: 1rem; font-weight: 600; margin-bottom: 1rem; }
        table { width: 100%; border-collapse: collapse; background: #fff; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; }
        th { background: #f0f0f0; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.05em; padding: 0.75rem 1rem; text-align: left; color: #555; }
        td { padding: 0.75rem 1rem; font-size: 0.88rem; border-top: 1px solid #eee; }
        tr:hover td { background: #fafafa; }
        .badge { display: inline-block; padding: 0.2rem 0.6rem; border-radius: 4px; font-size: 0.72rem; font-weight: 600; color: #fff; }
 
        footer { padding: 1rem 2rem; font-size: 0.78rem; color: #aaa; border-top: 1px solid #ddd; margin-top: auto; }
 
        @media (max-width: 768px) {
            aside { display: none; }
            .stats { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>
 
<aside>
    <h2>Admin Panel</h2>
    <nav>
        <a href="dashboard.php" class="active">📊 Dashboard</a>
        <a href="index.php">🏠 Home Page</a>
        <a href="#">📦 Orders</a>
        <a href="#">🛒 Products</a>
        <a href="#">👤 Customers</a>
        <a href="#">⚙️ Settings</a>
    </nav>
</aside>
 
<div class="main">
    <header>
        <h1>Dashboard</h1>
        <a href="home.php">← View Store</a>
    </header>
 
    <div class="content">
 
        <div class="stats">
            <?php foreach ($stats as $s): ?>
            <div class="stat-card">
                <div class="stat-icon"><?= $s['icon'] ?></div>
                <div>
                    <div class="stat-val"><?= $s['value'] ?></div>
                    <div class="stat-lbl"><?= $s['label'] ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
 
        <div class="section-title">Recent Orders</div>
        <table>
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td><?= $o['id'] ?></td>
                    <td><?= $o['customer'] ?></td>
                    <td><?= $o['product'] ?></td>
                    <td><?= $o['amount'] ?></td>
                    <td>
                        <span class="badge" style="background:<?= $status_colors[$o['status']] ?>">
                            <?= $o['status'] ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
 
    </div>
 
    <footer>&copy; <?= date('Y') ?> Wkej shop.</footer>
</div>
 
</body>
</html>