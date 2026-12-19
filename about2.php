<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0 ">
        <title>PeakGlide || About</title>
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
            <h1>About Us</h1>
        </section>

        <!------ABOUT US----->

        <section class="about-us">
            <div class="row">
                <div class="about-col">
                    <h1>See the World Like Never Before</h1>
                    <p>At PeakGlide, we invite you to see the world from a fresh perspective. Our aerial gondola rides are designed to lift you above the ordinary and into the extraordinary. With every smooth ascent, you’ll discover sweeping landscapes, tranquil skies, and moments that stay with you long after the ride ends. We’re here to turn your journey into something truly uplifting.</p>
                    <a href="booktickets2.php" class="hero-btn red-btn">EXPLORE NOW</a>
                </div>
                <div class="about-col">
                    <img src="cablethirteen.avif">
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