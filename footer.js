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

function loadSocialBar() {
  var socialContainer = document.getElementById("social-bar");
  if (!socialContainer) return;

  socialContainer.innerHTML =
    '<a href="https://web.facebook.com/upnm2u/?_rdc=1&_rdr#" class="fb" aria-label="Facebook"><span>Facebook</span><img src="images/fb.png"></a>' +
    '<a href="https://www.instagram.com/upnmofficial/" class="ig" aria-label="Instagram"><span>Instagram</span><img src="images/ig.png"></a>' +
    '<a href="https://wa.me/60109252904" class="wa" aria-label="WhatsApp"><span>WhatsApp</span><img src="images/ws.png"></a>' +
    '<a href="https://www.tiktok.com/@upnmofficial?lang=en" class="tt" aria-label="TikTok"><span>TikTok</span><img src="images/tt.png"></a>' +
    '<a href="https://t.me/nrnrisaa" class="tg" aria-label="Telegram"><span>Telegram</span><img src="images/tele.png"></a>';
}

function initFooterAndLinks() {
  loadFooter();
  loadSocialBar();

  document.querySelectorAll('a[href^="http"]').forEach(function(link) {
    link.target = "_blank";
  });
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initFooterAndLinks);
} else {
  initFooterAndLinks();
}