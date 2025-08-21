<?php
require_once '../connection.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Get the search query from the form input
$search_query = isset($_GET['query']) ? trim($_GET['query']) : '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Add your CSS styles here (use styles from your main page for consistency) */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fa;
            color: #333;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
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
        .job-post .apply {
            background-color: #0066cc;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 4px;
            font-size: 16px;
            margin-top: 10px;
            display: inline-block;
        }
        .job-post .apply:hover {
            background-color: #005bb5;
        }
        .no-results {
            text-align: center;
            font-size: 18px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 style="text-align: center;">Search Results</h1>
        
        <?php
        if (!empty($search_query)) {
            // Prepare the search query to avoid SQL injection
            $sql = "SELECT * FROM job_listings WHERE isDeleted = 0 AND job_title LIKE ? ORDER BY created_at DESC";
            $stmt = $conn->prepare($sql);
            $search_term = '%' . $search_query . '%';
            $stmt->bind_param("s", $search_term);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                // Loop through and display job results
                while ($row = $result->fetch_assoc()) {
                    $createdAt = new DateTime($row['created_at']);
                    $formattedDate = $createdAt->format('F j, Y \a\t g:i A');
        ?>
        
        <div class="job-post">
            <h2><?php echo htmlspecialchars($row['job_title']); ?></h2>
            <p><strong>Company:</strong> <?php echo htmlspecialchars($row['company']); ?></p>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></p>
            <p><strong>Salary:</strong> ₱<?php echo number_format($row['salary'], 2); ?></p>
            <p><strong>Posted on:</strong> <?php echo $formattedDate; ?></p>
            <a href="apply_job.php?job_id=<?php echo $row['job_id']; ?>" class="apply">Apply Now</a>
        </div>
        <hr>

        <?php
                }
            } else {
                echo '<p class="no-results">No jobs found matching your search query.</p>';
            }
            $stmt->close();
        } else {
            echo '<p class="no-results">Please enter a search term to find jobs.</p>';
        }

        // Close the database connection
        $conn->close();
        ?>
    </div>
</body>
</html>
