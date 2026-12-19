/* =========================================================
   QS Printers - Products Page Script
   Products are loaded from the Laravel API: GET /api/products
   ========================================================= */

const API_BASE = window.QS_API_BASE || "";

// ---------- 1. PRODUCT DATA (filled from the API) ----------
let products = [];

// ---------- 2. STATE (current filter values) ----------
let activeCategory = "All";
let searchText = "";
let sortMode = "featured";

// ---------- 3. ELEMENT REFERENCES ----------
const grid = document.getElementById("productGrid");
const noProducts = document.getElementById("noProducts");
const resultCount = document.getElementById("resultCount");
const searchInput = document.getElementById("searchInput");
const sortSelect = document.getElementById("sortSelect");
const categoryButtons = document.querySelectorAll("#categoryFilters button");
const clearBtn = document.getElementById("clearFilters");
const navbar = document.getElementById("mainNavbar");
const backToTop = document.getElementById("backToTop");

// Simple grey placeholder used if an image file is missing
const fallbackImage =
  "data:image/svg+xml;utf8," +
  encodeURIComponent(
    "<svg xmlns='http://www.w3.org/2000/svg' width='600' height='420'>" +
    "<rect width='100%' height='100%' fill='#17283e'/>" +
    "<text x='50%' y='50%' fill='#edf3f8' font-size='26' font-family='Arial' " +
    "text-anchor='middle' dominant-baseline='middle'>QS Printers</text></svg>"
  );

// Category names on this page -> category names in the order form
const orderCategoryMap = { "Bags": "Paper Bags" };

// Stops text coming from the database from being treated as HTML
function esc(value) {
  const d = document.createElement("div");
  d.textContent = value == null ? "" : String(value);
  return d.innerHTML;
}

