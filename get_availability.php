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

header('Content-Type: application/json');

if (isset($_GET['date'])) {
    $date = $_GET['date'];
    
    $slots = [
        '6:00 AM - 7:00 AM',
        '7:00 AM - 8:00 AM',
        '8:00 AM - 9:00 AM'
    ];
    
    $availability = [];
    
    foreach ($slots as $slot) {
        $stmt = $conn->prepare("SELECT SUM(ticket_count) FROM bookings WHERE date = ? AND time_slot = ?");
        $stmt->bind_param("ss", $date, $slot);
        $stmt->execute();
        $stmt->bind_result($booked_tickets);
        $stmt->fetch();
        $stmt->close();
        
        $availability[$slot] = $booked_tickets ?: 0;
    }
    
    echo json_encode($availability);
}

$conn->close();
?>