<?php
    require 'connect.php';
   
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Comments || Vunite</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="partials/layout.css">
</head>

<body>
    <?php require 'partials/_nav.php'; ?>

    <div class="container my-3">
        <h1>My Comments</h1>
        <?php
            // Only allow logged-in users to proceed.
            if (!isset($_SESSION['loggedin'])) {
                echo "<p>Please log in to view your comments.</p>";
            } else {
                $user_id = $_SESSION['sno'];

                // ===============================
                // Process Delete Request
                // ===============================
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
                    if (isset($_POST['comment_ids']) && is_array($_POST['comment_ids'])) {
                        $comment_ids = $_POST['comment_ids'];
                        // Create placeholders for the IN clause
                        $placeholders = implode(',', array_fill(0, count($comment_ids), '?'));
                        // We expect count(comment_ids) plus one extra integer for user_id.
                        $types = str_repeat('i', count($comment_ids) + 1);
                        $delete_sql = "DELETE FROM comments WHERE comment_id IN ($placeholders) AND comment_by = ?";
                        $delete_stmt = $conn->prepare($delete_sql);
                        $params = array_merge($comment_ids, [$user_id]);
                        $delete_stmt->bind_param($types, ...$params);
                        if ($delete_stmt->execute()) {
                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <strong>Comment(s) deleted successfully.</strong>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>';
                        } else {
                            echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                                    Failed to delete the selected comments.
                                  </div>";
                        }
                        $delete_stmt->close();
                    } else {
                        echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <strong>No comments selected for deletion.</strong>
                              </div>';
                    }
                }

                // ===============================
                // Process Edit Request
                // ===============================
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_comment'])) {
                    $comment_id = $_POST['comment_id'];
                    $comment_content = $_POST['comment_content'];

                    $update_sql = "UPDATE comments SET comment_content = ? WHERE comment_id = ? AND comment_by = ?";
                    $update_stmt = $conn->prepare($update_sql);
                    $update_stmt->bind_param("sii", $comment_content, $comment_id, $user_id);
                    if ($update_stmt->execute()) {
                        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                  <strong>Comment updated successfully.</strong>
                                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                     <span aria-hidden="true">&times;</span>
                                  </button>
                              </div>';
                    } else {
                        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                                  Failed to update the comment.
                              </div>";
                    }
                    $update_stmt->close();
                }

                // ===============================
                // Retrieve Comments
                // ===============================
                $sql = "SELECT * FROM comments WHERE comment_by = ? ORDER BY comment_time DESC";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    // This variable will store the HTML for the separate edit modals.
                    $editModals = '';

                    // Start of the deletion form (only deletion-related elements will be inside)
                    echo '<form method="POST" action="" id="deleteForm">';
                        echo '<div class="d-flex justify-content-end mb-3 align-items-center">';
                            echo '<button type="button" class="btn btn-danger mr-2" id="deleteTriggerButton" data-toggle="modal" data-target="#deleteModal">Delete Selected</button>';
                            echo '<p id="selectedCount" class="mb-0 font-weight-bold" style="font-size: 1rem;">Selected: 0</p>';
                        echo '</div>';
                        echo '<ul class="list-group">';

                        while ($row = $result->fetch_assoc()) {
                            echo '<li class="list-group-item d-flex justify-content-between align-items-center">';
                                echo '<div>';
                                    echo '<p class="user-content">' . htmlspecialchars($row['comment_content'], ENT_QUOTES, 'UTF-8') . '</p>';
                                  //Username whom I commented on
                                  $thread_user_sql = "SELECT users.username FROM users 
                                            INNER JOIN threads ON users.sno = threads.thread_user_id 
                                            WHERE threads.thread_id = ?";
                                  $thread_user_stmt = $conn->prepare($thread_user_sql);
                                  $thread_user_stmt->bind_param("i", $row['thread_id']);
                                  $thread_user_stmt->execute();
                                  $thread_user_result = $thread_user_stmt->get_result();
                                  if ($thread_user_row = $thread_user_result->fetch_assoc()) {
                                    echo '<p><small>Post by : ' . htmlspecialchars($thread_user_row['username']) . '</small></p>';
                                  } else {
                                    echo '<p><small>Commented on post by: Unknown</small></p>';
                                  }
                                  $thread_user_stmt->close();

                                    $uptime = date("F j, Y, g:i a", strtotime($row['comment_time']));
                                    echo '<p><small>Commented on : ' . $uptime . '</small></p>';
                                    $cat_sql = "SELECT category_name FROM categories WHERE category_id = (SELECT thread_cat_id FROM threads WHERE thread_id = ?)";
                                    $cat_stmt = $conn->prepare($cat_sql);
                                    $cat_stmt->bind_param("i", $row['thread_id']);
                                    $cat_stmt->execute();
                                    $cat_result = $cat_stmt->get_result();
                                    if ($cat_row = $cat_result->fetch_assoc()) {
                                      echo '<p><small>Category : ' . htmlspecialchars($cat_row['category_name']) . '</small></p>';
                                    } else {
                                      echo '<p><small>Category : Unknown</small></p>';
                                    }
                                    $cat_stmt->close();
                                echo '</div>';
                                echo '<div>';
                                    echo '<div class="d-flex align-items-center">';
                                        echo '<a target="_blank" href="thread.php?threadid=' . encodeId($row['thread_id']) . '" class="btn btn-primary mr-2">View</a>';
                                        // Button to trigger the edit modal. The modal itself is built separately.
                                        echo '<button type="button" class="btn btn-warning mr-2" data-toggle="modal" data-target="#editModal' . $row['comment_id'] . '">Edit</button>';
                                        // Deletion checkbox.
                                        echo '<input type="checkbox" name="comment_ids[]" value="' . $row['comment_id'] . '" class="comment-checkbox ml-2">';
                                    echo '</div>';
                                echo '</div>';
                            echo '</li>';

                            // Build the edit modal for each comment.
                            $editModals .= '
                            <div class="modal fade" id="editModal' . $row['comment_id'] . '" tabindex="-1" role="dialog" aria-labelledby="editModalLabel' . $row['comment_id'] . '" aria-hidden="true">
                              <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                  <div class="modal-header bg-warning bg-gradient text-dark">
                                    <h5 class="modal-title" id="editModalLabel">Edit Comment</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <form method="POST" action="">
                                    <div class="modal-body">
                                      <div style="position: relative;">
                                        <textarea name="comment_content" class="form-control" maxlength="1000" style="height: 120px" oninput="updateCharCount(this)">' . htmlspecialchars($row['comment_content']) . '</textarea>
                                        <small class="form-text text-muted" style="position: absolute; right: 10px; bottom: 5px;">1000 characters remaining</small>
                                      </div>
                                      <input type="hidden" name="comment_id" value="' . $row['comment_id'] . '">
                                    </div>
                                    <div class="modal-footer">
                                      <button type="submit" name="edit_comment" class="btn btn-dark">Save changes</button>
                                    </div>
                                  </form>
                                </div>
                              </div>
                            </div>';
                        }
                        echo '</ul>';

                        // Delete Confirmation Modal (inside deletion form).
                        echo '
                        <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
                          <div class="modal-dialog" role="document">
                            <div class="modal-content">
                              <div class="modal-header bg-dark bg-gradient text-light">
                                <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                              </div>
                              <div class="modal-body">
                                <p id="deleteMessage">Are you sure you want to delete the selected comments?</p>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" name="confirm_delete" id="deleteButton" class="btn btn-danger">Delete</button>
                              </div>
                            </div>
                          </div>
                        </div>';

                    echo '</form>';  // End deletion form

                    // Output all edit modals outside of the deletion form.
                    echo $editModals;
                } else {
                    echo "<p>You haven't posted any comments yet.</p>";
                }
                $stmt->close();
            }
        ?>
    </div>

    <?php require 'partials/footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        // Update remaining characters in the textarea for edit modals.
        function updateCharCount(textarea) {
            const maxLength = 1000;
            const remaining = maxLength - textarea.value.length;
            textarea.nextElementSibling.textContent = remaining + " characters remaining";
        }

        document.addEventListener("DOMContentLoaded", function() {
            const checkboxes = document.querySelectorAll(".comment-checkbox");
            const deleteTriggerButton = document.getElementById("deleteTriggerButton");
            const deleteMessage = document.getElementById("deleteMessage");
            const selectedCountElement = document.getElementById("selectedCount");

            function updateModalState() {
                const selectedCount = Array.from(checkboxes).filter(cb => cb.checked).length;
                selectedCountElement.textContent = "Selected: " + selectedCount;
                if (selectedCount === 0) {
                    deleteTriggerButton.disabled = true;
                    deleteMessage.textContent = "No comments selected.";
                } else {
                    deleteTriggerButton.disabled = false;
                    deleteMessage.textContent = "Are you sure you want to delete the selected comments?";
                }
            }
            
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener("change", updateModalState);
            });
            
            // Ensure only one modal is open at a time.
            $('.modal').on('show.bs.modal', function() {
                $('.modal').not(this).modal('hide');
            });

            updateModalState();
        });
    </script>
</body>

</html>
