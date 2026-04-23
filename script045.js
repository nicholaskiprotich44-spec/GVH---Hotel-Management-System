let cart = []; // Array to store cart items
let total = 0; // Variable to store the total price

// Function to add items to the cart
function addToCart(itemName, itemPrice) {
    // Add the item to the cart array
    cart.push({ name: itemName, price: itemPrice });
    // Update the total price
    total += itemPrice;
    // Update the cart display
    updateCartDisplay();
    // Update the item count in the cart button
    updateItemCount();
    // Save the cart to localStorage
    saveCartToLocalStorage();
}

// Function to update the cart display
function updateCartDisplay() {
    const cartItems = document.getElementById('cart-items');
    const totalElement = document.getElementById('total');
    cartItems.innerHTML = ''; // Clear the current cart display

    // Loop through the cart and display each item
    cart.forEach((item, index) => {
        const itemElement = document.createElement('div');
        itemElement.className = 'cart-item';
        itemElement.innerHTML = `
            <span>${item.name} - Ksh ${item.price.toFixed(2)}</span>
            <button onclick="removeFromCart(${index})">Remove</button>
        `;
        cartItems.appendChild(itemElement);
    });

    // Update the total price display
    totalElement.textContent = total.toFixed(2);
}

// Function to remove an item from the cart
function removeFromCart(index) {
    // Remove the item from the cart array
    const removedItem = cart.splice(index, 1)[0];
    // Subtract the removed item's price from the total
    total -= removedItem.price;
    // Update the cart display
    updateCartDisplay();
    // Update the item count in the cart button
    updateItemCount();
    // Save the updated cart to localStorage
    saveCartToLocalStorage();
}

// Function to update the item count in the cart button
function updateItemCount() {
    const itemCount = document.getElementById('itemCount');
    itemCount.textContent = cart.length;
}

// Function to save the cart to localStorage
function saveCartToLocalStorage() {
    localStorage.setItem('cart', JSON.stringify(cart));
    localStorage.setItem('total', total.toFixed(2));
}

// Function to load the cart from localStorage
function loadCartFromLocalStorage() {
    const savedCart = localStorage.getItem('cart');
    const savedTotal = localStorage.getItem('total');
    if (savedCart) {
        cart = JSON.parse(savedCart);
        total = parseFloat(savedTotal);
        updateCartDisplay();
        updateItemCount();
    }
}

// Function to place an order
function placeOrder() {
    if (cart.length === 0) {
        alert('Your cart is empty!');
    } else {
        // Save the cart to localStorage before redirecting
        saveCartToLocalStorage();
        // Open the order summary page in a new tab
        window.open('order-summary.php', '_blank');
    }
}

// Function to open the cart modal
function viewCart() {
    document.getElementById('cartModal').style.display = 'block';
}

// Function to close the cart modal
function closeCart() {
    document.getElementById('cartModal').style.display = 'none';
}

// Load the cart from localStorage when the page loads
window.onload = loadCartFromLocalStorage;