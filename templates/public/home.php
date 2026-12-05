<section class="home-hero">
    <div class="home-hero-inner">
        <p class="eyebrow" data-en="THE GOLD COLLECTION" data-tl="ANG KOLEKSYON NG GINTO">THE GOLD COLLECTION</p>
        <h1><span data-en="Small treasures," data-tl="Mumunting yaman,">Small treasures,</span><br><em data-en="forever yours." data-tl="habambuhay na sa iyo.">forever yours.</em></h1>
        <p data-en="Gold jewelry for everyday moments and life's most meaningful occasions. Browse the collection, then message us about the piece you love." data-tl="Gintong alahas para sa araw-araw at sa mga pinakamahalagang okasyon. Tingnan ang koleksyon, at mag-message sa amin tungkol sa napili mong piraso.">Gold jewelry for everyday moments and life's most meaningful occasions. Browse the collection, then message us about the piece you love.</p>
        <a class="btn btn-gold" href="<?= e(url('collection')) ?>"><span data-en="Explore the collection" data-tl="Tingnan ang koleksyon">Explore the collection</span> <span aria-hidden="true">↘</span></a>
    </div>
    <img class="home-hero-mark-img" src="<?= e(url('assets/logo/dareo-logo-w-tagline.png')) ?>" alt="" aria-hidden="true">
</section>

<section class="home-featured" aria-labelledby="featured-heading">
    <div class="section-head">
        <div>
            <p class="eyebrow" data-en="HAND-PICKED" data-tl="PILING-PILI">HAND-PICKED</p>
            <h2 id="featured-heading" data-en="Pieces worth keeping" data-tl="Mga pirasong sulit ingatan">Pieces worth keeping</h2>
        </div>
        <a class="btn btn-ghost" href="<?= e(url('collection')) ?>" data-en="View all pieces →" data-tl="Tingnan lahat ng piraso →">View all pieces →</a>
    </div>
    <div class="product-grid">
        <?php foreach ($featured as $product): ?>
            <?php $images = json_decode((string) $product['images'], true); ?>
            <a class="product-card" href="<?= e(url('p/' . (int) $product['id'])) ?>">
                <div class="product-image">
                    <?php if (is_array($images) && $images !== []): ?>
                        <img src="<?= e(url('assets/uploads/' . $images[0])) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
                    <?php else: ?>
                        <span class="placeholder" aria-hidden="true">◇</span>
                    <?php endif; ?>
                    <span class="status-pill" data-en="Available" data-tl="Available pa">Available</span>
                </div>
                <p class="card-category"><?= e($product['category']) ?></p>
                <h3><?= e($product['name']) ?></h3>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="home-note">
    <p class="eyebrow" data-en="PERSONAL SERVICE" data-tl="PERSONAL NA SERBISYO">PERSONAL SERVICE</p>
    <h2 data-en="Questions about a piece?" data-tl="May tanong tungkol sa isang piraso?">Questions about a piece?</h2>
    <p data-en="Every item in the collection is shown with photos and details. Pick the one you like and continue to Messenger from its page — no account needed." data-tl="Bawat alahas sa koleksyon ay may larawan at detalye. Piliin ang gusto mo at magpatuloy sa Messenger mula sa page nito — hindi kailangan ng account.">Every item in the collection is shown with photos and details. Pick the one you like and continue to Messenger from its page — no account needed.</p>
    <a class="btn btn-outline" href="<?= e(url('contact')) ?>" data-en="Contact us" data-tl="Makipag-ugnayan">Contact us</a>
</section>
