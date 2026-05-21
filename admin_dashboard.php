<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "vegetable_database");
if ($conn->connect_error) die("Connection failed.");

$farmer_count  = $conn->query("SELECT COUNT(*) as c FROM farmer")->fetch_assoc()['c'];
$vendor_count  = $conn->query("SELECT COUNT(*) as c FROM vendor")->fetch_assoc()['c'];
$product_count = $conn->query("SELECT COUNT(*) as c FROM product")->fetch_assoc()['c'];
$order_count   = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
$pending_count = $conn->query("SELECT COUNT(*) as c FROM orders WHERE delivery_status='Pending'")->fetch_assoc()['c'];
$revenue       = $conn->query("SELECT SUM(total_amount) as s FROM orders WHERE payment_status='Paid'")->fetch_assoc()['s'];

$recent_orders = $conn->query("SELECT o.*, v.f_name as v_fname, v.l_name as v_lname, p.pdt_name FROM orders o LEFT JOIN vendor v ON o.v_id=v.v_id LEFT JOIN product p ON o.pdt_id=p.pdt_id ORDER BY o.order_date DESC LIMIT 8");

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8faf6;
            color: #1a2e1f;
            line-height: 1.5;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #e0e8dc;
        }
        ::-webkit-scrollbar-thumb {
            background: #2e7d32;
            border-radius: 10px;
        }

        /* Header - clean gradient */
        header {
            background: linear-gradient(135deg, #1b5e20 0%, #0a3b0e 100%);
            color: white;
            text-align: center;
            padding: 2rem 1.5rem;
            position: relative;
            overflow: hidden;
        }
        header::before {
            content: "🌿";
            font-size: 180px;
            opacity: 0.08;
            position: absolute;
            bottom: -30px;
            right: -20px;
            pointer-events: none;
        }
        header h1 {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: -0.3px;
            max-width: 900px;
            margin: 0 auto;
            text-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        /* Sidebar Navigation */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 280px;
            background: linear-gradient(135deg, #1b5e20 0%, #0a3b0e 100%);
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            overflow-y: auto;
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }
        .sidebar.active {
            transform: translateX(0);
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }
        .sidebar-header h3 {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .sidebar-header p {
            font-size: 0.85rem;
            opacity: 0.9;
        }

        .sidebar-menu {
            list-style: none;
            padding: 1.5rem 0;
        }
        .sidebar-menu li {
            margin: 0;
        }
        .sidebar-menu li a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 1rem 1.5rem;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.25s ease;
            border-left: 4px solid transparent;
        }
        .sidebar-menu li a i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }
        .sidebar-menu li a:hover {
            background: rgba(255, 255, 255, 0.1);
            border-left-color: #66bb6a;
            padding-left: 1.8rem;
        }
        .sidebar-menu li a.active {
            background: rgba(102, 187, 106, 0.2);
            border-left-color: #66bb6a;
            color: #fff;
        }

        .sidebar-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(0, 0, 0, 0.2);
        }
        .sidebar-footer a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            font-weight: 600;
            padding: 0.75rem 1rem;
            background: rgba(211, 47, 47, 0.2);
            border-radius: 8px;
            transition: all 0.25s ease;
        }
        .sidebar-footer a:hover {
            background: rgba(211, 47, 47, 0.4);
            color: #fff;
        }

        /* Sidebar Toggle Button */
        .sidebar-toggle {
            position: fixed;
            top: 1.5rem;
            left: 1.5rem;
            z-index: 999;
            background: #2e7d32;
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 12px;
            font-size: 1.5rem;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            transition: all 0.25s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .sidebar-toggle:hover {
            background: #1b5e20;
            transform: scale(1.05);
        }

        /* Main content adjustment */
        body.sidebar-open {
            overflow: hidden;
        }
        body.sidebar-open .sidebar-overlay {
            display: block;
        }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            display: none;
        }

        /* Main container spacing */
        .main-container {
            max-width: 1280px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        /* Card style for all sections */
        .modern-card {
            background: white;
            border-radius: 28px;
            box-shadow: 0 10px 30px -12px rgba(0, 0, 0, 0.08);
            padding: 2rem 2.2rem;
            margin-bottom: 2.5rem;
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid rgba(0, 0, 0, 0.03);
        }
        .modern-card:hover {
            box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.12);
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 1.5rem;
            border-left: 5px solid #2e7d32;
            padding-left: 1.2rem;
        }
        .section-title i {
            font-size: 1.8rem;
            color: #2e7d32;
        }
        .section-title h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1a3b1a;
            margin: 0;
            letter-spacing: -0.3px;
        }

        .welcome-text {
            font-size: 1.08rem;
            line-height: 1.6;
            color: #2c3e2b;
            margin-bottom: 1rem;
        }

        /* Dashboard specific styles */
        .user-info {
            background: rgba(255, 255, 255, 0.95);
            padding: 0.5rem 1.5rem;
            border-bottom: 1px solid rgba(46, 125, 50, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.9rem;
        }
        .user-info .user-details {
            color: #1f3b1a;
            font-weight: 600;
        }
        .user-info .logout-link {
            color: #d32f2f;
            text-decoration: none;
            font-weight: 600;
            padding: 0.25rem 0.75rem;
            border-radius: 6px;
            transition: all 0.25s ease;
        }
        .user-info .logout-link:hover {
            background: #ffebee;
            color: #b71c1c;
        }

        .stat-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 1.2rem 1.5rem;
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .stat-icon {
            width: 46px; height: 46px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
        }
        .stat-icon.green  { background: #e8f5e9; color: #2e7d32; }
        .stat-icon.blue   { background: #e3f2fd; color: #1565c0; }
        .stat-icon.orange { background: #fff3e0; color: #f57c00; }
        .stat-icon.purple { background: #f3e5f5; color: #7b1fa2; }
        .stat-value { font-size: 1.6rem; font-weight: 700; color: #1a3b1a; }
        .stat-label { font-size: 0.82rem; color: #888; }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .action-card {
            background: white;
            border-radius: 14px;
            padding: 1.5rem;
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
            text-decoration: none;
            color: inherit;
            border: 2px solid transparent;
            transition: 0.25s;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .action-card:hover {
            border-color: #4caf50;
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(0,0,0,0.1);
        }
        .action-icon {
            width: 44px; height: 44px;
            background: #e8f5e9;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            color: #2e7d32;
            flex-shrink: 0;
        }
        .action-title { font-weight: 600; font-size: 0.95rem; color: #1a3b1a; }
        .action-desc  { font-size: 0.8rem; color: #888; margin-top: 2px; }

        table { width:100%; border-collapse:collapse; font-size: 0.9rem; }
        th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #f0f0f0; }
        th { background: #f5faf3; color: #2e7d32; font-weight: 600; font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.5px; }
        tr:hover td { background: #fafff9; }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge.high   { background: #e8f5e9; color: #2e7d32; }
        .badge.medium { background: #fff8e1; color: #f57f17; }
        .badge.low    { background: #ffebee; color: #c62828; }
        .badge.pending { background: #fff3e0; color: #f57c00; }
        .badge.completed { background: #e8f5e9; color: #2e7d32; }
        .badge.paid { background: #e8f5e9; color: #2e7d32; }
        .badge.unpaid { background: #ffebee; color: #c62828; }

        /* Admin specific styles */
        .alert-card {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 14px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .alert-icon {
            width: 40px; height: 40px;
            background: #f39c12;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white;
            font-size: 1.1rem;
        }
        .alert-text {
            flex: 1;
        }
        .alert-text strong { color: #8b4513; }
        .alert-text p { margin: 0; color: #856404; }

        /* Footer refined */
        footer {
            background: #0f2a0c;
            color: #d0e6c8;
            text-align: center;
            padding: 2rem 1rem;
            margin-top: 2rem;
            font-size: 0.85rem;
            border-top: 1px solid #2a5a24;
        }

        /* responsive */
        @media (max-width: 768px) {
            .modern-card {
                padding: 1.5rem;
            }
            .section-title h2 {
                font-size: 1.4rem;
            }
            header h1 {
                font-size: 1.4rem;
            }
            .sidebar-toggle {
                display: flex;
            }
            .sidebar {
                width: 100%;
                max-width: 280px;
            }
            .sidebar-footer {
                position: relative;
                margin-top: 2rem;
            }
        }
        @media (max-width: 480px) {
            .section-title {
                flex-wrap: wrap;
            }
            header h1 {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>

<button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-crown"></i> Admin</h3>
        <p><?php echo htmlspecialchars($_SESSION['username']); ?></p>
    </div>
    <ul class="sidebar-menu">
        <li><a href="index.html"><i class="fas fa-home"></i> Home</a></li>
        <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="admin_orders.php"><i class="fas fa-tasks"></i> Orders</a></li>
        <li><a href="view_farmers.php"><i class="fas fa-users"></i> Farmers</a></li>
        <li><a href="view_vendors.php"><i class="fas fa-store-alt"></i> Vendors</a></li>
        <li><a href="view_products.php"><i class="fas fa-boxes"></i> Products</a></li>
        <li><a href="report.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
    </ul>
    <div class="sidebar-footer">
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</aside>

<header>
    <h1>ONLINE VEGETABLE SALES AND MARKETING INFORMATION SYSTEM</h1>
</header>

<div class="user-info">
    <div class="user-details">
        <i class="fas fa-crown"></i> Admin Dashboard - System Administrator
    </div>
    <a href="logout.php" class="logout-link">Sign Out</a>
</div>
        
    </style>
</head>
<body>

<header>
    <h1><i class="fas fa-user-shield"></i> Admin Dashboard</h1>
    <div style="display:flex;align-items:center;gap:12px">
        <span style="opacity:0.9;font-size:0.9rem">👤 <?php echo htmlspecialchars($_SESSION['username']); ?></span>
        <a href="logout.php" class="logout-btn">Sign Out</a>
    </div>
</header>

<div class="main-container">

    <div class="modern-card">
        <div class="section-title">
            <i class="fas fa-crown"></i>
            <h2>System Overview</h2>
        </div>
        <p class="welcome-text">Monitor and manage the entire vegetable sales and marketing system.</p>
    </div>

    <!-- Stats -->
    <div class="stat-row">
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-tractor"></i></div>
            <div>
                <div class="stat-value"><?php echo $farmer_count; ?></div>
                <div class="stat-label">Farmers</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-store"></i></div>
            <div>
                <div class="stat-value"><?php echo $vendor_count; ?></div>
                <div class="stat-label">Vendors</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange"><i class="fas fa-carrot"></i></div>
            <div>
                <div class="stat-value"><?php echo $product_count; ?></div>
                <div class="stat-label">Products</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple"><i class="fas fa-shopping-cart"></i></div>
            <div>
                <div class="stat-value"><?php echo $order_count; ?></div>
                <div class="stat-label">Total Orders</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
            <div>
                <div class="stat-value"><?php echo $pending_count; ?></div>
                <div class="stat-label">Pending Orders</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-money-bill-wave"></i></div>
            <div>
                <div class="stat-value"><?php echo number_format($revenue ?? 0); ?></div>
                <div class="stat-label">Revenue (UGX)</div>
            </div>
        </div>
    </div>

    <?php if ($pending_count > 0): ?>
    <div class="alert-card">
        <div class="alert-icon"><i class="fas fa-exclamation-triangle"></i></div>
        <div class="alert-text">
            <strong>Action Required!</strong>
            <p><?php echo $pending_count; ?> order(s) are waiting for your approval. <a href="admin_orders.php" style="color:#8b4513;text-decoration:underline;">Review Now →</a></p>
        </div>
    </div>
    <?php endif; ?>

    <!-- Quick links -->
    <div class="quick-actions">
        <a href="admin_orders.php" class="action-card">
            <div class="action-icon"><i class="fas fa-tasks"></i></div>
            <div>
                <div class="action-title">Pending Orders</div>
                <div class="action-desc">Approve & complete orders</div>
            </div>
        </a>
        <a href="view_farmers.php" class="action-card">
            <div class="action-icon"><i class="fas fa-tractor"></i></div>
            <div>
                <div class="action-title">View Farmers</div>
                <div class="action-desc">All registered farmers</div>
            </div>
        </a>
        <a href="view_vendors.php" class="action-card">
            <div class="action-icon"><i class="fas fa-store"></i></div>
            <div>
                <div class="action-title">View Vendors</div>
                <div class="action-desc">All registered vendors</div>
            </div>
        </a>
        <a href="view_products.php" class="action-card">
            <div class="action-icon"><i class="fas fa-carrot"></i></div>
            <div>
                <div class="action-title">View Products</div>
                <div class="action-desc">All listed products</div>
            </div>
        </a>
        <a href="farmer.html" class="action-card">
            <div class="action-icon"><i class="fas fa-user-plus"></i></div>
            <div>
                <div class="action-title">Add Farmer</div>
                <div class="action-desc">Register a new farmer</div>
            </div>
        </a>
        <a href="product.html" class="action-card">
            <div class="action-icon"><i class="fas fa-plus-circle"></i></div>
            <div>
                <div class="action-title">Add Product</div>
                <div class="action-desc">List a new product</div>
            </div>
        </a>
    </div>

    <!-- Recent Orders -->
    <div class="modern-card">
        <div class="section-title">
            <i class="fas fa-list-alt"></i>
            <h2>Recent Orders</h2>
        </div>
        <?php if ($recent_orders && $recent_orders->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th><th>Vendor</th><th>Product</th>
                    <th>Qty</th><th>Amount (UGX)</th><th>Date</th>
                    <th>Delivery</th><th>Payment</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($o = $recent_orders->fetch_assoc()): ?>
            <tr>
                <td><?php echo $o['order_id']; ?></td>
                <td><?php echo htmlspecialchars($o['v_fname'] . ' ' . $o['v_lname']); ?></td>
                <td><?php echo htmlspecialchars($o['pdt_name'] ?? $o['pdt_id']); ?></td>
                <td><?php echo $o['order_qty']; ?></td>
                <td><?php echo number_format($o['total_amount']); ?></td>
                <td><?php echo $o['order_date']; ?></td>
                <td>
                    <span class="badge <?php echo strtolower($o['delivery_status']); ?>">
                        <?php echo $o['delivery_status']; ?>
                    </span>
                </td>
                <td>
                    <span class="badge <?php echo strtolower($o['payment_status']); ?>">
                        <?php echo $o['payment_status']; ?>
                    </span>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p style="color:#888;text-align:center;padding:2rem">No orders yet.</p>
        <?php endif; ?>
    </div>

</div>

<footer>
    <div style="max-width: 1200px; margin: 0 auto;">
        <p>&copy; 2026 Online Vegetable Sales And Marketing Information System</p>
        <p style="margin-top: 0.5rem; font-size: 0.8rem; opacity: 0.8;">
            Connecting farmers, vendors, and customers for fresh, quality vegetables across Uganda
        </p>
    </div>
</footer>

<script>
    // Sidebar toggle functionality
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            document.body.classList.toggle('sidebar-open');
        });
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('active');
            document.body.classList.remove('sidebar-open');
        });
    }

    // Close sidebar when a link is clicked
    const sidebarLinks = document.querySelectorAll('.sidebar-menu a');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function() {
            sidebar.classList.remove('active');
            document.body.classList.remove('sidebar-open');
        });
    });

    // Highlight active menu item
    const currentPage = window.location.pathname.split('/').pop();
    sidebarLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPage || (currentPage === '' && href === 'admin_dashboard.php')) {
            link.classList.add('active');
        }
    });
</script>

</body>
</html>
