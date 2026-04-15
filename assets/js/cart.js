/**
 * E-commerce Cart Engine
 * Persistent state management using localStorage
 */

class CartEngine {
    constructor() {
        this.cart = JSON.parse(localStorage.getItem('sports_cart')) || [];
        this.updateUI();
    }

    addToCart(id, name, price, image) {
        const existingItem = this.cart.find(item => item.id === id);
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            this.cart.push({ id, name, price: parseFloat(price), image, quantity: 1 });
        }
        this.save();
        this.showToast(`${name} added to cart!`);
    }

    removeFromCart(id) {
        this.cart = this.cart.filter(item => item.id !== id);
        this.save();
    }

    updateQuantity(id, delta) {
        const item = this.cart.find(item => item.id === id);
        if (item) {
            item.quantity += delta;
            if (item.quantity <= 0) {
                this.removeFromCart(id);
            } else {
                this.save();
            }
        }
    }

    getCartTotal() {
        return this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    }

    getCartCount() {
        return this.cart.reduce((sum, item) => sum + item.quantity, 0);
    }

    save() {
        localStorage.setItem('sports_cart', JSON.stringify(this.cart));
        this.updateUI();
    }

    updateUI() {
        const countElements = document.querySelectorAll('.cart-count');
        const count = this.getCartCount();
        countElements.forEach(el => {
            el.innerText = count;
            el.style.display = count > 0 ? 'flex' : 'none';
        });

        const drawerContent = document.getElementById('cartDrawerItems');
        if (drawerContent) {
            this.renderDrawer();
        }
    }

    renderDrawer() {
        const drawerContent = document.getElementById('cartDrawerItems');
        const totalAmountEl = document.getElementById('cartTotalAmount');
        
        if (this.cart.length === 0) {
            drawerContent.innerHTML = '<div class="text-center p-5 opacity-50">Your cart is empty</div>';
            if (totalAmountEl) totalAmountEl.innerText = '0.00';
            return;
        }

        drawerContent.innerHTML = this.cart.map(item => `
            <div class="cart-item glass mb-3 p-3 d-flex align-items-center gap-3">
                <img src="${item.image}" alt="${item.name}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px;">
                <div class="flex-grow-1">
                    <h6 class="mb-1">${item.name}</h6>
                    <p class="mb-0 text-muted small">KES ${item.price.toLocaleString()}</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-sm btn-outline-light rounded-circle" onclick="cart.updateQuantity(${item.id}, -1)">-</button>
                    <span>${item.quantity}</span>
                    <button class="btn btn-sm btn-outline-light rounded-circle" onclick="cart.updateQuantity(${item.id}, 1)">+</button>
                </div>
            </div>
        `).join('');

        if (totalAmountEl) {
            totalAmountEl.innerText = this.getCartTotal().toLocaleString();
        }
    }

    showToast(message) {
        let toast = document.getElementById('cart-toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'cart-toast';
            toast.className = 'glass position-fixed bottom-0 end-0 m-4 p-3 z-index-top';
            toast.style.cssText = 'z-index: 9999; border-color: var(--primary); color: white; border-radius: 15px;';
            document.body.appendChild(toast);
        }
        toast.innerText = message;
        toast.style.display = 'block';
        toast.style.animation = 'fadeInUp 0.3s ease';
        
        setTimeout(() => {
            toast.style.display = 'none';
        }, 3000);
    }
    
    clearCart() {
        this.cart = [];
        this.save();
    }
}

const cart = new CartEngine();
window.cart = cart; // Make global for onclick attributes
