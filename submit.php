
<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $category = $_POST["category"];
    $location = trim($_POST["location"]);
    $description = trim($_POST["description"]);

    $sql = "INSERT INTO complaints
    (name, email, category, location, description)
    VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $name,
        $email,
        $category,
        $location,
        $description
    );

    if (mysqli_stmt_execute($stmt)) {

        $id = mysqli_insert_id($conn);

        echo "<h2>Complaint Submitted Successfully!</h2>";

        echo "<h3>Your Complaint ID: " . $id . "</h3>";

        echo "<p>Please save your Complaint ID.</p>";

        echo "<a href='track.php'>Track Complaint</a>";

    } else {

        echo "Complaint submission failed.";

    }

    mysqli_stmt_close($stmt);

} else {

    echo "Invalid request.";

}

?>
