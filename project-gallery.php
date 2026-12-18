<dialog class="gallery-dialog" id="project-gallery" aria-labelledby="gallery-title" aria-describedby="gallery-description">
  <button class="gallery-close" type="button" aria-label="Close slideshow">×</button>
  <div class="gallery-stage">
    <button class="gallery-arrow" type="button" data-gallery-previous aria-label="Previous image">‹</button>
    <figure class="gallery-slide">
      <div class="gallery-image-frame">
        <img class="gallery-image" data-gallery-image alt="">
        <span class="gallery-bubble-effects" data-gallery-effects aria-hidden="true"></span>
      </div>
      <figcaption class="gallery-caption">
        <div>
          <p class="eyebrow">PROJECT GALLERY</p>
          <h2 id="gallery-title" data-gallery-title></h2>
          <p id="gallery-description" data-gallery-description></p>
        </div>
        <span class="gallery-counter" data-gallery-counter aria-live="polite"></span>
      </figcaption>
    </figure>
    <button class="gallery-arrow" type="button" data-gallery-next aria-label="Next image">›</button>
  </div>
  <div class="gallery-bubbles" data-gallery-bubbles role="group" aria-label="Choose a slide"></div>
</dialog>
