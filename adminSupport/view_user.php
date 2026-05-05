<?php
include "../conn.php";

$supportID = $_GET['id'] ?? null;

if($supportID) {
    $stmt = $conn->prepare("SELECT * FROM support WHERE SupportID = ?");
    $stmt->bind_param("i", $supportID);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){
        $row = $result->fetch_assoc();
        $userID = $row['userID'];
        $email = $row['User_Email'] ?? 'N/A';
        $phone = $row['User_Phone'] ?? 'N/A';
        $message = $row['message'] ?? '';
    } else {
        echo "Support request not found.";
        exit;
    }
} else {
    echo "No support ID provided.";
    exit;
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View User</title>
    <link rel="stylesheet" href="../CSS/navigation.css">
    <style>
        .container{
            display: flex; 
            flex-direction: row; 
            background-color: lightgreen; 
            width: 90%; 
            margin: 20px auto; 
            height: auto; 
            border-radius: 10px;
            padding: 20px;
        }

        .left, .right{
            display: flex;
            flex: 1;
            flex-direction: column;
            text-align: left;
        }

        .p{
            margin: 0px;
        }
        h1{
            margin: 0px;
        }

        .right textarea{
            width: 80%;
            height: auto;
            margin: 20px 0px;
        }

        .buttons{
            display: flex;
            flex-direction: row;
            margin: 10px 0px;
        }

        .buttons button{
            border-radius: 10px;
            padding: 4px 6px;
            margin: 0px 20px;
        }

        button:hover{
            background-color: lightgreen;
        }

    </style>


</head>
<body>

    <!-- Navigation Bar -->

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
            

            

            <img src="../images/Logo.png" alt="mobile-logo">
            <a href="../admindashboard.php">Dashboard</a>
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




    <h1 style="text-align: center;">Customer Support Management</h1>
    
    <div class="container">
        <div class="left">
            <h1>User Info</h1>
            <div>
                <h2>Email: <?php echo $email; ?> </h2>
                <h2>Phone: <?php echo $phone; ?> </h2>

            </div>
        </div>

        <div class="right">
            <h1>Issue Description</h1>
            <textarea name="" id=""><?php echo $message; ?></textarea>


            <div class="buttons">
                <a href="adminSupport.php"><button >Back</button></a>
                <form method="post" action="admin_closeCase.php">
                    <input type="hidden" name="SupportID" value="<?php echo $supportID; ?>">
                    <button type="submit">Close Case</button>
                </form>
            </div>

        </div>


    </div>


</body>
</html>