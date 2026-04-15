<?php
// products.php — Professional E-commerce Catalog
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'includes/db_connect.php';
require_once 'includes/config.php';

try {
    $conn = Database::getInstance()->getConnection();
} catch (RuntimeException $e) {
    die("Database error: " . $e->getMessage());
}

// Fetch all active products
$sql = "SELECT * FROM products WHERE is_active = 1 ORDER BY created_at DESC";
$result = $conn->query($sql);
$products = [];
$categories = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
        if (!empty($row['category'])) {
            $categories[] = $row['category'];
        }
    }
}
$categories = array_unique($categories);
sort($categories);
$totalProducts = count($products);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop | SafeSportsHub — Premium Sports Equipment</title>
    <meta name="description" content="Browse our curated collection of premium sports equipment. From martial arts gear to camping essentials — elevate your game with SafeSportsHub.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/shop.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
</head>
<body class="products-page">
    <div class="bg-orbs">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>

    <?php include 'includes/navigation.php'; ?>

    <!-- Shop Hero -->
    <section class="shop-hero">
        <div class="shop-hero-bg"></div>
        <div class="container shop-hero-content">
            <nav class="shop-breadcrumb" aria-label="breadcrumb">
                <a href="index.php"><i class="fas fa-home"></i> Home</a>
                <span class="separator"><i class="fas fa-chevron-right"></i></span>
                <span class="current">Shop</span>
            </nav>
            <h1 class="shop-title animate-in">
                Our <span class="gradient-text">Collection</span>
            </h1>
            <p class="shop-subtitle animate-in" style="animation-delay: 0.1s;">
                Premium sports equipment engineered for champions. <?= $totalProducts ?> products available.
            </p>
        </div>
    </section>

    <!-- Shop Toolbar -->
    <section class="shop-toolbar-section">
        <div class="container">
            <div class="shop-toolbar glass">
                <div class="toolbar-left">
                    <div class="search-box" id="searchBox">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" id="shopSearch" placeholder="Search products..." autocomplete="off">
                        <button class="search-clear" id="searchClear" style="display: none;">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="toolbar-right">
                    <div class="sort-control mr-3" style="margin-right: 1rem;">
                        <label for="categorySelect"><i class="fas fa-tags"></i></label>
                        <select id="categorySelect">
                            <option value="all">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="sort-control">
                        <label for="sortSelect"><i class="fas fa-arrow-down-short-wide"></i></label>
                        <select id="sortSelect">
                            <option value="newest">Newest First</option>
                            <option value="name-asc">Name A–Z</option>
                            <option value="name-desc">Name Z–A</option>
                            <option value="price-low">Price: Low → High</option>
                            <option value="price-high">Price: High → Low</option>
                        </select>
                    </div>
                    <div class="view-toggle">
                        <button class="view-btn active" data-view="grid" id="viewGrid" title="Grid View">
                            <i class="fas fa-th"></i>
                        </button>
                        <button class="view-btn" data-view="list" id="viewList" title="List View">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Results Info -->
    <div class="container">
        <div class="results-info">
            <span id="resultsCount">Showing all <?= $totalProducts ?> products</span>
        </div>
    </div>

    <!-- Products Grid -->
    <section class="shop-products-section" id="shopGrid">
        <div class="container">
            <div class="shop-grid" id="productsGrid">
                <?php if (count($products) > 0): ?>
                    <?php foreach ($products as $index => $product): 
                        $inStock = isset($product['stock']) && $product['stock'] > 0;
                        $stockCount = isset($product['stock']) ? (int)$product['stock'] : 0;
                        $lowStock = $stockCount > 0 && $stockCount <= 5;
                    ?>
                    <div class="shop-product-card" 
                         data-name="<?= htmlspecialchars(strtolower($product['name'])) ?>"
                         data-price="<?= $product['price'] ?>"
                         data-date="<?= $product['created_at'] ?? '' ?>"
                         data-category="<?= htmlspecialchars(strtolower($product['category'] ?? 'general')) ?>"
                         data-id="<?= $product['id'] ?>"
                         style="animation-delay: <?= $index * 0.06 ?>s;">
                        
                        <!-- Stock Badge -->
                        <?php if (!$inStock): ?>
                            <div class="stock-badge out-of-stock">Out of Stock</div>
                        <?php elseif ($lowStock): ?>
                            <div class="stock-badge low-stock">Only <?= $stockCount ?> left</div>
                        <?php else: ?>
                            <div class="stock-badge in-stock">In Stock</div>
                        <?php endif; ?>

                        <!-- Product Image -->
                        <div class="shop-product-image">
                            <img src="assets/images/products/<?= htmlspecialchars($product['image']) ?>" 
                                 alt="<?= htmlspecialchars($product['name']) ?>"
                                 loading="lazy">
                            <div class="image-overlay">
                                <button class="quick-view-btn" 
                                    data-id="<?= $product['id'] ?>"
                                    data-name="<?= htmlspecialchars($product['name']) ?>"
                                    data-image="assets/images/products/<?= htmlspecialchars($product['image']) ?>"
                                    data-price="<?= $product['price'] ?>"
                                    data-description="<?= htmlspecialchars($product['description'] ?? 'Premium sports equipment from SafeSportsHub.') ?>"
                                    data-stock="<?= $stockCount ?>">
                                    <i class="fas fa-eye"></i> Quick View
                                </button>
                            </div>
                        </div>

                        <!-- Product Details -->
                        <div class="shop-product-details">
                            <div style="font-size: 0.75rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: var(--primary); margin-bottom: 0.3rem;">
                                <?= htmlspecialchars($product['category'] ?? 'General') ?>
                            </div>
                            <h3 class="shop-product-name"><?= htmlspecialchars($product['name']) ?></h3>
                            <p class="shop-product-desc"><?= htmlspecialchars(substr($product['description'] ?? '', 0, 80)) ?><?= strlen($product['description'] ?? '') > 80 ? '...' : '' ?></p>
                            <div class="shop-product-footer">
                                <div class="shop-price">
                                    <span class="currency">KES</span>
                                    <span class="amount"><?= number_format($product['price'], 0) ?></span>
                                </div>
                                <button class="add-cart-btn <?= !$inStock ? 'disabled' : '' ?>" 
                                    <?= $inStock ? 'onclick="cart.addToCart(' . $product['id'] . ', \'' . addslashes($product['name']) . '\', ' . $product['price'] . ', \'assets/images/products/' . $product['image'] . '\')"' : 'disabled' ?>>
                                    <i class="fas fa-cart-plus"></i>
                                    <span><?= $inStock ? 'Add to Cart' : 'Sold Out' ?></span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-shop">
                        <div class="empty-icon">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <h3>No Products Yet</h3>
                        <p>Our shop is being stocked. Check back soon for premium gear!</p>
                        <a href="index.php" class="btn-premium">Back to Home</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- No Results Message (hidden by default) -->
    <div class="container">
        <div class="no-results glass" id="noResults" style="display: none;">
            <i class="fas fa-search fa-3x" style="color: var(--primary); opacity: 0.4; margin-bottom: 1.5rem;"></i>
            <h3>No products found</h3>
            <p style="color: var(--text-muted);">Try a different search term or clear the filter.</p>
            <button class="btn-premium" onclick="document.getElementById('shopSearch').value=''; filterProducts();">
                Clear Search
            </button>
        </div>
    </div>

    <!-- Quick View Modal -->
    <div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content quick-view-content">
                <button type="button" class="qv-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
                <div class="modal-body p-0">
                    <div class="qv-layout">
                        <div class="qv-image-col">
                            <div class="qv-image-wrapper">
                                <img id="qvImage" src="" alt="">
                            </div>
                        </div>
                        <div class="qv-info-col">
                            <div class="qv-badge" id="qvBadge">In Stock</div>
                            <h2 class="qv-name" id="qvName"></h2>
                            <div class="qv-price-row">
                                <span class="qv-price" id="qvPrice"></span>
                            </div>
                            <div class="qv-divider"></div>
                            <p class="qv-description" id="qvDescription"></p>
                            <div class="qv-meta">
                                <div class="qv-meta-item">
                                    <i class="fas fa-shield-alt"></i>
                                    <span>Quality Guaranteed</span>
                                </div>
                                <div class="qv-meta-item">
                                    <i class="fas fa-truck"></i>
                                    <span>Delivery Available</span>
                                </div>
                                <div class="qv-meta-item">
                                    <i class="fas fa-undo"></i>
                                    <span>Return Policy</span>
                                </div>
                            </div>
                            <div class="qv-actions">
                                <div class="qv-quantity">
                                    <button class="qty-btn" id="qtyMinus"><i class="fas fa-minus"></i></button>
                                    <span class="qty-value" id="qtyValue">1</span>
                                    <button class="qty-btn" id="qtyPlus"><i class="fas fa-plus"></i></button>
                                </div>
                                <button class="qv-add-cart btn-premium" id="qvAddCart">
                                    <i class="fas fa-shopping-bag"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="mailto:info@safesportshub.co.ke"><i class="fas fa-envelope"></i></a>
                <a href="https://wa.me/254722616932"><i class="fab fa-whatsapp"></i></a>
            </div>
            <p class="mb-0" style="color: var(--text-muted);">&copy; <?= date('Y') ?> SafeSportsHub. Designed for Excellence.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/scripts.js"></script>
    <script src="assets/js/cart.js"></script>
    <script src="assets/js/animations.js"></script>
    <script src="assets/js/shop.js"></script>
</body>
</html>
