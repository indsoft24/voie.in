/**
 * Cart Utility Functions
 * Handles AJAX cart operations and updates
 */

const Cart = {
    /**
     * Add product to cart via AJAX
     */
    async addToCart(productId, quantity = 1, button = null) {
        try {
            // Show loading state
            if (button) {
                button.disabled = true;
                button.dataset.originalText = button.innerHTML;
                button.innerHTML = `
                    <svg class="animate-spin h-5 w-5 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                `;
            }

            const response = await fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity
                })
            });

            const data = await response.json();

            if (data.success) {
                // Show success notification
                window.toast.success(data.message);
                
                // Update cart count
                this.updateCartCount(data.cart_count);
                
                return data;
            } else {
                // Show error notification
                window.toast.error(data.message || 'Failed to add product to cart');
                return null;
            }
        } catch (error) {
            console.error('Cart error:', error);
            window.toast.error('An error occurred. Please try again.');
            return null;
        } finally {
            // Restore button state
            if (button) {
                button.disabled = false;
                button.innerHTML = button.dataset.originalText;
            }
        }
    },

    /**
     * Update cart count in navbar
     */
    updateCartCount(count) {
        const cartBadge = document.querySelector('.cart-count-badge');
        const cartLink = document.querySelector('a[href*="cart"]');
        
        if (count > 0) {
            if (cartBadge) {
                cartBadge.textContent = count;
            } else if (cartLink) {
                // Create badge if it doesn't exist
                const badge = document.createElement('span');
                badge.className = 'cart-count-badge absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-semibold';
                badge.textContent = count;
                cartLink.querySelector('svg')?.parentElement?.classList.add('relative');
                cartLink.querySelector('svg')?.parentElement?.appendChild(badge);
            }
        } else if (cartBadge) {
            cartBadge.remove();
        }
    },

    /**
     * Fetch current cart count from server
     */
    async fetchCartCount() {
        try {
            const response = await fetch('/cart/count', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            if (response.ok) {
                const data = await response.json();
                this.updateCartCount(data.count);
            }
        } catch (error) {
            console.error('Failed to fetch cart count:', error);
        }
    },

    /**
     * Initialize cart functionality on page load
     */
    init() {
        console.log('Cart.js: Initializing cart functionality');
        
        // Handle all add to cart forms
        const forms = document.querySelectorAll('form[action*="cart/add"]');
        console.log(`Cart.js: Found ${forms.length} cart forms`);
        
        forms.forEach((form, index) => {
            console.log(`Cart.js: Attaching listener to form ${index + 1}`, form.action);
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                console.log('Cart.js: Form submitted, preventing default');
                
                const formData = new FormData(form);
                const productId = formData.get('product_id');
                const quantity = formData.get('quantity') || 1;
                const button = form.querySelector('button[type="submit"]');
                
                console.log(`Cart.js: Adding product ${productId} with quantity ${quantity}`);
                await this.addToCart(productId, quantity, button);
            });
        });
        
        // Test toast on page load
        console.log('Cart.js: Testing toast notification');
        setTimeout(() => {
            if (window.toast) {
                console.log('Cart.js: Toast object available');
            } else {
                console.error('Cart.js: Toast object NOT available!');
            }
        }, 100);
    }
};

// Initialize cart functionality when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => Cart.init());
} else {
    Cart.init();
}

// Make Cart globally available
window.Cart = Cart;
