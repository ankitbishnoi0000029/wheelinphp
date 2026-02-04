<?php
session_start();
include '../config/db.php';
include '../config/functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
}
$userData = [];
$selectedValue = [];
if (isset($_SESSION['user_id'])) {
    $userData = get_user_data($conn, $_SESSION['user_id']);
    $selectedValue = get_selected_value($conn);
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../css/adminpanel.css">
</head>

<body>
    <div class="layout">
        <aside class="sidebar">
            <h2>🎮 Admin</h2>
            <button onclick="showSection('game')">🎯 Game Control</button>
            <button onclick="showSection('profile')">👤 Profile</button>
            <button onclick="showSection('password')">🔑 Password</button>
            <form method="post">
                <button class="logout" type="submit" name="logout">🚪 Logout</button>
            </form>
        </aside>

        <main class="main">

            <div class="topbar">
                <h2>Admin Dashboard</h2>
                <div class="toggle" onclick="toggleDark()">🌙 Dark Mode</div>
            </div>
            <!-- GAME CONTROL -->
            <div id="game" class="section active">
                <div class="card">
                    <h3>Game Control Panel</h3>
                    <form method='post' action="../config/functions.php">
                        <div class=" game-wrapper">
                            <div class="game-box">
                                <h4>Game A</h4>
                                <div class="dropdown-row">
                                    <select id="A1" name='A1' data-selected="<?= $selectedValue['A1'] ?? '' ?>">
                                    </select>
                                    <select id="A2" name='A2' data-selected="<?= $selectedValue['A2'] ?? '' ?>">
                                    </select>
                                </div>
                            </div>

                            <div class=" game-box">
                                <h4>Game B</h4>
                                <div class="dropdown-row">
                                    <select id="B1" name="B1" data-selected="<?= $selectedValue['B1'] ?? '' ?>">
                                    </select>
                                    <select id="B2" name="B2" data-selected="<?= $selectedValue['B2'] ?? '' ?>">
                                    </select>
                                </div>
                            </div>

                            <div class="game-box">
                                <h4>Game C</h4>
                                <div class="dropdown-row">
                                    <select id="C1" name="C1" data-selected="<?= $selectedValue['C1'] ?? '' ?>">
                                    </select>
                                    <select id="C2" name="C2" data-selected="<?= $selectedValue['C2'] ?? '' ?>">
                                    </select>
                                </div>
                            </div>
                        </div>
                        <button class="btn" id="saveBtn" style="margin-top:15px;width:100%" type="submit" name="save_game" onclick="handleSaveLoading()">💾 Save Result</button>
                    </form>


                </div>
            </div>
            <!-- PROFILE -->
            <div id="profile" class="section ">
                <div class="card">
                    <h3>Profile Info</h3>
                    <div class="form-grid">
                        <label>User Name</label>
                        <input value=<?php echo $userData['username']; ?> disabled>
                        <label>Name</label>
                        <input value=<?php echo $userData['name']; ?> placeholder="Profile Name">
                        <label>Mobile Number</label>
                        <input value=<?php echo $userData['phone']; ?> placeholder="Mobile Number">
                        <button class="btn">Save Profile</button>
                    </div>
                </div>
            </div>

            <!-- PASSWORD -->
            <div id="password" class="section">
                <div class="card">
                    <h3>Change Password</h3>
                    <div class="form-grid">
                        <form method="post" action="../config/functions.php">
                            <input type="password" name='old_password' placeholder="Old Password">
                            <input type="password" name='new_password' placeholder="New Password">
                            <input type="password" name='confirm_password' placeholder="Confirm Password">
                            <button class="btn" type="submit" name='update'>Update Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../js/adminpanel.js"></script>

</body>

</html>