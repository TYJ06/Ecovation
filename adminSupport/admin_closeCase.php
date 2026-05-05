<?php

    include "../conn.php";

    $id = $_POST['SupportID'];

    $stmt = $conn->prepare("UPDATE support SET status = 'Closed' WHERE SupportID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: adminSupport.php");
    exit;

?>