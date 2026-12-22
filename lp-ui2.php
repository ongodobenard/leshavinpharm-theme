<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_footer', function () {
    $license = get_option( 'leshavin_ppb_license', 'PPB/L/9875' );
    ?>
<style id="lp-ui2">
@media(min-width:961px){
html body .site-footer .foot-license-wrap,html body .site-footer .foot-map-wrap{display:none!important}
}
html body :is(.ab-trust-icon,.ab-stat-icon,.ab-offer-icon,.ab-value-icon,.ab-why-icon,.lc-info-icon){background:transparent!important;border:1.5px solid #125a94!important;color:#125a94!important;border-radius:10px!important}
.lp-ico{flex-shrink:0;vertical-align:-.125em}

/* shop: category and sorting side by side */
@media(max-width:700px){
html body .lp-shop-toolbar .lp-shop-filters{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;width:100%}
html body .lp-shop-filters .lp-shop-select{width:100%;min-width:0;max-width:100%;font-size:12px}
}

/* sliding WhatsApp Us label */
html body .fab-whatsapp .fab-tip{display:block!important;opacity:1!important;visibility:visible!important;font-weight:700;animation:lp-slide 1.6s ease-in-out infinite alternate}
@keyframes lp-slide{from{transform:translate(-20px,-50%);opacity:.55}to{transform:translate(0,-50%);opacity:1}}

/* licence pop-up */
#lp-lic{position:fixed;left:50%;top:60px;z-index:997;transform:translate(-50%,-50%) scale(.92);width:max-content;max-width:92vw;box-sizing:border-box;padding:10px 18px;background:#0e2358;color:#fff;border:2px solid #8dc63f;border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,.25);font:700 clamp(12px,3.4vw,15px)/1.4 Inter,sans-serif;text-align:center;pointer-events:none;opacity:0;visibility:hidden;transition:opacity .4s,transform .4s,visibility .4s}
#lp-lic.on{opacity:1;visibility:visible;transform:translate(-50%,-50%) scale(1)}
#lp-lic i{color:#8dc63f;margin-right:7px}
@media(prefers-reduced-motion:reduce){html body .fab-whatsapp .fab-tip{animation:none;transform:translateY(-50%)}#lp-lic{transition:none}}
html body .fab-whatsapp{animation:lp-pulse 1.6s ease-out infinite}
@keyframes lp-pulse{0%{box-shadow:0 0 0 0 rgba(37,211,102,.75)}70%{box-shadow:0 0 0 18px rgba(37,211,102,0)}100%{box-shadow:0 0 0 0 rgba(37,211,102,0)}}
@media(prefers-reduced-motion:reduce){html body .fab-whatsapp{animation:none}}
</style>
<div id="lp-lic" role="status"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i>PPB Licence No: <?php echo esc_html( $license ); ?></div>
<script>
(function(){
  var box = document.getElementById('lp-lic'), head = document.querySelector('.lph-header');
  function show(){
    var r = head ? head.getBoundingClientRect() : null;
    box.style.top = (r && r.bottom > 60 ? r.top + r.height / 2 : 40) + 'px';
    box.classList.add('on');
  }
  function hide(){ box.classList.remove('on'); }
  /* 3 times per page view, 10 seconds each, 3 seconds apart */
  setTimeout(show, 500);
  setTimeout(hide, 10500);
  setTimeout(show, 13500);
  setTimeout(hide, 23500); setTimeout(show, 26500); setTimeout(hide, 36500);
})();
</script>
    <?php
}, 100 );