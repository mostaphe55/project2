<?php
include('partials-fron/menu.php');

// DB queries and session message at top
$sql = "SELECT * FROM tbl_category WHERE active='YES' AND featured='YES' LIMIT 3";
$res = mysqli_query($conn, $sql);
$count = mysqli_num_rows($res);

$sql2 = "SELECT * FROM tbl_food WHERE active='YES' AND featured='YES' LIMIT 6";
$res2 = mysqli_query($conn, $sql2);
$count2 = mysqli_num_rows($res2);
?>

<!-- Include AOS CSS -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />

<div
    class="relative min-h-screen bg-[url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1470&q=80')] bg-center bg-cover">
    <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/40 to-transparent"></div>

    <div
        class="relative z-10 flex flex-col items-center justify-center text-center px-6 py-32 md:py-40 max-w-4xl mx-auto">
        <h1
            class="text-4xl md:text-6xl font-extrabold bg-gradient-to-r from-yellow-400 via-red-500 to-pink-500 bg-clip-text text-transparent drop-shadow-2xl tracking-wide animate-pulse text-center">
            Welcome to DurDur Restaurant
        </h1>

        <p
            class="mt-6 max-w-2xl text-lg md:text-xl font-medium text-transparent bg-clip-text bg-gradient-to-r from-blue-400 blue-300 to-emerald-400 animate-fade-in drop-shadow-xl text-center">
            Dalbo oo Hadda hel Macmiil!
        </p>

        <?php
        if (isset($_SESSION['order'])) {
            echo '<div class="mt-6 px-6 py-3 bg-green-600 text-white rounded-lg font-semibold shadow-md max-w-md mx-auto">' . $_SESSION['order'] . '</div>';
            unset($_SESSION['order']);
        }
        ?>
    </div>
</div>

<section class="py-20 bg-gray-50">
    <h2
        class="flex justify-center text-center text-5xl font-serif font-extrabold mb-16 text-blue-900 relative inline-block
           before:block before:absolute before:-bottom-3 before:left-1/2 before:-translate-x-1/2
           before:w-24 before:h-1 before:rounded-full before:bg-gradient-to-r before:from-blue-500 before:to-blue-700
           before:opacity-80 before:transition-transform before:duration-500 before:ease-in-out hover:before:scale-x-110">
        Explore Categories
    </h2>

    <div class="container mx-auto px-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-12 justify-items-center">
        <?php
        if ($count > 0) {
            while ($rows = mysqli_fetch_assoc($res)) {
                $id = $rows['id'];
                $title = $rows['title'];
                $image_name = $rows['image_name'];
                ?>
                <a href="<?php echo SITEURL; ?>foods.php?category_id=<?php echo $id; ?>" data-aos="fade-up"
                    class="relative group w-72 h-80 bg-white bg-opacity-30 backdrop-blur-md rounded-3xl shadow-lg border border-white/30
          overflow-hidden flex flex-col justify-center items-center px-6 pt-20 pb-8 cursor-pointer transition-transform duration-500 hover:scale-105 hover:shadow-2xl">

                    <!-- Circular floating image badge -->
                    <?php if ($image_name == "") { ?>
                        <div class="absolute -top-12 left-1/2 transform -translate-x-1/2 w-24 h-24 rounded-full bg-green-200
                    flex items-center justify-center text-blue-900 font-bold text-sm shadow-lg">
                            No Image
                        </div>
                    <?php } else { ?>
                        <div
                            class="absolute -top-12 left-1/2 transform -translate-x-1/2 w-24 h-24 rounded-full overflow-hidden border-4 border-white shadow-xl">
                            <img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>"
                                alt="<?php echo htmlspecialchars($title); ?>" class="w-full h-full object-cover object-center" />
                        </div>
                    <?php } ?>

                    <!-- Blurred background image inside card -->
                    <?php if ($image_name != "") { ?>
                        <div class="absolute inset-0 -z-10 bg-cover bg-center opacity-20 blur-sm"
                            style="background-image: url('<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>')"></div>
                    <?php } ?>

                    <!-- Title with dynamic glowing underline -->
                    <h3 class="relative text-blue-900 text-3xl font-extrabold text-center tracking-tight">
                        <?php echo htmlspecialchars($title); ?>
                        <span
                            class="block h-1 w-20 bg-green-500 shadow-lg shadow-green-400/60 rounded-full mt-2 mx-auto scale-x-0 origin-left transition-transform duration-300 group-hover:scale-x-100"></span>
                    </h3>

                </a>

                <?php
            }
        } else {
            echo "<p class='col-span-full text-center text-red-600 font-bold'>Category not Added</p>";
        }
        ?>
    </div>
</section>

