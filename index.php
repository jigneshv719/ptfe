<?php
$page_title = 'PTFE Industrial Solutions | Home';
$page_description = 'Professional industrial manufacturing company offering engineered solutions and quality products.';
include 'includes/header.php';
?>

<section class="hero">
    <div class="hero-slider">
        <div class="hero-slide active" style="background-image: url('<?php echo htmlspecialchars($asset_path); ?>Image/h1.png');">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <h1>Engineered Solutions for Demanding Industries</h1>
                <p class="hero-subtitle">Precision manufacturing and advanced polymer processing for critical applications worldwide.</p>
                <div class="hero-buttons">
                    <a href="products.php" class="btn btn-primary">View Products</a>
                    <a href="contact.php" class="btn btn-secondary">Get in Touch</a>
                </div>
            </div>
        </div>
        <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=1920');">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <h1>Quality You Can Trust</h1>
                <p class="hero-subtitle">Rigorous testing and international standards at every step of production.</p>
                <div class="hero-buttons">
                    <a href="quality.php" class="btn btn-primary">Our Quality</a>
                    <a href="contact.php" class="btn btn-secondary">Request Quote</a>
                </div>
            </div>
        </div>
    </div>
    <button class="hero-prev" id="hero-prev" aria-label="Previous slide"></button>
    <button class="hero-next" id="hero-next" aria-label="Next slide"></button>
    <div class="hero-dots" id="hero-dots" role="tablist" aria-label="Hero slides">
        <button type="button" class="hero-dot active" data-index="0" role="tab" aria-label="Go to slide 1" aria-selected="true"></button>
        <button type="button" class="hero-dot" data-index="1" role="tab" aria-label="Go to slide 2" aria-selected="false"></button>
    </div>
</section>

<section class="section about-intro">
    <div class="container">
        <div class="about-intro-inner">
            <h2 class="about-intro-title">A Legacy Built on<br>Advanced Technology and Innovation</h2>
            <p class="about-intro-desc">Since 1987, PTFE Industrial Solutions has been India's foremost and most innovative polymer processing organization. We pride ourselves on excellence through cutting-edge innovation, global technical collaboration, and specialized lining methods. As the largest processor of fluoropolymers in India, we ensure extreme reliability in the most demanding industrial environments.</p>
    </div>
</section>

<section class="section machinery-stats">
    <div class="container">
        <h2 class="section-title">Equipped With Modern Machineries</h2>
        <div class="machinery-stats-grid">
            <div class="machinery-stat">
                <div class="machinery-stat-icon" aria-hidden="true"><span class="icon-map">📍</span></div>
                <span class="machinery-stat-value" data-target="55" data-suffix="+">0+</span>
                <span class="machinery-stat-label">Presence in Countries</span>
            </div>
            <div class="machinery-stat">
                <div class="machinery-stat-icon" aria-hidden="true"><span class="icon-experience">⚙</span></div>
                <span class="machinery-stat-value" data-target="30" data-suffix="+">0+</span>
                <span class="machinery-stat-label">Years of Experience</span>
            </div>
            <div class="machinery-stat">
                <div class="machinery-stat-icon" aria-hidden="true"><span class="icon-shield">✓</span></div>
                <span class="machinery-stat-value" data-target="100" data-suffix="%">0%</span>
                <span class="machinery-stat-label">Quality Tested Products</span>
            </div>
            <div class="machinery-stat">
                <div class="machinery-stat-icon" aria-hidden="true"><span class="icon-cert">🏆</span></div>
                <span class="machinery-stat-value machinery-stat-text">ISO</span>
                <span class="machinery-stat-label">9001 &amp; CE Certified</span>
            </div>
            <div class="machinery-stat">
                <div class="machinery-stat-icon" aria-hidden="true"><span class="icon-lab">🧪</span></div>
                <span class="machinery-stat-value" data-target="100" data-suffix="%">0%</span>
                <span class="machinery-stat-label">Chemical Resistant For Your Application Up To 200°C</span>
            </div>
        </div>
    </div>
</section>

