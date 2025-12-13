<?php
// Initialize variables
$name = $email = $password = $confirm_password = "";
$errors = [];
$success_message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // Validation
    if (empty($name)) {
        $errors['name'] = "Name is required.";
    }

    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters.";
    } elseif (!preg_match("/[!@#$%^&*(),.?\":{}|<>]/", $password)) {
        $errors['password'] = "Password must include at least one special character.";
    }

    if ($password !== $confirm_password) {
        $errors['confirm_password'] = "Passwords do not match.";
    }

    // If no errors, process the registration
    if (empty($errors)) {
        $file = "users.json";

        // ✅ Create users.json if it does not exist
        if (!file_exists($file)) {
            if (file_put_contents($file, json_encode([])) === false) {
                $errors['file'] = "Unable to create users.json file.";
            }
        }

        if (empty($errors)) {
            $json_data = file_get_contents($file);

            if ($json_data === false) {
                $errors['file'] = "Failed to read users.json.";
            } else {
                $users = json_decode($json_data, true);

                if (!is_array($users)) {
                    $users = [];
                }

                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // New user data
                $new_user = [
                    "name" => $name,
                    "email" => $email,
                    "password" => $hashed_password
                ];

                // Add user to array
                $users[] = $new_user;

                // Write back to JSON file
                if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT)) === false) {
                    $errors['file'] = "Error writing to users.json.";
                } else {
                    $success_message = "Registration successful!";
                    $name = $email = "";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 40px;
        }

        .container {
            width: 400px;
            margin: auto;
            background: #fff;
            border-radius: 6px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
        }

        label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            margin-top: 15px;
            width: 100%;
            background: #28a745;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background: #218838;
        }

        .error {
            color: red;
            font-size: 13px;
        }

        .success {
            color: green;
            text-align: center;
            margin-bottom: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>User Registration</h2>

    <?php if ($success_message): ?>
        <div class="success"><?= $success_message ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
        <div class="error"><?= $errors['name'] ?? "" ?></div>

        <label>Email:</label>
        <input type="text" name="email" value="<?= htmlspecialchars($email) ?>">
        <div class="error"><?= $errors['email'] ?? "" ?></div>

        <label>Password:</label>
        <input type="password" name="password">
        <div class="error"><?= $errors['password'] ?? "" ?></div>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password">
        <div class="error"><?= $errors['confirm_password'] ?? "" ?></div>

        <button type="submit">Register</button>

        <div class="error"><?= $errors['file'] ?? "" ?></div>

    </form>
</div>

</body>
</html>
