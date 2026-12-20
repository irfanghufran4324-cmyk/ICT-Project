// ATHLÉRA - Catalogue Filters and Sorting

document.addEventListener("DOMContentLoaded", function () {
    const container =
        document.getElementById("productGrid") ||
        document.getElementById("featured-products");

    if (!container || !document.body.dataset.category) return;

    const searchInput =
        document.getElementById("productSearch") ||
        document.getElementById("product-search-input");

    const controls = document.createElement("div");
    controls.className = "catalogue-controls";

    controls.innerHTML = `
        <select id="price-filter">
            <option value="all">All Prices</option>
            <option value="0-3000">Under PKR 3,000</option>
            <option value="3000-6000">PKR 3,000 - 6,000</option>
            <option value="6000-10000">PKR 6,000 - 10,000</option>
            <option value="10000-999999">Above PKR 10,000</option>
        </select>

        <select id="sort-products">
            <option value="default">Sort Products</option>
            <option value="low-high">Price: Low to High</option>
            <option value="high-low">Price: High to Low</option>
            <option value="az">Name: A to Z</option>
            <option value="za">Name: Z to A</option>
        </select>

        <button type="button" id="reset-filters">
            RESET FILTERS
        </button>
    `;

    container.parentElement.insertBefore(controls, container);

    const priceFilter = document.getElementById("price-filter");
    const sortFilter = document.getElementById("sort-products");
    const resetButton = document.getElementById("reset-filters");

    function applyCatalogueControls() {
        const category = document.body.dataset.category;
        const search = searchInput ? searchInput.value.trim().toLowerCase() : "";
        const priceRange = priceFilter.value;
        const sortValue = sortFilter.value;

        let result = products.filter(product =>
            product.category === category
        );

        if (search) {
            result = result.filter(product =>
                product.name.toLowerCase().includes(search) ||
                product.description.toLowerCase().includes(search)
            );
        }

        if (priceRange !== "all") {
            const [min, max] = priceRange.split("-").map(Number);

            result = result.filter(product =>
                product.price >= min && product.price <= max
            );
        }

        if (sortValue === "low-high") {
            result.sort((a, b) => a.price - b.price);
        } else if (sortValue === "high-low") {
            result.sort((a, b) => b.price - a.price);
        } else if (sortValue === "az") {
            result.sort((a, b) => a.name.localeCompare(b.name));
        } else if (sortValue === "za") {
            result.sort((a, b) => b.name.localeCompare(a.name));
        }

        container.innerHTML = result.length
            ? result.map(createProductCard).join("")
            : `<p class="catalogue-empty">No products match your filters.</p>`;
    }

    priceFilter.addEventListener("change", applyCatalogueControls);
    sortFilter.addEventListener("change", applyCatalogueControls);

    if (searchInput) {
        searchInput.addEventListener("input", applyCatalogueControls);
    }

    resetButton.addEventListener("click", function () {
        priceFilter.value = "all";
        sortFilter.value = "default";

        if (searchInput) searchInput.value = "";

        applyCatalogueControls();
    });

    applyCatalogueControls();
});