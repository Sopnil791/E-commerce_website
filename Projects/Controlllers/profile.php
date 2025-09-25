<?php
session_start();
include "db_connect.php";



$user_email = $_SESSION['user'];

$stmt = $conn->prepare("SELECT id, name, email, gender, dob FROM userrs WHERE email=? LIMIT 1");
if (!$stmt) die("Prepare failed: " . $conn->error);

$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$user_id = $user['id'];
$name = $user['name'] ?? "";
$email = $user['email'] ?? "";
$gender = $user['gender'] ?? "";
$dob = $user['dob'] ?? "";


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['ajax'])) {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $gender = $_POST["gender"] ?? "";
    $dob = $_POST["dob"];

    $errorsArr = [];
    if (empty($name)) $errorsArr[] = "⚠ Name required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errorsArr[] = "⚠ Invalid email";
    if (empty($gender)) $errorsArr[] = "⚠ Gender required";
    if (empty($dob)) $errorsArr[] = "⚠ DOB required";

    if (!empty($errorsArr)) {
        echo implode("<br>", $errorsArr);
        exit;
    }

    $stmt = $conn->prepare("UPDATE userrs SET name=?, email=?, gender=?, dob=? WHERE id=?");
    if (!$stmt) die("Prepare failed: " . $conn->error);

    $stmt->bind_param("ssssi", $name, $email, $gender, $dob, $user_id);

    if ($stmt->execute()) {
        $_SESSION['user'] = $email; // Update session if email changed
        echo "success";
    } else {
        echo "Database error: " . $stmt->error;
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Profile</title>
<link rel="stylesheet" href="../View/profile.css">
</head>
<body>

<div class="profile-card">

    <div id="response"></div>

    <form id="profileForm">
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" placeholder="Full Name" readonly>
        <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="Email" readonly>
        <select name="gender" disabled>
            <option value="">Select Gender</option>
            <option <?= $gender=="Male"?"selected":"" ?>>Male</option>
            <option <?= $gender=="Female"?"selected":"" ?>>Female</option>
            <option <?= $gender=="Others"?"selected":"" ?>>Others</option>
        </select>
        <input type="date" name="dob" value="<?= htmlspecialchars($dob) ?>" readonly>

        <button type="button" id="editBtn">Edit</button>
        <button type="submit" id="saveBtn" style="display:none;">Save</button>
    </form>

    <div class="action-buttons">
        <form method="POST" action="../Model/change.php" style="display:inline;">
            <button type="submit" name="change_password">Change Password</button>
        </form>
        <a href="../Model/order.php">My Orders</a>
        <a href="../Controlllers/logout.php">Logout</a>
    </div>
</div>

<script>
const editBtn = document.getElementById("editBtn");
const saveBtn = document.getElementById("saveBtn");
const form = document.getElementById("profileForm");
const inputs = form.querySelectorAll("input, select");

editBtn.addEventListener("click", () => {
    inputs.forEach(el => {
        el.removeAttribute("readonly");
        el.removeAttribute("disabled");
    });
    editBtn.style.display = "none";
    saveBtn.style.display = "inline-block";
});

form.addEventListener("submit", function(e){
    e.preventDefault();
    const formData = new FormData(form);
    formData.append("ajax","1");

    fetch("", { method: "POST", body: formData })
    .then(res => res.text())
    .then(data => {
        const responseDiv = document.getElementById("response");
        if(data.trim() === "success"){
            responseDiv.innerHTML = "<p class='success'>✅ Profile saved successfully!</p>";
            inputs.forEach(el => {
                if(el.tagName === "SELECT") el.disabled = true;
                else el.readOnly = true;
            });
            editBtn.style.display = "inline-block";
            saveBtn.style.display = "none";
        } else {
            responseDiv.innerHTML = "<div class='errors'>"+data+"</div>";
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
