<?php
include('partials/Sidebar.php');
ob_start();
?>

<!-- Main content wrapper -->
<div class="min-h-screen bg-gradient-to-r from-indigo-700 via-purple-600 to-pink-500 font-sans
            md:ml-64 p-6 md:p-10">

    <div class="max-w-7xl mx-auto space-y-10">

        <!-- Header -->
        <div
            class="flex flex-col md:flex-row justify-between items-start md:items-center bg-white/10 backdrop-blur-md shadow-2xl rounded-3xl p-6 border border-white/20">
            <h1 class="text-4xl md:text-5xl font-extrabold text-white drop-shadow-xl animate-pulse mb-4 md:mb-0">
                🌟 VIP Admin Panel
            </h1>
            <a href="add-admin.php"
                class="inline-block py-2 px-4 md:py-3 md:px-6 bg-gradient-to-r from-green-400 to-blue-500 text-white text-lg font-semibold rounded-xl shadow-lg hover:from-green-500 hover:to-blue-600 transition duration-300">
                + Add Admin
            </a>
        </div>

        <!-- Session Messages -->
        <?php
        $session_keys = [
            'add' => 'bg-green-100 text-green-800',
            'delete' => 'bg-red-100 text-red-800',
            'update' => 'bg-blue-100 text-blue-800',
            'user-not-found' => 'bg-red-100 text-red-800',
            'pwd-not-match' => 'bg-yellow-100 text-yellow-800',
            'change-pwd' => 'bg-green-100 text-green-800'
        ];

        foreach ($session_keys as $key => $class) {
            if (isset($_SESSION[$key])) {
                echo "<div class='max-w-7xl mx-auto mb-6 px-6 py-4 rounded-xl font-semibold {$class}'>
                " . $_SESSION[$key] . "
              </div>";
                unset($_SESSION[$key]);
            }
        }
        ?>

        <!-- Admin Table -->
        <div class="overflow-x-auto rounded-2xl shadow-2xl">
            <table class="min-w-full text-white bg-white/10 backdrop-blur-lg rounded-xl border border-white/20
                    text-left text-sm md:text-base">
                <thead class="text-xs uppercase bg-white/20 text-white">
                    <tr>
                        <th class="px-4 md:px-6 py-3">#</th>
                        <th class="px-4 md:px-6 py-3">Full Name</th>
                        <th class="px-4 md:px-6 py-3">Username</th>
                        <th class="px-4 md:px-6 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM tbl_admin";
                    $res = mysqli_query($conn, $sql);

                    if ($res && mysqli_num_rows($res) > 0) {
                        $sn = 1;
                        while ($row = mysqli_fetch_assoc($res)) {
                            echo "<tr class='hover:bg-white/20 transition-all duration-300'>";
                            echo "<td class='px-4 md:px-6 py-4'>" . $sn++ . ".</td>";
                            echo "<td class='px-4 md:px-6 py-4'>" . htmlspecialchars($row['full_name']) . "</td>";
                            echo "<td class='px-4 md:px-6 py-4'>" . htmlspecialchars($row['username']) . "</td>";
                            echo "<td class='px-4 md:px-6 py-4 space-x-3'>";
                            echo "<a href='" . SITEURL . "admin/delete-admin.php?id=" . $row['id'] . "' 
                       class='px-4 py-2 bg-red-600 hover:bg-red-800 text-white rounded-lg transition duration-300 shadow-md'>
                      Delete
                    </a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='px-6 py-8 text-center text-xl font-medium text-white'>No Admins Found 😢</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?php
include('partials/footer.php');
ob_end_flush();
?>