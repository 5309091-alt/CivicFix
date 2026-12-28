
<?php
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Track Complaint - CivicFix</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>CivicFix</h1>
    <p>Track Your Complaint</p>

    <nav>
        <a href="index.php">Home</a>
        <a href="track.php">Track Complaint</a>
        <a href="admin.php">Admin</a>
    </nav>
</header>

<div class="container">

    <h2>Check Complaint Status</h2>

    <form method="GET" action="track.php">

        <label>Enter Complaint ID</label>

        <input type="number" name="id"
               placeholder="Enter your complaint ID"
               required>

        <button type="submit">Track Complaint</button>

    </form>

    <?php

    if (isset($_GET["id"])) {

        $id = (int) $_GET["id"];

        $stmt = mysqli_prepare(
            $conn,
            "SELECT * FROM complaints WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $id);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {

            echo "<h3>Complaint Details</h3>";

            echo "<p>Name: " .
                htmlspecialchars($row["name"]) . "</p>";

            echo "<p>Category: " .
                htmlspecialchars($row["category"]) . "</p>";

            echo "<p>Location: " .
                htmlspecialchars($row["location"]) . "</p>";

            echo "<p>Status: <b>" .
                htmlspecialchars($row["status"]) . "</b></p>";

        } else {

            echo "<p>Complaint not found!</p>";

        }

        mysqli_stmt_close($stmt);
    }

    ?>

</div>

<footer>
    <p>© 2026 CivicFix | Smart City Solution</p>
</footer>

</body>
</html>
