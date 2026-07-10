<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include 'config.php';

// Inventory දත්ත ලබා ගැනීම (Items ටේබල් එක සමඟ JOIN කරලයි තියෙන්නේ)
$stock_query = "SELECT i.item_name, inv.* FROM inventory inv 
                LEFT JOIN items i ON inv.item_id = i.item_id 
                ORDER BY inv.expiry_date ASC";
$stock_result = mysqli_query($conn, $stock_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Current Stock (FEFO) - AFETMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content" style="margin-left: 260px; padding: 40px;">
        <div class="card p-4 shadow-sm">
            <h4 class="mb-3"><i class="fa-solid fa-box-open"></i> Current Stock Inventory</h4>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Item ID</th>
                        <th>Product Name</th>
                        <th>Batch No</th>
                        <th>Qty</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($stock_result && mysqli_num_rows($stock_result) > 0): 
                        while($row = mysqli_fetch_assoc($stock_result)): 
                    ?>
                        <tr>
                            <td><?php echo $row['item_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['item_name'] ?? 'Unknown'); ?></td>
                            <td><?php echo htmlspecialchars($row['batch_number'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($row['quantity'] ?? '0'); ?></td>
                            <td class="text-danger fw-bold"><?php echo htmlspecialchars($row['expiry_date'] ?? 'N/A'); ?></td>
                            <td>
                                <?php 
                                // FEFO Status එක පෙන්වීම
                                $expiry = strtotime($row['expiry_date']);
                                $today = time();
                                if($expiry < $today) echo '<span class="badge bg-danger">Expired</span>';
                                else echo '<span class="badge bg-success">Safe</span>';
                                ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center">No stock available.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>