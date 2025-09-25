function validateChangePassword() {
      let currentPass = document.getElementById("currentPassword").value.trim();
      let newPass = document.getElementById("newPassword").value.trim();
      let confirmPass = document.getElementById("confirmPassword").value.trim();

      let currentError = document.getElementById("currentError");
      let newPassError = document.getElementById("newPassError");
      let confirmPassError = document.getElementById("confirmPassError");

      let valid = true;

      
      currentError.textContent = "";
      newPassError.textContent = "";
      confirmPassError.textContent = "";

      
      if (currentPass === "") {
        currentError.textContent = "Please enter your current password.";
        valid = false;
      }

      
      if (newPass === "") {
        newPassError.textContent = "Please enter a new password.";
        valid = false;
      } else if (newPass.length < 6) {
        newPassError.textContent = "New password must be at least 6 characters.";
        valid = false;
      }

      
      if (confirmPass === "") {
        confirmPassError.textContent = "Please confirm your new password.";
        valid = false;
      } else if (newPass !== confirmPass) {
        confirmPassError.textContent = "Passwords do not match.";
        valid = false;
      }

      return valid;
    }