
// ==========================================
// ATHLÉRA ACCOUNT SYSTEM - FIXED VERSION
// ==========================================

const form = document.getElementById("account-form");
const nameInput = document.getElementById("full-name");
const emailInput = document.getElementById("email");
const passwordInput = document.getElementById("password");

const title = document.getElementById("form-title");
const description = document.getElementById("form-description");

const submitButton = document.getElementById("submit-button");
const switchButton = document.getElementById("switch-button");
const logoutButton = document.getElementById("logout-button");
const message = document.getElementById("account-message");

let isLogin = false;
let isProcessing = false;


// GET SAVED ACCOUNTS

function getAccounts() {
    try {
        const saved = JSON.parse(
            localStorage.getItem("athleraDemoAccounts") || "[]"
        );

        return Array.isArray(saved) ? saved : [];
    } catch {
        throw new Error("Account data could not be read.");
    }
}


// SWITCH LOGIN / REGISTER

switchButton.addEventListener("click", function () {

    isLogin = !isLogin;

    nameInput.style.display = isLogin ? "none" : "block";
    nameInput.required = !isLogin;

    title.textContent = isLogin
        ? "WELCOME BACK."
        : "CREATE ACCOUNT.";

    description.textContent = isLogin
        ? "Login to your ATHLÉRA account."
        : "Join the ATHLÉRA community.";

    submitButton.textContent = isLogin ? "LOGIN" : "REGISTER";

    switchButton.textContent = isLogin
        ? "NEW HERE? CREATE ACCOUNT"
        : "ALREADY HAVE AN ACCOUNT? LOGIN";

    message.textContent = "";
});


// PASSWORD HASHING

async function hashPassword(password, salt) {

    const key = await crypto.subtle.importKey(
        "raw",
        new TextEncoder().encode(password),
        "PBKDF2",
        false,
        ["deriveBits"]
    );

    const result = await crypto.subtle.deriveBits(
        {
            name: "PBKDF2",
            salt: salt,
            iterations: 150000,
            hash: "SHA-256"
        },
        key,
        256
    );

    return Array.from(new Uint8Array(result));
}


// COMPARE PASSWORD HASHES

function compareHashes(first, second) {

    if (!Array.isArray(first) || !Array.isArray(second)) {
        return false;
    }

    if (first.length !== second.length) {
        return false;
    }

    return first.every((value, index) => value === second[index]);
}


// FORM SUBMISSION

form.addEventListener("submit", async function (event) {

    event.preventDefault();

    if (isProcessing) return;

    isProcessing = true;

    submitButton.disabled = true;
    submitButton.textContent = "PROCESSING...";
    submitButton.classList.add("processing");

    message.textContent = "";

    try {

        if (!crypto.subtle) {
            throw new Error("Please use http://localhost:8000");
        }

        const email = emailInput.value.trim().toLowerCase();
        const password = passwordInput.value;

        const accounts = getAccounts();


        // ==========================
        // LOGIN
        // ==========================

        if (isLogin) {

            const account = accounts.find(
                user =>
                    user.email &&
                    user.email.trim().toLowerCase() === email
            );

            if (!account) {
                throw new Error("No account found with this email.");
            }

            if (
                !account.password ||
                !Array.isArray(account.password.salt) ||
                !Array.isArray(account.password.hash)
            ) {
                throw new Error(
                    "This account has an incompatible password record. Please register a new account."
                );
            }

            const enteredHash = await hashPassword(
                password,
                new Uint8Array(account.password.salt)
            );

            const correct = compareHashes(
                enteredHash,
                account.password.hash
            );

            if (!correct) {
                throw new Error("Incorrect password. Please try again.");
            }

            sessionStorage.setItem(
                "athleraCurrentUser",
                JSON.stringify({
                    name: account.name,
                    email: account.email
                })
            );

            message.textContent = "Login successful!";

            window.location.href = "index.html";

            return;
        }


        // ==========================
        // REGISTRATION
        // ==========================

        else {

            const name = nameInput.value.trim();

            if (!name) {
                throw new Error("Please enter your full name.");
            }

            if (password.length < 8) {
                throw new Error("Password must contain at least 8 characters.");
            }

            const existingAccount = accounts.find(
                user =>
                    user.email &&
                    user.email.trim().toLowerCase() === email
            );

            if (existingAccount) {
                throw new Error("This email is already registered. Please login.");
            }

            const salt = crypto.getRandomValues(
                new Uint8Array(16)
            );

            const hash = await hashPassword(password, salt);

            accounts.push({
                name: name,
                email: email,
                password: {
                    salt: Array.from(salt),
                    hash: hash
                }
            });

            localStorage.setItem(
                "athleraDemoAccounts",
                JSON.stringify(accounts)
            );

            message.textContent =
                "Account created! You can now log in.";

            form.reset();

            isLogin = true;

            nameInput.style.display = "none";
            nameInput.required = false;

            title.textContent = "WELCOME BACK.";
            description.textContent =
                "Login to your ATHLÉRA account.";

            submitButton.textContent = "LOGIN";

            switchButton.textContent =
                "NEW HERE? CREATE ACCOUNT";
        }

    } catch (error) {

        message.textContent = error.message;

    } finally {

        isProcessing = false;

        submitButton.disabled = false;
        submitButton.classList.remove("processing");

        submitButton.textContent = isLogin
            ? "LOGIN"
            : "REGISTER";
    }
});


// LOGOUT

logoutButton.addEventListener("click", function () {

    sessionStorage.removeItem("athleraCurrentUser");

    message.textContent = "You have logged out successfully.";

    logoutButton.style.display = "none";
});
