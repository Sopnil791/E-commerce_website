function editProfile() {
      let card = document.getElementById("profileCard");

      
      card.innerHTML = `
        <h2>Edit Profile</h2>
        <form onsubmit="return saveProfile()">
          <input type="text" id="newName" placeholder="Full Name" value="Fahim Shahriare" required>
          <input type="email" id="newEmail" placeholder="Email" value="shahriarefahim701@gmail.com" required>
          <input type="text" id="newPhone" placeholder="Phone" value="01631863289" required>
          <input type="text" id="newGender" placeholder="Gender" value="Male" required>
          <input type="date" id="newDob" value="2000-07-03" required>
          <input type="text" id="newBio" placeholder="Bio" value="Trying to be better." required>
          <input type="text" id="newAddress" placeholder="Address" value="Dhaka, Bangladesh" required>
          <button type="submit">Save</button>
        </form>
      `;
    }

    function saveProfile() {
      
      let name = document.getElementById("newName").value.trim();
      let email = document.getElementById("newEmail").value.trim();
      let phone = document.getElementById("newPhone").value.trim();
      let gender = document.getElementById("newGender").value.trim();
      let dob = document.getElementById("newDob").value;
      let bio = document.getElementById("newBio").value.trim();
      let address = document.getElementById("newAddress").value.trim();

      
      if (!name || !email || !phone || !gender || !dob || !bio || !address) {
        alert("All fields are required!");
        return false;
      }
      if (!/^\S+@\S+\.\S+$/.test(email)) {
        alert("Invalid email format!");
        return false;
      }
      if (!/^[0-9]{11}$/.test(phone)) {
        alert("Phone must be 11 digits!");
        return false;
      }

      
      let card = document.getElementById("profileCard");
      card.innerHTML = `
        <img src="sopnil.jpeg" alt="Profile Picture" class="profile-pic">
        <h2>${name}</h2>
        <p>Email: ${email}</p>
        <p>Phone: ${phone}</p>
        <div class="info">
          <p><strong>Gender:</strong> ${gender}</p>
          <p><strong>DOB:</strong> ${dob}</p>
          <p><strong>Bio:</strong> ${bio}</p>
          <p><strong>Address:</strong> ${address}</p>
        </div>
        <button onclick="editProfile()">Edit Profile</button>
      `;
      return false; 
    }