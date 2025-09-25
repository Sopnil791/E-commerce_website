<?php
session_start();
include "db_connect.php"; 

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['ajax'])) {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $remember = $_POST['remember'] ?? '';

    $errors = [];

    if (empty($email)) $errors[] = "⚠ Please enter your email!";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "⚠ Invalid email format!";

    if (empty($password)) $errors[] = "⚠ Please enter your password!";

    if ($errors) {
        echo implode("<br>", $errors);
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM userrs WHERE email=? LIMIT 1");
    if (!$stmt) {
        echo "Database error: " . $conn->error;
        exit;
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
           
            $_SESSION['user'] = $row['email'];
            $_SESSION['user_id'] = $row['id'];

            if ($remember === "yes") {
                setcookie("user_email", $row['email'], time() + (86400 * 30), "/");
                setcookie("remember", "yes", time() + (86400 * 30), "/");
            } else {
                setcookie("user_email", "", time() - 3600, "/");
                setcookie("remember", "", time() - 3600, "/");
            }

            echo "success";
            exit;
        } else {
            echo "⚠ Wrong password!";
            exit;
        }
    } else {
        echo "⚠ No account found with this email!";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="../View/login.css">
</head>
<body>

<form id="loginForm">
  <h2 style="text-align:center;">Login</h2>

  <div id="response"></div> 

  <input type="text" name="email" placeholder="Email" value="<?= htmlspecialchars($_COOKIE['user_email'] ?? '') ?>">
  <input type="password" name="password" placeholder="Password">

  <label>
    <input type="checkbox" name="remember" value="yes" <?= isset($_COOKIE['remember']) && $_COOKIE['remember']=="yes" ? "checked" : "" ?>>
    Remember Me
  </label>

  <button type="submit">Login</button>

  <div class="links">
      <a href="../Controlllers/forget.php">Forgot password?</a><br>
      Don't have an account? <a href="../Controlllers/index.php">Register</a>
  </div>
</form>

<script>
const form = document.getElementById("loginForm");
const responseDiv = document.getElementById("response");

form.addEventListener("submit", function(e){
    e.preventDefault();

    const formData = new FormData(form);
    formData.append("ajax","1");

    fetch("", { method: "POST", body: formData })
    .then(res => res.text())
    .then(data => {
        if(data.trim() === "success"){
            responseDiv.innerHTML = "<div class=></div>";
            setTimeout(()=>{ window.location.href = "../Controlllers/home.php"; }, 2);
        } else {
            responseDiv.innerHTML = "<div class='error'>" + data + "</div>";
        }
    })
    .catch(err => {
        responseDiv.innerHTML = "<div class='error'>An unexpected error occurred</div>";
        console.error(err);
    });
});
</script>

</body>
</html>
