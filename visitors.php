<?php
// Include database connection file
include('db.php');

$search = "";

// Check if search query is submitted
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// Fetch visitors matching search query or all visitors if search is empty
if (!empty($search)) {
    $stmt = $conn->prepare("SELECT * FROM visitors WHERE name LIKE ? OR phone LIKE ? ORDER BY id DESC");
    $searchTerm = "%" . $search . "%";
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT * FROM visitors ORDER BY id DESC";
    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor List - Visitor Management System</title>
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

    <!-- Visitor List Container -->
    <div class="container">
        <div class="card">
            <h2>All Visitors</h2>

            <!-- Search Form -->
            <form action="visitors.php" method="GET" class="search-box">
                <input type="text" name="search" placeholder="Search by name or phone number..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if (!empty($search)): ?>
                    <a href="visitors.php" class="btn btn-secondary">Clear Search</a>
                <?php endif; ?>
            </form>

            <!-- Visitor Table -->
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Purpose</th>
                            <th>Person to Visit</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($row['purpose']); ?></td>
                                    <td><?php echo htmlspecialchars($row['person_to_visit']); ?></td>
                                    <td><?php echo date('d M Y, h:i A', strtotime($row['check_in'])); ?></td>
                                    <td>
                                        <?php 
                                            if (!empty($row['check_out'])) {
                                                echo date('d M Y, h:i A', strtotime($row['check_out']));
                                            } else {
                                                echo "-";
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <?php if ($row['status'] == 'Inside'): ?>
                                            <span class="badge badge-checked-in">Inside</span>
                                        <?php else: ?>
                                            <span class="badge badge-checked-out"><?php echo htmlspecialchars($row['status']); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($row['status'] == 'Inside'): ?>
                                            <a href="checkout.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-checkout">Check Out</a>
                                        <?php else: ?>
                                            <span style="color: #888;">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" style="text-align: center; padding: 1.5rem;">
                                    <?php if (!empty($search)): ?>
                                        No visitors found matching "<strong><?php echo htmlspecialchars($search); ?></strong>".
                                    <?php else: ?>
                                        No visitors recorded yet.
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
