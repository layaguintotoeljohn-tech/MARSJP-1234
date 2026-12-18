// JPP Portfolio - JavaScript interactions
document.addEventListener("DOMContentLoaded", () => {
  // Highlight the current navigation link.
  const currentPage = location.pathname.split("/").pop() || "index.php";
  document.querySelectorAll("nav a").forEach(link => {
    const linkPage = link.getAttribute("href").split("/").pop();
    if (linkPage === currentPage) link.classList.add("active");
  });

  const skillButtons = Array.from(document.querySelectorAll("[data-skill-toggle]"));
  if (skillButtons.length) {
    const skillHint = document.querySelector("[data-skill-hint]");
    skillButtons.forEach(button => {
      button.addEventListener("click", () => {
        const wasExpanded = button.getAttribute("aria-expanded") === "true";
        skillButtons.forEach(item => {
          item.setAttribute("aria-expanded", "false");
          item.querySelector(".skill-item-toggle").textContent = "+";
          document.getElementById(item.getAttribute("aria-controls")).hidden = true;
        });

        if (wasExpanded) {
          skillHint.hidden = false;
          return;
        }

        const panel = document.getElementById(button.getAttribute("aria-controls"));
        button.setAttribute("aria-expanded", "true");
        button.querySelector(".skill-item-toggle").textContent = "-";
        panel.hidden = false;
        skillHint.hidden = true;
        panel.scrollIntoView({ behavior: "smooth", block: "nearest" });
      });
    });
  }

  const gallery = document.querySelector("#project-gallery");
  const galleryTriggers = Array.from(document.querySelectorAll("[data-gallery-trigger]"));
  if (gallery && galleryTriggers.length) {
    const galleryImage = gallery.querySelector("[data-gallery-image]");
    const galleryTitle = gallery.querySelector("[data-gallery-title]");
    const galleryDescription = gallery.querySelector("[data-gallery-description]");
    const galleryCounter = gallery.querySelector("[data-gallery-counter]");
    const galleryBubbles = gallery.querySelector("[data-gallery-bubbles]");
    const galleryEffects = gallery.querySelector("[data-gallery-effects]");
    let activeSlide = 0;

    const burstBubbles = () => {
      galleryEffects.replaceChildren();
      for (let index = 0; index < 18; index++) {
        const bubble = document.createElement("span");
        bubble.className = "gallery-pop-bubble";
        bubble.style.setProperty("--bubble-left", `${5 + Math.random() * 90}%`);
        bubble.style.setProperty("--bubble-bottom", `${Math.random() * 35}%`);
        bubble.style.setProperty("--bubble-size", `${14 + Math.random() * 22}px`);
        bubble.style.setProperty("--bubble-drift", `${Math.random() * 110 - 55}px`);
        bubble.style.setProperty("--bubble-duration", `${2.8 + Math.random() * 1.6}s`);
        bubble.style.setProperty("--bubble-delay", `${Math.random() * 220}ms`);
        bubble.addEventListener("animationend", () => bubble.remove(), { once: true });
        galleryEffects.appendChild(bubble);
      }
    };

    const showSlide = index => {
      activeSlide = (index + galleryTriggers.length) % galleryTriggers.length;
      const activeTrigger = galleryTriggers[activeSlide];
      galleryImage.src = activeTrigger.dataset.gallerySource;
      galleryImage.alt = activeTrigger.dataset.galleryTitle;
      galleryTitle.textContent = activeTrigger.dataset.galleryTitle;
      galleryDescription.textContent = activeTrigger.dataset.galleryDescription || "";
      galleryCounter.textContent = `${activeSlide + 1} / ${galleryTriggers.length}`;
      galleryImage.classList.remove("is-changing");
      void galleryImage.offsetWidth;
      galleryImage.classList.add("is-changing");
      burstBubbles();

      galleryBubbles.replaceChildren();
      galleryTriggers.forEach((trigger, index) => {
        const bubble = document.createElement("button");
        bubble.type = "button";
        bubble.className = "gallery-bubble";
        bubble.setAttribute("aria-label", `Show ${trigger.dataset.galleryTitle}`);
        bubble.setAttribute("aria-current", index === activeSlide ? "true" : "false");
        bubble.addEventListener("click", () => showSlide(index));
        galleryBubbles.appendChild(bubble);
      });
    };

    galleryTriggers.forEach((trigger, index) => {
      trigger.addEventListener("click", () => {
        showSlide(index);
        gallery.showModal();
      });
    });

    gallery.querySelector("[data-gallery-previous]").addEventListener("click", () => showSlide(activeSlide - 1));
    gallery.querySelector("[data-gallery-next]").addEventListener("click", () => showSlide(activeSlide + 1));
    gallery.querySelector(".gallery-close").addEventListener("click", () => gallery.close());
    gallery.addEventListener("click", event => {
      if (event.target === gallery) gallery.close();
    });
    gallery.addEventListener("keydown", event => {
      if (event.key === "ArrowLeft") showSlide(activeSlide - 1);
      if (event.key === "ArrowRight") showSlide(activeSlide + 1);
    });
  }

  // Basic client-side validation for contact forms.
  document.querySelectorAll('form').forEach(form => {
    form.addEventListener("submit", event => {
      const requiredFields = form.querySelectorAll("[required]");
      let valid = true;
      requiredFields.forEach(field => {
        if (!field.value.trim() || (field.type === "email" &&
            !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value.trim()))) {
          field.setCustomValidity("Please enter a valid value.");
          field.reportValidity();
          field.addEventListener("input", () => field.setCustomValidity(""), { once: true });
          valid = false;
        }
      });
      if (!valid) event.preventDefault();
    });
  });

  // Preview selected project image before upload.
  const imageInput = document.querySelector('input[type="file"][name="image"]');
  if (imageInput) {
    imageInput.addEventListener("change", () => {
      const file = imageInput.files && imageInput.files[0];
      if (!file) return;
      let preview = document.getElementById("project-image-preview");
      if (!preview) {
        preview = document.createElement("img");
        preview.id = "project-image-preview";
        preview.alt = "Selected project image preview";
        preview.style.cssText = "display:block;max-width:220px;max-height:160px;object-fit:cover;border-radius:8px;margin-top:10px";
        imageInput.parentElement.appendChild(preview);
      }
      preview.src = URL.createObjectURL(file);
    });
  }
});
