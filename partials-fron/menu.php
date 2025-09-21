<?php include('./config/Constant.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Digital Menu Display</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-gray-100 via-blue-50 to-white font-sans min-h-screen">

    <!-- Navbar -->
    <nav
        class=" flex justify-between items-center p-5 px-10 bg-gradient-to-r from-blue-900 via-blue-800 to-blue-700 shadow-xl ">
        <div class="text-3xl font-bold text-white animate-bounce">🍴</div>
        <ul class="flex space-x-8">
            <li>
                <a href="index.php"
                    class="text-white font-semibold font-mono text-lg hover:text-blue-300 transition duration-300 ease-in-out">
                    HOME
                </a>
            </li>
            <li>
                <a href="Category.php"
                    class="text-white font-semibold font-mono text-lg hover:text-blue-300 transition duration-300 ease-in-out">
                    Category
                </a>
            </li>
            <li>
                <a href="foods.php"
                    class="text-white font-semibold font-mono text-lg hover:text-blue-300 transition duration-300 ease-in-out">
                    FOODS
                </a>
            </li>
            <li>
                <a href="About.php"
                    class="text-white font-semibold font-mono text-lg hover:text-blue-300 transition duration-300 ease-in-out">
                    ABOUT
                </a>
            </li>
        </ul>
    </nav>

</body>

</html>