// ===== GLOBAL VARIABLES =====
let currentSlide = 0;
let totalSlides = 0;
let slider = null;
let currentMessageSlide = 0;
let totalMessageSlides = 0;
let autoSlideInterval = null;

// ===== COUNTDOWN TIMER =====
function updateCountdown() {
  const targetDate = new Date('2026-01-06T19:30:00').getTime();
  const now = new Date().getTime();
  const distance = targetDate - now;

  if (distance < 0) {
    document.getElementById('days').textContent = '00';
    document.getElementById('hours').textContent = '00';
    document.getElementById('minutes').textContent = '00';
    document.getElementById('seconds').textContent = '00';
    return;
  }

  const days = Math.floor(distance / (1000 * 60 * 60 * 24));
  const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  const seconds = Math.floor((distance % (1000 * 60)) / 1000);

  document.getElementById('days').textContent = String(days).padStart(2, '0');
  document.getElementById('hours').textContent = String(hours).padStart(2, '0');
  document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
  document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
}

// Update countdown every second
setInterval(updateCountdown, 1000);
updateCountdown();

// ===== MAIN SLIDER FUNCTIONS =====
function initSlider() {
  slider = document.querySelector('.slider');
  if (!slider) {
    console.warn('Main slider not found');
    return;
  }
  
  const slides = document.querySelectorAll('.slide');
  totalSlides = slides.length;
  
  console.log('Main slider initialized with', totalSlides, 'slides');
  
  // Setup scroll tracking
  setupScrollTracking();
  
  // Setup keyboard navigation
  setupKeyboardNavigation();
  
  // Setup touch events for mobile
  setupTouchEvents();
  
  // Initialize slider position
  goToSlide(currentSlide, false);
}

function goToSlide(index, smooth = true) {
  if (!slider) return;
  
  if (index < 0) index = totalSlides - 1;
  if (index >= totalSlides) index = 0;
  
  currentSlide = index;
  
  if (smooth) {
    slider.scrollTo({
      left: window.innerWidth * currentSlide,
      behavior: 'smooth'
    });
  } else {
    slider.scrollLeft = window.innerWidth * currentSlide;
  }
  
  console.log('Main slide changed to:', currentSlide);
}

function setupScrollTracking() {
  if (!slider) return;
  
  slider.addEventListener('scroll', debounce(() => {
    const scrollLeft = slider.scrollLeft;
    const slideWidth = window.innerWidth;
    const newSlide = Math.round(scrollLeft / slideWidth);
    
    if (newSlide !== currentSlide) {
      currentSlide = newSlide;
      console.log('Main slide detected:', currentSlide);
    }
  }, 100));
}

function setupKeyboardNavigation() {
  document.addEventListener('keydown', (e) => {
    // Only navigate if not focused on form elements
    if (['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) {
      return;
    }
    
    switch(e.key) {
      case 'ArrowRight':
      case 'Right':
        e.preventDefault();
        nextSlide();
        break;
      case 'ArrowLeft':
      case 'Left':
        e.preventDefault();
        previousSlide();
        break;
      case ' ':
      case 'Spacebar':
        e.preventDefault();
        nextSlide();
        break;
    }
  });
}

function setupTouchEvents() {
  if (!slider) return;
  
  let touchStartX = 0;
  let touchStartY = 0;
  let touchEndX = 0;
  let touchEndY = 0;
  
  slider.addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].clientX;
    touchStartY = e.changedTouches[0].clientY;
  }, { passive: true });
  
  slider.addEventListener('touchend', (e) => {
    touchEndX = e.changedTouches[0].clientX;
    touchEndY = e.changedTouches[0].clientY;
    handleMainSwipe();
  }, { passive: true });
}

function handleMainSwipe() {
  const deltaX = touchEndX - touchStartX;
  const deltaY = touchEndY - touchStartY;
  
  // Only horizontal swipes if horizontal movement is dominant
  if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > 30) {
    if (deltaX < 0) nextSlide();    // Swipe left
    if (deltaX > 0) previousSlide(); // Swipe right
  }
}

// ===== MESSAGES SLIDER FUNCTIONS =====
function initMessagesSlider() {
  const slider = document.getElementById('messagesSlider');
  if (!slider) {
    console.warn('Messages slider not found');
    return;
  }
  
  const slides = document.querySelectorAll('.messages-slide');
  totalMessageSlides = slides.length;
  
  console.log('Messages slider initialized with', totalMessageSlides, 'slides');
  
  if (totalMessageSlides > 1) {
    // Setup touch events for messages slider
    setupMessagesSliderTouch();
    
    // Start auto slide if more than 1 slide
    startAutoSlide();
    
    // Setup keyboard navigation for messages slider
    setupMessagesKeyboardNav();
  }
  
  updateSliderDots();
}

