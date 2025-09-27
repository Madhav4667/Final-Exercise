 <?php
session_start();
header('Content-Type: application/json');
include 'info.php';

if (!isset($_SESSION['user']['id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'User not logged in']);
    exit;
}

$sessionUserId = (int)$_SESSION['user']['id'];

$isAdmin = (isset($_SESSION['user']['admin']) && $_SESSION['user']['admin'] == 1); 


$targetUserId = $sessionUserId; 
if (isset($_POST['targetUserId']) && is_numeric($_POST['targetUserId'])) {
    $targetUserId = (int)$_POST['targetUserId'];
}

if($_SERVER['REQUEST_METHOD']=='POST'){ 
    
    if ($targetUserId !== $sessionUserId) {
        // http_response_code(403);
        echo json_encode(value: ['error'=>'Permission denied. You can only change your own password.']);
        exit;
    }
    
    $changePassword=$_POST['changePassword'];
    $confirmPassword=$_POST['rPassword'];    
    
    if($changePassword!=$confirmPassword){
        http_response_code(400);
        echo json_encode(['error' => 'Passwords do not match']);
        exit;
    }
    if(strlen($changePassword)<6){
        http_response_code(400);
        echo json_encode(['error' => 'Password must be at least 6 characters long']);
        exit;
    }

    
    $hashedPassword = password_hash($changePassword, PASSWORD_DEFAULT);
    
   
    $stmt = $conn->prepare("UPDATE user SET password = ? WHERE id = ?");
    $stmt->bind_param("si", $hashedPassword, $targetUserId); 

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Password for user ID " . $targetUserId . " updated successfully."]);
    } else {
        echo json_encode(["success" => false, "message" => "Database error: " . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
}
else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}   

// php object 
// $obj = new stdClass();
// $obj->key = $value;
// $obj->data = $result;
// echo json_encode($obj);
?>

