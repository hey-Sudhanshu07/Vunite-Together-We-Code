<?php
    require 'connect.php';
   
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Replies || Vunite</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="partials/layout.css">
</head>

<body>
    <?php require 'partials/_nav.php'; ?>

    <div class="container my-3">
        <h1>My Replies</h1>
        <?php
            // Only allow logged-in users to proceed.
            if (!isset($_SESSION['loggedin'])) {
                echo "<p>Please log in to view your replies.</p>";
            } else {
                $user_id = $_SESSION['sno'];

                // ===============================
                // Process Delete Request
                // ===============================
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
                    if (isset($_POST['reply_ids']) && is_array($_POST['reply_ids'])) {    
                        $reply_ids = $_POST['reply_ids'];
                        // Create placeholders for the IN clause
                        $placeholders = implode(',', array_fill(0, count($reply_ids), '?'));
                        // We expect count(reply_ids) plus one extra integer for user_id.
                        $types = str_repeat('i', count($reply_ids) + 1);
                        $delete_sql = "DELETE FROM replies WHERE reply_id IN ($placeholders) AND user_id = ?";
                        $delete_stmt = $conn->prepare($delete_sql);
                        $params = array_merge($reply_ids, [$user_id]);
                        $delete_stmt->bind_param($types, ...$params);
                        if ($delete_stmt->execute()) {
                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <strong>Reply(ies) deleted successfully.</strong>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>';
                        } else {
                            echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                                    Failed to delete the selected replies.
                                  </div>";
                        }
                        $delete_stmt->close();
                    } else {
                        echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <strong>No replies selected for deletion.</strong>
                              </div>';
                    }
                }

                // ===============================
                // Process Edit Request
                // ===============================
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_reply'])) {
                    $reply_id = $_POST['reply_id'];
                    $reply_content = $_POST['reply_content'];

                    $update_sql = "UPDATE replies SET reply_content = ? WHERE reply_id = ? AND user_id = ?";
                    $update_stmt = $conn->prepare($update_sql);
                    $update_stmt->bind_param("sii", $reply_content, $reply_id, $user_id);
                    if ($update_stmt->execute()) {
                        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                  <strong>Reply updated successfully.</strong>
                                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                     <span aria-hidden="true">&times;</span>
                                  </button>
                              </div>';
                    } else {
                        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                                  Failed to update the reply.
                              </div>";
                    }
                    $update_stmt->close();
                }

                // ===============================
                // Retrieve Replies
                // ===============================
                $sql = "SELECT * FROM replies WHERE user_id = ? ORDER BY reply_time DESC";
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

                                    echo '<p class="user-content">' . htmlspecialchars($row['reply_content'], ENT_QUOTES, 'UTF-8') . '</p>';
                                    $uptime = date("F j, Y, g:i a", strtotime($row['reply_time']));
                                    
                                    // Replied to username of the comment's author
                                    $comment_id = $row['comment_id'];
                                    $comment_query = "SELECT users.username FROM comments JOIN users ON comments.comment_by = users.sno WHERE comments.comment_id = ?";
                                    $comment_stmt = $conn->prepare($comment_query);
                                    $comment_stmt->bind_param("i", $comment_id);
                                    $comment_stmt->execute();
                                    $comment_result = $comment_stmt->get_result();
                                    if ($comment_result->num_rows > 0) {
                                        $comment_row = $comment_result->fetch_assoc();
                                        echo '<p><small>Replied to: ' . htmlspecialchars($comment_row['username']) . '</small></p>';
                                    } else {
                                        echo '<p><small>Replied to: Unknown User</small></p>';
                                    }
                                    $comment_stmt->close();

                                    echo '<p><small>Replied on : ' . $uptime . '</small></p>';
                                echo '</div>';
                                echo '<div>';
                                    echo '<div class="d-flex align-items-center">';
                                    echo '<a target="_blank" href="thread.php?threadid=' . encodeId($row['thread_id']) . '" class="btn btn-primary mr-2">View</a>';
                                        // Button to trigger the edit modal. The modal itself is built separately.
                                        echo '<button type="button" class="btn btn-warning mr-2" data-toggle="modal" data-target="#editModal' . $row['reply_id'] . '">Edit</button>';
                                        // Deletion checkbox.
                                        echo '<input type="checkbox" name="reply_ids[]" value="' . $row['reply_id'] . '" class="reply-checkbox ml-2">';
                                    echo '</div>';
                                echo '</div>';
                            echo '</li>';

                            // Build the edit modal for each reply.
                            $editModals .= '
                            <div class="modal fade" id="editModal' . $row['reply_id'] . '" tabindex="-1" role="dialog" aria-labelledby="editModalLabel' . $row['reply_id'] . '" aria-hidden="true">
                              <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                  <div class="modal-header bg-warning bg-gradient text-dark">
                                    <h5 class="modal-title" id="editModalLabel">Edit Reply</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <form method="POST" action="">
                                    <div class="modal-body">
                                      <div class="form-group">
                                        <label for="reply_content">Reply</label>
                                        <div style="position: relative;">
                                        <textarea name="reply_content" class="form-control" maxlength="100" style="height:50px" oninput="updateCharCount(this)">' . htmlspecialchars($row['reply_content']) . '</textarea>
                                        <small class="form-text text-muted" style="position: absolute; right: 10px; bottom: 5px;">100 characters remaining</small>
                                      </div>
                                      </div>
                                      <input type="hidden" name="reply_id" value="' . $row['reply_id'] . '">
                                    </div>
                                    <div class="modal-footer">
                                      <button type="submit" name="edit_reply" class="btn btn-dark">Save changes</button>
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
                                <p id="deleteMessage">Are you sure you want to delete the selected replies?</p>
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
                    echo "<p>You haven't posted any replies yet.</p>";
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
            const maxLength = 100;
            const remaining = maxLength - textarea.value.length;
            textarea.nextElementSibling.textContent = remaining + " characters remaining";
        }



        document.addEventListener("DOMContentLoaded", function() {
            const checkboxes = document.querySelectorAll(".reply-checkbox");
            const deleteTriggerButton = document.getElementById("deleteTriggerButton");
            const deleteMessage = document.getElementById("deleteMessage");
            const selectedCountElement = document.getElementById("selectedCount");

            function updateModalState() {
                const selectedCount = Array.from(checkboxes).filter(cb => cb.checked).length;
                selectedCountElement.textContent = "Selected: " + selectedCount;
                if (selectedCount === 0) {
                    deleteTriggerButton.disabled = true;
                    deleteMessage.textContent = "No replies selected.";
                } else {
                    deleteTriggerButton.disabled = false;
                    deleteMessage.textContent = "Are you sure you want to delete the selected replies?";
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
