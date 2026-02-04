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
