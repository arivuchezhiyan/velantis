<?php
// Prevent browser and proxy caching of metadata
if (!headers_sent()) {
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");
    header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
}

// Initialize database connection
require_once __DIR__ . '/user-admin/secure/db_connect.php';

// Get current page name (e.g. index.php) and clean page name (e.g. index)
$page_name = basename($_SERVER['SCRIPT_NAME']);
$page_clean = pathinfo($page_name, PATHINFO_FILENAME);

// Fetch SEO details from the database
$seo = null;
if (isset($conn)) {
    $stmt = $conn->prepare("SELECT * FROM seo_metadata WHERE page_uri = ? OR page_uri = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("ss", $page_name, $page_clean);
        $stmt->execute();
        $result = $stmt->get_result();
        $seo = $result->fetch_assoc();
        $stmt->close();
    }
}

// Fallback Default Values
$default_title = "Best Dermatology Clinic in Chennai | Velantis Dermatology";
$default_desc = "Velantis Dermatology provides advanced skin, hair, and cosmetic treatments in Chennai with experienced dermatologists.";
$default_keywords = "Dermatology Clinic Chennai, Skin Specialist Chennai, Acne Treatment Chennai";
$default_robots = "index, follow";

// Determine canonical URL dynamically
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
$base_canonical = $protocol . $host . str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']);
$default_canonical = $base_canonical . ($page_clean === 'index' ? '' : htmlspecialchars($page_clean));

// Map variables (from DB or default)
$title = !empty($seo['title']) ? $seo['title'] : $default_title;
$description = !empty($seo['description']) ? $seo['description'] : $default_desc;
$keywords = !empty($seo['keywords']) ? $seo['keywords'] : $default_keywords;
$robots = !empty($seo['robots']) ? $seo['robots'] : $default_robots;
$canonical_url = !empty($seo['canonical_url']) ? $seo['canonical_url'] : $default_canonical;

$og_title = !empty($seo['og_title']) ? $seo['og_title'] : $title;
$og_description = !empty($seo['og_description']) ? $seo['og_description'] : $description;
$og_image = !empty($seo['og_image']) ? $seo['og_image'] : $base_canonical . "velantisdermatology-img/favicon.webp";
$og_url = $canonical_url;

$twitter_title = !empty($seo['twitter_title']) ? $seo['twitter_title'] : $title;
$twitter_description = !empty($seo['twitter_description']) ? $seo['twitter_description'] : $description;
$twitter_image = !empty($seo['twitter_image']) ? $seo['twitter_image'] : $og_image;
?>
    <!-- Cache-Control Meta Tags -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <title><?php echo htmlspecialchars($title); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($description); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($keywords); ?>">
    <meta name="robots" content="<?php echo htmlspecialchars($robots); ?>">
    <meta name="author" content="Velantis Dermatology">
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>">

    <!-- Open Graph Tags -->
    <meta property="og:title" content="<?php echo htmlspecialchars($og_title); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($og_description); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($og_image); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($og_url); ?>">
    <meta property="og:type" content="website">

    <!-- Twitter Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($twitter_title); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($twitter_description); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($twitter_image); ?>">