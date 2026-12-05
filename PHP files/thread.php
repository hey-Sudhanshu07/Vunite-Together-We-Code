<?php
require 'connect.php';

$threadIdEncoded = isset($_GET['threadid']) ? $_GET['threadid'] : '';
$id = decodeId($threadIdEncoded);
if ($id === false) {
    die('Invalid thread identifier.');
}

$commentWarning = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['comment_submit'])) {
    $comment = $_POST['comment'] ?? '';
    $sno = intval($_POST['sno'] ?? 0);

    if (trim($comment) === '' || $sno === 0) {
        $commentWarning = 'Comment cannot be empty.';
    } else {
        $existStmt = $conn->prepare("SELECT 1 FROM `comments` WHERE `comment_content` = ? AND `comment_by` = ? LIMIT 1");
        $existStmt->bind_param('si', $comment, $sno);
        $existStmt->execute();
        $existStmt->store_result();
        $numExistRows = $existStmt->num_rows;
        $existStmt->close();
        if ($numExistRows > 0) {
            $commentWarning = 'Your comment is already counted!';
        } else {
            $insertStmt = $conn->prepare("INSERT INTO `comments` (`comment_content`, `thread_id`, `comment_by`, `comment_time`) VALUES (?, ?, ?, current_timestamp())");
            $insertStmt->bind_param('sii', $comment, $id, $sno);
            if ($insertStmt->execute()) {
                $insertStmt->close();
                flashMessage('comment_status', 'Comment added successfully! Thank you for joining the community discussions.');
                header("Location: thread.php?threadid=$threadIdEncoded");
                exit();
            } else {
                $insertStmt->close();
                $commentWarning = 'Unable to add your comment right now. Please try again.';
            }
        }
    }
}

