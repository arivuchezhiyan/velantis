<?php
require_once 'user-admin/secure/db_connect.php';

// Set page SEO metadata
$meta_title = "Blog - Best Dermatologist-Led Skin & Hair Clinic in Chennai | Velantis Dermatology";
$meta_desc = "Read our latest dermatological news, articles, hair and skincare tips from board-certified specialists at Velantis Dermatology.";
$meta_keyword = "skin care blog, dermatologist chennai, hair care tips, skin health, laser treatments";

include 'seo.php';
?>
<!doctype html>
<html class="no-js" lang="">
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
								<h1>Blog</h1>
							</div>
							<ul class="hb-breadcrumb">
								<li><a href="./">Home</a></li>
								<li>Blog</li>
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
						<div class="hb-post-area hb-bloggridfullwidth">
							
							<?php
							// Pagination Logic
							$limit = 6; // 6 blog posts per page
							$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
							if ($page < 1) $page = 1;
							$offset = ($page - 1) * $limit;

							// Get total rows count
							$count_query = "SELECT COUNT(*) FROM posts WHERE post_status = 'published'";
							$count_res = $conn->query($count_query);
							$total_rows = $count_res ? $count_res->fetch_row()[0] : 0;
							$total_pages = ceil($total_rows / $limit);

							// Fetch dynamic blog posts
							$posts_query = "SELECT p.*, c.category_name 
							                FROM posts p 
							                LEFT JOIN category c ON p.category_id = c.category_id 
							                WHERE p.post_status = 'published' 
							                ORDER BY p.published_at DESC, p.created_at DESC 
							                LIMIT ? OFFSET ?";
							$stmt = $conn->prepare($posts_query);
							$stmt->bind_param("ii", $limit, $offset);
							$stmt->execute();
							$posts_res = $stmt->get_result();
							$posts = [];
							while ($row = $posts_res->fetch_assoc()) {
								$posts[] = $row;
							}
							$stmt->close();

							if (empty($posts)):
							?>
								<div class="col-xs-12 text-center" style="padding: 50px 0;">
									<i class="ti-file" style="font-size: 50px; color: #ccc; display: block; margin-bottom: 20px;"></i>
									<h3 style="color: #666;">No published articles found.</h3>
									<p class="text-muted">Check back later for updates or add blogs in the admin panel.</p>
								</div>
							<?php
							else:
								foreach ($posts as $post):
									// Calculate SEO friendly link
									$blog_link = "blog/" . htmlspecialchars($post['post_slug']);
									
									// Build short description from content
									$desc_raw = strip_tags($post['post_content']);
									$short_desc = mb_strimwidth($desc_raw, 0, 120, "...");
									
									// Format published date
									$pub_date = date('d M Y', strtotime($post['published_at'] ?? $post['created_at']));
									
									// Image path check
									$img_src = !empty($post['image_path']) ? htmlspecialchars($post['image_path']) : 'https://via.placeholder.com/370x215?text=Velantis+Dermatology';
							?>
								<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4" style="margin-bottom: 30px;">
									<article class="hb-post" style="height: 100%; display: flex; flex-direction: column; background: #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-radius: 8px; overflow: hidden; transition: transform 0.3s ease;">
										<figure class="hb-postimage" style="margin: 0; position: relative; overflow: hidden; height: 220px;">
											<a href="<?php echo $blog_link; ?>" style="display: block; height: 100%;">
												<img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($post['post_title']); ?>" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
											</a>
										</figure>
										<div class="hb-postcontent" style="padding: 20px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
											<div>
												<?php if (!empty($post['category_name'])): ?>
													<a href="javascript:void(0)" class="hb-postcategory" style="font-size: 11px; text-transform: uppercase; font-weight: 600; letter-spacing: 1px; color: #1f49eb; margin-bottom: 10px; display: inline-block;"><?php echo htmlspecialchars($post['category_name']); ?></a>
												<?php else: ?>
													<a href="javascript:void(0)" class="hb-postcategory" style="font-size: 11px; text-transform: uppercase; font-weight: 600; letter-spacing: 1px; color: #1f49eb; margin-bottom: 10px; display: inline-block;">General</a>
												<?php endif; ?>
												
												<div class="hb-posttitle" style="margin-bottom: 12px;">
													<h3 style="font-size: 18px; margin: 0; line-height: 1.4; font-weight: 700; height: 50px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;"><a href="<?php echo $blog_link; ?>" style="color: #333; text-decoration: none; transition: color 0.3s;"><?php echo htmlspecialchars($post['post_title']); ?></a></h3>
												</div>
												<div style="font-size: 13px; color: #777; line-height: 1.6; margin-bottom: 15px; height: 60px; overflow: hidden;">
													<?php echo htmlspecialchars($short_desc); ?>
												</div>
											</div>
											<div class="hb-postmeta" style="font-size: 12px; color: #999; border-top: 1px solid #eee; padding-top: 12px; margin-top: auto;">
												<span>Dr. Janani Sree C M | <?php echo $pub_date; ?></span>
											</div>
										</div>
									</article>
								</div>
							<?php
								endforeach;
							endif;
							?>

							<!-- Pagination Markup -->
							<?php if ($total_pages > 1): ?>
								<style>
									.hb-pagination ul li.active a {
										background: #1f49eb !important;
										color: #fff !important;
										border-color: #1f49eb !important;
									}
								</style>
								<div class="col-xs-12" style="margin-top: 30px;">
									<div class="hb-pagination">
										<ul class="list-unstyled" style="display: flex; justify-content: center; gap: 8px;">
											<?php if ($page > 1): ?>
												<li class="hb-prevpage">
													<a href="blog?page=<?php echo $page - 1; ?>"><i class="fas fa-angle-double-left"></i>prev</a>
												</li>
											<?php endif; ?>
											
											<?php for ($i = 1; $i <= $total_pages; $i++): ?>
												<li class="<?php echo $i === $page ? 'active' : ''; ?>">
													<a href="blog?page=<?php echo $i; ?>"><?php echo $i; ?></a>
												</li>
											<?php endfor; ?>
											
											<?php if ($page < $total_pages): ?>
												<li class="hb-nextpage">
													<a href="blog?page=<?php echo $page + 1; ?>">next <i class="fas fa-angle-double-right"></i></a>
												</li>
											<?php endif; ?>
										</ul>
									</div>
								</div>
							<?php endif; ?>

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