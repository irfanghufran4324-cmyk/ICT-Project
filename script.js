
// ==========================================
// ATHLÉRA - COMPLETE PRODUCT CATALOGUE
// ==========================================

const products = [

    // FOOTBALL

    {
        id: 1,
        name: "Football Jersey",
        category: "Football",
        images: [
            "football jeresy.jpeg",
            "manequin wearning football jeresey.jpeg"
        ],
        description: "Crafted from breathable, sweat-wicking performance fabric with subtle geometric embossing and #10 gold detailing. Engineered for lightweight comfort and sharp match-day style that holds up through intense play.",
        price: 3499
    },
    {
        id: 2,
        name: "Football Boots",
        category: "Football",
        images: [
            "football boots.jpeg",
            "manequin wearning football shoes.jpeg"
        ],
        description: "Built with a textured synthetic-leather upper for precision ball control and a responsive firm-ground stud plate. Delivers explosive acceleration, lockdown stability, and superior traction on natural grass pitches.",
        price: 8499
    },
    {
        id: 3,
        name: "Goalkeeper Gloves",
        category: "Football",
        images: [
            "football goal keeper gloves.jpeg",
            "manequin wearing goal keeper gloves.jpeg"
        ],
        description: "Equipped with high-density German-style latex palms and internal finger-save spines for confident shot stopping. Features an adjustable elastic wrist wrap for secure support and all-weather grip.",
        price: 3250
    },
    {
        id: 4,
        name: "Shin Guards",
        category: "Football",
        images: [
            "football shin guards.jpeg"
        ],
        description: "Molded from a lightweight carbon-textured shell paired with shock-absorbing EVA foam backing. Contours naturally to the leg for low-profile comfort without sacrificing high-impact protection.",
        price: 1499
    },
    {
        id: 5,
        name: "Football Training Kit",
        category: "Football",
        images: [
            "football kit.jpeg"
        ],
        description: "Tailored from ultra-light, quick-dry athletic mesh in matte black for unrestricted movement during drills. Durable flatlock stitching prevents chafing and keeps you cool through demanding training sessions.",
        price: 4200
    },
    {
        id: 6,
        name: "Full Football Outfit",
        category: "Football",
        images: [
            "manequin wearning full football outfit.jpeg"
        ],
        description: "Complete head-to-toe match kit bundle featuring the #10 black-and-gold jersey, shorts, goalkeeper gloves, shin guards, and boots. Coordinated for pro-level performance, full protection, and cohesive team style on the pitch.",
        price: 19500
    },

    // CRICKET

    {
        id: 7,
        name: "Cricket Ball",
        category: "Cricket",
        images: [
            "cricket ball.jpeg"
        ],
        description: "Made from alum-tanned four-piece red leather with a proud, hand-stitched linen seam. Maintains its shape, shine, and consistent bounce across extended innings on turf or matting.",
        price: 1250
    },
    {
        id: 8,
        name: "Batting Gloves",
        category: "Cricket",
        images: [
            "batting gloves.jpeg"
        ],
        description: "Supple sheepskin leather palms combined with high-density split-finger foam bars for maximum shock dispersion. Ventilated gussets keep hands dry while offering effortless flexibility on the bat handle.",
        price: 3800
    },
    {
        id: 9,
        name: "Cricket Pads",
        category: "Cricket",
        images: [
            "cricket pads.jpeg"
        ],
        description: "Lightweight cane-fronted leg guards reinforced with thick dual-density foam bolsters and a molded knee roll. Provides pro-level impact protection while staying light enough for quick running between the wickets.",
        price: 6500
    },
    {
        id: 10,
        name: "Cricket Helmet",
        category: "Cricket",
        images: [
            "cricket helmet.jpeg"
        ],
        description: "High-impact ABS outer shell fitted with a powder-coated steel grille and padded interior liner. Combines unobstructed peripheral vision with secure, comfortable protection against fast bowling.",
        price: 4990
    },
    {
        id: 11,
        name: "Cricket Accessories Bundle (Helmet & Pads)",
        category: "Cricket",
        images: [
            "manequin wearning cricket accessories.jpeg"
        ],
        description: "Essential protective combo pairing the steel-grille navy batting helmet with lightweight ribbed white leg pads. Built for dependable impact defense and unrestricted mobility at the crease.",
        price: 11490
    },
    {
        id: 12,
        name: "Cricket Jersey",
        category: "Cricket",
        images: [
            "cricket jeresy.jpeg",
            "manequin wearning cricket jeresy.jpeg"
        ],
        description: "Woven from ventilated, moisture-managing polyester featuring vibrant green and gold sublimated graphics. Fade-resistant colors and a tailored athletic cut keep you cool and sharp from first ball to last.",
        price: 2999
    },
    {
        id: 13,
        name: "Full Cricket Outfit",
        category: "Cricket",
        images: [
            "manequin wearning full cricket outfit.jpeg"
        ],
        description: "Complete match-ready cricket kit bundle including the green-and-gold jersey, navy steel-grille helmet, batting gloves, and leg pads. Delivers comprehensive head-to-toe protection and breathable comfort for serious innings.",
        price: 17500
    },

    // FORMULA 1

    {
        id: 14,
        name: "F1 Racing Shirt",
        category: "Formula 1",
        images: [
            "F1 jeresy.jpeg"
        ],
        description: "Cut from breathable micro-pique technical fabric with bold crimson racing panels and crisp F1 branding. Offers a tailored paddock-ready fit that stays cool, structured, and comfortable all day.",
        price: 3999
    },
    {
        id: 15,
        name: "F1 Team Cap",
        category: "Formula 1",
        images: [
            "F1 cap.jpeg",
            "manequin wearing F1 cap.jpeg"
        ],
        description: "Structured six-panel twill cap finished with high-definition 3D F1 embroidery and contrast red visor piping. Built with a curved brim and adjustable rear closure for durable, everyday motorsport style.",
        price: 1850
    },
    {
        id: 16,
        name: "Racing Jacket",
        category: "Formula 1",
        images: [
            "F1 jacket.jpeg",
            "manequin wearning F1 jacket.jpeg"
        ],
        description: "Crafted from wind-resistant shell fabric with zippered pockets, ribbed cuffs, and a structured stand-up collar. Bold red shoulder accents and authentic F1 detailing deliver sleek trackside warmth and durability.",
        price: 7500
    },
    {
        id: 17,
        name: "F1 Hoodie",
        category: "Formula 1",
        images: [
            "F1 hoodie.jpeg",
            "manequin wearning F1 hoodie.jpeg"
        ],
        description: "Made from heavyweight brushed cotton-fleece with a double-lined hood and vibrant red F1 chest crest. Ultra-soft interior warmth and reinforced seams make it an essential piece for cool race weekends.",
        price: 5499
    },
    {
        id: 18,
        name: "Racing Gloves",
        category: "Formula 1",
        images: [
            "F1 Racing Gloves.jpeg"
        ],
        description: "Engineered with abrasion-resistant synthetic leather, silicone palm grip zones, and padded knuckle guards. Ergonomic pre-curved fingers and secure velcro wrist straps offer tactile control and lasting comfort.",
        price: 4500
    },
    {
        id: 19,
        name: "F1 Merchandise",
        category: "Formula 1",
        images: [
            "F1 merchendies.jpeg"
        ],
        description: "Heavy-duty ceramic mug coated in a sleek matte-black glaze with kiln-fired red F1 livery graphics. Chip-resistant finish and an ergonomic handle bring bold motorsport energy to your daily coffee.",
        price: 1200
    },
    {
        id: 20,
        name: "Full F1 Outfit",
        category: "Formula 1",
        images: [
            "manequin wearning full F1 outfit.jpeg"
        ],
        description: "Complete trackside motorsport bundle combining the F1 team cap, zip racing jacket, technical polo shirt, and racing gloves. Designed for authentic paddock styling, layered warmth, and coordinated race-day presence.",
        price: 16999
    }

];


