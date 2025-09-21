<?php include('partials/sidebar.php'); ?>

<div
    class="min-h-screen p-6 md:ml-64 bg-gradient-to-br from-gray-50 via-white to-gray-100 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 transition-colors duration-500">

    <div
        class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4 max-w-7xl mx-auto bg-white dark:bg-gray-800 p-8 rounded-xl shadow-xl border border-blue-200 dark:border-gray-700">
        <h1 class="text-4xl font-extrabold text-blue-700 dark:text-blue-400">🍽️ Manage Food</h1>

        <div class="space-y-2 text-green-600 dark:text-green-400 font-semibold">
            <?php
            $msgs = ['add', 'delete', 'upload', 'unauthorize', 'update'];
            foreach ($msgs as $msg) {
                if (isset($_SESSION[$msg])) {
                    echo "<div class='animate-pulse'>" . $_SESSION[$msg] . "</div>";
                    unset($_SESSION[$msg]);
                }
            }
            ?>
        </div>

        <a href="add-food.php"
            class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold py-2 px-6 rounded-full shadow-md hover:shadow-lg transition duration-300 whitespace-nowrap">
            ➕ Add Food
        </a>
    </div>

    <div
        class="max-w-7xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
            <thead class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200">
                <tr>
                    <th class="py-3 px-6 text-left font-semibold uppercase tracking-wide">S.N</th>
                    <th class="py-3 px-6 text-left font-semibold uppercase tracking-wide">Title</th>
                    <th class="py-3 px-16 text-left font-semibold uppercase tracking-wide">Description</th>
                    <th class="py-3 px-6 text-left font-semibold uppercase tracking-wide">Price</th>
                    <th class="py-3 px-6 text-left font-semibold uppercase tracking-wide">Image</th>
                    <th class="py-3 px-6 text-left font-semibold uppercase tracking-wide">Featured</th>
                    <th class="py-3 px-6 text-left font-semibold uppercase tracking-wide">Active</th>
                    <th class="py-3 px-6 text-left font-semibold uppercase tracking-wide">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-100 dark:divide-gray-700">
                <?php
                $sql = "SELECT * FROM tbl_food";
                $res = mysqli_query($conn, $sql);
                $count = mysqli_num_rows($res);
                $sn = 1;

                if ($count > 0) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        $id = $row['id'];
                        $title = $row['title'];
                        $description = $row['description'];
                        $price = $row['price'];
                        $image_name = $row['image_name'];
                        $featured = $row['featured'];
                        $active = $row['active'];
                        ?>
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-300">
                            <td class="py-3 px-6 text-gray-900 dark:text-gray-200 whitespace-nowrap"><?php echo $sn++; ?></td>
                            <td class="py-3 px-6 text-gray-700 dark:text-gray-300 whitespace-nowrap"><?php echo $title; ?></td>
                            <td class="py-3 px-6 text-gray-700 dark:text-gray-300"><?php echo $description; ?></td>
                            <td class="py-3 px-6 text-gray-700 dark:text-gray-300 whitespace-nowrap">$<?php echo $price; ?></td>
                            <td class="py-3 px-6">
                                <?php if ($image_name != "") { ?>
                                    <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>"
                                        alt="<?php echo $title; ?>" class="w-24 h-auto rounded-md border shadow-sm">
                                <?php } else {
                                    echo "<span class='text-red-600 dark:text-red-400 font-semibold'>No Image</span>";
                                } ?>
                            </td>
                            <td class="py-3 px-6 text-gray-700 dark:text-gray-300 whitespace-nowrap"><?php echo $featured; ?>
                            </td>
                            <td class="py-3 px-6 text-gray-700 dark:text-gray-300 whitespace-nowrap"><?php echo $active; ?></td>
                            <td class="py-3 px-6 whitespace-nowrap">
                                <div class="flex flex-col md:flex-row gap-2">
                                    <a href="<?php echo SITEURL; ?>admin/update-food.php?id=<?php echo $id; ?>&image_name=<?php echo $image_name; ?>"
                                        class="bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded-md shadow transition">
                                        ✏️ Update
                                    </a>
                                    <a href="<?php echo SITEURL; ?>admin/delete-food.php?id=<?php echo $id; ?>&image_name=<?php echo $image_name; ?>"
                                        class="bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded-md shadow transition">
                                        🗑️ Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    ?>
                    <tr>
                        <td colspan="8" class="text-center text-red-600 font-semibold py-6">No Food Added.</td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Dark Mode Toggle Button -->


<!-- <script>
    const darkModeToggle = document.getElementById('darkModeToggle');
    darkModeToggle.addEventListener('click', () => {
        document.documentElement.classList.toggle('dark');
    });
</script> -->

<?php include('partials/footer.php'); ?>