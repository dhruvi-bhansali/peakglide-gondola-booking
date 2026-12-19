<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pr";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch enquiries with optional date filters
function getEnquiries($conn, $start_date = null, $end_date = null) {
    $sql = "SELECT id, name, email, subject, message, submitted_at FROM enquiry";
    $conditions = [];

    if ($start_date) {
        $conditions[] = "submitted_at >= '$start_date'";
    }
    if ($end_date) {
        $conditions[] = "submitted_at <= '$end_date'";
    }
    if (!empty($conditions)) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }
    $sql .= " ORDER BY submitted_at DESC";

    $result = $conn->query($sql);
    $enquiries = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $enquiries[] = $row;
        }
    }
    return $enquiries;
}

// Handle date filter input
$start_date = $_GET['start_date'] ?? null;
$end_date = $_GET['end_date'] ?? null;
$enquiries = getEnquiries($conn, $start_date, $end_date);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enquiry Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
        }
        .container {
            max-width: 1100px;
            margin: auto;
            background-color: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }
        .filter-form {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .filter-form label {
            font-weight: 500;
            color: #555;
        }
        .filter-form input[type="date"] {
            padding: 7px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .filter-form button {
            padding: 8px 16px;
            border: none;
            background-color: #3498db;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        .filter-form button:hover {
            background-color: #2980b9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #ddd;
            vertical-align: top;
        }
        th {
            background-color: #f0f0f0;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .no-results {
            text-align: center;
            color: #888;
            font-style: italic;
            padding: 20px 0;
        }
        @media (max-width: 768px) {
            .filter-form {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Enquiry Management</h1>

        <form method="get" class="filter-form">
            <label for="start_date">From:</label>
            <input type="date" id="start_date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>">

            <label for="end_date">To:</label>
            <input type="date" id="end_date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>">

            <button type="submit">Filter</button>
        </form>

        <?php if (empty($enquiries)) : ?>
            <div class="no-results">No enquiries found.</div>
        <?php else : ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Submitted At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($enquiries as $enquiry) : ?>
                    <tr>
                        <td><?php echo $enquiry['id']; ?></td>
                        <td><?php echo htmlspecialchars($enquiry['name']); ?></td>
                        <td><?php echo htmlspecialchars($enquiry['email']); ?></td>
                        <td><?php echo htmlspecialchars($enquiry['subject']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($enquiry['message'])); ?></td>
                        <td><?php echo $enquiry['submitted_at']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</body>
</html>
