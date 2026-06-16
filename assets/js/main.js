(function () {
  const slides = Array.from(document.querySelectorAll(".slide"));
  const dots = Array.from(document.querySelectorAll(".slider-dot"));
  const contactForm = document.querySelector(".contact-form");
  let activeIndex = 0;
  let timerId;

  function showSlide(index) {
    activeIndex = index;
    slides.forEach((slide, slideIndex) => {
      slide.classList.toggle("is-active", slideIndex === index);
    });
    dots.forEach((dot, dotIndex) => {
      dot.classList.toggle("is-active", dotIndex === index);
    });
  }

  function startCarousel() {
    window.clearInterval(timerId);
    timerId = window.setInterval(() => {
      showSlide((activeIndex + 1) % slides.length);
    }, 5200);
  }

  dots.forEach((dot) => {
    dot.addEventListener("click", () => {
      showSlide(Number(dot.dataset.slide));
      startCarousel();
    });
  });

  if (slides.length > 0) {
    startCarousel();
  }

  if (contactForm) {
    contactForm.addEventListener("submit", (event) => {
      event.preventDefault();
      window.alert("Thank you. Your message has been received for this assignment demo.");
      contactForm.reset();
    });
  }
})();
