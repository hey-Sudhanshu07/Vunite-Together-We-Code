<?php
// Connect to the Database

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$servername = "localhost";
$username = "root";
$password = "";
$database = "forum data";

// Create a connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Die if connection was not successful
if (!$conn) {
    die("Sorry we failed to connect: " . mysqli_connect_error());
}

function encodeId($id) {
    $id = intval($id);
    $key = 0xA5A5A5A5;
    $packed = pack('N', $id ^ $key);
    return rtrim(strtr(base64_encode($packed), '+/', '-_'), '=');
}

function decodeId($encoded) {
    if (!is_string($encoded) || $encoded === '') {
        return false;
    }
    $padding = 4 - (strlen($encoded) % 4);
    if ($padding < 4) {
        $encoded .= str_repeat('=', $padding);
    }
    $decoded = base64_decode(strtr($encoded, '-_', '+/'));
    if ($decoded === false || strlen($decoded) !== 4) {
        return false;
    }
    $data = unpack('N', $decoded);
    if ($data === false) {
        return false;
    }
    return $data[1] ^ 0xA5A5A5A5;
}

function flashMessage($key, $message = null) {
    if ($message !== null) {
        $_SESSION['flash_messages'][$key] = $message;
        return;
    }
    if (isset($_SESSION['flash_messages'][$key])) {
        $msg = $_SESSION['flash_messages'][$key];
        unset($_SESSION['flash_messages'][$key]);
        return $msg;
    }
    return null;
}
?>