/*
(You can copy your remaining product cards from products.html
 into PRODUCTS_DATA using the same { category, title, brand, modalCategory, desc, price, img } format.)
*/

var PRODUCTS_DATA = [
  {
    category: "dog",
    title: "ACANA Adult Dog Recipe 2kg",
    brand: "Brand: ACANA",
    modalCategory: "Brand: ACANA (Dog Food)",
    desc: "60% quality animal ingredients including fresh free-run chicken & raw hake.",
    price: "RM 113.00",
    img: "images/acana adult dog.png"
  },
  {
    category: "dog",
    title: "ACANA Small Breed Adult Dog Recipe 2kg",
    brand: "Brand: ACANA",
    modalCategory: "Brand: ACANA (Dog Food)",
    desc: "Protein-rich small kibble crafted for small breed dogs (7-35lbs).",
    price: "RM 115.00",
    img: "images/acana small breed adult dog.png"
  },
  {
    category: "cat",
    title: "ACANA Grasslands Cat 1.8kg",
    brand: "Brand: ACANA",
    modalCategory: "Brand: ACANA (Cat Food)",
    desc: "75% animal ingredients including duck, free-run chicken, turkey, and eggs.",
    price: "RM 131.00",
    img: "images/acana grassland cat 1.8.png"
  },
  {
    category: "health",
    title: "OMEGAPETS Multivitamin Nutritional Paste 60ml",
    brand: "Brand: OMEGAPET",
    modalCategory: "Brand: OMEGAPET (Healthcare)",
    desc: "Nutritional paste packed with essential vitamins and prebiotics for cats and dogs.",
    price: "RM 42.00",
    img: "images/omegapet multivitamin.png"
  },
  {
    category: "grooming",
    title: "Basic Oatmeal Bath & Brush",
    brand: "Service Package",
    modalCategory: "Category: Grooming Service",
    desc: "Tear-free botanical shampoo bath, blow-dry, ear cleaning & coat comb-out.",
    price: "RM 38.00",
    img: "images/dog grooming.jpeg"
  },
  {
    category: "grooming",
    title: "Full Spa & Styling Session",
    brand: "Service Package",
    modalCategory: "Category: Grooming Service",
    desc: "90-minute full treatment: medicated bath, sanitary trim, nail clipping & styling.",
    price: "RM 65.00",
    img: "images/cat grooming.jpeg"
  }
];

function loadProductsList() {
  var grid = document.getElementById("productGrid");
  if (!grid) return;

  grid.innerHTML = "";

  PRODUCTS_DATA.forEach(function(item) {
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

  // Auto-filter if user clicked a category link from sidebar.js (e.g. products.html?cat=dog)
  var params = new URLSearchParams(window.location.search);
  var cat = params.get("cat");
  if (cat) {
    var filterSelect = document.getElementById("categoryFilter");
    if (filterSelect) filterSelect.value = cat;
    if (typeof filterProducts === "function") filterProducts(cat);
  }
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", loadProductsList);
} else {
  loadProductsList();
}