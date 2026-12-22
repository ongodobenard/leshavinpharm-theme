<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* live product search: returns matching products while the visitor types */
function lp_live_search() {
    $q = isset( $_GET['q'] ) ? trim( sanitize_text_field( wp_unslash( $_GET['q'] ) ) ) : '';
    if ( $q === '' || ! function_exists( 'wc_get_product' ) ) { wp_send_json( array() ); }

    /* names that START with the typed text come first */
    $order = function ( $sql ) use ( $q ) {
        global $wpdb;
        return $wpdb->prepare( "({$wpdb->posts}.post_title LIKE %s) DESC, {$wpdb->posts}.post_title ASC", $wpdb->esc_like( $q ) . '%' );
    };
    add_filter( 'posts_orderby', $order );
    $found = new WP_Query( array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'has_password'   => false,
        's'              => $q,
        'search_columns' => array( 'post_title' ),
        'posts_per_page' => 30,
        'no_found_rows'  => true,
        'tax_query'      => array( array(
            'taxonomy' => 'product_visibility',
            'field'    => 'name',
            'terms'    => 'exclude-from-search',
            'operator' => 'NOT IN',
        ) ),
    ) );
    remove_filter( 'posts_orderby', $order );

    $out = array();
    foreach ( $found->posts as $post ) {
        $p = wc_get_product( $post->ID );
        if ( ! $p ) { continue; }
        $price = $p->get_price();
        $out[] = array(
            'name'  => html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ),
            'url'   => get_permalink( $post ),
            'price' => $price === '' ? '' : 'KSh ' . number_format( (float) $price, 2 ),
            'img'   => (string) get_the_post_thumbnail_url( $post, 'thumbnail' ),
        );
    }
    wp_send_json( $out );
}
add_action( 'wp_ajax_lp_live_search', 'lp_live_search' );
add_action( 'wp_ajax_nopriv_lp_live_search', 'lp_live_search' );

add_action( 'wp_footer', function () {
    ?>
<style id="lp-ui13">
.lp-live{position:fixed;z-index:1000000;background:#fff;border:1.5px solid #e4e9ef;border-radius:8px;box-shadow:0 14px 36px rgba(18,90,148,.2);overflow-y:auto;overscroll-behavior:contain;-webkit-overflow-scrolling:touch;scrollbar-width:thin;scrollbar-color:#8dc63f #eaf0f5;box-sizing:border-box}
.lp-live[hidden]{display:none}
.lp-live a{display:flex;align-items:center;gap:10px;padding:8px 12px;text-decoration:none;color:#1c2b3a;border-bottom:1px solid #eef2f6;font:600 .82rem/1.3 Inter,sans-serif}
.lp-live a:hover,.lp-live a.on{background:#eaf3fb}
.lp-live img,.lp-live .lp-live-ph{width:42px;height:42px;object-fit:contain;flex:0 0 42px;background:#f7f9fb;border-radius:5px}
.lp-live .lp-live-name{flex:1;min-width:0}
.lp-live .lp-live-price{color:#125a94;font-weight:800;white-space:nowrap;font-size:.76rem}
.lp-live .lp-live-msg{padding:12px;font:500 .82rem Inter,sans-serif;color:#6b7c8f}
.lp-live a.lp-live-all{justify-content:center;color:#125a94;border-bottom:0}
</style>
<script>
(function(){
  var ajax = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
  document.querySelectorAll('.lph-search-input').forEach(function (input) {
    var form = input.form;
    if (!form) return;
    var box = document.createElement('div'), timer, ctrl, at = -1;
    box.className = 'lp-live';
    box.hidden = true;
    document.body.appendChild(box);
    input.setAttribute('autocomplete', 'off');

    function place() {
      var r = form.getBoundingClientRect();
      box.style.left = r.left + 'px';
      box.style.width = r.width + 'px';
      box.style.top = (r.bottom + 4) + 'px';
      box.style.maxHeight = Math.max(160, Math.min(420, (window.visualViewport ? window.visualViewport.height : window.innerHeight) - r.bottom - 16)) + 'px';
    }
    function hide() { box.hidden = true; at = -1; }
    function add(tag, cls, text, parent) {
      var el = document.createElement(tag);
      el.className = cls;
      el.textContent = text;
      parent.appendChild(el);
      return el;
    }
    function open() { place(); box.hidden = false; }
    function show(list, q) {
      box.textContent = '';
      at = -1;
      if (!list.length) add('div', 'lp-live-msg', 'No products found for "' + q + '"', box);
      list.forEach(function (p) {
        var a = add('a', '', '', box);
        a.href = p.url;
        if (p.img) { var i = add('img', '', '', a); i.src = p.img; i.alt = ''; }
        else add('span', 'lp-live-ph', '', a);
        add('span', 'lp-live-name', p.name, a);
        add('span', 'lp-live-price', p.price, a);
      });
      if (list.length) {
        var all = add('a', 'lp-live-all', 'See all results', box);
        all.href = form.action + '?post_type=product&s=' + encodeURIComponent(q);
      }
      open();
    }
    function search() {
      var q = input.value.trim();
      clearTimeout(timer);
      if (ctrl) ctrl.abort();
      if (!q) { hide(); return; }
      timer = setTimeout(function () {
        ctrl = new AbortController();
        fetch(ajax + '?action=lp_live_search&q=' + encodeURIComponent(q), { signal: ctrl.signal })
          .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
          .then(function (list) { if (input.value.trim() === q) show(list, q); })
          .catch(function (e) { if (e.name !== 'AbortError') hide(); });
      }, 150);
    }
    input.addEventListener('input', search);
    input.addEventListener('focus', search);
    input.addEventListener('keydown', function (e) {
      var links = box.querySelectorAll('a');
      if (e.key === 'Escape') { hide(); return; }
      if (box.hidden || !links.length) return;
      if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        e.preventDefault();
        if (at < 0) at = e.key === 'ArrowDown' ? 0 : links.length - 1;
        else at = (at + (e.key === 'ArrowDown' ? 1 : -1) + links.length) % links.length;
        links.forEach(function (a, n) { a.classList.toggle('on', n === at); });
        links[at].scrollIntoView({ block: 'nearest' });
      } else if (e.key === 'Enter' && at >= 0) {
        e.preventDefault();
        window.location.href = links[at].href;
      }
    });
    document.addEventListener('click', function (e) {
      if (!box.contains(e.target) && !form.contains(e.target)) hide();
    });
    window.addEventListener('resize', function () { if (!box.hidden) place(); });
    window.addEventListener('scroll', function () { if (!box.hidden) place(); }, { passive: true });
  });
})();
</script>
    <?php
}, 111 );