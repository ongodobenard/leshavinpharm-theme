<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_footer', function () {
    ?>
<style id="lp-ui12">
/* desktop: 3 trending products, banner the same height as the cards */
@media(min-width:1101px){
html body .lp-trend-wrap{grid-template-columns:minmax(0,2fr) minmax(0,1fr)!important;align-items:stretch!important}
html body .lp-trend-left{grid-template-columns:repeat(3,minmax(0,1fr))!important;align-items:stretch!important}
html body .lp-trend-left .lp-trend-card:nth-child(n+4){display:none!important}
html body .lp-trend-banner{height:auto!important;min-height:0!important;align-self:stretch;background-size:cover!important;background-position:center!important;background-repeat:no-repeat!important}
}

/* desktop: 8 FAQs, 2 columns x 4 rows, side panel the same height */
@media(min-width:1001px){
html body .lp-faq-grid{align-items:stretch}
html body .lp-faq-list{grid-template-columns:repeat(2,minmax(0,1fr));align-content:start;align-items:start}
html body .lp-faq-list .lp-faq-item:nth-child(n+9){display:none!important}
html body .lp-faq-list summary{min-height:76px;box-sizing:border-box}
html body .lp-faq-side{padding:22px 24px}
}
</style>
    <?php
}, 110 );