// Link to the order form with the product already selected
function resolveProductImage(image) {
  const value = String(image || '').trim();
  if (!value) return fallbackImage;
  if (/^(https?:|data:|blob:|\/)/i.test(value)) return value;
  return '/customer-assets/' + value.replace(/^\.\//, '');
}

function orderLink(product) {
  const params = new URLSearchParams({
    product: product.name,
    category: orderCategoryMap[product.category] || product.category
  });
  return "/custom-order?" + params.toString();
}

// ---------- 4. BUILD ONE PRODUCT CARD ----------
function createCard(product, index) {
  const col = document.createElement("div");
  col.className = "col-lg-3 col-md-6 col-12"; // 4 / 2 / 1 per row
  col.innerHTML = `
    <div class="card product-card">
      <div class="product-img-wrap">
        <img src="${esc(resolveProductImage(product.image))}" alt="${esc(product.name)}" loading="lazy">
      </div>
      <div class="card-body d-flex flex-column">
        <span class="badge badge-category align-self-start">${esc(product.category)}</span>
        <h5 class="card-title">${esc(product.name)}</h5>
        <p class="card-text">${esc(product.description)}</p>
        <div class="mt-auto d-grid gap-2">
          <button class="btn btn-outline-qs view-details" data-id="${product.id}">View Details</button>
          <a href="${esc(orderLink(product))}" class="btn btn-qs">Order Now</a>
        </div>
      </div>
    </div>`;

  // If image fails to load, show the placeholder
  col.querySelector("img").addEventListener("error", function () {
    this.src = fallbackImage;
  });
  return col;
}

// ---------- 5. FILTER + SEARCH + SORT, THEN SHOW ----------
function renderProducts() {
  const term = searchText.trim().toLowerCase();

  // a) filter by category AND search text
  let list = products.filter(function (p) {
    const matchCategory = activeCategory === "All" || p.category === activeCategory;
    const matchSearch =
      p.name.toLowerCase().includes(term) ||
      p.category.toLowerCase().includes(term) ||
      p.description.toLowerCase().includes(term);
    return matchCategory && matchSearch;
  });

  // b) sort (copy first so the original order stays "Featured")
  list = list.slice();
  if (sortMode === "az") list.sort((a, b) => a.name.localeCompare(b.name));
  if (sortMode === "za") list.sort((a, b) => b.name.localeCompare(a.name));

  // c) draw cards
  grid.innerHTML = "";
  list.forEach((p, i) => grid.appendChild(createCard(p, i)));

  // d) count + empty message
  resultCount.textContent = "Showing " + list.length + (list.length === 1 ? " product" : " products");
  noProducts.classList.toggle("d-none", list.length !== 0);
}

// ---------- 6. EVENTS ----------
// Category buttons
categoryButtons.forEach(function (btn) {
  btn.addEventListener("click", function () {
    categoryButtons.forEach(b => b.classList.remove("active"));
    btn.classList.add("active");
    activeCategory = btn.dataset.category;
    renderProducts();
  });
});

// Search (runs on every keystroke)
searchInput.addEventListener("input", function () {
  searchText = searchInput.value;
  renderProducts();
});

// Sorting
sortSelect.addEventListener("change", function () {
  sortMode = sortSelect.value;
  renderProducts();
});

// Clear filters
clearBtn.addEventListener("click", function () {
  searchText = "";
  activeCategory = "All";
  sortMode = "featured";
  searchInput.value = "";
  sortSelect.value = "featured";
  categoryButtons.forEach(b => b.classList.toggle("active", b.dataset.category === "All"));
  renderProducts();
});

// ---------- 7. DETAILS MODAL ----------
const productModal = bootstrap.Modal.getOrCreateInstance(document.getElementById("productModal"));

// One listener on the grid handles every "View Details" button (event delegation)
grid.addEventListener("click", function (e) {
  const btn = e.target.closest(".view-details");
  if (!btn) return;

  const product = products.find(p => p.id === Number(btn.dataset.id));
  if (!product) return;

  document.getElementById("modalTitle").textContent = product.name;
  document.getElementById("modalCategory").textContent = product.category;
  document.getElementById("modalDescription").textContent = product.description;
  document.getElementById("modalSizes").textContent = product.sizes;
  document.getElementById("modalMaterial").textContent = product.material;
  document.getElementById("modalPrinting").textContent = product.printing;
  document.getElementById("modalMoq").textContent = product.moq;
  document.getElementById("modalInfo").textContent = product.info;

  const img = document.getElementById("modalImage");
  img.onerror = function () { img.src = fallbackImage; };
  img.src = resolveProductImage(product.image);
  img.alt = product.name;
  document.getElementById("modalQuoteBtn").href = orderLink(product);

  productModal.show();
});

// ---------- 8. NAVBAR SCROLL EFFECT + BACK TO TOP ----------
function handleScroll() {
  navbar.classList.toggle("scrolled", window.scrollY > 50);
  backToTop.classList.toggle("show", window.scrollY > 300);
}
window.addEventListener("scroll", handleScroll);
handleScroll();

backToTop.addEventListener("click", function () {
  window.scrollTo({ top: 0, behavior: "smooth" });
});

// ---------- 9. LOAD PRODUCTS FROM LARAVEL, THEN START ----------
async function loadProducts() {
  grid.innerHTML =
    '<div class="col-12 text-center py-5"><div class="spinner-border" role="status"></div>' +
    '<p class="mt-3 mb-0">Loading products...</p></div>';
  resultCount.textContent = "Loading...";

  try {
    const controller = new AbortController();
    const timeoutId = setTimeout(() => controller.abort(), 4000);
    let res;
    try {
      res = await fetch(API_BASE + "/api/products", { headers: { Accept: "application/json" }, signal: controller.signal });
    } finally {
      clearTimeout(timeoutId);
    }
    if (!res.ok) throw new Error("HTTP " + res.status);
    const json = await res.json();
    if (!Array.isArray(json.data)) throw new Error("Invalid products response");
    products = json.data;
    renderProducts();
  } catch (err) {
    console.error("Could not load products:", err);
    grid.innerHTML =
      '<div class="col-12"><div class="alert alert-danger text-center">' +
      "Could not load products. Please make sure the Laravel server is running and try again." +
      '<br><button class="btn btn-sm btn-outline-danger mt-3" id="retryLoad">Try again</button></div></div>';
    resultCount.textContent = "";
    document.getElementById("retryLoad").addEventListener("click", loadProducts);
  }
}

loadProducts();
