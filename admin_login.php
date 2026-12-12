
<?php
session_start();
require_once "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT id, username, password_hash FROM admin_users WHERE username = ? LIMIT 1"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($admin = $result->fetch_assoc()) {

        if (password_verify($password, $admin["password_hash"])) {

            session_regenerate_id(true);

            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["admin_username"] = $admin["username"];

            header("Location: admin.php");
            exit();

        } else {
            $error = "Incorrect username or password.";
        }

    } else {
        $error = "Incorrect username or password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | DigitalTwin City</title>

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

.login-box {
    width: 90%;
    max-width: 420px;
    padding: 35px;
    background: rgba(255,255,255,0.10);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 18px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.3);
}

h2, p {
    text-align: center;
}

p {
    color: #cbd5e1;
}

input[type="text"],
input[type="password"] {
    width: 100%;
    padding: 14px;
    margin: 10px 0;
    border: none;
    border-radius: 8px;
    outline: none;
}

.show-password {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 8px 0;
    color: #cbd5e1;
}

button {
    width: 100%;
    padding: 14px;
    margin-top: 15px;
    border: none;
    border-radius: 8px;
    background: #00d4ff;
    color: #06152b;
    font-weight: bold;
    cursor: pointer;
}

.error {
    color: #ff9b9b;
    text-align: center;
    margin-top: 15px;
}
</style>
</head>

<body>

<div class="login-box">

    <h2>Admin Login</h2>
    <p>DigitalTwin City Control Panel</p>

    <form method="POST">

        <input
            type="text"
            name="username"
            placeholder="Admin Username"
            required
        >

        <input
            type="password"
            name="password"
            id="adminPassword"
            placeholder="Admin Password"
            required
        >

        <label class="show-password">
            <input type="checkbox" onclick="togglePassword()">
            Show Password
        </label>

        <button type="submit">Login to Dashboard</button>

    </form>

    <div class="error">
        <?php echo htmlspecialchars($error); ?>
    </div>

</div>

<script>
function togglePassword() {
    const password = document.getElementById("adminPassword");

    password.type = password.type === "password"
        ? "text"
        : "password";
}
</script>

</body>
</html>
