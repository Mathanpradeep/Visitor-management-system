<?php
// Include database connection file
include('db.php');

// Check if visitor ID is provided in URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $visitor_id = intval($_GET['id']);

    // Update check_out time to current timestamp and status to 'Checked Out'
    $stmt = $conn->prepare("UPDATE visitors SET check_out = NOW(), status = 'Checked Out' WHERE id = ?");
    $stmt->bind_param("i", $visitor_id);
    $stmt->execute();
    $stmt->close();
}

// Redirect back to the visitor list page
header("Location: visitors.php");
exit();
?>
