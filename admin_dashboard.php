<?php
// DB connection
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'pr';
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Add Admin
$admin_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_admin'])) {
    $username = $conn->real_escape_string($_POST['admin_username']);
    $password = $conn->real_escape_string($_POST['admin_password']); // Removed password_hash

    $check = $conn->query("SELECT * FROM admins WHERE admin_username = '$username'");
    if ($check->num_rows > 0) {
        $admin_msg = 'Username already exists!';
    } else {
        $conn->query("INSERT INTO admins (admin_username, admin_password) VALUES ('$username', '$password')");
        $admin_msg = 'Admin added successfully.';
    }
}

// Recent bookings (limit 3)
$recent_result = $conn->query("SELECT * FROM bookings ORDER BY date DESC LIMIT 3");

// Booking counts by month for stats
$monthly_data = [];
$stats_result = $conn->query("SELECT MONTH(date) AS month, COUNT(*) AS total FROM bookings GROUP BY MONTH(date)");
while ($row = $stats_result->fetch_assoc()) {
    $monthly_data[(int)$row['month']] = (int)$row['total'];
}
$labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
$chart_data = [];
foreach (range(1, 12) as $m) {
    $chart_data[] = $monthly_data[$m] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">
  <div class="flex min-h-screen">
    <aside class="w-64 bg-white p-4 shadow">
      <h2 class="text-xl font-bold mb-6">Admin Panel</h2>
      <nav class="space-y-4">
        <a href="#dashboard" class="text-blue-600 font-semibold block">Dashboard</a>
        <a href="#addadmin" class="block">Add Admin</a>
        <a href="admin_bookingsdashboard.php" class="block">Bookings</a>
        <a href="enquiries.php" class="block">Enquiry</a>
      </nav>
    </aside>

    <main class="flex-1 p-8 overflow-auto">
      <h1 class="text-3xl font-bold mb-6">Dashboard</h1>

      <div class="bg-white p-6 rounded shadow mb-6">
        <h2 class="text-xl font-semibold mb-4">Monthly Booking Stats</h2>
        <canvas id="bookingChart" height="100"></canvas>
      </div>

    <div class="bg-white p-6 rounded shadow mb-6">
    <h2 class="text-xl font-semibold mb-4">Recent Bookings (Last 3)</h2>
    
    <table class="w-full">
        <thead>
            <tr class="text-left">
                <th class="py-2 px-4">Name</th>
                <th class="py-2 px-4">Email</th>
                <th class="py-2 px-4">Date</th>
                <th class="py-2 px-4">Time Slot</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            <?php while ($row = $recent_result->fetch_assoc()): ?>
                <tr>
                    <td class="py-2 px-4"><?php echo htmlspecialchars($row['name']); ?></td>
                    <td class="py-2 px-4"><?php echo htmlspecialchars($row['email']); ?></td>
                    <td class="py-2 px-4"><?php echo htmlspecialchars($row['date']); ?></td>
                    <td class="py-2 px-4"><?php echo htmlspecialchars($row['time_slot']); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

      <div id="addadmin" class="bg-white p-6 rounded shadow mb-6 max-w-md">
        <h2 class="text-xl font-semibold mb-4">Add New Admin</h2>
        <?php if ($admin_msg): ?>
          <p class="mb-4 text-sm text-<?php echo str_contains($admin_msg, 'success') ? 'green' : 'red'; ?>-600"><?php echo $admin_msg; ?></p>
        <?php endif; ?>
        <form method="POST">
          <input type="hidden" name="new_admin" value="1" />
          <div class="mb-4">
            <label class="block mb-1 font-medium">Username</label>
            <input type="text" name="admin_username" required class="w-full px-3 py-2 border rounded" />
          </div>
          <div class="mb-4">
            <label class="block mb-1 font-medium">Password</label>
            <input type="password" name="admin_password" required class="w-full px-3 py-2 border rounded" />
          </div>
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Add Admin</button>
        </form>
      </div>
    </main>
  </div>

  <script>
    const ctx = document.getElementById('bookingChart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
          label: 'Bookings',
          data: <?php echo json_encode($chart_data); ?>,
          backgroundColor: 'rgba(59, 130, 246, 0.6)',
          borderRadius: 6
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true,
            ticks: { stepSize: 1 }
          }
        }
      }
    });
  </script>
</body>
</html>
<?php $conn->close(); ?>
