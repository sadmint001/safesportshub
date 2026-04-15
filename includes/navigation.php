<?php
// includes/navigation.php
$current_page = basename($_SERVER['PHP_SELF']);
$is_index = ($current_page == 'index.php' || $current_page == '');
$base_path = $is_index ? "" : "index.php";
?>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid d-flex align-items-center">
        <a class="navbar-brand" href="<?= $is_index ? '#' : 'index.php' ?>">
            <img src="assets/images/logo.png" alt="SafeSportsHub Logo" style="height: 40px;">
            <span class="d-none d-sm-inline">SAFESPORTS<span style="color: var(--primary);">HUB</span></span>
        </a>
        
        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="fas fa-bars" style="color: var(--primary);"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto" style="position: relative;">
                <li class="nav-item"><a class="nav-link" href="<?= $base_path ?>#hero">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base_path ?>#services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base_path ?>#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base_path ?>#contact">Contact</a></li>
                <div class="nav-indicator"></div>
            </ul>
        </div>
    </div>
</nav>

<!-- Floating WhatsApp Button -->
<a href="https://wa.me/254722616932" class="btn-wa-float" target="_blank" rel="noopener noreferrer" title="Chat with us on WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<!-- Floating Cart Button -->
<div class="btn-cart-float" onclick="toggleCart()">
    <i class="fas fa-shopping-bag"></i>
    <span class="cart-count">0</span>
</div>

<!-- Cart Drawer -->
<div class="cart-overlay" onclick="toggleCart()"></div>
<div class="cart-drawer" id="cartDrawer">
    <div class="drawer-header p-4 d-flex justify-content-between align-items-center border-bottom border-secondary">
        <h4 class="mb-0">Your Cart</h4>
        <button class="btn-close btn-close-white" onclick="toggleCart()"></button>
    </div>
    <div class="drawer-body flex-grow-1 overflow-auto p-4" id="cartDrawerItems">
        <!-- JS will populate this -->
    </div>
    <div class="drawer-footer p-4 border-top border-secondary">
        <div class="d-flex justify-content-between mb-4">
            <h5 class="mb-0">Total:</h5>
            <h5 class="mb-0 text-primary">KES <span id="cartTotalAmount">0.00</span></h5>
        </div>
        <button class="btn-premium w-100" onclick="openCheckout()">Checkout Now</button>
    </div>
</div>

<!-- Checkout Modal -->
<div class="modal fade checkout-modal" id="checkoutModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h4 class="modal-title">Complete Your Order</h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="checkoutForm">
                    <div class="mb-3">
                        <label class="form-label text-muted small">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted small">Phone Number</label>
                        <input type="text" name="phone" class="form-control" placeholder="+254 7..." required>
                    </div>
                    <button type="submit" class="btn-premium w-100 py-3" id="submitOrderBtn">
                        Place Order <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </form>
                <div id="orderSuccess" class="text-center py-4" style="display: none;">
                    <div class="success-check">
                        <i class="fas fa-check fa-2x"></i>
                    </div>
                    <h3>Order Confirmed!</h3>
                    <p class="text-muted">Thank you for choosing SafeSportsHub. We'll contact you soon.</p>
                    <button class="btn-premium mt-3" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleCart() {
    document.getElementById('cartDrawer').classList.toggle('active');
    document.querySelector('.cart-overlay').classList.toggle('active');
}

function openCheckout() {
    if (cart.getCartCount() === 0) {
        alert("Your cart is empty!");
        return;
    }
    toggleCart();
    new bootstrap.Modal(document.getElementById('checkoutModal')).show();
}

document.getElementById('checkoutForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = document.getElementById('submitOrderBtn');
    const form = this;
    
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
    btn.disabled = true;

    const formData = new FormData(form);
    formData.append('cart', JSON.stringify(cart.cart));
    formData.append('total', cart.getCartTotal());

    try {
        const response = await fetch('process_order.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        
        if (result.success) {
            form.style.display = 'none';
            document.getElementById('orderSuccess').style.display = 'block';
            cart.clearCart();
        } else {
            alert("Error: " + result.message);
            btn.innerHTML = 'Place Order <i class="fas fa-arrow-right ms-2"></i>';
            btn.disabled = false;
        }
    } catch (error) {
        console.error(error);
        alert("Something went wrong. Please try again.");
        btn.innerHTML = 'Place Order <i class="fas fa-arrow-right ms-2"></i>';
        btn.disabled = false;
    }
});
</script>
