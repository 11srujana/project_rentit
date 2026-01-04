<?php
include("db.php");

if (isset($_POST['signup'])) {

    $username = $_POST['username'];
    $email    = $_POST['email'];
    $mobile   = $_POST['mobile'];
    $dob      = $_POST['dob'];
    $gender   = $_POST['gender'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO signup (username, email, mobile_number, dob, gender, password)
            VALUES ('$username', '$email', '$mobile', '$dob', '$gender', '$password')";

    if (mysqli_query($conn, $sql)) {
        $message = "<p class='success'>Signup successful!</p>";
    } else {
        $message = "<p class='error'>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Signup</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #232425ff, #c4c1c7ff);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .signup-box {
            background: #fff;
            padding: 30px;
            width: 350px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .signup-box h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .signup-box input,
        .signup-box select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        .signup-box input[type="submit"] {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .success {
            text-align: center;
            color: green;
        }

        .error {
            text-align: center;
            color: red;
        }

        .profile-link {
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<div class="signup-box">

<h2>Signup</h2>

<form method="POST">
    Username:
    <input type="text" name="username" required>

    Email:
    <input type="email" name="email" required>

    Mobile Number:
    <input type="text" name="mobile" required>

    Date of Birth:
    <input type="date" name="dob" required>

    Gender:
    <select name="gender" required>
        <option value="">Select</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
    </select>

    Password:
    <input type="password" name="password" required>

    <input type="submit" name="signup" value="Sign Up">
</form>

<?php
if (isset($message)) {
    echo $message;

    // ✅ ONLY ADDITION (LINK TO PROFILE)
    if (strpos($message, 'successful') !== false) {
        echo "<div class='profile-link'>
                <a href='profile.php'>Go to Profile</a>
              </div>";
    }
}
?>

</div>

</body>
</html>
