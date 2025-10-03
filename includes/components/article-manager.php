<?php
/**
 * Article Manager Component
 * Functions to automatically read and manage articles from the articles folder
 */

class ArticleManager {
    private $articlesDir;
    private $articles = [];
    
    public function __construct($articlesDir = null) {
        $this->articlesDir = $articlesDir ?: __DIR__ . '/../../pages/articles/';
        $this->loadArticles();
    }
    
    /**
     * Load all articles from the articles directory
     */
    private function loadArticles() {
        $files = glob($this->articlesDir . '*.php');
        
        foreach ($files as $file) {
            $article = $this->parseArticle($file);
            if ($article) {
                $this->articles[] = $article;
            }
        }
        
        // Sort articles by date (newest first)
        usort($this->articles, function($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });
    }
    
    /**
     * Parse individual article file to extract metadata
     *
     * Untuk mengubah tag artikel secara manual, edit array 'tags' di bawah ini pada setiap artikel.
     * Contoh:
     *   $manualTags = [
     *     'nama-file-artikel' => ['Tag1', 'Tag2'],
     *     ...
     *   ];
     * Jika ingin override tag otomatis, tambahkan entry pada $manualTags.
     */
    private function parseArticle($filePath) {
        $content = file_get_contents($filePath);
        $filename = basename($filePath, '.php');
        // Manual tag override (edit di sini jika ingin custom tag per artikel)
        $manualTags = [
            // 'nama-file-tanpa-php' => ['Tag1', 'Tag2'],
            // Contoh:
            // 'juara1-ardhana-film' => ['Prestasi', 'Film', 'Lomba'],
        ];
        
        // Extract title from h1 tag
        $title = $this->extractTitle($content);
        
        // Extract date from article-meta
        $date = $this->extractDate($content);
        
        // Extract image path
        $image = $this->extractImage($content);
        
        // Extract excerpt from lead paragraph
        $excerpt = $this->extractExcerpt($content);
        
        // Extract category from tags or filename
        $category = $this->extractCategory($content, $filename);
        
        // Extract tags from article-tags section
        $tags = $this->extractTags($content);
        // Override jika ada di $manualTags
        if (isset($manualTags[$filename])) {
            $tags = $manualTags[$filename];
        }
        
        return [
            'filename' => $filename,
            'title' => $title,
            'date' => $date,
            'image' => $image,
            'excerpt' => $excerpt,
            'category' => $category,
            'tags' => $tags,
            'url' => $this->generateUrl($filename)
        ];
    }
    
    /**
     * Extract title from h1 tag in hero section
     */
    private function extractTitle($content) {
        if (preg_match('/<h1[^>]*>(.*?)<\/h1>/s', $content, $matches)) {
            return trim(strip_tags($matches[1]));
        }
        return '';
    }
    
    /**
     * Extract date from article-meta section
     */
    private function extractDate($content) {
        if (preg_match('/<span><i class="bi bi-calendar3"><\/i>(.*?)<\/span>/s', $content, $matches)) {
            return trim($matches[1]);
        }
        return '';
    }
    
    /**
     * Extract image path from article-image section
     */
    private function extractImage($content) {
        if (preg_match('/<img[^>]*src="([^"]*)"[^>]*>/s', $content, $matches)) {
            return $matches[1];
        }
        return '';
    }
    
    /**
     * Extract excerpt from lead paragraph
     */
    private function extractExcerpt($content) {
        if (preg_match('/<p class="lead">(.*?)<\/p>/s', $content, $matches)) {
            $excerpt = strip_tags($matches[1]);
            // Limit excerpt to 150 characters
            if (strlen($excerpt) > 150) {
                $excerpt = substr($excerpt, 0, 147) . '...';
            }
            return $excerpt;
        }
        return '';
    }
    
    /**
     * Extract category from article tags or filename
     */
    private function extractCategory($content, $filename) {
        // Try to extract from article tags first
        if (preg_match('/<a href="#" class="article-tag">(.*?)<\/a>/s', $content, $matches)) {
            return strtolower(trim($matches[1]));
        }
        
        // Special mapping for specific files
        $specialMapping = [
            'funtartika-smart-and-healthy' => 'acara',
            'antartika-fair-2025' => 'acara',
            'apresiasi-dan-gelar-prestasi-siswa-angkatan-xxi' => 'acara'
        ];
        
        if (isset($specialMapping[$filename])) {
            return $specialMapping[$filename];
        }
        
        // Fallback to filename-based category detection
        $filename = strtolower($filename);
        if (strpos($filename, 'juara') !== false || strpos($filename, 'prestasi') !== false) {
            return 'prestasi';
        } elseif (strpos($filename, 'fair') !== false || strpos($filename, 'funtartika') !== false) {
            return 'acara';
        } elseif (strpos($filename, 'ppdb') !== false || strpos($filename, 'pendaftaran') !== false) {
            return 'pendaftaran';
        } elseif (strpos($filename, 'program') !== false || strpos($filename, 'lks') !== false) {
            return 'program';
        } else {
            return 'media';
        }
    }
    
