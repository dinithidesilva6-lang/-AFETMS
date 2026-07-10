<?php
include 'config.php';

$message = "";

// 1. Database එකෙන් Main Categories (ප්‍රධාන කාණ්ඩ) ලබා ගැනීම
$main_cat_query = "SELECT category_id, category_name FROM categories ORDER BY category_name ASC";
$main_cat_result = mysqli_query($conn, $main_cat_query);

// 2. Database එකෙන් Sub-Categories (උප කාණ්ඩ) ඔක්කොම ලබාගෙන JavaScript එකට දෙන්න Array එකක් හදාගැනීම
$sub_cat_query = "SELECT sub_category_id, sub_category_name, category_id FROM sub_categories ORDER BY sub_category_name ASC";
$sub_cat_result = mysqli_query($conn, $sub_cat_query);

$sub_categories_list = [];
if ($sub_cat_result) {
    while ($sub_row = mysqli_fetch_assoc($sub_cat_result)) {
        $sub_categories_list[] = $sub_row;
    }
}

// 3. Form එක Submit කරන විට නව Product එක Database එකට ඇතුළත් කිරීම
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add_product') {
    $item_id = $_POST['item_id'];
    $product_name = $_POST['product_name'];
    $sub_category_id = $_POST['sub_category_id'];
    $barcode_string = $_POST['barcode_string'];

    if (!empty($item_id) && !empty($product_name) && !empty($sub_category_id)) {
        // Items Table එකට දත්ත ඇතුළත් කිරීම
        $insert_query = "INSERT INTO items (item_id, item_name, sub_category_id, barcode) 
                         VALUES ('$item_id', '$product_name', '$sub_category_id', '$barcode_string')";
        
        if (mysqli_query($conn, $insert_query)) {
            $message = "<div class='alert alert-success alert-dismissible fade show shadow-sm' role='alert'>
                            <i class='fa-solid fa-circle-check me-2'></i>New Product & QR Generated Successfully!
                            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                        </div>";
        } else {
            $message = "<div class='alert alert-danger shadow-sm'><i class='fa-solid fa-circle-xmark me-2'></i>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product & QR - AFETMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; margin: 0; }
        .main-content { margin-left: 260px; padding: 40px; transition: all 0.3s; }
        .form-container { background: white; padding: 40px; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.04); max-width: 950px; margin: 0 auto; }
        .form-label { font-weight: 600; color: #4a5568; font-size: 14px; }
        .preview-box { background: #f8fafc; border: 2px dashed #e2e8f0; border-radius: 12px; height: 100%; min-height: 250px; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 20px; color: #64748b; text-align: center; }
        .btn-submit { background-color: #0d6efd; color: white; padding: 14px; border-radius: 10px; font-weight: 600; width: 100%; border: none; transition: 0.2s; }
        .btn-submit:hover { background-color: #0b5ed7; box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2); }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="container-fluid">
            
            <div class="form-container">
                <h4 class="fw-bold text-dark mb-4"><i class="fa-solid fa-plus text-primary me-2"></i>Add New Product to System</h4>
                <hr class="text-muted opacity-25 mb-4">

                <?php echo $message; ?>

                <form action="add_item.php" method="POST">
                    <input type="hidden" name="action" value="add_product">

                    <div class="row">
                        <div class="col-lg-7">
                            
                            <div class="row mb-4">
                                <div class="col-md-5 mb-3 mb-md-0">
                                    <label class="form-label">Item ID (Custom):</label>
                                    <input type="text" name="item_id" class="form-control p-3" placeholder="e.g. 121" required>
                                </div>
                                <div class="col-md-7">
                                    <label class="form-label">Product Name (භාණ්ඩයේ නම):</label>
                                    <input type="text" name="product_name" class="form-control p-3" placeholder="e.g. Fresh Curd 1L" required>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-12 mb-4">
                                    <label class="form-label">Select Main Category (ප්‍රධාන කාණ්ඩය):</label>
                                    <select id="main_category" class="form-select p-3" required onchange="filterSubCategories()">
                                        <option value="" disabled selected>-- Choose Main Category --</option>
                                        <?php while($main_cat = mysqli_fetch_assoc($main_cat_result)): ?>
                                            <option value="<?php echo $main_cat['category_id']; ?>">📂 <?php echo htmlspecialchars($main_cat['category_name']); ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Select Sub-Category (උප කාණ්ඩය):</label>
                                    <select id="sub_category" name="sub_category_id" class="form-select p-3" required disabled>
                                        <option value="" disabled selected>-- First Choose Main Category --</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Barcode / QR Code String:</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fa-solid fa-barcode"></i></span>
                                    <input type="text" name="barcode_string" class="form-control p-3" placeholder="e.g. BAR9921" required>
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn-submit shadow-sm">
                                    <i class="fa-solid fa-circle-plus me-2"></i>Save Product & Generate QR
                                </button>
                            </div>

                        </div>

                        <div class="col-lg-5 mt-4 mt-lg-0">
                            <div class="preview-box">
                                <i class="fa-solid fa-qrcode fa-4x mb-3 text-muted opacity-50"></i>
                                <p class="mb-0 fw-semibold text-secondary">Enter product data and click save to preview the structural QR code asset.</p>
                            </div>
                        </div>
                    </div>

                </form>
            </div>

        </div>
    </div>

    <script>
        const subCategories = <?php echo json_encode($sub_categories_list); ?>;

        function filterSubCategories() {
            const mainCatSelect = document.getElementById('main_category');
            const subCatSelect = document.getElementById('sub_category');
            const selectedMainId = mainCatSelect.value;
            
            subCatSelect.innerHTML = '<option value="" disabled selected>-- Choose Sub Category --</option>';
            const filtered = subCategories.filter(sub => sub.category_id == selectedMainId);
            
            if (filtered.length > 0) {
                subCatSelect.disabled = false;
                filtered.forEach(sub => {
                    const option = document.createElement('option');
                    option.value = sub.sub_category_id;
                    option.text = '🔹 ' + sub.sub_category_name;
                    subCatSelect.appendChild(option);
                });
            } else {
                subCatSelect.disabled = true;
                subCatSelect.innerHTML = '<option value="" disabled selected>-- No Sub Categories Found --</option>';
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>