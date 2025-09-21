<?php
ob_start(); // Start output buffering
include('partials/Sidebar.php')
    ?>
<div class="Home ml-[10%] ">

    <br> <br>

    <div class="container mx-auto my-10 max-w-xl bg-white shadow-md rounded-lg p-8">
        <?php
        if (isset($_SESSION['add'])) {
            echo $_SESSION['add'];
            unset($_SESSION['add']);
        }

        if (isset($_SESSION['upload'])) {
            echo $_SESSION['upload'];
            unset($_SESSION['upload']);
        }
        ?>
        <h2 class="text-2xl font-bold mb-6 text-center text-green-700">Add New Category</h2>
        <form action="" method="POST" enctype="multipart/form-data" class="space-y-5">

            <!-- Title -->
            <div>
                <label for="title" class="block mb-1 font-medium text-gray-600">Title</label>
                <input type="text" name="title" id="title" placeholder="Enter Category Title"
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>

            <!-- Image -->
            <div>
                <label for="image" class="block mb-1 font-medium text-gray-600">Select Image</label>
                <input type="file" name="image" id="image"
                    class="w-full text-gray-700 file:bg-green-700 file:text-white file:py-2 file:px-4 file:rounded-md file:border-0">
            </div>

            <!-- Featured -->
            <div>
                <label class="block mb-1 font-medium text-gray-600">Featured</label>
                <div class="flex items-center gap-4">
                    <label class="inline-flex items-center">
                        <input type="radio" name="featured" value="Yes" class="mr-2"> Yes
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="featured" value="No" class="mr-2"> No
                    </label>
                </div>
            </div>

            <!-- Active -->
            <div>
                <label class="block mb-1 font-medium text-gray-600">Active</label>
                <div class="flex items-center gap-4">
                    <label class="inline-flex items-center">
                        <input type="radio" name="active" value="Yes" class="mr-2"> Yes
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="active" value="No" class="mr-2"> No
                    </label>
                </div>
            </div>

            <!-- Submit Button -->
            <div>
                <input type="submit" name="submit" value="Add Category"
                    class="w-full py-3 px-4 text-white bg-green-700 hover:bg-green-800 rounded-md font-semibold transition">
            </div>
        </form>
    </div>


</div>
<?php
//waxa la hubinaya in uu shaqaynaayo buttun in kale 
if (isset($_POST['submit'])) {
    //echo "clicked";
    //1. get value from the category form
    $title = $_POST['title'];
    // waxa la  hubinaya in userku uu taabtay radio button in kale oo  ka tagay 
    if (isset($_POST['featured'])) {
        //get the value from the form 
        $featured = $_POST['featured'];
    } else {
        // haddi uu taaban waayo waxaa  aad defoualt u haysa taa NO
        $featured = "NO";
    }

    if (isset($_POST['active'])) {
        $active = $_POST['active'];
    } else {
        $active = "No";
    }

    // waxa ay jeegaraynaysa in lagu soo daray inkale 
    // print_r($_FILES['image']);

    // die();  // break the code 

    if (isset($_FILES['image']['name'])) {
        //soo uplaod garee images
        //si losoo uplaod gareeyo waxa loo baahanyahay ,magaca sawirka
        $image_name = $_FILES['image']['name'];

        // waxa ya qabanaysa haddi la doorto  image waxa ay soo galinaysa haddi kale wat iskaga tagaysa
        if ($image_name != "") {
            //Si toos ah u magacaw sawirkayaga
            //get the Extention of our image( jpg ,png ,gif ,etc) "special.food.jpg"
            $ext = end(explode('.', $image_name));

            // magacow sawirkaagi
            $image_name = "Food_Category_" . rand(000, 999) . '.' . $ext;

            $source_path = $_FILES['image']['tmp_name'];
            $destination_path = "../images/category/" . $image_name;

            $upload = move_uploaded_file($source_path, $destination_path);

            //waxa la hubinaya in image kii lagu soo daray iyo inkale
            // iyo haddan la soo uplaod garyn  jooji process
            if ($upload == false) {
                //  message 
                $_SESSION['upload'] = "<div class='text-red-600 font-bold'>Failed To Uplaod Image.</div>";
                // ku soo celi page ka 
                header('Location:' . SITEURL . 'admin/add-category.php');
                // jooji processka 
                die();
            }
        }
    } else {
        //hasoo qaadan sawirlka haddi kale oo uu heliwaayo if taa hore 
        $image_name = "";
    }

    // waxa lagu daraya xogta sql wana la save garaynaya
    $sql = "INSERT  INTO tbl_category SET
            title= '$title',
            image_name =  '$image_name',
            featured = '$featured',
            active = '$active'";
    // waxa la excute garaynaya query
    $res = mysqli_query($conn, $sql);

    //waxa la hubinaya in xogtii lagu daray data base in kale 
    if ($res == true) {
        //waa la excute gareeyey waana lagu daray xogtii category
        $_SESSION['add'] = "<div class='text-green-600 font-bold text'> Category Added Successfully.</div>";
        //ku soo celi page  manage  category
        header('location: ' . SITEURL . 'admin/manage-category.php');
    } else {
        //waa la excute gareeyey waana lagu daray xogtii category
        $_SESSION['add'] = "<div class='text-red-600 font-bold text'> Failed To Add Category.</div>";
        //ku soo celi page  manage  category
        header('location: ' . SITEURL . 'admin/add-category.php');
    }
}
?>

<?php
include('partials/footer.php');
ob_end_flush();
?>