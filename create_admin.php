
<?php
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if ($username === "" || strlen($password) < 8) {
        $message = "Enter a username and a password of at least 8 characters.";
    } else {

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO admin_users (username, password_hash) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $username, $passwordHash);

        if ($stmt->execute()) {
            $message = "Admin account created successfully!";
        } else {
            $message = "Could not create account. Username may already exist.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin - DigitalTwin City</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #07152f, #123c68, #30245f);
            color: white;
        }

        .admin-box {
            width: 90%;
            max-width: 420px;
            padding: 35px;
            background: rgba(255,255,255,0.10);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        p {
            text-align: center;
            color: #cbd5e1;
        }

        input {
            width: 100%;
            padding: 14px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            outline: none;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 12px;
            border: none;
            border-radius: 8px;
            background: #00d4ff;
            color: #06152b;
            font-weight: bold;
            cursor: pointer;
        }

        .message {
            text-align: center;
            color: #7dffbd;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="admin-box">

    <h2>Create Admin Account</h2>
    <p>DigitalTwin City Control Panel</p>

    <form method="POST">

        <input
            type="text"
            name="username"
            placeholder="Admin Username"
            required
        >

       <div style="display:flex; gap:8px; align-items:center;">
    <input
        type="password"
        name="password"
        id="adminPassword"
        placeholder="Admin Password (minimum 8 characters)"
        minlength="8"
        required
    >
</div>

<label style="display:flex; align-items:center; gap:8px; margin-top:5px;">
    <input
        type="checkbox"
        onclick="togglePassword()"
        style="width:auto; margin:0;"
    >
    Show Password
</label>

<script>
function togglePassword() {
    const password = document.getElementById("adminPassword");

    password.type = password.type === "password"
        ? "text"
        : "password";
}
</script>
        <button type="submit">Create Admin</button>

    </form>

    <div class="message">
        <?php echo htmlspecialchars($message); ?>
    </div>

</div>

</body>
</html>
