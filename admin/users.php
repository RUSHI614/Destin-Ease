<?php
session_start();
require_once '../includes/db_connect.php';
require_once 'includes/admin_auth.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Check if status column exists, if not add it
$check_column = "SHOW COLUMNS FROM users LIKE 'status'";
$column_exists = $conn->query($check_column);

if ($column_exists->num_rows === 0) {
    // Add status column with default value 'active'
    $add_column = "ALTER TABLE users ADD COLUMN status ENUM('active', 'inactive', 'suspended') DEFAULT 'active'";
    $conn->query($add_column);
}

// Handle user actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_status':
                $user_id = $_POST['user_id'];
                $new_status = $_POST['status'];
                $sql = "UPDATE users SET status = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("si", $new_status, $user_id);
                if ($stmt->execute()) {
                    $_SESSION['success'] = "User status updated successfully";
                } else {
                    $_SESSION['error'] = "Error updating user status";
                }
                break;

            case 'edit_user':
                $user_id = $_POST['user_id'];
                $username = $_POST['username'];
                $email = $_POST['email'];
                $mobile = $_POST['mobile'];
                
                // Validate email format
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $_SESSION['error'] = "Invalid email format";
                    break;
                }
                
                // Check if email already exists for other users
                $check_sql = "SELECT id FROM users WHERE email = ? AND id != ?";
                $check_stmt = $conn->prepare($check_sql);
                $check_stmt->bind_param("si", $email, $user_id);
                $check_stmt->execute();
                if ($check_stmt->get_result()->num_rows > 0) {
                    $_SESSION['error'] = "Email already exists";
                    break;
                }
                
                $sql = "UPDATE users SET username = ?, email = ?, mobile = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssi", $username, $email, $mobile, $user_id);
                if ($stmt->execute()) {
                    $_SESSION['success'] = "User updated successfully";
                } else {
                    $_SESSION['error'] = "Error updating user";
                }
                break;

            case 'delete_user':
                $user_id = $_POST['user_id'];
                $sql = "DELETE FROM users WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $user_id);
                if ($stmt->execute()) {
                    $_SESSION['success'] = "User deleted successfully";
                } else {
                    $_SESSION['error'] = "Error deleting user";
                }
                break;
        }
    }
}

// Get all users with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 10;
$offset = ($page - 1) * $records_per_page;

// Get total number of users
$total_sql = "SELECT COUNT(*) as count FROM users";
$total_result = $conn->query($total_sql);
$total_users = $total_result->fetch_assoc()['count'];
$total_pages = ceil($total_users / $records_per_page);

