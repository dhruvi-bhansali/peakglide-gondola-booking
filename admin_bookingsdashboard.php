<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pr";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to fetch bookings
function getBookings($conn, $date = null, $time_slot = null, $sort = null) {
    $sql = "SELECT id, name, email, phone, date, time_slot, ticket_count, paid FROM bookings";
    $conditions = [];
    if ($date && $date != 'all') { // Exclude 'all' from the condition
        $conditions[] = "date = '$date'";
    }
    if ($time_slot) {
        $conditions[] = "time_slot = '$time_slot'";
    }
    if (!empty($conditions)) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }
    if ($sort) {
        $sql .= " ORDER BY date " . ($sort == 'asc' ? 'ASC' : 'DESC');
    }
    $result = $conn->query($sql);
    $bookings = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $bookings[] = $row;
        }
    }
    return $bookings;
}

// Function to update booking status
function updateBookingStatus($conn, $id, $paid) {
    $sql = "UPDATE bookings SET paid = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $paid, $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return "Error updating record: " . $stmt->error;
    }
}

// Function to cancel booking
function cancelBooking($conn, $id) {
    $sql = "DELETE FROM bookings WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return "Error cancelling booking: " . $stmt->error;
    }
}

// Handle form submission for status update/cancel/filter
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['update_status'])) {
        $id = $_POST['id'];
        $paid = $_POST['paid'];
        $updateResult = updateBookingStatus($conn, $id, $paid);
        if ($updateResult === true) {
            echo "<script>alert('Booking status updated successfully!');</script>";
        } else {
            echo "<script>alert('" . $updateResult . "');</script>";
        }
    } elseif (isset($_POST['cancel_booking'])) {
        $id = $_POST['id'];
        $cancelResult = cancelBooking($conn, $id);
        if ($cancelResult === true) {
            echo "<script>alert('Booking cancelled successfully!');</script>";
        } else {
            echo "<script>alert('" . $cancelResult . "');</script>";
        }
    }
    //refresh
    echo "<script>window.location.href='admin_bookingsdashboard.php';</script>";
}

// Handle sorting and filtering
$sort = $_GET['sort'] ?? 'asc'; // Default sort order
$filter_date = $_GET['filter_date'] ?? null;
$filter_time_slot = $_GET['filter_time_slot'] ?? null;

$bookings = getBookings($conn, $filter_date, $filter_time_slot, $sort);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f4f8;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        th {
            background-color: #f0f0f0;
            color: #2c3e50;
            font-weight: 500;
        }
        td {
            color: #34495e;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .status {
            font-weight: bold;
            color: #2ecc71;
        }
        .status.unpaid {
            color: #e74c3c;
        }
        form {
            margin-top: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        select {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }
        button {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            background-color: #3498db;
            color: white;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #217dbb;
        }
        .btn-primary {
            background-color: #3498db;
        }
        .btn-primary:hover {
            background-color: #217dbb;
        }
        .btn-danger {
            background-color: #e74c3c;
        }
        .btn-danger:hover {
            background-color: #c0392b;
        }
        .sortable-header {
            cursor: pointer;
            color: #3498db;
            text-decoration: underline;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .sortable-header:hover {
            color: #217dbb;
        }
        .sort-icon {
            width: 10px;
            height: 10px;
        }
        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
            align-items: center;
        }
        .filter-form label {
            margin-bottom: 0;
            font-weight: 500;
            color: #555;
        }

        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            table {
                display: block;
                overflow-x: auto;
            }
            .filter-form {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bookings Management</h1>

        <form method="get" class="filter-form">
            <label for="filter_date">Filter by Date:</label>
            <input type="date" id="filter_date" name="filter_date" value="<?php echo $filter_date; ?>">

            <label for="filter_time_slot">Filter by Time Slot:</label>
            <select id="filter_time_slot" name="filter_time_slot">
                <option value="">All Time Slots</option>
                <option value="6:00 AM - 7:00 AM" <?php echo $filter_time_slot == '6:00 AM - 7:00 AM' ? 'selected' : ''; ?>>6:00 AM - 7:00 AM</option>
                <option value="7:00 AM - 8:00 AM" <?php echo $filter_time_slot == '7:00 AM - 8:00 AM' ? 'selected' : ''; ?>>7:00 AM - 8:00 AM</option>
                <option value="8:00 AM - 9:00 AM" <?php echo $filter_time_slot == '8:00 AM - 9:00 AM' ? 'selected' : ''; ?>>8:00 AM - 9:00 AM</option>
            </select>

            <input type="hidden" name="sort" value="<?php echo $sort; ?>"> <button type="submit" class="btn btn-primary">Filter</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>
                        <a href="?sort=<?php echo $sort == 'asc' ? 'desc' : 'asc'; ?>&filter_date=<?php echo $filter_date; ?>&filter_time_slot=<?php echo $filter_time_slot; ?>" class="sortable-header">
                            Date
                            <?php if ($sort == 'asc') : ?>
                                <i class="fas fa-sort-up"></i>
                            <?php else : ?>
                                <i class="fas fa-sort-down"></i>
                            <?php endif; ?>
                        </a>
                    </th>
                    <th>Time Slot</th>
                    <th>Tickets</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)) : ?>
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 20px; color: #888;">
                            No records found.
                        </td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($bookings as $booking) : ?>
                        <tr>
                            <td><?php echo $booking['id']; ?></td>
                            <td><?php echo htmlspecialchars($booking['name']); ?></td>
                            <td><?php echo htmlspecialchars($booking['email']); ?></td>
                            <td><?php echo htmlspecialchars($booking['phone']); ?></td>
                            <td><?php echo $booking['date']; ?></td>
                            <td><?php echo htmlspecialchars($booking['time_slot']); ?></td>
                            <td><?php echo $booking['ticket_count']; ?></td>
                            <td class="status <?php echo $booking['paid'] ? '' : 'unpaid'; ?>">
                                <?php echo $booking['paid'] ? 'Paid' : 'Unpaid'; ?>
                            </td>
                            <td>
                                <form method="post">
                                    <input type="hidden" name="id" value="<?php echo $booking['id']; ?>">
                                    <select name="paid">
                                        <option value="0" <?php echo $booking['paid'] == 0 ? 'selected' : ''; ?>>Unpaid</option>
                                        <option value="1" <?php echo $booking['paid'] == 1 ? 'selected' : ''; ?>>Paid</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn btn-primary">Update</button>
                                    <button type="submit" name="cancel_booking" class="btn btn-danger">Cancel</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>

        </table>
    </div>
    <script>
        document.querySelectorAll('.sortable-header').forEach(header => {
            header.addEventListener('click', () => {
                const urlParams = new URLSearchParams(window.location.search);
                const currentSort = urlParams.get('sort') || 'asc';
                const newSort = currentSort === 'asc' ? 'desc' : 'asc';
                urlParams.set('sort', newSort);
                window.location.search = urlParams.toString();
            });
        });
    </script>
</body>
</html>