// ==========================================
// PRICE FORMAT
// ==========================================

function formatPrice(price) {
    return "PKR " + price.toLocaleString("en-PK");
}


// ==========================================
// IMAGE PATH
// ==========================================

function getImagePath(product, imageName) {

    const folder = product.category === "Formula 1"
        ? "f1"
        : product.category.toLowerCase();

    return `images/${folder}/${imageName}`;
}


// ==========================================
// PRODUCT CONTAINER
// Supports homepage and category pages
// ==========================================

const productContainer =
    document.getElementById("featured-products") ||
    document.getElementById("productGrid");


// ==========================================
// PRODUCT CARD
// ==========================================
function createProductCard(product) {

    const imagePath = getImagePath(product, product.images[0]);

    return `
        <div class="product-card">

            <div class="product-image">

                <span class="product-placeholder">ATHLÉRA</span>

                <img
                    id="product-image-${product.id}"
                    src="${imagePath}"
                    alt="${product.name}"
                    class="zoomable-product-image"
                    onerror="this.style.display='none'"
                >

                <div class="image-zoom-controls">
                    <button onclick="zoomProductImage(${product.id}, 0.2)">+</button>
                    <button onclick="zoomProductImage(${product.id}, -0.2)">−</button>
                    <button onclick="zoomProductImage(${product.id}, 0)">RESET</button>
                </div>

            </div>

            ${product.images.length > 1 ? `
                <div class="product-thumbnails">
                    ${product.images.map((image, index) => `
                        <button onclick="changeProductImage(${product.id}, ${index})">
                            ${index === 0 ? "PRODUCT VIEW" : "MANNEQUIN VIEW"}
                        </button>
                    `).join("")}
                </div>
            ` : ""}

            <div class="product-info">

                <p class="product-category">${product.category}</p>

                <h3>${product.name}</h3>

                <p class="product-description">${product.description}</p>

                <p class="product-price">${formatPrice(product.price)}</p>

                <div class="product-card-actions">

                    <a
                        href="features/product.html?id=${product.id}"
                        class="view-product-btn">
                        VIEW DETAILS
                    </a>

                    <button onclick="addToCart(${product.id})">
                        ADD TO CART +
                    </button>

                </div>

            </div>

        </div>
    `;
}


