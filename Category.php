<?php
include('partials-fron/menu.php');
?>

<div class="max-w-7xl mx-auto px-6 py-16">
    <h1 class="text-5xl font-bold text-center mb-12 text-gray-900">Our Categories</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
        <?php
        // Get categories that are Featured = Yes and Active = Yes
        $sql = "SELECT * FROM tbl_category WHERE featured='Yes'";
        $res = mysqli_query($conn, $sql);

        if ($res && mysqli_num_rows($res) > 0) {
            while ($row = mysqli_fetch_assoc($res)) {
                $id = $row['id'];
                $title = $row['title'];
                $image_name = $row['image_name'];
                ?>

                <div
                    class="bg-white rounded-2xl shadow-lg overflow-hidden transform hover:-translate-y-2 hover:shadow-2xl transition-all duration-300">
                    <a href="foods.php?category_id=<?php echo $id; ?>">
                        <div class="relative w-full h-56 overflow-hidden">
                            <?php if ($image_name != "") { ?>
                                <img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>"
                                    alt="<?php echo $title; ?>"
                                    class="w-full h-full object-cover hover:scale-110 transition duration-500">
                            <?php } else { ?>
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-500">
                                    No Image
                                </div>
                            <?php } ?>
                        </div>
                        <div class="p-5 text-center">
                            <h2 class="text-xl font-semibold text-gray-800"><?php echo $title; ?></h2>
                        </div>
                    </a>
                </div>

                <?php
            }
        } else {
            echo "<p class='col-span-4 text-center text-gray-500'>No categories found.</p>";
        }
        ?>
    </div>
</div>

<?php
include('partials-fron/footer.php');
?>