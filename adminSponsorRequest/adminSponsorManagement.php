<?php
    session_start();
    include(__DIR__ . "/../conn.php");

    if (!isset($_SESSION['userID'])) {
        header("Location: login.php");
        exit;
    }

    $sql = "SELECT * FROM rolerequest ORDER BY requestID DESC";
    $result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Sponsor Management</title>
    <link rel="stylesheet" href="../CSS/navigation.css">
    <style>
        table {
            width: 90%;
            margin: 0 auto;
            border: 2px solid lightgreen;
            border-collapse: collapse;
        }
        th, td {
            padding: 8px;
            text-align: center;
            border-bottom: 1px solid lightgreen;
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
            <a href="../admindashboard.php">Dashboard</a>
            <a href="../AdminUserManagement.php">Users</a>
            <a href="">Products</a>
            <a href="../userWeb/userSubmission/submission_management.php">Submission</a>
            <a href="../adminSupport/adminSupport.php">Support</a>


            <div class="mbl-btn-grp">
                <?php if(isset($_SESSION['userID'])): ?>
                    <a href="../userWeb/logout.php"><button>Log Out</button></a>
                <?php endif; ?>
            </div>

            
        </div>


        <div class="desk-btn-grp">
            <?php if(isset($_SESSION['userID'])): ?>
                <a href="../userWeb/logout.php"><button>Log Out</button></a>
            <?php endif; ?>
        </div>

    </nav>

    <hr style="height: 1px; width: 90%; background-color:lightgreen; box-shadow: -5x 0 5px darkgreen">


    <h1 style="text-align:center;">Sponsor Support</h1>

    <table>
        <tr>
            <th>Request ID</th>
            <th>User</th>
            <th>Sponsor Type</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>{$row['requestID']}</td>";
                echo "<td>" . ($row['userID'] ? $row['userID'] : 'Guest') . "</td>";
                echo "<td>{$row['sponsorType']}</td>";
                echo "<td>{$row['status']}</td>";
                echo "<td>{$row['date']}</td>";
                echo "<td>
                        <a href='view_sponsor.php?id={$row['requestID']}'>
                            <button>View</button>
                        </a>
                    </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No sponsor requests found</td></tr>";
        }
        ?>
    </table>

    <div style="width: 90%; margin: 30px auto;">
        <button class="btn"><a href="../adminSupport/adminSupport.php" style="color: white; text-decoration: none;">Customer Support</a></button>
    </div>

</body>
</html>
