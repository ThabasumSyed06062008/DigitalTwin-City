
<?php
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $phone = trim($_POST["phone"]);
    $specialization = trim($_POST["specialization"]);

    if ($name !== "") {

        $stmt = $conn->prepare(
            "INSERT INTO contractors (name, phone, specialization)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param("sss", $name, $phone, $specialization);

        if ($stmt->execute()) {
            $message = "Contractor added successfully!";
        } else {
            $message = "Unable to add contractor.";
        }

        $stmt->close();

    } else {
        $message = "Contractor name is required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Contractor | DigitalTwin City</title>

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
    color: white;
    background: linear-gradient(135deg, #07152f, #123c68, #30245f);
}

.form-box {
    width: 90%;
    max-width: 450px;
    padding: 35px;
    border-radius: 18px;
    background: rgba(255,255,255,.10);
    border: 1px solid rgba(255,255,255,.2);
}

h2 {
    text-align: center;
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
}

button {
    width: 100%;
    padding: 14px;
    margin-top: 12px;
    border: none;
    border-radius: 8px;
    background: #00d4ff;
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

<div class="form-box">

    <h2>Add New Contractor</h2>
    <p>DigitalTwin City Management</p>

    <form method="POST">

        <input type="text" name="name"
               placeholder="Contractor Name" required>

        <input type="text" name="phone"
               placeholder="Phone Number">

        <input type="text" name="specialization"
               placeholder="Specialization (Road, Water, Electricity...)">

        <button type="submit">Add Contractor</button>

    </form>

    <div class="message">
        <?php echo htmlspecialchars($message); ?>
    </div>

</div>

</body>
</html>

