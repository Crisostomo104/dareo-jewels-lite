<div class="detail-wrap">
<a class="back-link" href="<?= e(url('collection')) ?>" data-en="← Back to collection" data-tl="← Bumalik sa koleksyon">← Back to collection</a>
<div class="detail-grid">
    <div>
        <div class="product-image large">
            <?php if ($images !== []): ?>
                <img src="<?= e(url('assets/uploads/' . $images[0])) ?>" alt="<?= e($product['name']) ?>" data-photo-popup>
            <?php else: ?>
                <span class="placeholder" aria-hidden="true">◇</span>
            <?php endif; ?>
        </div>
        <?php if (count($images) > 1): ?>
            <div class="thumbnails">
                <?php foreach ($images as $image): ?>
                    <a href="<?= e(url('assets/uploads/' . $image)) ?>" data-photo-popup-link>
                        <img src="<?= e(url('assets/uploads/' . $image)) ?>" alt="<?= e($product['name']) ?> thumbnail">
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?php if ($images !== []): ?>
            <dialog id="photo-popup-dialog" class="photo-popup" aria-label="<?= e($product['name']) ?> full photo">
                <img src="" alt="<?= e($product['name']) ?>">
            </dialog>
        <?php endif; ?>
    </div>
    <div class="detail-info">
        <p class="eyebrow"><?= e($product['category']) ?> · <?= e($product['sku']) ?></p>
        <h1><?= e($product['name']) ?></h1>
        <?php if ($product['karat'] !== '' || $product['grams'] !== ''): ?>
            <p class="muted"><?= e(trim((string) $product['karat'] . ' ' . (string) $product['grams'])) ?></p>
        <?php endif; ?>
        <?php if (trim((string) ($product['description'] ?? '')) !== ''): ?>
        <section class="panel">
            <h2 data-en="Product notes" data-tl="Detalye ng produkto">Product notes</h2>
            <p><?= e($product['description']) ?></p>
        </section>
        <?php endif; ?>
        <section class="panel inquiry">
            <h2 data-en="Interested in this piece?" data-tl="Interesado sa pirasong ito?">Interested in this piece?</h2>
            <?php if ($messenger !== ''): ?>
                <p class="muted" data-en="Message us on Messenger and mention this piece:" data-tl="Mag-message sa amin sa Messenger at banggitin ang pirasong ito:">Message us on Messenger and mention this piece:</p>
                <p class="messenger-url"><?= e($messenger) ?></p>
                <a class="btn btn-gold" href="<?= e($messenger) ?>" target="_blank" rel="noopener noreferrer" data-en="Continue to Messenger ↗" data-tl="Magpatuloy sa Messenger ↗">Continue to Messenger ↗</a>
            <?php else: ?>
                <p class="muted" data-en="Messenger link is not configured yet. Please contact the shop directly." data-tl="Hindi pa naka-set ang Messenger link. Direktang makipag-ugnayan sa tindahan.">Messenger link is not configured yet. Please contact the shop directly.</p>
                <a class="btn btn-outline" href="<?= e(url('contact')) ?>" data-en="Contact us" data-tl="Makipag-ugnayan">Contact us</a>
            <?php endif; ?>
        </section>
    </div>
</div>
</div>
