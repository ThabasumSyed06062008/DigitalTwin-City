
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request.");
}

$report_id = filter_input(
    INPUT_POST,
    "report_id",
    FILTER_VALIDATE_INT
);

if (!$report_id) {
    die("Invalid complaint ID.");
}

// Check the latest contractor update
$check = $conn->prepare("
    SELECT status
    FROM contractor_updates
    WHERE report_id = ?
    ORDER BY created_at DESC, id DESC
    LIMIT 1
");

$check->bind_param("i", $report_id);
$check->execute();

$update = $check->get_result()->fetch_assoc();
$check->close();

if (!$update || $update["status"] !== "Completed") {
    die("Contractor has not submitted a completion update.");
}

// Verify and complete the complaint
$stmt = $conn->prepare("
    UPDATE reports
    SET status = 'Completed'
    WHERE id = ?
    AND contractor_id IS NOT NULL
");

$stmt->bind_param("i", $report_id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    $stmt->close();
    header("Location: admin.php?verified=success");
    exit();
}

$stmt->close();
die("Complaint could not be verified.");
?>
