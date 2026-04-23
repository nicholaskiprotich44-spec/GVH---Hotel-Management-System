
// Wait for the DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
  // Get all interactive elements
  const profileButton = document.getElementById('profileButton');
  const profileDropdown = document.getElementById('profileDropdown');
  const mobileMenuButton = document.getElementById('mobileMenuButton');
  const mobileMenu = document.getElementById('mobileMenu');
  const chevronIcon = profileButton?.querySelector('.fa-chevron-down');
  const currentYearSpan = document.getElementById('currentYear');
  const serviceCards = document.querySelectorAll('.service-card');
  
  // Set current year in the footer
  if (currentYearSpan) {
    currentYearSpan.textContent = new Date().getFullYear();
  }
  
  // Toggle profile dropdown
  if (profileButton && profileDropdown) {
    profileButton.addEventListener('click', function() {
      profileDropdown.classList.toggle('show-dropdown');
      if (chevronIcon) {
        chevronIcon.classList.toggle('rotate-180');
      }
      
      // Hide mobile menu if open
      if (mobileMenu && mobileMenu.classList.contains('show-mobile-menu')) {
        mobileMenu.classList.remove('show-mobile-menu');
      }
    });
    
    // Close dropdown when a dropdown item is clicked
    const dropdownItems = profileDropdown.querySelectorAll('.dropdown-item');
    dropdownItems.forEach(item => {
      item.addEventListener('click', function() {
        profileDropdown.classList.remove('show-dropdown');
        if (chevronIcon) {
          chevronIcon.classList.remove('rotate-180');
        }
      });
    });
  }
  
  // Toggle mobile menu
  if (mobileMenuButton && mobileMenu) {
    mobileMenuButton.addEventListener('click', function() {
      mobileMenu.classList.toggle('show-mobile-menu');
      
      // Hide profile dropdown if open
      if (profileDropdown && profileDropdown.classList.contains('show-dropdown')) {
        profileDropdown.classList.remove('show-dropdown');
        if (chevronIcon) {
          chevronIcon.classList.remove('rotate-180');
        }
      }
    });
    
    // Close mobile menu when a mobile link is clicked
    const mobileLinks = mobileMenu.querySelectorAll('.mobile-link');
    mobileLinks.forEach(link => {
      link.addEventListener('click', function() {
        mobileMenu.classList.remove('show-mobile-menu');
      });
    });
  }
  
  // Close dropdowns when clicking outside
  document.addEventListener('click', function(event) {
    // Close profile dropdown when clicking outside
    if (profileButton && profileDropdown && !profileButton.contains(event.target) && !profileDropdown.contains(event.target)) {
      profileDropdown.classList.remove('show-dropdown');
      if (chevronIcon) {
        chevronIcon.classList.remove('rotate-180');
      }
    }
    
    // Close mobile menu when clicking outside
    if (mobileMenuButton && mobileMenu && !mobileMenuButton.contains(event.target) && !mobileMenu.contains(event.target)) {
      mobileMenu.classList.remove('show-mobile-menu');
    }
  });
  
  // Add hover effects to service cards
  if (serviceCards) {
    serviceCards.forEach(card => {
      card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-5px)';
        this.style.boxShadow = '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)';
      });
      
      card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
        this.style.boxShadow = '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)';
      });
    });
  }
  
  // Highlight current page in navigation
  const currentLocation = window.location.pathname;
  const navLinks = document.querySelectorAll('.nav-link, .mobile-link');
  
  if (navLinks) {
    navLinks.forEach(link => {
      if (link.getAttribute('href') === currentLocation) {
        link.classList.add('active');
      }
    });
  }
  
  // Add hover effects to social icons
  const socialIcons = document.querySelectorAll('.social-links a');
  if (socialIcons) {
    socialIcons.forEach(icon => {
      icon.addEventListener('mouseenter', function() {
        this.style.transform = 'scale(1.1)';
      });
      
      icon.addEventListener('mouseleave', function() {
        this.style.transform = 'scale(1)';
      });
    });
  }
});


document.addEventListener('DOMContentLoaded', function() {
  const slides = document.querySelectorAll('.slide');
  const prevButton = document.getElementById('prevSlide');
  const nextButton = document.getElementById('nextSlide');
  let currentSlide = 0;
  
  function showSlide(index) {
    slides.forEach(slide => slide.classList.remove('active'));
    slides[index].classList.add('active');
  }
  
  function nextSlide() {
    currentSlide = (currentSlide + 1) % slides.length;
    showSlide(currentSlide);
  }
  
  function prevSlide() {
    currentSlide = (currentSlide - 1 + slides.length) % slides.length;
    showSlide(currentSlide);
  }
  
  // Set up event listeners
  prevButton.addEventListener('click', prevSlide);
  nextButton.addEventListener('click', nextSlide);
  
  // Auto-advance slides every 5 seconds
  setInterval(nextSlide, 5000);
});

// Handle contact form submission
const contactForm = document.getElementById('contactForm');
contactForm.addEventListener('submit', function(e) {
  e.preventDefault();
  alert('Thank you! Your message has been sent. We\'ll get back to you soon.');
  this.reset();
});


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

  slides[slideIndex - 1].style.display = "block";

  autoType();
}

showSlides();
function toggleDropdown() {
  const dropdownMenu = document.getElementById("dropdownMenu");
  dropdownMenu.style.display =
    dropdownMenu.style.display === "block" ? "none" : "block";
}





