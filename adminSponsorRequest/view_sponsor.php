<?php
session_start();
include "conn.php";


if (!isset($_SESSION['userID'])) {
    header("Location: login.php");
    exit;
}

$requestID = $_GET['id'] ?? null;

if (!$requestID) {
    die("No request ID provided.");
}

$stmt = $conn->prepare("SELECT * FROM rolerequest WHERE requestID = ?");
$stmt->bind_param("i", $requestID);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Sponsor request not found.");
}

$row = $result->fetch_assoc();

$name    = $row['name'] ?? 'Guest';
$email   = $row['email'] ?? 'N/A';
$phone   = $row['phone'] ?? 'N/A';
$message = $row['message'] ?? '';
$status  = $row['status'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Sponsor Request</title>
    <link rel="stylesheet" href="../CSS/navigation.css">
    <style>
        .container {
            width: 90%;
            margin: 20px auto;
            display: flex;
            gap: 30px;
            background: lightgreen;
            padding: 20px;
            border-radius: 10px;
            box-sizing: border-box;
        }

        .container > div {
            flex: 1;
        }

        textarea {
            width: 100%;
            min-height: 120px;
            max-height: 300px;
            padding: 10px;
            resize: vertical;        
            box-sizing: border-box;
            font-size: 1rem;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }

            textarea {
                min-height: 180px;
            }
        }
    </style>
</head>
<body>



    <!-- Navigation Bar -->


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
            <a href="admindashboard.php">Dashboard</a>
            <a href="../AdminUserManagement.php">Users</a>
            <a href="">Products</a>
            <a href="../userWeb/userSubmission/submission_management.php">Submission</a>
            <a href="../adminSupport/adminSupport.php">Support</a>


            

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







    <h1 style="text-align:center;">Sponsor Request Details</h1>

    <div class="container">
        <div>
            <h2>User Info</h2>
            <p><strong>Name:</strong> <?= htmlspecialchars($name) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($phone) ?></p>
            <p><strong>Status:</strong> <?= htmlspecialchars($status) ?></p>
        </div>

        <div>
            <h2>Message</h2>
            <textarea readonly><?= htmlspecialchars($message) ?></textarea>

            <br><br>

            <a href="adminSponsorManagement.php">
                <button>Back</button>
            </a>

            <?php if ($status !== 'Closed'): ?>
            <form method="post" action="admin_closeSponsor.php" style="display:inline;">
                <input type="hidden" name="requestID" value="<?= $requestID ?>">
                <button type="submit">Close Request</button>
            </form>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
