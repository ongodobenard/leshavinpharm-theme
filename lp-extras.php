<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function lp_x_has_seo_plugin() {
    return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

add_filter( 'document_title_separator', function () { return '|'; } );

add_action( 'wp_head', function () {
    ?>
<style id="lp-x">
.lp-hero2-slide[data-i="0"] img{filter:brightness(.68)}
@media(max-width:700px){
html body .lp-prod-grid,html body .lp-shop-grid:not(.list-view),html body .lp-pd-related-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:10px!important}
html body .lp-prod-grid>*,html body .lp-shop-grid>*,html body .lp-pd-related-grid>*{min-width:0!important}
.lp-prod-grid img,.lp-shop-grid img,.lp-pd-related-grid img{max-width:100%}
html body :is(.lp-prod-grid,.lp-shop-grid,.lp-pd-related-grid) :is(a,button)[class*="btn"]{font-size:11px!important;padding-left:4px!important;padding-right:4px!important;white-space:normal!important;min-width:0!important}
html body :is(.lp-prod-grid,.lp-shop-grid,.lp-pd-related-grid) :is(h2,h3,h4){font-size:13px!important;line-height:1.35!important;overflow-wrap:anywhere}
}
.lp-x-faq{max-width:1200px;margin:32px auto;padding:0 16px}
.lp-x-faq div{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;align-items:start}
.lp-x-faq details{border:1px solid #dbe6f0;border-radius:10px;padding:14px 16px;background:#fff}
.lp-x-faq summary{cursor:pointer;font-weight:700}
@media(max-width:700px){.lp-x-faq div{grid-template-columns:1fr}}
</style>
    <?php
    if ( is_front_page() || lp_x_has_seo_plugin() ) { return; }
    $name = get_bloginfo( 'name' );
    $desc = '';
    if ( is_singular() ) {
        $post = get_queried_object();
        $desc = wp_strip_all_tags( strip_shortcodes( $post->post_excerpt ? $post->post_excerpt : $post->post_content ) );
        if ( function_exists( 'is_product' ) && is_product() ) { $desc = 'Buy ' . get_the_title() . ' online in Kenya from ' . $name . '. ' . $desc; }
    } elseif ( function_exists( 'is_product_category' ) && is_product_category() ) {
        $desc = 'Shop ' . single_term_title( '', false ) . ' in Kenya at ' . $name . ', a Nairobi online pharmacy with delivery across the country.';
    } elseif ( function_exists( 'is_shop' ) && is_shop() ) {
        $desc = 'Shop medicines, skincare and health products online in Kenya from ' . $name . ' in Nairobi.';
    }
    if ( ! trim( $desc ) ) { $desc = get_the_title() . ' | ' . $name . ', online pharmacy in Nairobi, Kenya.'; }
    $desc = wp_html_excerpt( trim( preg_replace( '/\s+/', ' ', $desc ) ), 155, '...' );
    $title = wp_get_document_title();
    echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    if ( is_singular() && has_post_thumbnail() ) { echo '<meta property="og:image" content="' . esc_url( get_the_post_thumbnail_url( null, 'large' ) ) . '">' . "\n"; }
}, 99 );

/* questions and answers on the shop and category pages */
add_action( 'get_footer', function () {
    if ( ! function_exists( 'is_shop' ) || ! ( is_shop() || is_product_category() ) ) { return; }
    $faq = array(
        'Can I buy medicine online in Kenya?' => 'Yes, you can order from our online shop. Prescription medicines need a valid prescription checked by a pharmacist.',
        'How do I send a prescription?' => 'Use the Submit Prescription page to upload a clear copy of your prescription.',
        'Do you deliver outside Nairobi?' => 'Yes, we deliver across Kenya. Ask us to confirm the cost and time for your area.',
        'How do I ask about a product?' => 'Contact us through the Contact page or WhatsApp and our team will help.',
    );
    $schema = array();
    echo '<section class="lp-x-faq"><h2>Online pharmacy questions</h2><div>';
    foreach ( $faq as $q => $a ) {
        echo '<details name="lpx"><summary>' . esc_html( $q ) . '</summary><p>' . esc_html( $a ) . '</p></details>';
        $schema[] = array( '@type' => 'Question', 'name' => $q, 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $a ) );
    }
    echo '</div></section>';
    echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $schema ) ) . '</script>';
} );