<?php
// Include the breadcrumb helper
require_once __DIR__ . '/breadcrumb-helper.php';

// Generate dynamic page title
$pageTitle = getCompletePageTitle();
?>
<title><?php echo $pageTitle; ?></title> 