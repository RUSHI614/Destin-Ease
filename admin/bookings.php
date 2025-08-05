<?php
session_start();
require_once '../includes/db_connect.php';
require_once 'includes/admin_auth.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Handle booking actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_status':
                $booking_id = $_POST['booking_id'];
                $new_status = $_POST['status'];
                $sql = "UPDATE bookings SET status = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("si", $new_status, $booking_id);
                if ($stmt->execute()) {
                    $_SESSION['success'] = "Booking status updated successfully";
                } else {
                    $_SESSION['error'] = "Error updating booking status";
                }
                break;

            case 'edit_booking':
                $booking_id = $_POST['booking_id'];
                $name = $_POST['name'];
                $email = $_POST['email'];
                $phone = $_POST['phone'];
                $destination = $_POST['destination'];
                $booking_date = $_POST['booking_date'];
                $guests = $_POST['guests'];
                
                $sql = "UPDATE bookings SET name = ?, email = ?, phone = ?, destination = ?, booking_date = ?, guests = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssssii", $name, $email, $phone, $destination, $booking_date, $guests, $booking_id);
                if ($stmt->execute()) {
                    $_SESSION['success'] = "Booking updated successfully";
                } else {
                    $_SESSION['error'] = "Error updating booking";
                }
                break;

            case 'delete_booking':
                $booking_id = $_POST['booking_id'];
                $sql = "DELETE FROM bookings WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $booking_id);
                if ($stmt->execute()) {
                    $_SESSION['success'] = "Booking deleted successfully";
                } else {
                    $_SESSION['error'] = "Error deleting booking";
                }
                break;
        }
    }
}

// Get all bookings with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 10;
$offset = ($page - 1) * $records_per_page;

// Get total number of bookings
$total_sql = "SELECT COUNT(*) as count FROM bookings";
$total_result = $conn->query($total_sql);
$total_bookings = $total_result->fetch_assoc()['count'];
$total_pages = ceil($total_bookings / $records_per_page);

// Get bookings for current page with user information
$sql = "SELECT b.*, u.username, u.email, u.mobile 
        FROM bookings b 
        JOIN users u ON b.user_id = u.id 
        ORDER BY b.booking_date DESC 
        LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error preparing statement: " . $conn->error);
}
$stmt->bind_param("ii", $records_per_page, $offset);
if (!$stmt->execute()) {
    die("Error executing statement: " . $stmt->error);
}
$bookings = $stmt->get_result();

