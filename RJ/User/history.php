<?php
// Start the session
session_start();

// Include your database connection file (adjust path as needed)
include('../connection.php'); // This assumes you have a separate file for the database connection

// Assuming user ID is stored in session
$user_id = $_SESSION['user_id']; 


// Query to get the user's first and last name
$sql = "SELECT firstname, lastname FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);

// Check if the query was prepared successfully
if ($stmt === false) {
    die('MySQL prepare error: ' . $conn->error); // Display MySQL error
}

$stmt->bind_param("i", $user_id); // Bind the user ID parameter
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $first_name = $user['firstname'];
    $last_name = $user['lastname'];
} else {
    $first_name = 'User';
    $last_name = 'Not Found';
}

$stmt->close();

// Fetch the user's current job application with a pending status from the database
$sql = "SELECT jl.job_title, jl.company, jl.location, jl.salary, jl.schedule, a.status 
        FROM applications a
        JOIN job_listings jl ON a.job_id = jl.job_id
        WHERE a.user_id = ? AND a.status = 'pending'"; // Adjust the query as needed

// Check if the connection is established
if ($conn) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id); // Bind the user ID parameter
    $stmt->execute();
    $result = $stmt->get_result();

    // Instead of exiting, check if no results are found and handle the message
    if ($result->num_rows === 0) {
      $noPendingMessage = "No pending job application found.";
  }
} else {
    die("Connection failed: " . mysqli_connect_error());
}

// Query to get the count of pending or approved applications
$app_status_sql = "SELECT 
                      COUNT(*) AS app_count 
                   FROM 
                      applications 
                   WHERE 
                      user_id = ? AND (status = 'pending' OR status = 'accepted')";
$status_stmt = $conn->prepare($app_status_sql);

if ($status_stmt) {
    $status_stmt->bind_param("i", $user_id);
    $status_stmt->execute();
    $status_result = $status_stmt->get_result();
    $status_data = $status_result->fetch_assoc();
    $application_count = $status_data['app_count'] ?? 0; // Default to 0 if null
    $status_stmt->close();
} else {
    $application_count = 0; // Fallback if the query fails
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Application History</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fa;
            color: #333;
        }

        .navbar {
            height: 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background-color: #ffffff;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .navbar p {
            font-size: 20px;
            font-weight: bold;
        }

        .navbar .logo img {
            height: 40px;
        }

        .navbar .icons {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .navbar .icons i {
            font-size: 20px;
            color: #555;
            cursor: pointer;
        }

        .navbar .divider {
            height: 20px;
            width: 1px;
            background-color: #ccc;
            margin: 0 10px;
        }
        .status {
            font-size: 20px;
            font-weight: bold;
            color: red;
        }

        .approved {
            color: green;
        }

        .pending {
            color: red;
        }

        .job-container {
            max-width: 600px;
            margin: 30px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .job-details {
            margin-bottom: 20px;
        }

        /* Dropdown menu styles */
        .dropdown-menu {
            display: none;
            position: absolute;
            top: 50px;
            right: 0;
            background-color: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            overflow: hidden;
            z-index: 1000;
            width:20%;
        }

        .dropdown-menu a {
            display: block;
            padding: 10px 20px;
            text-decoration: none;
            color: #333;
            background-color: #fff;
            transition: background-color 0.3s;
        }

        .dropdown-menu a:hover {
            background-color: #f4f4f4;
        }

        .icons i {
            padding-right:10px;
        }

        .status-header {
            display: flex;
            gap: 20px;
            align-items: center;
            justify-content:center;
            padding-top:40px;
        }

        .status {
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
        }

        .status.pending {
            font-size:25px;
            padding-right:80px;
            color: red;
        }

        .status.approved {
            font-size:25px;
            color: black;
            padding-left:80px;
        }
    </style>
</head>

<div class="navbar">
    <div class="logo">
        <p>JM Job Portal</p>
    </div>
    <div class="icons">
    <a href="history.php" style="position: relative;">
    <i class="fa fa-history" id="history-icon" style="font-size:25px; cursor: pointer;" title="History"></i>
    <!-- Badge -->
    <?php if ($application_count > 0): ?>
        <span style="
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: red;
            color: white;
            border-radius: 50%;
            padding: 2px 7px;
            font-size: 12px;
            font-weight: bold;
        ">
            <?php echo $application_count; ?>
        </span>
    <?php endif; ?>
</a>
       
        <i class="fa fa-user-circle" id="profile-icon" style="font-size:25px;"></i>
        <!-- Dropdown Menu -->
        <div class="dropdown-menu" id="profile-menu">
        <p style="padding:10px; font-weight:bold; text-align:center;"><?php echo $first_name . ' ' . $last_name; ?></p>
            <a href="#" id="logout-link">
                <i class="fa fa-power-off" aria-hidden="true"></i> Logout
            </a>
        </div>
    </div>
</div>

<body>
<a href="user_home.php" style="text-align:center; font-size:20px; position:relative; left:27%;" >Back</a>
    <h1 style="text-align:center">Job Application History</h1>
    <div class="status-header">
        <a href="history.php" style="text-decoration:none"><p class="status pending">Pending</p></a>
        <a href="approved_history.php" style="text-decoration:none"><p class="status approved">Approved</p></a>
    </div>
    <?php if (isset($noPendingMessage)): ?>
        <div class="no-approved-message" style="text-align:center; color: red; font-weight: bold; padding-top:50px;">
            <?php echo $noPendingMessage; ?>
        </div>
        <?php else: ?>
        <?php while ($job = $result->fetch_assoc()): ?>
        <div class="job-container" id="job-container">
            <div class="job-details">
                <h2>Job Title: <?php echo htmlspecialchars($job['job_title']); ?></h2>
                <p>Company: <?php echo htmlspecialchars($job['company']); ?></p>
                <p>Location: <?php echo htmlspecialchars($job['location']); ?></p>
                <p>Salary: PHP <?php echo number_format($job['salary'], 2); ?></p>
                <p>Schedule: <?php echo htmlspecialchars($job['schedule']); ?></p>
            </div>

            <!-- Status Section -->
            <div class="status" id="status">
               <span style="color:black;">Status: </span> <span id="status-text" class="pending"><?php echo htmlspecialchars($job['status']); ?></span>
            </div>
        </div>
        <?php endwhile; ?>
    <?php endif; ?>

    <script>
        // JavaScript for dropdown menu
        const profileIcon = document.getElementById('profile-icon');
        const profileMenu = document.getElementById('profile-menu');
        const logoutLink = document.getElementById('logout-link');

        profileIcon.addEventListener('click', () => {
            // Toggle the dropdown menu visibility
            profileMenu.style.display = profileMenu.style.display === 'block' ? 'none' : 'block';
        });

        // Hide the dropdown when clicking outside
        document.addEventListener('click', (event) => {
            if (!profileIcon.contains(event.target) && !profileMenu.contains(event.target)) {
                profileMenu.style.display = 'none';
            }
        });

        logoutLink.addEventListener('click', (event) => {
            event.preventDefault(); // Prevent default link behavior
            const confirmLogout = confirm('Are you sure you want to logout?');
            if (confirmLogout) {
                window.location.href = '../logout.php'; // Redirect to logout page
            }
        });
    </script>
</body>
</html>
