// API ka base URL
const API_BASE = window.QS_API_BASE || "";
// 1. PRODUCTS DATA
let products = [];

// 2. FILTERS KI CURRENT VALUES
let activeCategory = "All";
let searchText = "";
let sortMode = "featured";

// 3. HTML ELEMENTS
const grid = document.getElementById("productGrid");
const noProducts = document.getElementById("noProducts");
const resultCount = document.getElementById("resultCount");

const searchInput = document.getElementById("searchInput");
const sortSelect = document.getElementById("sortSelect");

const categoryButtons = document.querySelectorAll("#categoryFilters button");
const clearBtn = document.getElementById("clearFilters");

const navbar = document.getElementById("mainNavbar");
const backToTop = document.getElementById("backToTop");

// 4. FALLBACK IMAGE
// Agar product ki image load na ho to ye image show hogi.
const fallbackImage =
    "data:image/svg+xml;utf8," +
    encodeURIComponent(
        "<svg xmlns='http://www.w3.org/2000/svg' width='600' height='420'>" +
        "<rect width='100%' height='100%' fill='#17283e'/>" +
        "<text x='50%' y='50%' fill='#edf3f8' font-size='26' font-family='Arial' " +
        "text-anchor='middle' dominant-baseline='middle'>QS Printers</text></svg>"
    );
// 5. CATEGORY MAPPING
// Products page aur Custom Order page par category names different ho sakte hain.

const orderCategoryMap = {
    "Bags": "Paper Bags"
};
// 6. TEXT SECURITY FUNCTION
function esc(value) {
    const div = document.createElement("div");
    if (value == null) {
        value = "";
    }
    div.textContent = String(value);
    return div.innerHTML;
}
// 7. PRODUCT IMAGE PATH
// Image ka correct path return karta hai.

function resolveProductImage(image) {

    const value = String(image || "").trim();
    if (value === "") {
        return fallbackImage;
    }
    if (/^(https?:|data:|blob:|\/)/i.test(value)) {
        return value;
    }
    return "/customer-assets/" + value.replace(/^\.\//, "");
}
// 8. CUSTOM ORDER LINK
function orderLink(product) {
    const params = new URLSearchParams({
        product: product.name,
        category: orderCategoryMap[product.category] || product.category
    });
    return "/custom-order?" + params.toString();
}
// 9. CREATE PRODUCT CARD
function createCard(product) {
    const col = document.createElement("div");

    col.className = "col-lg-3 col-md-6 col-12";
    col.innerHTML = `
        <div class="card product-card">
            <div class="product-img-wrap">
                <img
                    src="${esc(resolveProductImage(product.image))}"
                    alt="${esc(product.name)}"
                    loading="lazy"
                >
            </div>
            <div class="card-body d-flex flex-column">
                <span class="badge badge-category align-self-start">
                    ${esc(product.category)}
                </span>
                <h5 class="card-title">
                    ${esc(product.name)}
                </h5>
                <p class="card-text">
                    ${esc(product.description)}
                </p>
                <div class="mt-auto d-grid gap-2">
                    <button
                        class="btn btn-outline-qs view-details"
                        data-id="${esc(product.id)}"
                    >
                        View Details
                    </button>
                    <a
                        href="${esc(orderLink(product))}"
                        class="btn btn-qs"
                    >
                        Order Now
                    </a>
                </div>
            </div>
        </div>
    `;
    // Agar image load nahi hoti to fallback image show hogi.
    const productImage = col.querySelector("img");

    productImage.addEventListener("error", function () {
        this.src = fallbackImage;
    });
    return col;
}
// 10. DISPLAY PRODUCTS
// Category filter, search aur sorting apply karta hai.
function renderProducts() {

    const term = searchText.trim().toLowerCase();
    // Step 1: Category aur search ke according products filter karna.

    let filteredProducts = products.filter(function (product) {

        const name = String(product.name || "").toLowerCase();
        const category = String(product.category || "").toLowerCase();
        const description = String(product.description || "").toLowerCase();

        const matchCategory =
            activeCategory === "All" ||
            product.category === activeCategory;

        const matchSearch =
            name.includes(term) ||
            category.includes(term) ||
            description.includes(term);

        return matchCategory && matchSearch;
    });
    // Step 2: Sorting

    let sortedProducts = filteredProducts.slice();

    if (sortMode === "az") {

        sortedProducts.sort(function (a, b) {
            return String(a.name || "").localeCompare(String(b.name || ""));
        });

    } else if (sortMode === "za") {

        sortedProducts.sort(function (a, b) {
            return String(b.name || "").localeCompare(String(a.name || ""));
        });

    }
    // Step 3: Purane cards remove karna.
    grid.innerHTML = "";
    // Step 4: New product cards show karna.
    sortedProducts.forEach(function (product) {

        const card = createCard(product);

        grid.appendChild(card);

    });
    // Step 5: Total products show karna.
    const total = sortedProducts.length;
    if (total === 1) {
        resultCount.textContent = "Showing 1 product";
    } else {
        resultCount.textContent = "Showing " + total + " products";
    }
    // Step 6: Agar products nahi milte to message show karna.

    if (total === 0) {
        noProducts.classList.remove("d-none");
    } else {
        noProducts.classList.add("d-none");
    }
}
// 11. CATEGORY FILTER BUTTONS
categoryButtons.forEach(function (button) {

    button.addEventListener("click", function () {

        // Sab buttons se active class remove karna.
        categoryButtons.forEach(function (btn) {
            btn.classList.remove("active");
        });
        // Selected button ko active karna.
        button.classList.add("active");

        // Selected category save karna.
        activeCategory = button.dataset.category;

        // Products dobara display karna.
        renderProducts();
    });
});
// 12. SEARCH FUNCTION
searchInput.addEventListener("input", function () {

    searchText = searchInput.value;
    renderProducts();
});
// 13. SORTING FUNCTION
sortSelect.addEventListener("change", function () {

    sortMode = sortSelect.value;
    renderProducts();
});
// 14. CLEAR FILTERS BUTTON
clearBtn.addEventListener("click", function () {
    // Search clear karna.
    searchText = "";
    searchInput.value = "";
    // Category All karna.
    activeCategory = "All";

    // Sorting Featured par reset karna.
    sortMode = "featured";
    sortSelect.value = "featured";

    // All category button active karna.
    categoryButtons.forEach(function (button) {

        if (button.dataset.category === "All") {
            button.classList.add("active");
        } else {
            button.classList.remove("active");
        }
    });

    // Products dobara show karna.
    renderProducts();
});

// 15. PRODUCT DETAILS MODAL
const productModal = bootstrap.Modal.getOrCreateInstance(
    document.getElementById("productModal")
);

// Grid par ek click listener sab View Details buttons handle karta hai.
grid.addEventListener("click", function (event) {

    // Check karna ke click View Details button par hua hai.
    const button = event.target.closest(".view-details");

    if (!button) {
        return;
    }

    // Button se product ID lena.
    const productId = Number(button.dataset.id);

    // Products list mein selected product find karna.
    const product = products.find(function (item) {
        return item.id === productId;
    });
    if (!product) {
        return;
    }
    // Modal mein product ki information show karna.

    document.getElementById("modalTitle").textContent = product.name || "";
    document.getElementById("modalCategory").textContent = product.category || "";
    document.getElementById("modalDescription").textContent = product.description || "";

    document.getElementById("modalSizes").textContent = product.sizes || "";
    document.getElementById("modalMaterial").textContent = product.material || "";
    document.getElementById("modalPrinting").textContent = product.printing || "";

    document.getElementById("modalMoq").textContent = product.moq || "";
    document.getElementById("modalInfo").textContent = product.info || "";


    // Modal image set karna.

    const img = document.getElementById("modalImage");

    img.onerror = function () {
        img.src = fallbackImage;
    };

    img.src = resolveProductImage(product.image);
    img.alt = product.name || "";


    // Modal ka Order button selected product ke order page par bhejega.

    document.getElementById("modalQuoteBtn").href = orderLink(product);


    // Modal open karna.

    productModal.show();

});


// 16. NAVBAR SCROLL EFFECT

function handleScroll() {

    // Scroll 50px se zyada ho to navbar par scrolled class add hogi.

    if (window.scrollY > 50) {
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }


    // Scroll 300px se zyada ho to Back To Top button show hoga.

    if (window.scrollY > 300) {
        backToTop.classList.add("show");
    } else {
        backToTop.classList.remove("show");
    }

}

window.addEventListener("scroll", handleScroll);


// Page load hone par bhi scroll effect check karna.

handleScroll();


// 17. BACK TO TOP BUTTON

backToTop.addEventListener("click", function () {

    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });

});


