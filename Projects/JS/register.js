 function validateForm() {
      var fullname = document.getElementById("fullname").value.trim();
      var email = document.getElementById("email").value.trim();
      var phone = document.getElementById("phone").value.trim();
      var gender = document.getElementById("gender").value;
      var dob = document.getElementById("dob").value;
      var password = document.getElementById("password").value;
      var confirmPassword = document.getElementById("confirmPassword").value;
      var errorMsg = document.getElementById("errorMsg");

      if (!fullname || !email || !phone || !gender || !dob || !password || !confirmPassword) {
        errorMsg.innerText = "All fields are required!";
        return false;
      }

      if (password !== confirmPassword) {
        errorMsg.innerText = "Passwords do not match!";
        return false;
      }

      if (password.length < 6) {
        errorMsg.innerText = "Password must be at least 6 characters!";
        return false;
      }

      errorMsg.innerText = "";
      alert("Registration successful!");
      return true;
    }