<?php
// Gallery Lightbox Component
// Usage: include this file and use the gallery-lightbox class with data attributes
?>

<style>
.gallery-lightbox {
    margin: 30px 0;
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

.gallery-item {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    cursor: pointer;
    transition: all 0.3s ease;
    background: #fff;
}

.gallery-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.gallery-item img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.gallery-item:hover img {
    transform: scale(1.05);
}

.gallery-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
    color: white;
    padding: 20px 15px 15px;
    transform: translateY(100%);
    transition: transform 0.3s ease;
}

.gallery-item:hover .gallery-overlay {
    transform: translateY(0);
}

.gallery-title {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 5px;
}

.gallery-caption {
    font-size: 0.85rem;
    opacity: 0.9;
    line-height: 1.4;
}

.gallery-zoom-icon {
    position: absolute;
    top: 15px;
    right: 15px;
    background: rgba(255, 255, 255, 0.9);
    color: #333;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.gallery-item:hover .gallery-zoom-icon {
    opacity: 1;
}

/* Lightbox Modal Styles */
.gallery-lightbox-modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.9);
    backdrop-filter: blur(5px);
}

.gallery-lightbox-content {
    position: relative;
    margin: auto;
    padding: 20px;
    width: 90%;
    max-width: 1200px;
    height: 90%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.gallery-lightbox-image {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    border-radius: 8px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.gallery-lightbox-caption {
    position: absolute;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(0, 0, 0, 0.8);
    color: white;
    padding: 15px 25px;
    border-radius: 25px;
    text-align: center;
    max-width: 80%;
}

.gallery-lightbox-caption h4 {
    margin: 0 0 5px 0;
    font-size: 1.1rem;
    font-weight: 600;
}

.gallery-lightbox-caption p {
    margin: 0;
    font-size: 0.9rem;
    opacity: 0.9;
}

.gallery-lightbox-close {
    position: absolute;
    top: 20px;
    right: 30px;
    color: white;
    font-size: 35px;
    font-weight: bold;
    cursor: pointer;
    background: rgba(0, 0, 0, 0.5);
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.3s ease;
}

.gallery-lightbox-close:hover {
    background: rgba(0, 0, 0, 0.8);
}

.gallery-lightbox-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(0, 0, 0, 0.5);
    color: white;
    border: none;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    font-size: 20px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.3s ease;
}

.gallery-lightbox-nav:hover {
    background: rgba(0, 0, 0, 0.8);
}

.gallery-lightbox-prev {
    left: 30px;
}

.gallery-lightbox-next {
    right: 30px;
}

.gallery-counter {
    position: absolute;
    top: 20px;
    left: 30px;
    color: white;
    background: rgba(0, 0, 0, 0.5);
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 0.9rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .gallery-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }
    
    .gallery-item img {
        height: 150px;
    }
    
    .gallery-lightbox-content {
        padding: 10px;
    }
    
    .gallery-lightbox-close {
        top: 10px;
        right: 15px;
        width: 40px;
        height: 40px;
        font-size: 25px;
    }
    
    .gallery-lightbox-nav {
        width: 40px;
        height: 40px;
        font-size: 16px;
    }
    
    .gallery-lightbox-prev {
        left: 15px;
    }
    
    .gallery-lightbox-next {
        right: 15px;
    }
    
    .gallery-counter {
        top: 10px;
        left: 15px;
        font-size: 0.8rem;
    }
    
    .gallery-lightbox-caption {
        bottom: 20px;
        padding: 10px 20px;
    }
    
    .gallery-lightbox-caption h4 {
        font-size: 1rem;
    }
    
    .gallery-lightbox-caption p {
        font-size: 0.8rem;
    }
}

/* Loading Animation */
.gallery-loading {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 3px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    border-top-color: #fff;
    animation: spin 1s ease-in-out infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}
</style>

<!-- Gallery Lightbox Modal -->
<div id="galleryLightboxModal" class="gallery-lightbox-modal">
    <div class="gallery-lightbox-content">
        <span class="gallery-lightbox-close" onclick="closeGalleryLightbox()">&times;</span>
        <button class="gallery-lightbox-nav gallery-lightbox-prev" onclick="changeGalleryImage(-1)">&#10094;</button>
        <button class="gallery-lightbox-nav gallery-lightbox-next" onclick="changeGalleryImage(1)">&#10095;</button>
        <div class="gallery-counter">
            <span id="galleryCurrentIndex">1</span> / <span id="galleryTotalImages">1</span>
        </div>
        <img id="galleryLightboxImage" class="gallery-lightbox-image" src="" alt="">
        <div class="gallery-lightbox-caption">
            <h4 id="galleryLightboxTitle"></h4>
            <p id="galleryLightboxDescription"></p>
        </div>
    </div>
</div>

<script>
// Gallery Lightbox JavaScript
let currentGalleryIndex = 0;
let galleryImages = [];

function initGalleryLightbox() {
    // Get all gallery items
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    galleryItems.forEach((item, index) => {
        const img = item.querySelector('img');
        const title = item.getAttribute('data-title') || '';
        const description = item.getAttribute('data-description') || '';
        
        // Store image data
        galleryImages.push({
            src: img.src,
            alt: img.alt,
            title: title,
            description: description
        });
        
        // Add click event
        item.addEventListener('click', () => {
            openGalleryLightbox(index);
        });
    });
    
    // Update total count
    document.getElementById('galleryTotalImages').textContent = galleryImages.length;
}

function openGalleryLightbox(index) {
    currentGalleryIndex = index;
    const modal = document.getElementById('galleryLightboxModal');
    const image = document.getElementById('galleryLightboxImage');
    const title = document.getElementById('galleryLightboxTitle');
    const description = document.getElementById('galleryLightboxDescription');
    const currentIndex = document.getElementById('galleryCurrentIndex');
    
    // Show loading
    image.style.display = 'none';
    modal.style.display = 'block';
    
    // Load image
    const imgData = galleryImages[index];
    image.src = imgData.src;
    image.alt = imgData.alt;
    title.textContent = imgData.title;
    description.textContent = imgData.description;
    currentIndex.textContent = index + 1;
    
    // Show image when loaded
    image.onload = function() {
        image.style.display = 'block';
    };
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
}

function closeGalleryLightbox() {
    const modal = document.getElementById('galleryLightboxModal');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

function changeGalleryImage(direction) {
    let newIndex = currentGalleryIndex + direction;
    
    if (newIndex < 0) {
        newIndex = galleryImages.length - 1;
    } else if (newIndex >= galleryImages.length) {
        newIndex = 0;
    }
    
    openGalleryLightbox(newIndex);
}

// Close modal when clicking outside
document.getElementById('galleryLightboxModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeGalleryLightbox();
    }
});

// Keyboard navigation
document.addEventListener('keydown', function(e) {
    const modal = document.getElementById('galleryLightboxModal');
    if (modal.style.display === 'block') {
        switch(e.key) {
            case 'Escape':
                closeGalleryLightbox();
                break;
            case 'ArrowLeft':
                changeGalleryImage(-1);
                break;
            case 'ArrowRight':
                changeGalleryImage(1);
                break;
        }
    }
});

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initGalleryLightbox();
});
</script> 