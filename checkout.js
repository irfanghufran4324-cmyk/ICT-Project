const cart = JSON.parse(
    localStorage.getItem("athleraCartV2") || "[]"
);

const summary = document.getElementById("checkout-summary");
const form = document.getElementById("checkout-form");

if (cart.length === 0) {
    summary.innerHTML = "<p>Your cart is empty. Please add products first.</p>";
    form.style.display = "none";
} else {
    let total = 0;

    summary.innerHTML = cart.map(item => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;

        return `
            <p>
                ${item.name} × ${item.quantity}
                — PKR ${itemTotal.toLocaleString("en-PK")}
            </p>
        `;
    }).join("");

    summary.innerHTML += `
        <h3>Total: PKR ${total.toLocaleString("en-PK")}</h3>
    `;
}

form.addEventListener("submit", function (event) {
    event.preventDefault();

    if (cart.length === 0 || !form.reportValidity()) return;

    const total = cart.reduce(
        (sum, item) => sum + item.price * item.quantity,
        0
    );

    const order = {
        orderNumber: "ATH" + Date.now(),
        customer: {
            name: document.getElementById("customer-name").value.trim(),
            email: document.getElementById("customer-email").value.trim().toLowerCase(),
            phone: document.getElementById("customer-phone").value.trim(),
            city: document.getElementById("customer-city").value.trim(),
            address: document.getElementById("customer-address").value.trim()
        },
        items: cart,
        total: total,
        date: new Date().toLocaleDateString()
    };

    const allOrders = JSON.parse(
        localStorage.getItem("athleraOrders") || "[]"
    );

    allOrders.push(order);

    localStorage.setItem("athleraOrders", JSON.stringify(allOrders));
    localStorage.setItem("athleraLastOrder", JSON.stringify(order));
    localStorage.removeItem("athleraCartV2");

    window.location.href = "order-confirmation.html";
});