        // Function to load the cart from localStorage and display it
        function loadOrderSummary() {
            const savedCart = localStorage.getItem('cart');
            const savedTotal = localStorage.getItem('total');
            const orderItems = document.getElementById('order-items');
            const orderTotal = document.getElementById('order-total');

            if (savedCart) {
                const cart = JSON.parse(savedCart);
                orderItems.innerHTML = ''; // Clear the current display

                // Loop through the cart and display each item
                cart.forEach((item, index) => {
                    const itemElement = document.createElement('div');
                    itemElement.className = 'order-item';
                    itemElement.innerHTML = `
                        <span>${item.name} - Ksh ${item.price.toFixed(2)}</span>
                        <button class="remove-button" onclick="removeItem(${index})">Remove</button>
                    `;
                    orderItems.appendChild(itemElement);
                });

                // Display the total
                orderTotal.textContent = (cart.reduce((sum, item) => sum + item.price, 0)).toFixed(2);
            } else {
                orderItems.innerHTML = '<p>No items in the cart.</p>';
            }
        }

        // Function to remove an item from the cart
        function removeItem(index) {
            const savedCart = localStorage.getItem('cart');
            if (savedCart) {
                let cart = JSON.parse(savedCart);
                // Remove the item at the specified index
                cart.splice(index, 1);
                // Save the updated cart back to localStorage
                localStorage.setItem('cart', JSON.stringify(cart));
                // Reload the order summary to reflect the changes
                loadOrderSummary();
            }
        }

        // Function to go back to the previous page
        function goBack() {
            console.log("Back button clicked"); // Debugging
            if (window.history.length > 1) {
                window.history.back();
            } else {
                alert("No previous page in history.");
            }
        }

        // Function to open the payment method popup
        function confirmPayment() {
            document.getElementById('paymentPopup').style.display = 'block';
            document.getElementById('overlay').style.display = 'block';
        }

        // Function to close the payment method popup
        function closePaymentPopup() {
            document.getElementById('paymentPopup').style.display = 'none';
            document.getElementById('overlay').style.display = 'none';
        }

        function openMpesaPayment() {
            // Open the pay.php page in a small popup window
            const width = 400;
            const height = 500;
            const left = (window.innerWidth - width) / 2;
            const top = (window.innerHeight - height) / 2;

            window.open(
                'pay.php',
                'MpesaPayment',
                `width=${width},height=${height},top=${top},left=${left},resizable=no,scrollbars=yes`
            );}

        // Function to handle payment method selection
        function selectPayment(method) {
           alert(`You selected ${method} as your payment method.`);
            closePaymentPopup();
            // Here you can add logic to process the payment
        }

        // Load the order summary when the page loads
        window.onload = loadOrderSummary;