
<?php
$submitted = false;
$errors = [];
$data = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fields = [
        "first_name",
        "last_name",
        "dob",
        "gender",
        "email",
        "phone",
        "address",
        "qualification",
        "course",
        "percentage"
    ];

    foreach ($fields as $field) {
        $data[$field] = trim($_POST[$field] ?? "");
    }

    // Server-side validation
    foreach ($fields as $field) {
        if ($data[$field] === "") {
            $errors[] = ucfirst(str_replace("_", " ", $field))
                      . " is required.";
        }
    }

    if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (!preg_match('/^[0-9+\-\s]{7,15}$/', $data["phone"])) {
        $errors[] = "Please enter a valid phone number.";
    }

    if ($data["percentage"] !== "" &&
        (!is_numeric($data["percentage"]) ||
         $data["percentage"] < 0 ||
         $data["percentage"] > 100)) {
        $errors[] = "Percentage must be between 0 and 100.";
    }

    if (!$errors) {
        $submitted = true;
    }
}

// Safe HTML output
function e($value) {
    return htmlspecialchars(
        $value ?? "",
        ENT_QUOTES,
        "UTF-8"
    );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Online Application Form</title>

    <link rel="stylesheet" href="style.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js">
    </script>

    <script src="script.js" defer></script>
</head>

<body>

<div class="container">

<?php if ($submitted): ?>

    <!-- SUCCESSFUL APPLICATION DISPLAY -->

    <div class="success-message">
        <h2>✓ Application Submitted Successfully!</h2>
        <p>Your registration information has been received.</p>
    </div>

    <div class="application">

        <div class="application-header">
            <h1>APPLICATION FORM</h1>
            <p>STUDENT REGISTRATION DETAILS</p>
        </div>

        <div class="application-body">

            <h3>Personal Information</h3>

            <table>
                <tr>
                    <th>First Name</th>
                    <td><?= e($data["first_name"]) ?></td>
                </tr>

                <tr>
                    <th>Last Name</th>
                    <td><?= e($data["last_name"]) ?></td>
                </tr>

                <tr>
                    <th>Date of Birth</th>
                    <td><?= e($data["dob"]) ?></td>
                </tr>

                <tr>
                    <th>Gender</th>
                    <td><?= e($data["gender"]) ?></td>
                </tr>

                <tr>
                    <th>Email Address</th>
                    <td><?= e($data["email"]) ?></td>
                </tr>

                <tr>
                    <th>Phone Number</th>
                    <td><?= e($data["phone"]) ?></td>
                </tr>

                <tr>
                    <th>Address</th>
                    <td><?= e($data["address"]) ?></td>
                </tr>
            </table>

            <h3>Educational Information</h3>

            <table>
                <tr>
                    <th>Qualification</th>
                    <td><?= e($data["qualification"]) ?></td>
                </tr>

                <tr>
                    <th>Course Applied For</th>
                    <td><?= e($data["course"]) ?></td>
                </tr>

                <tr>
                    <th>Percentage / Marks</th>
                    <td><?= e($data["percentage"]) ?>%</td>
                </tr>
            </table>

            <div class="declaration">
                <p>
                    I hereby declare that the information
                    provided above is true and correct
                    to the best of my knowledge.
                </p>
            </div>

            <div class="signature">
                <p>Applicant Signature: ______________</p>
                <p>Date: <?= date("d-m-Y") ?></p>
            </div>

        </div>
    </div>

    <div class="action-buttons">
        <button onclick="window.print()">
            Print Application
        </button>

        <a href="index.php" class="back-button">
            New Application
        </a>
    </div>

<?php else: ?>

    <!-- REGISTRATION FORM -->

    <div class="form-header">
        <h1>ONLINE APPLICATION FORM</h1>
        <p>Student Registration Portal</p>
    </div>

    <?php if ($errors): ?>
        <div class="error-message">
            <strong>Please correct the following errors:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php"
          id="applicationForm">

        <h3>Personal Information</h3>

        <div class="form-grid">

            <div class="form-group">
                <label>First Name *</label>
                <input type="text" name="first_name"
                       placeholder="Enter first name"
                       value="<?= e($data["first_name"] ?? "") ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Last Name *</label>
                <input type="text" name="last_name"
                       placeholder="Enter last name"
                       value="<?= e($data["last_name"] ?? "") ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Date of Birth *</label>
                <input type="date" name="dob"
                       value="<?= e($data["dob"] ?? "") ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Gender *</label>
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <?php foreach (["Male", "Female", "Other"] as $g): ?>
                        <option value="<?= e($g) ?>"
                            <?= ($data["gender"] ?? "") === $g
                                ? "selected" : "" ?>>
                            <?= e($g) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Email Address *</label>
                <input type="email" name="email"
                       placeholder="example@email.com"
                       value="<?= e($data["email"] ?? "") ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Phone Number *</label>
                <input type="tel" name="phone"
                       placeholder="Enter phone number"
                       value="<?= e($data["phone"] ?? "") ?>"
                       required>
            </div>

            <div class="form-group full-width">
                <label>Full Address *</label>
                <textarea name="address"
                          placeholder="Enter your full address"
                          required><?= e($data["address"] ?? "") ?></textarea>
            </div>

        </div>

        <h3>Educational Information</h3>

        <div class="form-grid">

            <div class="form-group">
                <label>Qualification *</label>
                <select name="qualification" required>
                    <option value="">Select Qualification</option>
                    <?php
                    $qualifications = [
                        "SSLC",
                        "PUC",
                        "Diploma",
                        "Undergraduate",
                        "Postgraduate"
                    ];

                    foreach ($qualifications as $q):
                    ?>
                        <option value="<?= e($q) ?>"
                            <?= ($data["qualification"] ?? "") === $q
                                ? "selected" : "" ?>>
                            <?= e($q) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Course Applied For *</label>
                <select name="course" required>
                    <option value="">Select Course</option>
                    <?php
                    $courses = [
                        "BCA",
                        "BBA",
                        "B.Com",
                        "B.Sc",
                        "MCA",
                        "MBA",
                        "Other"
                    ];

                    foreach ($courses as $c):
                    ?>
                        <option value="<?= e($c) ?>"
                            <?= ($data["course"] ?? "") === $c
                                ? "selected" : "" ?>>
                            <?= e($c) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Percentage / Marks *</label>
                <input type="number" name="percentage"
                       min="0" max="100" step="0.01"
                       placeholder="Enter percentage"
                       value="<?= e($data["percentage"] ?? "") ?>"
                       required>
            </div>

        </div>

        <div class="declaration">
            <label>
                <input type="checkbox" id="declaration"
                       required>
                I declare that all information provided
                is true and correct.
            </label>
        </div>

        <div class="submit-area">
            <button type="submit" id="submitBtn">
                Submit Application
            </button>

            <button type="reset" class="reset-btn">
                Reset Form
            </button>
        </div>

    </form>

<?php endif; ?>

</div>

</body>
</html>