// ==========================================
// IMAGE ZOOM
// ==========================================

const productZoomLevels = {};

function zoomProductImage(productId, amount) {

    const image = document.getElementById(`product-image-${productId}`);

    if (!image) return;

    if (amount === 0) {
        productZoomLevels[productId] = 1;
    } else {
        const currentZoom = productZoomLevels[productId] || 1;

        productZoomLevels[productId] = Math.min(
            2.5,
            Math.max(1, currentZoom + amount)
        );
    }

    image.style.transform = `scale(${productZoomLevels[productId]})`;
}


// ==========================================
// CHANGE PRODUCT IMAGE
// ==========================================

function changeProductImage(productId, imageIndex) {

    const product = products.find(item => item.id === productId);

    if (!product || !product.images[imageIndex]) return;

    const image = document.getElementById(`product-image-${productId}`);

    if (!image) return;

    image.src = getImagePath(product, product.images[imageIndex]);
    image.style.display = "block";

    productZoomLevels[productId] = 1;
    image.style.transform = "scale(1)";
}


// ==========================================
// DISPLAY PRODUCTS
// ==========================================

function displayProducts() {

    if (!productContainer) return;

    const category = document.body.dataset.category;

    let displayedProducts;

    if (category) {

        // Show ALL products belonging to this category
        displayedProducts = products.filter(
            product => product.category === category
        );

    } else {

        // Homepage featured products
        displayedProducts = [
            products[0],
            products[7],
            products[13]
        ];
    }

    productContainer.innerHTML = displayedProducts.length
        ? displayedProducts.map(createProductCard).join("")
        : "<p>No products available.</p>";
}


// ==========================================
// SHOPPING CART
// ==========================================

let cart = [];

try {
    cart = JSON.parse(localStorage.getItem("athleraCartV2")) || [];
    if (!Array.isArray(cart)) cart = [];
} catch {
    cart = [];
}


// SAVE CART

function saveCart() {

    localStorage.setItem(
        "athleraCartV2",
        JSON.stringify(cart)
    );
}


// ADD TO CART