// Debug output
if ($bookings->num_rows === 0) {
    echo "<div class='alert alert-info'>No bookings found in the database.</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Management - Admin Panel</title>
    <link rel="stylesheet" href="css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="admin-container">
        <?php include 'includes/admin_sidebar.php'; ?>
        
        <div class="admin-content">
            <div class="admin-header">
                <h1>Booking Management</h1>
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
                                <th>Destination</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($booking = $bookings->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($booking['id'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($booking['username'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($booking['email'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($booking['mobile'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($booking['destination'] ?? ''); ?></td>
                                <td><?php echo $booking['booking_date'] ? date('Y-m-d', strtotime($booking['booking_date'])) : ''; ?></td>
                                <td>
                                    <form method="POST" class="status-form">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="booking_id" value="<?php echo htmlspecialchars($booking['id'] ?? ''); ?>">
                                        <select name="status" onchange="this.form.submit()" class="status-select">
                                            <option value="pending" <?php echo (($booking['status'] ?? '') === 'pending') ? 'selected' : ''; ?>>Pending</option>
                                            <option value="confirmed" <?php echo (($booking['status'] ?? '') === 'confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                                            <option value="cancelled" <?php echo (($booking['status'] ?? '') === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                            <option value="completed" <?php echo (($booking['status'] ?? '') === 'completed') ? 'selected' : ''; ?>>Completed</option>
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button type="button" data-booking-id="<?php echo htmlspecialchars($booking['id'] ?? ''); ?>" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button type="button" data-booking-id="<?php echo htmlspecialchars($booking['id'] ?? ''); ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form method="POST" class="delete-form" onsubmit="return confirm('Are you sure you want to delete this booking?');">
                                            <input type="hidden" name="action" value="delete_booking">
                                            <input type="hidden" name="booking_id" value="<?php echo htmlspecialchars($booking['id'] ?? ''); ?>">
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

    <!-- Booking View Modal -->
    <div id="bookingViewModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Booking Details</h2>
            <div id="bookingDetails" class="booking-details">
                <div class="loading">Loading booking details...</div>
            </div>
        </div>
    </div>

    <!-- Booking Edit Modal -->
    <div id="bookingEditModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Edit Booking</h2>
            <form id="editBookingForm" method="POST">
                <input type="hidden" name="action" value="edit_booking">
                <input type="hidden" name="booking_id" id="edit_booking_id">
                <div class="form-group">
                    <label for="edit_name">Name</label>
                    <input type="text" id="edit_name" name="name" required autocomplete="name">
                </div>
                <div class="form-group">
                    <label for="edit_email">Email</label>
                    <input type="email" id="edit_email" name="email" required autocomplete="email">
                </div>
                <div class="form-group">
                    <label for="edit_phone">Phone</label>
                    <input type="tel" id="edit_phone" name="phone" required autocomplete="tel">
                </div>
                <div class="form-group">
                    <label for="edit_destination">Destination</label>
                    <input type="text" id="edit_destination" name="destination" required>
                </div>
                <div class="form-group">
                    <label for="edit_booking_date">Date</label>
                    <input type="date" id="edit_booking_date" name="booking_date" required>
                </div>
                <div class="form-group">
                    <label for="edit_guests">Number of Guests</label>
                    <input type="number" id="edit_guests" name="guests" required min="1">
                </div>
                <button type="submit" class="btn btn-primary">Update Booking</button>
            </form>
        </div>
    </div>

    <script>
        // Get modal elements
        const viewModal = document.getElementById('bookingViewModal');
        const editModal = document.getElementById('bookingEditModal');
        const closeButtons = document.getElementsByClassName('close');
        const editBookingForm = document.getElementById('editBookingForm');
        const bookingDetails = document.getElementById('bookingDetails');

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

        // View booking
        function viewBooking(bookingId) {
            // Show loading state
            bookingDetails.innerHTML = '<div class="loading">Loading booking details...</div>';
            showModal(viewModal);

            // Fetch booking data
            fetch(`get_booking.php?id=${bookingId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    // Format the date
                    const bookingDate = new Date(data.booking_date).toLocaleDateString();
                    
                    // Create the HTML content
                    bookingDetails.innerHTML = `
                        <div class="booking-info">
                            <p><strong>Name:</strong> ${data.name || 'N/A'}</p>
                            <p><strong>Email:</strong> ${data.email || 'N/A'}</p>
                            <p><strong>Phone:</strong> ${data.phone || 'N/A'}</p>
                            <p><strong>Destination:</strong> ${data.destination || 'N/A'}</p>
                            <p><strong>Date:</strong> ${bookingDate || 'N/A'}</p>
                            <p><strong>Status:</strong> <span class="status-badge ${data.status}">${data.status}</span></p>
                        </div>
                    `;
                })
                .catch(error => {
                    bookingDetails.innerHTML = `
                        <div class="error-message">
                            <p>Error loading booking details: ${error.message}</p>
                        </div>
                    `;
                });
        }

        // Edit booking
        function editBooking(bookingId) {
            // Show loading state
            document.getElementById('edit_name').value = 'Loading...';
            document.getElementById('edit_email').value = 'Loading...';
            document.getElementById('edit_phone').value = 'Loading...';
            document.getElementById('edit_destination').value = 'Loading...';
            document.getElementById('edit_booking_date').value = '';
            document.getElementById('edit_guests').value = '';
            showModal(editModal);

            // Fetch booking data
            fetch(`get_booking.php?id=${bookingId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    // Update form fields
                    document.getElementById('edit_booking_id').value = data.id;
                    document.getElementById('edit_name').value = data.name;
                    document.getElementById('edit_email').value = data.email;
                    document.getElementById('edit_phone').value = data.phone;
                    document.getElementById('edit_destination').value = data.destination;
                    document.getElementById('edit_booking_date').value = data.booking_date;
                    document.getElementById('edit_guests').value = data.guests;
                })
                .catch(error => {
                    alert('Error loading booking details: ' + error.message);
                    hideModal(editModal);
                });
        }

        // Handle edit form submission
        editBookingForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(this);
            const submitButton = this.querySelector('button[type="submit"]');
            
            // Show loading state
            submitButton.disabled = true;
            submitButton.innerHTML = 'Updating...';

            // Submit form
            fetch('bookings.php', {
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
                alert('Error updating booking: ' + error.message);
                submitButton.disabled = false;
                submitButton.innerHTML = 'Update Booking';
            });
        });

        // Add click handlers when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            // View buttons
            document.querySelectorAll('.btn-info').forEach(button => {
                button.addEventListener('click', function() {
                    const bookingId = this.getAttribute('data-booking-id');
                    viewBooking(bookingId);
                });
            });

            // Edit buttons
            document.querySelectorAll('.btn-warning').forEach(button => {
                button.addEventListener('click', function() {
                    const bookingId = this.getAttribute('data-booking-id');
                    editBooking(bookingId);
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

        /* Booking Details Styles */
        .booking-details {
            padding: 20px;
            background: #f8f9fa;
            border-radius: 5px;
            margin-top: 15px;
        }

        .booking-info p {
            margin: 12px 0;
            font-size: 1.1em;
            line-height: 1.6;
        }

        .booking-info strong {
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

        .status-badge.pending {
            background-color: #ffc107;
            color: #000;
        }

        .status-badge.confirmed {
            background-color: #28a745;
            color: white;
        }

        .status-badge.cancelled {
            background-color: #dc3545;
            color: white;
        }

        .status-badge.completed {
            background-color: #17a2b8;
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