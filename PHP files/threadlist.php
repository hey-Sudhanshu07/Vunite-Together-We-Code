<?php
require 'connect.php';
?>

<?php
// cat_id == category (encoded value)
$categoryEncoded = isset($_GET['category']) ? $_GET['category'] : '';
$id = decodeId($categoryEncoded);
if ($id === false) {
    die('Invalid category identifier.');
}
$encodedCategory = encodeId($id);
$sql = "SELECT * FROM `categories` WHERE category_id = $id";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    $cat_name = $row['category_name'];
    $cat_desc = $row['category_description'];
}

$manualLinks = [
    'php' => 'https://www.php.net/manual/en/',
    'java' => 'https://docs.oracle.com/en/java/',
    'c' => 'https://en.cppreference.com/w/c',
    'c++' => 'https://en.cppreference.com/w/cpp',
    'cpp' => 'https://en.cppreference.com/w/cpp',
    'python' => 'https://docs.python.org/3/',
    'javascript' => 'https://developer.mozilla.org/en-US/docs/Web/JavaScript',
    'html' => 'https://developer.mozilla.org/en-US/docs/Web/HTML',
    'css' => 'https://developer.mozilla.org/en-US/docs/Web/CSS',
    'sql' => 'https://www.w3schools.com/sql/'
];

