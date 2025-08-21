<?php
require_once 'connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $user_type = $conn->real_escape_string($_POST['usertype']); // Get user type from dropdown

    // Check credentials based on user type
    $sql = "SELECT * FROM users WHERE email = '$email' AND usertype = '$user_type'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {  // Check if query is successful and row is found
        session_start();
        $user = $result->fetch_assoc();

        // Check password match (optional if not hashed)
        if ($user['password'] === $password) {
            $_SESSION['email'] = $user['email'];
            $_SESSION['usertype'] = $user['usertype'];
            $_SESSION['user_id'] = $user['user_id']; // Store user_id in session

            // Redirect based on user type
            if ($user['usertype'] === 'company') {
                header("Location: company/company.php");
            } else {
                header("Location: User/user_home.php");
            }
            exit();
        } else {
            echo "<script>
                alert('Invalid password. Please try again.');
            </script>";
        }
    } else {
        echo "<script>
            alert('Invalid credentials. Please try again.');
        </script>";
    }
}

$conn->close();
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        /* Global Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f7fa;
        }

        .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            max-width: 1200px;
            margin: auto;
        }

        .form-section {
            flex: 1;
            max-width: 500px;
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        .form-section h1 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #333;
        }

        .form-section p {
            font-size: 16px;
            color: #666;
            margin-bottom: 20px;
        }

        form label {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
            color: #333;
        }

        form input, select {
            width: 96%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }
        select {
            width: 100%;
        }

        form input:focus , select:focus {
    border: solid 1.5px #1877f2;/* Facebook blue color */
    outline: none;
}


        form button {
            width: 100%;
            padding: 10px;
            background-color: #ff7f0e;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        form button:hover {
            background-color: #e56700;
        }

        .image-section {
            flex: 1;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .image-section img {
            width: 100%;
            max-width: 500px;
            height: auto;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-section">
            <h1>Login to Job Search</h1>
            <p>Enter your credentials to access your account</p>
            <form action="login.php" method="post">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"  required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password"  required>

            <label for="usertype">User Type</label>
            <select id="usertype" name="usertype" required>
                <option value="user">User</option>
                <option value="company">Company</option>
            </select>


            <button type="submit">Login</button>
            <br><br>
            <p style="text-align: center;">Don't have an account? 
                <a href="register.php" style="text-decoration: none; color:#e56700">Register</a>
            </p>
            </form>
        </div>
        <div class="image-section">
            <img src="images/job-removebg-preview.png" alt="Login Illustration">
        </div>
    </div>
</body>
</html>
