<?php

    include "conn.php";

    $id = $_POST['requestID'];

    $stmt = $conn->prepare("UPDATE rolerequest SET status = 'Closed' WHERE requestID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: adminSponsorManagement.php");
    exit;




?>
