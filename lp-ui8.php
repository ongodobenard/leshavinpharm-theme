<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_footer', function () {
    ?>
<style id="lp-ui8">
/* product page on desktop: two balanced columns, no empty third column */
@media(min-width:901px){
html body .lp-pd-layout{grid-template-columns:minmax(0,5fr) minmax(0,6fr);gap:44px;align-items:start}
html body .lp-pd-gallery{position:sticky;top:80px}
html body .lp-pd-main-img{height:clamp(320px,calc(100vh - 280px),520px)}
html body .lp-pd-gallery .lp-pd-thumbs{justify-content:center}
html body .lp-pd-gallery .lp-pd-sidebar{display:block;margin-top:14px}
html body .lp-pd-gallery .lp-pd-sidebar-widget{display:flex;align-items:center;justify-content:center;gap:14px;flex-wrap:wrap;padding:12px 16px;margin:0 0 10px}
html body .lp-pd-gallery :is(.lp-pd-sidebar-title,.lp-pd-share-row){margin:0}
html body .lp-pd-gallery .lp-pd-sidebar-sub{display:none}
html body .lp-pd-info{min-width:0}
}
</style>
<script>
(function(){
  /* move "Share this product" under the photos on desktop, back again on small screens */
  var layout = document.querySelector('.lp-pd-layout'),
      gallery = document.querySelector('.lp-pd-gallery'),
      side = document.querySelector('.lp-pd-sidebar');
  if (!layout || !gallery || !side) return;
  var wide = window.matchMedia('(min-width:901px)');
  function place(){ (wide.matches ? gallery : layout).appendChild(side); }
  wide.addEventListener('change', place);
  place();
})();
</script>
    <?php
}, 106 );