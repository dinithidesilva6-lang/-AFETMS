<?php
include 'config.php';

// Item ID එක URL එකෙන් ආරක්ෂිතව ලබා ගැනීම
$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';

if(!empty($id)) {
    $query = "SELECT * FROM items WHERE item_id = '$id'";
    $res = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($res);

    if($row) {
        $barcode = $row['barcode_qr_code'] ?? 'N/A';
        $product_name = $row['item_name'] ?? 'Unknown';
        
        // Google Chart API හරහා QR කේතය උත්පාදනය
        $qr_url = "https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=" . urlencode($barcode);
    } else {
        echo "<div class='alert alert-danger'>Item not found!</div>";
        exit;
    }
} else {
    echo "<div class='alert alert-danger'>Invalid Request!</div>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>QR Code - <?php echo htmlspecialchars($product_name); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 15px; border: none; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-sm p-4 mx-auto" style="max-width: 450px;">
            <div class="text-center">
                <h4 class="mb-1">QR Code Details</h4>
                <h5 class="text-primary mb-4"><?php echo htmlspecialchars($product_name); ?></h5>
                
                <img src="<?php echo $qr_url; ?>" alt="QR Code" class="img-fluid border p-2" style="width: 250px; height: 250px;">
                
                <div class="mt-4">
                    <p class="fs-5 mb-0">Barcode: <span class="fw-bold text-dark"><?php echo htmlspecialchars($barcode); ?></span></p>
                </div>
                
                <a href="index.php" class="btn btn-secondary mt-4 w-100">Back to Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>