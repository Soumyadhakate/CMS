<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Register</title>
<style>
        body {
            font-family: Arial;
            background: linear-gradient(to right, #4facfe, #00f2fe);
            
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 300px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            background: #4facfe;
            color: white;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background: #007bff;
        }
    </style></head>
<body>
    <h2>Register</h2>
    <form method="post">
        Username: <input type="text" name="username" required><br>
        Password: <input type="password" name="password" required><br>
        Email: <input type="email" name="email" required><br>
        Role:
        <select name="role">
            <option value="Editor">Editor</option>
            <option value="Administrator">Administrator</option>
        </select><br>
        <input type="submit" name="submit" value="Register">
    </form>
    <?php
    if (isset($_POST['submit'])) {
        $username = $_POST['username'];
        $password = $_POST['password']; // In production, hash it!
        $email = $_POST['email'];
        $role = $_POST['role'];
        $max_id = $conn->query("SELECT MAX(User_ID) AS max FROM Users")->fetch_assoc()['max'];
        $new_id = $max_id + 1;
        $sql = "INSERT INTO Users (User_ID, Username, Password, Email, Role)
                VALUES ($new_id, '$username', '$password', '$email', '$role')";
        if ($conn->query($sql)) {
            echo "Registration successful. <a href='login.php'>Login here</a>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
    ?>
</body>
</html>