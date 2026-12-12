
<?php
require_once "db.php";
$contractor_id = isset($_GET["contractor_id"])
    ? (int) $_GET["contractor_id"]
    : 0;

$contractorList = $conn->query(
    "SELECT id, name FROM contractors ORDER BY name ASC"
);

// Dashboard statistics
$totalResult = $conn->query("SELECT COUNT(*) AS total FROM reports WHERE contractor_id IS NOT NULL");
$total = $totalResult->fetch_assoc()["total"];

$progressResult = $conn->query("SELECT COUNT(*) AS total FROM reports WHERE contractor_id IS NOT NULL AND status = 'In Progress'");
$progress = $progressResult->fetch_assoc()["total"];

$completedResult = $conn->query("SELECT COUNT(*) AS total FROM reports WHERE contractor_id IS NOT NULL AND status = 'Completed'");
$completed = $completedResult->fetch_assoc()["total"];


// Assigned complaints for selected contractor
$reports = $conn->prepare("
    SELECT id, reference_no, city, location, category,
           description, image_path, status, created_at
    FROM reports
    WHERE contractor_id = ?
    ORDER BY created_at DESC
");

$reports->bind_param("i", $contractor_id);
$reports->execute();
$reports = $reports->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contractor Dashboard | DigitalTwin City</title>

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
    padding: 30px 18px;
    background:
        radial-gradient(circle at top left, #174b83, transparent 40%),
        radial-gradient(circle at bottom right, #502b83, transparent 40%),
        #07152e;
}

.container {
    max-width: 1250px;
    margin: auto;
}

header {
    margin-bottom: 30px;
}

header h1 {
    font-size: 30px;
}

header p {
    color: #b9c9e2;
    margin-top: 8px;
}

.stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 30px;
}

.stat-card {
    padding: 25px;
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

@media(max-width: 750px) {
    .stats {
        grid-template-columns: 1fr;
    }
}

/* Contractor Progress Update Form */

.progress-form {
    min-width: 240px;
    padding: 16px;
    border-radius: 12px;
    background: rgba(8, 25, 55, 0.85);
    border: 1px solid rgba(0, 223, 255, 0.25);
}

.progress-form textarea {
    width: 100%;
    min-height: 90px;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #31527d;
    background: #102747;
    color: white;
    resize: vertical;
    font-family: Arial, sans-serif;
}

.progress-form input[type="file"],
.progress-form select {
    width: 100%;
    margin-top: 10px;
    padding: 10px;
    border-radius: 8px;
    background: #102747;
    color: white;
    border: 1px solid #31527d;
}

.progress-form button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(135deg, #00c6ff, #0072ff);
    color: white;
    font-weight: bold;
    cursor: pointer;
}

.progress-form button:hover {
    opacity: 0.85;
}
/* Contractor Selection Form */
form:not(.progress-form) select {
    padding: 10px 14px;
    border-radius: 8px;
    border: 1px solid #00c6ff;
    background: #102747;
    color: white;
    font-size: 14px;
    cursor: pointer;
}

form:not(.progress-form) button {
    padding: 10px 18px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(135deg, #00c6ff, #0072ff);
    color: white;
    font-weight: bold;
    cursor: pointer;
}

form:not(.progress-form) button:hover {
    opacity: 0.85;
}

</style>
</head>

<body>

<div class="container">

<header>
    <h1>Contractor Dashboard</h1>
    <p>DigitalTwin City | Infrastructure Work Management</p>
</header>

<section class="stats">

    <div class="stat-card">
        <p>Total Assigned Work</p>
        <h2><?php echo $total; ?></h2>
    </div>

    <div class="stat-card">
        <p>Work In Progress</p>
        <h2><?php echo $progress; ?></h2>
    </div>

    <div class="stat-card">
        <p>Completed Work</p>
        <h2><?php echo $completed; ?></h2>
    </div>

</section>

<section class="table-container">

    <h2>My Assigned Complaints</h2>
    <form method="GET">
    <select name="contractor_id" required>
        <option value="">Select Your Name</option>

        <?php while ($c = $contractorList->fetch_assoc()): ?>
            <option value="<?php echo $c['id']; ?>"
                <?php echo ($contractor_id == $c['id']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($c['name']); ?>
            </option>
        <?php endwhile; ?>
    </select>

    <button type="submit">View My Work</button>
</form>

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Reference No.</th>
                    <th>City</th>
                    <th>Location</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Citizen Photo</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Update Progress</th>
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

                        <td>
                            <?php if (!empty($row["image_path"])): ?>
                                <a href="<?php echo htmlspecialchars($row["image_path"]); ?>" target="_blank">
                                    <img class="problem-image"
                                         src="<?php echo htmlspecialchars($row["image_path"]); ?>"
                                         alt="Citizen complaint photo">
                                </a>
                            <?php else: ?>
                                No photo
                            <?php endif; ?>
                        </td>

                        <td>
                            <span class="status">
                                <?php echo htmlspecialchars($row["status"]); ?>
                            </span>
                        </td>

                        <td><?php echo htmlspecialchars($row["created_at"]); ?></td>

<td>
    <form action="update_progress.php"
      method="POST"
      enctype="multipart/form-data"
      class="progress-form">
         
        <input type="hidden" name="report_id"
               value="<?php echo $row['id']; ?>">

        <input type="hidden" name="contractor_id"
               value="<?php echo $contractor_id; ?>">

        <textarea name="progress_description"
                  placeholder="Describe your work progress..."
                  required></textarea>

        <br><br>

        <label>Upload Progress Photo:</label>
        <input type="file"
               name="progress_image"
               accept="image/jpeg,image/png,image/webp">

        <br><br>

        <select name="status" required>
            <option value="In Progress">In Progress</option>
            <option value="Completed">Work Completed</option>
        </select>

        <br><br>

        <button type="submit">Submit Update</button>

    </form>
</td>

                    </tr>
                <?php endwhile; ?>

            <?php else: ?>
                <tr>
                    <td colspan="8" class="empty">
                        No complaints assigned yet.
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
