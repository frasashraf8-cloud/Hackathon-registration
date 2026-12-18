
<?php

session_start();

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

// Get participant ID from URL
$participant_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$participant_id || $participant_id <= 0) {
    die("Invalid registration ID.");
}

// Retrieve participant information
$sql = "SELECT * FROM participants WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $participant_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Participant not found.");
}

$participant = $result->fetch_assoc();

$stmt->close();
$conn->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Participant Details | Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/HackathonRegistration/assets/css/style.css">
</head>

<body>

    <div class="container py-5">

        <div class="card shadow-lg p-4 mx-auto" style="max-width: 750px;">

            <h2 class="mb-4">Participant Details</h2>

            <div class="row g-3">

                <div class="col-md-6">
                    <strong>Full Name</strong>
                    <p><?php echo htmlspecialchars($participant["full_name"]); ?></p>
                </div>

                <div class="col-md-6">
                    <strong>Email</strong>
                    <p><?php echo htmlspecialchars($participant["email"]); ?></p>
                </div>

                <div class="col-md-6">
                    <strong>Phone</strong>
                    <p><?php echo htmlspecialchars($participant["phone"]); ?></p>
                </div>

                <div class="col-md-6">
                    <strong>University</strong>
                    <p><?php echo htmlspecialchars($participant["university"]); ?></p>
                </div>

                <div class="col-md-6">
                    <strong>Major</strong>
                    <p><?php echo htmlspecialchars($participant["major"]); ?></p>
                </div>

                <div class="col-md-6">
                    <strong>Academic Year</strong>
                    <p><?php echo htmlspecialchars($participant["academic_year"]); ?></p>
                </div>

                <div class="col-md-6">
                    <strong>Team Name</strong>
                    <p><?php echo htmlspecialchars($participant["team_name"] ?: "Not provided"); ?></p>
                </div>

                <div class="col-md-6">
                    <strong>Participation Type</strong>
                    <p><?php echo htmlspecialchars($participant["participation_type"]); ?></p>
                </div>

                <div class="col-12">
                    <strong>Skills</strong>
                    <p><?php echo nl2br(htmlspecialchars($participant["skills"] ?: "Not provided")); ?></p>
                </div>

                <div class="col-12">
                    <strong>Registration Date</strong>
                    <p><?php echo htmlspecialchars($participant["registration_date"]); ?></p>
                </div>

            </div>

            <div class="mt-4">
                <a href="dashboard.php" class="btn btn-secondary">
                    Back to Dashboard
                </a>
            </div>

        </div>

    </div>

</body>
</html>
