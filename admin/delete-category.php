<?php
include('../config/constant.php');

if (isset($_GET['id']) & isset($_GET['image_name'])) {
    // Placeholder for delete logic
    //echo "Delete in progress...";
    $id = $_GET['id'];
    $image_name = $_GET['image_name'];

    //  haddu sawir ku jiro ka saar 
    if ($image_name != "") {
        // waa uu ku jiraa &&  ka saaar 
        $path = "../images/category/" . $image_name;
        //remove the image
        $remove = unlink($path);

        // haddu uu ku guuldarsto in uu saaro jooji process

        if ($remove == false) {
            $_SESSION['remove'] = "<div class = 'text-red-600 font-bold error'>Failed to remove The Image </div>";
            // ku soo celi bage 
            header('Location:' . SITEURL . 'admin/manage-category.php');
            // jooji propcess
            die();
        }
    }
    //delete Data from the Database 
    $sql = "DELETE FROM  tbl_category WHERE id=$id";

    //ecure qury  
    $res = mysqli_query($conn, $sql);

    // waxa la hubinaya in la delete gareeyey databse in kale 
    if ($res == true) {
        // session messahe 
        $_SESSION['delete'] = "<div class= 'text-green-700 font-bold'> Category Deleted Seccuessfully</div>";
        header('Location:' . SITEURL . 'admin/manage-category.php');

    } else {
        $_SESSION['delete'] = "<div class= 'text-green-700 font-bold'>  Failed To Delete Categoryj</div>";
        header('Location:' . SITEURL . 'admin/manage-category.php');

    }

} else {
    // Redirect back
    header('Location: ' . SITEURL . 'admin/manage-category.php');
    exit();
}
?>