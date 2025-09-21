<?php include('partials/sidebar.php'); ?>

<div
    class="min-h-screen p-6 md:ml-64 bg-gradient-to-br from-gray-50 via-white to-gray-100 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 transition-colors duration-500">

    <div
        class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4 bg-white dark:bg-gray-800 max-w-7xl p-8 rounded-xl shadow-xl border border-blue-200 dark:border-gray-700">
        <h1 class="text-4xl font-extrabold text-blue-700 dark:text-blue-400">📂 Manage Categories</h1>

        <?php
        $messages = ['add', 'remove', 'delete', 'no-category', 'update', 'upload'];
        foreach ($messages as $msg) {
            if (isset($_SESSION[$msg])) {
                echo "<div class='text-green-600 dark:text-green-400 font-semibold animate-pulse'>" . $_SESSION[$msg] . "</div>";
                unset($_SESSION[$msg]);
            }
        }
        ?>

        <a href="add-category.php"
            class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold py-2 px-6 rounded-full shadow-md hover:shadow-lg transition duration-300">
            ➕ Add Category
        </a>
    </div>

    <div
        class="max-w-7xl mx-auto bg-white dark:bg-gray-800 p-8 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
            <thead class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200">
                <tr>
                    <th class="py-4 px-6 text-sm font-semibold uppercase tracking-wider text-left">S.N</th>
                    <th class="py-4 px-6 text-sm font-semibold uppercase tracking-wider text-left">Title</th>
                    <th class="py-4 px-6 text-sm font-semibold uppercase tracking-wider text-left">Image</th>
                    <th class="py-4 px-6 text-sm font-semibold uppercase tracking-wider text-left">Featured</th>
                    <th class="py-4 px-6 text-sm font-semibold uppercase tracking-wider text-left">Active</th>
                    <th class="py-4 px-6 text-sm font-semibold uppercase tracking-wider text-left">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-100 dark:divide-gray-700">
                <?php
                $sql = "SELECT * FROM tbl_category";
                $res = mysqli_query($conn, $sql);
                $count = mysqli_num_rows($res);
                $sn = 1;

                if ($count > 0) {
                    while ($rows = mysqli_fetch_assoc($res)) {
                        $id = $rows['id'];
                        $title = $rows['title'];
                        $image_name = $rows['image_name'];
                        $featured = $rows['featured'];
                        $active = $rows['active'];
                        ?>
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-300">
                            <td class="py-3 px-6 font-medium text-gray-900 dark:text-gray-200 whitespace-nowrap">
                                <?php echo $sn++; ?></td>
                            <td class="py-3 px-6 text-gray-700 dark:text-gray-300 whitespace-nowrap"><?php echo $title; ?></td>
                            <td class="py-3 px-6">
                                <?php if ($image_name != "") { ?>
                                    <img src="<?php echo SITEURL; ?>images/Category/<?php echo $image_name; ?>"
                                        class="w-20 h-auto rounded-lg border shadow-md" alt="<?php echo $title; ?>">
                                <?php } else {
                                    echo "<span class='text-red-600 dark:text-red-400'>No Image</span>";
                                } ?>
                            </td>
                            <td class="py-3 px-6 text-gray-700 dark:text-gray-300 whitespace-nowrap"><?php echo $featured; ?>
                            </td>
                            <td class="py-3 px-6 text-gray-700 dark:text-gray-300 whitespace-nowrap"><?php echo $active; ?></td>
                            <td class="py-3 px-6 flex flex-col md:flex-row gap-3 whitespace-nowrap">
                                <a href="<?php echo SITEURL; ?>admin/update-category.php?id=<?php echo $id; ?>"
                                    class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold py-1 px-4 rounded-full shadow-md transition duration-300">
                                    ✏️ Update
                                </a>
                                <a href="<?php echo SITEURL; ?>admin/delete-category.php?id=<?php echo $id; ?>&image_name=<?php echo $image_name; ?>"
                                    class="bg-rose-500 hover:bg-rose-600 text-white font-semibold py-1 px-4 rounded-full shadow-md transition duration-300">
                                    🗑️ Delete
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo '<tr><td colspan="6" class="py-4 px-6 text-center text-red-600 dark:text-red-400 font-semibold">No Category Added.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Dark Mode Toggle Button -->

<!-- 
<script>
    const darkModeToggle = document.getElementById('darkModeToggle');
    darkModeToggle.addEventListener('click', () => {
        document.documentElement.classList.toggle('dark');
    });
</script> -->

<?php include('partials/footer.php'); ?>