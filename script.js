/**
 * Toggles the far-left category drawer open and closed.
 */
function toggleSidebar() {
  var drawer = document.getElementById("sidebar-drawer");
  var tab = document.querySelector(".far-left-tab");
  if (!drawer) return;

  drawer.classList.toggle("active");
  if (tab) {
    tab.classList.toggle("expanded");
  }
}

/**
 * Automatically injects the site footer into #site-footer on page load
 */
function loadFooter() {
  var footerContainer = document.getElementById("site-footer");
  if (!footerContainer) return;

  footerContainer.innerHTML =
    '<div class="footer-container">' +
      '<div class="footer-col">' +
        '<h4>Pawfect Pet Supplies</h4>' +
        '<p>Dedicated to delivering top-tier pet nutrition, wellness care, and grooming services across Malaysia since 2026.</p>' +
      '</div>' +
      '<div class="footer-col">' +
        '<h4>Quick Links</h4>' +
        '<ul>' +
          '<li><a href="index.html">Home</a></li>' +
          '<li><a href="about.html">About Us</a></li>' +
          '<li><a href="products.html">Products & Services</a></li>' +
          '<li><a href="contact.html">Contact Us</a></li>' +
        '</ul>' +
      '</div>' +
      '<div class="footer-col">' +
        '<h4>Contact Info</h4>' +
        '<p>📍 No. 12, Jalan Pet Care, 43000 Kajang, Selangor</p>' +
        '<p>📞 +60 3-8921 5566</p>' +
        '<p>✉️ support@pawfectpets.com.my</p>' +
      '</div>' +
      '<div class="footer-col">' +
        '<h4>Reference Link</h4>' +
        '<a href="https://petsmore.com.my/" target="_blank" class="external-link">Petsmore Malaysia Official Site ↗</a>' +
      '</div>' +
    '</div>' +
    '<div class="footer-bottom">' +
      '<p>&copy; 2026 Pawfect Pet Supplies. National Defence University of Malaysia — Web Programming Assignment 1.</p>' +
    '</div>';
}

// Run immediately or after DOM content loads
if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", loadFooter);
} else {
  loadFooter();
}

/**
 * Opens product detail modal popup
 */
function openModal(title, category, description, price, imgSrc) {
  var modalTitle = document.getElementById('modalTitle');
  if (modalTitle) {
    document.getElementById('modalTitle').innerText = title;
    document.getElementById('modalCategory').innerText = category;
    document.getElementById('modalDesc').innerText = description;
    document.getElementById('modalPrice').innerText = price;
    document.getElementById('modalImg').src = imgSrc;
    document.getElementById('productModal').style.display = 'flex';
  }
}

/**
 * Closes product detail modal popup
 */
function closeModal() {
  var modal = document.getElementById('productModal');
  if (modal) {
    modal.style.display = 'none';
  }
}

/**
 * Closes modal when clicking background outside box
 */
function closeModalOutside(event) {
  var modal = document.getElementById('productModal');
  if (event.target === modal) {
    modal.style.display = 'none';
  }
}

/**
 * Filters product cards on products.html
 */
function filterProducts(category) {
  var cards = document.querySelectorAll('.product-card');
  cards.forEach(function(card) {
    if (category === 'all') {
      card.style.display = 'block';
    } else {
      if (card.classList.contains('item-' + category)) {
        card.style.display = 'block';
      } else {
        card.style.display = 'none';
      }
    }
  });
}

// Automatically load the footer when the page finishes loading
document.addEventListener("DOMContentLoaded", loadFooter);