<?php
include '../config/db.php';
include '../config/functions.php';

$results = get_history($conn);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Results - History</title>
    <link rel="stylesheet" href="../css/history.css">

</head>

<body>

    <div class="header">
        <div class="title">🎮 Game Results History</div>
        <button class="toggle-btn" onclick="toggleMode()">Toggle Dark Mode</button>
    </div>

    <div class="main-section">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>A</th>
                    <th>B</th>
                    <th>C</th>
                    <th>Date</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>

            <tbody>
                <?php foreach ($results as $key => $value) { ?>
                    <tr>
                        <td><?php echo $key + 1; ?></td>
                        <td><?php echo $value['A1'] . "" . $value['A2']; ?></td>
                        <td><?php echo $value['B1'] . "" . $value['B2']; ?></td>
                        <td><?php echo $value['C1'] . "" . $value['C2']; ?></td>
                        <td><?= date("d/m/Y", strtotime($value['date'])) ?></td>
                        <td><?php echo date("h:i A", strtotime($value['date'])); ?></td>
                    </tr>
                <?php } ?>
            </tbody>

            </tbody>
        </table>
    </div>

    <script>
        function toggleMode() {
            document.body.classList.toggle("dark");
        }
    </script>

</body>

</html>