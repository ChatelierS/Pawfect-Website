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
  if (document.getElementById("modalActionBtn")) document.getElementById("modalActionBtn").style.display = "inline-block";
  if (document.getElementById("quickOrderForm")) document.getElementById("quickOrderForm").style.display = "none";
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

/** 
* Automatically injects the floating social bar into #social-bar 
*/ 

function openAuthModal(tab) {
  document.getElementById("authModal").classList.add("open");
  switchAuthTab(tab || "login");
}

function closeAuthModal() {
  document.getElementById("authModal").classList.remove("open");
}

function switchAuthTab(tab) {
  var isLogin = tab === "login";
  document.getElementById("popupLoginForm").style.display = isLogin ? "block" : "none";
  document.getElementById("popupRegisterForm").style.display = isLogin ? "none" : "block";
  document.getElementById("tabLoginBtn").classList.toggle("active", isLogin);
  document.getElementById("tabRegisterBtn").classList.toggle("active", !isLogin);
}

// Run all page loaders once when page loads
function initPage() {
  loadHeader();
  loadFooter();
  loadSocialBar();

  document.querySelectorAll('a[href^="http"]').forEach(function(link) {
    link.target = "_blank";
  });
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initPage);
} else {
  initPage();
}


  const params = new URLSearchParams(window.location.search);
  const status = params.get("status");
  const box = document.getElementById("booking-status");

  if (status === "success") {
    box.style.display = "block";
    box.style.background = "#d4edda";
    box.style.color = "#155724";
    box.innerText = "✅ Booking request submitted successfully to the database!";
  } else if (status === "error") {
    box.style.display = "block";
    box.style.background = "#f8d7da";
    box.style.color = "#721c24";
    box.innerText = "❌ Submission failed. Please try again.";
  }



  //Add this to script.js (and reset quickOrderForm inside openModal() so it starts hidden each time you open a product):
  function handleProductAction() {
  var category = document.getElementById("modalCategory").innerText || "";
  var title = document.getElementById("modalTitle").innerText || "";

  if (category.indexOf("Grooming") !== -1) {
    window.location.href = "contact.html";
    return;
  }

  fetch("session_status.php")
    .then(function(res) { return res.json(); })
    .then(function(user) {
      if (!user.logged_in) {
        closeModal();
        openAuthModal("login");
      } else {
        document.getElementById("orderProductName").value = title;
        document.getElementById("modalActionBtn").style.display = "none";
        document.getElementById("quickOrderForm").style.display = "block";
      }
    });
}