<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link rel="stylesheet" href="../View/style.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<form id="registerForm" method="POST">
  <h2>Register</h2>

  <div id="response"></div>

  <input type="text" name="name" placeholder="Full Name">
  <input type="email" name="email" placeholder="Email">
  <input type="date" name="dob">
  <select name="gender">
      <option value="">Select Gender</option>
      <option>Male</option>
      <option>Female</option>
      <option>Others</option>
  </select>
  <input type="password" name="password" placeholder="Password">
  <input type="password" name="confirmPassword" placeholder="Confirm Password">

  <label>
    <input type="checkbox" name="remember"> Remember Me
  </label>

  <div class="actions">
      <button type="submit">Register</button>
      <button type="reset" class="reset-btn">Clear</button>
  </div>
</form>

<script>
$(document).ready(function() {
    $("#registerForm").on("submit", function(e) {
        e.preventDefault(); // Stop normal form submission

        $.ajax({
            type: "POST",
            url: "index.php",
            data: $(this).serialize(),
            success: function(response) {
                if (response.trim() === "success") {
                    // ✅ Redirect to login page after successful registration
                    window.location.href = "login.php";
                } else {
                    // Show errors
                    $("#response").html("<div class='errors'>" + response + "</div>");
                }
            }
        });
    });
});
</script>
</body>
</html>
