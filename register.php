
<?php include 'includes/header.php'; ?>

<main class="registration-page">

    <?php if (isset($_GET["error"]) && $_GET["error"] === "email_exists"): ?>
        <div class="container mt-3">
            <div class="alert alert-warning text-center" role="alert">
                This email address is already registered.
                Please use another email address.
            </div>
        </div>
    <?php elseif (isset($_GET["error"]) && $_GET["error"] === "registration_failed"): ?>
        <div class="container mt-3">
            <div class="alert alert-danger text-center" role="alert">
                Registration failed. Please try again.
            </div>
        </div>
    <?php endif; ?>

    <div class="container py-5">

        <div class="text-center mb-5">
            <h1>Join the Hackathon</h1>
            <p>Fill in the information below to secure your place.</p>
        </div>

        <div class="registration-card mx-auto">

            <form action="process_registration.php" method="POST">

                <div class="row g-3">

                    <!-- Full Name -->
                    <div class="col-md-6">
                        <label for="full_name" class="form-label">
                            Full Name
                        </label>
                        <input type="text" class="form-control"
                               id="full_name" name="full_name"
                               placeholder="Enter your full name" required>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label for="email" class="form-label">
                            Email Address
                        </label>
                        <input type="email" class="form-control"
                               id="email" name="email"
                               placeholder="example@email.com" required>
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                        <label for="phone" class="form-label">
                            Phone Number
                        </label>
                        <input type="tel" class="form-control"
                               id="phone" name="phone"
                               placeholder="Enter your phone number" required>
                    </div>

                    <!-- University -->
                    <div class="col-md-6">
                        <label for="university" class="form-label">
                            University
                        </label>
                        <input type="text" class="form-control"
                               id="university" name="university"
                               placeholder="Enter your university" required>
                    </div>

                    <!-- Major -->
                    <div class="col-md-6">
                        <label for="major" class="form-label">
                            Major / Department
                        </label>
                        <input type="text" class="form-control"
                               id="major" name="major"
                               placeholder="Enter your major" required>
                    </div>

                    <!-- Academic Year -->
                    <div class="col-md-6">
                        <label for="academic_year" class="form-label">
                            Academic Year
                        </label>
                        <select class="form-select"
                                id="academic_year" name="academic_year" required>
                            <option value="" selected disabled>
                                Select your academic year
                            </option>
                            <option value="1st Year">1st Year</option>
                            <option value="2nd Year">2nd Year</option>
                            <option value="3rd Year">3rd Year</option>
                            <option value="4th Year">4th Year</option>
                            <option value="5th Year">5th Year</option>
                            <option value="Graduate">Graduate</option>
                        </select>
                    </div>

                    <!-- Team Name -->
                    <div class="col-md-6">
                        <label for="team_name" class="form-label">
                            Team Name (Optional)
                        </label>
                        <input type="text" class="form-control"
                               id="team_name" name="team_name"
                               placeholder="Enter your team name">
                    </div>

                    <!-- Participation Type -->
                    <div class="col-md-6">
                        <label for="participation_type" class="form-label">
                            Participation Type
                        </label>
                        <select class="form-select"
                                id="participation_type"
                                name="participation_type" required>
                            <option value="" selected disabled>
                                Select participation type
                            </option>
                            <option value="Individual">Individual</option>
                            <option value="Team">Team</option>
                        </select>
                    </div>

                    <!-- Skills -->
                    <div class="col-12">
                        <label for="skills" class="form-label">
                            Skills
                        </label>
                        <textarea class="form-control"
                                  id="skills" name="skills"
                                  rows="3"
                                  placeholder="Tell us about your skills..."></textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="col-12 text-center mt-4">
                        <button type="submit" class="btn btn-primary register-submit">
                            Submit Registration
                        </button>
                    </div>

                </div>

            </form>

        </div>

    </div>

</main>

<script src="assets/js/validation.js"></script>

<?php include 'includes/footer.php'; ?>
