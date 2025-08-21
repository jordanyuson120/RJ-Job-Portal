<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Postings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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
            font-size: 16px;
            color: #555;
        }

        .rating {
            color: #f39c12;
            font-size: 16px;
        }

        .location, .salary {
            font-size: 14px;
            color: #777;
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

    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">
            <p>JM Job Portal</p>
        </div>
        <div class="icons">
            <i class="fa fa-comment"></i>
            <i class="fa fa-bell"></i>
            <i class="fa fa-user-circle"></i>
            <div class="divider"></div>
        </div>
    </div>

    <h2 style="text-align: center; padding-top:30px; color: #333;">Job Details</h2>
    
    <?php
    require_once '../connection.php';

    // Query to fetch all job listings
    $sql = "SELECT * FROM job_listings";
    $result = mysqli_query($conn, $sql);

    // Check if query was successful and there are job listings
    if ($result && mysqli_num_rows($result) > 0) {
        // Loop through the job listings and display them
        while ($row = mysqli_fetch_assoc($result)) {
            // Format the created_at timestamp
            $createdAt = new DateTime($row['created_at']);
            $formattedDate = $createdAt->format('F j, Y \a\t g:i A');
    ?>
    
    <div class="job-container">
        <div class="job-post">
            <h2>Job Title: <?php echo $row['job_title']; ?></h2>
            <div class="company">Company: <?php echo $row['company']; ?> <span class="rating">3.5 &#9733;</span></div>
            <div class="location">Location: <?php echo $row['location']; ?></div>
            <div class="salary">Salary: <?php echo $row['salary']; ?></div>
            <br>
            <a href="#" class="apply">Apply Now</a>
        </div>

        <hr>

        <div class="job-details-section">
            <h3>Job Details</h3>
            <p><strong>Pay:</strong> <?php echo $row['salary']; ?></p>
            <p><strong>Schedule:</strong> <?php echo $row['schedule']; ?></p>
            <p><strong>Location:</strong> <?php echo $row['location']; ?></p>
            
            <h3>Full Job Description</h3>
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
        echo '<p>No job listings found or query failed.</p>';
    }

    // Close the database connection
    mysqli_close($conn);
    ?>

</body>
</html>
