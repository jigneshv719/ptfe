<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$products_data = [
    1 => ['name' => 'Lined Pipe', 'category' => 'Lined Pipe', 'short_desc' => 'Corrosion-resistant pipework for chemical and process industries.', 'full_desc' => 'Our PTFE lined pipes are designed for aggressive chemical environments. They are type-tested as per ASTM specifications and offer long service life with minimal maintenance. Available in various sizes and pressure ratings.', 'brochure' => '#', 'images' => ['https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=800', 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=800', 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=800'], 'specs' => [['Material', 'PTFE Lined Carbon Steel'], ['Standards', 'ASTM F1545'], ['Sizes', 'DN 15 - DN 600'], ['Pressure', 'Up to 16 bar']]],
    2 => ['name' => 'Lined Fittings', 'category' => 'Lined Fittings', 'short_desc' => 'Full range of lined elbows, tees and reducers.', 'full_desc' => 'Complete range of lined elbows, tees, reducers and fittings for corrosive service. Engineered for demanding chemical and process applications.', 'brochure' => '#', 'images' => ['https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=800', 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=800'], 'specs' => [['Type', 'Elbows, Tees, Reducers, Crosses'], ['Lining', 'PTFE / PFA'], ['Standards', 'ASTM F1545'], ['Ends', 'Flanged, Threaded']]],
    3 => ['name' => 'Lined Valves', 'category' => 'Lined Valves', 'short_desc' => 'ISO certified valves for demanding applications.', 'full_desc' => 'Full range of lined ball, gate and globe valves for corrosive service. ISO 15848 certified with PTFE or PFA lining for chemical resistance.', 'brochure' => '#', 'images' => ['https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=800', 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=800'], 'specs' => [['Type', 'Ball, Gate, Globe'], ['Lining', 'PTFE / PFA'], ['Certification', 'ISO 15848'], ['Ends', 'Flanged, Threaded']]],
    4 => ['name' => 'Control Lined Valves', 'category' => 'Control Lined Valves', 'short_desc' => 'Control valves with PTFE lining for precise flow regulation.', 'full_desc' => 'Control valves with PTFE lining for precise flow regulation in corrosive environments. Suitable for chemical, pharmaceutical and process industries.', 'brochure' => '#', 'images' => ['https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=800', 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=800'], 'specs' => [['Type', 'Control, Regulating'], ['Lining', 'PTFE / PFA'], ['Control', 'Manual, Pneumatic, Electric'], ['Application', 'Flow regulation']]],
    5 => ['name' => 'PTFE & Filled PTFE Products', 'category' => 'PTFE & Filled PTFE Products', 'short_desc' => 'Pure PTFE and filled PTFE components for industrial applications.', 'full_desc' => 'Pure PTFE and filled PTFE (glass, carbon, bronze filled) products including rods, sheets, tubes and custom-machined components for industrial applications.', 'brochure' => '#', 'images' => ['https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=800', 'https://images.unsplash.com/photo-1565793298595-6a879b1d9492?w=800'], 'specs' => [['Materials', 'Pure PTFE, Glass/Carbon/Bronze filled'], ['Forms', 'Rods, Sheets, Tubes'], ['Custom', 'Machined to specification'], ['Application', 'Industrial components']]],
    6 => ['name' => 'Tank Accessories', 'category' => 'Tank Accessories', 'short_desc' => 'Dip pipes, spargers, stirrers and thermowells.', 'full_desc' => 'Reactor and tank accessories including dip pipes, spargers, stirrers and thermowells. PTFE lined for chemical and pharmaceutical applications.', 'brochure' => '#', 'images' => ['https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?w=800', 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=800'], 'specs' => [['Components', 'Dip Pipes, Spargers, Stirrers, Thermowells'], ['Lining', 'PTFE'], ['Custom', 'Engineered to order'], ['Service', 'Chemical, Pharma']]],
];
$product = isset($products_data[$id]) ? $products_data[$id] : $products_data[1];
$page_title = $product['name'] . ' | PTFE Industrial Solutions';
$page_description = $product['short_desc'];
$is_lined_pipes = ($id === 1);
include 'includes/header.php';
?>

<?php if ($is_lined_pipes): ?>
<!-- Professional product detail layout -->
<div class="product-detail-pro">
<section class="product-hero-new">
    <div class="product-hero-new-bg"></div>
    <div class="container product-hero-new-container">
        <nav class="product-hero-new-breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a>
            <span class="product-hero-new-sep">/</span>
            <a href="products.php">Products</a>
            <span class="product-hero-new-sep">/</span>
            <span aria-current="page">Lined Pipe</span>
        </nav>
        <div class="product-hero-new-grid">
            <div class="product-hero-new-content">
                <span class="product-hero-new-label">Product</span>
                <h1 class="product-hero-new-title">Lined Pipe</h1>
                <p class="product-hero-new-desc">Corrosion-resistant pipework for chemical and process industries. Our PTFE lined pipes are designed for aggressive chemical environments, type-tested as per ASTM specifications, and offer long service life with minimal maintenance.</p>
                <div class="product-hero-new-tags" aria-label="Key benefits">
                    <span class="product-hero-new-tag">ASTM certified</span>
                    <span class="product-hero-new-tag">Corrosion resistant</span>
                    <span class="product-hero-new-tag">Long service life</span>
                </div>
                <div class="product-hero-new-actions">
                    <a href="contact.php?inquiry=Lined%20Pipes" class="product-hero-new-btn product-hero-new-btn-primary">Inquire Now</a>
                    <a href="#" class="product-hero-new-btn product-hero-new-btn-outline" download>Download brochure</a>
                </div>
            </div>
            <div class="product-hero-new-media">
                <div class="product-hero-new-gallery">
                    <div class="product-hero-new-main-wrap">
                        <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=900" alt="Lined Pipe - view 1" class="product-hero-new-main-img" id="product-hero-main-img">
                    </div>
                    <div class="product-hero-new-thumbs" aria-label="Product views">
                        <button type="button" class="product-hero-new-thumb active" data-src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=900" aria-pressed="true" aria-label="View 1"><img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=200" alt=""></button>
                        <button type="button" class="product-hero-new-thumb" data-src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=900" aria-pressed="false" aria-label="View 2"><img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=200" alt=""></button>
                        <button type="button" class="product-hero-new-thumb" data-src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=900" aria-pressed="false" aria-label="View 3"><img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=200" alt=""></button>
                        <button type="button" class="product-hero-new-thumb" data-src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=900" aria-pressed="false" aria-label="View 4"><img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=200" alt=""></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="product-specs-pro section">
    <div class="container">
        <h2 class="product-pro-heading">Specifications</h2>
        <p class="product-pro-subheading">Material, dimensions and testing standards</p>
        <div class="spec-cards-pro">
            <article class="spec-card-pro">
                <h3 class="spec-card-pro-title">Material</h3>
                <ul class="spec-card-pro-list">
                    <li><strong>Pipe:</strong> Seamless Carbon Steel Pipe As per ASTM A 106 Gr.B, SCH 40 (up to 6") As per ASTM A 106 Gr.B, SCH 20 (above 6')</li>
                    <li><strong>Flange:</strong> ASTM A-105 / IS 2062 Gr.A</li>
                    <li><strong>Lining:</strong> PTFE Confirming ASTM D4895 PP Confirming ASTM D4101 PVDF Confirming ASTM D3222 HDPE conforming ASTM D3350</li>
                </ul>
            </article>
            <article class="spec-card-pro">
                <h3 class="spec-card-pro-title">Dimensions</h3>
                <ul class="spec-card-pro-list">
                    <li>All dimensions are in mm</li>
                    <li>Pipe as per ANSI B36.10</li>
                    <li>Flange as per ANSI B16.5, 150#</li>
                    <li>Tolerance on length of piping will be ±2 mm</li>
                    <li>Lining and other dimensional tolerance as per ASTM F1545</li>
                    <li>Lining face thickness 90% of min. liner wall thickness</li>
                </ul>
            </article>
            <article class="spec-card-pro">
                <h3 class="spec-card-pro-title">Testing</h3>
                <ul class="spec-card-pro-list">
                    <li>100% Visual Check</li>
                    <li>100% Dimensional Check</li>
                    <li>100% Spark Test at 15 KVDC</li>
                    <li>100% Hydro test at 29 kg/cm² boiling for 3 min. as per ASTM F1545</li>
                </ul>
            </article>
        </div>
    </div>
</section>

<section class="technical-drawing-pro section">
    <div class="container">
        <h2 class="product-pro-heading">Technical Drawing</h2>
        <p class="product-pro-subheading">Cross-sectional reference</p>
        <figure class="technical-figure-pro">
            <div class="technical-figure-inner">
                <img src="assets/Product_image/p1.jpg" alt="Lined pipe technical drawing - cross section: Vented Hole, Weld Spool, Lining Thickness, Fix Flange, Loose Flange" class="technical-img-pro">
            </div>
            <figcaption class="technical-caption-pro">Cross-sectional diagram: Vented Hole, Weld Spool, Lining Thickness, Fix Flange, Loose Flange. Dimensions as per dimensional table.</figcaption>
        </figure>
    </div>
</section>

<section class="dimensional-pro section">
    <div class="container">
        <h2 class="product-pro-heading">Dimensional Specifications</h2>
        <p class="product-pro-subheading">Dimensional table</p>
        <div class="dimensional-wrapper-pro">
            <table class="dimensional-table-pro">
                <thead>
                    <tr>
                        <th colspan="2">Size</th>
                        <th>Diameter (D)</th>
                        <th>Raised Face (R/F)</th>
                        <th>P.C.D (K)</th>
                        <th>Flange Thick. (T)</th>
                        <th>No. of Holes (N)</th>
                        <th>Hole Dia (B)</th>
                        <th>Lining Thickness (±0.5mm)</th>
                        <th>Length ± 5mm (Max L)</th>
                    </tr>
                    <tr class="dimensional-subhead-pro">
                        <th>NB</th>
                        <th>Inch</th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>25</td><td>1"</td><td>33.7</td><td>50</td><td>79</td><td>15</td><td>4</td><td>15</td><td>3</td><td>3000</td></tr>
                    <tr><td>40</td><td>1.5"</td><td>48.3</td><td>65</td><td>95</td><td>17</td><td>4</td><td>18</td><td>3</td><td>3000</td></tr>
                    <tr><td>50</td><td>2"</td><td>60.3</td><td>80</td><td>127</td><td>19</td><td>4</td><td>19</td><td>3</td><td>3000</td></tr>
                    <tr><td>80</td><td>3"</td><td>88.9</td><td>100</td><td>152</td><td>22</td><td>4</td><td>22</td><td>3</td><td>3000</td></tr>
                    <tr><td>100</td><td>4"</td><td>114.3</td><td>125</td><td>178</td><td>24</td><td>8</td><td>22</td><td>3</td><td>3000</td></tr>
                    <tr><td>150</td><td>6"</td><td>168.3</td><td>185</td><td>254</td><td>28</td><td>8</td><td>26</td><td>4</td><td>3000</td></tr>
                    <tr><td>200</td><td>8"</td><td>219.1</td><td>240</td><td>318</td><td>30</td><td>8</td><td>30</td><td>4</td><td>3000</td></tr>
                    <tr><td>250</td><td>10"</td><td>273</td><td>295</td><td>381</td><td>33</td><td>12</td><td>33</td><td>5</td><td>3000</td></tr>
                    <tr><td>300</td><td>12"</td><td>323.8</td><td>350</td><td>444</td><td>36</td><td>12</td><td>36</td><td>5</td><td>3000</td></tr>
                    <tr><td>350</td><td>14"</td><td>355.6</td><td>400</td><td>508</td><td>39</td><td>12</td><td>41</td><td>5</td><td>3000</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="related-pro section">
    <div class="container">
        <h2 class="product-pro-heading">Related products</h2>
        <p class="related-pro-sub">This product belongs to the solution</p>
        <div class="related-links-pro">
            <a href="product-detail.php?id=1" class="related-link-pro">Lined Pipe and Fittings</a>
            <a href="product-detail.php?id=2" class="related-link-pro">Lined Elbow</a>
            <a href="product-detail.php?id=2" class="related-link-pro">Lined Tee</a>
            <a href="product-detail.php?id=2" class="related-link-pro">Lined Cross</a>
            <a href="product-detail.php?id=2" class="related-link-pro">Lined Reducer</a>
            <a href="product-detail.php?id=2" class="related-link-pro">Lined Reducing Flange</a>
            <a href="product-detail.php?id=2" class="related-link-pro">High Pressure Bellow</a>
            <a href="product-detail.php?id=3" class="related-link-pro">Lined Dip Pipe &amp; Spargers</a>
        </div>
        <p class="related-pro-sub related-pro-sub-2">Other Distillation &amp; Evaporation Products</p>
        <div class="related-links-pro">
            <a href="product-detail.php?id=3" class="related-link-pro">Glass Lined Reactors</a>
            <a href="product-detail.php?id=4" class="related-link-pro">Evaporators</a>
            <a href="products.php" class="related-link-pro">View All Products</a>
        </div>
    </div>
</section>
</div><!-- .product-detail-pro -->

<?php else: ?>
<!-- Standard product detail layout for other products -->
<section class="page-banner">
    <div class="page-banner-overlay"></div>
    <div class="page-banner-content">
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
        <p><?php echo htmlspecialchars($product['category']); ?></p>
    </div>
</section>
<section class="section product-detail">
    <div class="container">
        <div class="product-detail-layout">
            <div class="product-gallery">
                <div class="gallery-main">
                    <img src="<?php echo htmlspecialchars($product['images'][0]); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" id="gallery-main-img">
                </div>
                <div class="gallery-thumbs">
                    <?php foreach ($product['images'] as $i => $img): ?>
                    <button type="button" class="gallery-thumb <?php echo $i === 0 ? 'active' : ''; ?>" data-src="<?php echo htmlspecialchars($img); ?>">
                        <img src="<?php echo htmlspecialchars($img); ?>?w=120" alt="Thumbnail <?php echo $i + 1; ?>">
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="product-info">
                <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                <p class="product-short"><?php echo htmlspecialchars($product['short_desc']); ?></p>
                <p class="product-full"><?php echo htmlspecialchars($product['full_desc']); ?></p>
                <div class="product-actions">
                    <a href="<?php echo htmlspecialchars($product['brochure']); ?>" class="btn btn-primary" download>Download Brochure</a>
                    <a href="contact.php?inquiry=<?php echo urlencode($product['name']); ?>" class="btn btn-outline">Send Inquiry</a>
                </div>
                <div class="product-specs">
                    <h3>Technical Specifications</h3>
                    <table class="spec-table">
                        <tbody>
                            <?php foreach ($product['specs'] as $row): ?>
                            <tr>
                                <th><?php echo htmlspecialchars($row[0]); ?></th>
                                <td><?php echo htmlspecialchars($row[1]); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
