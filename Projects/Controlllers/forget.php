<?php
session_start();
include "db_connect.php"; 

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['ajax'])) {
    $email = trim($_POST['email']);
    $newPassword = trim($_POST['newPassword']);
    $confirmPassword = trim($_POST['confirmPassword']);

    $errors = [];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address!";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) {
            $errors[] = "Email not found!";
        }
    }

    if (strlen($newPassword) < 6) $errors[] = "Password must be at least 6 characters!";
    if ($newPassword !== $confirmPassword) $errors[] = "Passwords do not match!";

    if (empty($errors)) {
        $hashedPass = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE email=?");
        $stmt->bind_param("ss", $hashedPass, $email);
        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "Database error: " . $conn->error;
        }
        exit;
    } else {
        echo implode("<br>", $errors);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>
<link rel="stylesheet" href="../View/forget pass.css">
</head>
<body>

<form id="forgotForm">
    <h2>Forgot Password</h2>
    <div id="response"></div>

    <input type="email" name="email" placeholder="Email">
    <input type="password" name="newPassword" placeholder="New Password">
    <input type="password" name="confirmPassword" placeholder="Confirm Password">

    <button type="submit">Reset Password</button>

    <div class="forgot">
        Remembered? <a href="login.php">Login here</a>
    </div>
</form>

<script>

document.getElementById("forgotForm").addEventListener("submit", function(e){
    e.preventDefault();

    const formData = new FormData(this);
    formData.append("ajax", "1");

    fetch("", { method: "POST", body: formData })
    .then(res => res.text())
    .then(data => {
        if(data.trim() === "success"){
            document.getElementById("response").innerHTML = "<p class='success'>Password updated successfully!...</p>";
            setTimeout(()=>{ window.location.href="login.php"; }, 2000);
        } else {
            document.getElementById("response").innerHTML = "<div class='errors'>"+data+"</div>";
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
