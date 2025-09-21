<?php
include('partials-fron/menu.php');
ob_start();
?>

<!DOCTYPE html>
<html lang="so">

<head>
    <meta charset="UTF-8">
    <title>Nala Soo Xiriir - VIP Contact</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Scroll Animation -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            document.querySelectorAll("[data-reveal]").forEach((el, i) => {
                el.style.opacity = 0;
                el.style.transform = "translateY(30px)";
                setTimeout(() => {
                    el.style.transition = "all 0.7s ease";
                    el.style.opacity = 1;
                    el.style.transform = "translateY(0)";
                }, 100 * i);
            });
        });
    </script>
</head>

<body class="bg-gradient-to-br from-blue-50 via-white to-blue-100 text-gray-800 font-sans">

    <!-- Header -->
    <header class="relative bg-blue-500 text-white py-20 mt-20 shadow-xl rounded-b-3xl overflow-hidden">
        <div class="absolute -top-10 -left-10 w-40 h-40 bg-white bg-opacity-10 rounded-full blur-3xl"></div>
        <div class="absolute top-24 -right-16 w-32 h-32 bg-white bg-opacity-10 rounded-full blur-2xl"></div>

        <div class="relative z-10 max-w-4xl mx-auto px-6 text-center">
            <h1
                class="relative text-6xl md:text-7xl lg:text-8xl font-extrabold bg-gradient-to-r from-indigo-500 via-pink-500 to-yellow-400 bg-clip-text text-transparent tracking-tight animate-fade-in-up drop-shadow-2xl transition duration-700 ease-in-out hover:scale-105">
                Nagala Soo Xidhiidh
                <span
                    class="absolute left-1/2 transform -translate-x-1/2 bottom-[-20px] w-36 h-1 bg-gradient-to-r from-pink-400 via-yellow-300 to-purple-500 rounded-full blur-md animate-pulse shadow-lg"></span>
            </h1>

            <p
                class="mt-6 text-xl md:text-2xl font-medium text-transparent bg-gradient-to-r from-cyan-400 via-blue-300 to-purple-400 bg-clip-text tracking-wide animate-fade-in-up drop-shadow-md leading-relaxed text-center max-w-2xl mx-auto">
                Fadlan wixii cabasho ama talo ah, nagula soo Xidhiidh adigoo adeegsanaya xogooyinka hoose.
            </p>

        </div>
    </header>

    <!-- Contact Section -->
    <section class="max-w-6xl mx-auto px-6 py-16 grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
        <!-- Info Box -->
        <div class="bg-white bg-opacity-70 backdrop-blur-lg border border-gray-200 rounded-3xl shadow-2xl p-10 relative overflow-hidden"
            data-reveal>
            <div class="absolute -top-8 -left-8 w-24 h-24 bg-blue-200 rounded-full blur-2xl opacity-20"></div>
            <div class="absolute bottom-0 right-0 w-24 h-24 bg-blue-300 rounded-full blur-2xl opacity-20"></div>

            <h2 class="text-3xl font-bold mb-6 text-blue-700">Xogta Xidhiidhka</h2>
            <p class="mb-4 text-gray-700">Haddii aad rabto inaad nala soo xiriirto si toos ah ,nagala soo xidhiidh: </p>
            <ul class="space-y-4 text-gray-800">
                <li><strong>📞 Telefoon:</strong> +252 63 4787378</li>
                <li><strong>✉️ Email:</strong> djiboutirestaurent@gmail.com</li>
                <li><strong>📍 Goobta:</strong> Hargeysa, Somaliland</li>
            </ul>
        </div>

        <!-- Decorative Image or Icon Box (Optional) -->
        <div class="flex justify-center items-center" data-reveal>
            <img src="https://cdn-icons-png.flaticon.com/512/684/684908.png" alt="Contact Icon"
                class="w-64 h-64 object-contain drop-shadow-2xl rounded-2xl">
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-black text-white py-6 text-center mt-20">
        <p class="text-gray-400 text-sm tracking-wide">&copy; 2025 Online-Food. Dhamaan xuquuqda way xifdisan tahay.</p>
    </footer>

</body>

</html>