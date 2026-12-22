<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_footer', function () {
    ?>
<style id="lp-ui4">
/* menu button: bold lines, square corners as in the original design */
html body #lphHamburgerBtn{border-radius:0!important}
html body #lphHamburgerBtn span{width:24px;height:3.5px;border-radius:2px}

</style>
    <?php
}, 102 );