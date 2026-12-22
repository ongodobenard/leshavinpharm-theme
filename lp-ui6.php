<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_footer', function () {
    ?>
<style id="lp-ui6">
/* bigger logo in the mobile sidebar */
html body .lph-mnav .lph-mnav-brand img{height:54px!important;max-width:220px!important}

/* Elementor Pro "stacked" icon style on About Us and Contact */
html body :is(.ab-trust-icon,.ab-stat-icon,.ab-offer-icon,.ab-value-icon,.ab-why-icon,.ab-cta-icon,.lc-info-icon){width:56px!important;height:56px!important;flex-shrink:0;display:flex;align-items:center;justify-content:center;background:#125a94!important;border:0!important;border-radius:10px!important;color:#fff!important;box-shadow:0 8px 18px rgba(18,90,148,.28);transition:background .2s,transform .2s}
html body :is(.ab-trust-icon,.ab-stat-icon,.ab-offer-icon,.ab-value-icon,.ab-why-icon,.ab-cta-icon,.lc-info-icon) i{font-size:24px!important;color:#fff!important}
html body .ab-cta-icon{background:#6ea82e!important}
html body :is(.ab-stat-icon,.ab-offer-icon,.ab-value-icon,.ab-why-icon,.lc-info-icon):hover{background:#6ea82e!important;transform:translateY(-3px)}
</style>
    <?php
}, 104 );