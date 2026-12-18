
<?php

session_start();

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

// Only allow deletion through POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dashboard.php");
    exit;
}

$participant_id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$participant_id || $participant_id <= 0) {
    header("Location: dashboard.php");
    exit;
}

// Delete participant using a prepared statement
$sql = "DELETE FROM participants WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $participant_id);
$stmt->execute();

$stmt->close();
$conn->close();

header("Location: dashboard.php");
exit;

?>
