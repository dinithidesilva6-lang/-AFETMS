<?php 
include 'config.php'; 

// Database එකේ තියෙන ඔක්කොම Items සහ ඒවාට අදාළ උප-කාණ්ඩ (Sub-categories) ටික එකවර ලබා ගැනීම
$items_query = "SELECT items.item_id, items.item_name, sub_categories.sub_category_name 
                FROM items 
                JOIN sub_categories ON items.sub_category_id = sub_categories.sub_category_id 
                ORDER BY items.item_name ASC";
$items_result = mysqli_query($conn, $items_query);

// JavaScript එකට දත්ත ටික ලබා දීම සඳහා Array එකක් සාදා ගැනීම
$items_array = [];
while ($row = mysqli_fetch_assoc($items_result)) {
    $items_array[] = $row;
}

// Form එක Submit කරද්දී දත්ත තැන්පත් වීමේ කොටස
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_id = $_POST['item_id'];
    $batch_number = $_POST['batch_number'];
    $quantity = $_POST['quantity'];
    $received_date = $_POST['received_date'];
    $expiry_date = $_POST['expiry_date'];
    $storage_location = $_POST['storage_location'];

    if (!empty($item_id) && !empty($batch_number) && !empty($quantity) && !empty($expiry_date)) {
        $insert_query = "INSERT INTO inventory (item_id, batch_number, quantity, received_date, expiry_date, storage_location) 
                         VALUES ('$item_id', '$batch_number', '$quantity', '$received_date', '$expiry_date', '$storage_location')";
        
        if (mysqli_query($conn, $insert_query)) {
            $message = "<div class='alert alert-success shadow-sm'><i class='fa-solid fa-circle-check me-2'></i>Stock batch added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger shadow-sm'><i class='fa-solid fa-circle-xmark me-2'></i>Error: " . mysqli_error($conn) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning shadow-sm'><i class='fa-solid fa-triangle-exclamation me-2'></i>Please fill all required fields.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Stock - AFETMS</title>
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; padding: 40px 0; }
        .form-container { max-width: 700px; background: white; padding: 35px; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .form-label { font-weight: 600; color: #4a5568; font-size: 14px; }
        .btn-submit { background-color: #198754; color: white; font-weight: 600; padding: 12px; border-radius: 8px; border: none; transition: 0.2s; }
        .btn-submit:hover { background-color: #146c43; transform: translateY(-1px); }
        .back-btn { text-decoration: none; color: #6c757d; font-weight: 500; transition: 0.2s; }
        .back-btn:hover { color: #212529; }
        .auto-filled-badge { font-size: 12px; font-weight: 500; color: #0d6efd; background-color: #eaf2ff; padding: 4px 8px; border-radius: 4px; }
    </style>
</head>
<body>

    <div class="container d-flex justify-content-center">
        <div class="form-container w-100">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-dark mb-0"><i class="fa-solid fa-boxes-stacked text-success me-2"></i>Add New Stock Batch</h4>
                <a href="index.php" class="back-btn"><i class="fa-solid fa-arrow-left me-1"></i> Dashboard</a>
            </div>

            <hr class="text-muted opacity-25 mb-4">

            <!-- Alert Messages -->
            <?php echo $message; ?>

            <form action="add_stock.php" method="POST">
                
                <!-- 1. PRODUCT SELECT DROPDOWN -->
                <div class="mb-3">
                    <label for="product_select" class="form-label">Select Product (භාණ්ඩය තෝරන්න):</label>
                    <select id="product_select" class="form-select p-3" onchange="autoFillProductDetails()" required>
                        <option value="" disabled selected>-- Choose an Item --</option>
                        <?php foreach ($items_array as $item): ?>
                            <option value="<?php echo $item['item_id']; ?>">
                                <?php echo $item['item_name']; ?> (<?php echo $item['sub_category_name']; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row">
                    <!-- 2. AUTO-FILLED ITEM ID -->
                    <div class="col-md-6 mb-3">
                        <label for="item_id" class="form-label d-flex justify-content-between">
                            <span>Item ID (භාණ්ඩයේ අංකය):</span>
                            <span class="auto-filled-badge" id="id_badge" style="display:none;"><i class="fa-solid fa-wand-magic-sparkles"></i> Auto</span>
                        </label>
                        <!-- input එක hidden නොකර readonly කර ඇත, එවිට ID එක පරිශීලකයාට බලාගත හැක -->
                        <input type="text" name="item_id" id="item_id" class="form-select bg-light text-muted p-3" readonly required>
                    </div>

                    <!-- 3. BATCH NUMBER -->
                    <div class="col-md-6 mb-3">
                        <label for="batch_number" class="form-label">Batch Number (කාණ්ඩ අංකය):</label>
                        <input type="text" name="batch_number" id="batch_number" class="form-control p-3" placeholder="e.g. BM-001" required>
                    </div>
                </div>

                <div class="row">
                    <!-- 4. QUANTITY -->
                    <div class="col-md-4 mb-3">
                        <label for="quantity" class="form-label">Quantity (ප්‍රමාණය):</label>
                        <input type="number" name="quantity" id="quantity" class="form-control p-3" min="1" placeholder="0" required>
                    </div>

                    <!-- 5. RECEIVED DATE -->
                    <div class="col-md-4 mb-3">
                        <label for="received_date" class="form-label">Received Date (ලැබුණු දිනය):</label>
                        <input type="date" name="received_date" id="received_date" class="form-control p-3" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <!-- 6. EXPIRY DATE -->
                    <div class="col-md-4 mb-3">
                        <label for="expiry_date" class="form-label">Expiry Date (කල් ඉකුත්වන දිනය):</label>
                        <input type="date" name="expiry_date" id="expiry_date" class="form-control p-3" required>
                    </div>
                </div>

                <!-- 7. STORAGE LOCATION (AUTO SELECTING ACCORDING TO ITEM) -->
                <div class="mb-4">
                    <label for="storage_location" class="form-label d-flex justify-content-between">
                        <span>Storage Location (ගබඩා ස්ථානය):</span>
                        <span class="auto-filled-badge" id="location_badge" style="display:none;"><i class="fa-solid fa-wand-magic-sparkles"></i> Smart Match</span>
                    </label>
                    <select name="storage_location" id="storage_location" class="form-select p-3" required>
                        <option value="Dry Zone Store">Dry Zone Store (වියළි ගබඩාව)</option>
                        <option value="Walk-in Cooler">Walk-in Cooler (ශීතකරණ කාමරය - Dairy)</option>
                        <option value="Main Freezer">Main Freezer (අධි ශීතකරණය - Meat/Seafood)</option>
                    </style>
                </div>

                <!-- SUBMIT BUTTON -->
                <button type="submit" class="btn-submit w-100 p-3 shadow-sm">
                    <i class="fa-solid fa-floppy-disk me-2"></i> Save Stock Batch
                </button>

            </form>
        </div>
    </div>

    <!-- AUTO-FILL LOGIC VIA JAVASCRIPT -->
    <script>
        // PHP වල තියෙන Items සහ Sub-categories දත්ත ටික JavaScript Array එකකට ලබා ගැනීම
        const targetItems = <?php echo json_encode($items_array); ?>;

        function autoFillProductDetails() {
            const selectElement = document.getElementById('product_select');
            const itemIdInput = document.getElementById('item_id');
            const storageDropdown = document.getElementById('storage_location');
            
            const idBadge = document.getElementById('id_badge');
            const locBadge = document.getElementById('location_badge');

            // තෝරාගත් Item එකේ ID එක ලබා ගැනීම
            const selectedItemId = selectElement.value;
            itemIdInput.value = selectedItemId;
            idBadge.style.display = 'inline'; // Auto badge එක පෙන්වීම

            // තෝරාගත් භාණ්ඩයට අදාළව Sub-category එක සොයා ගබඩා කරන ස්ථානය ස්වයංක්‍රීයව තේරීම
            const matchedItem = targetItems.find(item => item.item_id == selectedItemId);

            if (matchedItem) {
                const subCat = matchedItem.sub_category_name;

                // Smart Storage Mapping Logic (FEFO පද්ධතියට ගැලපෙන ලෙස)
                if (subCat.includes("Milk") || subCat.includes("Cheese") || subCat.includes("Butter") || subCat.includes("Yogurt")) {
                    storageDropdown.value = "Walk-in Cooler";
                } else if (subCat.includes("Chicken") || subCat.includes("Beef") || subCat.includes("Fish") || subCat.includes("Prawns") || subCat.includes("Frozen")) {
                    storageDropdown.value = "Main Freezer";
                } else {
                    storageDropdown.value = "Dry Zone Store";
                }
                
                locBadge.style.display = 'inline'; // Smart Match badge එක පෙන්වීම
            }
        }
    </script>

</body>
</html> add stock