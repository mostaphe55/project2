<?php
include('partials/Sidebar.php');

ob_start();
?>

<div class="ml-60 p-8 min-h-screen bg-gradient-to-r from-cyan-500 to-blue-500">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl text-green-600 font-bold text-center mb-6">➕ Add Admin</h1>

        <!-- Session Message -->
        <?php
        if (isset($_SESSION['add'])) {
            echo '<div class="text-center text-sm text-green-600 mb-4">' . $_SESSION['add'] . '</div>';
            unset($_SESSION['add']);
        }
        ?>

        <form action="" method="POST" class="space-y-6">
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Full Name:</label>
                <input type="text" name="full_name" placeholder="Enter full name"
                    class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Username:</label>
                <input type="text" name="username" placeholder="Enter username"
                    class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Password:</label>
                <input type="password" name="password" placeholder="Enter password"
                    class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>

            <div class="text-center">
                <input type="submit" name="submit" value="Add Admin"
                    class="bg-green-600 text-white px-6 py-3 rounded-md hover:bg-green-700 transition cursor-pointer">
            </div>
        </form>
    </div>
</div>

<?php
// Handle Form Submission
if (isset($_POST['submit'])) {
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "INSERT INTO tbl_admin SET full_name='$full_name', username='$username', password='$password'";
    $res = mysqli_query($conn, $sql) or die(mysqli_error($conn));

    if ($res == true) {
        $_SESSION['add'] = "✅ Admin Added Successfully!";
        header("Location:" . SITEURL . "admin/manage-admin.php");
    } else {
        $_SESSION['add'] = "❌ Failed to Add Admin.";
        header("Location:" . SITEURL . "admin/add-admin.php");
    }
}
?>

<?php include('partials/footer.php'); ob_end_flush(); ?>
