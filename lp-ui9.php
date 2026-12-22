<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_footer', function () {
    ?>
<style id="lp-ui9">
/* product buttons: compact and left aligned under Quantity */
html body .lp-pd-info :is(.lp-pd-action-row,.lp-pd-btn-wa){width:100%;max-width:360px;margin-left:0;margin-right:auto;box-sizing:border-box}
html body .lp-pd-info :is(.lp-pd-btn-cart,.lp-pd-btn-rx){min-width:0;padding-left:10px;padding-right:10px}
html body .lp-pd-info :is(.lp-pd-btn-cart,.lp-pd-btn-rx,.lp-pd-btn-wa){font-size:.76rem;text-align:center;white-space:normal}

/* review form Submit button */
html body .comment-form p.form-submit{background:transparent!important;box-shadow:none!important;border-radius:0!important;padding:0!important;margin:16px 0 0;width:100%;transform:none!important;text-align:left}
html body .comment-form p.form-submit input{display:inline-block;width:auto;min-width:200px;min-height:48px;padding:12px 28px!important;background:#6ea82e!important;color:#fff!important;border:0;border-radius:10px!important;font:600 .9rem/1.2 Oswald,sans-serif!important;letter-spacing:.04em;text-transform:uppercase;cursor:pointer;-webkit-appearance:none;appearance:none}
html body .comment-form p.form-submit input:hover{background:#125a94!important}
@media(max-width:600px){html body .comment-form p.form-submit input{width:100%}}

/* headings written inside a product description */
html body .woocommerce-tabs .panel h1{font-size:1.1rem!important;line-height:1.3!important;margin:6px 0 10px!important}
html body .woocommerce-tabs .panel :is(h2,h3,h4){font-size:1rem!important;line-height:1.3!important;margin:14px 0 8px!important}
html body .woocommerce-tabs .panel :is(h1,h2,h3,h4) *{font-size:inherit!important;line-height:inherit!important}
html body .woocommerce-tabs .panel :is(h1,h2,h3,h4) br{display:none}

/* show the whole cart total in the phone header */
html body .lph-cart-total{max-width:none!important;overflow:visible!important;text-overflow:clip!important;white-space:nowrap}
@media(max-width:600px){html body .lph-cart-total{font-size:.6rem!important;letter-spacing:-.01em}}
</style>
    <?php
}, 107 );