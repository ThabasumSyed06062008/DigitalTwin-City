
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}
require_once "db.php";

// Fetch dashboard statistics
$totalResult = $conn->query("SELECT COUNT(*) AS total FROM reports");
$total = $totalResult->fetch_assoc()["total"];

$pendingResult = $conn->query(
    "SELECT COUNT(*) AS total FROM reports WHERE status = 'Submitted'"
);
$pending = $pendingResult->fetch_assoc()["total"];

$assignedResult = $conn->query(
    "SELECT COUNT(*) AS total FROM reports WHERE status = 'Assigned'"
);
$assigned = $assignedResult->fetch_assoc()["total"];

$completedResult = $conn->query(
    "SELECT COUNT(*) AS total FROM reports WHERE status = 'Completed'"
);
$completed = $completedResult->fetch_assoc()["total"];

// Fetch all complaints with contractor names
$reports = $conn->query(
    "SELECT reports.*, contractors.name AS contractor_name
     FROM reports
     LEFT JOIN contractors
     ON reports.contractor_id = contractors.id
     ORDER BY reports.created_at DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard | DigitalTwin City</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    color: white;
    min-height: 100vh;
    background:
        radial-gradient(circle at top left, #174b83, transparent 40%),
        radial-gradient(circle at bottom right, #502b83, transparent 40%),
        #07152e;
    padding: 30px 18px;
}

.container {
    max-width: 1250px;
    margin: auto;
}

header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 30px;
}

header h1 {
    font-size: 30px;
}

header p {
    color: #b9c9e2;
    margin-top: 8px;
}

.home {
    color: #00dfff;
    text-decoration: none;
    padding: 12px 18px;
    border: 1px solid #00dfff;
    border-radius: 8px;
}
.add-contractor {
    color: white;
    text-decoration: none;
    padding: 12px 18px;
    background: linear-gradient(135deg, #00b894, #00a8cc);
    border-radius: 8px;
    font-weight: bold;
}

.add-contractor:hover {
    opacity: 0.85;
}
.logout-btn {
    color: white;
    text-decoration: none;
    padding: 12px 18px;
    background: linear-gradient(135deg, #ff4b5c, #d92345);
    border-radius: 8px;
    font-weight: bold;
}

.logout-btn:hover {
    background: #d92345;
}

.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 30px;
}

.stat-card {
    padding: 24px;
    border-radius: 15px;
    background: rgba(25, 48, 88, .9);
    border: 1px solid rgba(255,255,255,.12);
}

.stat-card p {
    color: #b9c9e2;
    margin-bottom: 15px;
}

.stat-card h2 {
    font-size: 32px;
}

.table-container {
    padding: 24px;
    border-radius: 16px;
    background: rgba(20,39,78,.92);
    border: 1px solid rgba(255,255,255,.12);
}

.table-container h2 {
    margin-bottom: 20px;
}

.table-scroll {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
}

th, td {
    text-align: left;
    padding: 14px;
    border-bottom: 1px solid rgba(255,255,255,.12);
    vertical-align: top;
    line-height: 1.5;
}

th {
    color: #00dfff;
    background: rgba(5,17,42,.5);
}

td {
    color: #dce7f7;
}

.status {
    display: inline-block;
    padding: 7px 10px;
    border-radius: 20px;
    background: rgba(0,220,150,.15);
    color: #80ffd0;
    white-space: nowrap;
}

.problem-image {
    width: 100px;
    max-height: 80px;
    object-fit: cover;
    border-radius: 8px;
}

.empty {
    text-align: center;
    color: #b9c9e2;
    padding: 30px;
}

@media(max-width: 800px) {
    .stats {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 450px) {
    .stats {
        grid-template-columns: 1fr;
    }

    header h1 {
        font-size: 24px;
    }
}

/* Assign Contractor Form */
.assign-form {
    display: flex;
    flex-direction: column;
    gap: 9px;
    min-width: 135px;
}

.assign-form select {
    width: 100%;
    padding: 10px;
    border: 1px solid #00c6ff;
    border-radius: 8px;
    background: #102747;
    color: white;
    font-size: 13px;
    outline: none;
    cursor: pointer;
}

.assign-form select:focus {
    border-color: #00e5ff;
    box-shadow: 0 0 8px rgba(0, 198, 255, 0.35);
}

.assign-form button {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(135deg, #00c6ff, #0072ff);
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.assign-form button:hover {
    background: linear-gradient(135deg, #0072ff, #00c6ff);
    transform: translateY(-2px);
}

</style>
</head>

<body>

<div class="container">

<header>
    <div>
        <h1>DigitalTwin City Admin</h1>
        <p>Smart City Complaint Management Dashboard</p>
    </div>

    <a href="index.html" class="home">Back to Home</a>
    <a href="add_contractor.php" class="add-contractor">
    + Add Contractor
</a>
    <a href="admin_logout.php" class="logout-btn">Logout</a>
</header>

<section class="stats">

    <div class="stat-card">
        <p>Total Complaints</p>
        <h2><?php echo $total; ?></h2>
    </div>

    <div class="stat-card">
        <p>Pending Complaints</p>
        <h2><?php echo $pending; ?></h2>
    </div>

    <div class="stat-card">
        <p>Assigned Complaints</p>
        <h2><?php echo $assigned; ?></h2>
    </div>

    <div class="stat-card">
        <p>Completed Complaints</p>
        <h2><?php echo $completed; ?></h2>
    </div>

</section>

<section class="table-container">

    <h2>All Citizen Complaints</h2>

    <div class="table-scroll">

        <table>
            <thead>
                <tr>
                    <th>Reference No.</th>
                    <th>City / Village</th>
                    <th>Location</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Photo</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Assign Contractor</th>
                    <th>Work Progress</th>
                    <th>Verification</th>
                </tr>
            </thead>


<tbody>

<?php if ($reports && $reports->num_rows > 0): ?>

    <?php while ($row = $reports->fetch_assoc()): ?>

        <tr>

            <td><?php echo htmlspecialchars($row["reference_no"]); ?></td>

            <td><?php echo htmlspecialchars($row["city"]); ?></td>

            <td><?php echo htmlspecialchars($row["location"]); ?></td>

            <td><?php echo htmlspecialchars($row["category"]); ?></td>

            <td><?php echo htmlspecialchars($row["description"]); ?></td>

            <!-- Complaint Photo -->
            <td>
                <?php if (!empty($row["image_path"])): ?>
                    <a href="<?php echo htmlspecialchars($row["image_path"]); ?>" target="_blank">
                        <img class="problem-image"
                             src="<?php echo htmlspecialchars($row["image_path"]); ?>"
                             alt="Complaint photo">
                    </a>
                <?php else: ?>
                    No photo
                <?php endif; ?>
            </td>

            <!-- Complaint Status -->
            <td>
                <span class="status">
                    <?php echo htmlspecialchars($row["status"]); ?>
                </span>
            </td>

            <td><?php echo htmlspecialchars($row["created_at"]); ?></td>

            <!-- Assign Contractor -->
            <td>
                <form action="assign_contractor.php"
                      method="POST"
                      class="assign-form">

                    <input type="hidden" name="report_id"
                           value="<?php echo (int)$row['id']; ?>">

                    <select name="contractor_id" required>
                        <option value="">Select Contractor</option>

                        <?php
                        $contractors = $conn->query(
                            "SELECT id, name FROM contractors ORDER BY name ASC"
                        );

                        while ($contractor = $contractors->fetch_assoc()):
                        ?>
                            <option value="<?php echo (int)$contractor['id']; ?>"
                                <?php echo ($row['contractor_id'] == $contractor['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($contractor['name']); ?>
                            </option>
                        <?php endwhile; ?>

                    </select>

                    <button type="submit">Assign</button>
                </form>

                <?php if (!empty($row["contractor_name"])): ?>
                    <p>Assigned: <?php echo htmlspecialchars($row["contractor_name"]); ?></p>
                <?php endif; ?>
            </td>

            <!-- Work Progress -->
            <td>
                <?php
                $progressQuery = $conn->prepare("
                    SELECT progress_description, progress_image, status, created_at
                    FROM contractor_updates
                    WHERE report_id = ?
                    ORDER BY created_at DESC, id DESC
                ");

                $progressQuery->bind_param("i", $row["id"]);
                $progressQuery->execute();
                $updates = $progressQuery->get_result();
                ?>

                <?php if ($updates->num_rows > 0): ?>

                    <?php while ($update = $updates->fetch_assoc()): ?>

                        <div style="margin-bottom:15px; padding:12px;
                                    background:#102747; border-radius:10px;">

                            <strong><?php echo htmlspecialchars($update["status"]); ?></strong>

                            <p>
                                <?php echo nl2br(htmlspecialchars($update["progress_description"])); ?>
                            </p>

                            <?php if (!empty($update["progress_image"])): ?>
                                <a href="<?php echo htmlspecialchars($update["progress_image"]); ?>" target="_blank">
                                    <img src="<?php echo htmlspecialchars($update["progress_image"]); ?>"
                                         width="100" alt="Work progress photo">
                                </a>
                            <?php endif; ?>

                            <small>
                                <?php echo htmlspecialchars($update["created_at"]); ?>
                            </small>

                        </div>

                    <?php endwhile; ?>

                <?php else: ?>

                    No progress updates yet.

                <?php endif; ?>

                <?php $progressQuery->close(); ?>
            </td>

            <!-- Admin Verification -->
            <td>
                <?php
                $verifyCheck = $conn->prepare("
                    SELECT id
                    FROM contractor_updates
                    WHERE report_id = ?
                    AND status = 'Completed'
                    LIMIT 1
                ");

                $verifyCheck->bind_param("i", $row["id"]);
                $verifyCheck->execute();

                $completedUpdate = $verifyCheck->get_result()->fetch_assoc();
                $verifyCheck->close();

                if ($completedUpdate && $row["status"] !== "Completed"):
                ?>

                    <form action="admin_verify.php" method="POST">
                        <input type="hidden" name="report_id"
                               value="<?php echo (int)$row['id']; ?>">

                        <button type="submit">Verify Completion</button>
                    </form>

                <?php elseif ($row["status"] === "Completed"): ?>

                    <strong>Verified</strong>

                <?php else: ?>

                    <span>Waiting for Completion</span>

                <?php endif; ?>
            </td>

        </tr>

    <?php endwhile; ?>

<?php else: ?>

    <tr>
        <td colspan="11" class="empty">
            No complaints submitted yet.
        </td>
    </tr>

<?php endif; ?>

</tbody>

        </table>

    </div>

</section>

</div>

</body>
</html>
