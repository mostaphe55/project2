<?php
include('../config/Constant.php');
?>

<!DOCTYPE html>
<html lang="en" class="transition duration-500">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-gray-100 dark:bg-gray-900 flex items-center justify-center h-screen transition-colors duration-500">

    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-10 w-96">
        <!-- Toggle button -->
        <div class="flex justify-end mb-4">
            <button id="themeToggle" class="p-2 rounded-full bg-gray-200 dark:bg-gray-700 transition">
                <i id="toggleIcon" data-lucide="moon" class="w-5 h-5 text-gray-800 dark:text-white"></i>
            </button>
        </div>

        <h2 class="text-3xl text-center font-semibold mb-6 text-purple-600 dark:text-purple-400">Admin Panel</h2>

        <!-- Session Messages -->
        <?php
        if (isset($_SESSION['login'])) {
            echo $_SESSION['login'];
            unset($_SESSION['login']);
        }

        if (isset($_SESSION['no-login-message'])) {
            echo $_SESSION['no-login-message'];
            unset($_SESSION['no-login-message']);
        }
        ?>

        <!-- Profile Icon -->
        <div class="flex justify-center mb-7">
            <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-purple-600 dark:border-purple-400">
                <img src="admin.png" class="w-full h-full object-cover" alt="Admin Icon" />
            </div>
        </div>

        <!-- Login Form -->
        <form action="" method="POST" class="space-y-5">
            <input type="text" name="username" placeholder="Username" required
                class="w-full px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-purple-400" />

            <input type="password" name="password" placeholder="Password" required
                class="w-full px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-purple-400" />

            <button type="submit" name="submit"
                class="w-full bg-purple-600 dark:bg-purple-500 text-white py-2 rounded hover:bg-purple-700 dark:hover:bg-purple-600 transition duration-300">
                Login
            </button>
        </form>
    </div>

    <!-- Lucide icon support -->
    <script>
        lucide.createIcons();

        const toggleBtn = document.getElementById('themeToggle');
        const html = document.documentElement;
        const icon = document.getElementById('toggleIcon');

        toggleBtn.addEventListener('click', () => {
            html.classList.toggle('dark');
            if (html.classList.contains('dark')) {
                icon.setAttribute('data-lucide', 'sun');
            } else {
                icon.setAttribute('data-lucide', 'moon');
            }
            lucide.createIcons();
        });
    </script>
</body>

</html>

<?php
if (isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, md5($_POST['password']));

    $sql = "SELECT * FROM tbl_admin WHERE username='$username' AND password='$password'";
    $res = mysqli_query($conn, $sql);

    $count = mysqli_num_rows($res);

    if ($count == 1) {
        $_SESSION['login'] = "<div class='text-green-600 dark:text-green-400 text-center font-semibold'>Login Successful.</div>";
        $_SESSION['user'] = $username;
        header('Location: ' . SITEURL . 'admin/Dashboard.php');
    } else {
        $_SESSION['login'] = "<div class='text-red-600 dark:text-red-400 text-center font-semibold'>Username or Password Incorrect.</div>";
        header('Location: ' . SITEURL . 'admin/login.php');
    }
}
?>