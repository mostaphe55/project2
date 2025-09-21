<?php  
// Include the database connection file
include('../config/Constant.php'); // Make sure this file contains the $conn variable

// 1. Check if the admin ID is provided and valid
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];       // waa ay ku diiday tiisu tanina waa ?????GH

    // 2. Create a prepared statement to safely delete the admin
    $sql = "DELETE FROM tbl_admin WHERE id=$id";
        $res = mysqli_query($conn ,$sql);
    // check whether the query is excuted or not
     if($res==true)
    {        //create sesstion to display messgase
        $_SESSION['delete'] = " <div class='text-green-600 font-bold'> Admin deleted Seccessfully✅ </div>";

        // redirect to mange admin page
        header('location:'.SITEURL.'admin/manage-admin.php');
    }
       else
       {
               // {        create sesstion to display messgase
        $_SESSION['delete'] = "<div class='text-red-500 font-bold'> Failed to delete admin . Try Again Later❌";

        // redirect to mange admin page
        header('locatipn:'.SITEURL.'admin/manage-admin.php');
       }

    }
?>
