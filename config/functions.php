<?php

include '../config/db.php';
include '../helper/alert.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    if (empty($username) || empty($password)) {
        showAlert('info', 'Username and password are required');
    }

    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";


    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        session_start();
        $_SESSION['user_id'] = $row['user_id'];
        showAlert('success', 'Successfully login', '../admin/adminpanel.php');
    } else {
        showAlert('error', 'user not found', '../admin/login.php');
    }
};

if (isset($_POST['update'])) {

    $old  = $_POST['old_password'];
    $new  = $_POST['new_password'];
    $conf = $_POST['confirm_password'];

    if (!$old || !$new || !$conf) {
        showAlert('waning', "All fields required");
    }

    if ($new !== $conf) {
        showAlert('error', "New passwords do not match");
    }

    session_start();
    $user_id = $_SESSION['user_id'] ?? null;
    if (!$user_id) {
        showAlert('error', "User not found");
    }

    $sql = "SELECT * FROM users WHERE user_id = '$user_id' ";
    $result = $conn->query($sql);


    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $user_id = $row['user_id'];
        if (!$row || !$old === $row['password']) {
            exit("Old password incorrect");
        } else {
            $update = $conn->query("UPDATE users SET password = '$new' WHERE user_id = '$user_id' ");
        }
    }

    showAlert('success', "Password updated successfully", '../admin/adminpanel.php');
}


function get_user_data($conn, $user_id)
{
    $sql = "SELECT * FROM users WHERE user_id = '$user_id'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row;
    }
}

function get_selected_value($conn)
{
    $sql = "SELECT * FROM user_select";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row;
    }
}


function get_history($conn)
{

    $results = [];

    $sql = "SELECT * FROM game_history ORDER BY id DESC";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $results[] = $row;
        }
    }

    return $results;
}

function valOrNull($v)
{
    return ($v === '' || $v === null) ? "NULL" : (int)$v;
}

if (isset($_POST['save_game'])) {
    $A1 = valOrNull($_POST['A1'] ?? '');
    $A2 = valOrNull($_POST['A2'] ?? '');
    $B1 = valOrNull($_POST['B1'] ?? '');
    $B2 = valOrNull($_POST['B2'] ?? '');
    $C1 = valOrNull($_POST['C1'] ?? '');
    $C2 = valOrNull($_POST['C2'] ?? '');


    $conn->query("TRUNCATE TABLE user_select");
    sleep(3);

    $sql = "INSERT INTO user_select (A1,A2,B1,B2,C1,C2) VALUES ($A1,$A2,$B1,$B2,$C1,$C2) ";

    $conn->query($sql);
    showAlert('success', "Successfully Match Set", '../admin/adminpanel.php', 3000, false);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {

    $username = $_SESSION['user_id'];

    session_unset();
    session_destroy();
    session_write_close();

    showAlert(
        'success',
        'You have been successfully logged out',
        '/',
        3000
    );
    exit();
}
if (isset($_GET['action']) && $_GET['action'] == "get_selected_value") {
    $sql = "SELECT * FROM user_select";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $valuesArray = array_values($row);

        echo json_encode($valuesArray);
    } else {
        echo json_encode(["status" => "no_data"]);
    }

    exit;
}

if (isset($_GET['action']) && $_GET['action'] == "clear") {

    if ($conn->query("TRUNCATE TABLE user_select") === TRUE) {
        echo json_encode(["status" => "cleared"]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => $conn->error
        ]);
    }

    exit;
}


if (isset($_POST['action']) && $_POST['action'] === "saveResult") {

    header('Content-Type: application/json');

    if (isset($_POST['results']) && is_array($_POST['results'])) {

        $r = $_POST['results'];

        // 🎯 Safe value fetch (force int or NULL)
        $A1 = isset($r['A1']) && $r['A1'] !== '' ? (int)$r['A1'] : null;
        $A2 = isset($r['A2']) && $r['A2'] !== '' ? (int)$r['A2'] : null;
        $B1 = isset($r['B1']) && $r['B1'] !== '' ? (int)$r['B1'] : null;
        $B2 = isset($r['B2']) && $r['B2'] !== '' ? (int)$r['B2'] : null;
        $C1 = isset($r['C1']) && $r['C1'] !== '' ? (int)$r['C1'] : null;
        $C2 = isset($r['C2']) && $r['C2'] !== '' ? (int)$r['C2'] : null;

        // 📅 Date from JS or current
        $date = !empty($_POST['date']) ? $_POST['date'] : date("Y-m-d H:i:s");

        // ✅ Prepared Statement (SAFE)
        $stmt = $conn->prepare("INSERT INTO game_history (A1, A2, B1, B2, C1, C2, date) VALUES (?, ?, ?, ?, ?, ?, ?)");

        if (!$stmt) {
            echo json_encode([
                "status" => "error",
                "message" => "Prepare failed",
                "error" => $conn->error
            ]);
            exit;
        }

        $stmt->bind_param("iiiiiis", $A1, $A2, $B1, $B2, $C1, $C2, $date);

        if ($stmt->execute()) {
            echo json_encode([
                "status" => "success",
                "insert_id" => $stmt->insert_id
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Execute failed",
                "error" => $stmt->error
            ]);
        }

        $stmt->close();
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Results data missing or invalid"
        ]);
    }

    exit;
}


if (isset($_GET['action']) && $_GET['action'] === 'get_history_result') {


    header('Content-Type: application/json');

    $sql = "SELECT A1,A2,B1,B2,C1,C2
            FROM game_history
            ORDER BY id DESC
            LIMIT 1";

    $result = $conn->query($sql);

    if ($row = $result->fetch_assoc()) {
        echo json_encode(["status" => "success", "data" => $row]);
    } else {
        echo json_encode(["status" => "no_data"]);
    }
    exit;
}
