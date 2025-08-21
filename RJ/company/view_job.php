<?php
require_once '../connection.php';

$sql = "SELECT * FROM job_listings WHERE isDeleted = 0";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>View Job Listings</title>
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


        .container {
            margin: 20px auto;
            margin-left:270px;
            padding: 20px;
            background-color: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            width: 80%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        table th {
            background-color: #4CAF50;
            color: white;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        .btn-add {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
            font-size: 16px;
        }

        .btn-add:hover {
            background-color: #45a049;
        }

        /* Styling for action buttons in the table */
.btn-edit, .btn-delete {
    color: white;
    padding: 6px 12px;
    text-decoration: none;
    border-radius: 5px;
    font-size: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin: 2px;
    min-width: 80px; /* Ensures uniform button sizes */
    text-align: center;
}

.btn-edit {
    background-color: #ffa500;
}

.btn-delete {
    background-color: #e60000;
}

.btn-edit:hover {
    background-color: #cc8400;
}

.btn-delete:hover {
    background-color: #cc0000;
}

/* Ensuring icons are aligned with text */
.btn-edit i, .btn-delete i {
    margin-right: 5px; /* Adds space between icon and text */
}

        #editModal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        #editModal .modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 20px;
            border-radius: 8px;
            width: 400px;
        }

        #editModal h3 {
            margin-bottom: 20px;
        }

        #editModal input, #editModal select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        #editModal button {
            padding: 10px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            margin-right: 10px;
        }

        #editModal button.save {
            background-color: green;
            color: white;
        }

        #editModal button.cancel {
            background-color: red;
            color: white;
        }

    </style>
</head>
<body>

<div class="sidebar">
    <h3>JM Job Portal</h3>
    <a href="company.php" ><i class="fa fa-home"></i> Dashboard</a>
    <a href="add_job.php"><i class="fa fa-briefcase"></i> Add Jobs</a>
    <a href="view_job.php" class="active"><i class="fa fa-eye"></i> View Jobs</a>
    <a href="applicants.php"><i class="fa fa-hourglass-half"></i> Pending Applicants</a>
    <a href="approved_applicants.php"><i class="fa fa-check-circle"></i> Accepted Applicants</a>
    <a href="rejected_applicants.php"><i class="fa fa-times-circle"></i> Rejected Applicants</a>
    <div class="logout">
        <a href="#" id="logoutLink"><i class="fa fa-power-off"></i> Logout</a>
    </div>
</div>

<div class="container">
    <h2>Job Listings</h2>

    <!-- Add Job Button -->
    <a href="add_job.php" class="btn-add"><i class="fa fa-plus"></i> Add Job</a>

    <!-- Job Listings Table -->
    <table>
        <thead>
            <tr>
                <th>Job Title</th>
                <th>Company</th>
                <th>Location</th>
                <th>Salary</th>
                <th>Schedule</th>
                <th>Experience Level</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['job_title']); ?></td>
                        <td><?php echo htmlspecialchars($row['company']); ?></td>
                        <td><?php echo htmlspecialchars($row['location']); ?></td>
                        <td><?php echo htmlspecialchars($row['salary']); ?></td>
                        <td><?php echo htmlspecialchars($row['schedule']); ?></td>
                        <td><?php echo htmlspecialchars($row['experience_level']); ?></td>
                        <td>
                            <a href="edit_job.php?job_id=<?php echo htmlspecialchars($row['job_id']); ?>" class="btn-edit"><i class="fa fa-edit"></i> Edit</a>
                            <a href="delete_job.php?job_id=<?php echo htmlspecialchars($row['job_id']); ?>" 
                            class="btn-delete" 
                            onclick="return confirm('Are you sure you want to delete this job?');">
                            <i class="fa fa-trash"></i> Delete
                            </a>
   </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">No job listings found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>



<!-- Edit Job Modal -->
<div id="editModal">
    <div class="modal-content">
        <h3>Edit Job</h3>
        <form id="editForm" method="POST" action="update_job.php">
            <input type="hidden" name="job_id" id="jobId">
            <div>
                <label>Job Title:</label>
                <input type="text" name="job_title" id="jobTitle" required>
            </div>
            <div>
                <label>Company:</label>
                <input type="text" name="company" id="company" required>
            </div>
            <div>
                <label>Location:</label>
                <input type="text" name="location" id="location" required>
            </div>
            <div>
                <label>Salary:</label>
                <input type="number" name="salary" id="salary" required>
            </div>
            <div>
                <label>Schedule:</label>
                <input type="text" name="schedule" id="schedule" required>
            </div>
            <div>
                <label>Experience Level:</label>
                <select name="experience_level" id="experienceLevel" required>
                    <option value="Junior">Junior</option>
                    <option value="Mid">Mid</option>
                    <option value="Senior">Senior</option>
                    <option value="Lead">Lead</option>
                </select>
            </div>
            <div style="margin-top: 10px;">
                <button type="submit" class="save">Save Changes</button>
                <button type="button" class="cancel" id="closeModal">Cancel</button>
            </div>
        </form>
    </div>
</div>


<script>
    const editButtons = document.querySelectorAll('.btn-edit');
    const modal = document.getElementById('editModal');
    const closeModal = document.getElementById('closeModal');

    editButtons.forEach(button => {
        button.addEventListener('click', (event) => {
            event.preventDefault();
            const row = button.closest('tr');
            const jobId = button.href.split('=')[1]; // Extract job_id from URL

            // Fill modal with job data
            document.getElementById('jobId').value = jobId;
            document.getElementById('jobTitle').value = row.children[0].textContent.trim();
            document.getElementById('company').value = row.children[1].textContent.trim();
            document.getElementById('location').value = row.children[2].textContent.trim();
            document.getElementById('salary').value = row.children[3].textContent.trim();
            document.getElementById('schedule').value = row.children[4].textContent.trim();
            document.getElementById('experienceLevel').value = row.children[5].textContent.trim();

            modal.style.display = 'block';
        });
    });

    closeModal.addEventListener('click', () => {
        modal.style.display = 'none';
    });

    // Close modal when clicking outside
    window.addEventListener('click', (event) => {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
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

<?php
$conn->close();
?>
