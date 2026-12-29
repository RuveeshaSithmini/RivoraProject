<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Manage Users</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 40px;
            padding: 20px;
            background-color: #fff;

            box-shadow: 2px 2px 10px rgb(13, 13, 13)
        }
        nav ul {
            list-style: none;
            display: flex;
            gap: 15px;
        }

        nav ul li a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
        }
        body{
             background-color:rgb(239, 224, 208)
        }


        body {
            background-color: #f5f5f5;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }

        .page-title {
            font-size: 24px;
            color: #2c3e50;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-primary {
            background-color:rgb(219, 163, 52);
            color: black;
        }

        .btn-primary:hover {
            background-color:rgb(232, 199, 127);
        }

        .btn-danger {
            background-color:rgb(240, 183, 109);
            color: black;
        }

        .btn-danger:hover {
            background-color:rgb(234, 198, 148);
        }

        .btn-success {
            background-color:rgb(240, 183, 109);
            color: black;
        }

        .btn-success:hover {
            background-color:rgb(234, 198, 148);
        }

        .users-container {
            display: flex;
            flex-wrap: wrap;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .user-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            position: relative;
        }

        .user-card h3 {
            margin-bottom: 15px;
            color: #2c3e50;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .user-detail {
            margin-bottom: 10px;
        }

        .user-detail label {
            display: block;
            font-weight: 600;
            color: #7f8c8d;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .user-detail input, .user-detail select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .user-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            border: 2px;
        }

        .user-card {
            border: 1px solid #3498db;
            outline: 1px solid #2ecc71;
            outline-offset: 3px;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }



        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #7f8c8d;
        }

        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .alert {
            padding: 10px 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: #d4edda;
            color:rgb(245, 219, 163);
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color:rgb(231, 140, 149);
            border: 1px solidrgb(237, 213, 215);
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="images/1.logo.png">
        </div>
        <h1>Manage Users</h1>
        <nav>
            <ul>
                <li><a href="admin.html">AdminDashboard</a></li>
                <li><a href="manage_shipments.php">Manage Shipments</a></li>
                <li><a href="manage_faqs.php">FaQs</a></li>
                <li><a href="manage_customers.php">Manage Users</a></li>
            </ul>
        </nav>
    </header>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <button id="addUserBtn" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New User
                </button>
            </div>

            <!-- Alert messages -->
            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($_GET['success']); ?>
                </div>
            <?php endif; ?>
            
            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <!-- Users Grid -->
            <div class="users-container" id="usersContainer">
                <!-- User cards will be loaded here via JavaScript -->
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div id="addUserModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                
                <button class="btn-primary">Add New User</button>
            </div>
            <form id="addUserForm" action="add_user.php" method="POST">
                <div class="form-group">
                    <label for="newEmail">Email</label>
                    <input type="email" id="newEmail" name="email" required>
                </div>
                <div class="form-group">
                    <label for="newPassword">Password</label>
                    <input type="password" id="newPassword" name="password" required>
                </div>
                <div class="form-group">
                    <label for="newMobile">Mobile</label>
                    <input type="text" id="newMobile" name="mobile" required>
                </div>
                <div class="form-group">
                    <label for="newAddress">Address</label>
                    <input type="text" id="newAddress" name="address" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn close-btn">Cancel</button>
                    <button type="submit" class="btn btn-success">Add User</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div id="editUserModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit User</h2>
                <button class="close-btn">&times;</button>
            </div>
            <form id="editUserForm" action="update_user.php" method="POST">
                <input type="hidden" id="editId" name="id">
                <div class="form-group">
                    <label for="editEmail">Email</label>
                    <input type="email" id="editEmail" name="email" required>
                </div>
                <div class="form-group">
                    <label for="editPassword">Password (leave blank to keep current)</label>
                    <input type="password" id="editPassword" name="password">
                </div>
                <div class="form-group">
                    <label for="editMobile">Mobile</label>
                    <input type="text" id="editMobile" name="mobile" required>
                </div>
                <div class="form-group">
                    <label for="editAddress">Address</label>
                    <input type="text" id="editAddress" name="address" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn close-btn">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update User</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
    // Load users when page loads
    loadUsers();

    // Modal functionality
    const addUserBtn = document.getElementById('addUserBtn');
    const addUserModal = document.getElementById('addUserModal');
    const editUserModal = document.getElementById('editUserModal');
    const closeBtns = document.querySelectorAll('.close-btn');

    // Show add user modal
    addUserBtn.addEventListener('click', function() {
        addUserModal.style.display = 'flex';
    });

    // Close modals
    closeBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            addUserModal.style.display = 'none';
            editUserModal.style.display = 'none';
        });
    });

    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
        if (event.target === addUserModal) {
            addUserModal.style.display = 'none';
        }
        if (event.target === editUserModal) {
            editUserModal.style.display = 'none';
        }
    });

    // Handle form submissions
    document.getElementById('addUserForm').addEventListener('submit', function(e) {
        e.preventDefault();
        addUser();
    });

    document.getElementById('editUserForm').addEventListener('submit', function(e) {
        e.preventDefault();
        updateUser();
    });

    // Event delegation for dynamic buttons
    document.getElementById('usersContainer').addEventListener('click', function(e) {
        // Delete button
        if (e.target.classList.contains('delete-btn') || e.target.closest('.delete-btn')) {
            const button = e.target.classList.contains('delete-btn') ? e.target : e.target.closest('.delete-btn');
            const userId = button.getAttribute('data-id');
            if (confirm('Are you sure you want to delete this user?')) {
                deleteUser(userId);
            }
        }
        
        // Edit button
        if (e.target.classList.contains('edit-btn') || e.target.closest('.edit-btn')) {
            const button = e.target.classList.contains('edit-btn') ? e.target : e.target.closest('.edit-btn');
            const userId = button.getAttribute('data-id');
            fetchUserDetails(userId);
        }
    });
});

