<?php
if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $errors = [];

    // Validation
    if (empty($name)) {
        $errors[] = "Name is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (strlen($password) < 6 || !preg_match("/[!@#$%^&*]/", $password)) {
        $errors[] = "Password must be at least 6 characters and include a special character.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // If no errors, proceed
    if (empty($errors)) {

        $file = "users.json";

        // Check if file exists
        if (!file_exists($file)) {
            file_put_contents($file, json_encode([]));
        }

        // Read existing users
        $data = file_get_contents($file);
        $users = json_decode($data, true);

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Create new user
        $newUser = [
            "name" => $name,
            "email" => $email,
            "password" => $hashedPassword
        ];

        // Add to array
        $users[] = $newUser;

        // Save back to JSON
        if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
            echo "<div class='success'>Registration successful!</div>";
        } else {
            echo "<div class='error'>Error saving user data.</div>";
        }

    } else {
        foreach ($errors as $error) {
            echo "<div class='error'>$error</div>";
        }
    }
}
?>