$defaultManualUrl = 'https://developer.mozilla.org/';
$normalizedCategory = strtolower(trim($cat_name));
$manualUrl = $defaultManualUrl;
if (isset($manualLinks[$normalizedCategory])) {
    $manualUrl = $manualLinks[$normalizedCategory];
} elseif (strpos($normalizedCategory, 'c++') !== false || strpos($normalizedCategory, 'cpp') !== false) {
    $manualUrl = $manualLinks['c++'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $cat_name; ?> Threads || Vunite</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="partials/layout.css">
</head>

<body>
    <?php
    require 'partials/_nav.php';
    ?>

    <?php
    $showAlert = false;
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
        $th_title = trim($_POST['title'] ?? '');
        $th_desc = trim($_POST['desc'] ?? '');
        $sno = isset($_SESSION['sno']) ? (int) $_SESSION['sno'] : 0;

        if ($th_title !== '' && $th_desc !== '' && $sno > 0) {
            $existStmt = mysqli_prepare($conn, "SELECT 1 FROM `threads` WHERE `thread_title` = ? AND `thread_desc` = ? AND `thread_user_id` = ? LIMIT 1");
            mysqli_stmt_bind_param($existStmt, 'ssi', $th_title, $th_desc, $sno);
            mysqli_stmt_execute($existStmt);
            mysqli_stmt_store_result($existStmt);
            $numExistRows = mysqli_stmt_num_rows($existStmt);
            mysqli_stmt_close($existStmt);

            if ($numExistRows > 0) {
                $multipleError = "thread already in the list.";
                echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <strong>Thread already exist!</strong> Please wait for community to respond.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                </div>';
            } else {
                // Insert thread into db
                $insertStmt = mysqli_prepare($conn, "INSERT INTO `threads` (`thread_title`, `thread_desc`, `thread_cat_id`, `thread_user_id`, `timestamp`) VALUES (?, ?, ?, ?, current_timestamp())");
                mysqli_stmt_bind_param($insertStmt, 'ssii', $th_title, $th_desc, $id, $sno);
                $showAlert = mysqli_stmt_execute($insertStmt);
                mysqli_stmt_close($insertStmt);
            }
        }
    }
    ?>

    <?php
    if ($showAlert) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Thread added successfully!</strong> Your thread has been added successfully. Please wait for community to respond.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                </div>';
    }
    ?>

    <div class="container my-3">
        <div class="jumbotron">
            <h1 class="display-4">Welcome to the <?php echo $cat_name; ?> corner.</h1>
            <p class="lead"><?php echo $cat_desc; ?></p>
            <hr class="my-4">
            <p>Feel free to browse through the threads and contribute to the discussions.</p>
            <a class="btn btn-warning btn-lg" href="<?php echo $manualUrl; ?>" target="_blank" rel="noopener noreferrer" role="button">Learn more</a>
        </div>
    </div>
    <div class="container">
        <h1>Start a Discussion</h1>
        <hr>

        <!--FORM ACTION  -->
        <?php
        if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
            echo '<div class="alert alert-success" role="alert">
            
            <p class="mb-0">
            <figure>
                <blockquote class="blockquote">
                    <p>Discussion is an exchange of knowledge;<br> an argument is an exchange of ignorance.</p>
                </blockquote>
                <figcaption class="blockquote-footer">
                    Robert Quillen <cite title="Source Title">brainyquote</cite>
                </figcaption>
                </figure>
                </p>
        </div>';
            echo "<form action='" . $_SERVER['REQUEST_URI'] . "' method='post' onsubmit='return validateForm()'>
            <div class='mb-3'>
                <label for='exampleInputEmail1' class='form-label'>Problem Title</label>
                <div class='position-relative'>
                    <input type='text' class='form-control' id='title' name='title' maxlength='150' style= 'height:55px'; aria-describedby='titleHelp' required oninput='updateTitleCharCount()' >
                    <div class='position-absolute text-muted' style='right: 10px; bottom: 5px;font-size: 0.9em;'>
                        <small id='titleCharCount'>150 characters remaining</small>
                    </div>
                </div>
            </div>
            <script>
                function updateTitleCharCount() {
                    var maxLength = 150;
                    var currentLength = document.getElementById('title').value.length;
                    var remaining = maxLength - currentLength;
                    document.getElementById('titleCharCount').innerText = remaining + ' characters remaining';
                }

                function updateDescCharCount() {
                    var maxLength = 1000;
                    var currentLength = document.getElementById('desc').value.length;
                    var remaining = maxLength - currentLength;
                    document.getElementById('descCharCount').innerText = remaining + ' characters remaining';
                }
            </script>
            <label for='floatingTextarea2Disabled'>Elaborate your concern</label>
            <div class='form-floating mb-3 position-relative'>
                <textarea class='form-control' placeholder='Leave a problem description...' id='desc' name='desc'
                    style='height: 100px; padding-right: 50px;' maxlength='1000' required oninput='updateDescCharCount()'></textarea>
                <div class='position-absolute text-muted' style='right: 10px; bottom: 10px; font-size: 0.9em;'>
                    <small id='descCharCount'>1000 characters remaining</small>
                </div>
                <input type='hidden' name='sno' value='" . $_SESSION['sno'] . "'>
            </div>
            <input type='hidden' name='submit' value='submit'>
            <button type='submit' class='btn btn-warning'>Submit</button>
        </form>";
        } else {
            echo '<div class="alert alert-secondary" role="alert">
                    <h4 class="alert-heading"><button type="button" class="btn btn-warning" data-toggle="modal" data-target="#twc">Login / Register</button> to start the discussion.</h4>
                    <hr>
                    <p class="mb-0">
                    <figure>
                        <blockquote class="blockquote">
                            <p>Discussion is an exchange of knowledge;<br> an argument is an exchange of ignorance.</p>
                        </blockquote>
                        <figcaption class="blockquote-footer">
                            Robert Quillen <cite title="Source Title">brainyquote</cite>
                        </figcaption>
                        </figure>
                        </p>
                </div>';
        }
        ?>
    </div>

    <script>
        function validateForm() {
            var title = document.getElementById("title").value;
            var desc = document.getElementById("desc").value;
            if (title == "" || desc == "") {
                alert("Both fields must be filled out");
                return false;
            }
            return true;
        }
    </script>

    <div class="container my-3">
        <h1>Browse Question</h1>
        <hr>

        <?php
        $limit = 5; // Number of threads per page
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $offset = ($page - 1) * $limit;

        $sql = "SELECT * FROM `threads` WHERE thread_cat_id = $id ORDER BY timestamp DESC LIMIT $limit OFFSET $offset";
        $result = mysqli_query($conn, $sql);
        $noResult = true;
        while ($row = mysqli_fetch_assoc($result)) {
            $thread_id = $row['thread_id'];
            $title = $row['thread_title'];
            $desc = $row['thread_desc'];
            $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
            $safeDesc = htmlspecialchars($desc, ENT_QUOTES, 'UTF-8');
            $safeDescPreview = htmlspecialchars(mb_substr($desc, 0, 100), ENT_QUOTES, 'UTF-8');
            $thread_time = $row['timestamp'];
            $uptime = date("F j, Y, g:i a", strtotime($thread_time));
            $noResult = false;
            //fetch_username
            $thread_user_id = $row['thread_user_id'];
            $sql2 = "SELECT username, profile_pic FROM `users` WHERE sno = '$thread_user_id'";
            $result2 = mysqli_query($conn, $sql2);
            $row2 = mysqli_fetch_assoc($result2);
            $posted_by = $row2['username'];
            $safePostedBy = htmlspecialchars($posted_by, ENT_QUOTES, 'UTF-8');
            $poster_pic = (!empty($row2['profile_pic']) && strpos($row2['profile_pic'], 'images/') === 0) ? $row2['profile_pic'] : 'images/male_svg.svg';

            echo '
        <div class="media mb-4">
            <img class="mr-3 rounded-circle" src="' . $poster_pic . '" width="34px" alt="Profile image">
            <div class="media-body">
                <p class="h5 my-0"><strong>' . $safePostedBy . '</strong> <small>' . $uptime . '</small></p>
                <p class="m-0"><a href="thread.php?threadid=' . encodeId($thread_id) . '">' . $safeTitle . '</a></p>
                ' . (mb_strlen($desc) > 100 ? $safeDescPreview . '... <a href="thread.php?threadid=' . encodeId($thread_id) . '">Read more</a>' : $safeDesc) . '
            </div>
        </div>';
        }
        if ($noResult) {
            echo '<div class="jumbotron jumbotron-fluid">
        <div class="container">
          <p class="display-4">No threads Found</p>
          <p class="lead">Be the first person to ask a question.</p>
        </div>
      </div>';
        }
        ?>

        <nav aria-label="Page navigation example" class="d-flex justify-content-center my-4">
            <ul class="pagination pagination-lg">
            <?php
            $sql = "SELECT COUNT(*) FROM `threads` WHERE thread_cat_id = $id";
            $result = mysqli_query($conn, $sql);
            $total_threads = mysqli_fetch_array($result)[0];
            $total_pages = ceil($total_threads / $limit);

            if ($page > 1) {
            echo '<li class="page-item"><a class="page-link" href="?category=' . $encodedCategory . '&page=' . ($page - 1) . '">Previous</a></li>';
            }

            for ($i = 1; $i <= $total_pages; $i++) {
            $active = ($i == $page) ? 'active' : '';
            echo '<li class="page-item ' . $active . '"><a class="page-link" href="?category=' . $encodedCategory . '&page=' . $i . '">' . $i . '</a></li>';
            }

            if ($page < $total_pages) {
            echo '<li class="page-item"><a class="page-link" href="?category=' . $encodedCategory . '&page=' . ($page + 1) . '">Next</a></li>';
            }
            ?>
            </ul>
        </nav>
        </div>

    <?php
    require 'partials/footer.php';
    ?>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>

</html>
