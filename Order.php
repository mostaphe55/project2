<?php include('partials-fron/menu.php');
ob_start();
?>
<?php
if (isset($_GET['food_id'])) {
    $food_id = $_GET['food_id'];
    $sql = "SELECT * FROM tbl_food WHERE id=$food_id";
    $res = mysqli_query($conn, $sql);
    $count = mysqli_num_rows($res);
    if ($count == 1) {
        $rows = mysqli_fetch_assoc($res);
        $title = $rows['title'];
        $price = $rows['price'];
        $image_name = $rows['image_name'];
    } else {
        header('location:' . SITEURL);
    }
} else {
    header('location:' . SITEURL);
}
?>

<section class="bg-[url(img/bg1.jpg)] py-16 bg-cover">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center mb-10 text-white font-mono"> Fadlan Buuxi form ka</h2>
        <form action="" method="POST"
            class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg p-8 space-y-6 bg-[url(img/bg2.jpg)] bg-cover bg-center">
            <fieldset class="border p-5 rounded-lg border-gray-300">
                <legend class="text-lg font-semibold text-black px-2">Selected Food</legend>
                <div class="flex flex-col md:flex-row gap-6 items-start mt-4">
                    <?php
                    if ($image_name == "") {
                        echo "<div class='error text-red-600 font-bold '>Image Not Available.</div>";
                    } else {
                        ?>
                        <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" alt="Pizza"
                            class="w-32 h-32 object-cover rounded-lg shadow">
                        <?php
                    }
                    ?>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800"><?php echo $title; ?></h3>
                        <input type="hidden" name="food" value="<?php echo $title; ?>">
                        <p class="text-green-600 font-medium text-lg">
                            $<span id="unit-price"><?php echo $price; ?></span>
                        </p>
                        <input type="hidden" name="price" id="price" value="<?php echo $price; ?>">

                        <label class="block mt-4 font-medium">Quantity</label>
                        <input type="number" name="qty" id="qty" value="1" min="1" required
                            class="w-24 border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-green-500">

                        <p class="mt-2 font-semibold text-gray-700">Total: $<span
                                id="total-price"><?php echo $price; ?></span></p>
                    </div>
                </div>
            </fieldset>

            <fieldset class="border p-5 rounded-lg border-gray-300">
                <legend class="text-lg font-semibold text-green-700 px-2">Delivery Details</legend>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-4">
                    <div>
                        <label class="block font-medium">Full Name</label>
                        <input type="text" name="full-name" placeholder="E.g. Magacaaaga" required
                            class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block font-medium">Phone Number</label>
                        <input type="tel" name="contact" placeholder="E.g. +252 63xxxxxxxx" required
                            class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block font-medium">Email</label>
                        <input type="email" name="email" placeholder="E.g. hello@example.com" required
                            class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-green-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block font-medium">Address</label>
                        <textarea name="address" rows="4" placeholder="Wadada,Magalada, Wadanka" required
                            class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-green-500"></textarea>
                    </div>
                </div>

                <div class="text-center mt-6">
                    <input type="submit" name="submit" value="Confirm Order"
                        class="bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-8 rounded-lg transition">
                </div>
            </fieldset>
        </form>


        <!-- VIP Alert Styles and Script -->
        <style>
            /* VIP alert container */
            #vip-alert {
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(45deg, #6ee7b7, #3b82f6);
                color: white;
                padding: 20px 30px;
                border-radius: 12px;
                font-size: 1.3rem;
                font-weight: 700;
                box-shadow: 0 8px 20px rgba(59, 130, 246, 0.5);
                opacity: 0;
                transform: translateY(-50px);
                transition: all 0.5s ease;
                z-index: 9999;
            }

            #vip-alert.show {
                opacity: 1;
                transform: translateY(0);
            }
        </style>

        <div id="vip-alert"></div>

        <script>
            function showVipAlert(message) {
                const alertBox = document.getElementById('vip-alert');
                alertBox.innerText = message;
                alertBox.classList.add('show');
                setTimeout(() => {
                    alertBox.classList.remove('show');
                }, 3500); // alert visible for 3.5 seconds
            }
        </script>





        <?php
        if (isset($_POST['submit'])) {
            $food = $_POST['food'];
            $price = $_POST['price'];
            $qty = $_POST['qty'];
            $total = $price * $qty;
            $order_date = date("Y-m-d H:i:s");
            $status = "Ordered";
            $customer_name = $_POST['full-name'];
            $customer_contact = $_POST['contact'];
            $customer_email = $_POST['email'];
            $customer_address = $_POST['address'];

            $sql2 = "INSERT INTO tbl_order SET 
                food = '$food',
                price = '$price',
                qty = '$qty',
                total = '$total',
                order_date = '$order_date',
                status = '$status',
                customer_name = '$customer_name',
                customer_contact = '$customer_contact',
                customer_email = '$customer_email',
                customer_address = '$customer_address'
            ";

            $res2 = mysqli_query($conn, $sql2);

            if ($res2 == true) {
                echo "<script>
                    window.onload = function() {
                        showVipAlert('🎉 Food Ordered Successfully!');
                        setTimeout(function() {
                            window.location.href = '" . SITEURL . "';
                        }, 4000);
                    };
                </script>";
                exit;
            } else {
                echo "<script>
                    window.onload = function() {
                        showVipAlert('⚠️ Failed to order. Please try again.');
                        setTimeout(function() {
                            window.location.href = '" . SITEURL . "';
                        }, 4000);
                    };
                </script>";
                exit;
            }
        }
        ?>
    </div>
</section>

<!-- Live total price calculation -->
<script>
    const qtyInput = document.getElementById("qty");
    const pricePerUnit = parseFloat(document.getElementById("unit-price").innerText);
    const totalPriceDisplay = document.getElementById("total-price");

    qtyInput.addEventListener("input", function () {
        const qty = parseInt(qtyInput.value);
        if (!isNaN(qty) && qty > 0) {
            const newTotal = pricePerUnit * qty;
            totalPriceDisplay.innerText = newTotal.toFixed(2);
        } else {
            totalPriceDisplay.innerText = pricePerUnit.toFixed(2);
        }
    });
</script>

<?php include('partials-fron/footer.php');
ob_end_flush();
?>
</body>

</html>