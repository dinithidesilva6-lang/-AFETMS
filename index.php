<?php 
include 'config.php'; 

// 1. දැනට ලොග් වී සිටින පරිශීලකයා
$logged_in_user = "Admin"; 
$user_role = "Administrator"; 

// 2. වේලාව අනුව සුභ පැතුම (Time-based Greeting)
date_default_timezone_set("Asia/Colombo");
$hour = date('H');
if ($hour < 12) {
    $greeting = "Good Morning";
} elseif ($hour < 17) {
    $greeting = "Good Afternoon";
} else {
    $greeting = "Good Evening";
}

// 3. Database එකෙන් Summary Data ලබා ගැනීම (Queries)
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM items"))['count'] ?? 0;
$total_categories = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM categories"))['count'] ?? 0;
$total_sales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(quantity) as count FROM inventory"))['count'] ?? 0;

// Expiry Alerts (කල් ඉකුත්වීමට දින 7කට වඩා අඩු හෝ ඉකුත් වූ තොග ගණන)
$today_date = date('Y-m-d');
$low_stock_query = "SELECT COUNT(*) as count FROM inventory WHERE expiry_date <= DATE_ADD('$today_date', INTERVAL 7 DAY)";
$low_stock_alerts = mysqli_fetch_assoc(mysqli_query($conn, $low_stock_query))['count'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AFETMS - Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; }
        .sidebar { height: 100vh; width: 260px; position: fixed; top: 0; left: 0; background-color: #1e2229; color: white; padding-top: 25px; }
        .sidebar .logo-section { padding: 0 20px 25px 20px; border-bottom: 1px solid #2d323e; text-align: center; }
        .sidebar .logo-icon { font-size: 35px; color: #38bdf8; margin-bottom: 5px; display: inline-block; text-shadow: 0 0 10px rgba(56, 189, 248, 0.4); }
        .sidebar a { padding: 14px 22px; text-decoration: none; font-size: 15px; color: #a3b1cc; display: block; transition: 0.2s ease-in-out; border-left: 4px solid transparent; }
        .sidebar a:hover, .sidebar a.active { background-color: #282e38; color: #ffffff; border-left: 4px solid #38bdf8; }
        .main-content { margin-left: 260px; padding: 30px; }
        .card-custom { border-radius: 12px; border: none; transition: 0.3s; }
        .card-custom:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.06); }
        .fs-7 { font-size: 0.8rem; letter-spacing: 0.5px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo-section">
            <div class="logo-icon"><i class="fa-solid fa-shuttle-space"></i></div>
            <h5 class="text-white mb-0 fw-bold" style="font-size: 16px; letter-spacing: 1px;">AFETMS</h5>
            <small style="color: #64748b; font-size: 11px;">Smart Food Tracking</small>
        </div>
        <div class="mt-4">
            <a href="#" class="active"><i class="fa-solid fa-chart-pie me-3"></i>Dashboard</a>
            <a href="add_stock.php"><i class="fa-solid fa-box me-3"></i>Products</a>
            <a href="#"><i class="fa-solid fa-list me-3"></i>Categories</a>
            <a href="#"><i class="fa-solid fa-cart-shopping me-3"></i>Sales</a>
            <a href="#"><i class="fa-solid fa-user-tie me-3"></i>Users & Staff / Chef</a>
            <a href="#"><i class="fa-solid fa-gear me-3"></i>Settings</a>
            <a href="#" class="text-danger mt-5"><i class="fa-solid fa-right-from-bracket me-3"></i>Logout</a>
        </div>
    </div>

    <div class="main-content">
        
        <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded-3 shadow-sm">
            <div>
                <h4 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-cloud-sun text-warning me-2"></i><?php echo $greeting; ?>, <?php echo $logged_in_user; ?>!</h4>
                <small class="text-muted">Role: <?php echo $user_role; ?> | System Time: <?php echo date('h:i A'); ?></small>
            </div>
            <div>
                <span class="badge bg-light text-dark p-2 border"><i class="fa-regular fa-calendar me-1 text-primary"></i> <?php echo date('Y-m-d (l)'); ?></span>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card card-custom bg-white p-3 shadow-sm border-start border-primary border-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase fw-semibold fs-7">Total Products</h6>
                            <h3 class="fw-bold mb-0 text-dark"><?php echo $total_products; ?></h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary">
                            <i class="fa-solid fa-boxes-stacked fa-xl"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-custom bg-white p-3 shadow-sm border-start border-success border-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase fw-semibold fs-7">Categories</h6>
                            <h3 class="fw-bold mb-0 text-dark"><?php echo $total_categories; ?></h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-3 text-success">
                            <i class="fa-solid fa-tags fa-xl"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-custom bg-white p-3 shadow-sm border-start border-info border-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase fw-semibold fs-7">Total Sales</h6>
                            <h3 class="fw-bold mb-0 text-dark"><?php echo $total_sales; ?></h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded-3 text-info">
                            <i class="fa-solid fa-coins fa-xl"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-custom bg-white p-3 shadow-sm border-start border-danger border-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase fw-semibold fs-7">Expiry Alerts</h6>
                            <h3 class="fw-bold text-danger mb-0"><?php echo $low_stock_alerts; ?></h3>
                        </div>
                        <div class="bg-danger bg-opacity-10 p-3 rounded-3 text-danger">
                            <i class="fa-solid fa-triangle-exclamation fa-xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8 mb-4">
                <div class="card p-4 shadow-sm bg-white h-100 card-custom">
                    <h5 class="fw-bold text-dark"><i class="fa-solid fa-chart-line text-primary me-2"></i>Monthly Sales Trend</h5>
                    <hr class="text-muted opacity-25">
                    <canvas id="salesTrendChart" height="220"></canvas>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow-sm bg-white h-100 card-custom">
                    <h5 class="fw-bold text-dark"><i class="fa-solid fa-chart-pie text-success me-2"></i>Stock Categories</h5>
                    <hr class="text-muted opacity-25">
                    <canvas id="categoryChart" height="220"></canvas>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Line Chart Configuration
        const ctxSales = document.getElementById('salesTrendChart').getContext('2d');
        const salesGradient = ctxSales.createLinearGradient(0, 0, 0, 300);
        salesGradient.addColorStop(0, 'rgba(56, 189, 248, 0.3)');
        salesGradient.addColorStop(1, 'rgba(56, 189, 248, 0.0)');

        new Chart(ctxSales, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Monthly Food Usage / Sales',
                    data: [65, 59, 80, 81, 56, 55, 40, 45, 60, 75, 82, 95],
                    borderColor: '#38bdf8',
                    borderWidth: 3,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#38bdf8',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    backgroundColor: salesGradient,
                    fill: true,
                    tension: 0.35
                }]
            },
            options: { 
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: { 
                        grid: { color: 'rgba(0, 0, 0, 0.03)' },
                        border: { dash: [5, 5] }
                    }
                }
            }
        });

        // Upgraded Stock Categories (Doughnut Chart) Configuration
        const ctxCat = document.getElementById('categoryChart').getContext('2d');
        new Chart(ctxCat, {
            type: 'doughnut',
            data: {
                labels: ['Dairy Products', 'Meat & Seafood', 'Vegetables', 'Dry Food'],
                datasets: [{
                    data: [30, 20, 25, 25],
                    backgroundColor: [
                        '#ffb703', // Elegant Yellow for Dairy
                        '#ff4d6d', // Soft Red for Meat
                        '#2ec4b6', // Modern Teal for Vegetables
                        '#00b4d8'  // Clean Blue for Dry Food
                    ],
                    borderWidth: 4,
                    borderColor: '#ffffff',
                    hoverOffset: 4
                }]
            },
            options: { 
                responsive: true,
                cutout: '75%', 
                plugins: {
                    legend: { 
                        position: 'bottom', 
                        labels: { 
                            boxWidth: 10, 
                            padding: 20,
                            font: { size: 12, family: 'Segoe UI' },
                            usePointStyle: true 
                        } 
                    }
                }
            }
        });
    </script>
</body>
</html> index.php