<?php
/**
 * Front Page Template — Leshavin Pharmacy
 * SEO: Leshavin Pharmacy | Affordable Online Pharmacy Kenya
 */

if ( ! defined('ABSPATH') ) { die(); }

/* ══════════════════════════════════════════════════════════════
   SEO — must run BEFORE get_header() so wp_head can output it.
   If you use Yoast or Rank Math, delete the title / description /
   canonical block below and set them in the plugin instead.
   ══════════════════════════════════════════════════════════════ */
$LP_SEO_TITLE = 'Leshavin Pharmacy | Affordable Online Pharmacy in Nairobi, Kenya';
$LP_SEO_DESC  = 'Trusted online pharmacy in Nairobi, Kenya. Genuine, affordable medicines, skin care and vitamins with fast delivery. Upload your prescription or order today.';
$LP_SEO_KEYWORDS = 'online pharmacy Kenya, affordable online pharmacy Nairobi, cheap medicine online Kenya, trusted pharmacy in Nairobi, best pharmacy in Nairobi, top pharmacy in Kenya, licensed pharmacy Kenya, genuine medicines Kenya, buy medicine online Kenya, prescription medicines Nairobi, pharmacy delivery Nairobi, pharmacy near me Nairobi, affordable medicines Kenya, weight management medicines Kenya, best skin care products in Kenya, CeraVe Kenya, vitamins and supplements Kenya, baby care Nairobi, Leshavin Pharmacy';

/* ── OPTIONAL BUSINESS DETAILS ───────────────────────────────
   Fill these in and they appear automatically in the visible SEO
   section, the FAQ and the Google structured data. Leave a value
   empty ('') and that line is simply left out, so no wrong or
   placeholder text is ever shown on the live site.            */
$LP_PPB_LICENSE   = '';   // e.g. 'PPB/F/1234'  (Pharmacy and Poisons Board licence number)
$LP_STREET_ADDRESS = '';  // e.g. 'Building name, Street, Estate'
$LP_HOURS_TEXT    = '';   // e.g. 'Mon to Fri 8am to 6pm, Sat 9am to 2pm'

$lp_phone    = function_exists('leshavin_phone')    ? leshavin_phone()    : '254792331941';
$lp_email    = function_exists('leshavin_email')    ? leshavin_email()    : 'info@leshavinpharmacy.com';
$lp_location = function_exists('leshavin_location') ? leshavin_location() : 'Nairobi, Kenya';
$lp_place    = $LP_STREET_ADDRESS ? $LP_STREET_ADDRESS . ', ' . $lp_location : $lp_location;

$lp_has_seo_plugin = defined( 'WPSEO_VERSION' )
    || defined( 'RANK_MATH_VERSION' )
    || defined( 'AIOSEO_VERSION' )
    || defined( 'SEOPRESS_VERSION' )
    || defined( 'THE_SEO_FRAMEWORK_VERSION' );

if ( ! $lp_has_seo_plugin ) {

    add_filter( 'pre_get_document_title', function ( $title ) use ( $LP_SEO_TITLE ) {
        return is_front_page() ? $LP_SEO_TITLE : $title;
    }, 99 );

    add_action( 'wp_head', function () use ( $LP_SEO_DESC, $LP_SEO_TITLE, $LP_SEO_KEYWORDS ) {
        if ( ! is_front_page() ) return;
        echo '<meta name="description" content="' . esc_attr( $LP_SEO_DESC ) . '">' . "\n";
        echo '<meta name="keywords" content="' . esc_attr( $LP_SEO_KEYWORDS ) . '">' . "\n";
        echo '<link rel="canonical" href="' . esc_url( home_url( '/' ) ) . '">' . "\n";
        echo '<meta property="og:title" content="' . esc_attr( $LP_SEO_TITLE ) . '">' . "\n";
        echo '<meta property="og:description" content="' . esc_attr( $LP_SEO_DESC ) . '">' . "\n";
        echo '<meta property="og:type" content="website">' . "\n";
        echo '<meta property="og:url" content="' . esc_url( home_url( '/' ) ) . '">' . "\n";
    }, 1 );

}

get_header();
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
*, *::before, *::after { box-sizing: border-box; }

