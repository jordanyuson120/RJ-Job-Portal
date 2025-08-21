<?php
require_once '../connection.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location:../login.php");
    exit; // Or redirect to login page
}

$user_id = $_SESSION['user_id']; // Now it will work because the session variable is set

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




$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Postings</title>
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

        .job-container {
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            margin-bottom:60px;
        }

        .job-container:hover {
            box-shadow: 0px 6px 18px rgba(0, 0, 0, 0.2);
        }

        .job-post {
            padding: 15px 0;
            border-bottom: 1px solid #e6e6e6;
        }

        .job-post:last-child {
            border-bottom: none;
        }

        .job-post h2 {
            font-size: 22px;
            color: #333;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .company {
            font-size: 17px;
            padding-bottom: 10px;
            color: #555;
        }

        .rating {
            color: #f39c12;
            font-size: 16px;
        }

        .job-post .tags {
            display: flex;
            gap: 12px;
            margin-top: 10px;
        }

        .job-post .tags span {
            background-color: #f2f3f5;
            padding: 6px 15px;
            font-size: 13px;
            border-radius: 20px;
            color: #333;
            font-weight: 600;
        }

        .job-post .apply {
            background-color: #0066cc;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 4px;
            font-size: 16px;
            margin-top: 20px;
            display: inline-block;
            text-align: center;
        }

        .job-post .apply:hover {
            background-color: #005bb5;
            text-decoration: none;
        }

        .job-post .active-time {
            font-size: 13px;
            color: #aaa;
            margin-top: 5px;
        }

        .job-details-section {
            margin-top: 30px;
        }

        .job-details-section h3 {
            font-size: 18px;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .job-details-section p {
            font-size: 14px;
            color: #555;
            margin-bottom: 10px;
        }

        hr {
            border: 1px solid #f0f0f0;
            margin: 20px 0;
        }
        .location {
            color: #555;
        }
        .salary , .schedule , .created-at {
            padding-top:10px;
            color: #555;
        }
        .job-details-section p {
            font-size:17px;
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
        .search {
            width:80vh;
            padding-top:8px;
            padding-bottom:8px;
            border-radius:20px;
            border:solid .5px gray;
            padding-left:50px;
            outline:none;
            box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);
            border:none;
            
        }

        .search:focus {
            border: solid 1px orange;
        }


    </style>
</head>
<body>
<div class="navbar">
        <div class="logo">
            <p>JM Job Portal</p>
        </div>

        <div class="search-bar">
        <form action="" method="get">
            <i class="fa fa-search" style="color:gray;
            position:relative;
            left:40px;
           top:1px;
            "></i>
            <input type="text" name="search" class="search" placeholder="Search job titles..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" />
        </form>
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

    <h1 style="text-align: center; padding-top:30px; color: #333;">Job for you</h1>
    
    <?php
require_once '../connection.php';

// Capture the search term if provided
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Modify the SQL query to filter job listings based on the search term
$sql = "SELECT * FROM job_listings WHERE isDeleted = 0 AND job_title LIKE ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$searchTerm = '%' . $search . '%'; // Use wildcards for partial match
$stmt->bind_param("s", $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

// Check if query was successful and there are job listings
if ($result && $result->num_rows > 0) {
    // Loop through the job listings and display them
    while ($row = $result->fetch_assoc()) {
        // Format the created_at timestamp
        $createdAt = new DateTime($row['created_at']);
        $formattedDate = $createdAt->format('F j, Y \a\t g:i A');
?>

<div class="job-container">
    <div class="job-post">
        <h2><?php echo $row['job_title']; ?></h2>
        <div class="company">Company: <?php echo $row['company']; ?> <span class="rating">3.5 &#9733;</span></div>
        <div class="location">
            <i class="fa fa-map-marker" aria-hidden="true"></i> <?php echo $row['location']; ?>
        </div>
        <div class="salary">
            <i class="fa fa-money" aria-hidden="true"></i> ₱<?php echo number_format($row['salary'], 2); ?>
        </div>
        <div class="schedule">
            <i class="fa fa-clock" aria-hidden="true"></i> <?php echo $row['schedule']; ?>
        </div>
        <div class="created-at">
            <i class="fa fa-calendar" aria-hidden="true"></i> Posted on: <?php echo $formattedDate; ?>
        </div>

        <br>
        <a href="apply_job.php?job_id=<?php echo $row['job_id']; ?>" class="apply">Apply Now</a>
    </div>

    <hr>

    <div class="job-details-section">
        <h2>Full Job Description</h2><br>
        <p><strong>Job Title:</strong> <?php echo $row['job_title']; ?></p>
        <p><strong>Experience Level:</strong> <?php echo $row['experience_level']; ?></p>
        <p><strong>About the Role:</strong> <?php echo $row['about_the_role']; ?></p>
        <p><strong>Responsibilities:</strong> <?php echo $row['responsibilities']; ?></p>
        <p><strong>Qualifications:</strong> <?php echo $row['qualifications']; ?></p>
    </div>
</div>

<?php
    }
} else {
    echo '<p>No job listings found matching your search.</p>';
}

$stmt->close();
$conn->close();
?>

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
