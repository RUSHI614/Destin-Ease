<?php
session_start();
require_once '../includes/db_connect.php';
require_once 'includes/admin_auth.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $name = $_POST['name'];
                $state = $_POST['state'];
                $description = $_POST['description'];
                $best_time = $_POST['best_time'];
                $duration = $_POST['duration'];
                $highlights = $_POST['highlights'];
                $places = $_POST['places'];
                $status = $_POST['status'];

                // Handle image upload
                $image = '';
                $banner_image = '';
                
                if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                    $image = handleImageUpload($_FILES['image'], 'destinations');
                }
                
                if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] === 0) {
                    $banner_image = handleImageUpload($_FILES['banner_image'], 'destinations/banners');
                }
                
                $sql = "INSERT INTO destinations (name, state, description, image, banner_image, best_time, duration, highlights, places, status) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssssssss", $name, $state, $description, $image, $banner_image, $best_time, $duration, $highlights, $places, $status);
                
                if ($stmt->execute()) {
                    $_SESSION['success'] = "Package added successfully";
                } else {
                    $_SESSION['error'] = "Error adding package";
                }
                break;

            case 'edit':
                $id = $_POST['id'];
                $name = $_POST['name'];
                $state = $_POST['state'];
                $description = $_POST['description'];
                $best_time = $_POST['best_time'];
                $duration = $_POST['duration'];
                $highlights = $_POST['highlights'];
                $places = $_POST['places'];
                $status = $_POST['status'];

                // Handle image upload
                $image_sql = "";
                $params = array();
                $types = "";

                if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                    $image = handleImageUpload($_FILES['image'], 'destinations');
                    $image_sql .= ", image = ?";
                    $params[] = $image;
                    $types .= "s";
                }
                
                if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] === 0) {
                    $banner_image = handleImageUpload($_FILES['banner_image'], 'destinations/banners');
                    $image_sql .= ", banner_image = ?";
                    $params[] = $banner_image;
                    $types .= "s";
                }
                
                $sql = "UPDATE destinations SET name = ?, state = ?, description = ?, best_time = ?, duration = ?, highlights = ?, places = ?, status = ?" . $image_sql . " WHERE id = ?";
                $stmt = $conn->prepare($sql);
                
                // Add all parameters to the array
                array_unshift($params, $name, $state, $description, $best_time, $duration, $highlights, $places, $status, $id);
                $types = "sssssssss" . $types;
                
                $stmt->bind_param($types, ...$params);
                
                if ($stmt->execute()) {
                    $_SESSION['success'] = "Package updated successfully";
                } else {
                    $_SESSION['error'] = "Error updating package";
                }
                break;

            case 'delete':
                $id = $_POST['id'];
                $sql = "DELETE FROM destinations WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $id);
                
                if ($stmt->execute()) {
                    $_SESSION['success'] = "Package deleted successfully";
                } else {
                    $_SESSION['error'] = "Error deleting package";
                }
                break;
        }
    }
}

// Function to handle image upload
function handleImageUpload($file, $directory) {
    $target_dir = "../uploads/" . $directory . "/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $new_filename = uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    // Check if image file is a actual image
    $check = getimagesize($file["tmp_name"]);
    if($check === false) {
        throw new Exception("File is not an image.");
    }
    
    // Check file size (5MB max)
    if ($file["size"] > 5000000) {
        throw new Exception("File is too large.");
    }
    
    // Allow certain file formats
    if($file_extension != "jpg" && $file_extension != "png" && $file_extension != "jpeg" && $file_extension != "gif" ) {
        throw new Exception("Only JPG, JPEG, PNG & GIF files are allowed.");
    }
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return $directory . "/" . $new_filename;
    } else {
        throw new Exception("Error uploading file.");
    }
}

// Get all packages with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 10;
$offset = ($page - 1) * $records_per_page;

// Get total number of packages
$total_sql = "SELECT COUNT(*) as count FROM destinations";
$total_result = $conn->query($total_sql);
$total_items = $total_result->fetch_assoc()['count'];
$total_pages = ceil($total_items / $records_per_page);

