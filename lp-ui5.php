<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_footer', function () {
    ?>
<style id="lp-ui5">
/* first hero slide only (Online Pharmacy Kenya) */
html body #lpHero2 .lp-hero2-slide[data-i="0"] .lp-hero2-content{max-width:680px;justify-content:center;padding-top:0;padding-bottom:28px}
html body #lpHero2 .lp-hero2-slide[data-i="0"] .lp-hero2-label{margin-bottom:8px}
html body #lpHero2 .lp-hero2-slide[data-i="0"] :is(h1,h2){font-size:clamp(1.5rem,2.6vw,2rem);margin-bottom:10px}
html body #lpHero2 .lp-hero2-slide[data-i="0"] .lp-hero2-sub{max-width:460px;margin-bottom:16px}

@media(max-width:700px){
html body #lpHero2 .lp-hero2-slide[data-i="0"] .lp-hero2-content{max-width:100%;justify-content:flex-start;padding:14px 16px 0}
html body #lpHero2 .lp-hero2-slide[data-i="0"] .lp-hero2-label{font-size:.6rem;margin-bottom:4px;line-height:1.3}
html body #lpHero2 .lp-hero2-slide[data-i="0"] :is(h1,h2){font-size:1.05rem;line-height:1.2;margin-bottom:6px}
html body #lpHero2 .lp-hero2-slide[data-i="0"] .lp-hero2-sub{font-size:.7rem;line-height:1.4;max-width:100%;margin-bottom:10px}
html body #lpHero2 .lp-hero2-slide[data-i="0"] .lp-hero2-btns{gap:8px;margin-bottom:0}
html body #lpHero2 .lp-hero2-slide[data-i="0"] .lp-hero2-btns a{padding:7px 12px;font-size:.65rem}
}
</style>
    <?php
}, 103 );