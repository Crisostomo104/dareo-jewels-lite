<div class="detail-wrap">
    <p class="eyebrow" data-en="CONTACT" data-tl="MAKIPAG-UGNAYAN">CONTACT</p><h1 data-en="Get in touch" data-tl="Makipag-ugnayan sa amin">Get in touch</h1>
    <?php $messenger = Database::setting('messenger'); ?>
    <?php if ($messenger !== '' && filter_var($messenger, FILTER_VALIDATE_URL)): ?>
        <p class="muted" data-en="Message us on Messenger:" data-tl="Mag-message sa amin sa Messenger:">Message us on Messenger:</p>
        <a class="btn btn-gold" href="<?= e($messenger) ?>" target="_blank" rel="noopener noreferrer" data-en="Open Messenger ↗" data-tl="Buksan ang Messenger ↗">Open Messenger ↗</a>
    <?php else: ?>
        <p class="muted" data-en="Messenger link is not configured yet." data-tl="Hindi pa naka-set ang Messenger link.">Messenger link is not configured yet.</p>
    <?php endif; ?>
</div>
