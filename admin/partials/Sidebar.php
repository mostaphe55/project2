<?php include('../config/Constant.php');
include('login-checker.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DJIBOUTI Restaurant</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>


<!-- Mobile Menu Toggle Button -->
<div class="md:hidden fixed top-4 left-4 z-50">
    <button id="menuToggle" class="bg-green-700 text-white p-2 rounded focus:outline-none">
        ☰
    </button>
</div>

<!-- Sidebar -->
<aside id="sidebar"
    class="fixed top-0 left-0 w-64 h-full bg-cyan-900 text-white transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-40">
    <div class="p-4 font-bold text-lg border-b border-gray-700">
        <img src="https://png.pngtree.com/png-vector/20220910/ourmid/pngtree-pizza-logo-png-image_6147023.png"
            class="w-24 h-auto mx-auto" />
        <span class="text-black">DurDur</span> Restaurant
    </div>
    <ul class="mt-4 space-y-2 p-4">
        <li><a href="Dashboard.php" class="block p-2 rounded hover:bg-orange-500">🪟 Dashboard</a></li>
        <li><a href="manage-admin.php" class="block p-2 rounded hover:bg-orange-500">👤 Admin</a></li>
        <li><a href="manage-category.php" class="block p-2 rounded hover:bg-orange-500">📂 Category</a></li>
        <li><a href="manage-food.php" class="block p-2 rounded hover:bg-orange-500">🍽️ Food</a></li>
        <li><a href="manage-order.php" class="block p-2 rounded hover:bg-orange-500">📦 Order</a></li>
        <li><a href="logout.php" class="block p-2 rounded hover:bg-red-500 text-red-300">🚪 Logout</a></li>
    </ul>
</aside>

<!-- Backdrop (Mobile) -->
<div id="backdrop" class="fixed inset-0 bg-black/50 z-30 hidden md:hidden"></div>

<!-- Sidebar Script -->
<script>
    const sidebar = document.getElementById('sidebar');
    const menuToggle = document.getElementById('menuToggle');
    const backdrop = document.getElementById('backdrop');

    menuToggle.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
    });

    backdrop.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
    });
</script>