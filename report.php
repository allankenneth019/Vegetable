<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "vegetable_database");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Queries for report sections
$vendorQuery = "SELECT * FROM vendor ORDER BY v_id DESC";
$farmerQuery = "SELECT * FROM farmer_view ORDER BY f_id DESC";
$productQuery = "SELECT * FROM product_view ORDER BY pdt_id DESC";

$vendors = $conn->query($vendorQuery);
$farmers = $conn->query($farmerQuery);
$products = $conn->query($productQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report - Vegetable Sales System</title>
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
            margin: 0;
            padding: 0;
        }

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

        nav {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(4px);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(46, 125, 50, 0.2);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            max-width: 1200px;
            margin: 0 auto;
        }

        nav ul li a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 1rem 1.6rem;
            color: #1f3b1a;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.25s ease;
            border-bottom: 3px solid transparent;
        }

        nav ul li a i {
            font-size: 1rem;
            color: #2e7d32;
        }

        nav ul li a:hover {
            color: #1b5e20;
            background: #eef5e9;
            border-bottom-color: #2e7d32;
        }

        nav ul li a:active {
            transform: scale(0.97);
        }

        .main-container {
            max-width: 1280px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        .report-section {
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 30px -12px rgba(0, 0, 0, 0.08);
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(0, 0, 0, 0.03);
        }

        .section-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            gap: 1rem;
        }

        .section-header h2 {
            font-size: 1.8rem;
            color: #1a3b1a;
            margin: 0;
        }

        .summary-pill {
            background: #e8f5e9;
            color: #2e7d32;
            border-radius: 999px;
            padding: 0.8rem 1rem;
            font-weight: 700;
            font-size: 0.95rem;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        .report-table th {
            background-color: #4CAF50;
            color: white;
            font-weight: 700;
            position: sticky;
            top: 0;
            z-index: 2;
        }

        .report-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .report-table tr:hover {
            background-color: #e8f5e9;
        }

        .btn-group {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            align-items: center;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: #4CAF50;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.25s ease;
        }

        .btn:hover {
            background: #006400;
        }

        .btn-print {
            background: #2196F3;
        }

        .btn-print:hover {
            background: #0b7dda;
        }

        footer {
            background: #0f2a0c;
            color: #d0e6c8;
            text-align: center;
            padding: 2rem 1rem;
            margin-top: 2rem;
            font-size: 0.85rem;
            border-top: 1px solid #2a5a24;
        }

        @media (max-width: 768px) {
            .report-section {
                padding: 1.5rem;
            }

            .report-table th,
            .report-table td {
                padding: 10px;
                font-size: 13px;
            }

            .section-header {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>ONLINE VEGETABLE SALES AND MARKETING INFORMATION SYSTEM</h1>
    </header>

    <nav>
        <ul>
            <li><a href="index.html"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="vegetables_in_stock.html"><i class="fas fa-carrot"></i> Vegetables in Stock</a></li>
            <li><a href="vendor.html"><i class="fas fa-store"></i> Vendor Form</a></li>
            <li><a href="farmer.html"><i class="fas fa-tractor"></i> Farmer Form</a></li>
            <li><a href="product.html"><i class="fas fa-box"></i> Product Form</a></li>
            <li><a href="order.html"><i class="fas fa-shopping-cart"></i> Place Order</a></li>
            <li><a href="report.php"><i class="fas fa-chart-bar"></i> View Reports</a></li>
            <li><a href="admin_orders.php"><i class="fas fa-tasks"></i> Pending Orders</a></li>
        </ul>
    </nav>

    <main class="main-container">
        <div class="section-header">
            <h2><i class="fas fa-chart-bar"></i> Full Report</h2>
            <div class="btn-group">
                <button onclick="window.print()" class="btn btn-print"><i class="fas fa-print"></i> Print Report</button>
            </div>
        </div>

        <div class="report-section">
            <div class="section-header">
                <h2><i class="fas fa-users"></i> Vendor Report</h2>
                <span class="summary-pill">Total Vendors: <?php echo ($vendors ? $vendors->num_rows : 0); ?></span>
            </div>

            <?php if ($vendors && $vendors->num_rows > 0): ?>
                <div style="overflow-x:auto;">
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>Vendor ID</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Contact</th>
                                <th>Address</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $vendors->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['v_id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['f_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['l_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['contact']); ?></td>
                                    <td><?php echo htmlspecialchars($row['address']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>No vendors found.</p>
            <?php endif; ?>
        </div>

        <div class="report-section">
            <div class="section-header">
                <h2><i class="fas fa-tractor"></i> Farmer Report</h2>
                <span class="summary-pill">Total Farmers: <?php echo ($farmers ? $farmers->num_rows : 0); ?></span>
            </div>

            <?php if ($farmers && $farmers->num_rows > 0): ?>
                <div style="overflow-x:auto;">
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>Farmer ID</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Contact</th>
                                <th>Address</th>
                                <th>Payment Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $farmers->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['f_id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['f_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['l_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['contact']); ?></td>
                                    <td><?php echo htmlspecialchars($row['address']); ?></td>
                                    <td><?php echo htmlspecialchars($row['payment_details']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>No farmers found.</p>
            <?php endif; ?>
        </div>

        <div class="report-section">
            <div class="section-header">
                <h2><i class="fas fa-box-open"></i> Product Report</h2>
                <span class="summary-pill">Total Products: <?php echo ($products ? $products->num_rows : 0); ?></span>
            </div>

            <?php if ($products && $products->num_rows > 0): ?>
                <div style="overflow-x:auto;">
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>Product ID</th>
                                <th>Product Name</th>
                                <th>Product Type</th>
                                <th>Price (UGX)</th>
                                <th>Description / Age</th>
                                <th>Stock Quantity</th>
                                <th>Unit</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $products->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['pdt_id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['pdt_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['pdt_type']); ?></td>
                                    <td><?php echo number_format($row['price_per_unit'], 2); ?></td>
                                    <td><?php echo htmlspecialchars($row['description_age']); ?></td>
                                    <td><?php echo htmlspecialchars($row['qty_in_stock']); ?></td>
                                    <td><?php echo htmlspecialchars($row['unit_of_measure']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>No products found.</p>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 Online Vegetable Sales And Marketing Information System</p>
    </footer>
</body>
</html>

<?php
$conn->close();
?>