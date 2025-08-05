<?php
require_once '../config.php';
session_start();

// Check if user is logged in as admin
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
                $best_time = $_POST['best_time'];
                $duration = $_POST['duration'];
                $highlights = $_POST['highlights'];
                $places = $_POST['places'];
                $description = $_POST['description'];
                
                // Handle image uploads
                $image = '';
                $banner_image = '';
                
                if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                    $image = 'dest_' . time() . '_' . $_FILES['image']['name'];
                    move_uploaded_file($_FILES['image']['tmp_name'], '../Images/' . $image);
                }
                
                if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] === 0) {
                    $banner_image = 'dest_banner_' . time() . '_' . $_FILES['banner_image']['name'];
                    move_uploaded_file($_FILES['banner_image']['tmp_name'], '../Images/' . $banner_image);
                }
                
                $sql = "INSERT INTO destinations (name, state, image, banner_image, best_time, duration, highlights, places, description) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "sssssssss", $name, $state, $image, $banner_image, $best_time, $duration, $highlights, $places, $description);
                mysqli_stmt_execute($stmt);
                break;
                
            case 'edit':
                $id = $_POST['id'];
                $name = $_POST['name'];
                $state = $_POST['state'];
                $best_time = $_POST['best_time'];
                $duration = $_POST['duration'];
                $highlights = $_POST['highlights'];
                $places = $_POST['places'];
                $description = $_POST['description'];
                
                $sql = "UPDATE destinations SET name = ?, state = ?, best_time = ?, duration = ?, highlights = ?, places = ?, description = ?";
                $params = [$name, $state, $best_time, $duration, $highlights, $places, $description];
                $types = "sssssss";
                
                // Handle image updates if new images are uploaded
                if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                    $image = 'dest_' . time() . '_' . $_FILES['image']['name'];
                    move_uploaded_file($_FILES['image']['tmp_name'], '../Images/' . $image);
                    $sql .= ", image = ?";
                    $params[] = $image;
                    $types .= "s";
                }
                
                if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] === 0) {
                    $banner_image = 'dest_banner_' . time() . '_' . $_FILES['banner_image']['name'];
                    move_uploaded_file($_FILES['banner_image']['tmp_name'], '../Images/' . $banner_image);
                    $sql .= ", banner_image = ?";
                    $params[] = $banner_image;
                    $types .= "s";
                }
                
                $sql .= " WHERE id = ?";
                $params[] = $id;
                $types .= "i";
                
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, $types, ...$params);
                mysqli_stmt_execute($stmt);
                break;
                
            case 'delete':
                $id = $_POST['id'];
                $sql = "UPDATE destinations SET status = 'inactive' WHERE id = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);
                break;
        }
        
        // Redirect to refresh the page
        header("Location: manage_destinations.php");
        exit();
    }
}

// Fetch all active destinations
$sql = "SELECT * FROM destinations WHERE status = 'active' ORDER BY name";
$result = mysqli_query($conn, $sql);
$destinations = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Destinations - Admin Panel</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="css/admin-destinations.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/admin_header.php'; ?>
    
    <div class="admin-container">
        <div class="admin-header">
            <h1>Manage Destinations</h1>
            <button class="add-destination-btn" onclick="showAddModal()">Add New Destination</button>
        </div>
        
        <table class="destinations-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>State</th>
                    <th>Duration</th>
                    <th>Best Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($destinations as $destination): ?>
                <tr>
                    <td>
                        <img src="../Images/<?php echo htmlspecialchars($destination['image']); ?>" 
                             alt="<?php echo htmlspecialchars($destination['name']); ?>" 
                             class="thumbnail">
                    </td>
                    <td><?php echo htmlspecialchars($destination['name']); ?></td>
                    <td><?php echo htmlspecialchars($destination['state']); ?></td>
                    <td><?php echo htmlspecialchars($destination['duration']); ?></td>
                    <td><?php echo htmlspecialchars($destination['best_time']); ?></td>
                    <td>
                        <button class="action-btn edit-btn" onclick="showEditModal(<?php echo htmlspecialchars(json_encode($destination)); ?>)">
                            Edit
                        </button>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $destination['id']; ?>">
                            <button type="submit" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this destination?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Add Destination Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="hideAddModal()">&times;</span>
            <h2>Add New Destination</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                
                <div class="form-group">
                    <label for="name">Destination Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="state">State</label>
                    <input type="text" id="state" name="state" required>
                </div>
                
                <div class="form-group">
                    <label for="image">Thumbnail Image</label>
                    <input type="file" id="image" name="image" accept="image/*" required>
                </div>
                
                <div class="form-group">
                    <label for="banner_image">Banner Image</label>
                    <input type="file" id="banner_image" name="banner_image" accept="image/*" required>
                </div>
                
                <div class="form-group">
                    <label for="best_time">Best Time to Visit</label>
                    <input type="text" id="best_time" name="best_time" required>
                </div>
                
                <div class="form-group">
                    <label for="duration">Recommended Duration</label>
                    <input type="text" id="duration" name="duration" required>
                </div>
                
                <div class="form-group">
                    <label for="highlights">Trip Highlights</label>
                    <textarea id="highlights" name="highlights" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="places">Must Visit Places (comma-separated)</label>
                    <textarea id="places" name="places" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" required></textarea>
                </div>
                
                <button type="submit" class="submit-btn">Add Destination</button>
            </form>
        </div>
    </div>
    
    <!-- Edit Destination Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="hideEditModal()">&times;</span>
            <h2>Edit Destination</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="form-group">
                    <label for="edit_name">Destination Name</label>
                    <input type="text" id="edit_name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_state">State</label>
                    <input type="text" id="edit_state" name="state" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_image">Thumbnail Image (leave empty to keep current)</label>
                    <input type="file" id="edit_image" name="image" accept="image/*">
                </div>
                
                <div class="form-group">
                    <label for="edit_banner_image">Banner Image (leave empty to keep current)</label>
                    <input type="file" id="edit_banner_image" name="banner_image" accept="image/*">
                </div>
                
                <div class="form-group">
                    <label for="edit_best_time">Best Time to Visit</label>
                    <input type="text" id="edit_best_time" name="best_time" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_duration">Recommended Duration</label>
                    <input type="text" id="edit_duration" name="duration" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_highlights">Trip Highlights</label>
                    <textarea id="edit_highlights" name="highlights" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="edit_places">Must Visit Places (comma-separated)</label>
                    <textarea id="edit_places" name="places" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="edit_description">Description</label>
                    <textarea id="edit_description" name="description" required></textarea>
                </div>
                
                <button type="submit" class="submit-btn">Update Destination</button>
            </form>
        </div>
    </div>
    
    <script>
        function showAddModal() {
            document.getElementById('addModal').style.display = 'block';
        }
        
        function hideAddModal() {
            document.getElementById('addModal').style.display = 'none';
        }
        
        function showEditModal(destination) {
            document.getElementById('edit_id').value = destination.id;
            document.getElementById('edit_name').value = destination.name;
            document.getElementById('edit_state').value = destination.state;
            document.getElementById('edit_best_time').value = destination.best_time;
            document.getElementById('edit_duration').value = destination.duration;
            document.getElementById('edit_highlights').value = destination.highlights;
            document.getElementById('edit_places').value = destination.places;
            document.getElementById('edit_description').value = destination.description;
            
            document.getElementById('editModal').style.display = 'block';
        }
        
        function hideEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        // Close modals when clicking outside
        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html> 