// 18. LOAD PRODUCTS FROM LARAVEL API

async function loadProducts() {

    // API se data aane tak loading message show karna.

    grid.innerHTML = `
        <div class="col-12 text-center py-5">

            <div class="spinner-border" role="status"></div>

            <p class="mt-3 mb-0">Loading products...</p>

        </div>
    `;

    resultCount.textContent = "Loading...";


    try {

        // API request ke liye timeout set karna.

        const controller = new AbortController();

        const timeoutId = setTimeout(function () {
            controller.abort();
        }, 4000);


        let response;

        try {

            // Laravel API se products lena.

            response = await fetch(API_BASE + "/api/products", {
                headers: {
                    Accept: "application/json"
                },
                signal: controller.signal
            });

        } finally {

            clearTimeout(timeoutId);

        }


        // Check karna ke API response successful hai.

        if (!response.ok) {
            throw new Error("HTTP " + response.status);
        }


        // JSON response ko JavaScript data mein convert karna.
        const data = await response.json();

        // Check karna ke response mein products ki list hai.
        if (!Array.isArray(data.data)) {
            throw new Error("Invalid products response");
        }
        // Products ko variable mein save karna.
        products = data.data;

        // Products screen par show karna.

        renderProducts();

    } catch (error) {

        // Error console mein show karna.

        console.error("Could not load products:", error);


        // User ko error message show karna.

        grid.innerHTML = `
            <div class="col-12">

                <div class="alert alert-danger text-center">

                    Could not load products.
                    Please make sure the Laravel server is running and try again.

                    <br>

                    <button
                        class="btn btn-sm btn-outline-danger mt-3"
                        id="retryLoad"
                    >
                        Try again
                    </button>

                </div>

            </div>
        `;

        resultCount.textContent = "";


        // Try Again button par dobara API request karna.

        document.getElementById("retryLoad").addEventListener("click", function () {
            loadProducts();
        });

    }

}
// 19. PAGE LOAD HONE PAR PRODUCTS FETCH KARNA.

loadProducts();