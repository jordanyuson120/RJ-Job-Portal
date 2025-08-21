<?php
require_once '../connection.php';

if (isset($_GET['job_id'])) {
    $job_id = intval($_GET['job_id']); // Sanitize the input to avoid SQL injection

    // Update the `isDeleted` field to 1
    $sql = "UPDATE job_listings SET isDeleted = 1 WHERE job_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $job_id);

    if ($stmt->execute()) {
        // Redirect back to the job listing page with success message
        header("Location: view_job.php?status=deleted");
        exit();
    } else {
        // Handle errors
        echo "Error: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>
