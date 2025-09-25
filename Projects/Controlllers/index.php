<?php
session_start();
include "db_connect.php"; 

$name = $email = $dob = $gender = "";
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $dob = $_POST["dob"] ?? '';
    $gender = $_POST["gender"] ?? '';
    $password = $_POST["password"] ?? '';
    $confirm = $_POST["confirmPassword"] ?? '';
    $remember = $_POST["remember"] ?? '';

    
    if (empty($name)) $errors[] = "Name required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email";
    if (empty($dob)) $errors[] = "DOB required";
    if (empty($gender)) $errors[] = "Gender required";
    if (strlen($password) < 6) $errors[] = "Password must be 6+ characters";
    if ($password !== $confirm) $errors[] = "Passwords don’t match";

    if (empty($errors)) {
        $hashedPass = password_hash($password, PASSWORD_DEFAULT);

       
        $stmt = $conn->prepare("INSERT INTO userrs (id, email, dob, gender, password) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("sssss", $name, $email, $dob, $gender, $hashedPass);

        if ($stmt->execute()) {
            if (!empty($remember)) {
                setcookie("user_email", $email, time() + (86400 * 30), "/");
            }

            $success = "✅ Registered successfully! ...";
            header("refresh:2; url=../Controlllers/login.php");
            exit;
        } else {
            $errors[] = "Database error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link rel="stylesheet" href="../View/style.css">
</head>
<body>
<form method="POST">
  <h2>Register</h2>

  <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
      <?php if (!empty($errors)): ?>
          <div class="errors" style="color:red;">
              <?php foreach ($errors as $e) echo "⚠ $e<br>"; ?>
          </div>
      <?php elseif (!empty($success)): ?>
          <div class="success" style="color:green;"><?= $success ?></div>
      <?php endif; ?>
  <?php endif; ?>

  <input type="text" name="name" placeholder="Full Name" value="<?= htmlspecialchars($name) ?>">
  <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($email) ?>">
  <input type="date" name="dob" value="<?= htmlspecialchars($dob) ?>">
  
  <select name="gender">
      <option value="">Select Gender</option>
      <option <?= $gender=="Male" ? "selected" : "" ?>>Male</option>
      <option <?= $gender=="Female" ? "selected" : "" ?>>Female</option>
      <option <?= $gender=="Others" ? "selected" : "" ?>>Others</option>
  </select>
  
  <input type="password" name="password" placeholder="Password">
  <input type="password" name="confirmPassword" placeholder="Confirm Password">

  <label>
    <input type="checkbox" name="remember" <?= isset($_COOKIE['user_email']) ? "checked" : "" ?>> Remember Me
  </label>

  <div class="actions">
      <button type="submit">Register</button>
      <button type="reset" class="reset-btn">Clear</button>
  </div>

  <div class="login">
      Already have an account? <a href="../Controlllers/login.php">Login here</a>
  </div>
</form>
</body>
</html>
