<?php
require_once '../connection.php';
session_start();

// Ensure the session is set
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Session expired. Please log in again.'); window.location.href = 'login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$job_id = isset($_GET['job_id']) ? (int)$_GET['job_id'] : 0;

// Validate job ID
if (!$job_id) {
    echo "Invalid job ID.";
    exit;
}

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

// Check if the user has already applied for this job
$sql_check = "SELECT * FROM applications WHERE user_id = ? AND job_id = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("ii", $user_id, $job_id);
$stmt_check->execute();
$result_check = $stmt_check->get_result();

if ($result_check->num_rows > 0) {
    // User already applied
    echo "<script>alert('You can only apply for this job once!'); window.location.href = 'user_home.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize inputs
    $address = htmlspecialchars(trim($_POST['address']));
    $experience = htmlspecialchars(trim($_POST['experience']));
    $questions = htmlspecialchars(trim($_POST['questions']));
    $work_authorization = isset($_POST['authorization']) ? 1 : 0;

    // Handle file upload
    if (!isset($_FILES['resume']) || $_FILES['resume']['error'] !== UPLOAD_ERR_OK) {
        echo "Error uploading resume.";
        exit;
    }

    $resume_path = 'uploads/' . basename($_FILES['resume']['name']);
    if (!file_exists('uploads')) {
        mkdir('uploads', 0755, true);
    }
    if (!move_uploaded_file($_FILES['resume']['tmp_name'], $resume_path)) {
        echo "Failed to save uploaded resume.";
        exit;
    }

    // Insert data
    $sql = "INSERT INTO applications (address, experience, resume_path, application_questions, work_authorization, user_id, job_id)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo "Error preparing statement: " . $conn->error;
        exit;
    }

    $stmt->bind_param("ssssiii", $address, $experience, $resume_path, $questions, $work_authorization, $user_id, $job_id);

    if ($stmt->execute()) {
        echo "<script>alert('Application submitted successfully!'); window.location.href = 'history.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Fetch user details
$sql_user = "SELECT lastname, firstname, email, phone_number FROM users WHERE user_id = ?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

if ($result_user->num_rows > 0) {
    $user = $result_user->fetch_assoc();
} else {
    echo "<script>alert('User not found. Please log in again.'); window.location.href = 'login.php';</script>";
    exit;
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
            margin-bottom:50px;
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

        .form-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #0066cc;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        input[type="file"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            outline:none;
        }

        textarea {
            resize: vertical;
        }

        .form-check {
            display: flex;
            align-items: center;
        }

        .form-check input {
            margin-right: 10px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #0066cc;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
        }

        button:hover {
            background-color: #005bb5;
            cursor: pointer;
        }

        .optional {
            font-size: 0.9em;
            color: #666;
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
    <div class="form-container">
        <a href="user_home.php">Back</a>
        <h2>Job Application</h2>
        <form action="apply_job.php?job_id=<?php echo $job_id; ?>" method="POST" enctype="multipart/form-data">
            <!-- User Details -->
            <div class="form-group">
                <label for="lastname">Lastname</label>
                <input type="text" id="lastname" name="lastname" value="<?php echo htmlspecialchars($user['lastname']); ?>" required readonly>
            </div>

            <div class="form-group">
                <label for="firstname">Firstname</label>
                <input type="text" id="firstname" name="firstname" value="<?php echo htmlspecialchars($user['firstname']); ?>" required readonly>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required readonly>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone_number']); ?>" required readonly>
            </div>

            <!-- Other form fields -->
            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" placeholder="Enter your address" required>
            </div>

            <div class="form-group">
                <label for="experience">Work Experience</label>
                <textarea id="experience" name="experience" rows="4" placeholder="Provide details of your work experience" required></textarea>
            </div>

            <!-- Documents -->
            <div class="form-group">
                <label for="resume">Resume (PDF, DOCX, Max 5MB)</label>
                <input type="file" id="resume" name="resume" accept=".pdf, .docx" required>
            </div>

            <!-- Application Questions -->
            <div class="form-group">
                <label for="questions">Why are you interested in this role?</label>
                <textarea id="questions" name="questions" rows="4" placeholder="Provide your answer" required></textarea>
            </div>

            <!-- Work Authorization -->
            <div class="form-check">
                <input type="checkbox" id="authorization" name="authorization" value="yes" required>
                <label for="authorization">I confirm that I am legally eligible to work in this location.</label>
            </div>

            <button type="submit">Submit Application</button>
        </form>
    </div>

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
