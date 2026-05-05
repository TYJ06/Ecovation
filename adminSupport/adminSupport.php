<?php
    session_start();
    include "conn.php";

    if (!isset($_SESSION['userID'])) {
        header("Location: login.php");
        exit;
    }
    
    $sql = "SELECT * FROM support";
    $result = mysqli_query($conn, $sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Customer Support</title>
    <link rel="stylesheet" href="../CSS/navigation.css">
    <style>
    table{
        width: 90%;
        height: auto;
        margin: 0px auto;
        border: 2px solid lightgreen;
    }

    tr{
        text-align: center;
    }

    .btn{
        background-color:  #2e7d32;
    }

    .btn:hover {
        background-color: #256428;
    }



    </style>
</head>
<body>

    <!-- Navigation bar -->

    <nav>

        <img src="../image/Logo.png" alt="desktop-logo" id="desk-logo-show">
        <input type="checkbox" id="sidebar-active">
        <label for="sidebar-active" class="open-sidebar-button" style="font-size: 32px; color: darkgreen;">
            &#9776;
        </label>
        
        <label for="sidebar-active" id="overlay"></label> 
        
        <div class="links-container">
            <label for="sidebar-active" class="close-sidebar-button" style="font-size: 32px; color: darkgreen;">
                &times;
            </label>
            
            <img src="../image/Logo.png" alt="mobile-logo">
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



    <div style="text-align: center;">
        <h1>Customer Support</h1>
    </div>
    

    <table>
        <tr>
            <th>Support ID</th>
            <th>User ID</th>
            <th>Category</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php
            if(mysqli_num_rows($result) > 0){
                while ($row = mysqli_fetch_assoc($result)){
                    echo "<tr>";
                    echo "<td>".$row['SupportID']."</td>"; 
                    echo "<td>".$row['userID']."</td>";   
                    echo "<td>".$row['Category']."</td>";  
                    echo "<td>".$row['status']."</td>";    
                    echo "<td>
                            <a href='view_user.php?id=".$row['SupportID']."'>
                                <button>View</button>
                            </a>
                        </td>"; 
                    echo "</tr>";
                }
            }
        ?>
    </table>
    

    <div style="width: 90%; margin: 30px auto;">
        <button class="btn"><a href="../adminSponsorRequest/adminSponsorManagement.php" style="color: white; text-decoration: none;">Sponsor Management</a></button>
    </div>
    
    

    


</body>
</html>