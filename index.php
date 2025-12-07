<?php 
session_start(); 
require('tala-backend/db_config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TALA Beach Reservation</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css">
    <link rel="stylesheet" href="css/common.css">

    <style>
        html {
            scroll-behavior: smooth;
        }

        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }

        .availability-form{
            z-index: 2;
            position: relative;
        }

        @media screen and (max-width: 575px){
          .availability-form{
            margin-top: 25px;
            padding: 0 35px;
          }
        }

        .swiper-container {
            width: 100%;
            height: 400px;
            max-height: 400px;
            margin-top: 0 !important;
        }

        .swiper-slide img {
            height: 100%;
            object-fit: cover;
        }

        .description-box {
            min-height: 400px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            font-family: 'Playfair Display', serif;
        }

        .promo-banner {
            background-color: #6C757D;
            color: white;
            min-height: 400px;
            border: 1px dashed #DEE2E6;
            padding-top: 20px !important;
            padding-bottom: 20px !important;
        }

        .custom-bg {
            background-color: #2ec1ac;
        }

        .nav-link{
            color: white;
        }

        .lead {
            background-color: #274b46ff;
            color: white !important;
            padding: 20px;
            border-radius: 5px;
        }

        .typewriter h2, .typewriter p {
            overflow: hidden;
            white-space: normal;
            border-right: .15em solid orange;
            letter-spacing: .05em;
        }

        .typewriter {
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        #tala-desc-container p {
            white-space: normal;
            width: 100%;
        }
        
        #tala-desc-container h2.typing-active,
        #tala-desc-container p.typing-active {
            white-space: nowrap;
        }

        .blinking-cursor {
            animation: blink-caret 0.75s step-end infinite;
        }

        @keyframes blink-caret {
          from, to { border-color: transparent }
          50% { border-color: orange; }
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .spin {
            animation: spin 1s linear infinite;
        }

        /* Amenities Carousel Styling */
        .amenitiesSwiper {
            padding: 20px 50px 60px 50px;
        }
        
        .amenitiesSwiper .swiper-button-next,
        .amenitiesSwiper .swiper-button-prev {
            color: #2ec1ac;
            background: white;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .amenitiesSwiper .swiper-button-next:after,
        .amenitiesSwiper .swiper-button-prev:after {
            font-size: 18px;
            font-weight: bold;
        }
        
        .amenitiesSwiper .swiper-pagination-bullet {
            background: #2ec1ac;
            opacity: 0.4;
        }
        
        .amenitiesSwiper .swiper-pagination-bullet-active {
            opacity: 1;
            background: #2ec1ac;
        }
    </style>
</head>
<body class="bg-light" id="top">

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark custom-bg px-lg-3 py-lg-2 shadow-sm sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#top">TALA Beach Reservation</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#top">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#amenities">Amenities</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact-us">Contact Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#booking-form">About</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <?php if(isset($_SESSION['login']) && $_SESSION['login']==true): ?>
                        <div class="btn-group">
                            <button type="button" class="btn btn-outline-light shadow-none dropdown-toggle" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i> <?php echo $_SESSION['uName']; ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-lg-end">
                                <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#myBookingsModal">My Bookings</a></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <button type="button" class="btn btn-outline-dark shadow-none me-lg-3 me-2" data-bs-toggle="modal" data-bs-target="#loginModal">
                            Login
                        </button>
                        <button type="button" class="btn btn-outline-dark shadow-none" data-bs-toggle="modal" data-bs-target="#registerModal">
                            Register
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- About Us Section -->
    <div class="container mt-4" id="about-us">
        <div class="row">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="swiper mySwiper swiper-container">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img src="/img/photos/555.jpg" alt="Beach View" class="w-100 d-block"/>
                        </div>
                        <div class="swiper-slide">
                            <img src="/img/photos/122.jpg" alt="Cabana View" class="w-100 d-block" />
                        </div>
                        <div class="swiper-slide">
                            <img src="/img/photos/1.jpg" alt="Pool Area" class="w-100 d-block" />
                        </div>
                        <div class="swiper-slide">
                            <img src="/img/photos/6.jpg" alt="Sunset" class="w-100 d-block" />
                        </div>
                        <div class="swiper-slide">
                            <img src="/img/photos/5.jpg" alt="Beach Shore" class="w-100 d-block" />
                        </div>
                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="description-box bg-white shadow p-4 rounded">
                    <div id="tala-desc-container" class="typewriter">
                        <h2 class="mb-3 text-center fw-bold" data-text="Discover TALA Beach"></h2>
                        <p class="lead" data-text="Welcome to TALA Beach Reservation, your gateway to the perfect tropical escape. Nestled along pristine shores, we offer a selection of premium cabanas, beach beds, and exceptional service to make your stay unforgettable."></p>
                        <p data-text="From stunning sunsets to crystal-clear waters, TALA provides the ideal setting for relaxation, family fun, and romantic moments. Book your piece of paradise today!"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking Form Section -->
    <div class="container mt-5">
        <div class="row align-items-stretch">
            <div class="col-lg-6 mb-4" id="booking-form">
                <div class="availability-form bg-white shadow p-4 rounded h-100">
                    <h5 class="mb-4 text-center fw-bold"><i class="bi bi-calendar-check me-2"></i>Amenity Status</h5>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="p-4 border border-success border-2 rounded-3 text-center h-100" style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);">
                                <div class="mb-3">
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                                </div>
                                <h5 class="fw-bold text-success mb-2">Available</h5>
                                <p class="text-success mb-0"><small>Ready for booking</small></p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-4 border border-danger border-2 rounded-3 text-center h-100" style="background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);">
                                <div class="mb-3">
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 3rem;"></i>
                                </div>
                                <h5 class="fw-bold text-danger mb-2">Unavailable</h5>
                                <p class="text-danger mb-0"><small>Fully booked</small></p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 p-3 bg-light rounded-3 text-center">
                        <i class="bi bi-info-circle me-2 text-primary"></i>
                        <small class="text-muted">Scroll down to view amenities and their availability status</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-4">
                <div class="promo-banner shadow p-4 rounded h-100 d-flex flex-column justify-content-center">
                    <h3 class="fw-bold mb-4 text-center">Rules and Regulations</h3>
                    <div class="text-start w-100 px-lg-4" style="overflow-y: auto; max-height: 320px;">
                        <ul class="list-unstyled">
                            <li class="d-flex align-items-start mb-2">
                                <i class="bi bi-trash-fill fs-5 me-3 text-warning"></i>
                                <div>
                                    <small>1. No littering or dumping of trash</small>
                                </div>
                            </li>
                            <li class="d-flex align-items-start mb-2">
                                <i class="bi bi-emoji-heart-eyes-fill fs-5 me-3 text-warning"></i>
                                <div>
                                    <small>2. Pets must be on a leash at all times</small>
                                </div>
                            </li>
                            <li class="d-flex align-items-start mb-2">
                                <i class="bi bi-star-fill fs-5 me-3 text-warning"></i>
                                <div>
                                    <small>3. Clean up after your pet</small>
                                </div>
                            </li>
                            <li class="d-flex align-items-start mb-2">
                                <i class="bi bi-volume-mute-fill fs-5 me-3 text-warning"></i>
                                <div>
                                    <small>4. No loud music or noise pollution</small>
                                </div>
                            </li>
                            <li class="d-flex align-items-start mb-2">
                                <i class="bi bi-tree-fill fs-5 me-3 text-warning"></i>
                                <div>
                                    <small>5. Respect wildlife and keep a safe distance</small>
                                </div>
                            </li>
                            <li class="d-flex align-items-start mb-2">
                                <i class="bi bi-moon-stars-fill fs-5 me-3 text-warning"></i>
                                <div>
                                    <small>6. No camping or overnight stays allowed</small>
                                </div>
                            </li>
                            <li class="d-flex align-items-start mb-2">
                                <i class="bi bi-fire fs-5 me-3 text-warning"></i>
                                <div>
                                    <small>7. No bonfires or open flames</small>
                                </div>
                            </li>
                            <li class="d-flex align-items-start mb-2">
                                <i class="bi bi-water fs-5 me-3 text-warning"></i>
                                <div>
                                    <small>8. Swim at designated areas only</small>
                                </div>
                            </li>
                            <li class="d-flex align-items-start mb-2">
                                <i class="bi bi-ban fs-5 me-3 text-warning"></i>
                                <div>
                                    <small>9. No fishing or collecting of sea life</small>
                                </div>
                            </li>
                            <li class="d-flex align-items-start mb-2">
                                <i class="bi bi-recycle fs-5 me-3 text-warning"></i>
                                <div>
                                    <small>10. Dispose of trash and recyclables properly</small>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="clearfix mt-5"></div>
    <hr>

    <!-- Amenities Section with Carousel -->
    <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font" id="amenities">AMENITIES FOR RENT</h2>
    <div class="container-fluid px-4">
        <div class="swiper amenitiesSwiper">
            <div class="swiper-wrapper">
                <?php 
                    // Fetch amenities from database
                    $amenities_query = "SELECT * FROM `amenities` ORDER BY `id` ASC";
                    $amenities_result = mysqli_query($con, $amenities_query);
                    $counter = 1;
                    
                    if($amenities_result && mysqli_num_rows($amenities_result) > 0) {
                        while($amenity = mysqli_fetch_assoc($amenities_result)) {
                            // Determine image path - check if it's a new upload or old image
                            if(strpos($amenity['icon'], 'IMG_') === 0) {
                                // New uploaded image in images/amenities folder
                                $img_path = '/tala/images/amenities/' . $amenity['icon'];
                            } else {
                                // Old image in img/photos folder
                                $img_path = '/tala/img/photos/' . $amenity['icon'];
                            }
                            
                            $name = htmlspecialchars($amenity['name']);
                            $price = number_format($amenity['price'], 0);
                            $description = htmlspecialchars($amenity['description']);
                            // Use unique database ID for collapse to prevent all cards opening together
                            $collapse_id = 'amenity-collapse-' . $amenity['id'];
                            
                            // Default to available (you can add availability field later)
                            $availability_badge = '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Available</span>';
                ?>
                <div class="swiper-slide">
                    <div class="card border-0 shadow mx-2" style="max-width: 380px; margin: auto;">
                        <img src="<?php echo $img_path; ?>" class="card-img-top" style="height: 250px; object-fit: cover;" alt="<?php echo $name; ?> Image">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="mb-0"><?php echo $name; ?></h5>
                                <?php echo $availability_badge; ?>
                            </div>
                            <h6 class="mb-3">₱<?php echo $price; ?> per day</h6>
                            <button class="btn btn-sm btn-outline-dark w-100 mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo $collapse_id; ?>" aria-expanded="false" aria-controls="<?php echo $collapse_id; ?>">
                                View Details
                            </button>
                            <div class="collapse" id="<?php echo $collapse_id; ?>">
                                <?php 
                                    if(!empty($description)) {
                                        // Parse description into sections
                                        $details = '';
                                        $features = '';
                                        $facilities = '';
                                        
                                        // Extract details (before Features:)
                                        if(strpos($description, 'Features:') !== false) {
                                            $parts = explode('Features:', $description);
                                            $details = trim($parts[0]);
                                            $remaining = isset($parts[1]) ? $parts[1] : '';
                                        } else {
                                            $details = $description;
                                            $remaining = '';
                                        }
                                        
                                        // Extract features and facilities
                                        if(strpos($remaining, 'Facilities:') !== false) {
                                            $parts2 = explode('Facilities:', $remaining);
                                            $features = trim($parts2[0]);
                                            $facilities = isset($parts2[1]) ? trim($parts2[1]) : '';
                                        } else {
                                            $features = trim($remaining);
                                        }
                                        
                                        // Output sections
                                        if(!empty($details)) {
                                            echo '<div class="mb-2">';
                                            echo '<h6 class="fw-bold text-dark mb-1" style="font-size: 0.85rem;"><i class="bi bi-info-circle me-1"></i>Details</h6>';
                                            echo '<p class="mb-0 text-secondary" style="font-size: 0.9rem;">' . $details . '</p>';
                                            echo '</div>';
                                        }
                                        
                                        if(!empty($features)) {
                                            echo '<div class="mb-2">';
                                            echo '<h6 class="fw-bold mb-1" style="font-size: 0.85rem; color: #2ec1ac;"><i class="bi bi-check2-square me-1"></i>Features</h6>';
                                            echo '<p class="mb-0 text-secondary" style="font-size: 0.9rem;">' . $features . '</p>';
                                            echo '</div>';
                                        }
                                        
                                        if(!empty($facilities)) {
                                            echo '<div class="mb-3">';
                                            echo '<h6 class="fw-bold mb-1" style="font-size: 0.85rem; color: #f4a261;"><i class="bi bi-building me-1"></i>Facilities</h6>';
                                            echo '<p class="mb-0 text-secondary" style="font-size: 0.9rem;">' . $facilities . '</p>';
                                            echo '</div>';
                                        }
                                        
                                        // If no sections found, show raw description
                                        if(empty($details) && empty($features) && empty($facilities)) {
                                            echo '<p class="mb-3 text-secondary" style="font-size: 0.9rem;">' . nl2br($description) . '</p>';
                                        }
                                    } else {
                                        echo '<p class="mb-3 text-muted fst-italic" style="font-size: 0.9rem;">No description available.</p>';
                                    }
                                ?>
                            </div>
                            <div class="rating mb-3">
                                <h6 class="mb-1 text-uppercase fw-bold">Ratings</h6>
                                <span class="badge rounded-pill bg-light">
                                    <i class="bi bi-star-fill text-warning"></i>
                                    <i class="bi bi-star-fill text-warning"></i>
                                    <i class="bi bi-star-fill text-warning"></i>
                                    <i class="bi bi-star-fill text-warning"></i>
                                    <i class="bi bi-star-fill text-warning"></i>
                                </span>
                            </div>
                            <div class="d-flex justify-content-evenly mb-2">
                                <button onclick="checkLoginToBook('<?php echo $name; ?>', <?php echo $amenity['price']; ?>, '<?php echo $img_path; ?>')" class="btn btn-sm text-white custom-bg shadow-none">Book Now</button>
                                <a href="#" class="btn btn-sm btn-outline-dark shadow-none">More Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                            $counter++;
                        }
                    } else {
                        echo '<div class="swiper-slide"><p class="text-muted text-center">No amenities available at the moment.</p></div>';
                    }
                ?>
            </div>
            <!-- Navigation arrows -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <!-- Pagination dots -->
            <div class="swiper-pagination mt-4"></div>
        </div>
    </div>

    <!-- Feedbacks Section -->
    <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font" id="feedbacks">FEEDBACKS</h2>
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-4 col-md-6">
                <div class="p-4 border rounded shadow-sm text-dark h-100">
                    <div class="profile d-flex align-items-center mb-3">
                        <span class="badge rounded-pill bg-light text-dark p-2">
                            <i class="bi bi-person-hearts me-2"></i>
                            <h6>Random User1</h6>
                        </span>
                    </div>
                    <p class="mb-3">"Absolutely loved the TALA site! Beautiful design and flawless functionality. A true gateway to paradise."</p>
                    <div class="rating">
                        <span class="fw-bold me-2">Ratings</span>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-secondary"></i>
                        <i class="bi bi-star-fill text-secondary"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="p-4 border rounded shadow-sm text-dark h-100">
                    <div class="profile d-flex align-items-center mb-3">
                        <span class="badge rounded-pill bg-light text-dark p-2">
                            <i class="bi bi-person-hearts me-2"></i>
                            <h6>Traveler Alex</h6>
                        </span>
                    </div>
                    <p class="mb-3">"The booking process was incredibly smooth and fast. Great experience from start to finish. Highly recommended!"</p>
                    <div class="rating">
                        <span class="fw-bold me-2">Ratings</span>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-secondary"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="p-4 border rounded shadow-sm text-dark h-100">
                    <div class="profile d-flex align-items-center mb-3">
                        <span class="badge rounded-pill bg-light text-dark p-2">
                            <i class="bi bi-person-hearts me-2"></i>
                            <h6>NatureLover_78</h6>
                        </span>
                    </div>
                    <p class="mb-3">"A truly stunning collection of destinations. The photo gallery is amazing, though a search filter would be a nice addition."</p>
                    <div class="rating">
                        <span class="fw-bold me-2">Ratings</span>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Us Section -->
    <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font" id="contact-us">CONTACT US</h2>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white p-4 p-md-5 rounded shadow">
                    <div class="row g-4">
                        <div class="col-md-4 text-center">
                            <div class="p-3">
                                <i class="bi bi-envelope-fill fs-1" style="color: #2ec1ac;"></i>
                                <h6 class="fw-bold mt-3 mb-2">Email</h6>
                                <a href="mailto:Talabeach@gmail.com" class="text-decoration-none text-secondary">Talabeach@gmail.com</a>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="p-3">
                                <i class="bi bi-facebook fs-1" style="color: #2ec1ac;"></i>
                                <h6 class="fw-bold mt-3 mb-2">Facebook Page</h6>
                                <a href="https://facebook.com/TalaBeachPalawan" target="_blank" class="text-decoration-none text-secondary">Tala Beach Palawan</a>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="p-3">
                                <i class="bi bi-telephone-fill fs-1" style="color: #2ec1ac;"></i>
                                <h6 class="fw-bold mt-3 mb-2">Contact No.</h6>
                                <a href="tel:+639756910042" class="text-decoration-none text-secondary">+63 975 691 0042</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <br><br>

    <!-- Footer -->
    <div class="container-fluid bg-white mt-5">
        <div class="row">
            <div class="col-lg-12 p-4 text-center">
                <span class="text-dark">Design and Develop by TALA team</span>
            </div>
        </div>
    </div>

    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="login-form" method="POST" action="#">
                    <div class="modal-header">
                        <h5 class="modal-title d-flex align-items-center">
                            <i class="bi bi-person-circle fs-3 me-2"></i> Login
                        </h5>
                        <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Email / Mobile / Username</label>
                            <input type="text" name="email_or_mobile" class="form-control shadow-none" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control shadow-none" required>
                        </div>
                        <div class="mb-2">
                            <button type="button" onclick="submitLogin()" class="btn text-white custom-bg shadow-none w-100">LOGIN</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Register Modal -->
    <div class="modal fade" id="registerModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="register-form">
                    <div class="modal-header">
                        <h5 class="modal-title d-flex align-items-center">
                            <i class="bi bi-person-lines-fill fs-3 me-2"></i> User Registration
                        </h5>
                        <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base">
                            Note: Your details must match your ID (e.g., Passport, Driver's License) that will be required during check-in.
                        </span>
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Name</label>
                                    <input name="name" type="text" class="form-control shadow-none" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input name="email" type="email" class="form-control shadow-none" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <input name="phonenum" type="number" class="form-control shadow-none" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Address</label>
                                    <textarea name="address" class="form-control shadow-none" rows="1"></textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">PIN Code</label>
                                    <input name="pincode" type="number" class="form-control shadow-none" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Date of Birth</label>
                                    <input name="dob" type="date" class="form-control shadow-none" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Password</label>
                                    <input name="pass" type="password" class="form-control shadow-none" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Confirm Password</label>
                                    <input name="cpass" type="password" class="form-control shadow-none" required>
                                </div>
                            </div>
                        </div>
                        <div class="text-center my-1">
                            <button type="button" onclick="submitRegister()" class="btn btn-dark shadow-none">REGISTER</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Booking Modal -->
    <div class="modal fade" id="bookingModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Book Now</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <img id="booking-room-image" src="" class="img-fluid rounded mb-3">
                            <h5 id="booking-room-name" class="fw-bold"></h5>
                            <h6 id="booking-room-price" class="mb-3"></h6>
                        </div>
                        <div class="col-lg-6">
                            <form id="booking-form-modal">
                                <input type="hidden" name="amenity_type">
                                <input type="hidden" name="amenity_price">
                                <input type="hidden" name="amenity_image">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Check-in</label>
                                        <input type="date" name="check_in" class="form-control shadow-none" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Check-out</label>
                                        <input type="date" name="check_out" class="form-control shadow-none" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Adults</label>
                                        <input type="number" name="adults" class="form-control shadow-none" min="1" value="1" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Children</label>
                                        <input type="number" name="children" class="form-control shadow-none" min="0" value="0" required>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Special Requests</label>
                                        <textarea name="special_requests" class="form-control shadow-none" rows="3"></textarea>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Total Price</label>
                                        <h5 id="total_price" class="fw-bold">₱0</h5>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <div class="alert alert-info py-2 mb-0" style="font-size: 0.85rem;">
                                            <i class="bi bi-info-circle me-2"></i>
                                            <strong>Payment:</strong> Face-to-face only at the resort. Pay upon arrival.
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="button" onclick="submitBooking()" class="btn text-white custom-bg w-100 shadow-none">BOOK NOW</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- My Bookings Modal -->
    <div class="modal fade" id="myBookingsModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="myBookingsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">My Bookings</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-hover border">
                            <thead class="bg-dark text-light">
                                <tr>
                                    <th>Amenity</th>
                                    <th>Check-in</th>
                                    <th>Check-out</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody id="booking-data">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <script>
        var swiper = new Swiper(".swiper-container", {
            effect: "flip",
            grabCursor: true,
            pagination: {
                el: ".swiper-pagination",
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            loop: true,
            autoplay: {
                delay: 3500,
                disableOnInteraction: false,
            }
        });

        // Amenities Carousel
        var amenitiesSwiper = new Swiper(".amenitiesSwiper", {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            pagination: {
                el: ".amenitiesSwiper .swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".amenitiesSwiper .swiper-button-next",
                prevEl: ".amenitiesSwiper .swiper-button-prev",
            },
            breakpoints: {
                // When window width is >= 576px
                576: {
                    slidesPerView: 1,
                    spaceBetween: 20,
                },
                // When window width is >= 768px
                768: {
                    slidesPerView: 2,
                    spaceBetween: 25,
                },
                // When window width is >= 1024px
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 30,
                },
            }
        });

        // Typewriter Animation
        function typeWriter(element) {
            const text = element.getAttribute('data-text');
            let i = 0;
            element.classList.add('typing-active', 'blinking-cursor');

            function typing() {
                if (i < text.length) {
                    element.textContent += text.charAt(i);
                    i++;
                    setTimeout(typing, 50);
                } else {
                    element.classList.remove('typing-active', 'blinking-cursor');
                }
            }
            typing();
        }

        document.addEventListener('DOMContentLoaded', () => {
            const h2 = document.querySelector('#tala-desc-container h2');
            const paragraphs = document.querySelectorAll('#tala-desc-container p');

            typeWriter(h2);

            let currentDelay = h2.getAttribute('data-text').length * 50 + 200;

            paragraphs.forEach((p, index) => {
                const pLength = p.getAttribute('data-text').length;
                setTimeout(() => {
                    typeWriter(p);
                }, currentDelay);
                currentDelay += pLength * 50 + 200;
            });

            // Accordion behavior: Close other collapse elements instantly (no animation) when one opens
            const amenityCollapses = document.querySelectorAll('[id^="amenity-collapse-"]');
            amenityCollapses.forEach(collapse => {
                collapse.addEventListener('show.bs.collapse', function() {
                    // Close all other open collapses INSTANTLY (no animation)
                    amenityCollapses.forEach(otherCollapse => {
                        if (otherCollapse !== collapse && otherCollapse.classList.contains('show')) {
                            // Remove collapsing class if present
                            otherCollapse.classList.remove('collapsing');
                            // Instantly hide by removing show class and setting height to 0
                            otherCollapse.classList.remove('show');
                            otherCollapse.style.height = '';
                            // Dispose the old instance to prevent issues
                            const bsCollapse = bootstrap.Collapse.getInstance(otherCollapse);
                            if (bsCollapse) {
                                bsCollapse.dispose();
                            }
                        }
                    });
                });
            });
        });

        // Registration Form Handler
        function submitRegister() {
            let register_form = document.getElementById('register-form');
            
            let data = new FormData();

            data.append('name',register_form.elements['name'].value);
            data.append('email',register_form.elements['email'].value);
            data.append('phonenum',register_form.elements['phonenum'].value);
            data.append('address',register_form.elements['address'].value);
            data.append('pincode',register_form.elements['pincode'].value);
            data.append('dob',register_form.elements['dob'].value);
            data.append('pass',register_form.elements['pass'].value);
            data.append('cpass',register_form.elements['cpass'].value);
            data.append('profile','');
            data.append('register','');

            var xhr = new XMLHttpRequest();
            xhr.open("POST","ajax/login_register.php",true);

            xhr.onload = function(){
                console.log('Raw register response:', this.responseText);
                try {
                    let response = JSON.parse(this.responseText);

                    if(response.status == 'success'){
                        alert(response.message);
                        register_form.reset();
                        bootstrap.Modal.getInstance(document.getElementById('registerModal')).hide();
                    }
                    else{
                        alert(response.message);
                    }
                } catch (e) {
                    console.error('JSON Parse Error:', e);
                    alert('Registration Error (Server Response): ' + this.responseText);
                }
            }
            xhr.send(data);
        }

        function checkLoginToBook(name, price, image) {
            <?php if(isset($_SESSION['login']) && $_SESSION['login']==true): ?>
                let form = document.getElementById('booking-form-modal');
                if(!form) {
                    console.error('Booking form not found!');
                    return;
                }

                // Populate Modal
                document.getElementById('booking-room-name').innerText = name;
                document.getElementById('booking-room-price').innerText = '₱' + price + ' per day';
                document.getElementById('booking-room-image').src = image;
                
                form.elements['amenity_type'].value = name;
                form.elements['amenity_price'].value = price;
                form.elements['amenity_image'].value = image;
                
                // Reset inputs and price
                form.elements['check_in'].value = '';
                form.elements['check_out'].value = '';
                form.elements['adults'].value = 1;
                form.elements['children'].value = 0;
                document.getElementById('total_price').innerText = '₱0';

                // Add event listeners for price calculation if not already added
                if(!form.dataset.listenersAdded){
                    ['check_in', 'check_out', 'adults', 'children'].forEach(field => {
                        form.elements[field].addEventListener('change', calculatePrice);
                    });
                    form.dataset.listenersAdded = 'true';
                }

                // Show Modal
                var myModal = new bootstrap.Modal(document.getElementById('bookingModal'));
                myModal.show();
            <?php else: ?>
                alert('Please Login to Book!');
                var myModal = new bootstrap.Modal(document.getElementById('loginModal'));
                myModal.show();
            <?php endif; ?>
        }

        function submitBooking() {
            let form = document.getElementById('booking-form-modal');
            
            if(!form.checkValidity()){
                form.reportValidity();
                return;
            }

            let data = new FormData(form);
            data.append('create_booking', '');

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/booking_handler.php", true);

            xhr.onload = function() {
                console.log('Raw booking response:', this.responseText);
                try {
                    let response = JSON.parse(this.responseText);

                    if(response.status == 'success'){
                        alert(response.message);
                        bootstrap.Modal.getInstance(document.getElementById('bookingModal')).hide();
                        form.reset();
                    } else {
                        alert(response.message);
                    }
                } catch (e) {
                    console.error('JSON Parse Error:', e);
                    alert('Booking Error: ' + this.responseText);
                }
            }
            xhr.send(data);
        }

        function calculatePrice() {
            let form = document.getElementById('booking-form-modal');
            let price = parseFloat(form.elements['amenity_price'].value);
            let check_in = new Date(form.elements['check_in'].value);
            let check_out = new Date(form.elements['check_out'].value);
            let adults = parseInt(form.elements['adults'].value);
            let children = parseInt(form.elements['children'].value);

            if (check_in && check_out && check_out > check_in) {
                let diffTime = Math.abs(check_out - check_in);
                let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                
                let total_people = adults + children;
                let extra_charge = 200 * total_people; // Extra charge per person
                
                let total_price = (price * diffDays) + extra_charge;
                
                document.getElementById('total_price').innerText = '₱' + total_price.toLocaleString();
            } else {
                document.getElementById('total_price').innerText = '₱0';
            }
        }

        // Fetch User Bookings
        let myBookingsModal = document.getElementById('myBookingsModal');
        if(myBookingsModal){
            myBookingsModal.addEventListener('show.bs.modal', function () {
                let xhr = new XMLHttpRequest();
                xhr.open("POST", "ajax/booking_handler.php", true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

                xhr.onload = function() {
                    console.log('Bookings response:', this.responseText);
                    try {
                        let response = JSON.parse(this.responseText);
                        let table_body = document.getElementById('booking-data');
                        table_body.innerHTML = '';

                        // Handle JSON response format {status, message, data}
                        let bookings = response.data || response;

                        if(response.status == 'error'){
                            table_body.innerHTML = '<tr><td colspan="6" class="text-center text-danger">' + response.message + '</td></tr>';
                        } else if(!bookings || bookings.length === 0){
                            table_body.innerHTML = '<tr><td colspan="6" class="text-center">No Bookings Found!</td></tr>';
                        } else {
                            bookings.forEach(booking => {
                                let status_badge = '';
                                switch(booking.booking_status) {
                                    case 'pending':
                                        status_badge = '<span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Pending</span>';
                                        break;
                                    case 'approved':
                                        status_badge = '<span class="badge bg-info text-dark"><i class="bi bi-check-circle me-1"></i>Approved</span>';
                                        break;
                                    case 'confirmed':
                                        status_badge = '<span class="badge bg-success"><i class="bi bi-check2-all me-1"></i>Confirmed</span>';
                                        break;
                                    case 'rejected':
                                        status_badge = '<span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Rejected</span>';
                                        break;
                                    case 'cancelled':
                                        status_badge = '<span class="badge bg-secondary"><i class="bi bi-dash-circle me-1"></i>Cancelled</span>';
                                        break;
                                    case 'completed':
                                        status_badge = '<span class="badge bg-primary"><i class="bi bi-trophy me-1"></i>Completed</span>';
                                        break;
                                    default:
                                        status_badge = '<span class="badge bg-secondary">' + booking.booking_status + '</span>';
                                }

                                let row = `
                                    <tr>
                                        <td><strong>${booking.amenity_type}</strong></td>
                                        <td>${booking.check_in}</td>
                                        <td>${booking.check_out}</td>
                                        <td>₱${parseInt(booking.trans_amt).toLocaleString()}</td>
                                        <td>${status_badge}</td>
                                        <td><small>${booking.datentime}</small></td>
                                    </tr>
                                `;
                                table_body.innerHTML += row;
                            });
                        }
                    } catch (e) {
                        console.error('JSON Parse Error:', e);
                        document.getElementById('booking-data').innerHTML = '<tr><td colspan="6" class="text-center text-danger">Error loading bookings</td></tr>';
                    }
                }
                xhr.send('get_user_bookings=true');
            });
        }



        // Login Form Handler
        function submitLogin() {
            let login_form = document.getElementById('login-form');

            let data = new FormData();

            data.append('email_or_mobile',login_form.elements['email_or_mobile'].value);
            data.append('password',login_form.elements['password'].value);
            data.append('login','');

            var xhr = new XMLHttpRequest();
            xhr.open("POST","ajax/login_register.php",true);

            xhr.onload = function(){
                console.log('Raw login response:', this.responseText);
                try {
                    let response = JSON.parse(this.responseText);

                    if(response.status == 'success'){
                        if(response.data && response.data.role == 'admin'){
                            window.location.href = "admin/dashboard.php";
                        } else {
                            window.location.href = "index.php";
                        }
                    }
                    else {
                        alert(response.message);
                    }
                } catch (e) {
                    console.error('JSON Parse Error:', e);
                    alert('Login Error (Server Response): ' + this.responseText);
                }
            }

            xhr.send(data);
        }

        // Booking/Availability Form Handler
        let check_availability_form = document.getElementById('check-availability-form');
        let is_logged_in = <?php echo isset($_SESSION['login']) && $_SESSION['login'] == true ? 'true' : 'false'; ?>;

        if(check_availability_form){

        check_availability_form.addEventListener('submit', (e) => {
            e.preventDefault();
            
            if(!is_logged_in){
                alert('Please login first to check availability and book!');
                
                // Open Login Modal
                var loginModalEl = document.getElementById('loginModal');
                var loginModal = bootstrap.Modal.getOrCreateInstance(loginModalEl);
                loginModal.show();
                    return;
                }

                // Feature to be implemented
                alert('Availability checking functionality is coming soon!');

        });
        }


    </script>


</body>
</html>
