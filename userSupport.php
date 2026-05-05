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
    <title>Support</title>
    <link rel="stylesheet" href="../CSS/mobile.css">
    <link rel="stylesheet" href="../CSS/navigation.css">
    


</head>
<body>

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


    <!-- Solution -->

    <div class="Solutions">
        <div class="left-text">
            <p>Solutions</p>
            <h1>What we can fix</h1>
        </div>



        <div class="solution-box">
            <div class="solution-card">
                <img src="../images/Solutions/Upload.png" alt="Upload">
                <p><b>Video Resubmission</b></p>
                <p>Make a mistake on your submission? Send it again</p>
            </div>

            <div class="solution-card">
                <img src="../images/Solutions/Return.png" alt="Return">
                <p><b>Return Purchase</b></p>
                <p>Product not what you needed? We take it back.</p>
            </div>

            <div class="solution-card">
                <img src="../images/Solutions/Refund.png" alt="Refund">
                <p><b>Request Refund</b></p>
                <p>Get your money back when things don't work out.</p>
            </div>

            <div class="solution-card">
                <img src="../images/Solutions/Upload.png" alt="Try again">
                <p><b>Try again</b></p>
                <p>We handle the hard part so you don't have to worry</p>
            </div>

        </div>

    </div>


    <!-- Support form -->
    <div class="form-contact">


        <!-- Left side -->
        <div class="left-form">
            <div class="form-text">
                <p>Support</p>
                <h1>Get it sorted</h1>
                <p>Tell us what went wrong and we'll make it right</p>
            </div>
            


            <div class="contact-box">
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
                    <a href="">Ecovation Malaysia</a>
                </div>

            </div>
        </div>
        
            
        

        <!-- Right side -->
        <div class="right-form">
            <form action="../adminSupport/supportSubmit.php" method="post">
                
                <div class="form-inputs">
                    Email<input type="email" name="User_Email" required>
                    Phone<input type="tel" name="phone" required>
                </div>
                
                
                <p>What's the issue</p>

                <div class="issue-box">
                    <div class="issue-column">
                        <label>
                            <input type="radio" name="issue" value="Video Resubmission" required>
                            Video Resubmission
                        </label>

                        <label>
                            <input type="radio" name="issue" value="Refund Request">
                            Refund Request
                        </label>

                        <label>
                            <input type="radio" name="issue" value="Account Issue">
                            Account Issue
                        </label>
                        
                    </div>

                    <div class="issue-column">
                        
                        <label>
                            <input type="radio" name="issue" value="Return Product">
                            Return Product
                        </label>

                        <label>
                            <input type="radio" name="issue" value="Rewards Redemption">
                            Rewards Redemption
                        </label>

                        <label>
                            <input type="radio" name="issue" value="Other Issue">
                            Other Issue
                        </label>
                        
                    </div>
                </div>

                <div class="message-box">
                    <p>Message</p>
                    <textarea name="message" id="message" placeholder="Describe your issue here"></textarea>
                </div>

                <button type="submit">
                    send
                </button>
                

            </form>
            
        </div>
    </div>



<!-- FAQS -->

    <div class="FAQS">
        <h1>Questions</h1>
        <p>Find answers about resubmission, returns and getting your money back</p>

        <div class="faq-box">
            <div style="margin: 20px;">
                <h3>Can I resubmit my video</h3>
                <p>Yes. If your first submission had issues or you want to make changes,
                     you can upload a new version. Just fill out the form above and 
                     select video resubmission as your issue type. We'll review it and 
                     get it posted.</p>
            </div>
        </div>

        <div class="faq-box">
            <div style="margin: 20px;">
                <h3>How do I return a product</h3>
                <p>Products can be returned within 30 days of purchase if unused and in 
                    original condition. Contact us through this form with your order 
                    number and reason for return. We'll send you a shipping label and 
                    process your return once we receive it.</p>
            </div>
        </div>

        <div class="faq-box">
            <div style="margin: 20px;">
                <h3>What's your refund timeline</h3>
                <p>Refunds are processed within 5 to 7 business days after we receive your 
                    returned item. The money goes back to your original payment method. 
                    You'll get an email confirmation when it's complete.</p>
            </div>
        </div>

        <div class="faq-box">
            <div style="margin: 20px;">
                <h3>Can I use reward points elsewhere</h3>
                <p>Reward points are redeemable only in our rewards store for products 
                    and exclusive items. You earn points by submitting videos and making 
                    purchases. Check the rewards store page to see what's available.</p>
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