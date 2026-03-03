<?php
$page_title = 'Photo Gallery | PTFE Industrial Solutions';
$page_description = 'Photos of our facilities, products and projects.';
include 'includes/header.php';

$gallery_images = [
    ['src' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=1200', 'thumb' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=600', 'alt' => 'PTFE lined pipes'],
    ['src' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=1200', 'thumb' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=600', 'alt' => 'Industrial fittings'],
    ['src' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?w=1200', 'thumb' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?w=600', 'alt' => 'Manufacturing facility'],
    ['src' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=1200', 'thumb' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=600', 'alt' => 'Pipe production'],
    ['src' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=1200', 'thumb' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=600', 'alt' => 'Pipe production'],
    ['src' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=1200', 'thumb' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=600', 'alt' => 'Pipe production'],
    ['src' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=1200', 'thumb' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=600', 'alt' => 'Pipe production'],
    ['src' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=1200', 'thumb' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=600', 'alt' => 'Pipe production'],
];
?>

<section class="page-banner">
    <div class="page-banner-overlay"></div>
    <div class="page-banner-content">
        <h1>Photo Gallery</h1>
        <p>Our facilities, products and projects</p>
    </div>
</section>

<section class="section photo-gallery-page">
    <div class="container">
        <h2 class="section-title">Gallery</h2>
        <p class="section-subtitle">Click or tap any image to view full size.</p>
        <div class="gallery-grid" role="list">
            <?php foreach ($gallery_images as $i => $img): ?>
            <div class="gallery-grid-item" role="listitem">
                <button type="button" class="gallery-trigger" data-src="<?php echo htmlspecialchars($img['src']); ?>" data-alt="<?php echo htmlspecialchars($img['alt']); ?>" aria-label="View full size: <?php echo htmlspecialchars($img['alt']); ?>" tabindex="0">
                    <img src="<?php echo htmlspecialchars($img['thumb']); ?>" alt="<?php echo htmlspecialchars($img['alt']); ?>" loading="lazy" width="400" height="300">
                </button>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Lightbox: full image overlay -->
<div class="gallery-lightbox" id="gallery-lightbox" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Image view">
    <div class="gallery-lightbox-backdrop"></div>
    <div class="gallery-lightbox-inner">
        <button type="button" class="gallery-lightbox-close" aria-label="Close">×</button>
        <img class="gallery-lightbox-img" src="" alt="" />
    </div>
</div>

<?php include 'includes/footer.php'; ?>
