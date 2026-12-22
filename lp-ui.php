<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_footer', function () {
    ?>
<style id="lp-ui">
/* 10px corners on buttons, pills, arrows and fields */
html body :is(button,.button,input:not([type=radio]):not([type=checkbox]),select,[class*="btn"],[class*="arrow"],[class*="pill"],[class*="badge"],[class*="chip"],[class*="-cta"],[class*="-wish"],.lp-cloud a,.lph-nav-contact>a,.lph-mnav-contact,.lph-mnav-close,.fab-whatsapp){border-radius:10px!important}

/* Font Awesome in place of text symbols */
html body .foot-links a::before{content:"\f105"!important;font-family:"Font Awesome 6 Free";font-weight:900;margin-right:8px}
html body .lp-faq-item summary::after{content:"\f067"!important;font-family:"Font Awesome 6 Free";font-weight:900;border-radius:10px}
html body .lp-faq-item[open] summary::after{content:"\f068"!important}
.lp-x-faq summary{list-style:none;display:flex;justify-content:space-between;gap:10px}
.lp-x-faq summary::-webkit-details-marker{display:none}
.lp-x-faq summary::after{content:"\f078";font-family:"Font Awesome 6 Free";font-weight:900}
.lp-x-faq details[open] summary::after{content:"\f077"}

/* footer social icons in brand colours */
html body .foot-socs{gap:12px}
html body .foot-soc{width:40px;height:40px;border-radius:10px;color:#fff!important}
html body .foot-soc i{font-size:19px}
html body .foot-soc[aria-label="Facebook"]{background:#1877F2}
html body .foot-soc[aria-label="Instagram"]{background:linear-gradient(45deg,#F58529,#DD2A7B 50%,#8134AF 75%,#515BD4)}
html body .foot-soc[aria-label="WhatsApp"]{background:#25D366}

/* footer columns end on the same line */
@media(min-width:961px){
html body .foot-grid{align-items:stretch}
html body .foot-col{display:flex;flex-direction:column}
html body .foot-logo{align-self:flex-start}
html body .foot-socs{margin:auto 0 0}
html body .foot-col>ul{flex:1;justify-content:space-between;margin-bottom:0}
}

@media(max-width:960px){
/* menu logo stays put while the sidebar scrolls; bigger menu text */
html body .lph-mnav-head{position:sticky;top:0;z-index:5}
html body .lph-mnav a.lph-mnav-link,html body .lph-mnav summary,html body .lph-mnav a.lph-mnav-contact{font-size:1.08rem}
html body .lph-mnav .lph-mnav-sub a,html body .lph-mnav-sub-empty{font-size:.98rem}
}

@media(max-width:700px){
/* discounted products: two per slide */
html body .lp-disc-right{padding:16px 12px}
html body .lp-disc-track{gap:10px}
html body .lp-disc-track>.lp-disc-card{flex:0 0 calc((100% - 10px) / 2);min-width:0;padding:8px}
html body .lp-disc-badge{font-size:.55rem;padding:3px 6px}
html body .lp-disc-img{height:110px;margin-top:24px}
html body :is(.lp-disc-btn-cart,.lp-disc-btn-rx,.lp-disc-btn-wa){font-size:.6rem;padding:8px 3px;text-align:center}
/* category pills: two per row */
html body .lp-cloud{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}
html body .lp-cloud a{min-width:0;overflow-wrap:anywhere}
}
</style>
    <?php
}, 99 );