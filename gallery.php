

<!doctype html>
<html class="no-js" lang="">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="description" content="">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Best Dermatologist-Led Skin &amp; Hair Clinic in Chennai | Velantis Dermatology</title>
     <link rel="icon" type="image/webp" href="velantisdermatology-img/favicon.webp">
	<link rel="stylesheet" href="css/bootstrap.css">
	<link rel="stylesheet" href="css/icomoon.css">
	<link rel="stylesheet" href="css/icofont.css">
	<link rel="stylesheet" href="css/plugins.css">
	<link rel="stylesheet" href="style.css">
	<link rel="stylesheet" href="css/color.css">
	<link rel="stylesheet" href="css/responsive.css">
	<script src="js/vendor/modernizr-2.8.3-respond-1.4.2.min.js"></script>
    <style>
        /* Target all gallery images */
.hb-gallery-area .hb-galleryimg img {
    width: 100%;       /* Fill the container width */
    height: 250px;     /* Set a fixed height (adjust as needed) */
    object-fit: cover; /* Crop and scale images to cover the area without stretching */
    display: block;
    border-radius: 5px; /* Optional: rounded corners */
}

/* Optional: maintain masonry grid consistency */
.masonry-grid {
    margin-bottom: 15px;
}
    </style>
</head>
<body class="hb-home hb-homeone">

	<div id="hb-wrapper" class="hb-wrapper hb-haslayout">
		
	    <?php include 'header.php'; ?>
	
		<div id="hb-innerbanner" class="hb-innerbanner hb-haslayout">
			<div class="container">
				<div class="row">
					<div class="col-xs-12">
						<div class="hb-innerbanner-area">
							<div  class="hb-bannarheading">
								<h1>Our Gallery</h1>
							</div>
							<ul class="hb-breadcrumb">
								<li><a href="./">Home</a></li>
								<li>Our Gallery</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>

		<main id="hb-main" class="hb-main hb-haslayout">
			
			<section id="hb-gallery" class="hb-gallery v2 hb-sectionspace hb-haslayout">
    <div class="container">
        <div class="row">

            <div class="col-xs-12">
                <div class="hb-gallery-area">
                    <div id="filter-masonry" class="hb-portfolio-content hb-haslayout">

                        <?php
                        $galleryFolder = "velantisdermatology-img/gallery/";
                        $allowedTypes = ['jpg', 'jpeg', 'png', 'webp'];

                        if (is_dir($galleryFolder)) {
                            $images = scandir($galleryFolder);

                            foreach ($images as $image) {
                                $extension = strtolower(pathinfo($image, PATHINFO_EXTENSION));

                                if (in_array($extension, $allowedTypes)) {
                                    $imagePath = $galleryFolder . $image;
                        ?>

                        <div class="masonry-grid massage">
                            <div class="hb-project">
                                <figure class="hb-galleryimg">
                                    <img src="<?php echo $imagePath; ?>" alt="Velantis Dermatology Gallery">

                                    <figcaption class="hb-gallerycontent">
                                        <ul class="list-unstyled hb-roundicon">
                                            <li>
                                                <a href="<?php echo $imagePath; ?>" 
                                                   data-fancybox="gallery" 
                                                   class="hb-g-icon hover1">
                                                    <i class="fas fa-arrows-alt"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </figcaption>
                                </figure>
                            </div>
                        </div>

                        <?php
                                }
                            }
                        } else {
                            echo "<p style='text-align:center;'>Gallery folder not found.</p>";
                        }
                        ?>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
			
		</main>
	
<?php include 'footer.php'; ?>
	</div>

	<script src="js/vendor/jquery-library.js"></script>
	<script src="js/vendor/bootstrap.min.js"></script>
	<script src="js/owl.carousel.min.js"></script>
	<script src="js/isotope.pkgd.js"></script>
	<script src="js/isotop.js"></script>
	<script src="js/countTo.js"></script>
	<script src="js/appear.js"></script>
	<script src="js/main.js"></script>
</body>
</html>