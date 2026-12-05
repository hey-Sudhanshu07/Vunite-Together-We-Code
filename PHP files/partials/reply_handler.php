<?php
// reply_handler.php
session_start();
require_once __DIR__ . '/../connect.php'; // Load the database connection and helpers

if (!$conn) {
    die('Database connection not available.');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['reply'], $_POST['comment_id'], $_POST['thread_id'], $_POST['user_id'])) {
        $reply = $_POST['reply'];
        $commentId = is_numeric($_POST['comment_id']) ? intval($_POST['comment_id']) : decodeId($_POST['comment_id']);
        $threadId = is_numeric($_POST['thread_id']) ? intval($_POST['thread_id']) : decodeId($_POST['thread_id']);
        $userId = intval($_SESSION['sno'] ?? $_POST['user_id']);

        if ($commentId === false || $threadId === false) {
            flashMessage('reply_status', 'Invalid reply identifier.');
            header("Location: ../index.php");
            exit();
        }

        $threadIdEncoded = encodeId($threadId);

        $sql = "INSERT INTO replies (reply_content, comment_id, thread_id, user_id, reply_time) VALUES (?, ?, ?, ?, NOW())";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("siii", $reply, $commentId, $threadId, $userId);
            if ($stmt->execute()) {
                flashMessage('reply_status', 'Reply added successfully! Thank you for joining the community discussions.');
                header("Location: ../thread.php?threadid=$threadIdEncoded");
                exit();
            }
        }

        flashMessage('reply_status', 'Reply not added! Please try again later.');
        header("Location: ../thread.php?threadid=$threadIdEncoded");
        exit();
    } else {
        header("Location: ../index.php");
        exit();
    }
} else {
    header("Location: ../index.php");
    exit();
}
?>