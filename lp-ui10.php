<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_footer', function () {
    ?>
<style id="lp-ui10">
/* QTY, main button and wishlist share one row; WhatsApp sits full width below */
html body .lp-pd-info :is(.lp-pd-action-row,.lp-pd-btn-wa){max-width:620px}
html body .lp-pd-info .lp-pd-action-row{flex-wrap:nowrap;align-items:stretch;gap:10px}
html body .lp-pd-action-row .lp-pd-qty-row{margin:0;gap:8px;flex:0 0 auto;flex-wrap:nowrap}
html body .lp-pd-action-row :is(.lp-pd-btn-cart,.lp-pd-btn-rx){flex:1 1 0;min-width:0;white-space:normal;line-height:1.2}
html body .lp-pd-action-row :is(.lp-pd-btn-cart,.lp-pd-btn-rx) span{white-space:normal;overflow:visible;text-overflow:clip}
html body .lp-pd-action-row .lp-pd-wish-btn{flex:0 0 48px;width:48px;height:auto;min-height:48px}
@media(max-width:600px){
html body .lp-pd-info .lp-pd-action-row{gap:6px}
html body .lp-pd-action-row .lp-pd-qty-row{gap:5px}
html body .lp-pd-action-row .lp-pd-qty-label{font-size:.7rem}
html body .lp-pd-action-row .lp-pd-qty-btn{width:30px;height:46px}
html body .lp-pd-action-row .lp-pd-qty-input{width:34px;height:46px;padding:0;border-radius:0!important}
html body .lp-pd-action-row :is(.lp-pd-btn-cart,.lp-pd-btn-rx){font-size:.64rem;padding:8px 5px;gap:4px}
html body .lp-pd-action-row .lp-pd-wish-btn{flex-basis:40px;width:40px}
}
</style>
<script>
(function(){
  var row = document.querySelector('.lp-pd-action-row'), qty = document.querySelector('.lp-pd-qty-row');
  /* products with options keep WooCommerce's own quantity box */
  if (row && qty && row.querySelector('.lp-pd-btn-cart,.lp-pd-btn-rx')) row.insertBefore(qty, row.firstChild);
})();
</script>
    <?php
}, 108 );