<?php
require_once __DIR__ . '/../connect.php';

echo '
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #000000;">
    <div class="container-fluid">
    <a class="navbar-brand" href="index.php"><img src="images/logo.png" width="40" height="40" class="d-inline-block align-center" alt="logo">
        Vunite</a>
        
        <button id="navbarToggler" class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mr-auto"> 
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li> 
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Top Categories</a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">';

                    $sql = "SELECT category_name,category_id FROM `categories` LIMIT 10";
                    $result = mysqli_query($conn, $sql);
                    while($row = mysqli_fetch_assoc($result)){
                        echo '<a class="dropdown-item" href="threadlist.php?category=' . encodeId($row['category_id']) . '">' . $row['category_name'] . '</a>';
                    }
                    
                    echo '</div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact us.php">Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php" target="_blank">About us</a>
                </li>
            </ul>
            <!-- From Uiverse.io by satyamchaudharydev --> 
            <form class="form " method="get" action="search.php">
    <label for="search">
        <div class="search-container">
            <div class="search">
                <button type="submit" class="search-button">
                    <svg viewBox="0 0 24 24" aria-hidden="true" class="r-14j79pv r-4qtqp9 r-yyyyoo r-1xvli5t r-dnmrzs r-4wgw6l r-f727ji r-bnwqim r-1plcrui r-lrvibr">
                        <g>
                            <path d="M21.53 20.47l-3.66-3.66C19.195 15.24 20 13.214 20 11c0-4.97-4.03-9-9-9s-9 4.03-9 9 4.03 9 9 9c2.215 0 4.24-.804 5.808-2.13l3.66 3.66c.147.146.34.22.53.22s.385-.073.53-.22c.295-.293.295-.767.002-1.06zM3.5 11c0-4.135 3.365-7.5 7.5-7.5s7.5 3.365 7.5 7.5-3.365 7.5-7.5 7.5-7.5-3.365-7.5-7.5z"></path>
                        </g>
                    </svg>
                </button>
            </div>
            <input class="input" type="text" name="query" required="" placeholder="Search twitter" id="search">
            <div class="fancy-bg"></div>
            <button class="close-btn" type="reset">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
    </label>
</form>
            
        </div>';
?>

<?php
        if (isset($_SESSION['loggedin']) && $_SESSION['loggedin']==true)
        {
            $navPic = (isset($_SESSION['profile_pic']) && strpos($_SESSION['profile_pic'], 'images/') === 0) ? $_SESSION['profile_pic'] : 'images/male_svg.svg';
            echo ' 
            <div class="btn-group">
                <button id="userDropdownToggle" type="button" style="background: none; border: none;" onclick="document.getElementById(\'userDropdown\').classList.toggle(\'show\')">
                    <a class="nav-link dropdown-toggle" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                        <img src="' . $navPic . '" class="rounded-circle profile-pic" height="25" alt="profile">
                     </a>
                </button>  
                
                <div id="userDropdown" class="dropdown-menu dropdown-menu-right">
                    <h4 class="dropdown-header bg-warning text-dark">Welcome '.$_SESSION['username'].'</h4>
                    <div class="dropdown-divider"></div>

                    <a href="change_profile.php" class="dropdown-item d-flex align-items-center">
                        My Profile
                    </a>
                
                    <div class="dropdown-submenu">
                        <a href="#" class="dropdown-item dropdown-toggle" onclick="event.preventDefault(); this.nextElementSibling.classList.toggle(\'show\');">My Activity</a>
                        <ul class="dropdown-menu">
                            <li>
                                <a href="mythreads.php" class="dropdown-item d-flex align-items-center">
                                    My Threads 
                                </a>
                            </li>
                            <li>
                                <a href="mycomments.php" class="dropdown-item d-flex align-items-center">
                                    My Comments  
                                </a>
                            </li>
                            <li>
                                <a href="myreplies.php" class="dropdown-item d-flex align-items-center">
                                    My Replies
                                </a>
                            </li>
                        </ul>
                    </div>

                    
                    <a href="#" class="dropdown-item d-flex align-items-center" data-toggle="modal" data-target="#logoutmodal">
                        Logout
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="22" fill="currentColor" class="bi bi-box-arrow-right ms-2" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/>
                            <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/>
                        </svg>
                    </a>
                    
                </div>
            </div>
            ';
            


        }
        else {
            echo'
                        <div
            aria-label="User Login Button"
            tabindex="0"
            role="button"
            class="user-profile" data-toggle="modal" data-target="#twc"
            >
            <div class="user-profile-inner">
                <svg
                aria-hidden="true"
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                >
                <g data-name="Layer 2" id="Layer_2">
                    <path
                    d="m15.626 11.769a6 6 0 1 0 -7.252 0 9.008 9.008 0 0 0 -5.374 8.231 3 3 0 0 0 3 3h12a3 3 0 0 0 3-3 9.008 9.008 0 0 0 -5.374-8.231zm-7.626-4.769a4 4 0 1 1 4 4 4 4 0 0 1 -4-4zm10 14h-12a1 1 0 0 1 -1-1 7 7 0 0 1 14 0 1 1 0 0 1 -1 1z"
                    ></path>
                </g>
                </svg>
                <p>Log In</p>
            </div>
            </div>';
          
        }
       echo' 
        
    </div>
</nav>';


include 'login-register.php';
include 'logoutmodal.php';

echo "<script>
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('userDropdown');
        const toggle = document.getElementById('userDropdownToggle');
        const collapse = document.getElementById('navbarNav');
        const toggler = document.getElementById('navbarToggler');
        if (dropdown && toggle) {
            const isClickInsideDropdown = dropdown.contains(event.target);
            const isClickOnToggle = toggle.contains(event.target);
            if (!isClickInsideDropdown && !isClickOnToggle) {
                dropdown.classList.remove('show');
            }
        }
        if (collapse && toggler) {
            const isClickInsideCollapse = collapse.contains(event.target);
            const isClickOnNavbarToggler = toggler.contains(event.target);
            if (!isClickInsideCollapse && !isClickOnNavbarToggler && collapse.classList.contains('show')) {
                $(collapse).collapse('hide');
            }
        }
    });
</script>";

if (isset($_GET['signupsuccess']) && $_GET['signupsuccess']=="true") {
    echo '<div class="alert alert-success alert-dismissible fade show my-0" role="alert">
    <strong>Success!</strong> Your account has been created and you are now logged in. Welcome!
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    </div>';
}
if (isset($_GET['signupsuccess']) && $_GET['signupsuccess']=="false") {
    echo '<div class="alert alert-danger alert-dismissible fade show my-0" role="alert">
    <strong>Error!</strong> '.htmlspecialchars($_GET['error']).'
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    </div>';
}
if (isset($_GET['login']) && $_GET['login']=="false") {
    echo '<div class="alert alert-danger alert-dismissible fade show my-0" role="alert">
    <strong>Login failed!</strong> '.htmlspecialchars($_GET['error']).'
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    </div>';
}

?>