// Get packages for current page
$sql = "SELECT * FROM destinations ORDER BY name LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $records_per_page, $offset);
$stmt->execute();
$packages = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Package Management - Admin Panel</title>
    <link rel="stylesheet" href="css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="admin-container">
        <?php include 'includes/admin_sidebar.php'; ?>
        
        <div class="admin-content">
            <div class="admin-header">
                <h1>Package Management</h1>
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
                <div class="action-bar">
                    <button type="button" class="btn btn-primary" onclick="showAddModal()">
                        <i class="fas fa-plus"></i> Add New Package
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>State</th>
                                <th>Duration</th>
                                <th>Best Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($package = $packages->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($package['id']); ?></td>
                                <td>
                                    <?php if ($package['image']): ?>
                                        <img src="../uploads/<?php echo htmlspecialchars($package['image']); ?>" 
                                             alt="<?php echo htmlspecialchars($package['name']); ?>" 
                                             class="thumbnail">
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($package['name']); ?></td>
                                <td><?php echo htmlspecialchars($package['state']); ?></td>
                                <td><?php echo htmlspecialchars($package['duration']); ?></td>
                                <td><?php echo htmlspecialchars($package['best_time']); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $package['status']; ?>">
                                        <?php echo ucfirst($package['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button type="button" class="btn btn-warning btn-sm" onclick="editPackage(<?php echo htmlspecialchars(json_encode($package)); ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form method="POST" class="delete-form" onsubmit="return confirm('Are you sure you want to delete this package?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($package['id']); ?>">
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

    <!-- Add/Edit Modal -->
    <div id="packageModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 id="modalTitle">Add New Package</h2>
            <form id="packageForm" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="id" id="package_id">
                
                <div class="form-group">
                    <label for="name">Package Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="state">State</label>
                    <input type="text" id="state" name="state" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="image">Package Image</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <div id="current_image" class="current-image"></div>
                </div>
                
                <div class="form-group">
                    <label for="banner_image">Banner Image</label>
                    <input type="file" id="banner_image" name="banner_image" accept="image/*">
                    <div id="current_banner" class="current-image"></div>
                </div>
                
                <div class="form-group">
                    <label for="best_time">Best Time to Visit</label>
                    <input type="text" id="best_time" name="best_time" required>
                </div>
                
                <div class="form-group">
                    <label for="duration">Duration</label>
                    <input type="text" id="duration" name="duration" required>
                </div>
                
                <div class="form-group">
                    <label for="highlights">Highlights</label>
                    <textarea id="highlights" name="highlights" rows="3" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="places">Places to Visit</label>
                    <textarea id="places" name="places" rows="3" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Save Package</button>
            </form>
        </div>
    </div>

    <script>
        // Modal functionality
        const modal = document.getElementById('packageModal');
        const closeBtn = document.getElementsByClassName('close')[0];
        const packageForm = document.getElementById('packageForm');
        const modalTitle = document.getElementById('modalTitle');

        function showAddModal() {
            modalTitle.textContent = 'Add New Package';
            packageForm.reset();
            packageForm.action.value = 'add';
            packageForm.id.value = '';
            document.getElementById('current_image').innerHTML = '';
            document.getElementById('current_banner').innerHTML = '';
            modal.style.display = 'block';
        }

        function editPackage(package) {
            modalTitle.textContent = 'Edit Package';
            packageForm.action.value = 'edit';
            packageForm.id.value = package.id;
            packageForm.name.value = package.name;
            packageForm.state.value = package.state;
            packageForm.description.value = package.description;
            packageForm.best_time.value = package.best_time;
            packageForm.duration.value = package.duration;
            packageForm.highlights.value = package.highlights;
            packageForm.places.value = package.places;
            packageForm.status.value = package.status;
            
            // Show current images if they exist
            if (package.image) {
                document.getElementById('current_image').innerHTML = `
                    <p>Current Image:</p>
                    <img src="../uploads/${package.image}" alt="Current Image" style="max-width: 200px;">
                `;
            }
            
            if (package.banner_image) {
                document.getElementById('current_banner').innerHTML = `
                    <p>Current Banner:</p>
                    <img src="../uploads/${package.banner_image}" alt="Current Banner" style="max-width: 200px;">
                `;
            }
            
            modal.style.display = 'block';
        }

        closeBtn.onclick = function() {
            modal.style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>

    <style>
        .action-bar {
            margin-bottom: 20px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 800px;
            border-radius: 5px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: black;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .form-group textarea {
            resize: vertical;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .delete-form {
            display: inline;
        }

        .thumbnail {
            max-width: 100px;
            max-height: 100px;
            object-fit: cover;
            border-radius: 4px;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8em;
            font-weight: 500;
        }

        .status-badge.active {
            background-color: #28a745;
            color: white;
        }

        .status-badge.inactive {
            background-color: #dc3545;
            color: white;
        }

        .current-image {
            margin-top: 10px;
        }

        .current-image img {
            border-radius: 4px;
            margin-top: 5px;
        }
    </style>
</body>
</html> 