<section class="section fluoropolymer-section reveal-on-scroll" id="fluoropolymer-section">
    <div class="fluoropolymer-overlay" aria-hidden="true"></div>
    <div class="container fluoropolymer-inner">
        <h2 class="fluoropolymer-heading">Pioneering the Next Generation of Fluoropolymer Processing</h2>
        <div class="fluoropolymer-grid">
            <div class="fluoropolymer-card">
                <div class="fluoropolymer-circle" style="background-image: url('https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=400');"></div>
                <p class="fluoropolymer-desc">Produce optimal PTFE tubes for pipe lining</p>
            </div>
            <div class="fluoropolymer-card">
                <div class="fluoropolymer-circle" style="background-image: url('https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=400');"></div>
                <p class="fluoropolymer-desc">Reactor tank accessories &amp; components</p>
            </div>
            <div class="fluoropolymer-card">
                <div class="fluoropolymer-circle" style="background-image: url('https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=400');"></div>
                <p class="fluoropolymer-desc">PTFE lined columns using extruded liners</p>
            </div>
            <div class="fluoropolymer-card">
                <div class="fluoropolymer-circle" style="background-image: url('https://images.unsplash.com/photo-1565793298595-6a879b1d9492?w=400');"></div>
                <p class="fluoropolymer-desc">Spray and baked coatings</p>
            </div>
            <div class="fluoropolymer-card">
                <div class="fluoropolymer-circle" style="background-image: url('https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?w=400');"></div>
                <p class="fluoropolymer-desc">Lining of vessels and tanks using PTFE sheets/fabrics</p>
            </div>
            <div class="fluoropolymer-card">
                <div class="fluoropolymer-circle" style="background-image: url('https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=400');"></div>
                <p class="fluoropolymer-desc">Lined fittings &amp; Valves</p>
            </div>
        </div>
    </div>
</section>

<section class="section products-showcase">
    <div class="container">
        <p class="products-showcase-label">OUR PRODUCTS</p>
        <h2 class="products-showcase-title">Complete Piping Solutions</h2>
    </div>
    <div class="products-showcase-wrap">
        <button type="button" class="products-showcase-prev" id="products-showcase-prev" aria-label="Previous products">‹</button>
        <div class="products-showcase-track-wrap" id="products-showcase-wrap">
            <div class="products-showcase-track" id="products-showcase-track">
                <div class="products-showcase-card">
                    <div class="products-showcase-card-image">
                        <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=600" alt="Lined Pipe">
                    </div>
                    <h3>Lined Pipe</h3>
                    <p>Corrosion-resistant pipework for chemical and process industries.</p>
                    <a href="product-detail.php?id=1" class="products-showcase-link">View Details <span aria-hidden="true">→</span></a>
                </div>
                <div class="products-showcase-card">
                    <div class="products-showcase-card-image">
                        <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=600" alt="Lined Fittings">
                    </div>
                    <h3>Lined Fittings</h3>
                    <p>Full range of lined elbows, tees and reducers for demanding applications.</p>
                    <a href="product-detail.php?id=2" class="products-showcase-link">View Details <span aria-hidden="true">→</span></a>
                </div>
                <div class="products-showcase-card">
                    <div class="products-showcase-card-image">
                        <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=600" alt="Lined Valves">
                    </div>
                    <h3>Lined Valves</h3>
                    <p>ISO certified valves for demanding fluid handling applications.</p>
                    <a href="product-detail.php?id=3" class="products-showcase-link">View Details <span aria-hidden="true">→</span></a>
                </div>
                <div class="products-showcase-card">
                    <div class="products-showcase-card-image">
                        <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=600" alt="Control Lined Valves">
                    </div>
                    <h3>Control Lined Valves</h3>
                    <p>Control valves with PTFE lining for precise flow regulation.</p>
                    <a href="product-detail.php?id=4" class="products-showcase-link">View Details <span aria-hidden="true">→</span></a>
                </div>
                <div class="products-showcase-card">
                    <div class="products-showcase-card-image">
                        <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=600" alt="PTFE & Filled PTFE Products">
                    </div>
                    <h3>PTFE &amp; Filled PTFE Products</h3>
                    <p>Pure PTFE and filled PTFE components for industrial applications.</p>
                    <a href="product-detail.php?id=5" class="products-showcase-link">View Details <span aria-hidden="true">→</span></a>
                </div>
                <div class="products-showcase-card">
                    <div class="products-showcase-card-image">
                        <img src="https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?w=600" alt="Tank Accessories">
                    </div>
                    <h3>Tank Accessories</h3>
                    <p>Dip pipes, spargers, stirrers and thermowells for vessels.</p>
                    <a href="product-detail.php?id=6" class="products-showcase-link">View Details <span aria-hidden="true">→</span></a>
                </div>
                <!-- duplicate set for seamless scroll -->
                <div class="products-showcase-card">
                    <div class="products-showcase-card-image">
                        <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=600" alt="Lined Pipe">
                    </div>
                    <h3>Lined Pipe</h3>
                    <p>Corrosion-resistant pipework for chemical and process industries.</p>
                    <a href="product-detail.php?id=1" class="products-showcase-link">View Details <span aria-hidden="true">→</span></a>
                </div>
                <div class="products-showcase-card">
                    <div class="products-showcase-card-image">
                        <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=600" alt="Lined Fittings">
                    </div>
                    <h3>Lined Fittings</h3>
                    <p>Full range of lined elbows, tees and reducers for demanding applications.</p>
                    <a href="product-detail.php?id=2" class="products-showcase-link">View Details <span aria-hidden="true">→</span></a>
                </div>
                <div class="products-showcase-card">
                    <div class="products-showcase-card-image">
                        <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=600" alt="Lined Valves">
                    </div>
                    <h3>Lined Valves</h3>
                    <p>ISO certified valves for demanding fluid handling applications.</p>
                    <a href="product-detail.php?id=3" class="products-showcase-link">View Details <span aria-hidden="true">→</span></a>
                </div>
                <div class="products-showcase-card">
                    <div class="products-showcase-card-image">
                        <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=600" alt="Control Lined Valves">
                    </div>
                    <h3>Control Lined Valves</h3>
                    <p>Control valves with PTFE lining for precise flow regulation.</p>
                    <a href="product-detail.php?id=4" class="products-showcase-link">View Details <span aria-hidden="true">→</span></a>
                </div>
                <div class="products-showcase-card">
                    <div class="products-showcase-card-image">
                        <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=600" alt="PTFE & Filled PTFE Products">
                    </div>
                    <h3>PTFE &amp; Filled PTFE Products</h3>
                    <p>Pure PTFE and filled PTFE components for industrial applications.</p>
                    <a href="product-detail.php?id=5" class="products-showcase-link">View Details <span aria-hidden="true">→</span></a>
                </div>
                <div class="products-showcase-card">
                    <div class="products-showcase-card-image">
                        <img src="https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?w=600" alt="Tank Accessories">
                    </div>
                    <h3>Tank Accessories</h3>
                    <p>Dip pipes, spargers, stirrers and thermowells for vessels.</p>
                    <a href="product-detail.php?id=6" class="products-showcase-link">View Details <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </div>
        <button type="button" class="products-showcase-next" id="products-showcase-next" aria-label="Next products">›</button>
    </div>
