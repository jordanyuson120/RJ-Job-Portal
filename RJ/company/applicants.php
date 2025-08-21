<?php
require_once '../connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $applicationId = $_POST['application_id'];

    if (isset($_POST['accept'])) {
        $updateStatus = "UPDATE applications SET status = 'accepted' WHERE application_id = ?";
        $statusMessage = "accepted";
    } elseif (isset($_POST['reject'])) {
        $updateStatus = "UPDATE applications SET status = 'rejected' WHERE application_id = ?";
        $statusMessage = "rejected";
    }

    if (isset($updateStatus)) {
        $stmt = $conn->prepare($updateStatus);
        $stmt->bind_param("i", $applicationId);
        $stmt->execute();
        $stmt->close();

        // Redirect with status message
        header("Location: applicants.php?status=$statusMessage");
        exit();
    }
}

// Query to fetch all pending applications with user and job details
$sql = "SELECT 
            u.firstname,
            u.lastname,
            u.phone_number,
            u.email,
            a.application_id,
            a.address,
            a.resume_path,
            a.application_questions,
            a.experience,
            a.work_authorization,
            a.status,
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
            a.status = 'pending'";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applicants</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        /* Global Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .resume-container {
            margin-left:150px;
            display: flex;
            width: 800px;
            background-color: white;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            margin-bottom: 20px;
        }
        h1 {
            padding-left:15px;
        }

        .left-panel {
            width: 250px;
            background-color: #333;
            color: white;
            padding: 20px;
            border-radius: 10px 0 0 10px;
        }

        .left-panel h1 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .left-panel p {
            font-size: 16px;
            margin-bottom: 20px;
        }

        .left-panel .contact, .left-panel .skills {
            margin-top: 20px;
        }

        .left-panel .contact p, .left-panel .skills p {
            font-size: 14px;
            margin-bottom: 5px;
        }

        .right-panel {
            flex-grow: 1;
            padding: 20px;
        }

        .right-panel h2 {
            font-size: 22px;
            margin-bottom: 10px;
        }

        .right-panel ul {
            list-style-type: none;
        }

        .right-panel ul li {
            margin-bottom: 10px;
        }

        .right-panel .education ul li, .right-panel .experience ul li {
            font-size: 14px;
        }

        .right-panel .about {
            font-size: 14px;
            margin-bottom: 20px;
        }

        /* Skills Star Rating */
        .skills span {
            display: inline-block;
            color: #f4b400;
        }

        /* Buttons */
        .action-buttons {
            margin-top: 20px;
        }

        .action-buttons button {
            padding: 10px 20px;
            margin-right: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            color: white;
        }

        .accept {
            background-color: #4CAF50;
        }

        .reject {
            background-color: #f44336;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>JM Job Portal</h3>
    <a href="company.php" ><i class="fa fa-home"></i> Dashboard</a>
    <a href="add_job.php"><i class="fa fa-briefcase"></i> Add Jobs</a>
    <a href="view_job.php" ><i class="fa fa-eye"></i> View Jobs</a>
    <a href="applicants.php" class="active"><i class="fa fa-hourglass-half"></i> Pending Applicants</a>
    <a href="approved_applicants.php"><i class="fa fa-check-circle"></i> Accepted Applicants</a>
    <a href="rejected_applicants.php"><i class="fa fa-times-circle"></i> Rejected Applicants</a>
    <div class="logout">
        <a href="#" id="logoutLink"><i class="fa fa-power-off"></i> Logout</a>
    </div>
</div>

    <h1>Applicants for the Job</h1><br>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <div class="resume-container">
            <!-- Left Panel -->
            <div class="left-panel">
                <h1><?php echo $row['firstname'] . ' ' . $row['lastname']; ?></h1>

                <div class="contact">
                    <p><strong>Contact</strong></p>
                    <p>Phone Number: <?php echo $row['phone_number']; ?></p>
                    <p>Email Address: <?php echo $row['email']; ?></p>
                </div>

                <div class="skills">
                <p><strong>Resume in PDF:</strong></p>
                <p><a href="../RJ/User/uploads/<?php echo htmlspecialchars($row['resume_path']); ?>" download>Download Resume</a></p>
                </div>

                <div class="skills">
                    <p><strong>Address:</strong></p>
                    <p><?php echo $row['address']; ?></p>
                </div>
            </div>

            <!-- Right Panel -->
            <div class="right-panel">
                <div class="about">
                    <h2>Applying For: <?php echo $row['job_title']; ?></h2>
                </div>

                <div class="education">
                    <h3>Why are you interested in this role?</h3>
                    <p><?php echo $row['application_questions']; ?></p>
                </div>
<br>
                <div class="education">
                    <h3>Salary</h3>
                    <p><?php echo '$' . number_format($row['salary'], 2); ?></p>
                </div>
<br>
                <div class="experience">
                    <h3>Schedule</h3>
                    <p><?php echo $row['schedule']; ?></p>
                </div>

                <div class="action-buttons">
                <form method="POST" onsubmit="return confirmAction(this);">
                    <input type="hidden" name="application_id" value="<?php echo $row['application_id']; ?>">
                    <button type="submit" name="accept" class="accept">Accept</button>
                    <button type="submit" name="reject" class="reject">Reject</button>
                </form>
            </div>

            </div>
        </div>
    <?php } ?>


</body>
<script>
    // Confirmation prompt for Accept/Reject actions
    function confirmAction(form) {
        const action = form.querySelector("button[name='accept']") ? "Accept" : "Reject";
        return confirm(`Are you sure you want to ${action} this Applicant?`);
    }

    // Display status alerts
    const params = new URLSearchParams(window.location.search);
    const status = params.get("status");

    if (status === "accepted") {
        alert("Application has been accepted.");
    } else if (status === "rejected") {
        alert("Application has been rejected.");
    }
</script>

<script>
    // Logout confirmation
    document.getElementById("logoutLink").addEventListener("click", function(event) {
        event.preventDefault();
        if (confirm("Are you sure you want to log out?")) {
            window.location.href = "../logout.php";
        }
    });
</script>
</html>
