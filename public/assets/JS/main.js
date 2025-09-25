document.addEventListener("DOMContentLoaded", () => {
  const imgBtns = document.querySelectorAll(".img-btn");
  const imageSlider = document.querySelector("#image-slider");

  // Set initial active state
  if (imgBtns.length > 0) {
    imgBtns[0].classList.add("active");
  }

  imgBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      // Remove active class from current active button
      document.querySelector(".controls .active")?.classList.remove("active");
      // Add active class to clicked button
      btn.classList.add("active");
      // Update image source
      const src = btn.getAttribute("data-src");
      if (src && imageSlider) {
        imageSlider.src = src;
      }
    });
  });
});
