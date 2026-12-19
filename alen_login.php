<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pr";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

function isLoggedIn() {
    return isset($_SESSION['username']);
}

function redirectTo($page) {
    header("Location: " . $page);
    exit();
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Initialize error variables
$login_error = "";
$register_error = "";
$register_success = "";
$show_register = false; // New variable to control form display

if (isset($_POST['login'])) {
    $email = $_POST['login_email'];
    $password = $_POST['login_password'];
    $stmt = $conn->prepare("SELECT username, password, email FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($username, $db_password, $db_email);
        $stmt->fetch();
        if ($password === $db_password) {
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $db_email;
            redirectTo("afterlogin.php");
        } else {
            $login_error = "Incorrect password.";
        }
    } else {
        $login_error = "Account does not exist.";
    }
    $stmt->close();
}

if (isset($_POST['create_account'])) {
    $name = $_POST['reg_name'];
    $email = $_POST['reg_email'];
    $password = $_POST['reg_password'];
    $confirm_password = $_POST['reg_confirm_password'];

    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $register_error = "All fields are required.";
        $show_register = true;
    } elseif (!validateEmail($email)) {
        $register_error = "Invalid email format.";
        $show_register = true;
    } elseif ($password !== $confirm_password) {
        $register_error = "Passwords do not match.";
        $show_register = true;
    } else {
        $stmt = $conn->prepare("SELECT username FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $register_error = "Email already exists.";
            $show_register = true;
        } else {
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $password);
            if ($stmt->execute()) {
                $register_success = "Account created successfully! You can now log in.";
                $show_register = false; // Show login form after success
            } else {
                $register_error = "Account creation error: " . $stmt->error;
                $show_register = true;
            }
        }
        $stmt->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PeakGlide || Customer Login</title>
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
        /* Error message styling */
        .error-message {
            color: #dc3545;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 10px 15px;
            border-radius: 5px;
            margin: -10px 0 15px 0;
            text-align: center;
            font-size: 14px;
        }
        .success-message {
            color: #28a745;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            padding: 10px 15px;
            border-radius: 5px;
            margin: -10px 0 15px 0;
            text-align: center;
            font-size: 14px;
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
                        <li><a href="alen_login.php">LOGIN</a></li>
                    </ul>
                </div>
                <i class="fas fa-bars" onclick="showmenu()"></i>
            </nav>

            <div class="form-wrapper">
                <div class="form-box <?php echo $show_register ? '' : 'active'; ?>" id="login-form">
                    <form method="post">
                        <h2>Login</h2>
                        <?php if ($login_error): ?>
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i> <?php echo $login_error; ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($register_success): ?>
                            <div class="success-message">
                                <i class="fas fa-check-circle"></i> <?php echo $register_success; ?>
                            </div>
                        <?php endif; ?>
                        <input type="email" name="login_email" placeholder="Email" required>
                        <input type="password" name="login_password" placeholder="Password" required>
                        <button type="submit" name="login">Login</button>
                        <p>Don't have an account? <a href="#" onclick="showForm('register-form')">Register</a></p>
                    </form>
                </div>

                <div class="form-box <?php echo $show_register ? 'active' : ''; ?>" id="register-form">
                    <form method="post">
                        <h2>Register</h2>
                        <?php if ($register_error): ?>
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i> <?php echo $register_error; ?>
                            </div>
                        <?php endif; ?>
                        <input type="text" name="reg_name" placeholder="Name" required>
                        <input type="email" name="reg_email" placeholder="Email" required>
                        <input type="password" name="reg_password" placeholder="Password" required>
                        <input type="password" name="reg_confirm_password" placeholder="Confirm Password" required>
                        <button type="submit" name="create_account">Register</button>
                        <p>Already have an account? <a href="#" onclick="showForm('login-form')">Login</a></p>
                    </form>
                </div>
            </div>
    </section>
   
    <script>
        function showForm(formId) {
            document.getElementById('login-form').classList.remove('active');
            document.getElementById('register-form').classList.remove('active');
            document.getElementById(formId).classList.add('active');
        }
        
        // Set initial form state based on PHP variable
        document.addEventListener('DOMContentLoaded', function() {
            <?php if ($show_register): ?>
                showForm('register-form');
            <?php endif; ?>
        });
    </script>

    <script>
        var navlinks=document.getElementById("navlinks");
        function showmenu() {
            navlinks.style.right="0";   
        }
        function hidemenu() {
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