</section>

<section class="section industries-serve">
    <div class="container">
        <p class="industries-serve-label">WORK SERVICE</p>
        <h2 class="section-title industries-serve-title">Industries We Serve</h2>
        <div class="industries-scroller">
            <button type="button" class="industries-nav industries-nav-prev" id="industries-prev" aria-label="Previous industries">‹</button>
            <div class="industries-track-wrap" id="industries-track-wrap">
                <div class="industries-grid industries-track" id="industries-track">
                    <div class="industry-card">
                        <div class="industry-card-bg" style="background-image: url('https://images.unsplash.com/photo-1581090700227-1e37b190418e?w=800');"></div>
                        <div class="industry-card-overlay"></div>
                        <div class="industry-card-content">
                            <div class="industry-card-icon" aria-hidden="true">🏭</div>
                            <span class="industry-card-label">Chemical Process Industries</span>
                        </div>
                    </div>
                    <div class="industry-card">
                        <div class="industry-card-bg" style="background-image: url('https://images.unsplash.com/photo-1580915411954-282cb1c9c450?w=800');"></div>
                        <div class="industry-card-overlay"></div>
                        <div class="industry-card-content">
                            <div class="industry-card-icon" aria-hidden="true">🥛</div>
                            <span class="industry-card-label">Dairy &amp; Food Processing</span>
                        </div>
                    </div>
                    <div class="industry-card">
                        <div class="industry-card-bg" style="background-image: url('https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=800');"></div>
                        <div class="industry-card-overlay"></div>
                        <div class="industry-card-content">
                            <div class="industry-card-icon" aria-hidden="true">💧</div>
                            <span class="industry-card-label">Waste Water Treatment Plants</span>
                        </div>
                    </div>
                    <div class="industry-card">
                        <div class="industry-card-bg" style="background-image: url('https://images.unsplash.com/photo-1581090700227-1e37b190418e?w=800');"></div>
                        <div class="industry-card-overlay"></div>
                        <div class="industry-card-content">
                            <div class="industry-card-icon" aria-hidden="true">💻</div>
                            <span class="industry-card-label">High Purity Semiconductor</span>
                        </div>
                    </div>
                    <div class="industry-card">
                        <div class="industry-card-bg" style="background-image: url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=800');"></div>
                        <div class="industry-card-overlay"></div>
                        <div class="industry-card-content">
                            <div class="industry-card-icon" aria-hidden="true">🌾</div>
                            <span class="industry-card-label">Agrochemical Industry</span>
                        </div>
                    </div>
                    <div class="industry-card">
                        <div class="industry-card-bg" style="background-image: url('https://images.unsplash.com/photo-1581090700227-1e37b190418e?w=800');"></div>
                        <div class="industry-card-overlay"></div>
                        <div class="industry-card-content">
                            <div class="industry-card-icon" aria-hidden="true">⚗</div>
                            <span class="industry-card-label">Chloro-Alkali Manufacturing</span>
                        </div>
                    </div>
                    <div class="industry-card">
                        <div class="industry-card-bg" style="background-image: url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800');"></div>
                        <div class="industry-card-overlay"></div>
                        <div class="industry-card-content">
                            <div class="industry-card-icon" aria-hidden="true">🧪</div>
                            <span class="industry-card-label">Pesticides, Paper &amp; Pulp</span>
                        </div>
                    </div>
                    <div class="industry-card">
                        <div class="industry-card-bg" style="background-image: url('https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?w=800');"></div>
                        <div class="industry-card-overlay"></div>
                        <div class="industry-card-content">
                            <div class="industry-card-icon" aria-hidden="true">🛢</div>
                            <span class="industry-card-label">Refining &amp; Petrochemical</span>
                        </div>
                    </div>
                    <div class="industry-card">
                        <div class="industry-card-bg" style="background-image: url('https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800');"></div>
                        <div class="industry-card-overlay"></div>
                        <div class="industry-card-content">
                            <div class="industry-card-icon" aria-hidden="true">⚡</div>
                            <span class="industry-card-label">Nuclear &amp; Power Generation</span>
                        </div>
                    </div>
                    <div class="industry-card">
                        <div class="industry-card-bg" style="background-image: url('https://images.unsplash.com/photo-1582719471384-894fbb16e074?w=800');"></div>
                        <div class="industry-card-overlay"></div>
                        <div class="industry-card-content">
                            <div class="industry-card-icon" aria-hidden="true">💊</div>
                            <span class="industry-card-label">Pharma &amp; Biotech Plants</span>
                        </div>
                    </div>
                    <div class="industry-card">
                        <div class="industry-card-bg" style="background-image: url('https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?w=800');"></div>
                        <div class="industry-card-overlay"></div>
                        <div class="industry-card-content">
                            <div class="industry-card-icon" aria-hidden="true">⛽</div>
                            <span class="industry-card-label">Oil &amp; Petrochemical</span>
                        </div>
                    </div>
                </div>
            </div>
            <button type="button" class="industries-nav industries-nav-next" id="industries-next" aria-label="Next industries">›</button>
        </div>
    </div>
