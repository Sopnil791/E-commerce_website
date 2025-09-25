<?php
session_start();
include "../Controlllers/db_connect.php";


if (!isset($_SESSION['user_id'])) {
    header("Location: ../Controllers/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success = "";


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['ajax'])) {
    $currentPassword = isset($_POST['currentPassword']) ? trim($_POST['currentPassword']) : '';
    $newPassword     = isset($_POST['newPassword']) ? trim($_POST['newPassword']) : '';
    $confirmPassword = isset($_POST['confirmPassword']) ? trim($_POST['confirmPassword']) : '';

  
    $stmt = $conn->prepare("SELECT password FROM users WHERE id=? LIMIT 1");
    if (!$stmt) { echo "Database error: ".$conn->error; exit; }
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user) {
        echo "User not found!";
        exit;
    }

    $errorsArr = [];

    
    if (!password_verify($currentPassword, $user['password'])) {
        $errorsArr[] = "Current password is incorrect!";
    }

    
    if (strlen($newPassword) < 6) {
        $errorsArr[] = "Password must be at least 6 characters!";
    }

    
    if (password_verify($newPassword, $user['password'])) {
        $errorsArr[] = "New password cannot be the same as old password!";
    }

    if ($newPassword !== $confirmPassword) {
        $errorsArr[] = "Passwords do not match!";
    }

    if (!empty($errorsArr)) {
        echo implode("<br>", $errorsArr);
        exit;
    } else {
        $hashedPass = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        if (!$stmt) { echo "Database error: ".$conn->error; exit; }
        $stmt->bind_param("si", $hashedPass, $user_id);

        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "Database error: ".$stmt->error;
        }
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password</title>
    <link rel="stylesheet" href="../View/change.css">
</head>
<body>

<form id="changeForm">
    <h2>Change Password</h2>
    <div id="response"></div>

    <input type="password" name="currentPassword" placeholder="Current Password" required>
    <input type="password" name="newPassword" placeholder="New Password" required>
    <input type="password" name="confirmPassword" placeholder="Confirm New Password" required>

    <button type="submit">Confirm</button>
</form>

<script>

document.getElementById("changeForm").addEventListener("submit", function(e){
    e.preventDefault();

    const formData = new FormData(this);
    formData.append("ajax", "1"); 

    fetch("", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        const responseDiv = document.getElementById("response");
        if(data.trim() === "success") {
             responseDiv.innerHTML = "<p class='success'>✅ Password changed successfully!...</p>";
            setTimeout(() => {
                window.location.href = "../Controlllers/login.php";
            }, 2000); 
            this.reset();
        } else {
            responseDiv.innerHTML = "<div class='errors'>" + data + "</div>";
        }
    })
    .catch(err => {
        document.getElementById("response").innerHTML = "<div class='errors'>An error occurred.</div>";
        console.error(err);
    });
});
</script>

</body>
</html>
