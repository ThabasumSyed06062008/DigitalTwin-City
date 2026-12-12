
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: admin.php");
    exit();
}

$report_id = filter_input(INPUT_POST, "report_id", FILTER_VALIDATE_INT);
$contractor_id = filter_input(INPUT_POST, "contractor_id", FILTER_VALIDATE_INT);

if (!$report_id || !$contractor_id) {
    die("Invalid report or contractor selection.");
}

// Check whether the contractor exists
$check = $conn->prepare("SELECT id FROM contractors WHERE id = ?");
$check->bind_param("i", $contractor_id);
$check->execute();
$contractor = $check->get_result()->fetch_assoc();
$check->close();

if (!$contractor) {
    die("Selected contractor does not exist.");
}

// Assign contractor and update complaint status
$stmt = $conn->prepare(
    "UPDATE reports SET contractor_id = ?, status = 'Assigned' WHERE id = ?"
);

$stmt->bind_param("ii", $contractor_id, $report_id);
$stmt->execute();

if ($stmt->affected_rows >= 0) {
    $stmt->close();
    header("Location: admin.php?assigned=success");
    exit();
}

$stmt->close();
die("Assignment failed.");
?>
