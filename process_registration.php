
<?php

// ==========================================
// 1. CONNECT TO DATABASE
// ==========================================

require_once "config/database.php";


// ==========================================
// 2. CHECK REQUEST METHOD
// ==========================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.php");
    exit;
}


// ==========================================
// 3. COLLECT FORM DATA
// ==========================================

$full_name = trim($_POST["full_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$university = trim($_POST["university"] ?? "");
$major = trim($_POST["major"] ?? "");
$academic_year = trim($_POST["academic_year"] ?? "");
$team_name = trim($_POST["team_name"] ?? "");
$skills = trim($_POST["skills"] ?? "");
$participation_type = trim($_POST["participation_type"] ?? "");


// ==========================================
// 4. VALIDATE FORM DATA
// ==========================================

if (
    empty($full_name) ||
    empty($email) ||
    empty($phone) ||
    empty($university) ||
    empty($major) ||
    empty($academic_year) ||
    empty($participation_type)
) {
    die("Please fill in all required fields.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Please enter a valid email address.");
}

if (!in_array($participation_type, ["Individual", "Team"], true)) {
    die("Invalid participation type.");
}


// ==========================================
// 5. INSERT DATA INTO DATABASE
// ==========================================

$sql = "INSERT INTO participants
        (full_name, email, phone, university, major,
         academic_year, team_name, skills, participation_type)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Something went wrong. Please try again later.");
}

$stmt->bind_param(
    "sssssssss",
    $full_name,
    $email,
    $phone,
    $university,
    $major,
    $academic_year,
    $team_name,
    $skills,
    $participation_type
);


// ==========================================
// 6. EXECUTE QUERY
// ==========================================

try {

    if ($stmt->execute()) {

        $participant_id = $conn->insert_id;

        $stmt->close();
        $conn->close();


        // ==========================================
        // 7. SEND CONFIRMATION EMAIL
        // ==========================================

        try {

            require_once "config/email.php";

            // Recipient
            $mail->addAddress($email, $full_name);

            // Email content
            $mail->isHTML(true);

            $mail->Subject = "Hackathon Registration Confirmed!";

            $safe_name = htmlspecialchars($full_name, ENT_QUOTES, "UTF-8");

            $mail->Body = "
                <div style='font-family: Arial, sans-serif; padding: 25px;
                            background-color: #f4f4f8; color: #333;'>

                    <div style='max-width: 550px; margin: auto;
                                background-color: white; padding: 30px;
                                border-radius: 12px;'>

                        <h2 style='color: #6d4aff;'>
                            Registration Confirmed!
                        </h2>

                        <p>Hello <strong>$safe_name</strong>,</p>

                        <p>
                            Congratulations! Your registration for
                            the Hackathon has been successfully received.
                        </p>

                        <p>
                            We are excited to have you participate.
                        </p>

                        <div style='background-color: #f1efff;
                                    padding: 15px; border-radius: 8px;'>

                            <strong>Registration ID:</strong>
                            #$participant_id

                        </div>

                        <p style='margin-top: 25px;'>
                            Thank you for registering!
                        </p>

                        <p style='color: #777;'>
                            Hackathon Registration Team
                        </p>

                    </div>

                </div>
            ";

            $mail->AltBody =
                "Hello $full_name, your Hackathon registration was successful. "
                . "Your registration ID is #$participant_id.";

            // Send email
            $mail->send();

        } catch (Throwable $e) {

            // Keep registration successful if email fails
            error_log("Confirmation email failed: " . $e->getMessage());

        }


        // ==========================================
        // 8. REDIRECT TO DIGITAL BADGE
        // ==========================================

        header("Location: confirmation.php?id=" . $participant_id);
        exit;
    }

} catch (mysqli_sql_exception $e) {

    $stmt->close();
    $conn->close();

    if ((int)$e->getCode() === 1062) {
        header("Location: register.php?error=email_exists");
        exit;
    }

    header("Location: register.php?error=registration_failed");
    exit;
}

?>
