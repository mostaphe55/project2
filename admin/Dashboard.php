<?php include('partials/sidebar.php'); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard - DJIBOUTI Restaurant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gradient-to-r from-gray-900 via-gray-800 to-black text-white dark:text-black dark:bg-white">

    <!-- Content wrapper: margin left only on md and above -->
    <main class="min-h-screen p-8 md:ml-64 transition-all duration-300">

        <!-- Dark mode toggle button top-right -->
        <div class="fixed top-4 right-4 z-50">
            <button id="themeToggle" class="bg-gray-800 p-2 rounded-full shadow-lg" type="button"
                aria-label="Toggle Theme">
                <svg id="moon" class="w-6 h-6 text-white dark:text-gray-800" xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor"></svg>
            </button>
        </div>

        <!-- Dashboard Heading -->
        <h1
            class="text-7xl font-extrabold mt-16 font-mono text-center bg-gradient-to-r from-green-600 via-emerald-400 to-green-700 bg-clip-text text-transparent drop-shadow-2xl tracking-wide">
            Dashboard
        </h1>

        <!-- Stats Grid -->
        <div class="my-16 flex justify-center">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 w-full max-w-7xl">

                <!-- Category Card -->
                <div
                    class="bg-white/10 backdrop-blur-xl border border-white/20 dark:bg-black/10 dark:border-black/20 rounded-3xl shadow-2xl p-6 text-center transition-transform transform hover:scale-105 duration-300">
                    <?php
                    $sql = "SELECT * FROM tbl_category";
                    $res = mysqli_query($conn, $sql);
                    $count = mysqli_num_rows($res);
                    ?>
                    <i data-lucide="folder-open" class="w-12 h-12 mx-auto text-yellow-400"></i>
                    <h1 class="text-5xl font-bold text-yellow-300 counter" data-count="<?php echo $count; ?>">0</h1>
                    <p class="text-lg font-semibold text-white">Categories</p>
                </div>

                <!-- Food Card -->
                <div
                    class="bg-white/10 backdrop-blur-xl border border-white/20 dark:bg-black/10 dark:border-black/20 rounded-3xl shadow-2xl p-6 text-center transition-transform transform hover:scale-105 duration-300">
                    <?php
                    $sql2 = "SELECT * FROM tbl_food";
                    $res2 = mysqli_query($conn, $sql2);
                    $count2 = mysqli_num_rows($res2);
                    ?>
                    <i data-lucide="pizza" class="w-12 h-12 mx-auto text-red-400"></i>
                    <h1 class="text-5xl font-bold text-red-300 counter" data-count="<?php echo $count2; ?>">0</h1>
                    <p class="text-lg font-semibold">Foods</p>
                </div>

                <!-- Orders Card -->
                <div
                    class="bg-white/10 backdrop-blur-xl border border-white/20 dark:bg-black/10 dark:border-black/20 rounded-3xl shadow-2xl p-6 text-center transition-transform transform hover:scale-105 duration-300">
                    <?php
                    $sql3 = "SELECT * FROM tbl_order";
                    $res3 = mysqli_query($conn, $sql3);
                    $count3 = mysqli_num_rows($res3);
                    ?>
                    <i data-lucide="shopping-cart" class="w-12 h-12 mx-auto text-blue-400"></i>
                    <h1 class="text-5xl font-bold text-blue-300 counter" data-count="<?php echo $count3; ?>">0</h1>
                    <p class="text-lg font-semibold">Total Orders</p>
                </div>

                <!-- Revenue Card -->
                <div
                    class="bg-white/10 backdrop-blur-xl border border-white/20 dark:bg-black/10 dark:border-black/20 rounded-3xl shadow-2xl p-6 text-center transition-transform transform hover:scale-105 duration-300">
                    <?php
                    $sql4 = "SELECT SUM(total) AS Total FROM tbl_order WHERE status = 'Delivered'";
                    $res4 = mysqli_query($conn, $sql4);
                    $rows4 = mysqli_fetch_assoc($res4);
                    $total_revenue = $rows4['Total'];
                    ?>
                    <i data-lucide="dollar-sign" class="w-12 h-12 mx-auto text-green-400"></i>
                    <h1 class="text-5xl font-bold text-green-300 counter"
                        data-count="<?php echo $total_revenue ? $total_revenue : 0; ?>">$0</h1>
                    <p class="text-lg font-semibold">Revenue</p>
                </div>

            </div>
        </div>

        <!-- Dynamic Chart Section -->
        <div class="max-w-4xl mx-auto mt-16">
            <canvas id="ordersChart"></canvas>
        </div>

    </main>

    <script>
        // Theme toggle button logic
        const themeToggle = document.getElementById('themeToggle');
        const moonIcon = document.getElementById('moon');

        function updateIcon() {
            if (document.documentElement.classList.contains('dark')) {
                moonIcon.classList.remove('text-white');
                moonIcon.classList.add('text-gray-800');
            } else {
                moonIcon.classList.remove('text-gray-800');
                moonIcon.classList.add('text-white');
            }
        }
        updateIcon();

        themeToggle.addEventListener('click', function (e) {
            e.preventDefault();
            document.documentElement.classList.toggle('dark');
            updateIcon();
        });

        // Load Lucide Icons
        lucide.createIcons();

        // Counter Animation
        document.querySelectorAll('.counter').forEach(counter => {
            const update = () => {
                const target = +counter.getAttribute('data-count');
                const current = +counter.innerText.replace(/\D/g, '');
                const increment = Math.ceil(target / 100);
                if (current < target) {
                    counter.innerText = current + increment;
                    setTimeout(update, 15);
                } else {
                    counter.innerText = target;
                }
            }
            update();
        });

        // Chart.js for Orders
        const ctx = document.getElementById('ordersChart').getContext('2d');
        const ordersChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Categories', 'Foods', 'Orders', 'Revenue'],
                datasets: [{
                    label: 'System Stats',
                    data: [<?php echo $count; ?>, <?php echo $count2; ?>, <?php echo $count3; ?>, <?php echo $total_revenue ? $total_revenue : 0; ?>],
                    backgroundColor: ['#facc15', '#f87171', '#60a5fa', '#4ade80'],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: {
                            color: document.documentElement.classList.contains('dark') ? '#000' : '#fff'
                        }
                    }
                },
                scales: {
                    y: {
                        ticks: {
                            color: document.documentElement.classList.contains('dark') ? '#000' : '#fff'
                        }
                    },
                    x: {
                        ticks: {
                            color: document.documentElement.classList.contains('dark') ? '#000' : '#fff'
                        }
                    }
                }
            }
        });
    </script>

</body>

</html>