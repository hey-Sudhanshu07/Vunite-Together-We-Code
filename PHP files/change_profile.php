<?php
session_start();
require __DIR__ . '/connect.php';

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true){
    header('Location: index.php');
    exit();
}

$currentPic = isset($_SESSION['profile_pic']) ? $_SESSION['profile_pic'] : 'images/profile_svg.svg';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Change Profile Photo</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
  <link rel="stylesheet" href="partials/layout.css">
  <style>
    .profile-cropper { display: none; width: 100%; max-width: 420px; margin-top: 1rem; }
    .profile-cropper img { display: block; max-width: 100%; }
    .cropper-view-box, .cropper-face { border-radius: 50%; }
  </style>
</head>
<body>
<?php include 'partials/_nav.php'; ?>
<div class="container mt-4">
  <h3>Change Profile Photo</h3>
  <div class="card p-3">
    <div class="mb-3">
      <p>Current photo:</p>
      <img src="<?= htmlspecialchars($currentPic) ?>" alt="current" style="max-width:120px; max-height:120px;" class="rounded-circle">
    </div>
    <form action="partials/_handleProfileChange.php" method="post" enctype="multipart/form-data">
      <div class="form-group">
        <label for="profilePicFile">Upload new photo (jpg/png/gif/webp, max 2MB)</label>
        <input type="file" class="form-control-file" id="profilePicFile" name="profilePicFile" accept="image/*" required>
        <small class="form-text text-muted">Move or zoom the image inside the circle to fit it.</small>
        <div class="profile-cropper" id="profileCropper">
          <img id="profileCropImage" alt="Profile image crop area">
        </div>
      </div>
      <button type="submit" class="btn btn-primary">Upload</button>
      <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
  </div>
</div>
 <?php require 'partials/footer.php'; ?>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
      (function() {
        var form = document.querySelector('form[action*="_handleProfileChange.php"]');
        var input = document.getElementById('profilePicFile');
        var cropImage = document.getElementById('profileCropImage');
        var cropper;

        input.addEventListener('change', function(event) {
          var file = event.target.files[0];
          if (!file || !file.type.match(/^image\//)) return;
          cropImage.onload = function() {
            document.getElementById('profileCropper').style.display = 'block';
            if (cropper) cropper.destroy();
            cropper = new Cropper(cropImage, {
              aspectRatio: 1,
              viewMode: 1,
              dragMode: 'move',
              guides: false,
              background: false,
              autoCropArea: 0.8,
              responsive: true
            });
          };
          cropImage.src = URL.createObjectURL(file);
        });

        form.addEventListener('submit', function(event) {
          if (!cropper) {
            event.preventDefault();
            return;
          }
          event.preventDefault();
          cropper.getCroppedCanvas({ width: 512, height: 512 }).toBlob(function(blob) {
            var croppedFile = new File([blob], 'profile-crop.png', { type: 'image/png' });
            var transfer = new DataTransfer();
            transfer.items.add(croppedFile);
            input.files = transfer.files;
            form.submit();
          }, 'image/png');
        });
      })();
    </script>