$sql = "SELECT * FROM `threads` WHERE thread_id = $id";
$result = mysqli_query($conn, $sql);
if ($row = mysqli_fetch_assoc($result)) {
    $title = $row['thread_title'];
    $desc = $row['thread_desc'];
    $time = $row['timestamp'];
    $uptime = date("M j, Y, g:i a", strtotime($time));
    $thread_user_id = $row['thread_user_id'];
    $sql2 = "SELECT username, profile_pic FROM `users` WHERE sno = '$thread_user_id'";
    $result2 = mysqli_query($conn, $sql2);
    $row2 = mysqli_fetch_assoc($result2);
    $posted_by = $row2['username'];
    $poster_pic = (!empty($row2['profile_pic']) && strpos($row2['profile_pic'], 'images/') === 0) ? $row2['profile_pic'] : 'images/male_svg.svg';
} else {
    die('Thread not found.');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Threads || Vunite</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="partials/layout.css">
</head>

<body>
    <?php
    require 'partials/_nav.php';
    ?>

    <?php
    $threadIdEncoded = isset($_GET['threadid']) ? $_GET['threadid'] : '';
    $id = decodeId($threadIdEncoded);
    if ($id === false) {
        die('Invalid thread identifier.');
    }
    $sql = "SELECT * FROM `threads` WHERE thread_id = $id";
    $result = mysqli_query($conn, $sql);
    if ($row = mysqli_fetch_assoc($result)) {
        $title = $row['thread_title'];
        $desc = $row['thread_desc'];
        $time = $row['timestamp'];
        $uptime = date("M j, Y, g:i a", strtotime($time));
        $thread_user_id = $row['thread_user_id'];
        $sql2 = "SELECT username, profile_pic FROM `users` WHERE sno = '$thread_user_id'";
        $result2 = mysqli_query($conn, $sql2);
        $row2 = mysqli_fetch_assoc($result2);
        $posted_by = $row2['username'];
        $poster_pic = (!empty($row2['profile_pic']) && strpos($row2['profile_pic'], 'images/') === 0) ? $row2['profile_pic'] : 'images/male_svg.svg';
    } else {
        die('Thread not found.');
    }
    ?>

    <?php
    $commentMessage = flashMessage('comment_status');
    $replyMessage = flashMessage('reply_status');

    if ($commentMessage) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>' . $commentMessage . '</strong>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                </div>';
    }
    if ($replyMessage) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>' . $replyMessage . '</strong>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                </div>';
    }
    ?>

    <div class="container my-3">
        <div class="jumbotron">
            <h1 class="display-4"><?php echo $title; ?></h1>
            <p class="lead"><?php echo nl2br($desc); ?></p>
            <hr class="my-4">
            <p class="h5 my-0">Posted by:
                <img src="<?php echo $poster_pic; ?>" width="30" height="30" class="rounded-circle mr-2">
                <strong><?php echo $posted_by . '</strong><small><em> ' . $uptime; ?></em></small>
            </p>
        </div>
    </div>

    <div class="container my-3">
        <h1>Post a Comment</h1>
        <hr>
        <?php
        if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
            echo '<div class="alert alert-success" role="alert">
                <p class="mb-0">
                <figure>
                    <blockquote class="blockquote">
                        <p>Feedback is the compass for greatness; it tells you what to avoid, what to learn, and where to excel</p>
                    </blockquote>
                    <figcaption class="blockquote-footer">
                        Henrik Ceder <cite title="Source Title"> Netigate</cite>
                    </figcaption>
                    </figure>
                    </p>
            </div>';

            echo "<form action='" . $_SERVER['REQUEST_URI'] . "' method='post'>
                <!-- <label for='floatingTextarea2Disabled'>Comment</label> -->
                <div class='form-floating mb-3' style='position: relative;'>
                        <textarea class='form-control' placeholder='Type your comment here...' name='comment' id='comment' maxlength='1000' required
                        style='height: 100px' oninput='updateCharCount()'></textarea>
                    <input type='hidden' name='sno' value='" . $_SESSION['sno'] . "'>
                    <small id='charCount' class='form-text text-muted' style='position: absolute; right: 10px; bottom: 10px;'>1000 characters remaining</small>
                </div>
                <script>
                    function updateCharCount() {
                        const textarea = document.getElementById('comment');
                        const charCount = document.getElementById('charCount');
                        const remaining = 1000 - textarea.value.length;
                        charCount.textContent = remaining + ' characters remaining';
                    }
                </script>
                <button type='submit' name='comment_submit' class='btn btn-warning'>Post Comment</button>
            </form>";
        } else {
            echo '<div class="alert alert-secondary" role="alert">
                <h4 class="alert-heading"><button type="button" class="btn btn-warning" data-toggle="modal" data-target="#twc">Login / Register</button> to start the discussion.</h4>
                <hr>
                <p class="mb-0">
                <figure>
                    <blockquote class="blockquote">
                        <p>Feedback is the compass for greatness; it tells you what to avoid, what to learn, and where to excel</p>
                    </blockquote>
                    <figcaption class="blockquote-footer">
                        Henrik Ceder <cite title="Source Title"> Netigate</cite>
                    </figcaption>
                    </figure>
                    </p>
            </div>';
        }
        ?>
    </div>

    <div class="container my-3">
        <h1>Discussion Corner</h1>
        <hr>

        <?php
        $comments_per_page = 5;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $offset = ($page - 1) * $comments_per_page;

        $sql = "SELECT COUNT(*) AS total_comments FROM `comments` WHERE thread_id = $id";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        $total_comments = $row['total_comments'];
        $total_pages = ceil($total_comments / $comments_per_page);

        $sql = "SELECT * FROM `comments` WHERE thread_id = $id ORDER BY comment_time DESC LIMIT $comments_per_page OFFSET $offset";
        $result = mysqli_query($conn, $sql);
        $noResult = true;
        while ($row = mysqli_fetch_assoc($result)) {
            $commentThreadId = $row['thread_id'];
            $content = $row['comment_content'];
            $safeContent = htmlspecialchars($content, ENT_QUOTES, 'UTF-8');
            $comment_time = $row['comment_time'];
            $uptime = date("M j, Y, g:i a", strtotime($comment_time));
            $noResult = false;

            $thread_user_id = $row['comment_by'];
            $sql2 = "SELECT username, profile_pic FROM `users` WHERE sno = '$thread_user_id'";
            $result2 = mysqli_query($conn, $sql2);
            $row2 = mysqli_fetch_assoc($result2);
            $posted_by = $row2['username'];
            $safePostedBy = htmlspecialchars($posted_by, ENT_QUOTES, 'UTF-8');
            $commenter_pic = (!empty($row2['profile_pic']) && strpos($row2['profile_pic'], 'images/') === 0) ? $row2['profile_pic'] : 'images/male_svg.svg';

            echo '
            <div class="media my-4">
            <img class="mr-3 rounded-circle" src="' . $commenter_pic . '" width="34px" alt="Profile image">
            <div class="media-body">
                <p class="font-weight-bold my-0">' . $safePostedBy . ' <small>' . $uptime . '</small></p>
                <div class="user-content">' . (strlen($content) > 100 ? htmlspecialchars(substr($content, 0, 100), ENT_QUOTES, 'UTF-8') . '... <a href="#" data-toggle="modal" data-target="#commentModal' . $row['comment_id'] . '">Read more</a>' : $safeContent) . '</div>

                <!-- Modal -->
                <div class="modal fade" id="commentModal' . $row['comment_id'] . '" tabindex="-1" role="dialog" aria-labelledby="commentModalLabel' . $row['comment_id'] . '" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="commentModalLabel' . $row['comment_id'] . '">Comment by ' . $safePostedBy . '</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <textarea class="comment-display" readonly rows="8" style="display: block; width: 100%; min-width: 100%; max-width: 100%; min-height: 240px; box-sizing: border-box;">' . $safeContent . '</textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                    </div>
                </div>
                </div>

                <!-- Reply Section -->
                <div class="text-left mt-2">
                    <button class="btn btn-link p-0" type="button" data-toggle="collapse" data-target="#replyBox' . $row['comment_id'] . '" aria-expanded="false" aria-controls="replyBox' . $row['comment_id'] . '">
                        <span class="text-primary">Chat & Reply</span>
                    </button>
                </div>
                <div class="collapse mt-2" id="replyBox' . $row['comment_id'] . '">';
                if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true)
                {
                echo '
                <form action="partials/reply_handler.php" method="post">
                    <div class="form-group">
                    <div style="position: relative;">
                        <textarea class="form-control" name="reply" rows="2" placeholder="Write your reply..." maxlength="100" required oninput="updateReplyCharCount(this)" style="padding-bottom: 20px;"></textarea>
                        <small class="form-text text-muted reply-char-counter" style="position: absolute; right: 10px; bottom: 5px;">100 characters remaining</small>
                    </div>
                    <script>
                        function updateReplyCharCount(textarea) {
                            const counter = textarea.nextElementSibling;
                            const remaining = 100 - textarea.value.length;
                            counter.textContent = remaining + " characters remaining";
                        }
                    </script>
                    <input type="hidden" name="comment_id" value="' . encodeId($row['comment_id']) . '">
                    <input type="hidden" name="thread_id" value="' . $threadIdEncoded . '">
                    <input type="hidden" name="user_id" value="' . $_SESSION['sno'] . '">
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Post Reply</button>
                </form>';
                
                
            }
                else {
                    echo '
                    <div class="alert alert-secondary" role="alert">
                        <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#twc">Login / Register</button> to reply to this comment.
                    </div>';
                }

            $sql3 = "SELECT * FROM `replies` WHERE comment_id = " . $row['comment_id'] . " ORDER BY reply_time DESC";
            $result3 = mysqli_query($conn, $sql3);
            while ($reply = mysqli_fetch_assoc($result3))
             {
                $reply_content = $reply['reply_content'];
                $safeReplyContent = htmlspecialchars($reply_content, ENT_QUOTES, 'UTF-8');
                $reply_time = $reply['reply_time'];
                $reply_uptime = date("M j, Y, g:i a", strtotime($reply_time));
                $reply_user_id = $reply['user_id'];

                $sql4 = "SELECT username, profile_pic FROM `users` WHERE sno = '$reply_user_id'";
                $result4 = mysqli_query($conn, $sql4);
                $row4 = mysqli_fetch_assoc($result4);
                $reply_posted_by = $row4['username'];
                $safeReplyPostedBy = htmlspecialchars($reply_posted_by, ENT_QUOTES, 'UTF-8');
                $reply_pic = (!empty($row4['profile_pic']) && strpos($row4['profile_pic'], 'images/') === 0) ? $row4['profile_pic'] : 'images/male_svg.svg';

                echo '
                    <div class="media mt-3">
                        <img class="mr-3 rounded-circle" src="' . $reply_pic . '" width="30px" alt="Profile image">
                        <div class="media-body">
                        <p class="font-weight-bold my-0">' . $safeReplyPostedBy . ' <small>' . $reply_uptime . '</small></p>
                        <div class="user-content">' . $safeReplyContent . '</div>
                        </div>
                     </div>';
            }

            echo '</div>
            </div>
            </div>';
        }

        // Check if there are no comments
        if ($noResult) {
            echo '<div class="jumbotron jumbotron-fluid">
            <div class="container">
              <p class="display-4">No discussions Found</p>
              <p class="lead">Be the first person to start a discussion.</p>
            </div>
          </div>';
        }
        ?>
        <nav aria-label="Page navigation example" class="d-flex justify-content-center my-4">
            <ul class="pagination pagination-lg">
                <?php
                if ($page > 1) {
                    echo '<li class="page-item"><a class="page-link" href="?threadid=' . $threadIdEncoded . '&page=' . ($page - 1) . '">Previous</a></li>';
                }
                for ($i = 1; $i <= $total_pages; $i++) {
                    echo '<li class="page-item ' . ($i == $page ? 'active' : '') . '"><a class="page-link" href="?threadid=' . $threadIdEncoded . '&page=' . $i . '">' . $i . '</a></li>';
                }
                if ($page < $total_pages) {
                    echo '<li class="page-item"><a class="page-link" href="?threadid=' . $threadIdEncoded . '&page=' . ($page + 1) . '">Next</a></li>';
                }
                ?>
            </ul>
        </nav>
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