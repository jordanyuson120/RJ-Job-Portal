<?php
require_once '../connection.php';
session_start();

// Query to fetch all approved applicants
$sql = "SELECT 
            u.firstname,
            u.lastname,
            u.phone_number,
            u.email,
            a.application_id,
            a.address,
            a.resume_path,
            j.job_title,
            j.salary,
            j.schedule
        FROM 
            users u
        JOIN 
            applications a ON u.user_id = a.user_id
        JOIN 
            job_listings j ON a.job_id = j.job_id
        WHERE 
            a.status = 'accepted'";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approved Applicants</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        /* Global Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
                /* Sidebar styles */
                .sidebar {
            height: 100%;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #1e293b;
            color: #fff;
            padding-top: 20px;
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
            text-decoration:none;
        }

        .sidebar a.active {
            background-color: #334155;
            color: #f8fafc;

            
        }

        .logout {
            margin-top: auto;
            padding: 20px;
            text-align: center;
            position:absolute;
            bottom:1px;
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
        .sidebar h3 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 24px;
            font-weight: bold;
        }



        /* Content area */
        .content {
            margin-top: 100px;
            margin-left: 250px;
            padding: 20px;
        }

        .content h1 {
            color: #333;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        table th, table td {
            padding: 15px;
            text-align: left;
            border: 1px solid #ddd;
        }

        table th {
            background-color: #333;
            color: #fff;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        a {
            color: #007bff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>JM Job Portal</h3>
    <a href="company.php" ><i class="fa fa-home"></i> Dashboard</a>
    <a href="add_job.php"><i class="fa fa-briefcase"></i> Add Jobs</a>
    <a href="view_job.php" ><i class="fa fa-eye"></i> View Jobs</a>
    <a href="applicants.php"><i class="fa fa-hourglass-half"></i> Pending Applicants</a>
    <a href="approved_applicants.php"  class="active"><i class="fa fa-check-circle"></i> Accepted Applicants</a>
    <a href="rejected_applicants.php"><i class="fa fa-times-circle"></i> Rejected Applicants</a>
    <div class="logout">
        <a href="#" id="logoutLink"><i class="fa fa-power-off"></i> Logout</a>
    </div>
</div>

<!-- Content Area -->
<div class="content">
    <h1>Approved Applicants</h1>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Phone Number</th>
                <th>Email</th>
                <th>Address</th>
                <th>Job Title</th>
                <th>Salary</th>
                <th>Schedule</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['firstname'] . ' ' . $row['lastname']; ?></td>
                    <td><?php echo $row['phone_number']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['address']; ?></td>
                    <td><?php echo $row['job_title']; ?></td>
                    <td><?php echo '$' . number_format($row['salary'], 2); ?></td>
                    <td><?php echo $row['schedule']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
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
