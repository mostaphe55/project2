<?php include('partials/Sidebar.php') ?>

<div class="min-h-screen px-6 py-10 ">
    <div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-md ml-80 ">
        <div class="flex justify-center items-center  pb-8">
            <h1 class="text-3xl font-bold text-green-600">Update Category</h1>
        </div>

        <?php
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $sql = "SELECT * FROM tbl_category WHERE id=$id";
            $res = mysqli_query($conn, $sql);
            $count = mysqli_num_rows($res);

            if ($count == 1) {
                $rows = mysqli_fetch_assoc($res);
                $title = $rows['title'];
                $current_image = $rows['image_name'];
                $featured = $rows['featured'];
                $active = $rows['active'];
            } else {
                $_SESSION['no-category'] = "<div class='text-red-600 font-bold'>Category Not Found</div>";
                header('location:' . SITEURL . 'admin/manage-category.php');
                exit();
            }
        } else {
            header('location:' . SITEURL . 'admin/manage-category.php');
            exit();
        }

        // Handling form submission for update
        if (isset($_POST['submit'])) {
            $title = $_POST['title'];
            $featured = $_POST['featured'];
            $active = $_POST['active'];

            // Image handling logic
            if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
                $image_name = $_FILES['image']['name'];
                $source_path = $_FILES['image']['tmp_name'];
                $destination_path = "../images/Category/" . $image_name;

                $upload = move_uploaded_file($source_path, $destination_path);

                if ($upload == false) {
                    $_SESSION['upload'] = "<div class='text-red-600 font-bold'>Failed to upload new image.</div>";
                    header('location:' . SITEURL . 'admin/manage-category.php');
                    exit();
                }

                // Remove the old image if exists
                if ($current_image != "") {
                    $remove_path = "../images/Category/" . $current_image;
                    unlink($remove_path);
                }
            } else {
                // Haddii sawir cusub aan la upload garayn, sii hay kii hore
                $image_name = $current_image;
            }

            // SQL query to update the category
            $sql2 = "UPDATE tbl_category SET 
                        title = '$title', 
                        image_name = '$image_name', 
                        featured = '$featured', 
                        active = '$active' 
                    WHERE id = $id";

            $res2 = mysqli_query($conn, $sql2);

            if ($res2 == true) {
                $_SESSION['update'] = "<div class='text-green-600 font-bold'>Category updated successfully.</div>";
            } else {
                $_SESSION['update'] = "<div class='text-red-600 font-bold'>Failed to update category.</div>";
            }

            header('location:' . SITEURL . 'admin/manage-category.php');
            exit();
        }
        ?>

        <form action="" method="POST" enctype="multipart/form-data" class="space-y-8">
            <table class="w-full h-full">
                <tr>
                    <td>Title :</td>
                    <td>
                        <input type="text" name="title" value="<?php echo $title; ?>"
                            class="border border-gray-400 p-3 px-10 mb-3  rounded-md">
                    </td>
                </tr>

                <tr>
                    <td>Current Image :</td>
                    <td class="mb-3">
                        <?php
                        if ($current_image != "") {
                            echo "<img src='" . SITEURL . "images/Category/$current_image' width='100px' alt='Category Image'>";
                        } else {
                            echo "<div class='error text-red-600 font-bold'>Image Not Added</div>";
                        }
                        ?>
                    </td>
                </tr>

                <tr>
                    <td>New Image :</td>
                    <td>
                        <input type="file" name="image" class="border border-gray-400 p-2 my-3 rounded">
                    </td>
                </tr>

                <tr>
                    <td>Featured :</td>
                    <td class="mb-3">
                        <input <?php if (strtolower($featured) == "yes")
                            echo "checked"; ?> type="radio" name="featured"
                            value="YES">YES

                        <input <?php if (strtolower($featured) == "no")
                            echo "checked"; ?> type="radio" name="featured"
                            value="NO">NO

                    </td>
                </tr>

                <tr>
                    <td>Active :</td>
                    <td>
                        <input <?php if (strtolower($active) == "yes")
                            echo "checked"; ?> type="radio" name="active"
                            value="YES">YES

                        <input <?php if (strtolower($active) == "no")
                            echo "checked"; ?> type="radio" name="active"
                            value="NO">NO

                    </td>
                </tr>

                <tr>
                    <td colspan="2" class="text-center">
                        <input type="hidden" name="current_image" value="<?php echo $current_image; ?>">
                        <input type="hidden" name="id" vlaue="<?php echo $id ?>">
                        <input type="submit" name="submit" value="Update Category"
                            class="bg-green-600 text-white py-2 px-6 mt-5 rounded-md">
                    </td>
                </tr>
            </table>
        </form>
        <?php

        ?>
    </div>
</div>

<?php include('partials/footer.php') ?>