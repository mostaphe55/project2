<?php
include('partials-fron/menu.php');
?>

<body class="bg-gradient-to-b from-gray-100 via-white to-gray-50 min-h-screen">

    <section class="food-search text-center pt-28 pb-12">
        <div class="container mx-auto px-6 md:px-0">
            <form action="" method="POST" class="flex justify-center items-center gap-6 max-w-xl mx-auto">
                <input type="search" name="search" placeholder="Raadi cunto..." class="flex-grow h-14 px-6 rounded-full border-2 border-green-400 bg-green-50 text-green-900 placeholder-green-700
                           focus:outline-none focus:ring-4 focus:ring-green-300 transition" />
                <button type="submit" class="px-8 py-3 rounded-full bg-gradient-to-r from-green-600 to-green-400 text-white font-semibold
                           shadow-lg hover:from-green-700 hover:to-green-500 transform hover:scale-105 transition">
                    Search
                </button>
            </form>
        </div>
    </section>

    <h1 class="text-center text-5xl font-extrabold text-green-700 mb-16 drop-shadow-md tracking-wide">
        Food Menu
    </h1>

    <main class="container mx-auto px-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10 mb-20">

        <?php
        // Handle search
        if (isset($_POST['search'])) {
            $search = mysqli_real_escape_string($conn, $_POST['search']);
            $sql = "SELECT * FROM tbl_food WHERE title LIKE '%$search%' AND featured='YES'";
        } else {
            $sql = "SELECT * FROM tbl_food WHERE featured='YES'";
        }

        $res = mysqli_query($conn, $sql);
        $count = mysqli_num_rows($res);

        if ($count > 0) {
            while ($rows = mysqli_fetch_assoc($res)) {
                $id = $rows['id'];
                $title = $rows['title'];
                $description = $rows['description'];
                $price = $rows['price'];
                $image_name = $rows['image_name'];
                ?>
                <article
                    class="group relative bg-white/80 backdrop-blur-xl border border-green-200 hover:border-green-400 rounded-3xl overflow-hidden shadow-xl transition duration-300 hover:shadow-green-500/40">

                    <?php if ($image_name == "") { ?>
                        <div class="flex items-center justify-center h-56 bg-green-100 text-green-600 font-semibold text-lg">
                            Image Not Found
                        </div>
                    <?php } else { ?>
                        <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>"
                            alt="<?php echo htmlspecialchars($title); ?>"
                            class="w-full h-56 object-cover transition-transform duration-500 group-hover:scale-105 rounded-t-3xl" />
                    <?php } ?>

                    <div class="p-6 space-y-4">
                        <h2 class="text-2xl font-extrabold text-green-700 group-hover:text-green-900 transition">
                            <?php echo htmlspecialchars($title); ?>
                        </h2>

                        <p class="text-green-800 text-base font-semibold">
                            $<?php echo number_format($price, 2); ?>
                        </p>

                        <p class="text-gray-600 text-sm leading-relaxed line-clamp-3">
                            <?php echo htmlspecialchars($description); ?>
                        </p>

                        <a href="<?php echo SITEURL; ?>order.php?food_id=<?php echo $id; ?>"
                            class="inline-flex justify-center items-center w-full py-3 rounded-full bg-green-600 hover:bg-green-700 text-white font-bold tracking-wide shadow-md transition-transform transform hover:scale-105">
                            Dalbo Hadda
                        </a>
                    </div>

                    <!-- Stylish price badge -->
                    <div
                        class="absolute top-4 right-4 bg-gradient-to-r from-green-600 to-green-400 text-white font-bold px-4 py-1 rounded-full text-sm shadow-lg animate-pulse">
                        $<?php echo number_format($price, 2); ?>
                    </div>
                </article>


                <?php
            }
        } else {
            echo "<div class='col-span-full text-center text-red-600 font-bold text-xl'>⚠️ Macmiil ma hayno Cuntada aad dalbatay.</div>";
        }
        ?>

    </main>

</body>

<?php include('partials-fron/footer.php'); ?>