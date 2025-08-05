<?php
require_once 'db_connect.php';

function getPackingListByZone($zone) {
    global $conn;
    
    $zone = $conn->real_escape_string($zone);
    $sql = "SELECT category, item_name, description FROM packing_list WHERE zone = ? ORDER BY category, item_name";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $zone);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $packingList = array();
    while ($row = $result->fetch_assoc()) {
        $category = $row['category'];
        if (!isset($packingList[$category])) {
            $packingList[$category] = array();
        }
        $packingList[$category][] = array(
            'item' => $row['item_name'],
            'description' => $row['description']
        );
    }
    
    $stmt->close();
    return $packingList;
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    if ($_POST['action'] === 'getPackingList' && isset($_POST['zone'])) {
        $zone = $_POST['zone'];
        $packingList = getPackingListByZone($zone);
        echo json_encode($packingList);
    } else {
        echo json_encode(['error' => 'Invalid request']);
    }
    exit;
}
?> 