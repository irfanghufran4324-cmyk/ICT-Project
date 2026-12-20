
/* ATHLÉRA - Product Details and Wishlist */

const wishlistKey = "athleraWishlist";

function getWishlist() {
    return JSON.parse(localStorage.getItem(wishlistKey) || "[]");
}

function saveWishlist(items) {
    localStorage.setItem(wishlistKey, JSON.stringify(items));
}

function formatPrice(price) {
    return "PKR " + Number(price).toLocaleString("en-PK");
}

function productImage(product) {
    return "../" + getImagePath(product, product.images[0]);
}

/* Add or remove wishlist products */

function toggleWishlist(productId) {
    let wishlist = getWishlist();

    if (wishlist.includes(Number(productId))) {
        wishlist = wishlist.filter(id => id !== Number(productId));
        alert("Removed from wishlist.");
    } else {
        wishlist.push(Number(productId));
        alert("Added to wishlist!");
    }

    saveWishlist(wishlist);
}

/* Individual product details */

function displayProductDetails() {
    const area = document.getElementById("product-detail");

    if (!area) return;

    const params = new URLSearchParams(window.location.search);
    const id = Number(params.get("id"));

    const product = products.find(item => Number(item.id) === id);

    if (!product) {
        area.innerHTML = "<h2>Product not found.</h2>";
        return;
    }

    const saved = getWishlist().includes(Number(product.id));

    area.innerHTML = `
        <div class="product-detail-layout">

            <div class="detail-image">
                <img
                    src="${productImage(product)}"
                    alt="${product.name}"
                >
            </div>

            <div class="detail-info">

                <p>${product.category}</p>

                <h1>${product.name}</h1>

                <p class="detail-price">
                    ${formatPrice(product.price)}
                </p>

                <p>${product.description}</p>

                <p>Availability: Available in catalogue</p>

                <button
                    class="feature-button"
                    id="detail-add-cart"
                >
                    ADD TO CART +
                </button>

                <button
                    class="feature-button wishlist-button"
                    id="detail-wishlist"
                >
                    ${saved ? "♥ SAVED" : "♡ ADD TO WISHLIST"}
                </button>

            </div>
        </div>
    `;

    document.getElementById("detail-add-cart")
        .addEventListener("click", function () {
            addToCart(product.id);
        });

    document.getElementById("detail-wishlist")
        .addEventListener("click", function () {
            toggleWishlist(product.id);
            displayProductDetails();
        });

    displayRelatedProducts(product);
}

/* Related products */

function displayRelatedProducts(currentProduct) {
    const area = document.getElementById("related-products");

    if (!area) return;

    const related = products
        .filter(item =>
            item.category === currentProduct.category &&
            item.id !== currentProduct.id
        )
        .slice(0, 3);

    area.className = "related-grid";

    area.innerHTML = related.map(item => `
        <article class="feature-card">

            <img
                src="${productImage(item)}"
                alt="${item.name}"
            >

            <h3>${item.name}</h3>

            <p>${formatPrice(item.price)}</p>

            <a href="product.html?id=${item.id}">
                VIEW DETAILS →
            </a>

        </article>
    `).join("");
}

/* Wishlist page */

function displayWishlist() {
    const area = document.getElementById("wishlist-products");

    if (!area) return;

    const savedIds = getWishlist();

    const savedProducts = products.filter(item =>
        savedIds.includes(Number(item.id))
    );

    if (savedProducts.length === 0) {
        area.innerHTML = `
            <div class="empty-wishlist">
                <h2>Your wishlist is empty.</h2>
                <p>Save your favourite products here.</p>
                <a href="../index.html">EXPLORE PRODUCTS</a>
            </div>
        `;
        return;
    }

    area.className = "wishlist-grid";

    area.innerHTML = savedProducts.map(item => `
        <article class="feature-card">

            <img
                src="${productImage(item)}"
                alt="${item.name}"
            >

            <h3>${item.name}</h3>

            <p>${formatPrice(item.price)}</p>

            <a href="product.html?id=${item.id}">
                VIEW DETAILS
            </a>

            <br><br>

            <button
                class="feature-button"
                onclick="addToCart(${item.id})"
            >
                ADD TO CART
            </button>

            <button
                class="feature-button wishlist-button"
                onclick="removeWishlistProduct(${item.id})"
            >
                REMOVE
            </button>

        </article>
    `).join("");
}

function removeWishlistProduct(id) {
    const updated = getWishlist().filter(
        item => item !== Number(id)
    );

    saveWishlist(updated);
    displayWishlist();
}

/* Start the correct page */

document.addEventListener("DOMContentLoaded", function () {
    displayProductDetails();
    displayWishlist();
});