function nextMessageSlide() {
  if (totalMessageSlides <= 1) return;
  
  currentMessageSlide = (currentMessageSlide + 1) % totalMessageSlides;
  updateMessagesSlider();
}

function prevMessageSlide() {
  if (totalMessageSlides <= 1) return;
  
  currentMessageSlide = (currentMessageSlide - 1 + totalMessageSlides) % totalMessageSlides;
  updateMessagesSlider();
}

function goToMessageSlide(index) {
  if (index < 0 || index >= totalMessageSlides) return;
  
  currentMessageSlide = index;
  updateMessagesSlider();
  stopAutoSlide();
  setTimeout(startAutoSlide, 3000);
}

function updateMessagesSlider() {
  const wrapper = document.getElementById('messagesSliderWrapper');
  if (!wrapper) return;
  
  const slideWidth = 100; // Percentage
  wrapper.style.transform = `translateX(-${currentMessageSlide * slideWidth}%)`;
  
  updateSliderDots();
  
  // Announce slide change for screen readers
  announceSlideChange();
}

function updateSliderDots() {
  const dots = document.querySelectorAll('.messages-slider-dot');
  dots.forEach((dot, index) => {
    if (index === currentMessageSlide) {
      dot.classList.add('active');
      dot.setAttribute('aria-current', 'true');
    } else {
      dot.classList.remove('active');
      dot.removeAttribute('aria-current');
    }
  });
}

function announceSlideChange() {
  const announcement = document.getElementById('slideAnnouncement') || createSlideAnnouncement();
  announcement.textContent = `Slide ${currentMessageSlide + 1} dari ${totalMessageSlides}`;
  announcement.focus();
}

function createSlideAnnouncement() {
  const announcement = document.createElement('div');
  announcement.id = 'slideAnnouncement';
  announcement.setAttribute('aria-live', 'polite');
  announcement.setAttribute('aria-atomic', 'true');
  announcement.style.cssText = `
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
  `;
  document.body.appendChild(announcement);
  return announcement;
}

function setupMessagesSliderTouch() {
  const slider = document.getElementById('messagesSlider');
  if (!slider) return;
  
  let startX = 0;
  let endX = 0;
  const threshold = 50;
  
  slider.addEventListener('touchstart', (e) => {
    startX = e.touches[0].clientX;
    stopAutoSlide();
  }, { passive: true });
  
  slider.addEventListener('touchend', (e) => {
    endX = e.changedTouches[0].clientX;
    handleMessagesSwipe();
    setTimeout(startAutoSlide, 3000);
  }, { passive: true });
}

function handleMessagesSwipe() {
  const deltaX = endX - startX;
  
  if (Math.abs(deltaX) < 30) return;
  
  if (deltaX < 0) {
    nextMessageSlide(); // Swipe left
  } else {
    prevMessageSlide(); // Swipe right
  }
}

function setupMessagesKeyboardNav() {
  const slider = document.getElementById('messagesSlider');
  if (!slider) return;
  
  slider.addEventListener('keydown', (e) => {
    if (e.target.closest('.message-card')) return;
    
    switch(e.key) {
      case 'ArrowRight':
        e.preventDefault();
        nextMessageSlide();
        break;
      case 'ArrowLeft':
        e.preventDefault();
        prevMessageSlide();
        break;
    }
  });
}

function startAutoSlide() {
  if (totalMessageSlides <= 1 || autoSlideInterval) return;
  
  autoSlideInterval = setInterval(() => {
    nextMessageSlide();
  }, 5000);
}

function stopAutoSlide() {
  if (autoSlideInterval) {
    clearInterval(autoSlideInterval);
    autoSlideInterval = null;
  }
}

