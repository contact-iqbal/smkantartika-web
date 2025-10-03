<!-- Image Lightbox Component -->
<style>
.img-lightbox-modal-bg {
  display: none;
  position: fixed;
  z-index: 9999;
  left: 0; top: 0; width: 100vw; height: 100vh;
  background: rgba(0,0,0,0.85);
  justify-content: center;
  align-items: center;
  transition: opacity 0.2s;
}
.img-lightbox-modal-bg.active {
  display: flex;
}
.img-lightbox-modal-img {
  max-width: 90vw;
  max-height: 85vh;
  border-radius: 12px;
  box-shadow: 0 8px 32px rgba(0,0,0,0.5);
  background: #fff;
  object-fit: contain;
  display: block;
  margin: 0 auto;
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
}
.img-lightbox-modal-close {
  position: absolute;
  top: 32px;
  right: 48px;
  font-size: 2.5rem;
  color: #fff;
  cursor: pointer;
  z-index: 10001;
  background: none;
  border: none;
  outline: none;
  transition: color 0.2s;
}
.img-lightbox-modal-close:hover {
  color: #dc3545;
}
@media (max-width: 600px) {
  .img-lightbox-modal-img { 
    max-width: 98vw; 
    max-height: 70vh; 
  }
  .img-lightbox-modal-close { 
    top: 12px; 
    right: 18px; 
    font-size: 2rem; 
  }
}
</style>
<div class="img-lightbox-modal-bg" id="imgLightboxModal">
  <button class="img-lightbox-modal-close" id="imgLightboxClose" aria-label="Tutup">&times;</button>
  <img src="" alt="Preview" class="img-lightbox-modal-img" id="imgLightboxImg">
</div>
<script>
// Lightbox universal untuk semua gambar artikel utama
(function() {
  document.addEventListener('DOMContentLoaded', function() {
    // Target hanya gambar utama artikel (img dalam .article-image)
    var articleImages = document.querySelectorAll('.article-image img');
    var modal = document.getElementById('imgLightboxModal');
    var modalImg = document.getElementById('imgLightboxImg');
    var closeBtn = document.getElementById('imgLightboxClose');
    if (!modal || !modalImg || !closeBtn) return;
    articleImages.forEach(function(img) {
      img.style.cursor = 'zoom-in';
      img.addEventListener('click', function(e) {
        e.preventDefault();
        modalImg.src = img.src;
        modalImg.alt = img.alt || '';
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
      });
    });
    // Close on background or button
    modal.addEventListener('click', function(e) {
      if (e.target === modal || e.target === closeBtn) {
        modal.classList.remove('active');
        modalImg.src = '';
        document.body.style.overflow = '';
      }
    });
    // Close on ESC
    document.addEventListener('keydown', function(e) {
      if (modal.classList.contains('active') && e.key === 'Escape') {
        modal.classList.remove('active');
        modalImg.src = '';
        document.body.style.overflow = '';
      }
    });
  });
})();
</script> 