function addToCart(productId) {

    const product = products.find(item => item.id === productId);

    if (!product) return;

    const existingProduct = cart.find(item => item.id === productId);

    if (existingProduct) {
        existingProduct.quantity++;
    } else {
        cart.push({
            id: product.id,
            name: product.name,
            price: product.price,
            quantity: 1
        });
    }

    saveCart();
    updateCart();

    alert(product.name + " added to your cart!");
}


// INCREASE QUANTITY

function increaseQuantity(productId) {

    const item = cart.find(product => product.id === productId);

    if (!item) return;

    item.quantity++;

    saveCart();
    updateCart();
}


// DECREASE QUANTITY

function decreaseQuantity(productId) {

    const item = cart.find(product => product.id === productId);

    if (!item) return;

    if (item.quantity > 1) {
        item.quantity--;
    } else {
        cart = cart.filter(product => product.id !== productId);
    }

    saveCart();
    updateCart();
}


// REMOVE PRODUCT

function removeFromCart(productId) {

    cart = cart.filter(item => item.id !== productId);

    saveCart();
    updateCart();
}


// CLEAR CART

function clearCart() {

    if (cart.length === 0) return;

    if (!confirm("Are you sure you want to clear your cart?")) {
        return;
    }

    cart = [];

    saveCart();
    updateCart();
}



// ==========================================
// DISPLAY CART
// ==========================================

function displayCart() {

    const cartItems = document.getElementById("cart-items");
    const totalElement = document.getElementById("cart-total-price");

    if (!cartItems || !totalElement) return;

    cartItems.innerHTML = "";

    let subtotal = 0;

    if (cart.length === 0) {

        cartItems.innerHTML = `
            <div class="empty-cart">
                <h3>Your cart is currently empty.</h3>
                <p>Discover your next favourite piece from ATHLÉRA.</p>
            </div>
        `;

    } else {

        cart.forEach(item => {

            const itemTotal = item.price * item.quantity;

            subtotal += itemTotal;

            const product = products.find(
                product => product.id === item.id
            );

            const imagePath = product
                ? getImagePath(product, product.images[0])
                : "";

            cartItems.innerHTML += `

                <div class="cart-item">

                    <div class="cart-product-image">
                        <img
                            src="${imagePath}"
                            alt="${item.name}"
                            onerror="this.style.display='none'"
                        >
                    </div>

                    <div class="cart-product-details">

                        <p class="cart-product-category">
                            ${product ? product.category : ""}
                        </p>

                        <h3>${item.name}</h3>

                        <p class="cart-unit-price">
                            ${formatPrice(item.price)}
                        </p>

                        <div class="quantity-controls">

                            <button onclick="decreaseQuantity(${item.id})">
                                −
                            </button>

                            <span>${item.quantity}</span>

                            <button onclick="increaseQuantity(${item.id})">
                                +
                            </button>

                        </div>

                    </div>

                    <div class="cart-product-actions">

                        <p class="cart-item-total">
                            ${formatPrice(itemTotal)}
                        </p>

                        <button
                            class="remove-cart-btn"
                            onclick="removeFromCart(${item.id})">
                            REMOVE
                        </button>

                    </div>

                </div>

            `;
        });
    }

    totalElement.textContent = "Total: " + formatPrice(subtotal);
}


// ==========================================
// UPDATE CART COUNT
// ==========================================

function updateCartCount() {

    const count = cart.reduce(
        (total, item) => total + item.quantity,
        0
    );

    document.querySelectorAll(".cart-link").forEach(link => {

        const countElement = link.querySelector("#cart-count");

        if (countElement) {
            countElement.textContent = count;
        }

    });

}

// UPDATE CART

function updateCart() {

    displayCart();
    updateCartCount();
}




// ==========================================
// PRODUCT SEARCH
// ==========================================

// Support both search input IDs used in your HTML
const searchInput =
    document.getElementById("product-search-input") ||
    document.getElementById("productSearch");


// Find or create the search message
function getSearchMessage() {

    let message = document.getElementById("search-message");

    if (!message && searchInput) {

        message = document.createElement("p");
        message.id = "search-message";
        message.className = "search-message";

        const searchArea =
            searchInput.closest(".search-box") ||
            searchInput.parentElement;

        searchArea.insertAdjacentElement("afterend", message);
    }

    return message;
}


