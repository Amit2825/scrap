<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['req_id'])) {
    $req_id = $_POST['req_id'];

    
    $checkQuery = "SELECT * FROM scrap_req WHERE req_id = ?";
    $stmtCheck = $conn->prepare($checkQuery);
    $stmtCheck->bind_param("i", $req_id);
    $stmtCheck->execute();
    $result = $stmtCheck->get_result();

    if ($result->num_rows > 0) {
        $query = "UPDATE scrap_req SET status_id = 2, approved_date = NOW() WHERE req_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $req_id);

        if ($stmt->execute()) {
            header("Location: pending_req.php?success=1"); 
            exit();
        } else {
            echo "Error updating status: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Request not found.";
    }
    $stmtCheck->close();
}
?>
