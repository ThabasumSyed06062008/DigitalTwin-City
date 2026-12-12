
<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request.");
}

$report_id = filter_input(INPUT_POST, "report_id", FILTER_VALIDATE_INT);
$contractor_id = filter_input(INPUT_POST, "contractor_id", FILTER_VALIDATE_INT);
$description = trim($_POST["progress_description"] ?? "");
$status = $_POST["status"] ?? "";

if (!$report_id || !$contractor_id || $description === "") {
    die("Please fill all required fields.");
}

if (!in_array($status, ["In Progress", "Completed"], true)) {
    die("Invalid status.");
}

// Verify assignment
$check = $conn->prepare(
    "SELECT id FROM reports WHERE id = ? AND contractor_id = ?"
);
$check->bind_param("ii", $report_id, $contractor_id);
$check->execute();
$assigned = $check->get_result()->fetch_assoc();
$check->close();

if (!$assigned) {
    die("This complaint is not assigned to this contractor.");
}

$image_path = null;

if (isset($_FILES["progress_image"]) &&
    $_FILES["progress_image"]["error"] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES["progress_image"]["error"] !== UPLOAD_ERR_OK) {
        die("Image upload failed.");
    }

    if ($_FILES["progress_image"]["size"] > 100 * 1024 * 1024) {
        die("Image must be below 100 MB.");
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES["progress_image"]["tmp_name"]);

    $allowed = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    ];

    if (!isset($allowed[$mime])) {
        die("Only JPG, PNG and WEBP images are allowed.");
    }

    $folder = "uploads/progress/";

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $filename = bin2hex(random_bytes(16)) . "." . $allowed[$mime];
    $destination = $folder . $filename;

    if (!move_uploaded_file($_FILES["progress_image"]["tmp_name"], $destination)) {
        die("Could not save image.");
    }

    $image_path = $destination;
}

$stmt = $conn->prepare(
    "INSERT INTO contractor_updates
    (report_id, progress_description, progress_image, status)
    VALUES (?, ?, ?, ?)"
);

$stmt->bind_param("isss", $report_id, $description, $image_path, $status);

if (!$stmt->execute()) {
    die("Could not save progress update.");
}
$stmt->close();

// Update overall complaint status
if ($status === "In Progress") {
    $update = $conn->prepare(
        "UPDATE reports SET status = 'In Progress' WHERE id = ? AND contractor_id = ?"
    );
    $update->bind_param("ii", $report_id, $contractor_id);
    $update->execute();
    $update->close();
}

header("Location: contractor.php?contractor_id=" . $contractor_id . "&updated=success");
exit();
?>
