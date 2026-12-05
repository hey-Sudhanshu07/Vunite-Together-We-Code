
<?php
require_once __DIR__ . '/../connect.php';

$sql = "SELECT * FROM `categories`";
$result = mysqli_query($conn, $sql);

$images = array(
  "images/php_carousel.jpg",
  "images/python-carousel.png",
  "images/js_carousel.jpeg",
  "images/cpp_carousel.jpg",
  "images/java_carousel.jpeg",
  "images/kotlin-carousel.png"
);

$i = 0;
while ($row = mysqli_fetch_assoc($result)) {
  $cat_id = $row['category_id'];
  $cat_name = $row['category_name'];
  $cat_desc = $row['category_description'];

  $sql = "SELECT MAX(timestamp) as last_updated FROM `threads` WHERE thread_cat_id = $cat_id";
  $thread_result = mysqli_query($conn, $sql);
  $thread_row = mysqli_fetch_assoc($thread_result);
  $uptime = isset($thread_row['last_updated']) ? date("M d, Y, g:i a", strtotime($thread_row['last_updated'])) : 'No threads yet';

  echo '
    <div class="category-card">
        <div class="category-card-image">
          <img src="' . $images[$i] . '" alt="' . $cat_name . '" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
        <div class="category-card-body">
          <h3 class="category-card-title"><a href="threadlist.php?category=' . encodeId($cat_id) . '">' . $cat_name . '</a></h3>
          <p class="category-card-description">' . substr($cat_desc,0,100).'...</p>
          <div class="category-card-footer">
            <a href="threadlist.php?category=' . encodeId($cat_id) . '" class="category-btn">View Threads</a>
            <div class="category-meta">
              <div><i class="fas fa-clock"></i> Last Updated</div>
              <div>' . $uptime . '</div>
            </div>
          </div>
        </div>
    </div>
  ';
  
  $i = ($i + 1) % count($images);
}
?>
