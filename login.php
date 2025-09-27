<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
header('Content-Type: application/json');
include_once 'info.php';
include_once 'guid.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firmcode = $_POST['firmcode'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 1. Prepare statement to select user and provider data
    $stmt = $conn->prepare(
        "SELECT 
        u.id,
        pr.firm_id,
        pr.firm_code,
        pr.firm_name,
        u.name,
        u.email,
        u.password,
        u.admin,
        u.downloadrights,
        u.deleterights,
        u.providerid
        FROM user u
        JOIN provider pr ON u.providerid = pr.firm_id
        WHERE u.email=? AND pr.firm_code=?"
        );

    $stmt->bind_param("ss", $username, $firmcode);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        $user_id = $row['id'];
        $stored_password = $row['password'];
        $authenticated = false;
        
        if (password_verify($password, $stored_password)) {
            $authenticated = true;
        } 
        
        
        if (!$authenticated && $password === $stored_password) 
        {
            $authenticated = true;
            $new_hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $update_stmt = $conn->prepare("UPDATE user SET password = ? WHERE id = ?");
            $update_stmt->bind_param("si", $new_hashed_password, $user_id);
            $update_stmt->execute();
            $update_stmt->close();
        }

        if ($authenticated) {
            $guid=getGUID();
            $ip_address = $_SERVER['REMOTE_ADDR'];

            
            $_SESSION['user'] = array(
                'id' => $row['id'],
                'name' => $row['name'],
                'email' => $row['email'],
                'admin' => $row['admin']
            );

            $login_stmt = $conn->prepare("INSERT INTO login (guid, userid, ip_address) VALUES (?, ?, ?)");
            $login_stmt->bind_param("sis", $guid, $row['id'], $ip_address);
            $login_stmt->execute();
            $login_stmt->close();

            setcookie("guid", $guid, time() + (86400 * 30), "/");
            setcookie("userid", $row['id'], time() + (86400 * 30), "/");

            $response=[
                'firmid' => $row['firm_id'],
                'firmcode' => $row['firm_code'],
                'firmname' => $row['firm_name'],
                'id' => $row['id'],
                'username' => $row['name'],
                'email' => $row['email'],
                'admin' => $row['admin'],
                'downloadrights' => $row['downloadrights'],
                'deleterights' => $row['deleterights'],
            ];
            $record = [
                'datatable' => [$response]
            ];
            echo json_encode($record);

        } else {
            // Final authentication failure
            http_response_code(401);
            echo json_encode(['error' => 'Invalid Firmcode, Username, or Password.']);
        }
    } else {
        // User/Firmcode not found
        http_response_code(401);
        echo json_encode(['error' => 'Invalid Firmcode, Username, or Password.']);
    }

    $stmt->close();
    $conn->close();
}
else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>