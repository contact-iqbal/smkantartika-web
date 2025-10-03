<?php
/**
 * Breadcrumb Helper Functions
 * Functions to handle dynamic breadcrumb generation for articles
 */

require_once __DIR__ . '/url_helper.php';

// Function to get article title from filename
function getArticleTitle($filename) {
    // Remove .php extension
    $filename = str_replace('.php', '', $filename);
    
    // Convert filename to readable title
    $title = str_replace(['-', '_'], ' ', $filename);
    
    // Convert to title case
    $title = ucwords(strtolower($title));
    
    // Special cases for specific articles
    $titleMap = [
        'JUARA-2-GANDA-PUTRA-BRAWIJAYA' => 'Juara 2 Ganda Putra Brawijaya',
        'Juara-2-ganda-putra-unair' => 'Juara 2 Ganda Putra UNAIR',
        'JUARA-1-KUMITE-INTERNATIONAL-UNESA-RECTOR-CUP-2' => 'Juara 1 Kumite International UNESA Rector Cup 2'
    ];
    
    // Check if we have a specific mapping for this filename
    if (isset($titleMap[$filename])) {
        return $titleMap[$filename];
    }
    
    return $title;
}

// Function to get current page title
function getCurrentPageTitle() {
    $currentFile = basename($_SERVER['PHP_SELF']);
    return getArticleTitle($currentFile);
}

// Function to generate breadcrumb HTML
function generateArticleBreadcrumb($customTitle = null) {
    $pageTitle = $customTitle ?: getCurrentPageTitle();
    $artikelPath = getPageUrl('profile/artikel.php');
    return '<nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="' . getRootUrl('index.php') . '">Beranda</a></li>
            <li class="breadcrumb-item"><a href="' . $artikelPath . '">Artikel</a></li>
            <li class="breadcrumb-item active">' . htmlspecialchars($pageTitle) . '</li>
        </ol>
    </nav>';
}

// Function to generate page title for HTML <title> tag
function generatePageTitle($customTitle = null) {
    $pageTitle = $customTitle ?: getCurrentPageTitle();
    return htmlspecialchars($pageTitle . ' - SMK Antartika 2 Sidoarjo');
}

// Function to get article headline from h1 tag in the page
function getArticleHeadline() {
    $currentFile = $_SERVER['PHP_SELF'];
    $filePath = $_SERVER['DOCUMENT_ROOT'] . $currentFile;
    
    if (file_exists($filePath)) {
        $content = file_get_contents($filePath);
        
        // Look for h1 tag in the content
        if (preg_match('/<h1[^>]*>(.*?)<\/h1>/s', $content, $matches)) {
            return trim(strip_tags($matches[1]));
        }
    }
    
    // Fallback to filename-based title
    return getCurrentPageTitle();
}

// Function to generate complete page title with site name
function getCompletePageTitle($customHeadline = null) {
    $headline = $customHeadline ?: getArticleHeadline();
    return htmlspecialchars($headline . ' - SMK Antartika 2 Sidoarjo');
}
?> 