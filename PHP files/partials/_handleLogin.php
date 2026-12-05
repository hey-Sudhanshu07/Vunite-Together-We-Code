<?php
    $showError = false;
    $showAlert = false;
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        require __DIR__ . '/../connect.php';
        $user_email = $_POST["loginEmail"];
        $password = $_POST["loginPassword"];
        
        $sql = "SELECT * FROM `users` WHERE user_email = '$user_email'";
        $result = mysqli_query($conn, $sql);
        $num = mysqli_num_rows($result);
        if($num == 1){
            while($row = mysqli_fetch_assoc($result)){
                if(password_verify($password, $row['user_pass'])){
                    session_start();
                    $_SESSION['loggedin'] = true;
                    $_SESSION['sno'] = $row['sno'];
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['user_email'] = $row['user_email'];
                    $_SESSION['profile_pic'] = (!empty($row['profile_pic']) && strpos($row['profile_pic'], 'images/') === 0) ? $row['profile_pic'] : 'images/male_svg.svg';
                    header("Location: /index.php?login=true");
                    exit();
                }
                else{
                    $showError = "Invalid Credentials";
                }
            }
        }
        else{
            $showError = "Invalid Credentials";
        }
        $errorParam = urlencode($showError);
        header("Location: /index.php?login=false&error=$errorParam");
        exit();
    }
    
?>