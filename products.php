<?php
$page_title = 'Products | PTFE Industrial Solutions';
$page_description = 'Explore our range of lined pipes, fittings, valves and custom solutions.';
include 'includes/header.php';

require_once __DIR__ . '/config/products-config.php';

$selected_category = isset($_GET['category']) ? trim($_GET['category']) : '';
if ($selected_category && !isset($product_categories[$selected_category])) {
    $selected_category = '';
}

$filtered_products = $selected_category === ''
    ? $products_list
    : array_values(array_filter($products_list, function($p) use ($selected_category) {
        return $p['category'] === $selected_category;
    }));

$categories_for_filter = array_merge(['' => 'All Categories'], array_combine(array_keys($product_categories), array_keys($product_categories)));
?>

<section class="page-banner">
    <div class="page-banner-overlay"></div>
    <div class="page-banner-content">
        <h1>Products</h1>
        <p><?php echo $selected_category ? htmlspecialchars($selected_category) : 'Engineered solutions for industrial applications'; ?></p>
    </div>
</section>

<section class="section products-page">
    <div class="container">
        <div class="products-category-filter">
            <label for="product-category-select" class="products-filter-label">Filter by category</label>
            <div class="products-filter-wrap">
                <select id="product-category-select" class="products-category-select" aria-label="Select product category">
                    <?php foreach ($categories_for_filter as $value => $label): ?>
                    <option value="<?php echo htmlspecialchars($value); ?>" <?php echo $selected_category === $value ? 'selected' : ''; ?>><?php echo htmlspecialchars($label); ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="products-filter-icon" aria-hidden="true">▼</span>
            </div>
            <p class="products-filter-result" id="products-filter-result">
                <?php echo count($filtered_products); ?> product<?php echo count($filtered_products) !== 1 ? 's' : ''; ?> found
            </p>
        </div>

        <div class="products-grid" id="products-grid">
            <?php foreach ($filtered_products as $p): ?>
            <a href="product-detail.php?id=<?php echo (int)$p['detail_id']; ?>" class="product-grid-item product-grid-card-link" data-category="<?php echo htmlspecialchars($p['category']); ?>">
                <div class="product-grid-image">
                    <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                </div>
                <h3><?php echo htmlspecialchars($p['name']); ?></h3>
                <p><?php echo htmlspecialchars($p['short_desc']); ?></p>
                <span class="btn btn-outline">View Details</span>
            </a>
            <?php endforeach; ?>
        </div>

        <div class="products-empty" id="products-empty" style="display: <?php echo count($filtered_products) === 0 ? 'block' : 'none'; ?>;">
            <p>No products found in this category.</p>
            <a href="products.php" class="btn btn-primary">View All Products</a>
        </div>
    </div>
</section>

<script>
(function() {
    var productsData = <?php echo json_encode($products_list); ?>;
    var select = document.getElementById('product-category-select');
    var grid = document.getElementById('products-grid');
    var emptyState = document.getElementById('products-empty');
    var resultText = document.getElementById('products-filter-result');

    function esc(str) {
        if (!str) return '';
        return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    function getProductCardHtml(p) {
        return '<a href="product-detail.php?id=' + p.detail_id + '" class="product-grid-item product-grid-card-link" data-category="' + esc(p.category) + '">' +
            '<div class="product-grid-image"><img src="' + esc(p.image) + '" alt="' + esc(p.name) + '"></div>' +
            '<h3>' + esc(p.name) + '</h3>' +
            '<p>' + esc(p.short_desc) + '</p>' +
            '<span class="btn btn-outline">View Details</span></a>';
    }

    function filterProducts(category) {
        var filtered = category === '' ? productsData : productsData.filter(function(p) { return p.category === category; });
        grid.innerHTML = filtered.map(getProductCardHtml).join('');
        resultText.textContent = filtered.length + ' product' + (filtered.length !== 1 ? 's' : '') + ' found';
        emptyState.style.display = filtered.length === 0 ? 'block' : 'none';
        grid.style.display = filtered.length === 0 ? 'none' : 'grid';
        if (window.history && window.history.replaceState) {
            var url = 'products.php' + (category ? '?category=' + encodeURIComponent(category) : '');
            window.history.replaceState({}, '', url);
        }
    }

    if (select) {
        select.addEventListener('change', function() {
            filterProducts(this.value);
        });
    }
})();
</script>

<?php include 'includes/footer.php'; ?>
