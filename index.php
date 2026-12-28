
<!DOCTYPE html>
<html>
<head>
    <title>CivicFix - Smart City Solution</title>
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<header class="main-header">

    <div class="logo">
        <h1>CivicFix</h1>
        <p>Smart City Complaint Management System</p>
    </div>

    <nav>
        <a href="index.php">Home</a>
        <a href="track.php">Track Complaint</a>
        <a href="admin.php">Admin</a>
    </nav>

</header>

<section class="hero">

    <h2>Make Your City Better With CivicFix</h2>

    <p>
        Report local problems, track your complaints
        and help build a cleaner and safer city.
    </p>

    <a href="#complaint-form" class="hero-btn">
        Report a Problem
    </a>

    <a href="track.php" class="hero-btn secondary-btn">
        Track Complaint
    </a>

</section>

<section class="features">

    <h2>How CivicFix Works</h2>

    <div class="feature-container">

        <div class="feature-card">
            <h3>01. Report</h3>
            <p>
                Submit your complaint by providing
                the problem details and location.
            </p>
        </div>

        <div class="feature-card">
            <h3>02. Track</h3>
            <p>
                Track your complaint using your
                unique Complaint ID.
            </p>
        </div>

        <div class="feature-card">
            <h3>03. Resolve</h3>
            <p>
                Check the latest status of your
                complaint updated by the admin.
            </p>
        </div>

    </div>

</section>

<div class="container" id="complaint-form">

    <h2>Report a Problem</h2>

    <p>Help us make our city better.</p>

    <form action="submit.php" method="POST"
          onsubmit="return validateForm()">

        <label>Full Name</label>

        <input type="text" name="name" id="name"
               placeholder="Enter your name" required>

        <label>Email Address</label>

        <input type="email" name="email"
               placeholder="Enter your email" required>

        <label>Complaint Category</label>

        <select name="category" required>

            <option value="">Select Category</option>
            <option>Garbage</option>
            <option>Road Damage</option>
            <option>Water Supply</option>
            <option>Streetlight</option>
            <option>Drainage</option>

        </select>

        <label>Location</label>

        <input type="text" name="location"
               placeholder="Enter your area" required>

        <label>Complaint Description</label>

        <textarea name="description" id="description"
                  placeholder="Describe your problem"
                  required></textarea>

        <button type="submit">Submit Complaint</button>

    </form>

</div>

<footer>
    <h3>CivicFix</h3>
    <p>Working Together for a Better City</p>
    <p>© 2026 CivicFix | Smart City Solution</p>
</footer>

<script src="script.js"></script>

</body>
</html>
