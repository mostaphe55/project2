<?php include('partials/Sidebar.php');
ob_start();
?>
<?php
// Hubi haddii id la helay
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM tbl_order WHERE id=$id";
    $res = mysqli_query($conn, $sql);
    $count = mysqli_num_rows($res);

    if ($count == 1) {
        // xogta waa la helay
        $rows = mysqli_fetch_assoc($res); // sax: waxaan isticmaalay $rows

        $food = $rows['food'];
        $price = $rows['price'];
        $qty = $rows['qty'];
        $status = $rows['status'];
        $customer_name = $rows['customer_name'];
        $customer_contact = $rows['customer_contact'];
        $customer_email = $rows['customer_email'];
        $customer_address = $rows['customer_address'];

    } else {
        // haddii order-ka la waayo
        header('location:' . SITEURL . 'admin/manage-order.php');
    }
} else {
    // haddii id la'aan la furo page-ka
    header('location:' . SITEURL . 'admin/manage-order.php');
}
?>
<div class="Home">
    <h1 class="text-5xl justify-center flex items-center mt-20 text-blue-700 font-semibold font-mono">Update Order</h1>
</div>

<div>
    <form action="#" method="POST" class="max-w-4xl mx-auto my-10 p-6 bg-white shadow-md rounded-lg">
        <table class="w-full border-collapse">
            <tbody>
                <!-- Food Name -->
                <tr class="border-b">
                    <th class="text-left px-4 py-2 w-1/3 bg-blue-100">Food Name</th>
                    <td class="px-4 py-2">
                        <?php echo $food; ?>
                    </td>
                </tr>

                <!-- Quantity -->
                <tr class="border-b">
                    <th class="text-left px-4 py-2 bg-blue-100">Quantity</th>
                    <td class="px-4 py-2">
                        <input type="number" name="qty" value="<?php echo $qty; ?>" min="1"
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
                            required>
                    </td>
                </tr>

                <!-- Status -->
                <tr class="border-b">
                    <th class="text-left px-4 py-2 bg-blue-100">Status</th>
                    <td class="px-4 py-2">
                        <select name="status"
                            class=" w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
                            required>
                            <option <?php if ($status == "Ordered")
                                echo "selected"; ?> value="Ordered">Ordered</option>
                            <option <?php if ($status == "On Delivery")
                                echo "selected"; ?> value="On Delivery">On
                                Delivery</option>
                            <option <?php if ($status == "Delivered")
                                echo "selected"; ?> value="Delivered">Delivered
                            </option>
                            <option <?php if ($status == "Cancelled")
                                echo "selected"; ?> value="Cancelled">Cancelled
                            </option>
                        </select>
                    </td>
                </tr>

                <!-- Customer Name -->
                <tr class="border-b">
                    <th class="text-left px-4 py-2 bg-blue-100">Customer Name</th>
                    <td class="px-4 py-2">
                        <input type="text" name="customer_name" value="<?php echo $customer_name; ?>"
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
                            required>
                    </td>
                </tr>

                <!-- Customer Contact -->
                <tr class="border-b">
                    <th class="text-left px-4 py-2 bg-blue-100">Customer Contact</th>
                    <td class="px-4 py-2">
                        <input type="text" name="customer_contact" value="<?php echo $customer_contact; ?>"
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
                            required>
                    </td>
                </tr>

                <!-- Customer Email -->
                <tr class="border-b">
                    <th class="text-left px-4 py-2 bg-blue-100">Customer Email</th>
                    <td class="px-4 py-2">
                        <input type="email" name="customer_email" value="<?php echo $customer_email; ?>"
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
                            required>
                    </td>
                </tr>

                <!-- Customer Address -->
                <tr>
                    <th class="text-left px-4 py-2 bg-blue-100">Customer Address</th>
                    <td class="px-4 py-2">
                        <textarea name="customer_address" rows="3"
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
                            required><?php echo $customer_address; ?></textarea>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="mt-6 text-right">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <input type="hidden" name="price" value="<?php echo $price; ?>">
            <button type="submit" name="submit"
                class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-md font-semibold">
                Update
            </button>
        </div>
    </form>

    <?php
    // Hubi haddii button-ka submit la riixay
    if (isset($_POST['submit'])) {

        // Soo qabashada xogta laga helay foomka
        $id = $_POST['id'];
        $price = $_POST['price'];
        $qty = $_POST['qty'];
        $total = $price * $qty;
        $status = $_POST['status'];
        $customer_name = $_POST['customer_name'];
        $customer_contact = $_POST['customer_contact'];
        $customer_email = $_POST['customer_email'];
        $customer_address = $_POST['customer_address'];

        // SQL ku cusub
        $sql2 = "UPDATE tbl_order SET 
            qty = $qty,
            total = $total,
            status = '$status',
            customer_name = '$customer_name',
            customer_contact = '$customer_contact',
            customer_email = '$customer_email',
            customer_address = '$customer_address'
            WHERE id = $id
        ";

        // Fulin
        $res2 = mysqli_query($conn, $sql2);

        if ($res2 == TRUE) {
            $_SESSION['update'] = "<div class='success text-green-600 p-2'>Order Updated Successfully .</div>";
            header('location:' . SITEURL . 'admin/manage-order.php');
            exit(); // muhiim!
        } else {
            $_SESSION['update'] = "<div class='error text-red-600 p-2'> Failed To Upadte</div>";
            header('location:' . SITEURL . 'admin/manage-order.php');
            exit(); // muhiim!
        }
    }
    ?>

    <?php include('partials/footer.php');
    ob_end_flush();
    ?>