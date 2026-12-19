function loadSidebar() {
  var sidebarContainer = document.getElementById("far-left-tab");
  if (!sidebarContainer) return;

  var page = window.location.pathname.split("/").pop() || "index.html";

  sidebarContainer.innerHTML =
    '<button class="hamburger-btn" onclick="toggleSidebar()" aria-label="Toggle Navigation Menu">☰</button>' +
    '<div id="sidebar-drawer" class="sidebar-drawer">' +
      '<div class="category-block">' +
        '<h4 class="category-title">🛍️ Product Categories</h4>' +
        '<ul class="category-list">' +
          '<li><a href="products.html">All Products & Services</a></li>' +
          '<li><a href="products.html?cat=dog">🐶 Dog Supplies</a></li>' +
          '<li><a href="products.html?cat=cat">🐱 Cat Supplies</a></li>' +
          '<li><a href="products.html?cat=health">💊 Healthcare & Wellness</a></li>' +
          '<li><a href="products.html?cat=grooming">✂️ Grooming Packages</a></li>' +
        '</ul>' +
      '</div>' +
      '<div class="category-block">' +
        '<h4 class="category-title">❓ Quick Help</h4>' +
        '<ul class="category-list">' +
          '<li><a href="index.html"' + (page === "index.html" ? ' class="active"' : '') + '>🏠 Home Page</a></li>' +
          '<li><a href="about.html"' + (page === "about.html" ? ' class="active"' : '') + '>ℹ️ About Us</a></li>' +
          '<li><a href="contact.html"' + (page === "contact.html" ? ' class="active"' : '') + '>📞 Contact & Booking</a></li>' +
          '<li><a href="products.html#grooming-terms">📄 Grooming Terms & Policy</a></li>' +
          '<li><a href="petsmore_pricelist.pdf" download>📥 Download Price List (PDF)</a></li>' +
        '</ul>' +
      '</div>' +
    '</div>';
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", loadSidebar);
} else {
  loadSidebar();
}