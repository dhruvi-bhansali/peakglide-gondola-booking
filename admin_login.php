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

function redirectTo($page) {
    header("Location: " . $page);
    exit();
}

function displayMessage($message) {
    echo "<script>alert('" . $message . "');</script>";
}

if (isset($_SESSION['admin_username'])) {
    redirectTo("admin_login.php"); // Redirect to dashboard if already logged in
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $admin_username = $_POST['admin_username'];
    $admin_password = $_POST['admin_password'];

    $stmt = $conn->prepare("SELECT admin_id, admin_username FROM admins WHERE admin_username = ? AND admin_password = ?");
    $stmt->bind_param("ss", $admin_username, $admin_password);
    $stmt->execute();
    $stmt->bind_result($admin_id, $db_admin_username);
    $stmt->fetch();
    $stmt->close();

    if ($db_admin_username) {
        $_SESSION['admin_username'] = $admin_username;
        $_SESSION['admin_id'] = $admin_id;
        redirectTo("admin_dashboard.php"); //successful login, redirect to admin dashboard
    } else {
        displayMessage("Invalid username or password");
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PeakGlide Website || Admin Login</title>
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
        .container {
            margin: 0 15px;
        }
        .form-box {
            width: 100%;
            max-width: 420px;
            padding: 25px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            display: none;
        }
        .form-box.active {
            display: block;
        }
        h2 {
            font-size: 32px;
            text-align: center;
            margin-bottom: 18px;
        }
        input {
            width: 100%;
            padding: 12px;
            background: #eee;
            border-radius: 6px;
            border: none;
            outline: none;
            font-size: 16px;
            color: #333;
            margin-bottom: 18px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #7494ec;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            color: #fff;
            font-weight: 500;
            margin-bottom: 18px;
            transition: 0.3s;
        }
        button:hover {
            background: #6884d3;
        }
        p {
            font-size: 14.5px;
            text-align: center;
            margin-bottom: 10px;
            color: rgb(67, 67, 67);
        }
        p a {
            color: #7494ec;
            text-decoration: none;
        }
        p a:hover {
            text-decoration: underline;
        }
        .form-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: calc(100vh - 100px); 
            padding: 20px;
        }
        .header{
            min-height: 100vh;
            width: 100%;
            background-image: linear-gradient(
            rgba(4, 9, 30, 0.7),
            rgba(4, 9, 30, 0.7)
            ),url("cablefifteen.avif");
            background-position: center;
            background-size: cover;
            position: relative;
        }
    </style>
</head>
<body>
    <section class="header">
            <nav>
                <div class="logo">
                    <a href="PeakGlide.php">
                        <img src="cabletwo.png" height="60" width="60">

                        <span class="logo-text">Peak<span class="logo-g">G</span>lide</span>
                    </a>
                </div>
                <div class="nav-links" id="navlinks">
                    <i class="fas fa-times " onclick="hidemenu()"></i>
                    <ul>
                        <li><a href="PeakGlide.php">HOME</a></li>
                        <li><a href="admin_login.php">ADMIN LOGIN</a></li>
                        <!--<li><a href="about.php">ABOUT</a></li>
                        <li><a href="contact.php">CONTACT</a></li>
                        <li><a href="booktickets.php">BOOK NOW</a></li>
                        <li><a href="alen_login.php">CUSTOMER LOGIN</a></li>-->
                    </ul>
                </div>
                <i class="fas fa-bars" onclick="showmenu()"></i>
            </nav>

            <div class="form-wrapper">
        <div class="form-box active" id="login-form">
            <form method="post">
                <h2>Admin Login</h2>
                <input type="text" id="admin_username" name="admin_username" placeholder="Enter your username" required>
                <input type="password" id="admin_password" name="admin_password" placeholder="Enter your password" required>
                <button type="submit" name="login">Login</button>
            </form>
        </div>

    </section>
   
<script>
            var navlinks=document.getElementById("navlinks");
            function showmenu()
            {
                navlinks.style.right="0";   
            }
            function hidemenu()
            {
                navlinks.style.right="-200px";
            }

            const layers = document.querySelectorAll('.layer');
            layers.forEach(layer => {
            layer.addEventListener('click', () => {
            layer.classList.toggle('active');
            });
            });

        </script>

</body>
</html>

