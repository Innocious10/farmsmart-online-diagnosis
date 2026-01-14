<?php
// =======================
// FarmSmart Online Diagnosis
// =======================

// FORCE ERROR DISPLAY
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// CONNECT DATABASE
include "db.php";
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$resultText = "";

// HANDLE FORM SUBMISSION
if (isset($_POST['diagnose'])) {
    $crop = $_POST['crop'] ?? '';
    $symptom = $_POST['symptom'] ?? '';

    if ($crop === "" || $symptom === "") {
        $resultText = "<p class='error'>Please fill in all fields.</p>";
    } else {
        // Fetch all matching diseases
        $sql = "SELECT * FROM diseases WHERE crop='$crop' AND symptom LIKE '%$symptom%'";
        $query = mysqli_query($conn, $sql);

        if (!$query) {
            die("Query error: " . mysqli_error($conn));
        }

        if (mysqli_num_rows($query) > 0) {
            $resultText = "<table>
                <tr>
                    <th>Disease</th>
                    <th>Cause</th>
                    <th>Solution</th>
                    <th>Prevention</th>
                </tr>";
            while ($row = mysqli_fetch_assoc($query)) {
                $resultText .= "<tr>
                    <td>" . htmlspecialchars($row['disease']) . "</td>
                    <td>" . htmlspecialchars($row['cause']) . "</td>
                    <td>" . htmlspecialchars($row['solution']) . "</td>
                    <td>" . htmlspecialchars($row['prevention']) . "</td>
                </tr>";
            }
            $resultText .= "</table>";
        } else {
            $resultText = "<p class='error'>No matching disease found.</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>FarmSmart Online Diagnosis</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f4f8;
            color: #333;
        }
        h2 {
            text-align: center;
            color: #2c3e50;
            margin-top: 20px;
        }
        .container {
            width: 95%;
            max-width: 900px;
            margin: 20px auto;
            background: #fff;
            padding: 20px 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        form label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }
        form select, form input, form button {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
        }
        form button {
            background-color: #27ae60;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            margin-top: 15px;
            transition: background-color 0.3s;
        }
        form button:hover {
            background-color: #1e8449;
        }
        .error {
            color: red;
            font-weight: bold;
            margin-top: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #2980b9;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f6f9;
        }
        tr:hover {
            background-color: #d1ecf1;
        }
        @media (max-width: 768px) {
            form select, form input, form button {
                font-size: 16px;
            }
            th, td {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>FarmSmart Online Diagnosis</h2>

    <form method="POST">
        <label>Crop:</label>
        <select name="crop" required>
            <option value="">Select Crop</option>
            <?php
            $sql = "SELECT DISTINCT crop FROM diseases ORDER BY crop";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<option value=\"" . htmlspecialchars($row['crop']) . "\">" 
                         . htmlspecialchars($row['crop']) . "</option>";
                }
            }
            ?>
        </select>

        <label>Symptoms:</label>
        <input type="text" name="symptom" placeholder="e.g. yellow leaves, wilting" required>

        <button type="submit" name="diagnose">Diagnose</button>
    </form>

    <div>
        <?= $resultText ?>
    </div>
</div>

</body>
</html>