// Load all users
function loadUsers() {
    fetch('get_users.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(users => {
            const container = document.getElementById('usersContainer');
            container.innerHTML = '';
            
            if (users.length === 0) {
                container.innerHTML = '<p>No users found</p>';
                return;
            }
            
            users.forEach(user => {
                const card = document.createElement('div');
                card.className = 'user-card';
                card.id = `user-${user.id}`;
                card.innerHTML = `
                    <h3>User ID: ${user.id}</h3>
                    <div class="user-detail">
                        <label>Email</label>
                        <input type="text" value="${user.email}" readonly>
                    </div>
                    <div class="user-detail">
                        <label>Mobile</label>
                        <input type="text" value="${user.mobile}" readonly>
                    </div>
                    <div class="user-detail">
                        <label>Address</label>
                        <input type="text" value="${user.address}" readonly>
                    </div>
                    <div class="user-actions">
                        <button class="btn btn-primary edit-btn" data-id="${user.id}">
                            <i class="fas fa-edit"></i> Update
                        </button>
                        <button class="btn btn-danger delete-btn" data-id="${user.id}">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                `;
                container.appendChild(card);
            });
        })
        .catch(error => {
            console.error('Error loading users:', error);
            document.getElementById('usersContainer').innerHTML = 
                '<p class="error">Error loading users. Please try again.</p>';
        });
}

// Add new user
function addUser() {
    const form = document.getElementById('addUserForm');
    const formData = new FormData(form);
    
    fetch('add_user.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Close the modal
            document.getElementById('addUserModal').style.display = 'none';
            
            // Clear the form
            form.reset();
            
            // Reload users to show the new one
            loadUsers();
            
            // Show success message
            showAlert('User added successfully', 'success');
        } else {
            throw new Error(data.message || 'Failed to add user');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Error adding user: ' + error.message, 'error');
    });
}

// Fetch user details for editing
function fetchUserDetails(userId) {
    fetch(`get_user.php?id=${userId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(user => {
            document.getElementById('editId').value = user.id;
            document.getElementById('editEmail').value = user.email;
            document.getElementById('editMobile').value = user.mobile;
            document.getElementById('editAddress').value = user.address;
            
            document.getElementById('editUserModal').style.display = 'flex';
        })
        .catch(error => {
            console.error('Error fetching user details:', error);
            showAlert('Error loading user details', 'error');
        });
}

// Update user
function updateUser() {
    const form = document.getElementById('editUserForm');
    const formData = new FormData(form);
    
    fetch('update_user.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Close the modal
            document.getElementById('editUserModal').style.display = 'none';
            
            // Update the user card without reloading the page
            const userId = formData.get('id');
            const userCard = document.getElementById(`user-${userId}`);
            
            if (userCard) {
                const inputs = userCard.querySelectorAll('.user-detail input');
                inputs[0].value = formData.get('email');
                inputs[1].value = formData.get('mobile');
                inputs[2].value = formData.get('address');
            }
            
            // Show success message
            showAlert('User updated successfully', 'success');
        } else {
            throw new Error(data.message || 'Failed to update user');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Error updating user: ' + error.message, 'error');
    });
}

// Delete user
function deleteUser(userId) {
    fetch('delete_user.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `id=${userId}`
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Remove the user card from the DOM
            const userCard = document.getElementById(`user-${userId}`);
            if (userCard) {
                userCard.remove();
            }
            showAlert('User deleted successfully', 'success');
        } else {
            throw new Error(data.message || 'Failed to delete user');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Error deleting user: ' + error.message, 'error');
    });
}

// Helper function to show alerts
function showAlert(message, type) {
    // Remove any existing alerts
    const existingAlert = document.querySelector('.alert');
    if (existingAlert) {
        existingAlert.remove();
    }
    
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    
    const header = document.querySelector('.header');
    header.insertAdjacentElement('afterend', alertDiv);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}
    </script>
</body>
</html>