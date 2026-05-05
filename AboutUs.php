<?php
    include(__DIR__ . "/../conn.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['userID']);
$uid = $_SESSION['userID'] ?? null;

$userEmail = "";

if ($isLoggedIn) {
    $safe_uid = mysqli_real_escape_string($conn, $uid);
    
    
    $userQuery = "SELECT email FROM user WHERE userID = '$safe_uid'"; 
    $userResult = mysqli_query($conn, $userQuery);
    
    if ($userResult && $userData = mysqli_fetch_assoc($userResult)) {
        $userEmail = $userData['email'];
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us</title>
  <link rel="stylesheet" href="../CSS/mobile.css">
  <link rel="stylesheet" href="../CSS/navigation.css">
  <link rel="icon" href="../images/Logo.png" sizes="32x32">
    

</head>
<body>

    <!-- navigation part -->

    <nav>
        <img src="../images/Logo.png" alt="desktop-logo" id="desk-logo-show">
        <input type="checkbox" id="sidebar-active">
        <label for="sidebar-active" class="open-sidebar-button" style="font-size: 32px; color: darkgreen;">
            &#9776;
        </label>

        <label for="sidebar-active" id="overlay"></label> 

        <div class="links-container">
            <label for="sidebar-active" class="close-sidebar-button" style="font-size: 32px; color: darkgreen;">
                &times;
            </label>
            

            <img src="../images/Logo.png" alt="mobile-logo">
            <a href="realhomepage.php">Home</a>
            <a href="">Rewards</a>
            <a href="userSubmission/index.php">Submission</a>
            <a href="AboutUs.php">About Us</a>
            <a href="userSupport.php">Customer Support</a>


            <a href="userProfile/UserProfile.php" class="setting-icon mbl-setting-icon">⚙️</a>

            <div class="mbl-btn-grp">
                <?php if(isset($_SESSION['userID'])): ?>
                    <a href="logout.php"><button>Log Out</button></a>
                <?php endif; ?>
            </div>

            
        </div>


        <div class="desk-btn-grp">
            <?php if(isset($_SESSION['userID'])): ?>
                <a href="logout.php"><button>Log Out</button></a>
            <?php endif; ?>
        </div>

    </nav>


     <hr style="height: 1px; width: 90%; background-color:lightgreen; box-shadow: -5x 0 5px darkgreen">

    

    <!-- Hero-section -->

    <div class="hero-section" style="background-image: url(../images/BGimage.jpg);">
        <div class="hero-container">
            <h1>Ecovation Matters</h1>
            <p>We believe simple solutions change the world. Join us in 
                building a sustainable future through innovation.</p>
        </div>
    </div>


    <!-- Movement Section -->
    <div class="movement">
        <img src="../images/leaves.png" alt="Leaves image">
        <h4>Movement</h4>
        <h1>We believe in action over words</h1>
        <p>ECOVATION started with a simple truth: waste is just resources 
            in the wrong place. We gather innovators, makers, and dreamers 
            who see potential where others see garbage. Through simple, 
            sustainable solutions, we transform daily habits into environmental
                victories.</p>
        <div class="buttons-group">
            <button class="bdr-btn">Explore</button>
            <button class="nobdr-btn">Learn More</button>
        </div>
        
    </div>



    <!-- Our Team -->
    <div class="our-team">
        <h1>Our Team</h1>
        <p>Each member brings passion and purpose</p>

        <div class="team-container">


            <div class="card">
                <img src="" alt="TYJ-image">
                <p><b>Tan Yong Jun</b></p>
                <p>Founder</p>
                <p>Leads with vision and builds 
                    what others only imagine possible</p>
                
                <div class="media-container">
                    <img src="../images/social/linkedin.png" alt="linkedin">
                    <img src="../images/social/X.png" alt="X">
                    <img src="../images/social/Facebook.png" alt="Facebook">
                </div>
            </div>


            <div class="card">
                <img src="" alt="Dylan-image">
                <p><b>Dylan</b></p>
                <p>Director</p>
                <p>Shapes our strategy and ensures every project meets our standards.</p>
                
                <div class="media-container">
                    <img src="../images/social/linkedin.png" alt="linkedin">
                    <img src="../images/social/X.png" alt="X">
                    <img src="../images/social/Facebook.png" alt="Facebook">
                </div>
            </div>

            <div class="card">
                <img src="" alt="Bryan-image">
                <p><b>Bryan</b></p>
                <p>Engineer</p>
                <p>Turns concepts into working prototypes that actually solve problems.</p>
                
                <div class="media-container">
                    <img src="../images/social/linkedin.png" alt="linkedin">
                    <img src="../images/social/X.png" alt="X">
                    <img src="../images/social/Facebook.png" alt="Facebook">
                </div>
            </div>

            <div class="card">
                <img src="" alt="Han Zen image">
                <p><b>Fong Han Zen</b></p>
                <p>Coordinator</p>
                <p>Connects our community and keeps everything running smoothly.</p>
                
                <div class="media-container">
                    <img src="../images/social/linkedin.png" alt="linkedin">
                    <img src="../images/social/X.png" alt="X">
                    <img src="../images/social/Facebook.png" alt="Facebook">
                </div>
            </div>

            <div class="card">
                <img src="" alt="Jason image">
                <p><b>Jason Lim</b></p>
                <p>Manager</p>
                <p>Oversees operations and ensures quality in all we do.</p>
                
                <div class="media-container">
                    <img src="../images/social/linkedin.png" alt="linkedin">
                    <img src="../images/social/X.png" alt="X">
                    <img src="../images/social/Facebook.png" alt="Facebook">
                </div>
            </div>


        </div>

        <h1>Join us</h1>
        <p>We are always looking for dedicated people</p>
        <button class="bdr-btn">Apply now</button>
    </div>


<!-- Connect-->

    <div class="connect">
        <div class="left-git">
            <div class="left-upper-git">
                <p>Connect</p>
                <h1>Get in touch</h1>
                <p>Reach out with questions or ideas about our work</p>
            </div>
            

            <div class="left-lower-git">
                <div class="contact-line">
                    <img src="../images/contacts/Email.png" alt="Email-icon">
                    <a href="">Ecovation@gmail.com</a>
                </div>

                <div  class="contact-line">
                    <img src="../images/contacts/phone.png" alt="Phone-icon">
                    <a href="">012-3456789</a>
                </div>

                <div  class="contact-line">
                    <img src="../images/contacts/location.png" alt="Location-icon">
                    <a href="">Ecovation, Malaysia</a>
                </div>
                  
            </div>

        </div>


        <div class="right-git">
            <img src="../images/officeImage.jpg" alt="">
        </div>
        
    </div>


    <!-- Supporting Organization -->

    <div class="supporting-organization">
        <div class="org-text">
            <h1>Organizations supporting our mission</h1>
            <p>We work with partners who share our commitment to sustainability</p>
            <button><a href="sponsors.php">Become a Sponsor</a> </button>
        </div>


        <div class="spt-logo-container">
            <div class="organization-logo">
                <img src="../images/partners/Kitkat.png" alt="Kitkat Logo">
                <img src="../images/partners/Luckin.png" alt="Luckin Logo" style="width: 300px; height: auto;">
                <img src="../images/partners/Starbucks.png" alt="Starbucks Logo">
            </div>

            <div class="organization-logo">
                <img src="../images/partners/Tealive.png" alt="Tealive Logo"  style="width: 200px; height: auto;">
                <img src="../images/partners/Lazada2.png" alt="Lazada Logo"  style="width: 100px; height: auto;">
                <img src="../images/partners/shopee.avif" alt="">
            </div>
        </div>
        

    </div>

    <footer>
        <div class="footer">

            <div class="left-footer">
                <img src="../images/Logo.png" alt="Logo">
                <p>Get inspired by sustainable ideas and innovations weekly</p>
                <input type="email" placeholder="Email address" id="footer-input"> <button>Subscribe</button>
                <p>We respect your privacy and will only send updates about new innovations and sustainability tips.</p>
            </div>

            <div class="right-footer">
                <div class="explore-box">

                    <div class="inner-left">
                        <h3>Explore</h3>
                        <a href="realhomepage.php">Home</a>
                        <a href="">Rewards</a>
                        <a href="userSubmission/index.php">Submission</a>
                        <a href="AboutUs.php">About Us</a>
                        <a href="userSupport.php">Support</a>
                    </div>

                    <div class="inner-right">
                        <h3>Explore</h3>
                        <div class="social-media">
                            <img src="../images/SocialMedia/Facebook.png" alt="Facebook">
                            <a href="">Facebook</a>
                        </div>

                        <div class="social-media">
                            <img src="../images/SocialMedia/YouTube.png" alt="Youtube">
                            <a href="">YouTube</a>
                        </div>

                        <div class="social-media">
                            <img src="../images/SocialMedia/X.png" alt="X">
                            <a href="">X</a>
                        </div>

                        <div class="social-media">
                            <img src="../images/SocialMedia/linkedin.png" alt="LinkedIn">
                            <a href="">LinkedIn</a>
                        </div>
                    </div>
                </div>
                

            </div>
                
        </div>


        <div class="copyright">
            <div class="left-copy">
                <p><b>© 2025 ECOVATION. All rights reserved.</b></p>
            </div>
        </div>
        
    </footer>



  

</body>
</html>
