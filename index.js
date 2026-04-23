// Fetch and display registered users
function fetchUsers() {
    fetch('fetch_users.php')
      .then(response => response.json())
      .then(data => {
        const userList = document.getElementById('userList');
        userList.innerHTML = ''; // Clear previous data
        if (data.length > 0) {
          data.forEach(user => {
            const userDiv = document.createElement('div');
            userDiv.className = 'user-item';
            userDiv.innerHTML = `
              <p><strong>Username:</strong> ${user.username}</p>
              <p><strong>Email:</strong> ${user.email}</p>
              <button onclick="openEditForm(${user.id}, '${user.username}', '${user.email}')">Edit</button>
              <hr>
            `;
            userList.appendChild(userDiv);
          });
        } else {
          userList.innerHTML = '<p>No users registered yet.</p>';
        }
      })
      .catch(error => console.error('Error fetching users:', error));
  }
  
  // Open Edit Form
  function openEditForm(id, username, email) {
    document.getElementById('editUserId').value = id;
    document.getElementById('editUsername').value = username;
    document.getElementById('editEmail').value = email;
    document.getElementById('editFormContainer').style.display = 'block';
  }
  
  // Close Edit Form
  document.getElementById('cancelEdit').addEventListener('click', () => {
    document.getElementById('editFormContainer').style.display = 'none';
  });
  
  // Handle Edit Form Submission
  document.getElementById('editForm').addEventListener('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
  
    fetch('update_user.php', {
      method: 'POST',
      body: formData
    })
      .then(response => response.text())
      .then(data => {
        alert(data); // Show success or error message
        document.getElementById('editFormContainer').style.display = 'none';
        fetchUsers(); // Refresh user list
      })
      .catch(error => console.error('Error updating user:', error));
  });
  
  // Fetch users on page load
  document.addEventListener('DOMContentLoaded', fetchUsers);