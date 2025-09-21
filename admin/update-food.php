<?php include('partials/Sidebar.php');
ob_start();
?>

<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql2 = "SELECT * FROM tbl_food WHERE id=$id";
    $res2 = mysqli_query($conn, $sql2);
    $rows2 = mysqli_fetch_assoc($res2);

    $title = $rows2['title'];
    $description = $rows2['description'];
    $price = $rows2['price'];
    $current_image = $rows2['image_name'];
    $current_category = $rows2['category_id'];
    $featured = $rows2['featured'];
    $active = $rows2['active'];
} else {
    $_SESSION['no-category'] = "<div class='text-red-600 font-bold'>Category Not Found</div>";
    header('location:' . SITEURL . 'admin/manage-food.php');
    exit();
}
?>

<div class="Home ">
    <div class="container mx-auto my-10 max-w-xl bg-white shadow-md rounded-lg p-8 mt-[10%]">
        <h2 class="text-2xl font-bold mb-6 text-center text-green-700">Update Food</h2>
        <form action="" method="POST" enctype="multipart/form-data" class="space-y-5">
            <div>
                <label for="title" class="block mb-1 font-medium text-gray-600">Title:</label>
                <input type="text" name="title" id="title" placeholder="Enter Category Title"
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                    value="<?php echo $title; ?>">
            </div>

            <div>
                <label for="title" class="block mb-1 font-medium text-gray-600">description :</label>
                <textarea name="description"
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"><?php echo $description; ?></textarea>
            </div>

            <div>
                <label for="title" class="block mb-1 font-medium text-gray-600">price :</label>
                <input type="number" name="price" id="description" placeholder="Enter Category Title"
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                    value="<?php echo $price; ?>">
            </div>

            <div>
                <label for="title" class="block mb-1 font-medium text-gray-600">Current Image :</label>
                <td>
                    <?php
                    if ($current_image != "") {
                        echo "<img src='" . SITEURL . "images/food/$current_image' width='100px' alt='Category Image'>";
                    } else {
                        echo "<div class='error text-red-600 font-bold font-sans'>Image Not Avaialable</div>";
                    }
                    ?>
                </td>
            </div>

            <div>
                <label for="image" class="block mb-1 font-medium text-gray-600">Select New Image :</label>
                <input type="file" name="image" id="image"
                    class="w-full text-gray-700 file:bg-green-700 file:text-white file:py-2 file:px-4 file:rounded-md file:border-0">
            </div>

            <div>
                <label for="">Category:</label>
                <select name="category" id="category" class="border-2 border-green-700 rounded-md">
                    <?php
                    $sql = "SELECT * FROM tbl_category WHERE active='YES'";
                    $res = mysqli_query($conn, $sql);
                    $count = mysqli_num_rows($res);

                    if ($count > 0) {
                        while ($rows = mysqli_fetch_assoc($res)) {
                            $category_title = $rows['title'];
                            $category_id = $rows['id'];
                            ?>
                            <option <?php if ($current_category == $category_id) {
                                echo "selected";
                            } ?> value="<?php echo $category_id; ?>"><?php echo $category_title; ?></option>
                            <?php
                        }
                    } else {
                        ?>
                        <option value="0">No Category Found</option>
                        <?php
                    }
                    ?>
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-600">Featured :</label>
                <div class="flex items-center gap-4">
                    <td>
                        <input <?php if (strtolower($featured) == "yes")
                            echo "checked"; ?> type="radio" name="featured"
                            value="YES">YES
                        <input <?php if (strtolower($featured) == "no")
                            echo "checked"; ?> type="radio" name="featured"
                            value="NO">NO
                    </td>
                </div>
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-600">Active :</label>
                <td>
                    <input <?php if (strtolower($active) == "yes")
                        echo "checked"; ?> type="radio" name="active"
                        value="YES">YES
                    <input <?php if (strtolower($active) == "no")
                        echo "checked"; ?> type="radio" name="active"
                        value="NO">NO
                </td>
            </div>

            <div>
                <input type="hidden" name="id" value="<?php echo $id ?>">
                <input type="hidden" name="current_image" value="<?php echo $current_image ?>">
                <input type="submit" name="submit" value="Add Category"
                    class="w-full py-3 px-4 text-white bg-green-700 hover:bg-green-800 rounded-md font-semibold transition">
            </div>
    </div>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $current_image = $_POST['current_image'];
        $category = $_POST['category'];
        $featured = $_POST['featured'];
        $active = $_POST['active'];

        $image_name = $current_image;

        if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
            $image_name = $_FILES['image']['name'];
            $source_path = $_FILES['image']['tmp_name'];
            $destination_path = "../images/food/" . $image_name;

            $upload = move_uploaded_file($source_path, $destination_path);

            if ($upload == false) {
                $_SESSION['upload'] = "<div class='text-red-600 font-bold'>Failed to upload new image.</div>";
                header('location:' . SITEURL . 'admin/manage-food.php');
                exit();
            }

            if ($current_image != "") {
                $remove_path = "../images/food/" . $current_image;
                if (file_exists($remove_path)) {
                    $remove = unlink($remove_path);
                    if ($remove == false) {
                        $_SESSION['remove-failed'] = "<div class='text-red-600 font-bold'>Failed to remove current image.</div>";
                        header('location:' . SITEURL . 'admin/manage-food.php');
                        exit();
                    }
                }
            }
        }

        $sql2 = "UPDATE tbl_food SET 
                    title = '$title', 
                    description = '$description', 
                    price = '$price', 
                    image_name = '$image_name', 
                    category_id = '$category', 
                    featured = '$featured', 
                    active = '$active' 
                WHERE id = $id";

        $res2 = mysqli_query($conn, $sql2);

        if ($res2 == true) {
            $_SESSION['update'] = "<div class='text-green-600 font-bold'>Category updated successfully.</div>";
        } else {
            $_SESSION['update'] = "<div class='text-red-600 font-bold'>Failed to update category.</div>";
        }

        header('location:' . SITEURL . 'admin/manage-food.php');
        exit();
    }
    ?>
</div>

<?php include('partials/footer.php');
ob_end_flush();
?>