// ===== FORM HANDLING =====
function setupForm() {
  const confirmationForm = document.getElementById('confirmationForm');
  if (!confirmationForm) return;
  
  // Form validation
  const namaInput = confirmationForm.querySelector('input[name="nama"]');
  const kehadiranSelect = confirmationForm.querySelector('select[name="kehadiran"]');
  const pesanTextarea = confirmationForm.querySelector('textarea[name="pesan"]');
  const submitBtn = document.getElementById('submitBtn');
  
  // Character counter for message
  if (pesanTextarea) {
    const charCountDiv = document.createElement('div');
    charCountDiv.className = 'char-count';
    charCountDiv.style.cssText = `
      text-align: right;
      font-size: 12px;
      color: var(--gray-300);
      margin-top: 5px;
      margin-bottom: 10px;
    `;
    pesanTextarea.parentNode.insertBefore(charCountDiv, pesanTextarea.nextSibling);
    
    pesanTextarea.addEventListener('input', function() {
      const maxLength = 500;
      const currentLength = this.value.length;
      const remaining = maxLength - currentLength;
      
      charCountDiv.textContent = `${currentLength}/${maxLength} karakter`;
      charCountDiv.style.color = remaining < 50 ? 'var(--warning)' : 'var(--gray-300)';
      
      if (currentLength > maxLength) {
        this.value = this.value.substring(0, maxLength);
        charCountDiv.textContent = `${maxLength}/${maxLength} karakter`;
        charCountDiv.style.color = 'var(--danger)';
      }
    });
    
    // Trigger initial count
    pesanTextarea.dispatchEvent(new Event('input'));
  }
  
  // Name input validation
  if (namaInput) {
    namaInput.addEventListener('input', function() {
      // Allow letters, spaces, dots, commas, hyphens, and apostrophes
      this.value = this.value.replace(/[^a-zA-Z\s.,'\-]/g, '');
    });
  }
  
  // Form submission
  confirmationForm.addEventListener('submit', function(e) {
    if (!submitBtn) return;
    
    // Basic validation
    if (!namaInput.value.trim()) {
      e.preventDefault();
      showNotification('Mohon isi nama lengkap', 'error');
      namaInput.focus();
      return;
    }
    
    if (!kehadiranSelect.value) {
      e.preventDefault();
      showNotification('Mohon pilih kehadiran', 'error');
      kehadiranSelect.focus();
      return;
    }
    
    // Disable button to prevent double submission
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
    
    // Add loading class
    submitBtn.classList.add('loading');
    
    // Re-enable after 10 seconds (in case of error)
    setTimeout(() => {
      if (submitBtn.disabled) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Kirim Konfirmasi';
        submitBtn.classList.remove('loading');
        showNotification('Gagal mengirim. Silakan coba lagi.', 'error');
      }
    }, 10000);
  });
}

// ===== NOTIFICATION SYSTEM =====
function showNotification(message, type = 'success') {
  // Remove existing notifications
  const existingNotif = document.querySelector('.notification');
  if (existingNotif) existingNotif.remove();
  
  // Create notification element
  const notification = document.createElement('div');
  notification.className = `notification notification-${type}`;
  notification.setAttribute('role', 'alert');
  notification.setAttribute('aria-live', 'assertive');
  
  const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
  notification.innerHTML = `
    <i class="fas ${icon}"></i>
    <span>${message}</span>
    <button class="notification-close" aria-label="Tutup notifikasi">
      <i class="fas fa-times"></i>
    </button>
  `;
  
  // Add styles
  notification.style.cssText = `
    position: fixed;
    top: 20px;
    right: 20px;
    background: ${type === 'success' ? 'rgba(16, 185, 129, 0.95)' : 'rgba(239, 68, 68, 0.95)'};
    color: white;
    padding: 16px 24px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 12px;
    z-index: 10000;
    font-weight: 600;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    animation: slideInRight 0.4s ease;
    backdrop-filter: blur(10px);
    border: 1px solid ${type === 'success' ? 'rgba(16, 185, 129, 0.3)' : 'rgba(239, 68, 68, 0.3)'};
    max-width: 400px;
  `;
  
  // Close button style
  const closeBtn = notification.querySelector('.notification-close');
  closeBtn.style.cssText = `
    background: transparent;
    border: none;
    color: inherit;
    cursor: pointer;
    padding: 4px;
    margin-left: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0.8;
    transition: opacity 0.2s;
  `;
  
  closeBtn.addEventListener('click', () => {
    notification.style.animation = 'slideOutRight 0.4s ease';
    setTimeout(() => notification.remove(), 400);
  });
  
  document.body.appendChild(notification);
  
  // Auto remove after 5 seconds
  setTimeout(() => {
    if (notification.parentNode) {
      notification.style.animation = 'slideOutRight 0.4s ease';
      setTimeout(() => notification.remove(), 400);
    }
  }, 5000);
}

// Add notification animations
const style = document.createElement('style');
style.textContent = `
  @keyframes slideInRight {
    from {
      transform: translateX(400px);
      opacity: 0;
    }
    to {
      transform: translateX(0);
      opacity: 1;
    }
  }
  
  @keyframes slideOutRight {
    from {
      transform: translateX(0);
      opacity: 1;
    }
    to {
      transform: translateX(400px);
      opacity: 0;
    }
  }
  
  .loading {
    position: relative;
    overflow: hidden;
  }
  
  .loading::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    animation: loading 1.5s infinite;
  }
  
  @keyframes loading {
    100% {
      left: 100%;
    }
  }
`;
document.head.appendChild(style);

// ===== REFRESH MESSAGES =====
window.refreshMessages = function() {
  const refreshBtn = document.getElementById('refreshBtn');
  if (!refreshBtn) return;
  
  const originalHTML = refreshBtn.innerHTML;
  
  // Show loading state
  refreshBtn.disabled = true;
  refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Memuat...</span>';
  
  // Stop auto slide
  stopAutoSlide();
  
  // Simulate loading delay
  setTimeout(() => {
    window.location.reload();
  }, 800);
};

// ===== UTILITY FUNCTIONS =====
function debounce(func, wait) {
  let timeout;
  return function executedFunction(...args) {
    const later = () => {
      clearTimeout(timeout);
      func(...args);
    };
    clearTimeout(timeout);
    timeout = setTimeout(later, wait);
  };
}

function checkNotifications() {
  const urlParams = new URLSearchParams(window.location.search);
  const success = urlParams.get('success');
  const error = urlParams.get('error');
  
  if (success === '1') {
    showNotification('Terima kasih! Konfirmasi Anda telah berhasil dikirim.', 'success');
    
    setTimeout(() => {
      goToSlide(4, true); // Go to confirmation slide
      
      setTimeout(() => {
        const messagesContainer = document.querySelector('.messages-container');
        if (messagesContainer) {
          messagesContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      }, 500);
    }, 300);
  }
  
  if (error === '1') {
    showNotification('Maaf, terjadi kesalahan. Silakan coba lagi.', 'error');
  }
}

function adjustForMobile() {
  if (window.innerWidth <= 768) {
    // Adjust countdown for mobile
    const countdownItems = document.querySelectorAll('.countdown-item');
    countdownItems.forEach(item => {
      item.style.minWidth = '70px';
    });
    
    // Adjust message slider dots for mobile
    const dots = document.querySelectorAll('.messages-slider-dot');
    dots.forEach(dot => {
      dot.style.width = '8px';
      dot.style.height = '8px';
    });
  }
}

function setupEventListeners() {
  // Pause auto slide on hover
  const messagesSlider = document.getElementById('messagesSlider');
  if (messagesSlider && totalMessageSlides > 1) {
    messagesSlider.addEventListener('mouseenter', stopAutoSlide);
    messagesSlider.addEventListener('mouseleave', startAutoSlide);
    messagesSlider.addEventListener('focusin', stopAutoSlide);
    messagesSlider.addEventListener('focusout', startAutoSlide);
  }
  
  // Window resize handler
  let resizeTimeout;
  window.addEventListener('resize', () => {
    clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(() => {
      initSlider();
      initMessagesSlider();
      adjustForMobile();
    }, 250);
  });
  
  // Prevent form resubmission
  if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
  }
}

// ===== ANIMATION FUNCTIONS =====
function animateOnScroll() {
  const elements = document.querySelectorAll('.detail-item, .agenda li, .message-card');
  
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('animate-in');
        observer.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  });
  
  elements.forEach(el => observer.observe(el));
}

