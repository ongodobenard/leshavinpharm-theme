<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_footer', function () {
    ?>
<style id="lp-ui4">
/* menu button: bold lines, square corners as in the original design */
html body #lphHamburgerBtn{border-radius:0!important}
html body #lphHamburgerBtn span{width:24px;height:3.5px;border-radius:2px}

/* hero slider grows with its text, so the buttons keep a bottom margin */
@media(max-width:900px){
html body .lp-hero2{display:grid;grid-template-columns:minmax(0,1fr);height:auto!important;min-height:0!important}
html body .lp-hero2-slide{position:relative;inset:auto;grid-area:1/1;min-height:300px;display:grid}
html body .lp-hero2-slide:not(.active){pointer-events:none}
html body .lp-hero2-slide img{position:absolute;inset:0;width:100%;height:100%}
html body .lp-hero2-content{position:relative;height:auto;max-width:100%;justify-content:flex-start;padding:24px 20px 76px}
html body .lp-hero2-btns{margin-bottom:0}
}
</style>
    <?php
}, 102 );