
<?php

    session_start();

    if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
        header("Location: login.php");
        exit;
    }


    require_once "../config/database.php";

    // Get search and filter values
    $search = trim($_GET["search"] ?? "");
    $participation = $_GET["participation"] ?? "";

    // Build SQL query
    $sql = "SELECT id, full_name, email, university, participation_type, registration_date
            FROM participants
            WHERE 1=1";

    $params = [];
    $types = "";

    if ($search !== "") {
        $sql .= " AND (full_name LIKE ? OR email LIKE ?)";
        $search_value = "%" . $search . "%";

        $params[] = $search_value;
        $params[] = $search_value;

        $types .= "ss";
    }

    if ($participation === "Individual" || $participation === "Team") {
        $sql .= " AND participation_type = ?";

        $params[] = $participation;
        $types .= "s";
    }

    $sql .= " ORDER BY registration_date DESC";

    $stmt = $conn->prepare($sql);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | Hackathon Registration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/HackathonRegistration/assets/css/style.css">
</head>

<body>

    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

            <div>
                <h1>Admin Dashboard</h1>
                <p class="mb-0" style="color: white;">
                    Welcome, <?php echo htmlspecialchars($_SESSION["admin_username"]); ?>!
                    Here are the registered participants.
                </p>
            </div>

            <a href="logout.php" class="btn btn-danger">
                Logout
            </a>

        </div>

        <div class="card shadow-sm p-4">

            <h4 class="mb-3">Registered Participants</h4>

            <form method="GET" action="dashboard.php" class="row g-2 mb-4">

                <div class="col-md-6">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by name or email..."
                        value="<?php echo htmlspecialchars($search); ?>"
                    >
                </div>

                <div class="col-md-3">
                    <select name="participation" class="form-select">

                        <option value="">All Participants</option>

                        <option value="Individual"
                            <?php echo $participation === "Individual" ? "selected" : ""; ?>>
                            Individual
                        </option>

                        <option value="Team"
                            <?php echo $participation === "Team" ? "selected" : ""; ?>>
                            Team
                        </option>

                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">

                    <button type="submit" class="btn btn-primary w-100">
                        Search
                    </button>

                    <a href="dashboard.php" class="btn btn-secondary w-100">
                        Reset
                    </a>

                </div>

            </form>


            <div class="table-responsive">

                <table class="table table-striped table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>University</th>
                            <th>Participation</th>
                            <th>Registration Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($result && $result->num_rows > 0): ?>

                            <?php while ($participant = $result->fetch_assoc()): ?>

                                <tr>
                                    <td><?php echo htmlspecialchars($participant["id"]); ?></td>

                                    <td><?php echo htmlspecialchars($participant["full_name"]); ?></td>

                                    <td><?php echo htmlspecialchars($participant["email"]); ?></td>

                                    <td><?php echo htmlspecialchars($participant["university"]); ?></td>

                                    <td><?php echo htmlspecialchars($participant["participation_type"]); ?></td>

                                    <td><?php echo htmlspecialchars($participant["registration_date"]); ?></td>

                                    <td>
                                        <a href="participant.php?id=<?php echo $participant["id"]; ?>"
                                        class="btn btn-sm btn-primary">
                                            View
                                        </a>

                                        <form action="delete.php" method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this participant?');">

                                            <input type="hidden" name="id"
                                                value="<?php echo $participant["id"]; ?>">

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Delete
                                            </button>

                                        </form>
                                    </td>
                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    No participants registered yet.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>
</html>

<?php
$conn->close();
?>
