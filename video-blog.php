<?php
require_once 'user-admin/secure/db_connect.php';

$meta_title = "Video Blog - Best Dermatologist-Led Skin & Hair Clinic in Chennai | Velantis Dermatology";
$meta_desc = "Watch the latest dermatology videos, skin care tips, hair care advice, and clinic updates from Velantis Dermatology.";
$meta_keyword = "video blog, dermatologist chennai, skin care videos, hair care tips, Velantis Dermatology";
?>

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<base href="<?php echo htmlspecialchars($base_path); ?>">
	<title><?php echo htmlspecialchars($page_title); ?></title>
	<meta name="description" content="<?php echo htmlspecialchars($page_desc); ?>">
	<meta name="keywords" content="<?php echo htmlspecialchars($page_keywords); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="css/bootstrap.css">
	<link rel="stylesheet" href="css/icomoon.css">
	<link rel="stylesheet" href="css/icofont.css">
	<link rel="stylesheet" href="css/plugins.css">
	<link rel="stylesheet" href="style.css">
	<link rel="stylesheet" href="css/color.css">
	<link rel="stylesheet" href="css/responsive.css">
	<link rel="icon" type="image/webp" href="velantisdermatology-img/favicon.webp">
	<script src="js/vendor/modernizr-2.8.3-respond-1.4.2.min.js"></script>
</head>
<body class="hb-home hb-homeone">
	
	<div id="hb-wrapper" class="hb-wrapper hb-haslayout">
		<?php include 'header.php'; ?>

 <div id="hb-innerbanner" class="hb-innerbanner hb-haslayout">
        <div class="container">
            <div class="row">
                <div class="col-xs-12">
                    <div class="hb-innerbanner-area">
                        <div class="hb-bannarheading">
                            <h1>Video Blog</h1>
                        </div>
                        <ul class="hb-breadcrumb">
                            <li><a href="./">Home</a></li>
                            <li>Video Blog</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
		
		 <main id="hb-main" class="hb-main hb-haslayout">

        <section class="hb-sectionspace hb-haslayout">
            <div class="container">

                <!-- <div class="row">
                    <div class="col-xs-12 text-center mb-50">
                        <div class="hb-sectiontitle">
                            <h2>
                                <span>Latest Updates</span>
                                Video Blog
                            </h2>
                        </div>
                        <p>Watch our latest dermatology videos, skin care tips, and clinic updates.</p>
                    </div>
                </div> -->

                <div class="row">

                    <?php
                    $videos = $conn->query("SELECT * FROM video_blogs WHERE status = 1 ORDER BY id DESC");

                    if ($videos && $videos->num_rows > 0) {
                        while ($row = $videos->fetch_assoc()) {

                            $videoUrl = trim($row['video_url']);

                            if (strpos($videoUrl, 'watch?v=') !== false) {
                                $videoUrl = str_replace('watch?v=', 'embed/', $videoUrl);
                            }

                            if (strpos($videoUrl, 'youtu.be/') !== false) {
                                $videoId = basename(parse_url($videoUrl, PHP_URL_PATH));
                                $videoUrl = 'https://www.youtube.com/embed/' . $videoId;
                            }
                    ?>

                    <div class="col-xs-12 col-sm-6 col-md-4">
                        <div class="video-blog-card">

                            <div class="video-frame">
                                <iframe 
                                    src="<?php echo htmlspecialchars($videoUrl); ?>"
                                    allowfullscreen>
                                </iframe>
                            </div>

                            <div class="video-content">
                                <div class="hb-postcontent" style="padding: 15px;">
                                    <h4><?php echo htmlspecialchars($row['video_title']); ?></h5>
                                    <p><?php echo htmlspecialchars($row['video_description']); ?></p>
                                </div>
                               
                                
                            </div>

                        </div>
                    </div>

                    <?php
                        }
                    } else {
                        echo '<div class="col-xs-12 text-center"><p>No video blogs found.</p></div>';
                    }
                    ?>

                </div>

            </div>
        </section>

    </main>
		<?php include 'footer.php'; ?>
		<span id="back-top" class="text-center rounded-circle fa fa-angle-up"></span>
		
	</div>
<style>
.video-blog-card {
    background: #fff;
    border-radius: 15px;
    overflow: hidden;
    margin-bottom: 30px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

.video-frame iframe {
    width: 100%;
    height: 230px;
    border: 0;
    display: block;
}

.video-content {
    padding: 22px;
    padding-top: 15px;
}

.video-content h4 {
    font-size: 20px;
    font-weight: 500;
    margin-bottom: 10px;
}

.video-content p {
    font-size: 15px;
    line-height: 1.7;
    color: #555;
}
</style>
	<?php include 'scripts.php'; ?>
</body>
</html>