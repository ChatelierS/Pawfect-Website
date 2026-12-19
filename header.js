

function loadHeader() {
  var headerContainer = document.getElementById("top-header");
  if (!headerContainer) return;

  var page = window.location.pathname.split("/").pop() || "index.html";

  headerContainer.innerHTML =
    '<div class="logo">' +
      '<a href="index.html"><img src="images/header.png" alt="Pawfect Pet Supplies Logo" class="logo-img"></a>' +
    '</div>' +
    '<nav class="nav-menu">' +
      '<ul>' +
        '<li><a href="index.html"' + (page === "index.html" ? ' class="active"' : '') + '>Home</a></li>' +
        '<li><a href="about.html"' + (page === "about.html" ? ' class="active"' : '') + '>About Us</a></li>' +
        '<li><a href="products.html"' + (page === "products.html" ? ' class="active"' : '') + '>Products & Services</a></li>' +
        '<li><a href="contact.html"' + (page === "contact.html" ? ' class="active"' : '') + '>Contact Us</a></li>' +
      '</ul>' +
    '</nav>' +
    '<div id="header-actions" class="header-actions"></div>';

  loadHeaderAuth();
}

function loadHeaderAuth() {
  var container = document.getElementById("header-actions");
  if (!container) return;

  if (!document.getElementById("authModal")) {
    var modalDiv = document.createElement("div");
    modalDiv.id = "authModal";
    modalDiv.className = "auth-modal-overlay";
    modalDiv.innerHTML =
      '<div class="auth-modal-box">' +
        '<button class="auth-close-btn" onclick="closeAuthModal()">&times;</button>' +
        '<div class="auth-tabs">' +
          '<button type="button" id="tabLoginBtn" class="auth-tab-btn active" onclick="switchAuthTab(\'login\')">Login</button>' +
          '<button type="button" id="tabRegisterBtn" class="auth-tab-btn" onclick="switchAuthTab(\'register\')">Register</button>' +
        '</div>' +
        '<form id="popupLoginForm" action="login.php" method="POST">' +
          '<div class="form-group"><label>Email</label><input type="email" name="email" required></div>' +
          '<div class="form-group"><label>Password</label><input type="password" name="password" required></div>' +
          '<button type="submit" class="submit-btn" style="width:100%;">Login</button>' +
        '</form>' +
        '<form id="popupRegisterForm" action="register.php" method="POST" style="display:none;">' +
          '<div class="form-group"><label>Full Name</label><input type="text" name="full_name" required></div>' +
          '<div class="form-group"><label>Email</label><input type="email" name="email" required></div>' +
          '<div class="form-group"><label>Password (min 6 chars)</label><input type="password" name="password" required></div>' +
          '<div class="form-group"><label>Confirm Password</label><input type="password" name="confirm_password" required></div>' +
          '<button type="submit" class="submit-btn" style="width:100%;">Register</button>' +
        '</form>' +
      '</div>';
    document.body.appendChild(modalDiv);
  }

  fetch("session_status.php")
    .then(function(res) { return res.json(); })
    .then(function(user) {
      if (user.logged_in) {
        var orderTarget = user.role === "admin" ? "manage_bookings.php" : "my_bookings.php";
        container.innerHTML =
          '<a href="' + orderTarget + '" class="header-btn">🛍️ Order</a>' +
          '<div class="header-btn" style="cursor:default;">' +
            '<span class="profile-avatar">👤</span>' +
            '<span>' + user.full_name + '</span>' +
            '<a href="logout.php" class="logout-link">Logout</a>' +
          '</div>';
      } else {
        container.innerHTML =
          '<button type="button" class="header-btn" onclick="openAuthModal(\'login\')">🛍️ Order</button>' +
          '<button type="button" class="header-btn" onclick="openAuthModal(\'login\')">' +
            '<span class="profile-avatar">👤</span>' +
            '<span>Login / Register</span>' +
          '</button>';
      }
    })
    .catch(function() {
      container.innerHTML =
        '<button type="button" class="header-btn" onclick="openAuthModal(\'login\')">🛍️ Order</button>' +
        '<button type="button" class="header-btn" onclick="openAuthModal(\'login\')">' +
          '<span class="profile-avatar">👤</span>' +
          '<span>Login / Register</span>' +
        '</button>';
    });
}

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

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", loadHeader);
} else {
  loadHeader();
}