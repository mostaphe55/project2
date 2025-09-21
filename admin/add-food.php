<?php include('partials/Sidebar.php');
ob_start();
?>
<div class="Home">

    <div class="container mx-auto  max-w-xl bg-white shadow-lg shadow-green-600 rounded-lg p-8 mt-2">
        <?php
        if (isset($_SESSION['upload'])) {
            echo $_SESSION['upload'];
            unset($_SESSION['upload']);
        }
        ?>
        <h2 class="text-2xl font-bold mb-6 text-center text-green-700">Add New Food</h2>
        <form action="" method="POST" enctype="multipart/form-data" class="space-y-5">

            <!-- Title -->
            <div>
                <label for="title" class="block mb-1 font-medium text-gray-600">Title :</label>
                <input type="text" name="title" id="title" placeholder="Enter Food Title"
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>
            <!--  <!-- description -->
            <div>
                <label for="title" class="block mb-1 font-medium text-gray-600">description :</label>
                <textarea name="description" placeholder="Enter Food description"
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
            </div>

            <!-- price-->
            <div>
                <label for="title" class="block mb-1 font-medium text-gray-600">price :</label>
                <input type="number" name="price" step="0.01" min="0" id="title" placeholder="Enter Food price"
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>

            <!-- Image -->
            <div>
                <label for="image" class="block mb-1 font-medium text-gray-600">Select Image</label>
                <input type="file" name="image" id="image"
                    class="w-full text-gray-700 file:bg-green-700 file:text-white file:py-2 file:px-4 file:rounded-md file:border-0">
            </div>

            <div>
                <label for=""> Category :</label>
                <select name="category" class="border-2 border-green-700  rounded-md">
                    <?php
                    // waxa laga soo baxaya tbale kii category xogta
                    $sql = "SELECT * FROM tbl_category WHERE featured='YES'";

                    //Excute the query 
                    $res = mysqli_query($conn, $sql);

                    //  waxa laga eegaya in category aynu ku haysanno 
                    $count = mysqli_num_rows($res);

                    // hubintii in la haysto
                    if ($count > 0) {
                        // we have category
                        while ($rows = mysqli_fetch_assoc($res)) {
                            // waxa lasoo baxaya category oo dhan iyadoo la isticmaalayo while loop
                            $id = $rows['id'];
                            $title = $rows['title'];
                            ?>
                            <!-- # -->

                            <option value="<?php echo $id; ?>"><?php echo $title; ?></option>
                            <?php
                        }
                    } else {
                        // so muuji message 
                        ?>
                        <option value="0">No Category Found</option>
                        <?php
                    }
                    ?>


                </select>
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
                <input type="submit" name="submit" value="Add Food"
                    class="w-full py-3 px-4 text-white bg-green-700 hover:bg-green-800 rounded-md font-semibold transition">
            </div>
        </form>
        <?php
        //waxa la hubinaya in uu shaqaynaayo buttun in kale uuna ku daraayo Database
        if (isset($_POST['submit'])) {

            //1. get data from the  form
            $title = $_POST['title'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $category = $_POST['category'];

            // check waxa ay hubinaysa qaybtan in ay shaqaynayaan featued ito active 
            if ($_POST['featured']) {
                $featured = $_POST['featured'];
            } else {
                $featured = "NO"; // Waxa uu  u haysanaya defoult NO
            }
            if ($_POST['active']) {
                $active = $_POST['active'];
            } else {
                $active = "NO";  // waxa uu hasyanaya defoult NO 
            }

            // waxa lalasoo baxaya sawirkii haddi la doorto
            // waxa la hubinaya in la dortay in kale sawirka 
            if (isset($_FILES['image']['name'])) {
                /// xogta laga qaadanaya hadi la doorto sawirka 
                $image_name = $_FILES['image']['name'];
                // waxa la hubinata in la hubinaya in ladoortaya la clicked  khaliya lakin kuma xidhna in ladooorat
                if ($image_name != "") {
                    // image waa laddoratay
                    //A. magacow image
                    //Hel Extention  images haddii uu yahay (PNG jpg)           // baadh qaybtaa waa muhiim
                    $ext = end(explode('.', $image_name));

                    // magac cusub ayaa loo bixinaya imageka cusub
                    $image_name = "Food-Name" . rand(0000, 9999) . "." . $ext;   // qaybtan waa qaybta samaynaysa new image cusub ee lagu soo daraayo
        

                    // soo uplaod garee image
                    // hel source path 
                    $src = $_FILES['image']['tmp_name'];
                    // knna waxa uu abaarya barta uu ku jiro sawirku
                    $dsc = "../images/food/" . $image_name;

                    //  gagabo lasoo dag sawirka 
                    $upload = move_uploaded_file($src, $dsc);


                    // waxa ay hubinaysa in la hubiyay in lasoo dajiyay iyo in kale
                    if ($upload == false) {
                        //  message 
                        $_SESSION['upload'] = "<div class='text-red-600 font-bold'>Failed To Uplaod Image.</div>";
                        // ku soo celi page ka 
                        header('Location:' . SITEURL . 'admin/add-food.php');
                        // jooji processka 
                        die();
                    }

                }
            } else {
                $image_name = "";    // bannan kaga tag haddi aan la ddoran sawika
            }

            // waxaana lagu daraya database
            // waxa lagu daraya xogta sql wana la save garaynaya        // wixxi lambar ah laguma xidhi sinle qot (price) marka only string 
            $sql2 = "INSERT  INTO tbl_food SET
            title= '$title',
            description =  '$description',
            price = $price,   
            image_name='$image_name',
            category_id = '$category',
            featured = '$featured',
            active = '$active'
            ";
            // waxa la excute garaynaya query
            $res2 = mysqli_query($conn, $sql2);

            //waxa la hubinaya in xogtii lagu daray data base in kale 
            if ($res2 == true) {
                //waa la excute gareeyey waana lagu daray xogtii category
                $_SESSION['add'] = "<div class='text-green-600 font-bold text'> Food Added Successfully.</div>";
                //ku soo celi page  manage  category
                header('location: ' . SITEURL . 'admin/manage-food.php');
            } else {
                //waa la excute gareeyey waana lagu daray xogtii category
                $_SESSION['add'] = "<div class='text-red-600 font-bold text'> Failed To Add Food.</div>";
                //ku soo celi page  manage  category
                header('location: ' . SITEURL . 'admin/add-food.php');
            }
            //marka ay soo dhamaato waxa toos laguugu celinaya ///manage food pahge 
        
        }
        ?>
    </div>


</div>
<?php include('partials/footer.php');
ob_end_flush();

?>