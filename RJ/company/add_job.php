<?php
require_once '../connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $job_title = mysqli_real_escape_string($conn, $_POST['job_title']);
    $company = mysqli_real_escape_string($conn, $_POST['company']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $salary = mysqli_real_escape_string($conn, $_POST['salary']);
    $schedule = mysqli_real_escape_string($conn, $_POST['schedule']);
    $experience_level = mysqli_real_escape_string($conn, $_POST['experience_level']);
    $about_the_role = mysqli_real_escape_string($conn, $_POST['about_the_role']);
    $responsibilities = mysqli_real_escape_string($conn, $_POST['responsibilities']);
    $qualifications = mysqli_real_escape_string($conn, $_POST['qualifications']);

    // Prepare the SQL statement
    $sql = "INSERT INTO job_listings (job_title, company, location, salary, schedule, experience_level, about_the_role, responsibilities, qualifications)
            VALUES ('$job_title', '$company', '$location', '$salary', '$schedule', '$experience_level', '$about_the_role', '$responsibilities', '$qualifications')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('New job listing added successfully!');
        window.location.href = 'view_job.php';
        </script>";

    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Add Job Listing</title>
    <style>
        /* Reset default margin and padding */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', sans-serif;
            background-color: #eef2f7;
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



        .content-container {
            margin-left:500px;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 500px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
        }

        input, select, textarea, button {
            width: 100%;
            padding: 10px;
            margin: 10px 0 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }

        textarea {
            resize: vertical;
        }


        /* Style for readonly inputs */
        input[readonly] {
            background-color: #f0f0f0;
            cursor: not-allowed;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>JM Job Portal</h3>
    <a href="company.php" ><i class="fa fa-home"></i> Dashboard</a>
    <a href="add_job.php" class="active"><i class="fa fa-briefcase"></i> Add Jobs</a>
    <a href="view_job.php"><i class="fa fa-eye"></i> View Jobs</a>
    <a href="applicants.php"><i class="fa fa-hourglass-half"></i> Pending Applicants</a>
    <a href="approved_applicants.php"><i class="fa fa-check-circle"></i> Accepted Applicants</a>
    <a href="rejected_applicants.php"><i class="fa fa-times-circle"></i> Rejected Applicants</a>
    <div class="logout">
        <a href="#" id="logoutLink"><i class="fa fa-power-off"></i> Logout</a>
    </div>
</div>

<!-- Main Content Area -->
<div class="content-container">
    <h2>Add New Job Listing</h2>

    <form method="POST" action="add_job.php">
        <label for="job_title">Job Title</label>
        <input type="text" id="job_title" name="job_title" required>

        <label for="company">Company</label>
        <input type="text" id="company" name="company" value="RJ Company" readonly>

        <label for="location">Location</label>
        <input type="text" id="location" name="location" value="Daanbantayan" readonly>

        <label for="salary">Salary</label>
        <input type="number" id="salary" name="salary" step="0.01" required>

        <label for="schedule">Schedule</label>
        <input type="text" id="schedule" name="schedule" required>

        <label for="experience_level">Experience Level</label>
        <select id="experience_level" name="experience_level" required>
            <option value="" disabled selected>Select Experience Level</option>
            <option value="Junior">Junior</option>
            <option value="Mid">Mid</option>
            <option value="Senior">Senior</option>
            <option value="Lead">Lead</option>
        </select>

        <label for="about_the_role">About the Role</label>
        <textarea id="about_the_role" name="about_the_role" rows="4" required></textarea>

        <label for="responsibilities">Responsibilities</label>
        <textarea id="responsibilities" name="responsibilities" rows="4" required></textarea>

        <label for="qualifications">Qualifications</label>
        <textarea id="qualifications" name="qualifications" rows="4" required></textarea>

        <!-- Hidden user ID (replace with actual logged-in user ID) -->
        <input type="hidden" name="user_id" value="1">

        <button type="submit">Add Job Listing</button>
    </form>
</div>

<script>
    // JavaScript to set default values for About the Role, Responsibilities, and Qualifications based on job title
    document.getElementById('job_title').addEventListener('change', function() {
        var jobTitle = this.value.toLowerCase();
        
        var aboutTheRole = '';
        var responsibilities = '';
        var qualifications = '';

        if (jobTitle.includes('developer')) {
            aboutTheRole = 'As a developer, you will work on building scalable applications.';
            responsibilities = 'Develop, test, and maintain code for software applications.';
            qualifications = 'Bachelor\'s degree in Computer Science or related field.';
        } else if (jobTitle.includes('designer')) {
            aboutTheRole = 'As a designer, you will focus on creating visually appealing user interfaces.';
            responsibilities = 'Collaborate with the team to design user-friendly websites and apps.';
            qualifications = 'Experience in UI/UX design and proficiency with design tools.';
        } else {
            aboutTheRole = 'Job description will be provided.';
            responsibilities = 'Responsibilities will be outlined based on the role.';
            qualifications = 'Qualifications will be outlined based on the role.';
        }

        document.getElementById('about_the_role').value = aboutTheRole;
        document.getElementById('responsibilities').value = responsibilities;
        document.getElementById('qualifications').value = qualifications;
    });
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

</body>
</html>
