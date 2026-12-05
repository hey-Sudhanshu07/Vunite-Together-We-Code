<?php
$showAlert = false;
$showError = false;
if($_SERVER["REQUEST_METHOD"] == "POST"){
    require __DIR__ . '/../connect.php';
    $user_email = $_POST["signupEmail"];
    $username=$_POST["username"];
    $password = $_POST["signupPassword"];
    $cpassword = $_POST["signupcPassword"];
    
    // Check whether this user_email exists
    $existSql = "SELECT * FROM `users` WHERE user_email = '$user_email'";
    $result = mysqli_query($conn, $existSql);
    $numExistRows = mysqli_num_rows($result);
    if($numExistRows > 0){
        $showError = "Email already in use";
    }
    // Check whether this username exists
    $existSql2 = "SELECT * FROM `users` WHERE user_email = '$user_email'";
    $result2 = mysqli_query($conn, $existSql2);
    $numExistRows2 = mysqli_num_rows($result2);
    if($numExistRows2 > 0){
        $showError = "username already taken";
    }
    else{
        if(($password == $cpassword)){
            // Determine profile picture: anonymous or uploaded custom
            $defaultPic = 'images/profile_svg.svg';
            $profilePic = $defaultPic;

            if(isset($_POST['profilePicOption']) && $_POST['profilePicOption'] === 'custom' && isset($_FILES['profilePicFile']) && $_FILES['profilePicFile']['error'] === UPLOAD_ERR_OK){
                $uploadDir = __DIR__ . '/../images/profile_uploads/';
                if(!is_dir($uploadDir)){
                    mkdir($uploadDir, 0755, true);
                }
                $fileTmp = $_FILES['profilePicFile']['tmp_name'];
                $fileName = basename($_FILES['profilePicFile']['name']);
                $fileSize = $_FILES['profilePicFile']['size'];
                $fileType = mime_content_type($fileTmp);

                // Validate type and size (max 2MB)
                $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
                if(in_array($fileType, $allowed) && $fileSize <= 2 * 1024 * 1024){
                    $ext = pathinfo($fileName, PATHINFO_EXTENSION);
                    $newName = uniqid('pp_', true) . '.' . $ext;
                    $destPath = $uploadDir . $newName;
                    if(move_uploaded_file($fileTmp, $destPath)){
                        $profilePic = 'images/profile_uploads/' . $newName;
                    }
                }
                // on failure, $profilePic remains default
            }

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO `users` (`user_email`,`username`, `user_pass`, `profile_pic`, `timestamp`) VALUES ('$user_email','$username', '$hash', '$profilePic', current_timestamp())";
            $result = mysqli_query($conn, $sql);
            if($result){
                // Fetch the newly created user
                $fetchSql = "SELECT sno, username, user_email, profile_pic FROM `users` WHERE user_email = '$user_email'";
                $fetchResult = mysqli_query($conn, $fetchSql);
                $user = mysqli_fetch_assoc($fetchResult);
                
                // Auto-login the user
                session_start();
                $_SESSION['loggedin'] = true;
                $_SESSION['sno'] = $user['sno'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_email'] = $user['user_email'];
                $_SESSION['profile_pic'] = $user['profile_pic'];
                
                $showAlert = true;
                header("Location: index.php?signupsuccess=true");
                exit();
            }
        }
        else{
            $showError = "Passwords do not match";
        }
    }
    header("Location: index.php?signupsuccess=false&error=$showError");
}
?>
