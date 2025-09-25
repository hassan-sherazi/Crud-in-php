<?php
require 'config.php';

// Validate and sanitize ID from GET
$getid = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch existing user data
$fquery = "SELECT * FROM `signup` WHERE id = $getid";
$data = mysqli_query($connect, $fquery);
$fetch = mysqli_fetch_assoc($data);

// Pre-fill values
$getname = $fetch['name'] ?? '';
$getemail = $fetch['email'] ?? '';

// Handle update form submission
if (isset($_POST['updatebtn'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    // Simple validation (you can expand this)
    if (!empty($name) && !empty($email)) {
        $squery = "UPDATE `signup` SET `name` = '$name', `email` = '$email' WHERE id = $getid";
        mysqli_query($connect, $squery);
        header("Location: main.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Form</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .signup-form label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }

        .signup-form input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

        .signup-form input:focus {
            border-color: #5b9bd5;
            outline: none;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Update User</h2>
        <form action="" method="POST" class="signup-form">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($getname); ?>">

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($getemail); ?>">

            <button type="submit" name="updatebtn">Update</button>
        </form>
    </div>
</body>
</html>
