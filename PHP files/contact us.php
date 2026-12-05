<?php
require 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact us || Vunite</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="partials/layout.css">
</head>

<body>
    <?php
    require 'partials/_nav.php';
    ?>

    <?php
    $showAlert = false;
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
        $reg_email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : $_POST['reg_email'];
        $first_name = substr($_POST['first_name'], 0, 50);
        $last_name = substr($_POST['last_name'], 0, 50);
        $query = substr($_POST['query'], 0, 1000);
        $first_name = str_replace("<", "&lt;", $first_name);
        $first_name = str_replace(">", "&gt;", $first_name);
        $last_name = str_replace("<", "&lt;", $last_name);
        $last_name = str_replace(">", "&gt;", $last_name);
        $reg_email = str_replace("<", "&lt;", $reg_email);
        $reg_email = str_replace(">", "&gt;", $reg_email);
        $query = str_replace("<", "&lt;", $query);
        $query = str_replace(">", "&gt;", $query);
        $existSql = "SELECT * FROM `contactus` WHERE `reg_email` = '$reg_email' AND `query` = '$query' ";
        $result = mysqli_query($conn, $existSql);
        $numExistRows = mysqli_num_rows($result);
        if ($numExistRows > 0) {
            $multipleError = "Your query is already submitted! We will address your query shortly.";
            echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>' . $multipleError . '</strong>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
            </div>';
        } 
        else {
        $sql = "INSERT INTO `contactus` (`username`, `first_name`, `last_name`, `reg_email`, `query`) VALUES ('$username','$first_name', '$last_name', '$reg_email', '$query')";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            $showAlert = true;
        }
    }
}
    ?>
    <?php
    if ($showAlert) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Your query has been submitted successfully!</strong> We will address your query shortly.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                </div>';
    }
    ?>
    <div class="contact-heading-banner py-5 text-center text-white mb-4">
        <div class="container">
            <h1 class="mb-0">Contact Us</h1>
        </div>
    </div>
    <div class="container my-4">
        <hr>
        <div class="row justify-content-center">
            <div class="col-md-8">
            <form action="contact us.php" method="post">
                <!-- 2 column grid layout with text inputs for the first and last names -->
                <div class="row mb-4">
                <div class="col">
                    <div data-mdb-input-init class="form-outline position-relative">
                        <label class="form-label" for="first_name" name="first_name">First name</label>
                        <input type="text" id="first_name" name="first_name" class="form-control" maxlength="50" required />
                        <small class="char-count" id="firstNameCount">50 characters remaining</small>
                    </div>
                </div>
                <div class="col">
                    <div data-mdb-input-init class="form-outline position-relative">
                        <label class="form-label" for="last_name" name="last_name">Last name</label>
                        <input type="text" id="last_name" name="last_name" class="form-control" maxlength="50" required />
                        <small class="char-count" id="lastNameCount">50 characters remaining</small>
                    </div>
                </div>
                </div>
                <?php
                if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true) {
                echo '
                <div data-mdb-input-init class="form-outline mb-4">
                    <label class="sr-only" for="inlineFormInputGroup">Email</label>
                    <div class="input-group mb-2">
                    <div class="input-group-prepend">
                        <div class="input-group-text">@</div>
                    </div>
                    <input type="email" class="form-control" id="reg_email" name="reg_email" placeholder="Email" required>
                    </div>
                </div>';
                }
                ?>

                <!-- Message input -->
                <div data-mdb-input-init class="form-outline mb-4 position-relative">
                    <label class="form-label" for="query">Your Query</label>
                    <textarea class="form-control" id="query" name="query" rows="4" maxlength="1000" placeholder="Write your query..." required></textarea>
                    <small class="char-count" id="queryCount">1000 characters remaining</small>
                </div>

                <!-- Submit button -->
                <button data-mdb-ripple-init type="submit" class="btn btn-warning btn-block mb-4">Submit</button>
            </form>
            </div>
        </div>
    </div>
    <script>
    // Initialization for ES Users
    import {
        Input,
        Ripple,
        initMDB
    } from "mdb-ui-kit";

    initMDB({
        Input,
        Ripple
    });
    </script>

    <style>
        .contact-heading-banner {
            width: 100%;
            background: linear-gradient(135deg, #1976D2, #00897B, #000);
        }
        .contact-heading-banner h1 {
            color: #fff;
            margin: 0;
        }
        .char-count {
            display: block;
            text-align: right;
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 0.25rem;
        }
        .form-outline.position-relative {
            position: relative;
            padding-bottom: 1.8rem;
        }
        .form-outline.position-relative .char-count {
            position: absolute;
            right: 0.75rem;
            bottom: 0.6rem;
        }
        @media (max-width: 767.98px) {
            .form-outline.position-relative {
                padding-bottom: 1.2rem;
            }
            .form-outline.position-relative .char-count {
                position: static;
                margin-top: 0.35rem;
            }
        }
    </style>

    <script>
        function updateCounter(input, counterId, maxLength) {
            const remaining = maxLength - input.value.length;
            const counter = document.getElementById(counterId);
            if (counter) {
                counter.textContent = `${remaining} characters remaining`;
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const firstNameInput = document.getElementById('first_name');
            const lastNameInput = document.getElementById('last_name');
            const queryInput = document.getElementById('query');

            if (firstNameInput) {
                updateCounter(firstNameInput, 'firstNameCount', 50);
                firstNameInput.addEventListener('input', function () {
                    updateCounter(firstNameInput, 'firstNameCount', 50);
                });
            }

            if (lastNameInput) {
                updateCounter(lastNameInput, 'lastNameCount', 50);
                lastNameInput.addEventListener('input', function () {
                    updateCounter(lastNameInput, 'lastNameCount', 50);
                });
            }

            if (queryInput) {
                updateCounter(queryInput, 'queryCount', 1000);
                queryInput.addEventListener('input', function () {
                    updateCounter(queryInput, 'queryCount', 1000);
                });
            }
        });
    </script>

    <?php
    require 'partials/footer.php';
    ?>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