// ===== EXPORT FUNCTIONS TO WINDOW =====
window.nextSlide = function() {
  goToSlide(currentSlide + 1);
};

window.previousSlide = function() {
  goToSlide(currentSlide - 1);
};

window.nextMessageSlide = nextMessageSlide;
window.prevMessageSlide = prevMessageSlide;
window.goToMessageSlide = goToMessageSlide;

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
  console.log('Page loaded, initializing...');
  
  // Initialize main slider
  initSlider();
  
  // Initialize messages slider
  initMessagesSlider();
  
  // Initialize form handling
  setupForm();
  
  // Initialize countdown
  updateCountdown();
  
  // Check for success/error messages
  checkNotifications();
  
  // Initialize animations
  animateOnScroll();
  
  // Setup event listeners
  setupEventListeners();
  
  // Adjust for mobile
  adjustForMobile();
  
  console.log('Initialization complete');
});

// Also initialize on window load (backup)
window.addEventListener('load', function() {
  if (!slider) {
    initSlider();
  }
  
  if (totalMessageSlides === 0) {
    initMessagesSlider();
  }
  
  // Fix for iOS 100vh issue
  setTimeout(() => {
    const vh = window.innerHeight * 0.01;
    document.documentElement.style.setProperty('--vh', `${vh}px`);
  }, 100);
});

// ===== CONSOLE MESSAGE =====
console.log('%c🎉 Undangan Pisah Sambut Kapolres Metropolitan Jakarta Selatan', 'color: #d4af37; font-size: 16px; font-weight: bold;');
console.log('%cDeveloped with ❤️', 'color: #10b981; font-size: 12px;');
console.log('%cUntuk informasi lebih lanjut, hubungi panitia penyelenggara.', 'color: #f59e0b; font-size: 11px;');