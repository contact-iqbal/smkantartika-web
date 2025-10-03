<?php
/**
 * Script to update all article files to use dynamic titles
 * Run this script once to update all existing article files
 */

// Path to articles directory
$articlesDir = __DIR__ . '/pages/articles/';

// Get all PHP files in the articles directory
$articleFiles = glob($articlesDir . '*.php');

echo "Found " . count($articleFiles) . " article files to update.\n\n";

foreach ($articleFiles as $file) {
    $filename = basename($file);
    echo "Processing: $filename\n";
    
    // Read file content
    $content = file_get_contents($file);
    
    // Check if file already has dynamic title
    if (strpos($content, 'article-title.php') !== false) {
        echo "  ✓ Already has dynamic title\n";
        continue;
    }
    
    // Replace static title with dynamic title component
    $pattern = '/<title>.*?<\/title>/s';
    $replacement = '<?php include \'../../includes/components/article-title.php\'; ?>';
    
    $newContent = preg_replace($pattern, $replacement, $content);
    
    if ($newContent !== $content) {
        // Write updated content back to file
        file_put_contents($file, $newContent);
        echo "  ✓ Updated title to dynamic\n";
    } else {
        echo "  ✗ No title tag found or no changes made\n";
    }
}

echo "\nUpdate process completed!\n";
echo "All article files now use dynamic titles based on their headlines.\n";
?> 