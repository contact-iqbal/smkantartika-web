<?php
// Include URL helper functions
require_once 'includes/components/url_helper.php';

// Debug script untuk memeriksa kategori artikel
require_once __DIR__ . '/includes/components/article-manager.php';

$articleManager = new ArticleManager();

echo "<h2>Debug: Kategori Artikel</h2>";
echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>Filename</th><th>Title</th><th>Category</th><th>Date</th></tr>";

foreach ($articleManager->getAllArticles() as $article) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($article['filename']) . "</td>";
    echo "<td>" . htmlspecialchars($article['title']) . "</td>";
    echo "<td style='background-color: " . ($article['category'] === 'acara' ? '#90EE90' : '#fff') . "'>" . htmlspecialchars($article['category']) . "</td>";
    echo "<td>" . htmlspecialchars($article['date']) . "</td>";
    echo "</tr>";
}

echo "</table>";

// Test specific files
echo "<h3>Test Specific Files:</h3>";
$testFiles = ['funtartika-smart-and-healthy', 'antartika-fair-2025'];
foreach ($testFiles as $filename) {
    $articles = $articleManager->getAllArticles();
    foreach ($articles as $article) {
        if ($article['filename'] === $filename) {
            echo "<p><strong>$filename:</strong> Category = " . $article['category'] . "</p>";
            break;
        }
    }
}

// Display debug information
echo "<h2>Debug Path Information for Laragon</h2>";
debugPathInfo();

// Test different URL generation methods
echo "<h3>URL Generation Tests:</h3>";
echo "<ul>";
echo "<li><strong>getBaseUrl('index.php'):</strong> " . getBaseUrl('index.php') . "</li>";
echo "<li><strong>getBaseUrlAlt('index.php'):</strong> " . getBaseUrlAlt('index.php') . "</li>";
echo "<li><strong>getRootUrl('index.php'):</strong> " . getRootUrl('index.php') . "</li>";
echo "<li><strong>getAssetUrl('css/style.css'):</strong> " . getAssetUrl('css/style.css') . "</li>";
echo "<li><strong>getPageUrl('about/visi-misi.php'):</strong> " . getPageUrl('about/visi-misi.php') . "</li>";
echo "</ul>";

// Test if the generated URLs work
echo "<h3>Test Links:</h3>";
echo "<p><a href='" . getBaseUrl('index.php') . "'>Link to Home (getBaseUrl)</a></p>";
echo "<p><a href='" . getBaseUrlAlt('index.php') . "'>Link to Home (getBaseUrlAlt)</a></p>";
echo "<p><a href='" . getRootUrl('index.php') . "'>Link to Home (getRootUrl)</a></p>";

// Show current working directory
echo "<h3>System Information:</h3>";
echo "<p><strong>Current Working Directory:</strong> " . getcwd() . "</p>";
echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
?> 