</section>

<section class="section section-dark infrastructure-preview">
    <div class="container">
        <div class="infra-preview-grid">
            <div class="infra-preview-content">
                <h2>World-Class Infrastructure</h2>
                <p>Our facilities are equipped with dedicated processing lines, independent quality control laboratories, and a full engineering team. We process both melt and fine polymers for a complete range of lined products and extruded components.</p>
                <a href="infrastructure.php" class="btn btn-primary">View Our Facilities</a>
            </div>
            <div class="infra-preview-image">
                <img src="https://images.unsplash.com/photo-1565793298595-6a879b1d9492?w=800" alt="Our facility">
            </div>
        </div>
    </div>
</section>

<section class="section clients-slider">
    <div class="container">
        <p class="clients-label">OUR CLIENTS</p>
        <h2 class="section-title">Trusted by Industry Leaders</h2>
    </div>
    <div class="clients-track-wrap">
        <div class="clients-track">
            <div class="client-logo"><span>BuildTech Ltd</span></div>
            <div class="client-logo"><span>CityWorks</span></div>
            <div class="client-logo"><span>DuraPipe Inc</span></div>
            <div class="client-logo"><span>EnviroSystems</span></div>
            <div class="client-logo"><span>FlowMaster</span></div>
            <div class="client-logo"><span>GreenPipe Co</span></div>
            <div class="client-logo"><span>HydroTech</span></div>
            <!-- duplicate set for seamless scrolling -->
            <div class="client-logo"><span>BuildTech Ltd</span></div>
            <div class="client-logo"><span>CityWorks</span></div>
            <div class="client-logo"><span>DuraPipe Inc</span></div>
            <div class="client-logo"><span>EnviroSystems</span></div>
            <div class="client-logo"><span>FlowMaster</span></div>
            <div class="client-logo"><span>GreenPipe Co</span></div>
            <div class="client-logo"><span>HydroTech</span></div>
        </div>
    </div>
</section>

<section class="section cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Partner With Us</h2>
            <p>Join industry leaders who rely on our engineered solutions. Get in touch for quotes, technical support, or to discuss your project requirements.</p>
            <a href="contact.php" class="btn btn-light">Contact Us Today</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
