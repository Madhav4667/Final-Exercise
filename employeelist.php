<?php

header('Content-Type: application/json');

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'info.php';
if (!isset($_COOKIE['userid'])) {
    http_response_code(401);
    echo json_encode(['error' => 'User not logged in']);
    exit;
}

$loginUserID = $_COOKIE['userid'];

try {
    
    $stmt = $conn->prepare("SELECT providerid FROM user WHERE id = ?");
    $stmt->bind_param("i", $loginUserID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'User not found']);
        exit;
    }

    $row = $result->fetch_assoc();
    $providerID = $row['providerid'];
    $stmt->close();
    $stmt2 = $conn->prepare("SELECT u.id as userID , u.name as username , u.password,u.inactive, u.email, u.admin ,
          CASE WHEN u.admin = 1 THEN 'Admin' ELSE 'Employee' END AS role, u.downloadrights, u.deleterights,
                    u.providerid,p.firm_id as firmid,p.firm_code, p.firm_name
                    FROM user u
                    JOIN provider p ON u.providerid = p.firm_id 
                        WHERE u.providerid = ?
                ");
                   
    $stmt2->bind_param("i", $providerID);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    $users = [];
    while ($user = $result2->fetch_assoc()) {
        $users[] = $user;
    }
    $stmt2->close();
    echo json_encode(['data' => $users]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'A server error occurred: ' . $e->getMessage()]);
}

$conn->close();
?>