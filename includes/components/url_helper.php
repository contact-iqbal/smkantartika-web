<?php
/**
 * URL Helper Functions
 * Provides dynamic URL generation similar to Python's approach
 * Optimized for Laragon environment
 */

// Configuration - Set this to your website folder name in Laragon
$WEBSITE_FOLDER = 'smkantartika'; // Change this to match your folder name

// Function to generate dynamic URLs based on current page depth
function getBaseUrl($path = '') {
    global $WEBSITE_FOLDER;
    
    // Check if we're running from CLI or web server
    if (php_sapi_name() === 'cli') {
        // CLI mode - use current working directory
        $currentDir = getcwd();
        $websitePos = strpos($currentDir, $WEBSITE_FOLDER);
        
        if ($websitePos !== false) {
            $relativePath = substr($currentDir, $websitePos + strlen($WEBSITE_FOLDER));
            $relativePath = str_replace('\\', '/', $relativePath); // Normalize for Windows
            $pathParts = explode('/', trim($relativePath, '/'));
            $depth = count($pathParts);
        } else {
            $depth = 0;
        }
    } else {
        // Web server mode
        if (isset($_SERVER['SCRIPT_NAME'])) {
            $currentScript = $_SERVER['SCRIPT_NAME'];
            
            // Find the position of the website folder in the path
            $websitePos = strpos($currentScript, '/' . $WEBSITE_FOLDER . '/');
            
            if ($websitePos !== false) {
                // Extract the path from website folder onwards
                $relativePath = substr($currentScript, $websitePos + strlen('/' . $WEBSITE_FOLDER . '/'));
                
                // Remove the filename to get directory
                $currentDir = dirname($relativePath);
                
                // Count directory levels
                $pathParts = explode('/', trim($currentDir, '/'));
                $depth = count($pathParts);
            } else {
                $depth = 0;
            }
        } else {
            $depth = 0;
        }
    }
    
    // Generate the appropriate number of "../" to go back to website root
    $basePath = '';
    for ($i = 0; $i < $depth; $i++) {
        $basePath .= '../';
    }
    
    // If we're at website root level, use './' instead of empty string
    if ($depth === 0) {
        $basePath = './';
    }
    
    // Combine base path with the requested path
    return $basePath . ltrim($path, '/');
}

// Alternative function using REQUEST_URI for more reliable path detection
function getBaseUrlAlt($path = '') {
    global $WEBSITE_FOLDER;
    
    // Check if we're running from CLI or web server
    if (php_sapi_name() === 'cli') {
        return getBaseUrl($path); // Use the same logic for CLI
    }
    
    // Web server mode
    if (isset($_SERVER['REQUEST_URI'])) {
        $requestUri = $_SERVER['REQUEST_URI'];
        
        // Remove query string if present
        $requestUri = strtok($requestUri, '?');
        
        // Find the position of the website folder in the path
        $websitePos = strpos($requestUri, '/' . $WEBSITE_FOLDER . '/');
        
        if ($websitePos !== false) {
            // Extract the path from website folder onwards
            $relativePath = substr($requestUri, $websitePos + strlen('/' . $WEBSITE_FOLDER . '/'));
            
            // Remove the filename to get directory
            $currentDir = dirname($relativePath);
            
            // Count directory levels
            $pathParts = explode('/', trim($currentDir, '/'));
            $depth = count($pathParts);
            
            // Generate the appropriate number of "../" to go back to website root
            $basePath = '';
            for ($i = 0; $i < $depth; $i++) {
                $basePath .= '../';
            }
            
            // If we're at website root level, use './' instead of empty string
            if ($depth === 0) {
                $basePath = './';
            }
            
            // Combine base path with the requested path
            return $basePath . ltrim($path, '/');
        }
    }
    
    // Fallback: if website folder not found, use simple approach
    return getBaseUrl($path);
}

// Function to check if current page matches a given path
function isCurrentPage($path) {
    if (php_sapi_name() === 'cli') {
        return false; // CLI mode doesn't have current page concept
    }
    
    if (isset($_SERVER['SCRIPT_NAME'])) {
        $currentScript = $_SERVER['SCRIPT_NAME'];
        return strpos($currentScript, $path) !== false;
    }
    
    return false;
}

