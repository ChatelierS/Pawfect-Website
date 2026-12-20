function loadProductsList() {
  var grid = document.getElementById("productGrid");
  if (!grid) return;

  fetch("get_products.php")
    .then(function(res) { return res.json(); })
    .then(function(items) {
      grid.innerHTML = "";

      items.forEach(function(item) {
        var card = document.createElement("div");
        card.className = "product-card item-" + item.category;
        card.onclick = function() {
          openModal(item.title, item.modalCategory, item.desc, item.price, item.img);
        };

        card.innerHTML =
          '<img src="' + item.img + '" alt="' + item.title + '">' +
          '<h3>' + item.title + '</h3>' +
          '<p class="brand">' + item.brand + '</p>' +
          '<p class="product-price">' + item.price + '</p>' +
          '<span class="click-hint">Click for details</span>';

        grid.appendChild(card);
      });

      var params = new URLSearchParams(window.location.search);
      var cat = params.get("cat");
      if (cat) {
        var filterSelect = document.getElementById("categoryFilter");
        if (filterSelect) filterSelect.value = cat;
        if (typeof filterProducts === "function") filterProducts(cat);
      }
    });
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", loadProductsList);
} else {
  loadProductsList();
}