<section class="py-20 bg-gray-50">
    <h2 class=" flex justify-center  text-center text-5xl font-serif font-extrabold mb-20 text-blue-900 relative inline-block
        before:block before:absolute before:-bottom-3 before:left-1/2 before:-translate-x-1/2
        before:w-32 before:h-1 before:rounded-full before:bg-gradient-to-r before:from-blue-500 before:to-blue-700
        before:opacity-80 before:transition-transform before:duration-500 hover:before:scale-x-110">
        Featured Food Menu
    </h2>

    <div class="container mx-auto px-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12">
        <?php
        if ($count2 > 0) {
            while ($rows = mysqli_fetch_assoc($res2)) {
                $id = $rows['id'];
                $title = $rows['title'];
                $price = $rows['price'];
                $description = $rows['description'];
                $image_name = $rows['image_name'];
                ?>
                <div class="group perspective w-full max-w-sm mx-auto">
                    <div
                        class="relative w-full h-96 duration-700 transform-style-preserve-3d group-hover:rotate-y-180 shadow-2xl rounded-3xl overflow-hidden cursor-pointer">
                        <!-- Front -->
                        <div class="absolute w-full h-full backface-hidden rounded-3xl overflow-hidden">
                            <?php if ($image_name == "") { ?>
                                <div
                                    class="flex items-center justify-center h-full bg-blue-200 text-green-800 font-bold text-xl select-none">
                                    Image Not Available
                                </div>
                            <?php } else { ?>
                                <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>"
                                    alt="<?php echo htmlspecialchars($title); ?>" class="w-full h-full object-cover" />
                            <?php } ?>
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent flex items-end p-6 rounded-b-3xl">
                                <h3 class="text-white text-3xl font-extrabold drop-shadow-lg">
                                    <?php echo htmlspecialchars($title); ?>
                                </h3>
                            </div>
                        </div>

                        <!-- Back -->
                        <div
                            class="absolute w-full h-full backface-hidden rounded-3xl bg-white p-8 transform rotate-y-180 flex flex-col justify-between shadow-xl">
                            <div>
                                <h3 class="text-2xl font-extrabold text-blue-800 mb-4"><?php echo htmlspecialchars($title); ?>
                                </h3>
                                <p class="text-gray-700 text-lg font-semibold mb-6">Price: <span
                                        class="text-blue-600">$<?php echo number_format($price, 2); ?></span></p>
                                <p class="text-gray-600 leading-relaxed line-clamp-4">
                                    <?php echo htmlspecialchars($description); ?>
                                </p>
                            </div>

                            <a href="<?php echo SITEURL; ?>order.php?food_id=<?php echo $id; ?>" class="mt-8 py-3 px-6 bg-gradient-to-r from-blue-600 to-blue-500 text-white text-center rounded-xl font-semibold
                  shadow-lg hover:brightness-110 hover:shadow-blue-600 transition duration-300 select-none">
                                Dalbo Hadda
                            </a>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p class='col-span-full text-center text-red-600 font-bold'>Food Not Available</p>";
        }
        ?>
    </div>
</section>

<style>
    /* Perspective container */
    .perspective {
        perspective: 1200px;
    }

    /* Preserve 3d transform style */
    .transform-style-preserve-3d {
        transform-style: preserve-3d;
    }

    /* Hide backface */
    .backface-hidden {
        backface-visibility: hidden;
    }

    /* Flip card */
    .group:hover .transform-style-preserve-3d {
        transform: rotateY(180deg);
    }

    /* Rotate back side */
    .rotate-y-180 {
        transform: rotateY(180deg);
    }
</style>



<!-- Animated Delivery Promo Section -->
<section class="bg-gradient-to-r from-blue-100 via-white to-blue-100 py-16 mt-24 shadow-xl relative overflow-hidden">
    <div class="container mx-auto px-6 flex flex-col-reverse md:flex-row items-center justify-between gap-12"
        data-aos="fade-up">

        <!-- Left Image -->
        <img src="https://img.freepik.com/premium-photo/fast-delivery-scooter-rides-out-smartphone-delivery-concept-online-ordering-food-delivery-last-mile-template-banner-3d-illustration-3d-render_99433-7142.jpg"
            alt="Fast Delivery"
            class="w-72 h-52 object-contain rounded-xl shadow-lg hover:scale-105 transition-transform duration-500" />

        <!-- Center Text -->
        <div class="text-center md:text-left max-w-xl">
            <h2 class="text-4xl md:text-5xl font-extrabold text-blue-900 leading-tight mb-4">
                Super Fast & Reliable Food Delivery 🚀🍕
            </h2>
            <p class="text-lg text-blue-700 font-medium mb-6">
                Get your favorite meals delivered to your doorstep in minutes. Enjoy speed, safety, and satisfaction!
            </p>
            <a href="Foods.php"
                class="inline-block px-6 py-3 bg-blue-600 hover:bg-green-700 text-white font-semibold rounded-full shadow-md transition">
                Explore Menu
            </a>
        </div>

        <!-- Right Image -->
        <img src="https://thumbs.dreamstime.com/b/cartoon-color-character-person-food-delivery-app-concept-vector-flat-design-style-include-smartphone-motorbike-illustration-179847303.jpg"
            alt="Food Delivery"
            class="w-40 h-40 object-contain rounded-full shadow-md hover:scale-110 transition-transform duration-500" />
    </div>
</section>
<!-- Include AOS JS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        once: true,
    });
</script>

<?php include('partials-fron/footer.php') ?>