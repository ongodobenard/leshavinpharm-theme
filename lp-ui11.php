<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_footer', function () {
    ?>
<style id="lp-ui11">
@media(max-width:900px){
html body .lp-pd-action-row .lp-pd-qty-label{font-size:.9rem}
}
@media(min-width:901px){
/* category on the left, main button and wishlist in a fixed column on the right */
html body .lp-buy-top{display:grid;grid-template-columns:minmax(0,1fr) 330px;gap:16px;align-items:center;max-width:620px;margin-bottom:12px}
html body .lp-buy-top .lp-pd-meta{margin:0;min-width:0}
html body .lp-buy-top .lp-pd-meta-row{display:flex;align-items:flex-start;gap:8px;margin:0}
html body .lp-buy-top .lp-pd-meta-label{flex:0 0 auto;min-width:0}
html body .lp-buy-top .lp-pd-meta-val{min-width:0;overflow-wrap:anywhere}
html body .lp-buy-cta{display:flex;gap:10px;align-items:stretch;min-width:0}
html body .lp-buy-cta :is(.lp-pd-btn-cart,.lp-pd-btn-rx){flex:1 1 0;min-width:0;min-height:52px;font-size:.76rem;line-height:1.2;text-align:center}
html body .lp-buy-cta .lp-pd-wish-btn{flex:0 0 52px;width:52px;height:auto;min-height:52px}
html body .lp-pd-info .lp-pd-action-row .lp-pd-btn-wa{flex:1 1 0;min-width:0;max-width:none;margin:0}
}
</style>
<script>
(function(){
  var row = document.querySelector('.lp-pd-action-row'),
      meta = document.querySelector('.lp-pd-meta'),
      wa = document.getElementById('lpPdWaBtn');
  if (!row || !meta || !wa) return;
  var main = row.querySelector('.lp-pd-btn-cart,.lp-pd-btn-rx'), heart = row.querySelector('.lp-pd-wish-btn');
  if (!main || !heart) return;
  var mark = document.createComment('category'), top = document.createElement('div'), cta = document.createElement('div');
  meta.parentNode.insertBefore(mark, meta);
  top.className = 'lp-buy-top';
  cta.className = 'lp-buy-cta';
  var wide = window.matchMedia('(min-width:901px)');
  function place(){
    if (wide.matches) {
      cta.append(main, heart);
      top.append(meta, cta);
      row.before(top);
      row.append(wa);
    } else {
      row.append(main, heart);
      row.after(wa);
      mark.after(meta);
      top.remove();
    }
  }
  wide.addEventListener('change', place);
  place();
})();
</script>
    <?php
}, 109 );