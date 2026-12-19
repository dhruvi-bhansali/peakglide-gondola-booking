<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pr";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Check if user is logged in (using your existing session check)
if (!isset($_SESSION['username'])) {
    header("Location: alen_login.php");
    exit();
}

// Get the user's email from session or login data
$user_email = $_SESSION['email'] ?? ''; // Make sure to store email in session during login

// Fetch booking history based on email
$stmt = $conn->prepare("SELECT * FROM bookings WHERE email = ? ORDER BY date DESC, time_slot DESC");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
$bookings = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PeakGlide || Booking History</title>
    <link rel="stylesheet" href="PeakGlide.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;600;700&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            display: flex;
            justify-content: center;
            min-height: 100vh;
            background-image: linear-gradient(rgba(4, 9, 30, 0.7), rgba(4, 9, 30, 0.7)), url("cableone.webp");
            background-size: cover;
            color: #333;
            margin: 0;
        }
        .header {
            width: 100%;
        }
        .history-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .history-title {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }
        .booking-card {
            background: #f9f9f9;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #7494ec;
        }
        .booking-card h3 {
            color: #2c3e50;
            margin-top: 0;
        }
        .booking-detail {
            margin: 8px 0;
            color: #555;
        }
        .empty-history {
            text-align: center;
            padding: 40px;
        }
        .empty-history p {
            font-size: 18px;
            margin-bottom: 20px;
        }
        .book-now-btn {
            background: #7494ec;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }
        .book-now-btn:hover {
            background: #6884d3;
        }
        .status-confirmed {
            color: #28a745;
            font-weight: bold;
        }
        .status-pending {
            color: #ffc107;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <section class="header">
        <nav>
            <div class="logo">
                <a href="afterlogin.php">
                    <img src="cabletwo.png" height="60" width="60">
                    <span class="logo-text">Peak<span class="logo-g">G</span>lide</span>
                </a>
            </div>
            <div class="nav-links" id="navlinks">
                <i class="fas fa-times" onclick="hidemenu()"></i>
                <ul>
                    <li><a href="afterlogin.php">HOME</a></li>
                    <!--<li><a href="about.php">ABOUT</a></li>
                    <li><a href="contact.php">CONTACT</a></li>-->
                    <li><a href="booktickets2.php">BOOK NOW</a></li>
                    <li><a href="booking_history.php">BOOKING HISTORY</a></li>
                    <li><a href="logout.php">LOGOUT</a></li>
                </ul>
            </div>
            <i class="fas fa-bars" onclick="showmenu()"></i>
        </nav>

        <div class="history-container">
            <h1 class="history-title">Your Booking History</h1>
            
            <?php if (empty($bookings)): ?>
                <div class="empty-history">
                    <p>You haven't made any bookings yet.</p>
                    <a href="booktickets2.php" class="book-now-btn">Book Your First Ride</a>
                </div>
            <?php else: ?>
                <?php foreach ($bookings as $booking): ?>
                    <div class="booking-card">
                        <h3>Booking #<?= htmlspecialchars($booking['id']) ?></h3>
                        <div class="booking-detail">
                            <strong>Date:</strong> <?= htmlspecialchars($booking['date']) ?>
                        </div>
                        <div class="booking-detail">
                            <strong>Time Slot:</strong> <?= htmlspecialchars($booking['time_slot']) ?>
                        </div>
                        <div class="booking-detail">
                            <strong>Tickets:</strong> <?= htmlspecialchars($booking['ticket_count']) ?>
                        </div>
                        <div class="booking-detail">
                            <strong>Status:</strong> 
                            <span class="<?= $booking['paid'] ? 'status-confirmed' : 'status-pending' ?>">
                                <?= $booking['paid'] ? 'Confirmed' : 'Pending Payment' ?>
                            </span>
                        </div>
                        <div class="booking-detail">
                            <strong>Total Paid:</strong> ₹<?= htmlspecialchars($booking['ticket_count'] * 400) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <script>
        var navlinks = document.getElementById("navlinks");
        function showmenu() {
            navlinks.style.right = "0";   
        }
        function hidemenu() {
            navlinks.style.right = "-200px";
        }
    </script>
</body>
</html>