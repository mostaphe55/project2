<?php include('partials/sidebar.php'); ?>

<div class="min-h-screen p-6 md:ml-64 bg-gradient-to-r from-cyan-600 to-blue-700 transition-colors duration-500">

  <!-- Header Section -->
  <div class="max-w-6xl mx-auto mb-12">
    <h1 class="text-6xl font-extrabold text-white tracking-tight font-mono drop-shadow-lg">
      Manage <span class="text-yellow-400">Orders</span>
    </h1>
    <p class="mt-3 text-yellow-300 text-lg italic">customer Order.</p>
  </div>

  <!-- Session Messages -->
  <?php if (isset($_SESSION['update']) || isset($_SESSION['delete'])): ?>
    <div
      class="max-w-6xl mx-auto mb-8 px-6 py-4 rounded shadow-lg text-center text-green-200 bg-green-600 font-semibold animate-fadeIn">
      <?php
      if (isset($_SESSION['update'])) {
        echo $_SESSION['update'];
        unset($_SESSION['update']);
      }
      if (isset($_SESSION['delete'])) {
        echo $_SESSION['delete'];
        unset($_SESSION['delete']);
      }
      ?>
    </div>
  <?php endif; ?>

  <!-- Orders Table -->
  <div class="max-w-6xl mx-auto overflow-x-auto rounded-lg shadow-lg border border-gray-300 bg-white">
    <table class="min-w-full table-auto border-collapse border border-gray-300">
      <thead class="bg-gradient-to-r from-blue-400 to-blue-600 text-white sticky top-0 z-10">
        <tr>
          <?php
          $headers = [
            'S.N',
            'Food',
            'Price',
            'Quantity',
            'Total',
            'Order Date',
            'Status',
            'Customer Name',
            'Contact',
            'Email',
            'Address',
            'Action'
          ];
          foreach ($headers as $header) {
            echo "<th class='border border-blue-700 px-4 sm:px-6 py-3 font-semibold text-xs sm:text-sm whitespace-nowrap'>$header</th>";
          }
          ?>
        </tr>
      </thead>
      <tbody class="text-gray-800 text-xs sm:text-sm">
        <?php
        $sql = "SELECT * FROM tbl_order ORDER BY id DESC";
        $res = mysqli_query($conn, $sql);
        $count = mysqli_num_rows($res);

        $sn = 1;

        if ($count > 0) {
          while ($row = mysqli_fetch_assoc($res)) {
            $id = $row['id'];
            $food = htmlspecialchars($row['food']);
            $price = number_format($row['price'], 2);
            $qty = intval($row['qty']);
            $total = number_format($row['total'], 2);
            $order_date = htmlspecialchars($row['order_date']);
            $status = htmlspecialchars($row['status']);
            $customer_name = htmlspecialchars($row['customer_name']);
            $customer_contact = htmlspecialchars($row['customer_contact']);
            $customer_email = htmlspecialchars($row['customer_email']);
            $customer_address = htmlspecialchars($row['customer_address']);

            // Status badge colors
            $statusColors = [
              "Ordered" => "bg-blue-200 text-blue-800",
              "On Delivery" => "bg-yellow-200 text-yellow-800",
              "Delivered" => "bg-green-200 text-green-800",
              "Cancelled" => "bg-red-200 text-red-800",
            ];
            $statusClass = $statusColors[$status] ?? "bg-gray-200 text-gray-800";

            echo "<tr class='hover:bg-gray-100 dark:hover:bg-gray-700 transition duration-200'>";
            echo "<td class='border border-gray-300 px-3 py-2 text-center whitespace-nowrap'>$sn</td>";
            echo "<td class='border border-gray-300 px-3 py-2 whitespace-nowrap'>$food</td>";
            echo "<td class='border border-gray-300 px-3 py-2 text-right whitespace-nowrap'>$$price</td>";
            echo "<td class='border border-gray-300 px-3 py-2 text-center whitespace-nowrap'>$qty</td>";
            echo "<td class='border border-gray-300 px-3 py-2 text-right whitespace-nowrap'>$$total</td>";
            echo "<td class='border border-gray-300 px-3 py-2 whitespace-nowrap'>$order_date</td>";
            echo "<td class='border border-gray-300 px-3 py-2 text-center whitespace-nowrap'>
                    <span class='inline-block px-3 py-1 rounded-full text-xs font-semibold $statusClass'>$status</span>
                  </td>";
            echo "<td class='border border-gray-300 px-3 py-2 whitespace-nowrap'>$customer_name</td>";
            echo "<td class='border border-gray-300 px-3 py-2 whitespace-nowrap'>$customer_contact</td>";
            echo "<td class='border border-gray-300 px-3 py-2 whitespace-nowrap'>$customer_email</td>";
            echo "<td class='border border-gray-300 px-3 py-2 max-w-xs break-words'>$customer_address</td>";
            echo "<td class='border border-gray-300 px-3 py-2 whitespace-nowrap flex flex-col sm:flex-row gap-2 justify-center'>";
            echo "<a href='" . SITEURL . "admin/update-order.php?id=$id' class='bg-green-500 hover:bg-green-700 text-white rounded px-4 py-2 text-xs sm:text-sm font-semibold transition'>Update</a>";
            echo "<a href='" . SITEURL . "admin/delete-order.php?id=$id' class='bg-red-500 hover:bg-red-700 text-white rounded px-4 py-2 text-xs sm:text-sm font-semibold transition'>Delete</a>";
            echo "</td>";
            echo "</tr>";

            $sn++;
          }
        } else {
          echo "<tr><td colspan='12' class='text-center py-8 text-red-600 font-bold text-lg'>No Orders Found</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>

</div>

<?php include('partials/footer.php'); ?>