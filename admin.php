<?php
// =======================
// FarmSmart Admin Panel
// =======================

// SAFE SESSION START
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// CONNECT DATABASE
include "db.php";
if (!$conn) {
    die("Database connection not established!");
}

// CHECK LOGIN
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}

// HANDLE FORM SUBMISSION FOR ADDING DISEASE
$message = "";
if (isset($_POST['add_disease'])) {
    $crop = $_POST['crop'] ?? '';
    $symptom = $_POST['symptom'] ?? '';
    $disease = $_POST['disease'] ?? '';
    $cause = $_POST['cause'] ?? '';
    $solution = $_POST['solution'] ?? '';
    $prevention = $_POST['prevention'] ?? '';

    if ($crop && $symptom && $disease && $cause && $solution && $prevention) {
        $stmt = $conn->prepare("INSERT INTO diseases (crop, symptom, disease, cause, solution, prevention) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $crop, $symptom, $disease, $cause, $solution, $prevention);
        if ($stmt->execute()) {
            $message = "<p class='success'>Disease added successfully!</p>";
        } else {
            $message = "<p class='error'>Error: " . $stmt->error . "</p>";
        }
        $stmt->close();
    } else {
        $message = "<p class='error'>Please fill in all fields.</p>";
    }
}

// HANDLE DELETE
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM diseases WHERE id=$id");
    header("Location: admin.php");
    exit;
}

// FETCH ALL DISEASES
$result = $conn->query("SELECT * FROM diseases ORDER BY crop, disease");
?>

<!DOCTYPE html>
<html>
<head>
    <title>FarmSmart Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:0; padding:0; background-color:#f0f4f8; color:#333; }
        h2, h3 { text-align:center; color:#2c3e50; }
        .container { width:95%; max-width:1200px; margin:20px auto; background:#fff; padding:20px 30px; box-shadow:0 4px 10px rgba(0,0,0,0.1); border-radius:8px; }
        form label { font-weight:bold; display:block; margin-top:15px; }
        form input, form select, form textarea, form button { width:100%; padding:10px; margin-top:5px; border-radius:5px; border:1px solid #ccc; font-size:14px; }
        form button { background-color:#27ae60; color:white; border:none; cursor:pointer; margin-top:15px; font-weight:bold; transition:background-color 0.3s; }
        form button:hover { background-color:#1e8449; }
        .success { color:green; font-weight:bold; }
        .error { color:red; font-weight:bold; }
        table { width:100%; border-collapse:collapse; margin-top:25px; }
        th, td { border:1px solid #ddd; padding:10px; text-align:left; }
        th { background-color:#2980b9; color:white; }
        tr:nth-child(even) { background-color:#f2f6f9; }
        tr:hover { background-color:#d1ecf1; }
        a.delete { color:#e74c3c; text-decoration:none; font-weight:bold; }
        a.delete:hover { text-decoration:underline; }
        @media (max-width:768px) { form input, form select, form textarea, form button { font-size:16px; } th, td { font-size:14px; } }
    </style>
</head>
<body>
<div class="container">
<h2>FarmSmart Admin Panel</h2>

<p><a href="logout.php">Logout</a></p>

<?= $message ?>

<h3>Add New Disease</h3>
<form method="POST">
    <label>Crop:</label>
    <input type="text" name="crop" placeholder="e.g. Maize" required>

    <label>Symptoms (comma-separated):</label>
    <input type="text" name="symptom" placeholder="e.g. yellow leaves, wilting" required>

    <label>Disease Name:</label>
    <input type="text" name="disease" required>

    <label>Cause:</label>
    <textarea name="cause" required></textarea>

    <label>Solution:</label>
    <textarea name="solution" required></textarea>

    <label>Prevention:</label>
    <textarea name="prevention" required></textarea>

    <button type="submit" name="add_disease">Add Disease</button>
</form>

<hr>

<h3>Existing Diseases</h3>
<table>
<tr>
    <th>ID</th>
    <th>Crop</th>
    <th>Symptoms</th>
    <th>Disease</th>
    <th>Cause</th>
    <th>Solution</th>
    <th>Prevention</th>
    <th>Action</th>
</tr>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['crop']) ?></td>
    <td><?= htmlspecialchars($row['symptom']) ?></td>
    <td><?= htmlspecialchars($row['disease']) ?></td>
    <td><?= htmlspecialchars($row['cause']) ?></td>
    <td><?= htmlspecialchars($row['solution']) ?></td>
    <td><?= htmlspecialchars($row['prevention']) ?></td>
    <td>
        <a class="delete" href="admin.php?delete_id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
