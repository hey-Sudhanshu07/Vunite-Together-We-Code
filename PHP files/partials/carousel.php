<?php
echo'<div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
  <ol class="carousel-indicators">
    <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="3"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="4"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="5"></li>
  </ol>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img class="d-block w-100 " src="images/php_carousel.jpg" height="450px"" alt="php">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100 " src="images/python_carousel.png" height="450px" alt="Python">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100 " src="images/js_carousel.jpeg" height="450px" alt="JS">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100 " src="images/cpp_carousel.jpg" height="450px" alt="C++">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100 " src="images/java_carousel.gif" height="450px" alt="Java">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100 " src="images/kotlin_carousel.png" height="450px" alt="Kotlin">
    </div>
  </div>
  <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
  </a>
</div>';
?>