// Function to get current page name
function getCurrentPage() {
    if (php_sapi_name() === 'cli') {
        return 'cli'; // CLI mode
    }
    
    if (isset($_SERVER['SCRIPT_NAME'])) {
        $currentScript = $_SERVER['SCRIPT_NAME'];
        $pathParts = explode('/', trim($currentScript, '/'));
        return end($pathParts);
    }
    
    return '';
}

// Function to get current directory level
function getCurrentDepth() {
    global $WEBSITE_FOLDER;
    
    if (php_sapi_name() === 'cli') {
        $currentDir = getcwd();
        $websitePos = strpos($currentDir, $WEBSITE_FOLDER);
        
        if ($websitePos !== false) {
            $relativePath = substr($currentDir, $websitePos + strlen($WEBSITE_FOLDER));
            $relativePath = str_replace('\\', '/', $relativePath);
            $pathParts = explode('/', trim($relativePath, '/'));
            return count($pathParts);
        }
        return 0;
    }
    
    if (isset($_SERVER['SCRIPT_NAME'])) {
        $currentScript = $_SERVER['SCRIPT_NAME'];
        $websitePos = strpos($currentScript, '/' . $WEBSITE_FOLDER . '/');
        
        if ($websitePos !== false) {
            $relativePath = substr($currentScript, $websitePos + strlen('/' . $WEBSITE_FOLDER . '/'));
            $currentDir = dirname($relativePath);
            $pathParts = explode('/', trim($currentDir, '/'));
            return count($pathParts);
        }
    }
    
    return 0;
}

// Function to generate asset URL (CSS, JS, Images)
function getAssetUrl($assetPath) {
    return getBaseUrl('assets/' . ltrim($assetPath, '/'));
}

// Function to generate page URL
function getPageUrl($pagePath) {
    return getBaseUrl('pages/' . ltrim($pagePath, '/'));
}

// Function to generate root URL
function getRootUrl($path = '') {
    return getBaseUrl($path);
}

// Function to add active class to navigation items
function getActiveClass($path) {
    return isCurrentPage($path) ? 'active' : '';
}

// Function to safely redirect with proper base URL
function safeRedirect($path) {
    $url = getBaseUrl($path);
    header("Location: $url");
    exit();
}

// Debug function to help troubleshoot path issues
function debugPathInfo() {
    global $WEBSITE_FOLDER;
    
    echo "<div style='background: #f0f0f0; padding: 10px; margin: 10px; border: 1px solid #ccc;'>";
    echo "<h4>Debug Path Information:</h4>";
    echo "<p><strong>Website Folder:</strong> " . $WEBSITE_FOLDER . "</p>";
    echo "<p><strong>PHP SAPI:</strong> " . php_sapi_name() . "</p>";
    
    if (php_sapi_name() === 'cli') {
        echo "<p><strong>Current Working Directory:</strong> " . getcwd() . "</p>";
    } else {
        if (isset($_SERVER['SCRIPT_NAME'])) {
            echo "<p><strong>SCRIPT_NAME:</strong> " . $_SERVER['SCRIPT_NAME'] . "</p>";
        }
        if (isset($_SERVER['REQUEST_URI'])) {
            echo "<p><strong>REQUEST_URI:</strong> " . $_SERVER['REQUEST_URI'] . "</p>";
        }
        if (isset($_SERVER['DOCUMENT_ROOT'])) {
            echo "<p><strong>DOCUMENT_ROOT:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
        }
        if (isset($_SERVER['SCRIPT_FILENAME'])) {
            echo "<p><strong>SCRIPT_FILENAME:</strong> " . $_SERVER['SCRIPT_FILENAME'] . "</p>";
        }
    }
    
    echo "<p><strong>Current Depth:</strong> " . getCurrentDepth() . "</p>";
    echo "<p><strong>Base URL (index.php):</strong> " . getBaseUrl('index.php') . "</p>";
    echo "<p><strong>Base URL Alt (index.php):</strong> " . getBaseUrlAlt('index.php') . "</p>";
    echo "</div>";
}
?> 