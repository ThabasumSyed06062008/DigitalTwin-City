
<?php
session_start();
require_once "db.php";

$message = "";
$referenceNo = "";

if (empty($_SESSION["report_token"])) {
    $_SESSION["report_token"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["report_token"]) ||
        !hash_equals($_SESSION["report_token"], $_POST["report_token"])
    ) {
        $message = "Invalid request. Please refresh the page.";
    } else {

        $city = trim($_POST["city"] ?? "");
        $location = trim($_POST["location"] ?? "");
        $category = trim($_POST["category"] ?? "");
        $description = trim($_POST["description"] ?? "");

        $allowedCategories = [
            "Road & Footpaths",
            "Streetlights & Electricity",
            "Water Supply",
            "Sanitation & Drainage",
            "Public Facilities",
            "Traffic Problems",
            "Other Issues"
        ];

        if (
            $city === "" ||
            $location === "" ||
            $description === "" ||
            !in_array($category, $allowedCategories, true)
        ) {
            $message = "Please complete all required fields.";
        } elseif (strlen($description) > 5000) {
            $message = "Description is too long.";
        } else {

            $imagePath = null;
            $uploadError = "";

            if (
                isset($_FILES["problem_image"]) &&
                $_FILES["problem_image"]["error"] !== UPLOAD_ERR_NO_FILE
            ) {

                $file = $_FILES["problem_image"];

                if ($file["error"] !== UPLOAD_ERR_OK) {
                    $uploadError = "Image upload failed.";
                } elseif ($file["size"] > 100 * 1024 * 1024) {
                    $uploadError = "Image must be smaller than 100 MB.";
                } else {

                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $mime = $finfo->file($file["tmp_name"]);

                    $allowedTypes = [
                        "image/jpeg" => "jpg",
                        "image/png" => "png",
                        "image/webp" => "webp"
                    ];

                    if (!isset($allowedTypes[$mime])) {
                        $uploadError = "Only JPG, PNG and WEBP images are allowed.";
                    } else {

                        $uploadDirectory = __DIR__ . "/uploads/";

                        if (
                            !is_dir($uploadDirectory) &&
                            !mkdir($uploadDirectory, 0755, true)
                        ) {
                            $uploadError = "Could not create upload directory.";
                        } else {

                            $fileName = bin2hex(random_bytes(16))
                                . "." . $allowedTypes[$mime];

                            if (
                                move_uploaded_file(
                                    $file["tmp_name"],
                                    $uploadDirectory . $fileName
                                )
                            ) {
                                $imagePath = "uploads/" . $fileName;
                            } else {
                                $uploadError = "Could not save the image.";
                            }
                        }
                    }
                }
            }

            if ($uploadError !== "") {
                $message = $uploadError;
            } else {

                $referenceNo = "DTC-" . strtoupper(bin2hex(random_bytes(5)));
                $status = "Submitted";

                $stmt = $conn->prepare(
                    "INSERT INTO reports
                    (reference_no, city, location, category,
                     description, image_path, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?)"
                );

                if ($stmt) {

                    $stmt->bind_param(
                        "sssssss",
                        $referenceNo,
                        $city,
                        $location,
                        $category,
                        $description,
                        $imagePath,
                        $status
                    );

                    if ($stmt->execute()) {
                        $message = "Your problem has been submitted successfully!";
                        $_SESSION["report_token"] = bin2hex(random_bytes(32));
                    } else {
                        $message = "Database error. Please try again.";

                        if ($imagePath && file_exists(__DIR__ . "/" . $imagePath)) {
                            unlink(__DIR__ . "/" . $imagePath);
                        }
                    }

                    $stmt->close();

                } else {
                    $message = "Could not prepare the report.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Report a Problem | DigitalTwin City</title>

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
            background: rgba(20,39,78,.9);
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
        }

        h1 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #bdcce4;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        label {
            display: block;
            margin: 20px 0 9px;
            font-weight: bold;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 14px;
            border-radius: 9px;
            border: 1px solid rgba(255,255,255,.2);
            outline: none;
            background: #172e55;
            color: white;
            font-size: 14px;
        }

        select option {
            background: #172e55;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #00dfff;
        }

        input[type="file"] {
            padding: 12px;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 15px;
            border: none;
            border-radius: 9px;
            color: white;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            background: linear-gradient(110deg, #087cff, #8c42ff);
        }

        button:hover {
            opacity: .9;
        }

        .message {
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 9px;
            background: rgba(0,210,150,.15);
            color: #8affd4;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .reference {
            color: #00e5ff;
            font-weight: bold;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #00dfff;
            text-decoration: none;
        }

        .note {
            color: #aebfd8;
            font-size: 12px;
            margin-top: 8px;
        }

        @media(max-width: 500px) {
            .container {
                padding: 23px;
            }

            h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Report a City Problem</h1>

    <p class="subtitle">
        Help us identify infrastructure problems
        and build a smarter city.
    </p>

    <?php if ($message !== ""): ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>

            <?php if ($referenceNo !== "" && $message === "Your problem has been submitted successfully!"): ?>
                <br>
                Your Reference Number:
                <span class="reference">
                    <?php echo htmlspecialchars($referenceNo); ?>
                </span>
                <br>
                Please save this number to track your complaint.
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <input type="hidden" name="report_token"
               value="<?php echo htmlspecialchars($_SESSION["report_token"]); ?>">

        <label for="city">City / Village Name</label>
        <input type="text" id="city" name="city"
               maxlength="100" placeholder="Enter city or village"
               required>

        <label for="location">Problem Location</label>
        <input type="text" id="location" name="location"
               maxlength="255"
               placeholder="Area, street or nearby landmark"
               required>

        <label for="category">Problem Category</label>
        <select id="category" name="category" required>
            <option value="">Select a category</option>
            <option>Road & Footpaths</option>
            <option>Streetlights & Electricity</option>
            <option>Water Supply</option>
            <option>Sanitation & Drainage</option>
            <option>Public Facilities</option>
            <option>Traffic Problems</option>
            <option>Other Issues</option>
        </select>

        <label for="description">Describe the Problem</label>
        <textarea id="description" name="description"
                  maxlength="5000"
                  placeholder="Explain the problem and its location..."
                  required></textarea>

        <label for="problem_image">Upload Problem Photo</label>
        <input type="file" id="problem_image"
               name="problem_image"
               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

        <p class="note">Optional photo. JPG, PNG or WEBP, maximum 100 MB.</p>

        <button type="submit">Submit Complaint</button>

    </form>

    <a href="index.html" class="back">← Back to Home</a>

</div>

</body>
</html>

