<?php
include('../config/Constant.php');

// Check if ID is set
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // SQL to delete the order
    $sql = "DELETE FROM tbl_order WHERE id = $id";

    $res = mysqli_query($conn, $sql);

    // Check if query ran successfully
    if ($res == true) {
        $_SESSION['delete'] = "<div class='text-green-700 font-bold'>✅ Order Deleted Successfully.</div>";
    } else {
        $_SESSION['delete'] = "<div class='text-red-600 font-bold'>❌ Failed to Delete Order.</div>";
    }

    // Redirect to manage order
    header('Location:' . SITEURL . 'admin/manage-order.php');
    exit();
} else {
    // No ID provided
    $_SESSION['unauthorize'] = "<div class='text-red-600 font-bold'>⚠️ Unauthorized Access.</div>";
    header('Location:' . SITEURL . 'admin/manage-order.php');
    exit();
}
?>