        <footer class="text-white pt-5 pb-3" style="background-color: #212122;">
        <div class="container">
            <!-- Navigation Links Section -->
            <div class="d-flex flex-wrap justify-content-center align-items-center mb-4">
                <div class="mx-3 my-2">
                    <h6 class="font-weight-bold mb-0">
                        <a href="index.php" class="text-white footer-link">Home</a>
                    </h6>
                </div>
                
                <div class="mx-3 my-2">
                    <h6 class="font-weight-bold mb-0 d-flex align-items-center">
                        <div class="dropdown">
                            <a class="dropdown-toggle text-white footer-link" href="#"
                                id="footerDropdown" role="button" data-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false" style="text-decoration: none;">
                                Top Categories
                            </a>
                            <div class="dropdown-menu" aria-labelledby="footerDropdown">
                                <?php
                                if (isset($conn)) {
                                    $sql = "SELECT category_name, category_id FROM `categories` LIMIT 10";
                                    $result = mysqli_query($conn, $sql);
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo '<a class="dropdown-item" href="threadlist.php?category=' . encodeId($row['category_id']) . '">' . $row['category_name'] . '</a>';
                                    }
                                    mysqli_free_result($result);
                                } else {
                                    echo '<a class="dropdown-item" href="#">Error: Database not connected</a>';
                                }
                                ?>
                            </div>
                        </div>
                    </h6>
                </div>

                <div class="mx-3 my-2">
                    <h6 class="font-weight-bold mb-0">
                        <a href="contact us.php" class="text-white footer-link">Contact</a>
                    </h6>
                </div>
                
                <div class="mx-3 my-2">
                    <h6 class="font-weight-bold mb-0">
                        <a href="about.php" class="text-white footer-link">About Us</a>
                    </h6>
                </div>

                <div class="mx-3 my-2">
                    <h6 class="font-weight-bold mb-0 d-flex align-items-center">
                        <i class="fas fa-envelope mr-2"></i> vunite@info.com
                    </h6>
                </div>
            </div>

            <!-- Brand Identity Section -->
            <div class="row d-flex justify-content-center align-items-center py-5">
                <div class="col-md-4 text-center">
                    <img src="images/full_logo.png" alt="Company Logo" class="img-fluid" style="max-width: 220px;">
                </div>
                <div class="col-md-7 text-center text-md-left mt-4 mt-md-0">
                    <h2 class="font-weight-bold mb-2">Vunite — Together We Code</h2>
                    <p class="mb-0 text-white-50">
                        Empowering developers to build the future, one line of code at a time.
                    </p>
                </div>
            </div>

            <!-- Social Icons Section -->
            <div class="text-center mb-4">
                <div class="social-icons">
                     <a href="#" class="text-white mx-2"><i class="fab fa-facebook-f"></i></a>
                     <a href="#" class="text-white mx-2"><i class="fab fa-twitter"></i></a>
                     <a href="#" class="text-white mx-2"><i class="fab fa-google"></i></a>
                     <a href="#" class="text-white mx-2"><i class="fab fa-instagram"></i></a>
                     <a href="#" class="text-white mx-2"><i class="fab fa-linkedin"></i></a>
                     <a href="#" class="text-white mx-2"><i class="fab fa-github"></i></a>
                </div>
            </div>

            <!-- Copyright Section -->
            <div class="text-center pt-3 border-top border-secondary">
                <p class="mb-0 small text-white-50">
                    © 2026 Copyright: <a href="https://mdbootstrap.com/" class="text-white font-weight-bold">Vunite</a>
                </p>
            </div>
        </div>
    </footer>

