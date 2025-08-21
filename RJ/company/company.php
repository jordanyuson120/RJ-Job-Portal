<?php
require_once '../connection.php';
session_start();

// Query to count jobs
$jobs_query = "SELECT COUNT(*) AS total_jobs FROM job_listings";
$jobs_result = $conn->query($jobs_query);
$jobs_count = $jobs_result->fetch_assoc()['total_jobs'];

// Query to count pending applicants
$pending_query = "SELECT COUNT(*) AS total_pending FROM applications WHERE status = 'pending'";
$pending_result = $conn->query($pending_query);
$pending_count = $pending_result->fetch_assoc()['total_pending'];

// Query to count accepted applicants
$accepted_query = "SELECT COUNT(*) AS total_accepted FROM applications WHERE status = 'accepted'";
$accepted_result = $conn->query($accepted_query);
$accepted_count = $accepted_result->fetch_assoc()['total_accepted'];

// Query to count rejected applicants
$rejected_query = "SELECT COUNT(*) AS total_rejected FROM applications WHERE status = 'rejected'";
$rejected_result = $conn->query($rejected_query);
$rejected_count = $rejected_result->fetch_assoc()['total_rejected'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #eef2f7;
            display: flex;
        }

        .sidebar {
            height: 100vh;
            width: 250px;
            background-color: #1e293b;
            color: #fff;
            display: flex;
            flex-direction: column;
            padding-top: 20px;
            position: fixed;
        }

        .sidebar h3 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 24px;
            font-weight: bold;
        }

        .sidebar a {
            color: #94a3b8;
            padding: 15px 20px;
            text-decoration: none;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background-color: #475569;
            color: #f8fafc;
        }

        .sidebar a.active {
            background-color: #334155;
            color: #f8fafc;
        }

        .logout {
            margin-top: auto;
            padding: 20px;
            text-align: center;
        }

        .logout a {
            color: #f43f5e;
            font-size: 18px;
            text-decoration: none;
            transition: 0.3s;
        }

        .logout a:hover {
            color: #dc2626;
        }

        .content {
            margin-left: 250px;
            padding: 40px;
            width: 100%;
        }

        .content h1 {
            font-size: 32px;
            color: #1e293b;
            margin-bottom: 20px;
        }

        .content p {
            font-size: 18px;
            color: #64748b;
        }

        .stats {
            display: flex;
            gap: 20px;
            margin-top: 30px;
        }

        .stat-card {
            flex: 1;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: 0.3s;
        }

        

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.2);
        }

        .stat-card h2 {
            font-size: 36px;
            color: #1e293b;
            margin-bottom: 10px;
        }

        .stat-card p {
            font-size: 16px;
            color: #64748b;
        }

       
        .stats a {
            text-decoration:none;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>JM Job Portal</h3>
    <a href="company.php" class="active"><i class="fa fa-home"></i> Dashboard</a>
    <a href="add_job.php"><i class="fa fa-briefcase"></i> Add Jobs</a>
    <a href="view_job.php"><i class="fa fa-eye"></i> View Jobs</a>
    <a href="applicants.php"><i class="fa fa-hourglass-half"></i> Pending Applicants</a>
    <a href="approved_applicants.php"><i class="fa fa-check-circle"></i> Accepted Applicants</a>
    <a href="rejected_applicants.php"><i class="fa fa-times-circle"></i> Rejected Applicants</a>
    <div class="logout">
        <a href="#" id="logoutLink"><i class="fa fa-power-off"></i> Logout</a>
    </div>
</div>

<div class="content">
    <h1>Welcome to the Dashboard</h1>
    <p>Manage your job postings and monitor application statuses effectively.</p>

    
    <div class="stats">
    <a href="view_job.php">
        <div class="stat-card">
            <h2><?php echo $jobs_count; ?></h2>
            <p>Total Jobs</p>
            </a>
        </div>

        <div class="stat-card">
        <a href="applicants.php">
            <h2><?php echo $pending_count; ?></h2>
            <p>Pending Applicants</p>
            </a>
        </div>
        <div class="stat-card">
        <a href="approved_applicants.php">
            <h2><?php echo $accepted_count; ?></h2>
            <p>Accepted Applicants</p>
            </a>
        </div>
        <div class="stat-card">
        <a href="rejected_applicants.php">
            <h2><?php echo $rejected_count; ?></h2>
            <p>Rejected Applicants</p>
            </a>
        </div>
    </div>
</div>

<script>
    // Logout confirmation
    document.getElementById("logoutLink").addEventListener("click", function(event) {
        event.preventDefault();
        if (confirm("Are you sure you want to log out?")) {
            window.location.href = "../logout.php";
        }
    });
</script>
</body>
</html>
