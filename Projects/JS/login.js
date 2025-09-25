
    function validateLogin() {
      let username = document.getElementById("username").value.trim();
      let password = document.getElementById("password").value.trim();
      let userError = document.getElementById("userError");
      let passError = document.getElementById("passError");
      let valid = true;

     
      userError.textContent = "";
      passError.textContent = "";

      
      if (username === "") {
        userError.textContent = "Please enter username or email.";
        valid = false;
      }

    
      if (password === "") {
        passError.textContent = "Please enter your password.";
        valid = false;
      } else if (password.length < 6) {
        passError.textContent = "Password must be at least 6 characters.";
        valid = false;
      }

      return valid;
    }