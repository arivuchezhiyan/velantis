<?php
require_once 'user-admin/secure/db_connect.php';

$slug = trim($_GET['slug'] ?? '');
$id = intval($_GET['id'] ?? 0);

$post = null;
if ($slug) {
    $stmt = $conn->prepare("SELECT p.*, c.category_name 
                            FROM posts p 
                            LEFT JOIN category c ON p.category_id = c.category_id 
                            WHERE p.post_slug = ? AND p.post_status = 'published'");
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $post = $stmt->get_result()->fetch_assoc();
    $stmt->close();
} elseif ($id) {
    $stmt = $conn->prepare("SELECT p.*, c.category_name 
                            FROM posts p 
                            LEFT JOIN category c ON p.category_id = c.category_id 
                            WHERE p.post_id = ? AND p.post_status = 'published'");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $post = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Redirect to listing if post not found
if (!$post) {
    $base_path = str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']);
    header("Location: " . $base_path . "blog");
    exit;
}

// Fetch tags associated with this post
$post_id = $post['post_id'];
$tags_query = "SELECT t.tag_name, t.tag_slug 
               FROM tags t 
               JOIN post_tags pt ON t.tag_id = pt.tag_id 
               WHERE pt.post_id = ?";
$stmt = $conn->prepare($tags_query);
$stmt->bind_param("i", $post_id);
$stmt->execute();
$tags_res = $stmt->get_result();
$post_tags = [];
while ($row = $tags_res->fetch_assoc()) {
    $post_tags[] = $row;
}
$stmt->close();

// Fetch Recent News (excluding current post)
$recent_query = "SELECT post_title, post_slug, published_at, created_at 
                 FROM posts 
                 WHERE post_status = 'published' AND post_id != ? 
                 ORDER BY published_at DESC, created_at DESC 
                 LIMIT 4";
$stmt = $conn->prepare($recent_query);
$stmt->bind_param("i", $post_id);
$stmt->execute();
$recent_res = $stmt->get_result();
$recent_posts = [];
while ($row = $recent_res->fetch_assoc()) {
    $recent_posts[] = $row;
}
$stmt->close();

// Fetch active categories with counts
$categories_query = "SELECT c.*, COUNT(p.post_id) as post_count 
                     FROM category c 
                     LEFT JOIN posts p ON c.category_id = p.category_id AND p.post_status = 'published'
                     GROUP BY c.category_id 
                     HAVING post_count > 0 
                     ORDER BY c.category_name ASC";
$categories_res = $conn->query($categories_query);
$sidebar_categories = [];
if ($categories_res) {
    while ($row = $categories_res->fetch_assoc()) {
        $sidebar_categories[] = $row;
    }
}

// Fetch popular tags with counts
$tags_sidebar_query = "SELECT t.*, COUNT(pt.post_id) as post_count 
                       FROM tags t 
                       JOIN post_tags pt ON t.tag_id = pt.tag_id 
                       JOIN posts p ON pt.post_id = p.post_id AND p.post_status = 'published'
                       GROUP BY t.tag_id 
                       ORDER BY post_count DESC 
                       LIMIT 8";
$tags_sidebar_res = $conn->query($tags_sidebar_query);
$sidebar_tags = [];
if ($tags_sidebar_res) {
    while ($row = $tags_sidebar_res->fetch_assoc()) {
        $sidebar_tags[] = $row;
    }
}

// Setup Page Meta Tags
$meta_title = !empty($post['meta_title']) ? $post['meta_title'] : $post['post_title'] . " | Velantis Dermatology";
$meta_desc = !empty($post['meta_description']) ? $post['meta_description'] : mb_strimwidth(strip_tags($post['post_content']), 0, 160, "...");
$meta_keyword = !empty($post['meta_keyword']) ? $post['meta_keyword'] : '';

?>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="description" content="">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Paradise | Multipurpose HTML Template</title>
	<link rel="stylesheet" href="css/bootstrap.css">
	<link rel="stylesheet" href="css/icomoon.css">
	<link rel="stylesheet" href="css/icofont.css">
	<link rel="stylesheet" href="css/plugins.css">
	<link rel="stylesheet" href="style.css">
	<link rel="stylesheet" href="css/color.css">
	<link rel="stylesheet" href="css/responsive.css">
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
								<h1 style="font-size: 28px; line-height: 1.3; max-width: 800px; margin: 0 auto; height: 75px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;"><?php echo htmlspecialchars($post['post_title']); ?></h1>
							</div>
							<ul class="list-unstyled hb-breadcrumb">
								<li><a href="./">Home</a></li>
								<li><a href="blog">Blog</a></li>
								<li>Details</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<main id="hb-main" class="hb-main hb-haslayout">
			
			<section id="hb-blog" class="hb-blog hb-sectionspace hb-haslayout">
				<div class="container">
					<div class="row">
						
						<!-- Main Content (Right Side) -->
						<div class="col-xs-12 col-sm-12 col-md-8 col-lg-9 pull-right">
							<div class="hb-post-area hb-blogdetails">
								<article class="hb-post" style="background: #fff; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-radius: 8px; overflow: hidden;">
									
									<!-- Featured Image -->
									<?php if (!empty($post['image_path'])): ?>
										<figure class="hb-postimage" style="margin: 0 0 25px 0; border-radius: 6px; overflow: hidden;">
											<img src="<?php echo htmlspecialchars($post['image_path']); ?>" alt="<?php echo htmlspecialchars($post['post_title']); ?>" style="width: 100%; height: auto; max-height: 500px; object-fit: cover;">
										</figure>
									<?php endif; ?>
									
									<div class="hb-postcontent" style="padding: 0;">
										<ul class="hb-postmeta" style="margin-bottom: 20px; padding: 0; list-style: none; display: flex; flex-wrap: wrap; gap: 15px; font-size: 13px; color: #777; border-bottom: 1px solid #eee; padding-bottom: 15px;">
											<li><i class="far fa-user" style="margin-right: 5px; color: #1f49eb;"></i> Dr. Janani Sree C M</li>
											<li><i class="far fa-calendar-alt" style="margin-right: 5px; color: #1f49eb;"></i> Posted <?php echo date('M d, Y', strtotime($post['published_at'] ?? $post['created_at'])); ?></li>
											<li><i class="far fa-folder" style="margin-right: 5px; color: #1f49eb;"></i> <?php echo htmlspecialchars($post['category_name'] ?? 'General'); ?></li>
										</ul>
										
										<h2><?php echo htmlspecialchars($post['post_title']); ?></h2>
									</div>
									
									<!-- Main Content Body -->
									<div class="hb-description" style="font-size: 16px; line-height: 1.8; color: #444; margin-top: 20px;">
										<?php echo $post['post_content']; ?>
									</div>
									
									<!-- Optional Post Conclusion -->
									<?php if (!empty($post['post_conclusion'])): ?>
										<div class="hb-description" style="font-size: 16px; line-height: 1.8; color: #444; margin-top: 30px; padding-top: 20px; border-top: 1px dashed #eee;">
											<h4 style="font-weight: 700; margin-bottom: 10px;">Conclusion</h4>
											<?php echo $post['post_conclusion']; ?>
										</div>
									<?php endif; ?>

									<!-- Dynamic Post Tags -->
									<?php if (!empty($post_tags)): ?>
										<div class="hb-tags-area" style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee;">
											<div class="hb-tags" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
												<span style="font-weight: 700; color: #555;"><i class="fas fa-tags" style="color: #1f49eb;"></i> Tags:</span>
												<ul class="list-unstyled" style="display: flex; flex-wrap: wrap; gap: 8px; margin: 0; padding: 0;">
													<?php foreach ($post_tags as $tag): ?>
														<li>
															<a href="javascript:void(0)" class="hb-tagbtn" style="display: inline-block; padding: 5px 12px; background: #f5f5f5; border: 1px solid #eee; border-radius: 4px; color: #666; font-size: 13px; text-decoration: none; transition: all 0.3s;"><?php echo htmlspecialchars($tag['tag_name']); ?></a>
														</li>
													<?php endforeach; ?>
												</ul> 
											</div>
										</div>
									<?php endif; ?>
									
								</article>
							</div>
						</div>
						
						<!-- Sidebar (Left Side) -->
						<div class="col-xs-12 col-sm-12 col-md-4 col-lg-3 pull-left">
							<aside id="hb-sidebar" class="hb-sidebar hb-haslayout">
								
								<!-- Recent News Widget -->
								<?php if (!empty($recent_posts)): ?>
									<div class="hb-widget hb-recentnews">
										<div class="hb-widgettitle">
											<h3>Recent News</h3>
										</div>
										<ul>
											<?php foreach ($recent_posts as $recent): ?>
												<li>
													<h4 style="margin-bottom: 5px; font-size: 14px; line-height: 1.4;"><a href="blog/<?php echo htmlspecialchars($recent['post_slug']); ?>" style="color: #333; text-decoration: none; font-weight: 600; transition: color 0.3s;"><?php echo htmlspecialchars($recent['post_title']); ?></a></h4>
													<div class="hb-postmeta" style="font-size: 11px; color: #999;">
														<span><?php echo date('F d, Y', strtotime($recent['published_at'] ?? $recent['created_at'])); ?></span>
													</div>
												</li>
											<?php endforeach; ?>
										</ul>
									</div>
								<?php endif; ?>
								
								<!-- Categories Widget -->
								<?php if (!empty($sidebar_categories)): ?>
									<div class="hb-widget hb-categories">
										<div class="hb-widgettitle">
											<h3>Categories</h3>
										</div>
										<ul style="padding: 0; list-style: none;">
											<?php foreach ($sidebar_categories as $cat): ?>
												<li style="border-bottom: 1px solid #eee; padding: 10px 0;">
													<a href="javascript:void(0)" style="color: #666; text-decoration: none; display: flex; justify-content: space-between; align-items: center; font-size: 14px;">
														<span><?php echo htmlspecialchars($cat['category_name']); ?></span>
														<span class="badge" style="background-color: #1f49eb; color: #fff; font-size: 11px;"><?php echo $cat['post_count']; ?></span>
													</a>
												</li>
											<?php endforeach; ?>
										</ul>
									</div>
								<?php endif; ?>
								
								<!-- Popular Tags Widget -->
								<?php if (!empty($sidebar_tags)): ?>
									<div class="hb-widget hb-tags">
										<div class="hb-widgettitle">
											<h3>Popular Tags</h3>
										</div>
										<ul class="list-unstyled" style="display: flex; flex-wrap: wrap; gap: 8px; padding: 0;">
											<?php foreach ($sidebar_tags as $tag): ?>
												<li style="margin: 0;">
													<a href="javascript:void(0)" class="hb-tagbtn" style="display: inline-block; padding: 6px 12px; background: #fff; border: 1px solid #ddd; border-radius: 4px; color: #555; font-size: 12px; text-decoration: none; transition: all 0.3s;"><?php echo htmlspecialchars($tag['tag_name']); ?></a>
												</li>
											<?php endforeach; ?>
										</ul>
									</div>
								<?php endif; ?>
								
							</aside>
						</div>
						
					</div>
				</div>
			</section>
			
		</main>
		
		<?php include 'footer.php'; ?>
		<span id="back-top" class="text-center rounded-circle fa fa-angle-up"></span>
	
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