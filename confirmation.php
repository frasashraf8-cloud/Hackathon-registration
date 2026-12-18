
<?php

require_once "config/database.php";

$participant_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$participant_id || $participant_id <= 0) {
    die("Invalid registration ID.");
}

$sql = "SELECT id, full_name, email, university, participation_type,
        registration_date
        FROM participants
        WHERE id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Unable to retrieve registration information.");
}

$stmt->bind_param("i", $participant_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Registration not found.");
}

$participant = $result->fetch_assoc();

$stmt->close();
$conn->close();

$participant_name = htmlspecialchars($participant["full_name"], ENT_QUOTES, "UTF-8");
$email = htmlspecialchars($participant["email"], ENT_QUOTES, "UTF-8");
$university = htmlspecialchars($participant["university"], ENT_QUOTES, "UTF-8");
$participation_type = htmlspecialchars($participant["participation_type"], ENT_QUOTES, "UTF-8");

$registration_id = "HACK-" . str_pad($participant["id"], 4, "0", STR_PAD_LEFT);

include "includes/header.php";

?>

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<style>
/* Scoped badge styling */
.badge-page {
    min-height: 100vh;
    background: #0f172a;
    padding: 65px 20px;
}

.badge-wrapper {
    width: 100%;
    max-width: 850px;
    margin: 0 auto;
}

.badge-success {
    text-align: center;
    margin-bottom: 45px;
    padding: 0 15px;
}

.badge-card {
    width: 100%;
    background: #ffffff;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 25px 60px rgba(0,0,0,0.3);
    text-align: left;
}

.badge-header {
    background: linear-gradient(135deg, #0f172a, #312e81, #4c1d95);
    color: white;
    padding: 55px 55px;
    position: relative;
}

.badge-body {
    background: #ffffff;
    padding: 55px;
}

.badge-participant-name {
    color: #0f172a;
    font-size: clamp(27px, 5vw, 40px);
    font-weight: 800;
    line-height: 1.3;
    overflow-wrap: anywhere;
    margin: 0;
}

.badge-section-label {
    color: #64748b;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 14px;
}

.badge-registration {
    display: inline-flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
    background: #f5f3ff;
    border: 1px solid #ddd6fe;
    border-radius: 12px;
    padding: 16px 20px;
    margin-top: 24px;
    max-width: 100%;
}

.badge-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.badge-info-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 25px;
    min-width: 0;
}

.badge-info-box p {
    overflow-wrap: anywhere;
}

.badge-footer {
    margin-top: 42px;
    padding-top: 28px;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
}

.badge-status {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #f0fdf4;
    border: 1px solid #dcfce7;
    border-radius: 30px;
    padding: 12px 16px;
}

.badge-bottom {
    height: 6px;
    background: linear-gradient(to right, #8b5cf6, #6366f1, #3b82f6);
}

@media (max-width: 600px) {
    .badge-page {
        padding: 40px 15px;
    }

    .badge-header {
        padding: 35px 25px;
    }

    .badge-body {
        padding: 35px 25px;
    }

    .badge-info-grid {
        grid-template-columns: 1fr;
    }

    .badge-info-box {
        padding: 22px;
    }

    .badge-footer {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>


<main class="badge-page">

    <div class="badge-wrapper">

        <!-- Success Message -->
        <div class="badge-success">

            <div class="text-5xl mb-5">🎉</div>

            <h1 class="text-3xl md:text-4xl font-extrabold text-white mb-4">
                Registration Successful!
            </h1>

            <p class="text-slate-300 text-lg">
                You're officially part of Hackathon 2026.
                Get ready to build something extraordinary.
            </p>

        </div>


        <!-- Digital Badge -->
        <div class="badge-card">

            <!-- Top Accent -->
            <div class="h-2 bg-gradient-to-r from-violet-500 via-indigo-500 to-blue-500"></div>


            <!-- Header -->
            <div class="badge-header">

                <div class="flex justify-between items-start gap-4 mb-10">

                    <div>
                        <p class="text-xs sm:text-sm uppercase tracking-widest text-violet-300 font-semibold mb-3">
                            Official Event Pass
                        </p>

                        <p class="text-slate-400 text-sm">
                            PARTICIPANT EDITION · 2026
                        </p>
                    </div>

                    <span class="text-xs font-bold tracking-wider text-violet-200 border border-violet-400/40 bg-violet-400/10 rounded-full px-4 py-2">
                        VERIFIED
                    </span>

                </div>

                <h2 class="text-4xl md:text-5xl font-black text-white leading-tight">
                    HACKATHON <span class="text-violet-400">2026</span>
                </h2>

                <p class="text-indigo-200 mt-5 text-lg">
                    Think. Create. Innovate.
                </p>

                <div class="mt-8 w-16 h-1 rounded-full bg-violet-400"></div>

            </div>


            <!-- Badge Information -->
            <div class="badge-body">

                <!-- Participant Name -->
                <div class="mb-10">

                    <p class="badge-section-label">
                        This badge belongs to
                    </p>

                    <h3 class="badge-participant-name">
                        <?php echo $participant_name !== "" ? $participant_name : "Participant"; ?>
                    </h3>

                    <div class="badge-registration">

                        <span class="text-violet-600 text-sm font-semibold">
                            Registration ID
                        </span>

                        <span class="text-violet-900 font-bold text-sm">
                            <?php echo htmlspecialchars($registration_id); ?>
                        </span>

                    </div>

                </div>


                <!-- Participant Details -->
                <div class="badge-info-grid">

                    <div class="badge-info-box">

                        <p class="badge-section-label">
                            Participation Type
                        </p>

                        <p class="text-slate-900 font-bold text-lg">
                            <?php echo $participation_type; ?>
                        </p>

                    </div>


                    <div class="badge-info-box">

                        <p class="badge-section-label">
                            University
                        </p>

                        <p class="text-slate-900 font-bold text-lg">
                            <?php echo $university; ?>
                        </p>

                    </div>


                    <div class="badge-info-box" style="grid-column: 1 / -1;">

                        <p class="badge-section-label">
                            Registered Email Address
                        </p>

                        <p class="text-slate-900 font-semibold">
                            <?php echo $email; ?>
                        </p>

                    </div>

                </div>


                <!-- Footer -->
                <div class="badge-footer">

                    <div>
                        <p class="text-slate-900 font-extrabold tracking-wide">
                            HACKATHON 2026
                        </p>

                        <p class="text-xs text-slate-400 mt-2">
                            Official Digital Participant Badge
                        </p>
                    </div>


                    <div class="badge-status">

                        <span class="w-2.5 h-2.5 rounded-full bg-green-500"></span>

                        <span class="text-xs font-bold tracking-wide text-green-700">
                            REGISTRATION CONFIRMED
                        </span>

                    </div>

                </div>

            </div>


            <!-- Bottom Accent -->
            <div class="badge-bottom"></div>

        </div>


        <p class="text-slate-400 mt-8 text-sm text-center">
            Keep your registration ID for future reference.
        </p>

    </div>

</main>

<?php include "includes/footer.php"; ?>