    /**
     * Extract tags from article-tags section
     */
    private function extractTags($content) {
        $tags = [];
        if (preg_match_all('/<a href="#" class="article-tag">(.*?)<\/a>/', $content, $matches)) {
            foreach ($matches[1] as $tag) {
                $tags[] = trim($tag);
            }
        }
        return $tags;
    }
    
    /**
     * Generate URL for article
     */
    private function generateUrl($filename) {
        return getPageUrl('articles/' . $filename . '.php');
    }
    
    /**
     * Get all articles
     */
    public function getAllArticles() {
        return $this->articles;
    }
    
    /**
     * Get articles by category
     */
    public function getArticlesByCategory($category) {
        return array_filter($this->articles, function($article) use ($category) {
            return $article['category'] === $category;
        });
    }
    
    /**
     * Get latest articles (limit by count)
     */
    public function getLatestArticles($limit = 10) {
        return array_slice($this->articles, 0, $limit);
    }
    
    /**
     * Search articles by title or excerpt
     */
    public function searchArticles($query) {
        $query = strtolower($query);
        return array_filter($this->articles, function($article) use ($query) {
            return strpos(strtolower($article['title']), $query) !== false ||
                   strpos(strtolower($article['excerpt']), $query) !== false;
        });
    }
    
    /**
     * Generate news card HTML for an article
     */
    public function generateNewsCard($article) {
        $categoryNames = [
            'prestasi' => 'Prestasi',
            'acara' => 'Acara',
            'pendaftaran' => 'Pendaftaran',
            'program' => 'Program',
            'media' => 'Media'
        ];
        
        $categoryName = $categoryNames[$article['category']] ?? 'Berita';
        $dataTags = htmlspecialchars(implode(',', $article['tags']));
        
        return '
        <div class="col-12" data-category="' . $article['category'] . '" data-tags="' . $dataTags . '">
            <a href="' . $article['url'] . '" class="text-decoration-none">
                <div class="news-card">
                    <div class="news-card-image">
                        <img src="' . $article['image'] . '" alt="' . htmlspecialchars($article['title']) . '">
                        <span class="news-card-category">' . $categoryName . '</span>
                    </div>
                    <div class="news-card-body">
                        <h3 class="news-card-title">' . htmlspecialchars($article['title']) . '</h3>
                        <p class="news-card-excerpt">' . htmlspecialchars($article['excerpt']) . '</p>
                        <div class="news-card-meta">
                            <div class="news-card-date">
                                <i class="bi bi-calendar3"></i>
                                <span>' . $article['date'] . '</span>
                            </div>
                            <span class="read-more">Baca Selengkapnya →</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>';
    }
    
    /**
     * Generate all news cards HTML
     */
    public function generateAllNewsCards() {
        $html = '';
        foreach ($this->articles as $article) {
            $html .= $this->generateNewsCard($article);
        }
        return $html;
    }
    
    /**
     * Generate news cards by category
     */
    public function generateNewsCardsByCategory($category) {
        $articles = $this->getArticlesByCategory($category);
        $html = '';
        foreach ($articles as $article) {
            $html .= $this->generateNewsCard($article);
        }
        return $html;
    }
    
    /**
     * Generate sidebar news items
     */
    public function generateSidebarNews($limit = 4) {
        $latestArticles = $this->getLatestArticles($limit);
        $html = '';
        
        foreach ($latestArticles as $article) {
            $html .= '
            <a href="' . $article['url'] . '" class="text-decoration-none">
                <div class="sidebar-news-item">
                    <div class="sidebar-news-image">
                        <img src="' . $article['image'] . '" alt="' . htmlspecialchars($article['title']) . '">
                    </div>
                    <div class="sidebar-news-content">
                        <h6>' . htmlspecialchars($article['title']) . '</h6>
                        <div class="date">' . $article['date'] . '</div>
                    </div>
                </div>
            </a>';
        }
        
        return $html;
    }
    
    /**
     * Generate a limited number of news cards HTML
     */
    public function generateLimitedNewsCards($limit = 6) {
        $html = '';
        $limitedArticles = array_slice($this->articles, 0, $limit);
        foreach ($limitedArticles as $article) {
            $html .= $this->generateNewsCard($article);
        }
        return $html;
    }
    
    /**
     * Get all unique tags from all articles
     */
    public function getAllTags() {
        $allTags = [];
        foreach ($this->articles as $article) {
            foreach ($article['tags'] as $tag) {
                $allTags[] = $tag;
            }
        }
        $allTags = array_unique($allTags);
        sort($allTags);
        return $allTags;
    }
    
    /**
     * Get articles by tag
     */
    public function getArticlesByTag($tag) {
        return array_filter($this->articles, function($article) use ($tag) {
            return in_array($tag, $article['tags']);
        });
    }
}

// Helper function to get page URL (assuming url_helper.php is included)
if (!function_exists('getPageUrl')) {
    function getPageUrl($path) {
        return '/' . ltrim($path, '/');
    }
}
?> 