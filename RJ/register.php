<?php
require_once 'connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $lastname = $conn->real_escape_string($_POST['lastname']);
    $firstname = $conn->real_escape_string($_POST['firstname']);
    $phone_number = $conn->real_escape_string($_POST['phone_number']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']); // Store plain password
    $confirm_password = $_POST['confirm_password']; // Capture usertype

    // Check if passwords match
    if ($password !== $confirm_password) {
        echo "<script>
            alert('Passwords do not match. Please try again.');
        </script>";
    } else {
        // Insert user into database with plain password
        $sql = "INSERT INTO users (lastname, firstname, phone_number, email, password) 
                VALUES ('$lastname', '$firstname', '$phone_number', '$email', '$password')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>
                alert('Registration successful! Please log in.');
                window.location.href = 'login.php';
            </script>";
            exit();
        } else {
            echo "<script>
                alert('Error: Unable to register. Please try again.');
            </script>";
        }
    }
}

$conn->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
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

form input {
    width: 96%;
    padding: 10px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
}
form input:focus {
    border: solid 1.5px #1877f2; /* Facebook blue color */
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
.check {
position:relative;
right:240px;
}
.terms p {
  padding-left:20px;
  position: relative;
  top:-52px;
}
    </style>
</head>
<body>
    <div class="container">
        <div class="form-section">
            <h1>Welcome To Job Search</h1>
            <p>Please fill your personal details</p>
            <form action="register.php" method="post">
            <label for="lastname">Lastname</label>
            <input type="text" id="lastname" name="lastname" required>

            <label for="firstname">Firstname</label>
            <input type="text" id="firstname" name="firstname"  required>

            <label for="phone_number">Phone Number</label>
            <input type="text" id="phone_number" name="phone_number"  required>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"  required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password"  required>

            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password"  required>

                <div class="terms">
                  <input type="checkbox" id="terms" name="terms" class="check" required>
                    <label for="terms">
                      <p>By registering you confirm that you accept the 
                        <a href="#">Terms & Conditions</a> and <a href="#">Privacy Policy</a></p>
                    </label>
                </div>
                
                <button type="submit">Register</button>
<br><br>
                <p style="text-align: center;">Already have an account? 
                    <a href="login.php" style="text-decoration: none; color:#e56700">Login</a></p>
            </form>
        </div>
        <div class="image-section">
            <img src="images/job-removebg-preview.png" alt="Doctors Illustration">
        </div>
    </div>


    <script>
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');

    confirmPassword.addEventListener('input', () => {
        if (confirmPassword.value !== password.value) {
            confirmPassword.setCustomValidity("Passwords do not match");
        } else {
            confirmPassword.setCustomValidity("");
        }
    });
</script>

</body>
</html>
