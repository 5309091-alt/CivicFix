
<?php
session_start();
include "db.php";

$error = "";

// Admin Login
if (isset($_POST["login"])) {

    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    if ($username === "admin" && $password === "admin123") {

        session_regenerate_id(true);
        $_SESSION["admin"] = true;

        header("Location: admin.php");
        exit();

    } else {
        $error = "Invalid username or password!";
    }
}

// Admin Logout
if (isset($_GET["logout"])) {

    session_unset();
    session_destroy();

    header("Location: admin.php");
    exit();
}

// Check Admin Login
if (!isset($_SESSION["admin"])) {
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - CivicFix</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Admin Login</h2>

    <?php if ($error != "") { ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php } ?>

    <form method="POST" action="admin.php">

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="login">Login</button>

    </form>

    <p><a href="index.php">Back to Home</a></p>

</div>

</body>
</html>

<?php
exit();
}

// Allowed Complaint Statuses
$allowed_statuses = [
    "Submitted",
    "Under Review",
    "Verified",
    "Assigned",
    "In Progress",
    "Resolved",
    "Rejected",
    "Escalated"
];

// Update Complaint Status
if (isset($_POST["update_status"])) {

    $complaint_id = (int)($_POST["complaint_id"] ?? 0);
    $status = $_POST["status"] ?? "";

    if (
        $complaint_id > 0 &&
        in_array($status, $allowed_statuses, true)
    ) {

        $sql = "UPDATE complaints SET status = ? WHERE id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            die("Update error: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, "si", $status, $complaint_id);

        if (!mysqli_stmt_execute($stmt)) {
            die("Status update failed: " . mysqli_stmt_error($stmt));
        }

        mysqli_stmt_close($stmt);

    }

    header("Location: admin.php");
    exit();
}

// Dashboard Statistics
$statsQuery = "SELECT
    COUNT(*) AS total,
    COALESCE(SUM(status IN (
        'Submitted',
        'Under Review',
        'Verified',
        'Assigned',
        'Escalated'
    )), 0) AS pending,
    COALESCE(SUM(status = 'In Progress'), 0) AS in_progress,
    COALESCE(SUM(status = 'Resolved'), 0) AS resolved
    FROM complaints";

$statsResult = mysqli_query($conn, $statsQuery);

if (!$statsResult) {
    die("Statistics error: " . mysqli_error($conn));
}

$stats = mysqli_fetch_assoc($statsResult);

// Get All Complaints
$complaintsQuery = "SELECT * FROM complaints ORDER BY id DESC";

$complaintsResult = mysqli_query($conn, $complaintsQuery);

if (!$complaintsResult) {
    die("Complaints error: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>CivicFix Admin Dashboard</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .stats-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin: 20px 0;
        }

        .stat-box {
            background: #e8f1fa;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }

        .stat-box h3 {
            color: #234f75;
            font-size: 18px;
        }

        .stat-box p {
            font-size: 28px;
            font-weight: bold;
            color: #1769aa;
        }

        .complaint-card {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .complaint-card select {
            display: block;
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            background: white;
            color: #222;
            border: 1px solid #999;
            border-radius: 5px;
            font-size: 15px;
            min-height: 45px;
        }

        .complaint-card select option {
            color: #222;
            background: white;
        }

        .complaint-card button {
            padding: 12px 20px;
            cursor: pointer;
        }

        @media (max-width: 500px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Admin Dashboard</h1>

    <p>Welcome, Admin!</p>

    <a href="admin.php?logout=1">
        <button type="button" style="background:#d9534f;">
            Logout
        </button>
    </a>

    <h2>Dashboard Statistics</h2>

    <div class="stats-container">

        <div class="stat-box">
            <h3>Total Complaints</h3>
            <p><?php echo $stats["total"]; ?></p>
        </div>

        <div class="stat-box">
            <h3>Pending Complaints</h3>
            <p><?php echo $stats["pending"]; ?></p>
        </div>

        <div class="stat-box">
            <h3>In Progress</h3>
            <p><?php echo $stats["in_progress"]; ?></p>
        </div>

        <div class="stat-box">
            <h3>Resolved</h3>
            <p><?php echo $stats["resolved"]; ?></p>
        </div>

    </div>

    <h2>All Citizen Complaints</h2>

    <?php if (mysqli_num_rows($complaintsResult) > 0) { ?>

        <?php while ($row = mysqli_fetch_assoc($complaintsResult)) { ?>

            <div class="complaint-card">

                <h3>
                    Complaint #<?php echo (int)$row["id"]; ?>
                </h3>

                <p>
                    <b>Name:</b>
                    <?php echo htmlspecialchars($row["name"]); ?>
                </p>

                <p>
                    <b>Email:</b>
                    <?php echo htmlspecialchars($row["email"]); ?>
                </p>

                <p>
                    <b>Category:</b>
                    <?php echo htmlspecialchars($row["category"]); ?>
                </p>

                <p>
                    <b>Location:</b>
                    <?php echo htmlspecialchars($row["location"]); ?>
                </p>

                <p>
                    <b>Description:</b>
                    <?php echo htmlspecialchars($row["description"]); ?>
                </p>

                <p>
                    <b>Current Status:</b>
                    <?php echo htmlspecialchars($row["status"]); ?>
                </p>

                <form method="POST" action="admin.php">

                    <input
                        type="hidden"
                        name="complaint_id"
                        value="<?php echo (int)$row["id"]; ?>"
                    >

                    <label><b>Update Complaint Status</b></label>

                    <select name="status" required>

                        <?php foreach ($allowed_statuses as $option) { ?>

                            <option
                                value="<?php echo htmlspecialchars($option); ?>"
                                <?php echo ($row["status"] === $option) ? "selected" : ""; ?>
                            >
                                <?php echo htmlspecialchars($option); ?>
                            </option>

                        <?php } ?>

                    </select>

                    <button type="submit" name="update_status">
                        Update Status
                    </button>

                </form>

            </div>

        <?php } ?>

    <?php } else { ?>

        <p>No complaints found.</p>

    <?php } ?>

    <p><a href="index.php">Back to Home</a></p>

</div>

</body>
</html>
