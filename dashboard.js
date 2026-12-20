// ATHLÉRA CUSTOMER DASHBOARD

const currentUser = JSON.parse(
    sessionStorage.getItem("athleraCurrentUser") || "null"
);

if (!currentUser) {
    alert("Please log in to access your account.");
    window.location.href = "login.html";
} else {
    document.getElementById("welcome-message").textContent =
        "Welcome back, " + currentUser.name + ".";

    document.getElementById("profile-details").innerHTML = `
        <p><strong>Name:</strong> ${escapeHTML(currentUser.name)}</p>
        <p><strong>Email:</strong> ${escapeHTML(currentUser.email)}</p>
    `;

    const allOrders = JSON.parse(
        localStorage.getItem("athleraOrders") || "[]"
    );

    const userOrders = allOrders.filter(order =>
        order.customer.email.toLowerCase() ===
        currentUser.email.toLowerCase()
    );

    const history = document.getElementById("order-history");

    if (userOrders.length === 0) {
        history.innerHTML =
            '<p class="empty-orders">You have not placed any orders yet.</p>';
    } else {
        history.innerHTML = userOrders.slice().reverse().map(order => `
            <div class="order-entry">
                <p><strong>Order:</strong> ${escapeHTML(order.orderNumber)}</p>
                <p><strong>Date:</strong> ${escapeHTML(order.date)}</p>
                <p><strong>Total:</strong> PKR ${Number(order.total).toLocaleString("en-PK")}</p>
                <p><strong>Items:</strong> ${order.items.length}</p>
            </div>
        `).join("");
    }
}

function escapeHTML(value) {
    return String(value).replace(/[&<>"']/g, character => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"
    })[character]);
}

function logout() {
    sessionStorage.removeItem("athleraCurrentUser");
    window.location.href = "login.html";
}