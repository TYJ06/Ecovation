<?php
include "conn.php"; 

session_start(); 

$name     = $_POST['name'] ?? '';       
$email    = $_POST['email'] ?? ''; 
$phone    = $_POST['phone'] ?? '';
$sponsorType = $_POST['sponsor-type'] ?? ''; 
$message  = $_POST['message'] ?? '';
$status   = "Pending";


$userID = $_SESSION['userID'] ?? null;

if ($userID) {
    $sql = "INSERT INTO rolerequest (userID, name, email, phone, sponsorType, status, message) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issssss", $userID, $name, $email, $phone, $sponsorType, $status, $message);
} else {
    $sql = "INSERT INTO rolerequest (userID, name, email, phone, sponsorType, status, message) 
            VALUES (NULL, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $name, $email, $phone, $sponsorType, $status, $message);
}


if (!$stmt) {
    die("SQL Error: " . $conn->error);
}

if ($stmt->execute()) {
    echo "<script>
            alert('Your support request has been submitted successfully!');
            window.location.href='../userWeb/userSupport.php';
          </script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
