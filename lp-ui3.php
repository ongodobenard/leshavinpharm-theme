<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_footer', function () {
    ?>
<style id="lp-ui3">
/* Change these numbers to fine-tune the sizes */
:root{--lp-root:112.5%;--lp-name:16px;--lp-price:17px;--lp-cat:12.5px;--lp-btn:13px}
@media(max-width:700px){:root{--lp-name:14.5px;--lp-price:15.5px;--lp-cat:11.5px;--lp-btn:12px}}

/* every rem-based size on the site grows with this */
html{font-size:var(--lp-root)!important}
body{font-size:1rem}

/* product cards: bigger text, nothing cut off */
html body div :is(.lp-p-name,.lp-disc-name,.lp-trend-name,.lp-shop-name,.lp-pd-r-name){font-size:var(--lp-name)!important;line-height:1.35!important;display:block!important;-webkit-line-clamp:unset!important;line-clamp:unset!important;overflow:visible!important;white-space:normal!important;text-overflow:clip!important;height:auto!important;max-height:none!important;overflow-wrap:anywhere}
html body div :is(.lp-p-cat,.lp-disc-cat,.lp-trend-cat,.lp-shop-cat,.lp-pd-r-cat){font-size:var(--lp-cat)!important;white-space:normal!important;overflow:visible!important;overflow-wrap:anywhere}
html body div :is(.lp-p-price,.lp-disc-price,.lp-trend-price,.lp-shop-price-cur,.lp-pd-r-price){font-size:var(--lp-price)!important;white-space:normal!important;overflow:visible!important}
html body div :is(.lp-p-price-row,.lp-p-price-wrap,.lp-shop-price-row){flex-wrap:wrap!important}
html body div .lp-shop-desc{display:block!important;-webkit-line-clamp:unset!important;overflow:visible!important;font-size:.85rem}
html body div :is(.lp-p-card,.lp-disc-card,.lp-trend-card,.lp-shop-card,.lp-pd-r-card){height:auto;min-width:0;overflow:visible!important}

/* card buttons wrap onto a second line instead of being clipped */
html body div :is(.lp-p-btn-cart,.lp-p-btn-rx,.lp-p-btn-wa,.lp-disc-btn-cart,.lp-disc-btn-rx,.lp-disc-btn-wa,.lp-trend-btn-cart,.lp-trend-btn-rx,.lp-trend-btn-wa,.lp-shop-btn-cart,.lp-shop-btn-rx,.lp-shop-btn-wa,.lp-pd-r-btn-cart,.lp-pd-r-btn-rx,.lp-pd-r-btn-wa){font-size:var(--lp-btn)!important;line-height:1.25!important;white-space:normal!important;height:auto!important;min-height:38px;width:100%;min-width:0!important;padding:8px 4px!important;box-sizing:border-box;text-align:center;flex-wrap:wrap;overflow:visible!important}

/* wider trending cards so the larger text has room */
@media(min-width:701px){html body .lp-trend-left{grid-template-columns:repeat(auto-fill,minmax(190px,1fr))}}
</style>
    <?php
}, 101 );