// Get users for current page
$sql = "SELECT * FROM users ORDER BY created_at DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $records_per_page, $offset);
$stmt->execute();
$users = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Admin Panel</title>
    <link rel="stylesheet" href="css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="admin-container">
        <?php include 'includes/admin_sidebar.php'; ?>
        
        <div class="admin-content">
            <div class="admin-header">
                <h1>User Management</h1>
                <div class="admin-user">
                    Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                </div>
            </div>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php 
                    echo $_SESSION['success'];
                    unset($_SESSION['success']);
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <?php 
                    echo $_SESSION['error'];
                    unset($_SESSION['error']);
                    ?>
                </div>
            <?php endif; ?>

            <div class="content-box">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($user = $users->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['id']); ?></td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['mobile']); ?></td>
                                <td>
                                    <form method="POST" class="status-form">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                        <select name="status" onchange="this.form.submit()" class="status-select">
                                            <option value="active" <?php echo (isset($user['status']) && $user['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                                            <option value="inactive" <?php echo (isset($user['status']) && $user['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                            <option value="suspended" <?php echo (isset($user['status']) && $user['status'] === 'suspended') ? 'selected' : ''; ?>>Suspended</option>
                                        </select>
                                    </form>
                                </td>
                                <td><?php echo date('Y-m-d H:i', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button type="button" data-user-id="<?php echo $user['id']; ?>" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button type="button" data-user-id="<?php echo $user['id']; ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form method="POST" class="delete-form" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                            <input type="hidden" name="action" value="delete_user">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="pagination">
                    <?php if ($total_pages > 1): ?>
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="?page=<?php echo $i; ?>" class="page-link <?php echo $page === $i ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- User View Modal -->
    <div id="userViewModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>User Details</h2>
            <div id="userDetails" class="user-details">
                <div class="loading">Loading user details...</div>
            </div>
        </div>
    </div>

    <!-- User Edit Modal -->
    <div id="userEditModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Edit User</h2>
            <form id="editUserForm" method="POST">
                <input type="hidden" name="action" value="edit_user">
                <input type="hidden" name="user_id" id="edit_user_id">
                <div class="form-group">
                    <label for="edit_username">Username</label>
                    <input type="text" id="edit_username" name="username" required autocomplete="username">
                </div>
                <div class="form-group">
                    <label for="edit_email">Email</label>
                    <input type="email" id="edit_email" name="email" required autocomplete="email">
                </div>
                <div class="form-group">
                    <label for="edit_mobile">Mobile</label>
                    <input type="tel" id="edit_mobile" name="mobile" required autocomplete="tel">
                </div>
                <button type="submit" class="btn btn-primary">Update User</button>
            </form>
        </div>
    </div>

    <script>
        // Get modal elements
        const viewModal = document.getElementById('userViewModal');
        const editModal = document.getElementById('userEditModal');
        const closeButtons = document.getElementsByClassName('close');
        const editUserForm = document.getElementById('editUserForm');
        const userDetails = document.getElementById('userDetails');

        // Show modal
        function showModal(modal) {
            modal.style.display = "block";
            document.body.style.overflow = "hidden";
        }

        // Hide modal
        function hideModal(modal) {
            modal.style.display = "none";
            document.body.style.overflow = "auto";
        }

        // Close buttons
        Array.from(closeButtons).forEach(button => {
            button.onclick = function() {
                hideModal(viewModal);
                hideModal(editModal);
            }
        });

        // Close on outside click
        window.onclick = function(event) {
            if (event.target == viewModal) hideModal(viewModal);
            if (event.target == editModal) hideModal(editModal);
        }

        // View user
        function viewUser(userId) {
            // Show loading state
            userDetails.innerHTML = '<div class="loading">Loading user details...</div>';
            showModal(viewModal);

            // Fetch user data
            fetch(`get_user.php?id=${userId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    // Format the date
                    const createdDate = new Date(data.created_at).toLocaleString();
                    
                    // Create the HTML content
                    userDetails.innerHTML = `
                        <div class="user-info">
                            <p><strong>Username:</strong> ${data.username}</p>
                            <p><strong>Email:</strong> ${data.email}</p>
                            <p><strong>Mobile:</strong> ${data.mobile}</p>
                            <p><strong>Status:</strong> <span class="status-badge ${data.status}">${data.status}</span></p>
                            <p><strong>Created At:</strong> ${createdDate}</p>
                        </div>
                    `;
                })
                .catch(error => {
                    userDetails.innerHTML = `
                        <div class="error-message">
                            <p>Error loading user details: ${error.message}</p>
                        </div>
                    `;
                });
        }

        // Edit user
        function editUser(userId) {
            // Show loading state
            document.getElementById('edit_username').value = 'Loading...';
            document.getElementById('edit_email').value = 'Loading...';
            document.getElementById('edit_mobile').value = 'Loading...';
            showModal(editModal);

            // Fetch user data
            fetch(`get_user.php?id=${userId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    // Update form fields
                    document.getElementById('edit_user_id').value = data.id;
                    document.getElementById('edit_username').value = data.username;
                    document.getElementById('edit_email').value = data.email;
                    document.getElementById('edit_mobile').value = data.mobile;
                })
                .catch(error => {
                    alert('Error loading user details: ' + error.message);
                    hideModal(editModal);
                });
        }

        // Handle edit form submission
        editUserForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(this);
            const submitButton = this.querySelector('button[type="submit"]');
            
            // Show loading state
            submitButton.disabled = true;
            submitButton.innerHTML = 'Updating...';

            // Submit form
            fetch('users.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.text();
            })
            .then(() => {
                // Reload page on success
                window.location.reload();
            })
            .catch(error => {
                alert('Error updating user: ' + error.message);
                submitButton.disabled = false;
                submitButton.innerHTML = 'Update User';
            });
        });

        // Add click handlers when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            // View buttons
            document.querySelectorAll('.btn-info').forEach(button => {
                button.addEventListener('click', function() {
                    const userId = this.getAttribute('data-user-id');
                    viewUser(userId);
                });
            });

            // Edit buttons
            document.querySelectorAll('.btn-warning').forEach(button => {
                button.addEventListener('click', function() {
                    const userId = this.getAttribute('data-user-id');
                    editUser(userId);
                });
            });
        });
    </script>

    <style>
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            overflow-y: auto;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 25px;
            border: 1px solid #888;
            width: 90%;
            max-width: 500px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            position: relative;
        }

        .close {
            position: absolute;
            right: 20px;
            top: 15px;
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: #000;
        }

        /* User Details Styles */
        .user-details {
            padding: 20px;
            background: #f8f9fa;
            border-radius: 5px;
            margin-top: 15px;
        }

        .user-info p {
            margin: 12px 0;
            font-size: 1.1em;
            line-height: 1.6;
        }

        .user-info strong {
            color: #003566;
            min-width: 120px;
            display: inline-block;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 500;
            text-transform: capitalize;
            display: inline-block;
            margin-left: 10px;
        }

        .status-badge.active {
            background-color: #28a745;
            color: white;
        }

        .status-badge.inactive {
            background-color: #ffc107;
            color: #000;
        }

        .status-badge.suspended {
            background-color: #dc3545;
            color: white;
        }

        .loading {
            text-align: center;
            padding: 20px;
            color: #666;
        }

        .error-message {
            padding: 15px;
            background-color: #fff3f3;
            border: 1px solid #ffcdd2;
            border-radius: 5px;
            color: #dc3545;
            margin: 10px 0;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #003566;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1em;
        }

        .form-group input:focus {
            border-color: #003566;
            outline: none;
            box-shadow: 0 0 0 2px rgba(0,53,102,0.25);
        }

        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background: #003566;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 1em;
            cursor: pointer;
        }

        button[type="submit"]:hover {
            background: #002244;
        }

        button[type="submit"]:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
    </style>
</body>
</html> 