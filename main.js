let slideIndex = 0;
let typingIndex = 0;
let isDeleting = false;
let currentText = "";
const textArray = ["Our Website", "Our Services", "Us Today"]; // Text to auto-type
const typingSpeed = 100; // Speed of typing (in milliseconds)
const deleteSpeed = 50; // Speed of deleting (in milliseconds)
const pauseBetweenTexts = 2000; // Pause before starting the next text

function showSlides() {
  const slides = document.querySelectorAll(".slide");

  // Hide all slides
  slides.forEach((slide) => {
    slide.style.display = "none";
  });

  // Increment slide index
  slideIndex++;
  if (slideIndex > slides.length) {
    slideIndex = 1;
  }

  // Show the current slide
  slides[slideIndex - 1].style.display = "block";

  // Start auto-typing for the current slide
  autoType();

  // Change slide every 5 seconds
  setTimeout(showSlides, 5000);
}

function autoType() {
  const autoTypeElements = document.querySelectorAll(".auto-type");
  const currentSlideIndex = slideIndex - 1;

  if (currentSlideIndex >= autoTypeElements.length) return;

  const currentElement = autoTypeElements[currentSlideIndex];
  const fullText = textArray[currentSlideIndex];

  if (isDeleting) {
    // Delete text
    currentText = fullText.substring(0, currentText.length - 1);
  } else {
    // Type text
    currentText = fullText.substring(0, currentText.length + 1);
  }

  // Update the text in the element
  currentElement.textContent = currentText;

  // Determine typing speed
  let speed = typingSpeed;
  if (isDeleting) {
    speed = deleteSpeed;
  }

  // If text is fully typed, start deleting
  if (!isDeleting && currentText === fullText) {
    speed = pauseBetweenTexts; // Pause before deleting
    isDeleting = true;
  } else if (isDeleting && currentText === "") {
    isDeleting = false;
    typingIndex++;
    if (typingIndex >= textArray.length) {
      typingIndex = 0; // Reset to the first text
    }
  }

  // Repeat the function
  setTimeout(autoType, speed);
}

// Manual slide change
function changeSlide(n) {
  slideIndex += n;
  const slides = document.querySelectorAll(".slide");

  if (slideIndex > slides.length) {
    slideIndex = 1;
  } else if (slideIndex < 1) {
    slideIndex = slides.length;
  }

  // Hide all slides
  slides.forEach((slide) => {
    slide.style.display = "none";
  });

  // Show the current slide
  slides[slideIndex - 1].style.display = "block";

  // Reset auto-typing for the new slide
  autoType();
}

// Start the slideshow
showSlides();
// Toggle dropdown menu
function toggleDropdown() {
  const dropdownMenu = document.getElementById("dropdownMenu");
  dropdownMenu.style.display =
    dropdownMenu.style.display === "block" ? "none" : "block";
}

// Toggle dropdown menu
function toggleDropdown() {
  const dropdownMenu = document.getElementById("dropdownMenu");
  dropdownMenu.style.display =
    dropdownMenu.style.display === "block" ? "none" : "block";
}

// Close dropdown if clicked outside
window.onclick = function (event) {
  if (!event.target.matches(".profile-icon")) {
    const dropdownMenu = document.getElementById("dropdownMenu");
    if (dropdownMenu.style.display === "block") {
      dropdownMenu.style.display = "none";
    }
  }
};
