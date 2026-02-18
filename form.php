<?php
$name = "";
$email = "";
$age = "";
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $age = trim($_POST["age"]);

    // Check empty fields
    if (empty($name) || empty($email) || empty($age)) {
        $error = "All fields are required!";
    }

    // Validate email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    }

    // Validate age
    elseif (!is_numeric($age) || $age <= 0 ) {
        $error = "Age must be a positive number!";
    }

    elseif (!is_numeric($age) || $age > 100 ) {
        $error = "Age must be no more than 100!";
    }

    else {
        $success = "Form submitted successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Basic PHP Validation</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box {
            background: white;
            padding: 25px;
            width: 350px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        input {
            width: 100%;
            padding: 8px;
            margin-top: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .error {
            color: red;
            margin-top: 10px;
            text-align: center;
        }

        .success {
            color: green;
            margin-top: 10px;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="box">
    <h2>Simple Form</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Enter Name" value="<?php echo $name; ?>">
        <input type="text" name="email" placeholder="Enter Email" value="<?php echo $email; ?>">
        <input type="text" name="age" placeholder="Enter Age" value="<?php echo $age; ?>">
        <button type="submit">Submit</button>
    </form>

    <?php if ($error != ""): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if ($success != ""): ?>
        <div class="success"><?php echo $success; ?></div>
    <?php endif; ?>

</div>

</body>
</html>