:root{
  --lp-blue:#1c75bc;
  --lp-blue-dark:#125a94;
  --lp-blue-pale:#eaf3fb;
  --lp-green:#8dc63f;
  --lp-green-dark:#6ea82e;
  --lp-green-pale:#f2f9e9;
  --lp-red:#e0433b;
  --lp-red-dark:#c53a33;
  --lp-wa:#25d366;
  --lp-wa-dark:#1ebe5a;
  --lp-name-hover:#8dc63f;
  --lp-text:#1c2b3a;
  --lp-text-light:#6b7c8f;
  --lp-border:#e4e9ef;
  --lp-font-head:'Oswald',Arial Narrow,sans-serif;
  --lp-font-body:'Inter',sans-serif;
}
body{font-family:var(--lp-font-body);overflow-x:hidden;}
.lp-wrap{width:100%;max-width:1280px;margin:0 auto;padding:0 40px;box-sizing:border-box;}
.lp-btn-navy,.lp-btn-outline{display:inline-flex;align-items:center;gap:8px;padding:13px 26px;border-radius:6px;font-weight:600;font-size:.85rem;text-decoration:none;font-family:var(--lp-font-head);text-transform:uppercase;letter-spacing:.04em;border:2px solid transparent;transition:opacity .15s,transform .15s;}
.lp-btn-navy{background:var(--lp-blue);color:#fff;}
.lp-btn-navy:hover{opacity:.9;transform:translateY(-1px);}
.lp-btn-outline{border-color:var(--lp-green);color:var(--lp-green-dark);background:#fff;}
.lp-btn-outline:hover{background:var(--lp-green-pale);}

.lp-sec-tag{
  display:inline-block;
  font-family:var(--lp-font-head);
  font-size:.72rem;
  font-weight:600;
  letter-spacing:.1em;
  text-transform:uppercase;
  color:var(--lp-green-dark);
  background:#fff;
  border:1.5px solid var(--lp-border);
  padding:6px 16px;
  border-radius:10px;
  margin-bottom:14px;
}
.lp-sec-title{font-family:var(--lp-font-head);font-size:1.9rem;font-weight:700;text-transform:uppercase;letter-spacing:.02em;color:var(--lp-blue-dark);line-height:1.2;margin:0 0 10px;}
.lp-sec-title span{color:var(--lp-green-dark);}
.lp-sec-hdr{display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:14px;margin-bottom:24px;}
.lp-sec-hdr .lp-sec-title{margin:0;}
.lp-viewall{font-family:var(--lp-font-head);font-size:.8rem;font-weight:600;letter-spacing:.04em;text-transform:uppercase;color:var(--lp-green-dark);text-decoration:none;white-space:nowrap;}

/* HERO — height matched to About Us page's hero media frame (340px desktop /
   280px tablet / 260px mobile / 230px small mobile), giving a little extra
   room so the buttons don't sit flush against the bottom edge/dots */
.lp-hero2{
  position:relative;
  margin:24px 40px 36px;
  height:340px;
  min-height:340px;
  overflow:hidden;
  background:var(--lp-blue-dark);
  border-radius:10px;
  box-shadow:0 18px 40px rgba(18,90,148,.18);
}
.lp-hero2-slide{position:absolute;inset:0;opacity:0;transition:opacity .8s ease;}
.lp-hero2-slide.active{opacity:1;}
.lp-hero2-slide img{width:100%;height:100%;object-fit:cover;object-position:var(--lp-obj-pos,center);display:block;}
/* Overlay opacity reduced so the background image (e.g. product/bag imagery)
   reads more clearly, while keeping enough contrast for the text on top */
.lp-hero2-overlay{position:absolute;inset:0;background:linear-gradient(100deg, rgba(18,90,148,.68) 0%, rgba(18,90,148,.52) 24%, rgba(18,90,148,.26) 44%, rgba(18,90,148,.05) 60%, rgba(18,90,148,0) 74%);}
.lp-hero2-content{position:absolute;top:0;left:0;height:100%;display:flex;flex-direction:column;justify-content:center;padding:0 56px;max-width:540px;z-index:3;box-sizing:border-box;}
.lp-hero2-label{font-family:var(--lp-font-head);color:#d5efb2;font-weight:600;font-size:.75rem;letter-spacing:.16em;text-transform:uppercase;margin-bottom:16px;}
/* h1 on the first slide, h2 on the others — one H1 per page for SEO, same look */
.lp-hero2-content h1,.lp-hero2-content h2{font-family:var(--lp-font-head);text-transform:uppercase;letter-spacing:.01em;color:#fff;font-size:clamp(1.5rem,3.2vw,2.4rem);font-weight:700;margin:0 0 16px;line-height:1.2;text-shadow:0 2px 14px rgba(0,0,0,.25);}
.lp-hero2-sub{color:rgba(255,255,255,.88);font-size:.94rem;line-height:1.6;max-width:390px;margin-bottom:28px;}
.lp-hero2-btns{display:flex;gap:14px;flex-wrap:wrap;}
.lp-hero2-btn-white{display:inline-flex;align-items:center;gap:8px;background:#fff;color:var(--lp-blue-dark);padding:13px 28px;border-radius:10px;font-family:var(--lp-font-head);font-weight:600;font-size:.85rem;text-transform:uppercase;letter-spacing:.03em;text-decoration:none;white-space:nowrap;}
.lp-hero2-btn-ghost{display:inline-flex;align-items:center;gap:8px;background:transparent;color:#fff;border:1.5px solid rgba(255,255,255,.65);padding:12px 26px;border-radius:10px;font-family:var(--lp-font-head);font-weight:600;font-size:.85rem;text-transform:uppercase;letter-spacing:.03em;text-decoration:none;white-space:nowrap;}
.lp-hero2-nav{position:absolute;top:50%;transform:translateY(-50%);width:42px;height:42px;border-radius:50%;border:none;background:rgba(255,255,255,.25);color:#fff;font-size:20px;cursor:pointer;z-index:4;display:flex;align-items:center;justify-content:center;}
.lp-hero2-nav:hover{background:rgba(255,255,255,.4);}
.lp-hero2-prev{left:16px;}.lp-hero2-next{right:16px;}
.lp-hero2-dots{position:absolute;bottom:20px;left:50%;transform:translateX(-50%);display:flex;gap:8px;z-index:4;}
.lp-hero2-dot{width:8px;height:8px;border-radius:50%;border:none;background:rgba(255,255,255,.45);cursor:pointer;padding:0;transition:width .25s,background .25s;}
.lp-hero2-dot.active{background:#fff;width:24px;border-radius:4px;}

/* FEATURE STRIP */
.lp-strip{background:var(--lp-blue-dark);padding:26px 0;width:100%;}
.lp-strip-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;justify-items:center;align-items:center;}
.lp-strip-item{display:flex;align-items:center;gap:12px;color:#fff;justify-content:flex-start;min-width:0;}
.lp-strip-item svg{width:30px;height:30px;flex-shrink:0;color:var(--lp-green);}
.lp-strip-item i{font-size:26px;line-height:1}
.lp-strip-title{font-family:var(--lp-font-head);font-weight:600;font-size:.85rem;text-transform:uppercase;letter-spacing:.02em;overflow-wrap:break-word;}
.lp-strip-sub{font-size:.75rem;color:rgba(255,255,255,.65);overflow-wrap:break-word;}

/* POPULAR CATEGORIES — single horizontal row, auto-sliding, with a visible
   horizontal scrollbar. 5 visible on desktop, 4 on tablet, 3 on mobile. */
.lp-popcat{padding:40px 0;}
.lp-popcat-track{
  display:flex;
  flex-wrap:nowrap;
  gap:12px;
  overflow-x:auto;
  overflow-y:hidden;
  scroll-snap-type:x mandatory;
  scroll-behavior:smooth;
  -webkit-overflow-scrolling:touch;
  padding:2px 2px 14px;
  scrollbar-width:thin;
  scrollbar-color:var(--lp-green) #eaf0f5;
}
.lp-popcat-track::-webkit-scrollbar{height:6px;}
.lp-popcat-track::-webkit-scrollbar-track{background:#eaf0f5;border-radius:6px;}
.lp-popcat-track::-webkit-scrollbar-thumb{background:var(--lp-green);border-radius:6px;}
.lp-popcat-track::-webkit-scrollbar-thumb:hover{background:var(--lp-green-dark);}
.lp-popcat-card{
  flex:0 0 calc((100% - 48px) / 5);
  min-width:0;
  scroll-snap-align:start;
  border-radius:6px;
  padding:10px 12px;
  display:flex;
  align-items:center;
  gap:10px;
  text-decoration:none;
  transition:transform .15s, border-color .15s;
  border:1.5px solid var(--lp-border);
  background:#fff;
}
.lp-popcat-card:hover{transform:translateY(-2px);border-color:var(--lp-green);}
.lp-popcat-img{width:44px;height:44px;border-radius:5px;overflow:hidden;background:#f7f9fb;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.lp-popcat-img img{width:100%;height:100%;object-fit:contain;padding:4px;}
.lp-popcat-img svg{width:22px;height:22px;color:var(--lp-blue);}
.lp-popcat-img i{font-size:19px;line-height:1}
.lp-popcat-info{min-width:0;}
.lp-popcat-name{font-family:var(--lp-font-head);font-weight:600;text-transform:uppercase;letter-spacing:.01em;color:var(--lp-blue-dark);font-size:.76rem;line-height:1.25;margin-bottom:2px;overflow-wrap:break-word;display:-webkit-box;-webkit-line-clamp:2;line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}
.lp-popcat-count{font-size:.7rem;color:var(--lp-text-light);}

/* PRODUCT GRIDS - 4 per row */
.lp-prod-sec{padding:8px 0 48px;}
.lp-prod-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;}
.lp-p-card{background:#fff;border:1.5px solid var(--lp-border);border-radius:8px;overflow:hidden;display:flex;flex-direction:column;position:relative;}
.lp-p-num{position:absolute;top:10px;left:10px;width:24px;height:24px;border-radius:50%;background:var(--lp-blue-dark);color:#fff;font-family:var(--lp-font-head);font-size:.72rem;font-weight:600;display:flex;align-items:center;justify-content:center;z-index:2;}
.lp-p-sale{position:absolute;top:10px;left:10px;background:var(--lp-green-dark);color:#fff;font-family:var(--lp-font-head);font-size:.6rem;font-weight:600;letter-spacing:.03em;padding:3px 9px;border-radius:10px;z-index:2;}
.lp-p-wish{position:absolute;top:10px;right:10px;width:28px;height:28px;border-radius:50%;background:#fff;border:none;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,.1);cursor:pointer;z-index:2;}
.lp-p-wish svg{width:14px;height:14px;color:var(--lp-blue-dark);}
.lp-p-wish i{font-size:12px;line-height:1}
.lp-p-img{height:190px;background:#f7f9fb;display:flex;align-items:center;justify-content:center;padding:18px;box-sizing:border-box;}
.lp-p-img img{width:100%;height:100%;object-fit:contain;}
.lp-p-body{padding:14px 16px 16px;display:flex;flex-direction:column;flex:1;}
.lp-p-cat{font-family:var(--lp-font-head);font-size:.66rem;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:var(--lp-blue);margin-bottom:5px;}
.lp-p-name{font-size:.9rem;font-weight:700;color:var(--lp-text);line-height:1.3;margin-bottom:8px;min-height:2.3em;}
.lp-p-name a{color:inherit;text-decoration:none;transition:color .15s;}
.lp-p-name a:hover{color:var(--lp-name-hover);text-decoration:underline;}

.lp-p-foot{margin-top:auto;display:flex;flex-direction:column;gap:10px;}
.lp-p-price-row{display:flex;align-items:center;}
.lp-p-price-wrap{display:flex;align-items:center;gap:8px;flex-wrap:wrap;min-width:0;}
.lp-p-price-old{font-size:.76rem;text-decoration:line-through;color:var(--lp-text-light);}
.lp-p-price{font-size:.98rem;font-weight:800;color:var(--lp-blue-dark);white-space:nowrap;}

.lp-p-btn-stack{display:flex;flex-direction:column;gap:8px;}
.lp-p-btn-cart,.lp-p-btn-rx,.lp-p-btn-wa{display:flex;align-items:center;justify-content:center;gap:7px;text-align:center;font-family:var(--lp-font-head);font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.03em;padding:10px;border-radius:5px;text-decoration:none;border:none;cursor:pointer;width:100%;box-sizing:border-box;}
.lp-p-btn-cart{background:var(--lp-blue);color:#fff;}
.lp-p-btn-cart:hover{background:var(--lp-blue-dark);}
.lp-p-btn-rx{background:var(--lp-red);color:#fff;}
.lp-p-btn-rx:hover{background:var(--lp-red-dark);}
.lp-p-btn-wa{background:var(--lp-wa);color:#fff;}
.lp-p-btn-wa:hover{background:var(--lp-wa-dark);}
.lp-p-btn-cart svg,.lp-p-btn-rx svg,.lp-p-btn-wa svg{width:13px;height:13px;flex-shrink:0;}
.lp-p-btn-cart i,.lp-p-btn-rx i,.lp-p-btn-wa i{font-size:11px;line-height:1}
.lp-p-btn-cart.lp-atc-loading{opacity:.65;pointer-events:none;}

/* DISCOUNTED PRODUCTS */
.lp-disc-sec{padding:8px 0 48px;}
.lp-disc-wrap{display:flex;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 14px 44px rgba(18,90,148,.10);border:1.5px solid var(--lp-border);}

.lp-disc-left{
  flex:0 0 32%;
  position:relative;
  background:var(--lp-blue-dark);
  min-height:100%;
  overflow:hidden;
}
.lp-disc-left img{
  width:100%;
  height:100%;
  object-fit:cover;
  object-position:center 20%;
  display:block;
  min-height:440px;
  position:relative;
  z-index:1;
}
.lp-disc-left::before{
  content:"";
  position:absolute;
  top:0; left:0; right:0;
  height:14%;
  background:linear-gradient(180deg, var(--lp-blue-dark) 0%, rgba(18,90,148,0) 100%);
  z-index:2;
  pointer-events:none;
}
.lp-disc-left::after{
  content:"";
  position:absolute;
  bottom:0; left:0; right:0;
  height:10%;
  background:linear-gradient(0deg, var(--lp-blue-dark) 0%, rgba(18,90,148,0) 100%);
  z-index:2;
  pointer-events:none;
}

.lp-disc-right{flex:1;padding:30px 32px;min-width:0;box-sizing:border-box;}
.lp-disc-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;gap:12px;flex-wrap:wrap;}
.lp-disc-title{font-family:var(--lp-font-head);font-size:1.4rem;font-weight:700;text-transform:uppercase;letter-spacing:.01em;color:var(--lp-blue-dark);margin:0;}
.lp-disc-arrows{display:flex;gap:8px;}
.lp-disc-arrow{width:36px;height:36px;border-radius:50%;border:1.5px solid var(--lp-border);background:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--lp-blue-dark);}
.lp-disc-arrow:hover{background:var(--lp-green-pale);border-color:var(--lp-green);}

.lp-disc-track{
  display:flex;
  gap:16px;
  overflow-x:auto;
  scroll-snap-type:x mandatory;
  scroll-behavior:smooth;
  -ms-overflow-style:none;
  scrollbar-width:none;
}
.lp-disc-track::-webkit-scrollbar{display:none;}

.lp-disc-card{
  flex:0 0 calc((100% - 32px) / 3);
  scroll-snap-align:start;
  border:1.5px solid var(--lp-border);
  border-radius:10px;
  padding:14px;
  position:relative;
  background:#fff;
  box-sizing:border-box;
  display:flex;
  flex-direction:column;
}
.lp-disc-badge{position:absolute;top:10px;left:10px;background:var(--lp-green-dark);color:#fff;font-family:var(--lp-font-head);font-size:.6rem;font-weight:600;letter-spacing:.03em;padding:3px 9px;border-radius:10px;}
.lp-disc-wish{position:absolute;top:10px;right:10px;width:26px;height:26px;border-radius:50%;background:#f7f9fb;border:none;display:flex;align-items:center;justify-content:center;}
.lp-disc-wish svg{width:13px;height:13px;color:var(--lp-blue-dark);}
.lp-disc-wish i{font-size:11px;line-height:1}
.lp-disc-img{height:150px;display:flex;align-items:center;justify-content:center;margin:12px 0 10px;overflow:hidden;}
.lp-disc-img img{max-width:100%;max-height:100%;width:auto;height:auto;object-fit:contain;}
.lp-disc-cat{font-family:var(--lp-font-head);font-size:.62rem;font-weight:600;letter-spacing:.05em;text-transform:uppercase;color:var(--lp-blue);margin-bottom:4px;}
.lp-disc-name{font-size:.86rem;font-weight:700;color:var(--lp-text);line-height:1.3;margin-bottom:8px;min-height:2.2em;}
.lp-disc-name a{transition:color .15s;}
.lp-disc-name a:hover{color:var(--lp-name-hover);text-decoration:underline;}
.lp-disc-price{font-weight:800;color:var(--lp-blue-dark);font-size:.92rem;white-space:nowrap;margin-bottom:10px;}
.lp-disc-btn-stack{display:flex;flex-direction:column;gap:7px;margin-top:auto;}
.lp-disc-btn-cart,.lp-disc-btn-rx,.lp-disc-btn-wa{display:flex;align-items:center;justify-content:center;gap:6px;font-family:var(--lp-font-head);font-size:.64rem;font-weight:600;text-transform:uppercase;letter-spacing:.02em;padding:9px;border-radius:5px;text-decoration:none;border:none;cursor:pointer;width:100%;box-sizing:border-box;}
.lp-disc-btn-cart{background:var(--lp-blue);color:#fff;}
.lp-disc-btn-cart:hover{background:var(--lp-blue-dark);}
.lp-disc-btn-rx{background:var(--lp-red);color:#fff;}
.lp-disc-btn-rx:hover{background:var(--lp-red-dark);}
.lp-disc-btn-wa{background:var(--lp-wa);color:#fff;}
.lp-disc-btn-wa:hover{background:var(--lp-wa-dark);}
.lp-disc-btn-cart svg,.lp-disc-btn-rx svg,.lp-disc-btn-wa svg{width:12px;height:12px;flex-shrink:0;}
.lp-disc-btn-cart i,.lp-disc-btn-rx i,.lp-disc-btn-wa i{font-size:10px;line-height:1}
.lp-disc-btn-cart.lp-atc-loading{opacity:.65;pointer-events:none;}

/* TRENDING PRODUCTS */
.lp-trend-sec{padding:8px 0 48px;}
.lp-trend-wrap{display:grid;grid-template-columns:2fr 1fr;gap:20px;align-items:stretch;}
.lp-trend-left{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;}
.lp-trend-card{display:flex;flex-direction:column;background:#fff;border:1.5px solid var(--lp-border);border-radius:8px;padding:10px;box-sizing:border-box;overflow:visible;height:100%;min-width:0;}
.lp-trend-img{height:64px;display:flex;align-items:center;justify-content:center;background:#f7f9fb;border-radius:6px;padding:6px;margin-bottom:8px;box-sizing:border-box;}
.lp-trend-img img{max-width:100%;max-height:100%;object-fit:contain;}
.lp-trend-cat{font-family:var(--lp-font-head);font-size:.56rem;font-weight:600;letter-spacing:.04em;text-transform:uppercase;color:var(--lp-blue);margin-bottom:4px;overflow-wrap:break-word;}
.lp-trend-name{display:-webkit-box;-webkit-line-clamp:2;line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;font-size:.76rem;font-weight:700;color:var(--lp-text);line-height:1.3;margin-bottom:5px;overflow-wrap:break-word;transition:color .15s;}
.lp-trend-name:hover{color:var(--lp-name-hover);text-decoration:underline;}
.lp-trend-price{font-size:.8rem;font-weight:800;color:var(--lp-blue-dark);margin-bottom:8px;}
.lp-trend-btn-stack{display:flex;flex-direction:column;gap:6px;margin-top:auto;}
.lp-trend-btn-cart,.lp-trend-btn-rx,.lp-trend-btn-wa{display:flex;align-items:center;justify-content:center;gap:5px;font-family:var(--lp-font-head);font-size:.56rem;font-weight:600;text-transform:uppercase;letter-spacing:.01em;padding:7px 4px;border-radius:5px;text-decoration:none;border:none;cursor:pointer;width:100%;box-sizing:border-box;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.lp-trend-btn-cart{background:var(--lp-blue);color:#fff;}
.lp-trend-btn-cart:hover{background:var(--lp-blue-dark);}
.lp-trend-btn-rx{background:var(--lp-red);color:#fff;}
.lp-trend-btn-rx:hover{background:var(--lp-red-dark);}
.lp-trend-btn-wa{background:var(--lp-wa);color:#fff;}
.lp-trend-btn-wa:hover{background:var(--lp-wa-dark);}
.lp-trend-btn-cart svg,.lp-trend-btn-rx svg,.lp-trend-btn-wa svg{width:10px;height:10px;flex-shrink:0;}
.lp-trend-btn-cart i,.lp-trend-btn-rx i,.lp-trend-btn-wa i{font-size:8px;line-height:1}
.lp-trend-btn-cart.lp-atc-loading{opacity:.65;pointer-events:none;}

.lp-trend-banner{
  border-radius:12px;
  height:100%;
  min-height:280px;
  position:relative;
  overflow:hidden;
  color:#fff;
  display:flex;
  flex-direction:column;
  justify-content:flex-end;
  padding:26px;
  box-sizing:border-box;
  background-image:linear-gradient(180deg, rgba(18,90,148,.15) 0%, rgba(18,90,148,.35) 55%, rgba(18,90,148,.88) 100%), var(--lp-trend-banner-img);
  background-size:cover;
  background-position:center;
}
.lp-trend-banner-label{font-family:var(--lp-font-head);font-size:.7rem;font-weight:600;letter-spacing:.12em;text-transform:uppercase;opacity:.9;margin-bottom:6px;position:relative;z-index:2;}
.lp-trend-banner-title{font-family:var(--lp-font-head);text-transform:uppercase;font-size:1.4rem;font-weight:700;margin:0 0 8px;position:relative;z-index:2;}
.lp-trend-banner-price{font-size:.95rem;font-weight:700;position:relative;z-index:2;}

/* ══ LOCAL SEO CONTENT — Leshavin's own layout ══ */
.lp-seo-sec{padding:8px 0 28px;}

/* 1. Split intro: blue brand panel + two stacked text blocks */
.lp-intro{display:grid;grid-template-columns:minmax(0,5fr) minmax(0,7fr);background:#fff;border:1.5px solid var(--lp-border);border-radius:18px;overflow:hidden;box-shadow:0 14px 44px rgba(18,90,148,.08);}
.lp-intro-main{position:relative;background:var(--lp-blue-dark);color:#fff;padding:38px 34px;display:flex;flex-direction:column;justify-content:center;align-items:flex-start;}
.lp-intro-main::after{content:"";position:absolute;top:0;right:0;bottom:0;width:5px;background:var(--lp-green);}
.lp-intro-kicker{font-family:var(--lp-font-head);font-size:.72rem;font-weight:600;letter-spacing:.16em;text-transform:uppercase;color:#d5efb2;margin-bottom:12px;}
.lp-intro-title{font-family:var(--lp-font-head);font-size:clamp(1.35rem,2.3vw,1.85rem);font-weight:700;text-transform:uppercase;letter-spacing:.01em;line-height:1.22;color:#fff;margin:0 0 22px;}
.lp-intro-btn{display:inline-flex;align-items:center;gap:8px;background:var(--lp-wa);color:#fff;font-family:var(--lp-font-head);font-weight:600;font-size:.8rem;text-transform:uppercase;letter-spacing:.04em;text-decoration:none;padding:11px 22px;border-radius:10px;transition:background .2s,transform .15s;}
.lp-intro-btn:hover{background:var(--lp-wa-dark);color:#fff;transform:translateY(-1px);}
.lp-intro-copy{padding:32px 34px;display:flex;flex-direction:column;gap:24px;justify-content:center;}
.lp-intro-block{border-left:4px solid var(--lp-green);padding-left:18px;}
.lp-intro-block h3{font-family:var(--lp-font-head);font-size:1.02rem;font-weight:600;text-transform:uppercase;letter-spacing:.02em;line-height:1.3;color:var(--lp-blue);margin:0 0 8px;}
.lp-intro-block p{font-size:.88rem;line-height:1.8;color:var(--lp-text-light);margin:0;}
.lp-intro-block a{color:var(--lp-blue);font-weight:600;text-decoration:none;}
.lp-intro-block a:hover{text-decoration:underline;}

/* 2. Numbered topic grid (all visible, first card featured) */
.lp-topics{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-top:22px;}
.lp-topic{background:#fff;border:1.5px solid var(--lp-border);border-top:4px solid var(--lp-green);border-radius:14px;padding:20px 20px 22px;min-width:0;}
.lp-topic:first-child{grid-column:span 2;background:var(--lp-green-pale);border-top-color:var(--lp-blue);}
.lp-topic-num{font-family:var(--lp-font-head);font-size:1.7rem;font-weight:700;line-height:1;color:#c9dff0;margin-bottom:10px;}
.lp-topic:first-child .lp-topic-num{color:#c5e49a;}
.lp-topic h3{font-family:var(--lp-font-head);font-size:.98rem;font-weight:600;text-transform:uppercase;letter-spacing:.02em;line-height:1.3;color:var(--lp-blue-dark);margin:0 0 8px;}
.lp-topic p{font-size:.84rem;line-height:1.7;color:var(--lp-text-light);margin:0;}
.lp-topic a{color:var(--lp-blue);font-weight:600;text-decoration:none;}
.lp-topic a:hover{text-decoration:underline;}

/* 3. Category pill cloud (static, wraps) */
.lp-cats{margin-top:22px;background:#f7f9fb;border:1.5px solid var(--lp-border);border-radius:14px;padding:24px;}
.lp-cats-title{font-family:var(--lp-font-head);font-size:1.05rem;font-weight:600;text-transform:uppercase;letter-spacing:.03em;color:var(--lp-blue-dark);margin:0 0 14px;}
.lp-cloud{display:flex;flex-wrap:wrap;gap:10px;}
.lp-cloud a{display:inline-flex;align-items:center;gap:8px;padding:9px 16px;border:1.5px solid var(--lp-border);border-radius:10px;background:#fff;font-size:.82rem;font-weight:600;color:var(--lp-blue-dark);text-decoration:none;transition:background .2s,border-color .2s,transform .15s;}
.lp-cloud a::before{content:"";width:7px;height:7px;border-radius:50%;background:var(--lp-green);flex-shrink:0;}
.lp-cloud a:hover{background:var(--lp-green-pale);border-color:var(--lp-green);transform:translateY(-1px);}

/* 4. Contact band */
.lp-contact{margin-top:22px;display:flex;flex-wrap:wrap;align-items:center;gap:18px 34px;background:linear-gradient(100deg,var(--lp-blue-dark) 0%,var(--lp-blue) 100%);color:#fff;border-radius:14px;padding:22px 26px;}
.lp-contact-item{display:flex;flex-direction:column;gap:3px;min-width:0;}
.lp-contact-label{font-family:var(--lp-font-head);font-size:.66rem;font-weight:600;letter-spacing:.14em;text-transform:uppercase;color:#d5efb2;}
.lp-contact-val{font-size:.9rem;font-weight:600;color:#fff;overflow-wrap:anywhere;}
.lp-contact-cta{margin-left:auto;}

/* FAQ: brand side panel + single-column accordion */
.lp-faq-sec{padding:8px 0 48px;}
.lp-faq-grid{display:grid;grid-template-columns:minmax(0,4fr) minmax(0,8fr);gap:26px;align-items:start;}
.lp-faq-side{position:sticky;top:120px;background:var(--lp-green-pale);border:1.5px solid #dcecc4;border-radius:16px;padding:28px 26px;}
.lp-faq-title{font-family:var(--lp-font-head);font-size:1.5rem;font-weight:700;text-transform:uppercase;letter-spacing:.02em;line-height:1.2;color:var(--lp-blue-dark);margin:0 0 12px;}
.lp-faq-side p{font-size:.88rem;line-height:1.7;color:var(--lp-text-light);margin:0 0 18px;}
.lp-faq-list{display:flex;flex-direction:column;gap:10px;}
.lp-faq-item{background:#fff;border:1.5px solid var(--lp-border);border-radius:12px;padding:0 18px;}
.lp-faq-item summary{list-style:none;cursor:pointer;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:15px 0;font-weight:700;font-size:.9rem;color:var(--lp-text);}
.lp-faq-item summary::-webkit-details-marker{display:none;}
.lp-faq-item summary::after{content:"+";flex:0 0 24px;height:24px;border-radius:50%;background:var(--lp-blue);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;line-height:1;}
.lp-faq-item[open] summary::after{content:"\2013";background:var(--lp-green-dark);}
.lp-faq-item p{margin:0;padding:0 0 16px;font-size:.86rem;line-height:1.7;color:var(--lp-text-light);}

@media(max-width:1100px){
  .lp-topics{grid-template-columns:repeat(2,minmax(0,1fr));}
}
@media(max-width:900px){
  .lp-intro{grid-template-columns:1fr;}
  .lp-intro-main::after{top:auto;left:0;width:auto;height:5px;}
  .lp-intro-main{padding:28px 22px;}
  .lp-intro-copy{padding:24px 20px;gap:20px;}
  .lp-cats{padding:18px 14px;}
  .lp-contact{padding:18px 18px;}
  .lp-contact-cta{margin-left:0;width:100%;}
  .lp-faq-grid{grid-template-columns:1fr;}
  .lp-faq-side{position:static;padding:22px 18px;}
}
@media(max-width:640px){
  .lp-topics{grid-template-columns:1fr;}
  .lp-topic:first-child{grid-column:auto;}
  .lp-cloud a{font-size:.76rem;padding:8px 12px;}
}

/* TESTIMONIALS */
.lp-test{padding:52px 0;}
.lp-test-hdr{text-align:center;margin-bottom:34px;}
.lp-test-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:26px;}
.lp-test-card{text-align:center;padding:0 10px;}
.lp-test-stars{color:#f5a623;font-size:.9rem;margin-bottom:14px;}
.lp-test-text{color:var(--lp-text-light);font-size:.92rem;line-height:1.65;margin-bottom:20px;}
.lp-test-avatar{width:56px;height:56px;border-radius:50%;object-fit:cover;margin:0 auto 12px;display:block;border:3px solid var(--lp-green-pale);}
.lp-test-author{font-family:var(--lp-font-head);font-weight:600;text-transform:uppercase;letter-spacing:.01em;color:var(--lp-blue-dark);font-size:.86rem;}
.lp-test-role{font-size:.76rem;color:var(--lp-text-light);}

/* CUSTOMER REVIEWS SLIDER */
.lp-rv-sec{background:var(--lp-blue-pale);}
.lp-rv-grid{display:grid;grid-template-columns:minmax(0,3.4fr) minmax(0,8.6fr);gap:26px;align-items:stretch;}
.lp-rv-side{position:relative;background:var(--lp-blue-dark);color:#fff;border-radius:16px;padding:32px 28px 36px;display:flex;flex-direction:column;justify-content:center;gap:14px;overflow:hidden;}
.lp-rv-side::after{content:"";position:absolute;left:0;right:0;bottom:0;height:5px;background:var(--lp-green);}
.lp-rv-kicker{font-family:var(--lp-font-head);font-size:.72rem;font-weight:600;letter-spacing:.16em;text-transform:uppercase;color:#d5efb2;}
.lp-rv-side h2{font-family:var(--lp-font-head);font-size:clamp(1.3rem,2.2vw,1.7rem);font-weight:700;text-transform:uppercase;letter-spacing:.01em;line-height:1.22;margin:0;color:#fff;}
.lp-rv-side p{margin:0;font-size:.88rem;line-height:1.7;color:rgba(255,255,255,.82);}
.lp-rv-count{display:flex;align-items:baseline;gap:8px;}
.lp-rv-count b{font-family:var(--lp-font-head);font-size:2.6rem;line-height:1;color:var(--lp-green);}
.lp-rv-count span{font-size:.85rem;color:rgba(255,255,255,.85);}
.lp-rv-gbtn{align-self:flex-start;display:inline-flex;align-items:center;gap:8px;background:#fff;color:var(--lp-blue-dark);font-family:var(--lp-font-head);font-weight:600;font-size:.76rem;text-transform:uppercase;letter-spacing:.04em;text-decoration:none;padding:10px 18px;border-radius:10px;}
.lp-rv-gbtn:hover{background:var(--lp-green-pale);}
.lp-rv-nav{display:flex;gap:10px;margin-top:4px;}
.lp-rv-arrow{width:42px;height:42px;border-radius:50%;border:1.5px solid rgba(255,255,255,.4);background:transparent;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .2s,border-color .2s;}
.lp-rv-arrow:hover{background:var(--lp-green);border-color:var(--lp-green);}
.lp-rv-slider{--pv:3;min-width:0;display:flex;flex-direction:column;}
.lp-rv-view{overflow:hidden;}
.lp-rv-track{display:flex;transition:transform .6s cubic-bezier(.4,0,.2,1);will-change:transform;}
.lp-rv-slide{flex:0 0 calc(100% / var(--pv));min-width:0;padding:6px 8px 14px;box-sizing:border-box;}
.lp-rv-card{position:relative;height:100%;background:#fff;border:1.5px solid var(--lp-border);border-top:4px solid var(--lp-green);border-radius:14px;padding:22px 20px 18px;display:flex;flex-direction:column;gap:12px;box-shadow:0 8px 24px rgba(18,90,148,.08);}
.lp-rv-q{position:absolute;top:18px;right:18px;font-size:1.3rem;color:var(--lp-blue-pale);}
.lp-rv-stars{display:flex;gap:3px;color:#f5a623;font-size:.95rem;}
.lp-rv-text{margin:0;flex:1;font-size:.9rem;line-height:1.7;color:var(--lp-text);}
.lp-rv-by{display:flex;align-items:center;gap:12px;border-top:1px solid var(--lp-border);padding-top:14px;}
.lp-rv-av{width:46px;height:46px;flex:0 0 46px;border-radius:50%;object-fit:cover;display:flex;align-items:center;justify-content:center;color:#fff;font-family:var(--lp-font-head);font-weight:600;font-size:.95rem;letter-spacing:.03em;border:3px solid var(--lp-green-pale);}
.lp-rv-who{display:flex;flex-direction:column;min-width:0;flex:1;line-height:1.3;}
.lp-rv-who strong{font-size:.9rem;color:var(--lp-blue-dark);}
.lp-rv-who span{font-size:.76rem;color:var(--lp-text-light);}
.lp-rv-tag{flex:0 0 auto;font-family:var(--lp-font-head);font-size:.6rem;font-weight:600;letter-spacing:.05em;text-transform:uppercase;color:var(--lp-green-dark);background:var(--lp-green-pale);padding:4px 10px;border-radius:10px;}
.lp-rv-dots{display:flex;justify-content:center;gap:8px;margin-top:6px;flex-wrap:wrap;}
.lp-rv-dots button{width:9px;height:9px;border-radius:50%;border:0;padding:0;background:#c3d6e6;cursor:pointer;transition:width .25s,background .25s;}
.lp-rv-dots button.on{width:26px;border-radius:6px;background:var(--lp-blue);}
@media(max-width:900px){.lp-rv-grid{grid-template-columns:1fr;}.lp-rv-side{padding:24px 20px 30px;}}
@media(max-width:560px){.lp-rv-tag{display:none;}}
@media (prefers-reduced-motion:reduce){.lp-rv-track{transition:none;}}
/* review cards: Travotech style */
.lp-rv-slide{display:flex;}
.lp-rv-card{flex:1 1 auto;height:auto;min-height:290px;border:1.5px solid var(--lp-border);border-top:1.5px solid var(--lp-border);gap:14px;padding:22px;}
.lp-rv-q,.lp-rv-tag,.lp-rv-by{display:none !important;}
.lp-rv-head{display:flex;align-items:center;gap:12px;}
.lp-rv-head .lp-rv-who{flex:1;min-width:0;}
.lp-rv-g{flex:0 0 auto;display:flex;align-items:center;}
.lp-rv-stars{color:#FBBC04;font-size:1rem;}
.lp-rv-text{flex:1;}
.lp-rv-foot{display:flex;align-items:center;gap:8px;border-top:1px solid var(--lp-border);padding-top:14px;font-size:.85rem;color:var(--lp-text-light);}
.lp-rv-foot svg{width:20px;height:20px;}
/* lp-uniform-v1: uniform borders + two-column FAQ with equal heights */
.lp-topic,.lp-topic:first-child{border:1.5px solid var(--lp-border) !important;}
.lp-intro-block{border-left:0 !important;padding-left:0 !important;}
.lp-intro-main::after,.lp-rv-side::after{display:none !important;}
.lp-faq-side{border:1.5px solid var(--lp-border) !important;position:static !important;}
.lp-faq-grid{grid-template-columns:minmax(0,3fr) minmax(0,9fr);align-items:stretch;}
.lp-faq-side{display:flex;flex-direction:column;align-items:flex-start;justify-content:center;}
.lp-faq-list{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;align-items:start;}
@media(max-width:1000px){
  .lp-faq-grid{grid-template-columns:1fr;}
  .lp-faq-side{align-items:flex-start;}
}
@media(max-width:640px){
  .lp-faq-list{grid-template-columns:1fr;}
}
/* lp-rvtight-v1: shorter reviews panel, cards sized by content */
.lp-rv-grid{align-items:stretch;gap:20px;}
.lp-rv-side{padding:22px 24px !important;gap:10px !important;justify-content:center;}
.lp-rv-side::after{display:none !important;}
.lp-rv-side h2{font-size:clamp(1.15rem,1.8vw,1.45rem) !important;}
.lp-rv-side > p{display:none !important;}
.lp-rv-count b{font-size:2.1rem;}
.lp-rv-count span{font-size:.8rem;}
.lp-rv-nav{margin-top:2px;}
.lp-rv-arrow{width:38px;height:38px;}
.lp-rv-card{min-height:0 !important;padding:18px 20px !important;gap:10px !important;}
.lp-rv-slide{padding:4px 8px 8px !important;}
.lp-rv-dots{margin-top:2px;}
@media(max-width:900px){.lp-rv-side{padding:20px 18px !important;}}
/* NEWSLETTER */
.lp-news{
  background:var(--lp-blue-dark);
  border-radius:16px;
  margin:0 40px 56px;
  padding:34px 40px;
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:24px;
  flex-wrap:wrap;
  box-sizing:border-box;
  max-width:calc(100% - 80px);
}
.lp-news-title{color:#fff;font-family:var(--lp-font-head);font-weight:700;text-transform:uppercase;letter-spacing:.01em;font-size:1.05rem;margin-bottom:4px;}
.lp-news-sub{color:rgba(255,255,255,.65);font-size:.82rem;}
.lp-news-form{display:flex;flex-wrap:wrap;gap:10px;flex:1 1 340px;max-width:420px;min-width:0;}
.lp-news-form input{flex:1 1 180px;min-width:0;border:none;border-radius:6px;padding:12px 16px;font-size:.85rem;box-sizing:border-box;}
.lp-news-form button{background:var(--lp-green-dark);color:#fff;border:none;border-radius:6px;padding:12px 22px;font-family:var(--lp-font-head);font-weight:600;font-size:.82rem;text-transform:uppercase;letter-spacing:.03em;cursor:pointer;flex-shrink:0;}

/* ADD-TO-CART TOAST */
#leshavin-toast {
    position:fixed; bottom:24px; right:24px; z-index:999999;
    min-width:280px; max-width:340px;
    background:var(--lp-blue-dark); color:#fff; border-radius:12px;
    padding:14px 16px; box-shadow:0 12px 40px rgba(0,0,0,.28);
    display:flex; align-items:flex-start; gap:12px;
    font-family:var(--lp-font-body); opacity:0;
    transform:translateY(20px) scale(0.95);
    transition:opacity .35s cubic-bezier(.34,1.56,.64,1), transform .35s cubic-bezier(.34,1.56,.64,1);
    pointer-events:none;
}
#leshavin-toast.lp-toast-show { opacity:1; transform:translateY(0) scale(1); pointer-events:all; }
.lp-toast-icon-wrap { width:36px; height:36px; border-radius:50%; background:var(--lp-green-dark); display:flex; align-items:center; justify-content:center; flex-shrink:0; margin-top:1px; }
.lp-toast-body { flex:1; min-width:0; }
.lp-toast-title { font-family:var(--lp-font-head); font-size:.68rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:var(--lp-green); margin-bottom:3px; }
.lp-toast-name { font-size:.85rem; font-weight:700; color:#fff; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin-bottom:10px; }
.lp-toast-actions { display:flex; gap:8px; }
.lp-toast-btn-cart { display:inline-flex; align-items:center; gap:5px; background:var(--lp-blue); color:#fff; padding:6px 12px; border-radius:6px; font-family:var(--lp-font-head); font-size:.66rem; font-weight:700; text-transform:uppercase; letter-spacing:.03em; text-decoration:none; transition:background .2s; white-space:nowrap; }
.lp-toast-btn-cart:hover { background:var(--lp-blue-dark); color:#fff; }
.lp-toast-btn-close { display:inline-flex; align-items:center; background:rgba(255,255,255,.1); color:rgba(255,255,255,.7); padding:6px 10px; border-radius:6px; border:none; cursor:pointer; font-family:var(--lp-font-head); font-size:.66rem; font-weight:700; text-transform:uppercase; letter-spacing:.03em; transition:background .2s; }
.lp-toast-btn-close:hover { background:rgba(255,255,255,.2); color:#fff; }
.lp-toast-progress { position:absolute; bottom:0; left:0; right:0; height:4px; background:rgba(255,255,255,.15); border-radius:0 0 12px 12px; overflow:hidden; }
.lp-toast-progress-bar { height:100%; width:100%; background:var(--lp-green-dark); transform-origin:left; animation:none; }
#leshavin-toast.lp-toast-show .lp-toast-progress-bar { animation:lpCountdown 5s linear forwards; }
@keyframes lpCountdown { from { transform:scaleX(1); } to { transform:scaleX(0); } }
@media(max-width:600px) { #leshavin-toast { bottom:16px; right:12px; left:12px; min-width:unset; max-width:unset; } }

/* RESPONSIVE */
@media(max-width:1100px){
  .lp-prod-grid{grid-template-columns:repeat(2,1fr);}
  .lp-popcat-card{flex:0 0 calc((100% - 36px) / 4);}
  .lp-disc-wrap{flex-direction:column;}
  .lp-disc-left img{min-height:220px;}
  .lp-disc-card{flex:0 0 calc((100% - 16px) / 2);}
  .lp-trend-wrap{grid-template-columns:1fr;}
  .lp-trend-left{height:auto;grid-template-columns:repeat(4,1fr);}
  .lp-trend-banner{height:auto;min-height:180px;}
}
@media(max-width:900px){
  .lp-wrap{padding:0 20px;}
  .lp-hero2{margin:14px 16px 24px;height:300px;min-height:300px;border-radius:16px;}
  .lp-hero2-content{padding:0 22px;max-width:100%;}
  .lp-hero2-overlay{background:linear-gradient(180deg, rgba(18,90,148,.32) 0%, rgba(18,90,148,.62) 65%);}
  .lp-strip{display:none;}
  .lp-test-grid{grid-template-columns:1fr;}
  .lp-trend-left{grid-template-columns:repeat(2,1fr);}
  .lp-disc-card{flex:0 0 100%;}
  .lp-disc-right{padding:24px 20px;}
  .lp-popcat{padding:30px 0;}

  .lp-news{margin:0 16px 40px;padding:26px 22px;flex-direction:column;align-items:stretch;max-width:calc(100% - 32px);}
  .lp-news-form{max-width:100%;flex:1 1 100%;}

}
@media(max-width:700px){
  /* Mobile categories: exactly 3 across in ONE line, compact stacked cards, slide + scrollbar */
  .lp-popcat-track{gap:8px;padding-bottom:12px;}
  .lp-popcat-card{
    flex:0 0 calc((100% - 16px) / 3);
    flex-direction:column;
    justify-content:flex-start;
    text-align:center;
    gap:6px;
    padding:10px 6px;
    border-radius:6px;
  }
  .lp-popcat-img{width:40px;height:40px;}
  .lp-popcat-info{width:100%;}
  .lp-popcat-name{font-size:.64rem;line-height:1.2;-webkit-line-clamp:3;line-clamp:3;min-height:3.6em;text-align:center;}
  .lp-popcat-count{font-size:.62rem;}
}
@media(max-width:640px){
  .lp-prod-grid{grid-template-columns:repeat(2,1fr);}
  .lp-trend-left{grid-template-columns:repeat(2,1fr);}

  .lp-hero2{height:260px;min-height:260px;}
  .lp-hero2-nav{top:auto;bottom:16px;transform:none;width:32px;height:32px;font-size:16px;}
  .lp-hero2-prev{left:16px;}
  .lp-hero2-next{right:16px;}
  .lp-hero2-dots{bottom:26px;}
  .lp-hero2-content{padding:0 20px;justify-content:flex-start;padding-top:24px;}
  .lp-hero2-btns{margin-bottom:20px;}

  .lp-hero2-label{font-size:.68rem;letter-spacing:.14em;margin-bottom:10px;}
  .lp-hero2-content h1,.lp-hero2-content h2{font-size:clamp(1.2rem,5.4vw,1.5rem);margin-bottom:8px;}
  .lp-hero2-sub{font-size:.8rem;margin-bottom:14px;}
  .lp-hero2-btn-white,.lp-hero2-btn-ghost{font-size:.72rem;padding:9px 18px;}

  .lp-sec-title{font-size:1.35rem;}
  .lp-sec-tag{font-size:.66rem;padding:5px 13px;}
  .lp-viewall{font-size:.72rem;}

  .lp-strip-title{font-size:.78rem;}
  .lp-strip-sub{font-size:.7rem;}

  .lp-p-cat{font-size:.6rem;}
  .lp-p-name{font-size:.85rem;}
  .lp-p-price{font-size:.9rem;}
  .lp-p-price-old{font-size:.7rem;}
  .lp-p-btn-cart,.lp-p-btn-rx,.lp-p-btn-wa{font-size:.66rem;padding:9px;}

  .lp-disc-title{font-size:1.2rem;}
  .lp-disc-cat{font-size:.58rem;}
  .lp-disc-name{font-size:.8rem;}
  .lp-disc-price{font-size:.86rem;}
  .lp-disc-btn-cart,.lp-disc-btn-rx,.lp-disc-btn-wa{font-size:.6rem;padding:8px;}

  .lp-trend-cat{font-size:.56rem;}
  .lp-trend-name{font-size:.8rem;}
  .lp-trend-price{font-size:.82rem;}
  .lp-trend-btn-cart,.lp-trend-btn-rx,.lp-trend-btn-wa{font-size:.6rem;padding:8px;}
  .lp-trend-banner-title{font-size:1.2rem;}

  .lp-news-title{font-size:.95rem;}
  .lp-news-sub{font-size:.78rem;}
  .lp-news{margin:0 14px 32px;padding:22px 18px;max-width:calc(100% - 28px);}
}
@media(max-width:480px){
  .lp-prod-grid{grid-template-columns:1fr;}
  .lp-hero2{height:230px;min-height:230px;margin:12px 12px 20px;}
  .lp-hero2-btn-white,.lp-hero2-btn-ghost{padding:8px 16px;font-size:.68rem;}
  .lp-disc-card{padding:12px;}
  .lp-trend-left{grid-template-columns:repeat(2,1fr);gap:10px;}
  .lp-trend-card{padding:8px;}
  .lp-trend-img{height:56px;}
  .lp-news-form{flex-direction:column;}
  .lp-news-form input,.lp-news-form button{width:100%;flex:1 1 100%;}
  .lp-news{margin:0 10px 28px;padding:20px 16px;max-width:calc(100% - 20px);border-radius:12px;}
}
i.fa-solid,i.fa-regular,i.fa-brands{display:inline-flex;align-items:center;justify-content:center;line-height:1;flex-shrink:0}
</style>

<!-- ADD-TO-CART TOAST -->
<div id="leshavin-toast" role="alert" aria-live="assertive">
  <div class="lp-toast-icon-wrap">
    <i class="fa-solid fa-check" style="font-size:18px;line-height:1;color:#fff;" aria-hidden="true"></i>
  </div>
  <div class="lp-toast-body">
    <div class="lp-toast-title"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Added to Cart</div>
    <div class="lp-toast-name" id="lp-toast-name"></div>
    <div class="lp-toast-actions">
      <a href="<?php echo esc_url( function_exists('wc_get_cart_url') ? wc_get_cart_url() : '#' ); ?>" class="lp-toast-btn-cart">
        <i class="fa-solid fa-cart-shopping" style="font-size:12px;line-height:1;" aria-hidden="true"></i>
        View Cart
      </a>
      <button class="lp-toast-btn-close" id="lp-toast-close" type="button">Dismiss</button>
    </div>
  </div>
  <div class="lp-toast-progress"><div class="lp-toast-progress-bar" id="lp-toast-bar"></div></div>
</div>

<?php
if ( ! function_exists('leshavin_phone') ) {
  function leshavin_phone() { return '254792331941'; }
}
if ( ! function_exists('leshavin_email') ) {
  function leshavin_email() { return 'info@leshavinpharmacy.com'; }
}
if ( ! function_exists('leshavin_location') ) {
  function leshavin_location() { return 'Nairobi, Kenya'; }
}

/**
 * True only for products in these exact WooCommerce product categories
 * (matched by slug). This local copy is a safety net only —
 * functions.php's canonical version always loads first and is the one
 * that actually runs. Keep this list identical to functions.php:
 *   - prescription-only-medicine
 *   - diabetic-weight-management
 *   - weight-management
 *   - prescription
 */
if ( ! function_exists('leshavin_needs_prescription') ) {
  function leshavin_needs_prescription( $product_id ) {
    $terms = get_the_terms( $product_id, 'product_cat' );
    if ( ! $terms || is_wp_error( $terms ) ) return false;
    $allowed_slugs = [
      'prescription-only-medicine',
      'diabetic-weight-management',
      'weight-management',
      'prescription',
    ];
    foreach ( $terms as $term ) {
      if ( in_array( $term->slug, $allowed_slugs, true ) ) {
        return true;
      }
    }
    return false;
  }
}

/** Primary product category name, pulled live from the WooCommerce product_cat taxonomy. */
if ( ! function_exists('leshavin_primary_cat_name') ) {
  function leshavin_primary_cat_name( $product_id ) {
    $terms = get_the_terms( $product_id, 'product_cat' );
    if ( $terms && ! is_wp_error( $terms ) && ! empty( $terms ) ) {
      return esc_html( $terms[0]->name );
    }
    return '';
  }
}

/** Newest product photo in a category, falling back to the category thumbnail. */
if ( ! function_exists('leshavin_cat_image') ) {
  function leshavin_cat_image( $term ) {
    $p = new WP_Query([
      'post_type'      => 'product',
      'posts_per_page' => 1,
      'orderby'        => 'date',
      'order'          => 'DESC',
      'fields'         => 'ids',
      'tax_query'      => [[
        'taxonomy' => 'product_cat',
        'field'    => 'term_id',
        'terms'    => $term->term_id,
      ]],
    ]);
    if ( $p->have_posts() ) {
      $img = get_the_post_thumbnail_url( $p->posts[0], 'medium' );
      if ( $img ) return $img;
    }
    $thumb_id = get_term_meta( $term->term_id, 'thumbnail_id', true );
    return $thumb_id ? wp_get_attachment_url( $thumb_id ) : '';
  }
}

/**
 * Finds a WooCommerce category link from a list of slugs / name fragments.
 * Returns the category URL, or (if $fallback_shop) the Shop page URL,
 * or false when nothing matches and no fallback is wanted.
 */
if ( ! function_exists('lp_cat_url') ) {
  function lp_cat_url( array $frags, $fallback_shop = true ) {
    foreach ( $frags as $slug ) {
      $t = get_term_by( 'slug', $slug, 'product_cat' );
      if ( $t && ! is_wp_error( $t ) ) {
        $l = get_term_link( $t );
        if ( ! is_wp_error( $l ) ) return $l;
      }
    }
    $all = get_terms([ 'taxonomy' => 'product_cat', 'hide_empty' => true, 'number' => 200 ]);
    if ( ! is_wp_error( $all ) ) {
      foreach ( $all as $t ) {
        foreach ( $frags as $f ) {
          if ( stripos( $t->name, $f ) !== false ) {
            $l = get_term_link( $t );
            if ( ! is_wp_error( $l ) ) return $l;
          }
        }
      }
    }
    if ( ! $fallback_shop ) return false;
    return function_exists('wc_get_page_id') ? get_permalink( wc_get_page_id('shop') ) : home_url('/shop/');
  }
}

/** Builds a WhatsApp enquiry link for a given product. */
if ( ! function_exists('leshavin_whatsapp_url') ) {
  function leshavin_whatsapp_url( $title = '', $url = '', $price_text = '' ) {
    $phone = leshavin_wa();
    $msg = 'Hi! I would like to enquire about: ' . $title;
    if ( $price_text ) $msg .= ' - ' . $price_text;
    if ( $url ) $msg .= ' ' . $url;
    return 'https://wa.me/' . $phone . '?text=' . rawurlencode( $msg );
  }
}

/** Small reusable icons */
if ( ! function_exists('leshavin_cart_svg') ) {
  function leshavin_cart_svg() {
    return '<i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>';
  }
}
if ( ! function_exists('leshavin_rx_svg') ) {
  function leshavin_rx_svg() {
    return '<i class="fa-solid fa-file-prescription" aria-hidden="true"></i>';
  }
}
if ( ! function_exists('leshavin_wa_svg') ) {
  function leshavin_wa_svg() {
    return '<i class="fa-brands fa-whatsapp" style="font-size:13px;line-height:1;" aria-hidden="true"></i>';
  }
}

/**
 * Render a 4-per-row product grid.
 * $badge: 'none' | 'rank' | 'sale'
 * Every card shows the category (from WooCommerce product_cat, live), the
 * product name, and two action buttons:
 * normal products get "Add to Cart" + "Buy via WhatsApp",
 * products in the allowed Rx categories get
 * "Submit Prescription" + "Ask a Pharmacist".
 * Simple, in-stock products add to cart via a normal WooCommerce
 * "?add-to-cart=ID" link (real page reload -> header cart count updates),
 * but JS saves/restores scroll position around the reload and shows a
 * toast, so the page appears to stay put instead of jumping to the top.
 */
if ( ! function_exists('leshavin_product_grid') ) {
  function leshavin_product_grid( $q, $badge = 'none' ) {
    $i = 0;
    if ( $q->have_posts() ) :
      while ( $q->have_posts() ) : $q->the_post();
        global $product;
        $i++;
        $img = get_the_post_thumbnail_url( get_the_ID(), 'woocommerce_thumbnail' );
        $on_sale = $product->is_on_sale();
        $reg = $product->get_regular_price();
        $cur = $product->get_price();
        $is_rx = leshavin_needs_prescription( get_the_ID() );
        $cat_name = leshavin_primary_cat_name( get_the_ID() );
        $price_text = 'KSh ' . number_format( (float) $cur, 2 );
        $wa_url = leshavin_whatsapp_url( get_the_title(), get_permalink(), $price_text );
        $title_short = mb_strlen( get_the_title() ) > 30 ? mb_substr( get_the_title(), 0, 30 ) . '…' : get_the_title();
        ?>
        <div class="lp-p-card">
          <?php if ( $badge === 'rank' ) : ?>
            <div class="lp-p-num"><?php echo $i; ?></div>
          <?php elseif ( $badge === 'sale' && $on_sale && $reg ) : ?>
            <div class="lp-p-sale">-<?php echo round( ( ( $reg - $cur ) / $reg ) * 100 ); ?>% OFF</div>
          <?php endif; ?>
          <button class="lp-p-wish" aria-label="Wishlist" onclick="event.preventDefault();">
            <i class="fa-regular fa-heart" aria-hidden="true"></i>
          </button>
          <a href="<?php the_permalink(); ?>" class="lp-p-img">
            <?php if ( $img ) : ?>
              <img src="<?php echo esc_url( $img ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
            <?php else: ?>
              <i class="fa-solid fa-pills" style="font-size:40px;line-height:1;opacity:.3;" aria-hidden="true"></i>
            <?php endif; ?>
          </a>
          <div class="lp-p-body">
            <?php if ( $cat_name ) : ?><div class="lp-p-cat"><?php echo $cat_name; ?></div><?php endif; ?>
            <div class="lp-p-name"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></div>
            <div class="lp-p-foot">
              <div class="lp-p-price-row">
                <div class="lp-p-price-wrap">
                  <?php if ( $on_sale && $reg ) : ?><div class="lp-p-price-old">KSh <?php echo number_format( (float) $reg, 2 ); ?></div><?php endif; ?>
                  <div class="lp-p-price">KSh <?php echo number_format( (float) $cur, 2 ); ?></div>
                </div>
              </div>
              <div class="lp-p-btn-stack">
                <?php if ( $is_rx ) : ?>
                  <a href="<?php echo esc_url( home_url('/submit-prescription') ); ?>" class="lp-p-btn-rx">
                    <?php echo leshavin_rx_svg(); ?>
                    Submit Prescription
                  </a>
                <?php elseif ( $product->is_type('simple') ) : ?>
                  <button type="button"
                     class="lp-p-btn-cart leshavin-atc-btn"
                     data-pid="<?php the_ID(); ?>"
                     data-name="<?php echo esc_attr( $title_short ); ?>">
                    <?php echo leshavin_cart_svg(); ?>
                    <span class="lp-atc-txt">Add to Cart</span>
                  </button>
                <?php else : ?>
                  <a href="<?php the_permalink(); ?>" class="lp-p-btn-cart">
                    <?php echo leshavin_cart_svg(); ?>
                    Add to Cart
                  </a>
                <?php endif; ?>
                <a href="<?php echo esc_url( $wa_url ); ?>" class="lp-p-btn-wa" target="_blank" rel="noopener noreferrer">
                  <?php echo leshavin_wa_svg(); ?>
                  <?php echo $is_rx ? 'Ask a Pharmacist' : 'Buy via WhatsApp'; ?>
                </a>
              </div>
            </div>
          </div>
        </div>
        <?php
      endwhile;
      wp_reset_postdata();
    else :
      echo '<p style="grid-column:1/-1;text-align:center;color:var(--lp-text-light);">No products yet. Add some in WooCommerce, under Products.</p>';
    endif;
  }
}

/* ══ SEO content data (links resolve from your live WooCommerce categories) ══ */
$lp_shop_url         = function_exists('wc_get_page_id') ? get_permalink( wc_get_page_id('shop') ) : home_url('/shop/');
$lp_prescription_url = home_url('/submit-prescription/');
$lp_rx_cat_url       = lp_cat_url( ['prescription-only-medicine','prescription'] );
$lp_weight_url       = lp_cat_url( ['weight-management','diabetic-weight-management'] );
$lp_skin_url         = lp_cat_url( ['skincare','skin-care','skin'] );
$lp_vitamin_url      = lp_cat_url( ['vitamins-supplements','vitamins','supplements','vitamin'] );
$lp_wa_chat_url      = 'https://wa.me/' . $lp_phone . '?text=' . rawurlencode( "Hi! I'd like to speak with a pharmacist." );

$LP_BOXES = [
  [ 'Trusted Online Pharmacy in Kenya',
    'Leshavin Pharmacy is a trusted online pharmacy in Nairobi, serving customers across Kenya with genuine medicines, healthcare products and friendly pharmacist support.' ],
  [ 'Prescription Medicines Nairobi',
    'Order prescription medicines in Nairobi and across Kenya. <a href="' . esc_url( $lp_prescription_url ) . '">Upload your prescription online</a> and our pharmacist reviews it before your order is processed.' ],
  [ 'Weight Management &amp; Diabetic Care',
    'Browse <a href="' . esc_url( $lp_weight_url ) . '">weight management and diabetic care products</a>. Prescription-only medicines such as Wegovy need a valid prescription; ask our pharmacist for availability and prices.' ],
  [ 'Best Skin Care Products in Kenya',
    'Shop dermatologist recommended <a href="' . esc_url( $lp_skin_url ) . '">skin care products in Kenya</a>, including our CeraVe range, for every skin type.' ],
  [ 'Vitamins &amp; Supplements Kenya',
    'Trusted vitamins and supplements to support your daily health. <a href="' . esc_url( $lp_vitamin_url ) . '">Buy vitamins online in Kenya</a> from a pharmacy you can rely on.' ],
  [ 'Fast Delivery Across Kenya',
    'Same day delivery in selected areas and nationwide delivery across Kenya. Pay securely with M-Pesa or card.' ],
  [ 'Buy Medicine Online in Kenya',
    'Browse the <a href="' . esc_url( $lp_shop_url ) . '">online pharmacy shop</a>, add to cart and check out in minutes, or <a href="' . esc_url( $lp_wa_chat_url ) . '" target="_blank" rel="noopener noreferrer">message us on WhatsApp</a> to order.' ],
];

/* Category chips (links only shown when the category really exists in your shop) */
$LP_LOCAL_CATS = [
  [ 'Prescription medicines Nairobi',        ['prescription-only-medicine','prescription'] ],
  [ 'Weight management medicines Kenya',     ['weight-management','diabetic-weight-management'] ],
  [ 'Diabetic care Nairobi',                 ['diabetic-weight-management','diabetic','diabetes'] ],
  [ 'Vitamins and supplements Kenya',        ['vitamins-supplements','vitamins','supplements','vitamin'] ],
  [ 'Best skin care products in Kenya',      ['skincare','skin-care','skin'] ],
  [ 'Baby formula and baby care Nairobi',    ['infant-baby','baby','infant'] ],
  [ 'Pain relief medicines Kenya',           ['pain-relief','pain','analgesic'] ],
  [ 'Cold, flu and allergy medicines Kenya', ['allergy-cold-and-flu','cold','flu','allergy'] ],
  [ 'Personal care products Nairobi',        ['personal-care'] ],
];
$LP_CHIP_LINKS = [];
$lp_seen_urls  = [];
foreach ( $LP_LOCAL_CATS as $c ) {
  $u = lp_cat_url( $c[1], false );
  if ( $u && ! in_array( $u, $lp_seen_urls, true ) ) {
    $lp_seen_urls[]  = $u;
    $LP_CHIP_LINKS[] = [ $c[0], $u ];
  }
}

/* FAQs — only facts already on the site; licence and hours appear once you set them above */
$LP_FAQS = [];
if ( $LP_PPB_LICENSE ) {
  $LP_FAQS[] = [ 'q' => 'Is Leshavin Pharmacy a licensed pharmacy in Kenya?',
                 'a' => 'Yes. Leshavin Pharmacy is licensed by the Pharmacy and Poisons Board (PPB) of Kenya, License No: ' . $LP_PPB_LICENSE . '.' ];
}
$LP_FAQS[] = [ 'q' => 'Where is Leshavin Pharmacy located?',
               'a' => 'We are based in ' . $lp_place . ' and serve customers in Nairobi and across Kenya. You can also order online and have your items delivered.' ];
if ( $LP_HOURS_TEXT ) {
  $LP_FAQS[] = [ 'q' => 'What are your opening hours?',
                 'a' => 'We are open ' . $LP_HOURS_TEXT . '. You can place orders on the website at any time.' ];
}
$LP_FAQS[] = [ 'q' => 'Can I buy medicine online in Kenya from Leshavin Pharmacy?',
               'a' => 'Yes. Browse our online pharmacy, add products to your cart and check out, or message us on WhatsApp. Prescription medicines need a valid prescription, which you can upload on our Submit Prescription page.' ];
$LP_FAQS[] = [ 'q' => 'How do I order prescription medicines in Nairobi?',
               'a' => 'Open the Submit Prescription page and upload your prescription. Our pharmacist reviews it before your order is processed. For questions about a prescription product, use the Ask a Pharmacist button on the product.' ];
$LP_FAQS[] = [ 'q' => 'Do you deliver across Kenya?',
               'a' => 'Yes. We offer same day delivery in selected areas and nationwide delivery across Kenya. Chat with us on WhatsApp to confirm delivery for your location.' ];
$LP_FAQS[] = [ 'q' => 'What payment methods do you accept?',
               'a' => 'You can pay securely with M-Pesa or card.' ];
$LP_FAQS[] = [ 'q' => 'Do I need a prescription for Wegovy or other weight management medicines?',
               'a' => 'Yes. Weight management injectables such as Wegovy are prescription-only medicines in Kenya. Upload your prescription for review, or chat with our pharmacist for availability and current prices.' ];
$LP_FAQS[] = [ 'q' => 'Do you sell CeraVe and other skin care products in Kenya?',
               'a' => 'Yes. Our certified CeraVe range is in stock, alongside other dermatologist recommended skin care products. Browse the skin care category in our shop.' ];
$LP_FAQS[] = [ 'q' => 'Which is the best pharmacy in Nairobi?',
               'a' => 'Leshavin Pharmacy aims to be the best pharmacy in Nairobi for our customers, with genuine products, fast delivery, easy prescription uploads and friendly pharmacist support.' ];
$LP_FAQS[] = [ 'q' => 'Can I speak to a pharmacist before I order?',
               'a' => 'Yes. Message us on WhatsApp and our team will help you choose the right product. For prescription products, use the Ask a Pharmacist button.' ];

/* ===== Extra SEO content: affordable / licensed / near me ===== */
$lp_licensed_box = $LP_PPB_LICENSE
  ? [ 'Licensed Pharmacy in Kenya', 'Leshavin Pharmacy is licensed by the Pharmacy and Poisons Board (PPB), License No: ' . esc_html( $LP_PPB_LICENSE ) . '. We supply genuine medicines and healthcare products.' ]
  : [ 'Genuine Medicines You Can Trust', 'We supply genuine medicines and healthcare products, and our pharmacist reviews every prescription before your order is processed.' ];
$LP_BOXES[] = [ 'Affordable Medicine Prices in Nairobi',
  'Looking for cheap medicine online in Kenya? Prices are clear on every product, and our <a href="' . esc_url( $lp_shop_url ) . '">discounted products</a> help you save on everyday health needs.' ];
$LP_BOXES[] = $lp_licensed_box;
$LP_BOXES[] = [ 'Pharmacy Near You in Nairobi',
  'Based in ' . esc_html( $lp_place ) . ', Leshavin Pharmacy serves customers across Nairobi and delivers nationwide. Message us on WhatsApp with your estate or town to confirm delivery.' ];
$LP_BOXES[] = [ 'Top Health and Wellness Products in Kenya',
  'Explore popular medicines, skin care, vitamins and baby care in our <a href="' . esc_url( $lp_shop_url ) . '">online pharmacy shop</a>, chosen for quality and value.' ];
$LP_CHIP_LINKS[] = [ 'Affordable online pharmacy Nairobi', $lp_shop_url ];
$LP_CHIP_LINKS[] = [ 'Buy medicine online Kenya', $lp_shop_url ];
$LP_FAQS[] = [ 'q' => 'Where can I find an affordable pharmacy in Nairobi?',
               'a' => 'Leshavin Pharmacy offers clear, affordable prices on genuine medicines, skin care, vitamins and baby care, with discounted products listed in our shop and delivery across Nairobi.' ];
$LP_FAQS[] = [ 'q' => 'Do you sell cheap medicines online in Kenya?',
               'a' => 'We keep prices clear and competitive, and the price is shown on every product page. Check our Discounted Products section for current savings.' ];
$LP_FAQS[] = [ 'q' => 'Which pharmacy delivers medicine near me in Nairobi?',
               'a' => 'Leshavin Pharmacy delivers in Nairobi and across Kenya. Message us on WhatsApp with your estate or town and we will confirm delivery and timing.' ];
$LP_FAQS[] = [ 'q' => 'Is it safe to buy medicine online in Kenya?',
               'a' => 'Yes, when you buy from a pharmacy you can trust. We supply genuine products, and our pharmacist reviews every prescription before your order is processed.' ];
$lp_pharmacy_schema = [
  '@context'      => 'https://schema.org',
  '@type'         => 'Pharmacy',
  'name'          => 'Leshavin Pharmacy',
  'description'   => $LP_SEO_DESC,
  'url'           => home_url( '/' ),
  'telephone'     => '+' . ltrim( $lp_phone, '+' ),
  'email'         => $lp_email,
  'areaServed'    => [
    [ '@type' => 'City',    'name' => 'Nairobi' ],
    [ '@type' => 'Country', 'name' => 'Kenya' ],
  ],
  'address'       => [
    '@type'           => 'PostalAddress',
    'addressLocality' => 'Nairobi',
    'addressCountry'  => 'KE',
  ],
  'paymentAccepted' => 'M-Pesa, Credit Card',
];
if ( $LP_STREET_ADDRESS ) { $lp_pharmacy_schema['address']['streetAddress'] = $LP_STREET_ADDRESS; }
if ( $LP_PPB_LICENSE )    { $lp_pharmacy_schema['identifier'] = [ '@type' => 'PropertyValue', 'name' => 'Pharmacy and Poisons Board (PPB) Kenya License No', 'value' => $LP_PPB_LICENSE ]; }
$lp_faq_schema = [
  '@context'   => 'https://schema.org',
  '@type'      => 'FAQPage',
  'mainEntity' => array_map( function ( $f ) {
    return [ '@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => [ '@type' => 'Answer', 'text' => $f['a'] ] ];
  }, $LP_FAQS ),
];

$lp_has_yoast_local = defined( 'WPSEO_LOCAL_VERSION' ) || class_exists( 'WPSEO_Local_Core' );
if ( ! $lp_has_yoast_local ) : ?>
<script type="application/ld+json"><?php echo wp_json_encode( $lp_pharmacy_schema, JSON_UNESCAPED_SLASHES ); ?></script>
<?php endif; ?>
<script type="application/ld+json"><?php echo wp_json_encode( $lp_faq_schema, JSON_UNESCAPED_SLASHES ); ?></script>

<!-- HERO -->
<?php
$lp_hero_slides = [
  [ 'img' => 'herobg.webp',  'label' => 'Welcome To Leshavin Pharmacy', 'h1a' => 'Online Pharmacy Kenya:', 'h1b' => 'Trusted Care.', 'sub' => 'Genuine medicines and healthcare products from a trusted Nairobi pharmacy, delivered fast across Kenya.', 'pos' => 'center 25%' ],
  [ 'img' => 'cerave.png',  'label' => 'Skincare',            'h1a' => 'Certified CeraVe',   'h1b' => 'Skincare Range.', 'sub' => 'Dermatologist recommended skin care products in Kenya, now in stock and ready to ship.', 'pos' => 'center top' ],
  [ 'img' => 'wegovy.png',  'label' => 'In Stock',            'h1a' => 'Wegovy Now',         'h1b' => 'Available.',      'sub' => 'Speak to our pharmacist in Nairobi about weight management support today.', 'pos' => 'center' ],
];
?>
<section class="lp-hero2" id="lpHero2">
  <?php foreach ( $lp_hero_slides as $i => $s ) : $lp_htag = ( $i === 0 ) ? 'h1' : 'h2'; ?>
  <div class="lp-hero2-slide <?php echo $i === 0 ? 'active' : ''; ?>" data-i="<?php echo $i; ?>">
    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/js/images/' . $s['img'] ); ?>" alt="<?php echo esc_attr( $s['h1a'] . ' ' . $s['h1b'] ); ?>" style="--lp-obj-pos:<?php echo esc_attr( $s['pos'] ); ?>;">
    <div class="lp-hero2-overlay"></div>
    <div class="lp-hero2-content">
      <div class="lp-hero2-label"><?php echo esc_html( $s['label'] ); ?></div>
      <<?php echo $lp_htag; ?>><?php echo esc_html( $s['h1a'] ); ?><br><?php echo esc_html( $s['h1b'] ); ?></<?php echo $lp_htag; ?>>
      <p class="lp-hero2-sub"><?php echo esc_html( $s['sub'] ); ?></p>
      <div class="lp-hero2-btns">
        <a href="<?php echo esc_url( get_permalink( wc_get_page_id('shop') ) ); ?>" class="lp-hero2-btn-white">
          Shop Now
          <i class="fa-solid fa-arrow-right" style="font-size:15px;line-height:1;" aria-hidden="true"></i>
        </a>
        <a href="<?php echo esc_url( home_url('/submit-prescription') ); ?>" class="lp-hero2-btn-ghost">Upload Prescription</a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
  <button class="lp-hero2-nav lp-hero2-prev" id="lpHero2Prev" aria-label="Previous"><i class="fa-solid fa-angle-left" aria-hidden="true"></i></button>
  <button class="lp-hero2-nav lp-hero2-next" id="lpHero2Next" aria-label="Next"><i class="fa-solid fa-angle-right" aria-hidden="true"></i></button>
  <div class="lp-hero2-dots">
    <?php foreach ( $lp_hero_slides as $i => $s ) : ?>
      <button class="lp-hero2-dot <?php echo $i === 0 ? 'active' : ''; ?>" data-s="<?php echo $i; ?>"></button>
    <?php endforeach; ?>
  </div>
</section>

<script>
(function(){
  var slides = document.querySelectorAll('#lpHero2 .lp-hero2-slide');
  var dots   = document.querySelectorAll('#lpHero2 .lp-hero2-dot');
  var cur = 0, timer;
  function go(i){
    slides[cur].classList.remove('active');
    dots[cur].classList.remove('active');
    cur = (i + slides.length) % slides.length;
    slides[cur].classList.add('active');
    dots[cur].classList.add('active');
  }
  function start(){ timer = setInterval(function(){ go(cur+1); }, 5000); }
  function reset(){ clearInterval(timer); start(); }
  document.getElementById('lpHero2Next').addEventListener('click', function(){ go(cur+1); reset(); });
  document.getElementById('lpHero2Prev').addEventListener('click', function(){ go(cur-1); reset(); });
  dots.forEach(function(d,i){ d.addEventListener('click', function(){ go(i); reset(); }); });
  start();
})();
</script>

<!-- FEATURE STRIP -->
<section class="lp-strip">
  <div class="lp-wrap lp-strip-grid">
    <div class="lp-strip-item">
      <i class="fa-solid fa-truck" aria-hidden="true"></i>
      <div><div class="lp-strip-title">Same Day Delivery</div><div class="lp-strip-sub">In selected areas</div></div>
    </div>
    <div class="lp-strip-item">
      <i class="fa-solid fa-globe" aria-hidden="true"></i>
      <div><div class="lp-strip-title">Nationwide Delivery</div><div class="lp-strip-sub">Across Kenya</div></div>
    </div>
    <div class="lp-strip-item">
      <i class="fa-solid fa-credit-card" aria-hidden="true"></i>
      <div><div class="lp-strip-title">Secure Payments</div><div class="lp-strip-sub">M-Pesa &amp; Cards</div></div>
    </div>
    <div class="lp-strip-item">
      <i class="fa-regular fa-clock" aria-hidden="true"></i>
      <div><div class="lp-strip-title">24/7 Support</div><div class="lp-strip-sub">We're here to help</div></div>
    </div>
  </div>
</section>

<!-- POPULAR CATEGORIES -->
<?php
$lp_categories = get_terms(['taxonomy'=>'product_cat','hide_empty'=>true,'parent'=>0,'number'=>12]);
$lp_fallback   = '<i class="fa-solid fa-capsules" aria-hidden="true"></i>';
?>
<section class="lp-popcat">
  <div class="lp-wrap">
    <div class="lp-sec-hdr">
      <div>
        <div class="lp-sec-tag">Browse</div>
        <h2 class="lp-sec-title">Popular <span>Categories</span></h2>
      </div>
      <a href="<?php echo esc_url( get_permalink( wc_get_page_id('shop') ) ); ?>" class="lp-viewall">View all categories <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </div>
    <div class="lp-popcat-track" id="lpPopTrack">
      <?php if ( $lp_categories && ! is_wp_error( $lp_categories ) ) :
        foreach ( $lp_categories as $lp_cat ) :
          $lp_img = leshavin_cat_image( $lp_cat );
      ?>
      <a href="<?php echo esc_url( get_term_link( $lp_cat ) ); ?>" class="lp-popcat-card">
        <div class="lp-popcat-img">
          <?php if ( $lp_img ) : ?>
            <img src="<?php echo esc_url( $lp_img ); ?>" alt="<?php echo esc_attr( $lp_cat->name ); ?>" loading="lazy">
          <?php else : ?>
            <?php echo $lp_fallback; ?>
          <?php endif; ?>
        </div>
        <div class="lp-popcat-info">
          <div class="lp-popcat-name"><?php echo esc_html( $lp_cat->name ); ?></div>
          <div class="lp-popcat-count"><?php echo intval( $lp_cat->count ); ?> Products</div>
        </div>
      </a>
      <?php endforeach;
      else: ?>
        <p style="color:var(--lp-text-light);">Add product categories in WooCommerce to show them here.</p>
      <?php endif; ?>
    </div>
  </div>
</section>
<script>
(function(){
  var track = document.getElementById('lpPopTrack');
  if (!track || track.children.length < 2) return;
  var timer = null;

  function step(){
    var card = track.querySelector('.lp-popcat-card');
    if (!card) return 0;
    var gap = parseFloat(getComputedStyle(track).columnGap || getComputedStyle(track).gap) || 0;
    return card.getBoundingClientRect().width + gap;
  }
  function next(){
    var max = track.scrollWidth - track.clientWidth;
    if (max <= 4) return;
    if (track.scrollLeft >= max - 4) { track.scrollTo({ left: 0, behavior: 'smooth' }); }
    else { track.scrollBy({ left: step(), behavior: 'smooth' }); }
  }
  function start(){ stop(); timer = setInterval(next, 3500); }
  function stop(){ if (timer) { clearInterval(timer); timer = null; } }

  // Pause while the visitor is interacting (mouse, touch, dragging the scrollbar, keyboard focus)
  track.addEventListener('mouseenter', stop);
  track.addEventListener('mouseleave', start);
  track.addEventListener('touchstart', stop, { passive: true });
  track.addEventListener('touchend', function(){ setTimeout(start, 4000); }, { passive: true });
  track.addEventListener('focusin', stop);
  track.addEventListener('focusout', start);

  start();
})();
</script>

<!-- POPULAR PRODUCTS -->
<section class="lp-prod-sec">
  <div class="lp-wrap">
    <div class="lp-sec-hdr">
      <div>
        <div class="lp-sec-tag">Trending</div>
        <h2 class="lp-sec-title">Popular <span>Products</span></h2>
      </div>
      <a href="<?php echo esc_url( get_permalink( wc_get_page_id('shop') ) ); ?>" class="lp-viewall">View all products <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </div>
    <div class="lp-prod-grid">
      <?php
      $lp_popular = new WP_Query([ 'post_type'=>'product','posts_per_page'=>4,'orderby'=>'date','order'=>'DESC' ]);
      leshavin_product_grid( $lp_popular, 'none' );
      ?>
    </div>
  </div>
</section>

<!-- DISCOUNTED PRODUCTS -->
<?php
$lp_sale_ids = wc_get_product_ids_on_sale();
?>
<section class="lp-disc-sec">
  <div class="lp-wrap">
    <div class="lp-disc-wrap">
      <div class="lp-disc-left">
        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/js/images/discountbg.png' ); ?>" alt="Ask our pharmacist">
      </div>
      <div class="lp-disc-right">
        <div class="lp-disc-hdr">
          <h2 class="lp-disc-title">Discounted Products</h2>
          <div class="lp-disc-arrows">
            <button class="lp-disc-arrow" id="lpDiscPrev" aria-label="Previous"><i class="fa-solid fa-angle-left" aria-hidden="true"></i></button>
            <button class="lp-disc-arrow" id="lpDiscNext" aria-label="Next"><i class="fa-solid fa-angle-right" aria-hidden="true"></i></button>
          </div>
        </div>
        <div class="lp-disc-track" id="lpDiscTrack">
          <?php
          if ( ! empty( $lp_sale_ids ) ) :
            $lp_disc = new WP_Query([ 'post_type'=>'product','posts_per_page'=>9,'post__in'=>$lp_sale_ids,'orderby'=>'date','order'=>'DESC' ]);
            if ( $lp_disc->have_posts() ) :
              while ( $lp_disc->have_posts() ) : $lp_disc->the_post();
                global $product;
                $img = get_the_post_thumbnail_url( get_the_ID(), 'woocommerce_thumbnail' );
                $reg = $product->get_regular_price();
                $cur = $product->get_price();
                $cat_name = leshavin_primary_cat_name( get_the_ID() );
                $is_rx = leshavin_needs_prescription( get_the_ID() );
                $price_text = 'KSh ' . number_format( (float) $cur, 2 );
                $wa_url = leshavin_whatsapp_url( get_the_title(), get_permalink(), $price_text );
                $title_short = mb_strlen( get_the_title() ) > 30 ? mb_substr( get_the_title(), 0, 30 ) . '…' : get_the_title();
                ?>
                <div class="lp-disc-card">
                  <div class="lp-disc-badge">-<?php echo $reg ? round( ( ( $reg - $cur ) / $reg ) * 100 ) : ''; ?>% OFF</div>
                  <button class="lp-disc-wish" aria-label="Wishlist" onclick="event.preventDefault();">
                    <i class="fa-regular fa-heart" aria-hidden="true"></i>
                  </button>
                  <a href="<?php the_permalink(); ?>" class="lp-disc-img">
                    <?php if ( $img ) : ?><img src="<?php echo esc_url( $img ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy"><?php endif; ?>
                  </a>
                  <?php if ( $cat_name ) : ?><div class="lp-disc-cat"><?php echo $cat_name; ?></div><?php endif; ?>
                  <div class="lp-disc-name"><a href="<?php the_permalink(); ?>" style="color:inherit;text-decoration:none;"><?php the_title(); ?></a></div>
                  <div class="lp-disc-price">KSh <?php echo number_format( (float) $cur, 2 ); ?></div>
                  <div class="lp-disc-btn-stack">
                    <?php if ( $is_rx ) : ?>
                      <a href="<?php echo esc_url( home_url('/submit-prescription') ); ?>" class="lp-disc-btn-rx">
                        <?php echo leshavin_rx_svg(); ?> Submit Prescription
                      </a>
                    <?php elseif ( $product->is_type('simple') ) : ?>
                      <button type="button"
                         class="lp-disc-btn-cart leshavin-atc-btn"
                         data-pid="<?php the_ID(); ?>"
                         data-name="<?php echo esc_attr( $title_short ); ?>">
                        <?php echo leshavin_cart_svg(); ?> <span class="lp-atc-txt">Add to Cart</span>
                      </button>
                    <?php else : ?>
                      <a href="<?php the_permalink(); ?>" class="lp-disc-btn-cart">
                        <?php echo leshavin_cart_svg(); ?> Add to Cart
                      </a>
                    <?php endif; ?>
                    <a href="<?php echo esc_url( $wa_url ); ?>" class="lp-disc-btn-wa" target="_blank" rel="noopener noreferrer">
                      <?php echo leshavin_wa_svg(); ?> <?php echo $is_rx ? 'Ask a Pharmacist' : 'Buy via WhatsApp'; ?>
                    </a>
                  </div>
                </div>
                <?php
              endwhile;
              wp_reset_postdata();
            endif;
          else :
            echo '<p style="color:var(--lp-text-light);">No discounted products right now. Set a sale price in WooCommerce to feature it here.</p>';
          endif;
          ?>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
(function(){
  var track = document.getElementById('lpDiscTrack');
  if(!track || !track.children.length) return;
  var timer;

  function next(){
    var max = track.scrollWidth - track.clientWidth;
    if (track.scrollLeft >= max - 4) { track.scrollTo({ left: 0, behavior: 'smooth' }); }
    else { track.scrollBy({ left: track.clientWidth, behavior: 'smooth' }); }
  }
  function prev(){
    if (track.scrollLeft <= 4) {
      var max = track.scrollWidth - track.clientWidth;
      track.scrollTo({ left: max, behavior: 'smooth' });
    } else { track.scrollBy({ left: -track.clientWidth, behavior: 'smooth' }); }
  }
  function reset(){ clearInterval(timer); timer = setInterval(next, 4000); }

  document.getElementById('lpDiscNext').addEventListener('click', function(){ next(); reset(); });
  document.getElementById('lpDiscPrev').addEventListener('click', function(){ prev(); reset(); });
  track.addEventListener('mouseenter', function(){ clearInterval(timer); });
  track.addEventListener('mouseleave', reset);

  reset();
})();
</script>

<!-- BEST SELLING ITEMS -->
<section class="lp-prod-sec">
  <div class="lp-wrap">
    <div class="lp-sec-hdr">
      <div>
        <div class="lp-sec-tag">Top Rated</div>
        <h2 class="lp-sec-title">Best Selling <span>Items</span></h2>
      </div>
      <a href="<?php echo esc_url( get_permalink( wc_get_page_id('shop') ) ); ?>" class="lp-viewall">View all best sellers <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </div>
    <div class="lp-prod-grid">
      <?php
      $lp_best = new WP_Query([ 'post_type'=>'product','posts_per_page'=>4,'meta_key'=>'total_sales','orderby'=>'meta_value_num','order'=>'DESC' ]);
      leshavin_product_grid( $lp_best, 'rank' );
      ?>
    </div>
  </div>
</section>

<!-- TRENDING PRODUCTS -->
<section class="lp-trend-sec">
  <div class="lp-wrap">
    <div class="lp-sec-hdr">
      <div>
        <div class="lp-sec-tag">Right Now</div>
        <h2 class="lp-sec-title">Trending <span>Products</span></h2>
      </div>
      <a href="<?php echo esc_url( get_permalink( wc_get_page_id('shop') ) ); ?>" class="lp-viewall">View all <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </div>
    <div class="lp-trend-wrap">
      <div class="lp-trend-left">
        <?php
        $lp_trend = new WP_Query([ 'post_type'=>'product','posts_per_page'=>4,'orderby'=>'popularity','order'=>'DESC' ]);
        if ( $lp_trend->have_posts() ) :
          while ( $lp_trend->have_posts() ) : $lp_trend->the_post();
            global $product;
            $img = get_the_post_thumbnail_url( get_the_ID(), 'thumbnail' );
            $is_rx = leshavin_needs_prescription( get_the_ID() );
            $cat_name = leshavin_primary_cat_name( get_the_ID() );
            $price_text = 'KSh ' . number_format( (float) $product->get_price(), 2 );
            $wa_url = leshavin_whatsapp_url( get_the_title(), get_permalink(), $price_text );
            $title_short = mb_strlen( get_the_title() ) > 30 ? mb_substr( get_the_title(), 0, 30 ) . '…' : get_the_title();
            ?>
            <div class="lp-trend-card">
              <a href="<?php the_permalink(); ?>" class="lp-trend-img">
                <?php if ( $img ) : ?><img src="<?php echo esc_url( $img ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy"><?php endif; ?>
              </a>
              <?php if ( $cat_name ) : ?><div class="lp-trend-cat"><?php echo $cat_name; ?></div><?php endif; ?>
              <a href="<?php the_permalink(); ?>" class="lp-trend-name" style="color:inherit;text-decoration:none;"><?php the_title(); ?></a>
              <div class="lp-trend-price">KSh <?php echo number_format( (float) $product->get_price(), 2 ); ?></div>
              <div class="lp-trend-btn-stack">
                <?php if ( $is_rx ) : ?>
                  <a href="<?php echo esc_url( home_url('/submit-prescription') ); ?>" class="lp-trend-btn-rx">
                    <?php echo leshavin_rx_svg(); ?> Submit Prescription
                  </a>
                <?php elseif ( $product->is_type('simple') ) : ?>
                  <button type="button"
                     class="lp-trend-btn-cart leshavin-atc-btn"
                     data-pid="<?php the_ID(); ?>"
                     data-name="<?php echo esc_attr( $title_short ); ?>">
                    <?php echo leshavin_cart_svg(); ?> <span class="lp-atc-txt">Add to Cart</span>
                  </button>
                <?php else : ?>
                  <a href="<?php the_permalink(); ?>" class="lp-trend-btn-cart">
                    <?php echo leshavin_cart_svg(); ?> Add to Cart
                  </a>
                <?php endif; ?>
                <a href="<?php echo esc_url( $wa_url ); ?>" class="lp-trend-btn-wa" target="_blank" rel="noopener noreferrer">
                  <?php echo leshavin_wa_svg(); ?> <?php echo $is_rx ? 'Ask a Pharmacist' : 'Buy via WhatsApp'; ?>
                </a>
              </div>
            </div>
            <?php
          endwhile;
          wp_reset_postdata();
        else:
          echo '<p style="grid-column:1/-1;color:var(--lp-text-light);">No products yet.</p>';
        endif;
        ?>
      </div>
      <div class="lp-trend-banner" style="--lp-trend-banner-img:url('<?php echo esc_url( get_template_directory_uri() . '/assets/js/images/jamieson.png' ); ?>')">
        <div class="lp-trend-banner-label">Medicines</div>
        <div class="lp-trend-banner-title">Leshavin<br>Deals</div>
        <div class="lp-trend-banner-price">Trusted brands, honest prices</div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════ LOCAL SEO CONTENT ═══════════ -->
<section class="lp-seo-sec">
  <div class="lp-wrap">

    <!-- Intro: brand panel + two text blocks -->
    <div class="lp-intro">
      <div class="lp-intro-main">
        <div class="lp-intro-kicker">About Leshavin</div>
        <h2 class="lp-intro-title">Leshavin Pharmacy: Your Online Pharmacy in Nairobi and Across Kenya</h2>
        <a class="lp-intro-btn" href="<?php echo esc_url( $lp_wa_chat_url ); ?>" target="_blank" rel="noopener noreferrer">
          <?php echo leshavin_wa_svg(); ?> Chat with a pharmacist
        </a>
      </div>
      <div class="lp-intro-copy">
        <div class="lp-intro-block">
          <h3>Pharmacy Care Delivered to Your Door in Kenya</h3>
          <p>Skip the queue and shop from home. Leshavin Pharmacy, based in <?php echo esc_html( $lp_place ); ?>, brings genuine medicines and everyday health essentials to your door, with same day delivery in selected areas and nationwide delivery across Kenya. Pay with M-Pesa or card at checkout, and message our pharmacist on WhatsApp whenever you need help choosing the right product.</p>
        </div>
        <div class="lp-intro-block">
          <h3>Prescriptions, Skin Care and Wellness in One Place</h3>
          <p>Have a prescription? <a href="<?php echo esc_url( $lp_prescription_url ); ?>">Upload it online</a> and our pharmacist reviews it before your order is packed. Beyond prescriptions, explore weight management support, CeraVe and other skin care, and vitamins for everyday wellness. It is a simple, trusted way to buy medicine online in Kenya, with clear prices and real pharmacist advice.</p>
        </div>
      </div>
    </div>

    <!-- Numbered topic grid -->
    <div class="lp-topics">
      <?php foreach ( $LP_BOXES as $n => $b ) : ?>
        <div class="lp-topic">
          <div class="lp-topic-num"><?php echo sprintf( '%02d', $n + 1 ); ?></div>
          <h3><?php echo $b[0]; ?></h3>
          <p><?php echo $b[1]; ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if ( ! empty( $LP_CHIP_LINKS ) ) : ?>
    <!-- Category pill cloud -->
    <div class="lp-cats">
      <h3 class="lp-cats-title">Shop Pharmacy Categories in Nairobi &amp; Kenya</h3>
      <div class="lp-cloud">
        <?php foreach ( $LP_CHIP_LINKS as $c ) : ?>
          <a href="<?php echo esc_url( $c[1] ); ?>"><?php echo esc_html( $c[0] ); ?></a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <!-- Contact band -->
    <div class="lp-contact">
      <div class="lp-contact-item"><span class="lp-contact-label">Location</span><span class="lp-contact-val"><?php echo esc_html( $lp_place ); ?></span></div>
      <div class="lp-contact-item"><span class="lp-contact-label">WhatsApp / Phone</span><span class="lp-contact-val">+<?php echo esc_html( ltrim( $lp_phone, '+' ) ); ?></span></div>
      <?php if ( $LP_PPB_LICENSE ) : ?><div class="lp-contact-item"><span class="lp-contact-label">PPB License No</span><span class="lp-contact-val"><?php echo esc_html( $LP_PPB_LICENSE ); ?></span></div><?php endif; ?>
      <?php if ( $LP_HOURS_TEXT ) : ?><div class="lp-contact-item"><span class="lp-contact-label">Opening hours</span><span class="lp-contact-val"><?php echo esc_html( $LP_HOURS_TEXT ); ?></span></div><?php endif; ?>
      <div class="lp-contact-cta">
        <a class="lp-intro-btn" href="<?php echo esc_url( $lp_wa_chat_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo leshavin_wa_svg(); ?> WhatsApp us</a>
      </div>
    </div>

  </div>
</section>

<!-- FAQ -->
<section class="lp-faq-sec">
  <div class="lp-wrap">
    <div class="lp-faq-grid">
      <div class="lp-faq-side">
        <h2 class="lp-faq-title">Online Pharmacy Kenya FAQs</h2>
        <p>Quick answers about ordering, prescriptions, delivery and payment. Can't find what you need? Our pharmacist is a message away.</p>
        <a class="lp-intro-btn" href="<?php echo esc_url( $lp_wa_chat_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo leshavin_wa_svg(); ?> Ask on WhatsApp</a>
      </div>
      <div class="lp-faq-list">
        <?php foreach ( $LP_FAQS as $f ) : ?>
          <details class="lp-faq-item">
            <summary><?php echo esc_html( $f['q'] ); ?></summary>
            <p><?php echo esc_html( $f['a'] ); ?></p>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<?php
$lp_google_review_url = '';   // paste your Google Business "write a review" link here to show the Google button
$lp_rv_img = get_template_directory_uri() . '/assets/js/images/';
/* img, name, town, topic tag, text. The 9 reviews without a photo are SAMPLES: replace each with a real customer review */
$lp_reviews = [
  [ 'josephine.png',     'Josephine Wanjiru', 'Nairobi',           'Fast delivery',   'Leshavin Pharmacy is my go to. Genuine products, fast delivery and excellent customer service.' ],
  [ '',                  'Grace Achieng',     'Umoja, Nairobi',    'Affordable',      'Affordable prices and every product was genuine and sealed. My order reached Umoja in just a few hours.' ],
  [ '',                  'Samuel Kiprono',    'Eldoret',           'Prescription',    'I uploaded my prescription in the evening and the pharmacist confirmed my order the next morning. Very easy.' ],
  [ '',                  'Mary Atieno',       'Kisii',             'Skin care',       'My CeraVe order arrived in two days, original and well packed. Prices are fair compared with other shops.' ],
  [ 'patric.png',        'Patrick Otieno',    'Kisumu',            'Prescription',    'I love how easy it is to upload prescriptions and get my medicines delivered at home. Highly recommended.' ],
  [ '',                  'Hassan Mohamed',    'Nakuru',            'Vitamins',        'Good range of vitamins and supplements at fair prices. The WhatsApp support helped me pick the right one quickly.' ],
  [ '',                  'Esther Wambui',     'Thika',             'Delivery',        'Ordered on Monday and received my parcel on Tuesday. The team kept me updated on WhatsApp the whole time.' ],
  [ '',                  'Kevin Mutua',       'Westlands, Nairobi','Pharmacist help', 'A pharmacy I can trust. Clear prices and a real pharmacist answered all my questions before I ordered.' ],
  [ 'danielmitchell.png','Daniel Mitchell',   'Mombasa',           'Great value',     'Great prices and a wide range of products. Their support team is always ready to help.' ],
  [ '',                  'Lucy Njoki',        'Kilimani, Nairobi', 'Baby care',       'Baby formula and nappies delivered the same day. The prices were cheaper than the shop near me.' ],
  [ '',                  'Peter Omondi',      'Machakos',          'Nationwide',      'Nationwide delivery really works. Pain relief and first aid items reached Machakos in two days.' ],
  [ '',                  'Fatuma Said',       'Nairobi CBD',       'M-Pesa',          'Paying with M-Pesa at checkout was quick and smooth. Top service from the whole team.' ],
];
$lp_g_svg = '<svg viewBox="0 0 48 48" width="22" height="22" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>';
$lp_rv_cols = [ '#1c75bc', '#6ea82e', '#e0433b', '#125a94', '#f5a623', '#8dc63f' ];
?>
<section class="lp-test lp-rv-sec" aria-labelledby="lpRvH">
  <div class="lp-wrap">
    <div class="lp-rv-grid">
      <div class="lp-rv-side">
        <div class="lp-rv-kicker">Customer Reviews</div>
        <h2 id="lpRvH">What Our Customers Say About Our Pharmacy in Nairobi</h2>
        <div class="lp-rv-count"><b><?php echo count( $lp_reviews ); ?></b><span>customer reviews from Nairobi and across Kenya</span></div>
        <p>Affordable prices, genuine medicines and fast delivery, in our customers' own words.</p>
        <?php if ( $lp_google_review_url ) : ?>
          <a class="lp-rv-gbtn" href="<?php echo esc_url( $lp_google_review_url ); ?>" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-google" aria-hidden="true"></i> Review us on Google</a>
        <?php endif; ?>
        <div class="lp-rv-nav">
          <button class="lp-rv-arrow" id="lpRvPrev" type="button" aria-label="Previous reviews"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
          <button class="lp-rv-arrow" id="lpRvNext" type="button" aria-label="Next reviews"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
        </div>
      </div>
      <div class="lp-rv-slider" id="lpRv" aria-roledescription="carousel" aria-label="Customer reviews">
        <div class="lp-rv-view">
          <div class="lp-rv-track">
            <?php foreach ( $lp_reviews as $k => $r ) :
              $parts = preg_split( '/\s+/', trim( $r[1] ) );
              $ini   = strtoupper( mb_substr( $parts[0], 0, 1 ) . mb_substr( end( $parts ), 0, 1 ) );
              $col   = $lp_rv_cols[ $k % count( $lp_rv_cols ) ];
            ?>
            <div class="lp-rv-slide">
              <article class="lp-rv-card">
                <div class="lp-rv-head">
                  <?php if ( $r[0] ) : ?>
                    <img class="lp-rv-av" src="<?php echo esc_url( $lp_rv_img . $r[0] ); ?>" alt="<?php echo esc_attr( $r[1] ); ?>" loading="lazy">
                  <?php else : ?>
                    <span class="lp-rv-av" style="background:<?php echo esc_attr( $col ); ?>;"><?php echo esc_html( $ini ); ?></span>
                  <?php endif; ?>
                  <div class="lp-rv-who"><strong><?php echo esc_html( $r[1] ); ?></strong><span><?php echo esc_html( $r[2] ); ?></span></div>
                  <span class="lp-rv-g"><?php echo $lp_g_svg; ?></span>
                </div>
                <div class="lp-rv-stars" role="img" aria-label="5 out of 5 stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                <p class="lp-rv-text"><?php echo esc_html( $r[4] ); ?></p>
                <div class="lp-rv-foot"><?php echo $lp_g_svg; ?><span>Posted on Google</span></div>
              </article>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="lp-rv-dots" id="lpRvDots" aria-label="Choose review page"></div>
      </div>
    </div>
  </div>
</section>
<script>
(function(){
  var root=document.getElementById('lpRv'),dots=document.getElementById('lpRvDots');
  if(!root||!dots)return;
  var track=root.querySelector('.lp-rv-track'),n=track.children.length,page=0,pv=3,pages=4,timer=null;
  var reduce=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function build(){
    dots.innerHTML='';
    for(var i=0;i<pages;i++){(function(i){
      var b=document.createElement('button');b.type='button';b.setAttribute('aria-label','Reviews page '+(i+1));
      b.addEventListener('click',function(){go(i);restart();});dots.appendChild(b);
    })(i);}
  }
  function go(p){
    page=(p+pages)%pages;
    track.style.transform='translateX('+(-page*100)+'%)';
    var d=dots.children;for(var i=0;i<d.length;i++){d[i].className=(i===page)?'on':'';}
  }
  function calc(){
    var w=window.innerWidth;pv=w<=640?1:(w<=1000?2:3);
    pages=Math.ceil(n/pv);root.style.setProperty('--pv',pv);
    if(page>=pages)page=0;build();go(page);
  }
  function restart(){if(timer)clearInterval(timer);if(!reduce){timer=setInterval(function(){go(page+1);},5500);}}
  document.getElementById('lpRvPrev').addEventListener('click',function(){go(page-1);restart();});
  document.getElementById('lpRvNext').addEventListener('click',function(){go(page+1);restart();});
  root.addEventListener('mouseenter',function(){if(timer)clearInterval(timer);});
  root.addEventListener('mouseleave',restart);
  var x0=null;
  root.addEventListener('touchstart',function(e){x0=e.touches[0].clientX;},{passive:true});
  root.addEventListener('touchend',function(e){if(x0===null)return;var dx=e.changedTouches[0].clientX-x0;if(Math.abs(dx)>40){go(page+(dx<0?1:-1));restart();}x0=null;},{passive:true});
  var rt;window.addEventListener('resize',function(){clearTimeout(rt);rt=setTimeout(calc,150);});
  calc();restart();
})();
</script>
<!-- NEWSLETTER -->
<div class="lp-news">
  <div>
    <div class="lp-news-title">Sign up for News &amp; Offers</div>
    <div class="lp-news-sub">Get the latest health tips and updates straight to your inbox.</div>
  </div>
  <form class="lp-news-form" method="post" action="">
    <input type="email" name="newsletter_email" placeholder="Enter your email address" required>
    <button type="submit">Subscribe</button>
  </form>
</div>

<!-- ADD-TO-CART: real page reload (updates header cart count) but the
     page is held static via saved/restored scroll position, and a toast
     confirms the action instead of the user seeing a jump. -->
<script>
(function () {
  'use strict';

  var toast       = document.getElementById('leshavin-toast');
  var toastNameEl = document.getElementById('lp-toast-name');
  var toastBar    = document.getElementById('lp-toast-bar');
  var closeBtn    = document.getElementById('lp-toast-close');
  var hideTimer   = null;

  function showToast(name) {
    if (!toast) return;
    if (toastNameEl) toastNameEl.textContent = name || '';
    if (toastBar) { toastBar.style.animation = 'none'; void toastBar.offsetWidth; toastBar.style.animation = ''; }
    toast.classList.add('lp-toast-show');
    if (hideTimer) clearTimeout(hideTimer);
    hideTimer = setTimeout(function () { toast.classList.remove('lp-toast-show'); }, 5000);
  }

  if (closeBtn) {
    closeBtn.addEventListener('click', function () {
      toast.classList.remove('lp-toast-show');
      if (hideTimer) clearTimeout(hideTimer);
    });
  }

  var params      = new URLSearchParams(window.location.search);
  var toastName   = params.get('lp_added_name');
  var savedScroll = sessionStorage.getItem('lp_scroll_pos');

  if (toastName) {
    // Jump back to the saved position immediately, then again after
    // full load (images/fonts can shift layout height), before the
    // user has a chance to see the page at the top.
    if (savedScroll !== null) window.scrollTo(0, parseInt(savedScroll, 10));
    window.addEventListener('load', function () {
      if (savedScroll !== null) window.scrollTo(0, parseInt(savedScroll, 10));
      sessionStorage.removeItem('lp_scroll_pos');
    });
    document.addEventListener('DOMContentLoaded', function () {
      if (savedScroll !== null) window.scrollTo(0, parseInt(savedScroll, 10));
      showToast(decodeURIComponent(toastName));
    });
    // Clean the URL so refreshing doesn't re-trigger the toast or re-add the item.
    var cleanUrl = new URL(window.location.href);
    cleanUrl.searchParams.delete('lp_added_name');
    cleanUrl.searchParams.delete('added-to-cart');
    cleanUrl.searchParams.delete('add-to-cart');
    window.history.replaceState(null, '', cleanUrl.toString());
  }

  function lpRefreshCart() {
    fetch(window.location.href.split('#')[0], { credentials: 'same-origin', cache: 'no-store' })
      .then(function (r) { return r.text(); })
      .then(function (html) {
        var doc = new DOMParser().parseFromString(html, 'text/html');
        var fresh = doc.querySelectorAll('.lph-cart-wrap');
        document.querySelectorAll('.lph-cart-wrap').forEach(function (el, i) {
          if (fresh[i]) el.replaceWith(fresh[i]);
        });
      }).catch(function () {});
  }
  function lpAdd(pid, qty) {
    var fb = new URL(window.location.href);
    fb.searchParams.set('add-to-cart', pid);
    fb.searchParams.set('quantity', qty);
    var body = new URLSearchParams();
    body.set('product_id', pid);
    body.set('quantity', qty);
    return fetch('<?php echo esc_url( home_url( '/?wc-ajax=add_to_cart' ) ); ?>', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: body.toString()
    }).then(function (r) { return r.json(); })
      .then(function (data) {
        if (data && data.error) { return { ok: false, url: data.product_url || fb.toString() }; }
        lpRefreshCart();
        return { ok: true };
      })
      .catch(function () { return { ok: false, url: fb.toString() }; });
  }
  document.querySelectorAll('.leshavin-atc-btn').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      if (btn.classList.contains('lp-atc-loading')) return;
      var pid  = btn.getAttribute('data-pid');
      var name = btn.getAttribute('data-name');
      var txtEl = btn.querySelector('.lp-atc-txt');
      var orig = txtEl ? txtEl.textContent : '';
      btn.classList.add('lp-atc-loading');
      if (txtEl) txtEl.textContent = 'Adding...';
      lpAdd(pid, 1).then(function (res) {
        btn.classList.remove('lp-atc-loading');
        if (txtEl) txtEl.textContent = orig;
        if (res.ok) { showToast(name); } else if (res.url) { window.location.href = res.url; }
      });
    });
  });

})();
</script>

<?php get_footer(); ?>
<?php /* deploy-bump 20261107-024307 */ ?>