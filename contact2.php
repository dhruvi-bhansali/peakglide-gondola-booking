<?php
$submitted = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = new mysqli("localhost", "root", "", "pr");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $name    = $conn->real_escape_string($_POST['name']);
    $email   = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO enquiry (name, email, subject, message) 
            VALUES ('$name', '$email', '$subject', '$message')";

    if ($conn->query($sql) === TRUE) {
        $submitted = true;
    }

    $conn->close();
}
?>

<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0 ">
        <title>PeakGlide || Contact</title>
        <link rel="stylesheet" href="PeakGlide.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    </head>
    <body>
        <section class="sub-header">
            <nav>
                <div class="logo">
                    <a href="afterlogin.php">
                        <img src="cabletwo.png" height="60" width="60">

                        <span class="logo-text">Peak<span class="logo-g">G</span>lide</span>
                    </a>
                </div>
                <div class="nav-links" id="navlinks">
                    <i class="fas fa-times " onclick="hidemenu()"></i>
                    <ul>
                        <li><a href="afterlogin.php">HOME</a></li>
                        <li><a href="about2.php">ABOUT</a></li>
                        <li><a href="contact2.php">CONTACT</a></li>
                        <li><a href="booktickets2.php">BOOK NOW</a></li>
                        <li><a href="logout.php">LOGOUT</a></li>
                        <!--<li><a href="alen_login.php">CUSTOMER LOGIN</a></li>
                        <li><a href="admin_login.php">ADMIN LOGIN</a></li>-->
                    </ul>
                </div>
                <i class="fas fa-bars" onclick="showmenu()"></i>
            </nav>
            <h1>Contact Us</h1>
        </section>

    <!------CONTACT US----->

    <section class="location">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3282.2083891766924!2d74.73663300000003!3d34.64943980000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x38e143004d03598d%3A0x663be1d9b989e45e!2sHabba%20khatoon%20view%20point!5e0!3m2!1sen!2sin!4v1746006294377!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </section>
    <section class="contact-us">
        <div class="row">
            <div class="contact-col">
                <div>
                    <i class="fa-solid fa-house"></i>
                    <span>
                        <h5>PeakGlide Base Station
                            Habba Khatoon Viewpoint Road
                            Gurez Valley, Bandipora</h5>
                        <p>Jammu & Kashmir, India–193503</p>
                    </span>
                </div>
                <div>
                    <i class="fa-solid fa-phone"></i>
                    <span>
                        <h5>+91 1234567890</h5>
                        <p>Monday - Saturday, 10A.M. - 6P.M. </p>
                    </span>
                </div>
                <div>
                    <i class="fa-solid fa-envelope"></i>
                    <span>
                        <h5>ride@peakglide.in</h5>
                        <p>E-mail us your query </p>
                    </span>
                </div>
            </div>
            <div class="contact-col">
                <form action="contact.php" method="POST">
                    <input type="text" name="name" placeholder="Enter your name" required>
                    <input type="email" name="email" placeholder="Enter email address" required>
                    <input type="text" name="subject" placeholder="Enter your subject" required>
                    <textarea name="message" rows="8" placeholder="Message" required></textarea>
                    <button type="submit" class="hero-btn red-btn">Send Message</button>
                </form>
                <?php if (isset($submitted) && $submitted): ?>
                    <p class="success-message">Submitted Successfully!</p>
                <?php endif; ?>
            </div>
        </div>

    </section>



   <!----FOOTER--->
  
  <section class="footer">
    <h4>About Us</h4>
    <p>At PeakGlide, we offer unforgettable aerial rides that blend comfort, safety, and stunning views.<br> Experience nature from a whole new perspective — high above the ground.</p>
    <div class="icon">
        <i class="fa-brands fa-square-facebook"></i>
        <i class="fa-brands fa-twitter"></i>
        <i class="fa-brands fa-instagram"></i>
        <i class="fa-brands fa-linkedin-in"></i>
    </div>
    <p>Adventure, Above All.</p>
  </section>
  

<!-----JAVA SCRIPT---->     
        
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