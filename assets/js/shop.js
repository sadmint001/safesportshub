/**
 * SafeSportsHub — Professional Shop Engine
 * Search, Sort, View Toggle & Quick View
 */

document.addEventListener('DOMContentLoaded', () => {
    // === Elements ===
    const searchInput = document.getElementById('shopSearch');
    const searchClear = document.getElementById('searchClear');
    const sortSelect = document.getElementById('sortSelect');
    const categorySelect = document.getElementById('categorySelect');
    const gridContainer = document.getElementById('productsGrid');
    const viewGridBtn = document.getElementById('viewGrid');
    const viewListBtn = document.getElementById('viewList');
    const resultsCount = document.getElementById('resultsCount');
    const noResults = document.getElementById('noResults');
    const allCards = Array.from(document.querySelectorAll('.shop-product-card'));

    // === Search ===
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            const hasValue = searchInput.value.trim().length > 0;
            if (searchClear) searchClear.style.display = hasValue ? 'block' : 'none';
            filterProducts();
        });
    }

    if (searchClear) {
        searchClear.addEventListener('click', () => {
            searchInput.value = '';
            searchClear.style.display = 'none';
            filterProducts();
            searchInput.focus();
        });
    }

    // === Sort & Filter ===
    if (sortSelect) {
        sortSelect.addEventListener('change', () => {
            sortProducts(sortSelect.value);
        });
    }

    if (categorySelect) {
        categorySelect.addEventListener('change', () => {
            filterProducts();
        });
    }

    // === View Toggle ===
    if (viewGridBtn && viewListBtn && gridContainer) {
        viewGridBtn.addEventListener('click', () => {
            gridContainer.classList.remove('list-view');
            viewGridBtn.classList.add('active');
            viewListBtn.classList.remove('active');
        });

        viewListBtn.addEventListener('click', () => {
            gridContainer.classList.add('list-view');
            viewListBtn.classList.add('active');
            viewGridBtn.classList.remove('active');
        });
    }

    // === Filter Function ===
    window.filterProducts = function() {
        const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
        const selectedCategory = categorySelect ? categorySelect.value.toLowerCase() : 'all';
        let visibleCount = 0;

        allCards.forEach(card => {
            const name = card.dataset.name || '';
            const category = card.dataset.category || 'general';
            
            const isNameMatch = !query || name.includes(query);
            const isCategoryMatch = selectedCategory === 'all' || category === selectedCategory.toLowerCase();
            
            const isMatch = isNameMatch && isCategoryMatch;
            
            card.style.display = isMatch ? '' : 'none';
            if (isMatch) visibleCount++;
        });

        // Update results count
        if (resultsCount) {
            if (query) {
                resultsCount.textContent = `${visibleCount} product${visibleCount !== 1 ? 's' : ''} found for "${searchInput.value.trim()}"`;
            } else {
                resultsCount.textContent = `Showing all ${allCards.length} products`;
            }
        }

        // Show / hide no results
        if (noResults) {
            noResults.style.display = visibleCount === 0 ? 'block' : 'none';
        }
        if (gridContainer) {
            gridContainer.style.display = visibleCount === 0 ? 'none' : '';
        }
    };

    // === Sort Function ===
    function sortProducts(criterion) {
        const sorted = [...allCards].sort((a, b) => {
            switch (criterion) {
                case 'name-asc':
                    return (a.dataset.name || '').localeCompare(b.dataset.name || '');
                case 'name-desc':
                    return (b.dataset.name || '').localeCompare(a.dataset.name || '');
                case 'price-low':
                    return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
                case 'price-high':
                    return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
                case 'newest':
                default:
                    return (b.dataset.date || '').localeCompare(a.dataset.date || '');
            }
        });

        // Re-append in new order with stagger animation
        sorted.forEach((card, i) => {
            card.style.animation = 'none';
            card.offsetHeight; // Force reflow
            card.style.animationDelay = `${i * 0.04}s`;
            card.style.animation = 'shopCardIn 0.5s ease forwards';
            gridContainer.appendChild(card);
        });
    }

    // === Quick View Modal ===
    const qvModal = document.getElementById('quickViewModal');
    let currentQVProduct = {};
    let qvQuantity = 1;

    document.querySelectorAll('.quick-view-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();

            const id = parseInt(this.dataset.id);
            const name = this.dataset.name;
            const image = this.dataset.image;
            const price = parseFloat(this.dataset.price);
            const description = this.dataset.description;
            const stock = parseInt(this.dataset.stock);

            currentQVProduct = { id, name, image, price, stock };
            qvQuantity = 1;

            // Populate modal
            document.getElementById('qvImage').src = image;
            document.getElementById('qvImage').alt = name;
            document.getElementById('qvName').textContent = name;
            document.getElementById('qvPrice').textContent = `KES ${price.toLocaleString()}`;
            document.getElementById('qvDescription').textContent = description;
            document.getElementById('qtyValue').textContent = '1';

            // Update badge
            const badge = document.getElementById('qvBadge');
            badge.className = 'qv-badge';
            if (stock <= 0) {
                badge.textContent = 'Out of Stock';
                badge.classList.add('out-of-stock');
            } else if (stock <= 5) {
                badge.textContent = `Only ${stock} left`;
                badge.classList.add('low-stock');
            } else {
                badge.textContent = 'In Stock';
            }

            // Disable add-to-cart if out of stock
            const addBtn = document.getElementById('qvAddCart');
            if (stock <= 0) {
                addBtn.disabled = true;
                addBtn.innerHTML = '<i class="fas fa-ban"></i> Sold Out';
                addBtn.style.opacity = '0.4';
                addBtn.style.cursor = 'not-allowed';
            } else {
                addBtn.disabled = false;
                addBtn.innerHTML = '<i class="fas fa-shopping-bag"></i> Add to Cart';
                addBtn.style.opacity = '1';
                addBtn.style.cursor = 'pointer';
            }

            // Show modal
            new bootstrap.Modal(qvModal).show();
        });
    });

    // Quantity Controls
    const qtyMinus = document.getElementById('qtyMinus');
    const qtyPlus = document.getElementById('qtyPlus');
    const qtyValue = document.getElementById('qtyValue');

    if (qtyMinus) {
        qtyMinus.addEventListener('click', () => {
            if (qvQuantity > 1) {
                qvQuantity--;
                qtyValue.textContent = qvQuantity;
            }
        });
    }

    if (qtyPlus) {
        qtyPlus.addEventListener('click', () => {
            const maxQty = currentQVProduct.stock || 99;
            if (qvQuantity < maxQty) {
                qvQuantity++;
                qtyValue.textContent = qvQuantity;
            }
        });
    }

    // Add to Cart from Quick View
    const qvAddCartBtn = document.getElementById('qvAddCart');
    if (qvAddCartBtn) {
        qvAddCartBtn.addEventListener('click', () => {
            if (!currentQVProduct.id || currentQVProduct.stock <= 0) return;

            for (let i = 0; i < qvQuantity; i++) {
                cart.addToCart(
                    currentQVProduct.id,
                    currentQVProduct.name,
                    currentQVProduct.price,
                    currentQVProduct.image
                );
            }

            // Visual feedback
            qvAddCartBtn.innerHTML = '<i class="fas fa-check"></i> Added!';
            qvAddCartBtn.style.background = 'rgba(0, 255, 122, 0.2)';
            qvAddCartBtn.style.borderColor = '#00ff7a';
            qvAddCartBtn.style.color = '#00ff7a';

            setTimeout(() => {
                qvAddCartBtn.innerHTML = '<i class="fas fa-shopping-bag"></i> Add to Cart';
                qvAddCartBtn.style.background = '';
                qvAddCartBtn.style.borderColor = '';
                qvAddCartBtn.style.color = '';
            }, 1500);

            // Close modal after short delay
            setTimeout(() => {
                bootstrap.Modal.getInstance(qvModal)?.hide();
            }, 1000);
        });
    }

    // Reset quantity when modal closes
    if (qvModal) {
        qvModal.addEventListener('hidden.bs.modal', () => {
            qvQuantity = 1;
            if (qtyValue) qtyValue.textContent = '1';
        });
    }
});
