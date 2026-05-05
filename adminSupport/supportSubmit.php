<?php
include "conn.php"; 

session_start(); 

if (!isset($_SESSION['userID'])) {
    die("Error: You must be logged in to submit a ticket.");
}

$user_id = $_SESSION['userID']; 


$email    = $_POST['User_Email'] ?? ''; 
$phone    = $_POST['phone'] ?? '';
$category = $_POST['issue'] ?? ''; 
$message  = $_POST['message'] ?? '';
$status   = "Pending";

$sql = "INSERT INTO support (User_Email, User_Phone, UserID, Category, status, message) 
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL Error: " . $conn->error);
}

$stmt->bind_param("ssisss", $email, $phone, $user_id, $category, $status, $message);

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