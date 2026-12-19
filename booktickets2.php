<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pr";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function isLoggedIn() {
    return isset($_SESSION['username']);
}

function redirectTo($page) {
    header("Location: " . $page);
    exit();
}

function displayMessage($message) {
    echo "<script>alert('" . $message . "');</script>";
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

$total_price = 0;
$today = new DateTime();
$one_month_ahead = (new DateTime())->modify('+1 month');
$today_formatted = $today->format('Y-m-d');
$one_month_ahead_formatted = $one_month_ahead->format('Y-m-d');
$date_error = "";

// Booking handler
if ($_SERVER["REQUEST_METHOD"] === "POST" && !isset($_POST['create_account']) && !isset($_POST['login']) && !isset($_POST['confirm_payment'])) {
    $name = $_POST['reg_name'];
    $email = $_POST['reg_email'];
    $phone = $_POST['reg_phone'];
    $date_str = $_POST['date'];
    $time_slot = $_POST['time_slot'];
    $ticket_count = intval($_POST['ticket_count']);

    $selected_date = new DateTime($date_str);

    if ($selected_date < $today) {
        $date_error = "You cannot book for a past date.";
    } elseif ($selected_date > $one_month_ahead) {
        $date_error = "Bookings can only be made up to one month in advance.";
    } else {
        // Count tickets already booked
        $stmt = $conn->prepare("SELECT SUM(ticket_count) FROM bookings WHERE date = ? AND time_slot = ?");
        $stmt->bind_param("ss", $date_str, $time_slot);
        $stmt->execute();
        $stmt->bind_result($booked_tickets);
        $stmt->fetch();
        $stmt->close();

        $booked_tickets = $booked_tickets ?: 0;
        $remaining = 100 - $booked_tickets;

        if ($ticket_count > $remaining) {
            $date_error = "Only $remaining tickets left for this slot.";
        } else {
            $total_price = $ticket_count * 400;
            $_SESSION['booking_data'] = array(
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'date' => $date_str,
                'time_slot' => $time_slot,
                'ticket_count' => $ticket_count,
                'total_price' => $total_price
            );
            $_SESSION['show_bill'] = true;
        }
    }
}

// Payment confirmation handler
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['confirm_payment'])) {
    $booking_data = $_SESSION['booking_data'];
    $name = $booking_data['name'];
    $email = $booking_data['email'];
    $phone = $booking_data['phone'];
    $date = $booking_data['date'];
    $time_slot = $booking_data['time_slot'];
    $ticket_count = $booking_data['ticket_count'];
    $total_price = $booking_data['total_price'];

    $stmt = $conn->prepare("INSERT INTO bookings (name, email, phone, date, time_slot, ticket_count,paid) VALUES (?, ?, ?, ?, ?, ?,1)");
    $stmt->bind_param("sssssi", $name, $email, $phone, $date, $time_slot, $ticket_count);
    if ($stmt->execute()) {
        unset($_SESSION['booking_data']);
        unset($_SESSION['show_bill']);
        echo "<script>window.location.href='booking_success2.php';</script>";
        exit();
    } else {
        displayMessage("Booking error: " . $stmt->error);
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PeakGlide || Book Now</title>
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
        align-items: center;
        min-height: 100vh;
        background-image: linear-gradient(rgba(4, 9, 30, 0.7), rgba(4, 9, 30, 0.7)), url("cableone.webp");
        background-size: cover;
        color: #333;
        margin: 0;
    }
    .form-box {
        width: 100%;
        max-width: 600px;
        padding: 30px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        margin: 0 auto;
        margin-top: 20px;
    }
    h2 {
        font-size: 32px;
        text-align: center;
        margin-bottom: 30px;
        color: #2c3e50;
    }
    .form-row {
        display: flex;
        flex-wrap: wrap;
        margin: 0 -10px;
    }
    .form-group {
        flex: 0 0 50%;
        padding: 0 10px;
        margin-bottom: 20px;
    }
    .form-group.full-width {
        flex: 0 0 100%;
    }
    label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color:rgb(248, 250, 252);
        font-size: 15px;
    }
    input, select {
        width: 100%;
        padding: 14px 16px;
        background: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #e0e3e7;
        outline: none;
        font-size: 16px;
        color: #333;
        transition: all 0.3s;
    }
    input:focus, select:focus {
        border-color: #7494ec;
        box-shadow: 0 0 0 3px rgba(116, 148, 236, 0.2);
        background: #fff;
    }
    button {
        width: 60%;
        padding: 16px;
        background: #7494ec;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-size: 17px;
        color: #fff;
        font-weight: 600;
        margin: 25px auto;
        display: block;
        transition: 0.3s;
    }
    button:hover {
        background: #6884d3;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .header {
        min-height: 100vh;
        width: 100%;
        background-image: url("cablesixteen.jpg");
        background-position: center;
        background-size: cover;
        position: relative;
    }
    .bill-box {
        background-color: #f8f9fa;
        padding: 25px;
        margin-top: 30px;
        border-radius: 10px;
        border: 1px solid #e0e3e7;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .bill-box h3 {
        margin-bottom: 20px;
        color: #2c3e50;
        text-align: center;
        font-size: 24px;
    }
    .bill-box p {
        margin-bottom: 10px;
        color: #555;
        font-size: 16px;
    }
    .bill-box button {
        background: #28a745;
        margin-top: 20px;
        width: 100%;
    }
    .bill-box button:hover {
        background: #218838;
    }
    select {
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 16px center;
        background-size: 16px;
        padding-right: 40px;
    }
    .error-message {
        color: #dc3545;
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        padding: 10px 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        text-align: center;
        font-size: 14px;
    }
    .availability-info {
        font-size: 12px;
        color: rgb(248, 250, 252);
        margin-top: 5px;
    }
    @media (max-width: 600px) {
        .form-group {
            flex: 0 0 100%;
        }
        button {
            width: 100%;
        }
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
                    <li><a href="booktickets2.php">BOOK NOW</a></li>
                    <li><a href="logout.php">LOGOUT</a></li>
                </ul>
            </div>
            <i class="fas fa-bars" onclick="showmenu()"></i>
        </nav>
        <div class="form-box active">
            <form method="post">
                <h2>Gondola Ride Booking</h2>
                
                <?php if ($date_error): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $date_error; ?>
                    </div>
                <?php endif; ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <input type="text" id="reg_name" name="reg_name" placeholder="Full Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" id="reg_email" name="reg_email" placeholder="Email" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <input type="tel" id="reg_phone" name="reg_phone" placeholder="Phone Number" required pattern="[0-9]{10}">
                    </div>
                    <div class="form-group">
                        <input type="number" id="ticket_count" name="ticket_count" placeholder="Number of Tickets" min="1" max="10" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="date">Select Date</label>
                        <input type="date" id="date" name="date" required min="<?php echo $today_formatted; ?>" max="<?php echo $one_month_ahead_formatted; ?>">
                    </div>
                    <div class="form-group">
                        <label for="time-slot">Select Time Slot</label>
                        <select id="time-slot" name="time_slot" required>
                            <option value="" disabled selected>Choose a time slot</option>
                            <option value="6:00 AM - 7:00 AM">6:00 AM - 7:00 AM</option>
                            <option value="7:00 AM - 8:00 AM">7:00 AM - 8:00 AM</option>
                            <option value="8:00 AM - 9:00 AM">8:00 AM - 9:00 AM</option>
                        </select>
                        <div id="availability-info" class="availability-info">Select a date to see ticket availability</div>
                    </div>
                </div>
                
                <button type="submit">Book Now</button>
            </form>

            <?php if (isset($_SESSION['booking_data']) && isset($_SESSION['show_bill'])): ?>
                <div class="bill-box">
                    <center>
                        <p>Email: <?php echo htmlspecialchars($_SESSION['booking_data']['email']); ?></p>
                        <h3>Your Bill</h3>
                        <p>Time Slot: <?php echo htmlspecialchars($_SESSION['booking_data']['time_slot']); ?></p>
                        <p>Name: <?php echo htmlspecialchars($_SESSION['booking_data']['name']); ?></p>
                        <p>Total Price: ₹<?php echo htmlspecialchars($_SESSION['booking_data']['total_price']); ?></p>
                        <p>Date: <?php echo htmlspecialchars($_SESSION['booking_data']['date']); ?></p>
                        <p>Tickets: <?php echo htmlspecialchars($_SESSION['booking_data']['ticket_count']); ?></p>
                    </center>
                    <form method="post">
                        <input type="hidden" name="confirm_payment" value="1">
                        <button type="submit">Pay Now</button>
                    </form>
                </div>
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

        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.getElementById('date');
            const timeSlotSelect = document.getElementById('time-slot');
            const availabilityInfo = document.getElementById('availability-info');
            
            // Function to fetch and display available tickets
            function updateTimeSlotAvailability() {
                const selectedDate = dateInput.value;
                
                if (!selectedDate) {
                    availabilityInfo.textContent = "Select a date to see ticket availability";
                    return;
                }
                
                // Fetch data via AJAX
                fetch('get_availability.php?date=' + selectedDate)
                    .then(response => response.json())
                    .then(data => {
                        let infoText = "Available tickets: ";
                        const slots = [
                            '6:00 AM - 7:00 AM',
                            '7:00 AM - 8:00 AM',
                            '8:00 AM - 9:00 AM'
                        ];
                        
                        slots.forEach((slot, index) => {
                            const booked = data[slot] || 0;
                            const remaining = 100 - booked;
                            infoText += `${slot}: ${remaining} `;
                            if (index < slots.length - 1) infoText += "| ";
                        });
                        
                        availabilityInfo.textContent = infoText;
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        availabilityInfo.textContent = "Could not load availability data";
                    });
            }
            
            // Update when date changes
            dateInput.addEventListener('change', updateTimeSlotAvailability);
            
            // Also update when page loads if there's already a selected date
            if (dateInput.value) {
                updateTimeSlotAvailability();
            }
        });
    </script>
</body>
</html>