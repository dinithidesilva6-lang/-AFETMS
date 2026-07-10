<?php
include 'config.php';

// sub_category_id එකට අදාළ භාණ්ඩ (Items) ලබා ගැනීමට
if (isset($_POST['sub_category_id'])) {
    $sub_cat_id = mysqli_real_escape_string($conn, $_POST['sub_category_id']);
    // items ටේබල් එකේ item_name සහ item_id භාවිතා කරයි
    $query = "SELECT item_id, item_name FROM items WHERE sub_category_id = '$sub_cat_id'";
    $result = mysqli_query($conn, $query);
    
    echo '<option value="">-- Select Product --</option>';
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<option value="' . $row['item_id'] . '">' . htmlspecialchars($row['item_name']) . '</option>';
    }
}
?>