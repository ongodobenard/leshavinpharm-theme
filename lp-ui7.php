<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_footer', function () {
    ?>
<style id="lp-ui7">
.lp-shop-desc{display:none!important}

/* product description: use the full width of the box */
html body .woocommerce-tabs .panel :is(div,section,article){margin-left:0!important;margin-right:0!important;padding-left:0!important;padding-right:0!important;width:auto!important;max-width:100%!important;height:auto!important;min-height:0!important}
html body .woocommerce-tabs .panel :is(h2,h3,p):first-child{margin-top:0}
@media(max-width:700px){
html body .lp-pd-tabs-wrap{padding-left:0;padding-right:0}
html body .woocommerce-tabs .panel{padding:16px 12px!important}
}

/* same filled Font Awesome boxes on cart, checkout and terms */
html body :is(.cp-empty-icon,.cp-trust-icon,.ck-panel-head-icon,.tc-trust-icon,.tc-note-icon,.tc-cta-icon){width:48px!important;height:48px!important;flex-shrink:0;display:flex!important;align-items:center;justify-content:center;background:#125a94!important;border:0!important;border-radius:10px!important;color:#fff!important}
html body :is(.cp-empty-icon,.cp-trust-icon,.ck-panel-head-icon,.tc-trust-icon,.tc-note-icon,.tc-cta-icon) i{font-size:21px!important;color:#fff!important;opacity:1!important}
html body .cp-empty-icon{width:72px!important;height:72px!important;margin-left:auto;margin-right:auto}
html body .tc-cta-icon{background:#6ea82e!important}
html body .lp-pd-trust-item i{font-size:22px!important;color:#125a94!important}
</style>
<script>
(function(){
  /* remove blank lines that leave gaps in the product description */
  document.querySelectorAll('.woocommerce-tabs .panel p').forEach(function (p) {
    if (!p.textContent.trim() && !p.querySelector('img,iframe,video,table,input')) p.remove();
  });
  window.lpCartSync = function () {
    fetch('<?php echo esc_url( home_url( '/?wc-ajax=get_refreshed_fragments' ) ); ?>', { method: 'POST', credentials: 'same-origin', cache: 'no-store' })
      .then(function (r) { return r.json(); })
      .then(function (d) {
        var html = d && d.fragments && d.fragments['div.lph-cart-wrap'];
        if (!html) return;
        document.querySelectorAll('.lph-cart-wrap').forEach(function (el) { el.outerHTML = html; });
        if (window.jQuery) window.jQuery(document.body).trigger('wc_fragment_refresh');
      }).catch(function () {});
  };
  /* also runs when someone comes back with the Back button */
  window.addEventListener('pageshow', window.lpCartSync);
})();
</script>
    <?php
}, 105 );