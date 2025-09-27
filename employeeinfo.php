<?php
session_start();
header('Content-Type: application/json');
include 'info.php';

if (!isset($_SESSION['user']['id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'User not logged in']);
    exit;
}

// Check for POST request and the correct key: 'userId'
if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST['userId'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request or User ID not provided.']);
    exit;
}

$targetUserId = (int)$_POST['userId']; 
if ($targetUserId === 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid User ID (ID cannot be 0).']);
    exit;
}
$sql="SELECT 
        id,
        name,
        email,
        mobile,
        case when admin=0 then 'No' else 'Yes' end as Admin,
        case when  downloadrights=0 then 'No' else 'Yes' end as Downloadrights,    
        case when deleterights=0 then 'No' else 'Yes' end as Deleterights,
        case when inactive=0 then 'No' else 'Yes' end as Inactive
      FROM user 
      WHERE id=?";
      
$stmt=$conn->prepare($sql);
$stmt->bind_param('i', $targetUserId);
$stmt->execute();
$result=$stmt->get_result();

if($result->num_rows > 0){
    $row=$result->fetch_assoc();

    // Respond with success and the retrieved user data
    echo json_encode(['success' => true, 'data' => $row]);
} else {
    // Changed "Employee not found" to "User not found"
    http_response_code(404);
    echo json_encode(['error' => 'User not found']);
}

$stmt->close();
$conn->close();
?>