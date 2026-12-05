<?php
    require 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home || Vunite</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="partials/layout.css">
</head>

<body>
    <?php
        require 'partials/_nav.php';
    ?>

    <div class="container my-3">
        <h1>Search results for '<em><?php echo ($_GET['query']); ?>'</em></h1>
    </div>
    <div class="container">
        <div class="row">
            <?php
                $query = ($_GET['query']);
                $sql = "SELECT * FROM `threads` WHERE MATCH (thread_title, thread_desc) against ('$query')";
                $result = mysqli_query($conn, $sql);
                $noResult = true;
                $numResults = mysqli_num_rows($result);
                if ($numResults > 0) {
                    echo '<div class="col-md-12 mb-3">
                            <h5>Total results found: ' . $numResults . '</h5>
                          </div>';
                }
                while ($row = mysqli_fetch_assoc($result)) {
                    $title = ($row['thread_title']);
                    $desc = ($row['thread_desc']);
                    $thread_id = $row['thread_id'];
                    $url = "thread.php?threadid=" . encodeId($thread_id);
                    $noResult = false;
                    echo '<div class="col-md-12 result mb-3">
                            <h3><a href="' . $url . '" class="text-dark">' . $title . '</a></h3>
                            <p>' . $desc . '</p>
                        </div>';
                }
                if ($noResult) {
                    echo '<div class="jumbotron jumbotron-fluid w-100">
                            <div class="container">
                                <p class="display-4">No Results Found</p>
                                <p class="lead">Suggestions: <ul>
                                    <li>Make sure that all words are spelled correctly.</li>
                                    <li>Try different keywords.</li>
                                    <li>Try more general keywords.</li>
                                </ul></p>
                            </div>
                        </div>';
                }
            ?>
               
            
        </div>
    </div>

    <?php
        require 'partials/footer.php';
    ?>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>

</html>