<?php
require_once '../connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $job_id = $_POST['job_id'];
    $job_title = $_POST['job_title'];
    $company = $_POST['company'];
    $location = $_POST['location'];
    $salary = $_POST['salary'];
    $schedule = $_POST['schedule'];
    $experience_level = $_POST['experience_level'];

    $sql = "UPDATE job_listings SET 
                job_title = ?, 
                company = ?, 
                location = ?, 
                salary = ?, 
                schedule = ?, 
                experience_level = ? 
            WHERE job_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssi", $job_title, $company, $location, $salary, $schedule, $experience_level, $job_id);

    if ($stmt->execute()) {
        header('Location: view_job.php');
    } else {
        echo "Error updating job: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>
