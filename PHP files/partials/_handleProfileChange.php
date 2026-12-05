<?php
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true){
    header('Location: index.php');
    exit();
}
require __DIR__ . '/../connect.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if(isset($_FILES['profilePicFile']) && $_FILES['profilePicFile']['error'] === UPLOAD_ERR_OK){
        $fileTmp = $_FILES['profilePicFile']['tmp_name'];
        $fileName = basename($_FILES['profilePicFile']['name']);
        $fileSize = $_FILES['profilePicFile']['size'];
        $fileType = mime_content_type($fileTmp);
        $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
        if(in_array($fileType, $allowed) && $fileSize <= 2 * 1024 * 1024){
            $uploadDir = __DIR__ . '/../images/profile_uploads/';
            if(!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $ext = pathinfo($fileName, PATHINFO_EXTENSION);
            $newName = uniqid('pp_', true) . '.' . $ext;
            $destPath = $uploadDir . $newName;
            if(move_uploaded_file($fileTmp, $destPath)){
                $profilePic = 'images/profile_uploads/' . $newName;
                $sno = intval($_SESSION['sno']);
                $sql = "UPDATE `users` SET profile_pic = '$profilePic' WHERE sno = $sno";
                if(mysqli_query($conn, $sql)){
                    $_SESSION['profile_pic'] = $profilePic;
                    header('Location: index.php?profilechangesuccess=true');
                    exit();
                }
            }
        }
    }
}
header('Location: index.php?profilechangesuccess=false');
exit();
?>
