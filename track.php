
<?php
require_once "db.php";

$report = null;
$message = "";
$progressUpdates = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $referenceNo = strtoupper(trim($_POST["reference_no"] ?? ""));

    if ($referenceNo === "") {
        $message = "Please enter your reference number.";
    } else {

        $stmt = $conn->prepare(
            "SELECT reference_no, city, location, category,
                    description, image_path, status, created_at
             FROM reports
             WHERE reference_no = ?
             LIMIT 1"
        );

        if ($stmt) {
            $stmt->bind_param("s", $referenceNo);
            $stmt->execute();

            $result = $stmt->get_result();
            $report = $result->fetch_assoc();
            if ($report) {

    $progressStmt = $conn->prepare("
        SELECT progress_description, progress_image, status, created_at
        FROM contractor_updates
        WHERE report_id = (
            SELECT id FROM reports
            WHERE reference_no = ?
            LIMIT 1
        )
        ORDER BY created_at DESC, id DESC
    ");

    $progressStmt->bind_param("s", $referenceNo);
    $progressStmt->execute();

    $progressResult = $progressStmt->get_result();

    while ($update = $progressResult->fetch_assoc()) {
        $progressUpdates[] = $update;
    }

    $progressStmt->close();
}
             
            if (!$report) {
                $message = "Complaint not found. Check your reference number.";
            }

            $stmt->close();
        } else {
            $message = "Unable to search for your complaint.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Track Complaint | DigitalTwin City</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    min-height: 100vh;
    padding: 40px 15px;
    color: white;
    background:
        radial-gradient(circle at top left, #15518b, transparent 45%),
        radial-gradient(circle at bottom right, #642d9b, transparent 45%),
        #07152e;
}

.container {
    max-width: 700px;
    margin: auto;
    padding: 35px;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 20px;
    background: rgba(20,39,78,.92);
    box-shadow: 0 20px 60px rgba(0,0,0,.3);
}

h1 {
    margin-bottom: 12px;
    font-size: 30px;
}

.subtitle {
    color: #bdcce4;
    line-height: 1.6;
    margin-bottom: 25px;
}

label {
    display: block;
    margin-bottom: 10px;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 15px;
    border-radius: 9px;
    border: 1px solid rgba(255,255,255,.2);
    background: #172e55;
    color: white;
    outline: none;
}

button {
    width: 100%;
    margin-top: 18px;
    padding: 15px;
    border: none;
    border-radius: 9px;
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    background: linear-gradient(110deg, #087cff, #8c42ff);
}

.message {
    margin-top: 20px;
    padding: 14px;
    border-radius: 9px;
    background: rgba(255,90,90,.15);
    color: #ffb5b5;
}

.details {
    margin-top: 25px;
    padding: 22px;
    border-radius: 14px;
    background: rgba(5,17,42,.7);
}

.details h2 {
    margin-bottom: 18px;
    color: #00dfff;
}

.detail {
    padding: 12px 0;
    border-bottom: 1px solid rgba(255,255,255,.12);
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.detail strong {
    color: #9fb9df;
}

.status {
    display: inline-block;
    margin-top: 5px;
    padding: 8px 13px;
    border-radius: 20px;
    color: #80ffd0;
    background: rgba(0,220,150,.15);
    font-weight: bold;
}

.problem-image {
    display: block;
    max-width: 100%;
    max-height: 300px;
    margin-top: 12px;
    border-radius: 10px;
}

.back {
    display: block;
    margin-top: 25px;
    text-align: center;
    color: #00dfff;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="container">

    <h1>Track Your Complaint</h1>

    <p class="subtitle">
        Enter your complaint reference number
        to check the latest status.
    </p>

    <form method="POST">

        <label for="reference_no">Complaint Reference Number</label>

        <input
            type="text"
            id="reference_no"
            name="reference_no"
            placeholder="Example: DTC-A1B2C3D4E5"
            maxlength="30"
            required
        >

        <button type="submit">Track Complaint</button>

    </form>

    <?php if ($message !== ""): ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if ($report): ?>

        <div class="details">

            <h2>Complaint Details</h2>

            <div class="detail">
                <strong>Reference Number:</strong><br>
                <?php echo htmlspecialchars($report["reference_no"]); ?>
            </div>

            <div class="detail">
                <strong>City / Village:</strong><br>
                <?php echo htmlspecialchars($report["city"]); ?>
            </div>

            <div class="detail">
                <strong>Location:</strong><br>
                <?php echo htmlspecialchars($report["location"]); ?>
            </div>

            <div class="detail">
                <strong>Category:</strong><br>
                <?php echo htmlspecialchars($report["category"]); ?>
            </div>

            <div class="detail">
                <strong>Description:</strong><br>
                <?php echo htmlspecialchars($report["description"]); ?>
            </div>

            <div class="detail">
                <strong>Current Status:</strong><br>
                <span class="status">
                    <?php echo htmlspecialchars($report["status"]); ?>
                </span>
            </div>

            <div class="detail">
                <strong>Submitted On:</strong><br>
                <?php echo htmlspecialchars($report["created_at"]); ?>
            </div>

            <?php if (!empty($report["image_path"])): ?>
                <div class="detail">
                    <strong>Uploaded Problem Photo:</strong><br>
                    <img
                        class="problem-image"
                        src="<?php echo htmlspecialchars($report["image_path"]); ?>"
                        alt="Reported problem"
                    >
                </div>
            <?php endif; ?>

<div class="details">

    <h2>Contractor Work Progress</h2>

    <?php if (!empty($progressUpdates)): ?>

        <?php foreach ($progressUpdates as $update): ?>

            <div class="detail">

                <strong>Update Status:</strong><br>

                <span class="status">
                    <?php echo htmlspecialchars($update["status"]); ?>
                </span>

                <p style="margin-top:12px;">
                    <strong>Work Description:</strong><br>
                    <?php echo nl2br(htmlspecialchars($update["progress_description"])); ?>
                </p>

                <?php if (!empty($update["progress_image"])): ?>

                    <strong>Progress Photo:</strong>

                    <img
                        class="problem-image"
                        src="<?php echo htmlspecialchars($update["progress_image"]); ?>"
                        alt="Contractor progress photo"
                    >

                <?php endif; ?>

                <p style="margin-top:10px;">
                    <strong>Updated On:</strong><br>
                    <?php echo htmlspecialchars($update["created_at"]); ?>
                </p>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p style="color:#bdcce4;">
            No contractor progress updates available yet.
        </p>

    <?php endif; ?>

</div>


        </div>

    <?php endif; ?>

    <a href="index.html" class="back">← Back to Home</a>

</div>

</body>
</html>