// Filter products
function filterProducts(shouldScroll = false) {

    if (!productContainer || !searchInput) return;

    const searchTerm = searchInput.value.trim().toLowerCase();

    const category = document.body.dataset.category;

    // First restrict products to the current category
    let availableProducts = category
        ? products.filter(product => product.category === category)
        : products;

    // If search is empty, show all available products
    if (searchTerm === "") {

        displayProducts();

        const message = getSearchMessage();

        if (message) {
            message.textContent = "";
        }

        return;
    }

    // Search only within available products
    const matchingProducts = availableProducts.filter(product => {

        return (
            product.name.toLowerCase().includes(searchTerm) ||
            product.category.toLowerCase().includes(searchTerm) ||
            product.description.toLowerCase().includes(searchTerm)
        );

    });

    productContainer.innerHTML = matchingProducts.length
        ? matchingProducts.map(createProductCard).join("")
        : `
            <div class="no-products-found">
                <h3>No products found.</h3>
                <p>Try another product name or keyword.</p>
            </div>
        `;

    const message = getSearchMessage();

    if (message) {
        message.textContent = matchingProducts.length
            ? `${matchingProducts.length} product(s) found.`
            : "No matching products. Try another search.";
    }

    if (shouldScroll) {

        const productsSection =
            document.getElementById("products") ||
            productContainer;

        productsSection.scrollIntoView({
            behavior: "smooth",
            block: "start"
        });
    }
}


// Button calls this function
function searchProducts() {
    filterProducts(true);
}


// Search while typing
if (searchInput) {

    searchInput.addEventListener("input", function () {
        filterProducts(false);
    });

    searchInput.addEventListener("keydown", function (event) {

        if (event.key === "Enter") {
            event.preventDefault();
            searchProducts();
        }

    });
}


// ==========================================
// SEARCH MESSAGE STYLING
// ==========================================

const searchStyles = document.createElement("style");

searchStyles.textContent = `

.search-message {
    color: #87384d;
    font-size: 13px;
    margin-top: 12px;
    text-align: center;
}

.no-products-found {
    width: 100%;
    padding: 50px 20px;
    text-align: center;
    color: #302126;
    grid-column: 1 / -1;
}

.no-products-found h3 {
    margin-bottom: 10px;
}

.no-products-found p {
    color: #827477;
    font-size: 14px;
}

`;

document.head.appendChild(searchStyles);


// ==========================================
// PRODUCT IMAGE ZOOM STYLING
// ==========================================

const zoomStyles = document.createElement("style");

zoomStyles.textContent = `

.product-image {
    position: relative;
    overflow: hidden;
}

.zoomable-product-image {
    transition: transform 0.3s ease;
    transform-origin: center center;
}

.image-zoom-controls {
    position: absolute;
    bottom: 12px;
    right: 12px;
    display: flex;
    gap: 6px;
    z-index: 5;
}

.image-zoom-controls button {
    background: #461b2b;
    color: white;
    border: none;
    border-radius: 20px;
    padding: 8px 12px;
    cursor: pointer;
    font-size: 13px;
    transition: background 0.2s ease;
}

.image-zoom-controls button:hover {
    background: #8b344a;
}

.product-thumbnails {
    display: flex;
    justify-content: center;
    gap: 8px;
    padding: 10px;
}

.product-thumbnails button {
    border: 1px solid #461b2b;
    border-radius: 20px;
    padding: 8px 14px;
    background: white;
    color: #461b2b;
    cursor: pointer;
}

.product-thumbnails button:hover {
    background: #461b2b;
    color: white;
}

`;

document.head.appendChild(zoomStyles);


// ==========================================
// START WEBSITE
// ==========================================

// Automatically show products when a page opens
displayProducts();

// Load cart and cart count
updateCart();
function closeCart() {
    const previousPage = document.referrer;

    if (
        previousPage &&
        new URL(previousPage).origin === window.location.origin &&
        new URL(previousPage).pathname !== window.location.pathname
    ) {
        window.location.href = previousPage;
    } else {
        window.location.href = "index.html";
    }
}
