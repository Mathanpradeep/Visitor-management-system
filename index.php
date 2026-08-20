<?php
// Include database connection file
include('db.php');

$message = "";
$messageType = "";

// Check if form is submitted
if (isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $purpose = trim($_POST['purpose']);
    $person_to_visit = trim($_POST['person_to_visit']);

    // Validate inputs
    if (!empty($name) && !empty($phone) && !empty($purpose) && !empty($person_to_visit)) {
        // Prepare SQL Statement to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO visitors (name, phone, purpose, person_to_visit, check_in, status) VALUES (?, ?, ?, ?, NOW(), 'Inside')");
        $stmt->bind_param("ssss", $name, $phone, $purpose, $person_to_visit);

        if ($stmt->execute()) {
            $message = "Visitor registered successfully! Status is set to 'Inside'.";
            $messageType = "success";
        } else {
            $message = "Error registering visitor: " . $conn->error;
            $messageType = "danger";
        }

        $stmt->close();
    } else {
        $message = "Please fill in all fields.";
        $messageType = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Registration - Visitor Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Header / Navigation Bar -->
    <header>
        <h1>College Visitor Management</h1>
        <nav>
            <a href="index.php">Register Visitor</a>
            <a href="visitors.php">Visitor List</a>
        </nav>
    </header>

    <!-- Main Form Container -->
    <div class="container">
        <div class="card">
            <h2>Visitor Registration</h2>
            
            <!-- Success/Error Message Display -->
            <?php if (!empty($message)): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Visitor Registration Form -->
            <form action="index.php" method="POST">
                <div class="form-group">
                    <label for="name">Visitor Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter visitor's full name" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" id="phone" name="phone" placeholder="Enter phone number" required>
                </div>

                <div class="form-group">
                    <label for="purpose">Purpose of Visit</label>
                    <textarea id="purpose" name="purpose" rows="3" placeholder="Enter purpose of visit" required></textarea>
                </div>

                <div class="form-group">
                    <label for="person_to_visit">Person to Visit</label>
                    <input type="text" id="person_to_visit" name="person_to_visit" placeholder="Enter person or department name" required>
                </div>

                <button type="submit" name="register" class="btn btn-primary">Register Visitor</button>
            </form>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
