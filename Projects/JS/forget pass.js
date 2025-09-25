function validateForgotPassword() {
      let email = document.getElementById("email").value.trim();
      let newPass = document.getElementById("newPassword").value.trim();
      let confirmPass = document.getElementById("confirmPassword").value.trim();

      let emailError = document.getElementById("emailError");
      let newPassError = document.getElementById("newPassError");
      let confirmPassError = document.getElementById("confirmPassError");

      let valid = true;

      
      emailError.textContent = "";
      newPassError.textContent = "";
      confirmPassError.textContent = "";

      
      if (email === "") {
        emailError.textContent = "Please enter your email.";
        valid = false;
      } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        emailError.textContent = "Enter a valid email address.";
        valid = false;
      }

      
      if (newPass === "") {
        newPassError.textContent = "Please enter a new password.";
        valid = false;
      } else if (newPass.length < 6) {
        newPassError.textContent = "Password must be at least 6 characters.";
        valid = false;
      }

      
      if (confirmPass === "") {
        confirmPassError.textContent = "Please confirm your password.";
        valid = false;
      } else if (newPass !== confirmPass) {
        confirmPassError.textContent = "Passwords do not match.";
        valid = false;
      }

      return valid;
    }