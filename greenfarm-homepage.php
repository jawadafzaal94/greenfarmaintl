<?php
/**
 * Template Name: GreenFarm Custom Homepage
 *
 * INSTALL:
 * 1. Upload this file to: wp-content/themes/YOUR-THEME-NAME/greenfarm-homepage.php
 * 2. Upload your logo PNG to: wp-content/themes/YOUR-THEME-NAME/assets/greenfarm-logo.png
 * 3. In WP Admin > Pages > Home > Page Attributes, set Template = "GreenFarm Custom Homepage"
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="light">
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
  <?php wp_head(); ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>

    /* ══════════════════════════════════════════
       THEME TOKENS — LIGHT
    ══════════════════════════════════════════ */
    :root,
    [data-theme="light"] {
      --bg-primary:      #FFFFFF;
      --bg-secondary:    #F4F8F5;
      --bg-tertiary:     #EAF3EE;
      --border:          rgba(0,0,0,0.08);
      --border-green:    #C5E2D3;
      --text-primary:    #111A14;
      --text-secondary:  #4A5E52;
      --text-muted:      #7A907F;
      --text-inverted:   #FFFFFF;
      --card-bg:         #FFFFFF;
      --card-shadow:     0 1px 4px rgba(0,0,0,0.06);
      --nav-bg:          #FFFFFF;
      --nav-border:      rgba(0,0,0,0.07);
      --trust-bg:        #F0FAF4;
      --trust-border:    #C5E2D3;
      --trust-text:      #1E5C38;
      --toggle-bg:       #E2EDE7;
      --toggle-knob:     #1A7A4A;
      --toggle-icon-show: '☀️';
    }

    /* ══════════════════════════════════════════
       THEME TOKENS — DARK
    ══════════════════════════════════════════ */
    [data-theme="dark"] {
      --bg-primary:      #0F1A13;
      --bg-secondary:    #162019;
      --bg-tertiary:     #1E2D22;
      --border:          rgba(255,255,255,0.08);
      --border-green:    rgba(46,175,106,0.25);
      --text-primary:    #E8F0EA;
      --text-secondary:  #93B09A;
      --text-muted:      #5A7A60;
      --text-inverted:   #FFFFFF;
      --card-bg:         #162019;
      --card-shadow:     0 1px 6px rgba(0,0,0,0.3);
      --nav-bg:          #0F1A13;
      --nav-border:      rgba(255,255,255,0.07);
      --trust-bg:        #162019;
      --trust-border:    rgba(46,175,106,0.2);
      --trust-text:      #7ED4A3;
      --toggle-bg:       #1E3B27;
      --toggle-knob:     #2EAF6A;
    }

    /* ══════════════════════════════════════════
       BRAND CONSTANTS (same in both themes)
    ══════════════════════════════════════════ */
    :root {
      --gf-dark:    #0D3D24;
      --gf-mid:     #1A7A4A;
      --gf-bright:  #2EAF6A;
      --gf-light:   #A8E6C3;
      --gf-pale:    #EAF3EE;
    }

    /* ══════════════════════════════════════════
       RESET
    ══════════════════════════════════════════ */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--bg-secondary);
      color: var(--text-primary);
      font-size: 15px;
      line-height: 1.6;
      transition: background 0.25s, color 0.25s;
    }
    a { text-decoration: none; }
    .admin-bar .gf-nav { top: 32px; }
    @media (max-width: 782px) { .admin-bar .gf-nav { top: 46px; } }

    /* ══════════════════════════════════════════
       NAV
    ══════════════════════════════════════════ */
    .gf-nav {
      background: var(--nav-bg);
      border-bottom: 0.5px solid var(--nav-border);
      padding: 0 2rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 64px;
      position: sticky;
      top: 0;
      z-index: 999;
      transition: background 0.25s, border-color 0.25s;
    }

    /* Logo */
    .gf-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
    .gf-logo img {
      height: 44px;
      width: auto;
      object-fit: contain;
      /* Dark mode: boost brightness slightly so the dark-green logo is visible */
      transition: filter 0.25s;
    }
    [data-theme="dark"] .gf-logo img {
      filter: brightness(1.15) drop-shadow(0 0 6px rgba(46,175,106,0.3));
    }

    /* Nav links */
    .gf-nav-links { display: flex; gap: 1.75rem; list-style: none; }
    .gf-nav-links a {
      font-size: 13.5px; font-weight: 500;
      color: var(--text-secondary);
      transition: color 0.15s;
    }
    .gf-nav-links a:hover { color: var(--gf-mid); }

    /* Nav right cluster */
    .gf-nav-right { display: flex; align-items: center; gap: 12px; }

    /* Theme toggle */
    .gf-theme-toggle {
      display: flex;
      align-items: center;
      gap: 7px;
      background: var(--toggle-bg);
      border: none;
      border-radius: 20px;
      padding: 5px 10px 5px 7px;
      cursor: pointer;
      transition: background 0.2s;
      font-size: 13px;
      color: var(--text-secondary);
      font-family: 'DM Sans', sans-serif;
      font-weight: 500;
      white-space: nowrap;
    }
    .gf-theme-toggle:hover { background: var(--bg-tertiary); }
    .gf-toggle-knob {
      width: 20px; height: 20px;
      border-radius: 50%;
      background: var(--toggle-knob);
      display: flex; align-items: center; justify-content: center;
      font-size: 11px;
      transition: background 0.2s;
      flex-shrink: 0;
    }
    .gf-toggle-label { font-size: 12px; }

    .gf-nav-cta {
      background: var(--gf-mid);
      color: #fff !important;
      padding: 9px 18px;
      border-radius: 7px;
      font-size: 13.5px;
      font-weight: 500;
      transition: background 0.15s;
    }
    .gf-nav-cta:hover { background: var(--gf-dark); }

    .gf-hamburger {
      display: none;
      background: none; border: none;
      cursor: pointer; padding: 4px;
      color: var(--text-primary);
    }
    .gf-hamburger svg { width: 22px; height: 22px; }

    /* Mobile nav drawer */
    .gf-mobile-nav {
      display: none;
      flex-direction: column;
      background: var(--nav-bg);
      border-bottom: 1px solid var(--border);
      padding: 1rem 2rem 1.5rem;
      gap: 1rem;
      position: sticky;
      top: 64px;
      z-index: 998;
    }
    .gf-mobile-nav.open { display: flex; }
    .gf-mobile-nav a { font-size: 15px; color: var(--text-primary); font-weight: 500; }

    /* ══════════════════════════════════════════
       HERO
    ══════════════════════════════════════════ */
    .gf-hero {
      background: var(--gf-dark);
      padding: 4rem 2rem 3.5rem;
      display: grid;
      grid-template-columns: 1.1fr 0.9fr;
      gap: 3rem;
      align-items: center;
    }
    [data-theme="dark"] .gf-hero { background: #071510; }

    .gf-hero-eyebrow {
      font-size: 11px; font-weight: 600;
      letter-spacing: 1.8px; text-transform: uppercase;
      color: var(--gf-light);
      margin-bottom: 1rem;
      display: flex; align-items: center; gap: 10px;
    }
    .gf-hero-eyebrow::before {
      content: ''; display: block;
      width: 24px; height: 1.5px;
      background: var(--gf-light);
    }
    .gf-hero h1 {
      font-family: 'DM Serif Display', serif;
      font-size: 2.8rem; line-height: 1.1;
      color: #fff; margin-bottom: 1.25rem;
    }
    .gf-hero h1 em { font-style: italic; color: var(--gf-light); }
    .gf-hero-body {
      font-size: 15px;
      color: rgba(255,255,255,0.58);
      margin-bottom: 2rem; line-height: 1.75;
      max-width: 420px;
    }
    .gf-hero-actions { display: flex; gap: 12px; flex-wrap: wrap; }
    .gf-btn-primary {
      background: var(--gf-bright); color: #fff;
      padding: 12px 24px; border-radius: 8px;
      font-size: 14px; font-weight: 500;
      transition: background 0.15s; display: inline-block;
    }
    .gf-btn-primary:hover { background: var(--gf-mid); color: #fff; }
    .gf-btn-outline {
      border: 1px solid rgba(255,255,255,0.25);
      color: rgba(255,255,255,0.85);
      padding: 12px 24px; border-radius: 8px;
      font-size: 14px; background: transparent;
      transition: border-color 0.15s; display: inline-block;
    }
    .gf-btn-outline:hover { border-color: rgba(255,255,255,0.5); color: #fff; }

    /* Hero right — stats */
    .gf-hero-right { display: flex; flex-direction: column; gap: 16px; }
    .gf-stat-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .gf-stat-card {
      background: rgba(255,255,255,0.06);
      border: 0.5px solid rgba(255,255,255,0.11);
      border-radius: 10px; padding: 16px;
    }
    .gf-stat-num {
      font-family: 'DM Serif Display', serif;
      font-size: 1.9rem; color: #fff; line-height: 1;
    }
    .gf-stat-label { font-size: 11.5px; color: rgba(255,255,255,0.42); margin-top: 5px; line-height: 1.3; }
    .gf-cert-strip { display: flex; gap: 8px; flex-wrap: wrap; }
    .gf-cert-pill {
      background: rgba(46,175,106,0.18);
      border: 0.5px solid rgba(46,175,106,0.4);
      color: var(--gf-light);
      font-size: 11px; font-weight: 500;
      padding: 5px 12px; border-radius: 20px;
    }

    /* ══════════════════════════════════════════
       TRUST BAR
    ══════════════════════════════════════════ */
    .gf-trust-bar {
      background: var(--trust-bg);
      border-top: 0.5px solid var(--trust-border);
      border-bottom: 0.5px solid var(--trust-border);
      padding: 0.9rem 2rem;
      display: flex; gap: 2.5rem;
      align-items: center; justify-content: center;
      flex-wrap: wrap;
      transition: background 0.25s;
    }
    .gf-trust-item {
      display: flex; align-items: center; gap: 8px;
      font-size: 12.5px; color: var(--trust-text); font-weight: 500;
    }
    .gf-trust-item svg { width: 15px; height: 15px; stroke: var(--gf-mid); flex-shrink: 0; }

    /* ══════════════════════════════════════════
       SECTION WRAPPERS
    ══════════════════════════════════════════ */
    .gf-section     { padding: 3.5rem 2rem; background: var(--bg-primary); transition: background 0.25s; }
    .gf-section-alt { padding: 3.5rem 2rem; background: var(--bg-secondary); transition: background 0.25s; }
    .gf-inner { max-width: 1160px; margin: 0 auto; }
    .gf-section-label {
      font-size: 11px; font-weight: 600;
      letter-spacing: 1.5px; text-transform: uppercase;
      color: var(--gf-mid); margin-bottom: 0.4rem;
    }
    .gf-section-title {
      font-family: 'DM Serif Display', serif;
      font-size: 1.75rem; line-height: 1.2;
      margin-bottom: 0.4rem; color: var(--text-primary);
    }
    .gf-section-sub { font-size: 13.5px; color: var(--text-secondary); margin-bottom: 2rem; }

    /* ══════════════════════════════════════════
       MARKETS
    ══════════════════════════════════════════ */
    .gf-markets { display: grid; grid-template-columns: repeat(4,1fr); gap: 14px; }
    .gf-market-card {
      background: var(--card-bg);
      border: 0.5px solid var(--border);
      border-radius: 10px; padding: 1.3rem;
      text-decoration: none; color: var(--text-primary);
      transition: border-color 0.15s, box-shadow 0.15s, background 0.25s;
      display: block;
    }
    .gf-market-card:hover {
      border-color: var(--gf-mid);
      box-shadow: 0 2px 12px rgba(26,122,74,0.1);
    }
    .gf-market-flag { font-size: 2.2rem; margin-bottom: 10px; display: block; }
    .gf-market-name { font-weight: 500; font-size: 14.5px; margin-bottom: 4px; color: var(--text-primary); }
    .gf-market-skus { font-size: 12px; color: var(--text-secondary); line-height: 1.5; }

    /* ══════════════════════════════════════════
       PRODUCTS
    ══════════════════════════════════════════ */
    .gf-products { display: grid; grid-template-columns: repeat(4,1fr); gap: 14px; }
    .gf-product-card {
      background: var(--card-bg);
      border: 0.5px solid var(--border);
      border-radius: 12px; overflow: hidden;
      display: flex; flex-direction: column;
      transition: background 0.25s, border-color 0.25s;
      box-shadow: var(--card-shadow);
    }
    .gf-product-placeholder {
      width: 100%; height: 140px;
      background: linear-gradient(135deg, #D4EDDE 0%, #B2D9C4 100%);
      display: flex; align-items: center; justify-content: center;
      font-size: 3rem;
    }
    [data-theme="dark"] .gf-product-placeholder {
      background: linear-gradient(135deg, #1A3326 0%, #122A1E 100%);
    }
    .gf-product-body { padding: 14px 14px 0; flex: 1; }
    .gf-product-badge {
      font-size: 10.5px; font-weight: 600;
      color: var(--gf-mid); background: var(--bg-tertiary);
      padding: 2px 8px; border-radius: 20px;
      display: inline-block; margin-bottom: 7px;
    }
    .gf-product-name { font-size: 13px; font-weight: 500; margin-bottom: 5px; line-height: 1.4; color: var(--text-primary); }
    .gf-product-moq { font-size: 11.5px; color: var(--text-muted); margin-bottom: 6px; }
    .gf-product-price { font-size: 14px; color: var(--gf-mid); font-weight: 600; }
    .gf-product-old { font-size: 11.5px; color: var(--text-muted); text-decoration: line-through; margin-right: 5px; }
    .gf-product-cta {
      display: block; margin: 12px;
      background: var(--gf-mid); color: #fff;
      font-size: 12.5px; font-weight: 500;
      border: none; border-radius: 7px; padding: 9px;
      text-align: center; cursor: pointer;
      transition: background 0.15s;
    }
    .gf-product-cta:hover { background: var(--gf-dark); color: #fff; }

    /* ══════════════════════════════════════════
       WHY
    ══════════════════════════════════════════ */
    .gf-why { display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; }
    .gf-why-card {
      border: 0.5px solid var(--border);
      border-radius: 10px; padding: 1.4rem;
      background: var(--card-bg);
      transition: background 0.25s, border-color 0.25s;
    }
    .gf-why-icon {
      width: 42px; height: 42px;
      background: var(--bg-tertiary);
      border-radius: 9px;
      display: flex; align-items: center; justify-content: center;
      margin-bottom: 14px;
    }
    .gf-why-icon svg { width: 20px; height: 20px; stroke: var(--gf-mid); }
    .gf-why-title { font-weight: 500; font-size: 14.5px; margin-bottom: 7px; color: var(--text-primary); }
    .gf-why-desc { font-size: 13px; color: var(--text-secondary); line-height: 1.65; }

    /* ══════════════════════════════════════════
       BLOG
    ══════════════════════════════════════════ */
    .gf-blog-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 14px; }
    .gf-blog-card {
      border: 0.5px solid var(--border);
      border-radius: 10px; overflow: hidden;
      background: var(--card-bg); color: var(--text-primary);
      display: block; transition: border-color 0.15s, background 0.25s;
    }
    .gf-blog-card:hover { border-color: var(--gf-mid); }
    .gf-blog-thumb {
      height: 100px; background: var(--bg-tertiary);
      display: flex; align-items: center; justify-content: center;
      font-size: 2.5rem;
    }
    .gf-blog-body { padding: 14px; }
    .gf-blog-date { font-size: 11px; color: var(--text-muted); margin-bottom: 5px; }
    .gf-blog-title { font-size: 13.5px; font-weight: 500; line-height: 1.45; color: var(--text-primary); margin-bottom: 8px; }
    .gf-blog-read { font-size: 12.5px; color: var(--gf-mid); font-weight: 500; }

    /* ══════════════════════════════════════════
       CTA BANNER
    ══════════════════════════════════════════ */
    .gf-cta-banner { background: var(--gf-mid); padding: 3rem 2rem; }
    [data-theme="dark"] .gf-cta-banner { background: #0D3D24; border-top: 0.5px solid rgba(46,175,106,0.3); }
    .gf-cta-inner {
      max-width: 1160px; margin: 0 auto;
      display: grid; grid-template-columns: 1fr 1fr;
      gap: 2.5rem; align-items: center;
    }
    .gf-cta-banner h2 {
      font-family: 'DM Serif Display', serif;
      font-size: 1.6rem; color: #fff; margin-bottom: 8px;
    }
    .gf-cta-banner p { font-size: 13.5px; color: rgba(255,255,255,0.62); }
    .gf-form-row { display: flex; gap: 8px; margin-bottom: 8px; }
    .gf-form-input {
      border: none; border-radius: 7px;
      padding: 11px 14px; font-size: 13px;
      background: rgba(255,255,255,0.15); color: #fff;
      flex: 1; outline: none;
      font-family: 'DM Sans', sans-serif;
    }
    .gf-form-input::placeholder { color: rgba(255,255,255,0.42); }
    .gf-form-input:focus { background: rgba(255,255,255,0.22); }
    .gf-form-submit {
      background: #fff; color: var(--gf-mid);
      border: none; border-radius: 7px;
      padding: 11px 20px; font-size: 13px; font-weight: 600;
      cursor: pointer; font-family: 'DM Sans', sans-serif;
      transition: opacity 0.15s; white-space: nowrap;
    }
    .gf-form-submit:hover { opacity: 0.9; }

    /* ══════════════════════════════════════════
       FOOTER
    ══════════════════════════════════════════ */
    .gf-footer {
      background: var(--gf-dark);
      padding: 2.5rem 2rem 1.5rem;
      transition: background 0.25s;
    }
    [data-theme="dark"] .gf-footer { background: #060E08; }
    .gf-footer-grid {
      max-width: 1160px; margin: 0 auto;
      display: grid; grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 2rem; margin-bottom: 2rem;
    }
    .gf-footer-logo-img { height: 52px; width: auto; margin-bottom: 10px; display: block; }
    .gf-footer-tagline {
      font-size: 12.5px; color: rgba(255,255,255,0.38);
      line-height: 1.65; max-width: 230px; margin-bottom: 16px;
    }
    .gf-footer-contact a {
      color: rgba(255,255,255,0.58); text-decoration: none;
      display: block; margin-bottom: 6px; font-size: 12.5px;
      transition: color 0.15s;
    }
    .gf-footer-contact a:hover { color: var(--gf-light); }
    .gf-footer h4 {
      font-size: 11px; font-weight: 600;
      letter-spacing: 1.2px; text-transform: uppercase;
      color: rgba(255,255,255,0.26); margin-bottom: 12px;
    }
    .gf-footer ul { list-style: none; }
    .gf-footer ul li { margin-bottom: 8px; }
    .gf-footer ul a {
      color: rgba(255,255,255,0.56); font-size: 13px;
      transition: color 0.15s;
    }
    .gf-footer ul a:hover { color: var(--gf-light); }
    .gf-footer-bottom {
      max-width: 1160px; margin: 0 auto;
      border-top: 0.5px solid rgba(255,255,255,0.09);
      padding-top: 1.1rem;
      display: flex; justify-content: space-between; align-items: center;
      font-size: 11.5px; color: rgba(255,255,255,0.28);
    }
    .gf-footer-markets { display: flex; gap: 12px; font-size: 18px; }

    /* ══════════════════════════════════════════
       RESPONSIVE
    ══════════════════════════════════════════ */
    @media (max-width: 960px) {
      .gf-nav-links { display: none; }
      .gf-hamburger { display: block; }
      .gf-hero { grid-template-columns: 1fr; gap: 2rem; padding: 2.5rem 1.5rem; }
      .gf-hero h1 { font-size: 2rem; }
      .gf-stat-grid { grid-template-columns: repeat(4,1fr); }
      .gf-markets { grid-template-columns: repeat(2,1fr); }
      .gf-products { grid-template-columns: repeat(2,1fr); }
      .gf-why { grid-template-columns: 1fr; }
      .gf-blog-grid { grid-template-columns: repeat(2,1fr); }
      .gf-cta-inner { grid-template-columns: 1fr; }
      .gf-footer-grid { grid-template-columns: 1fr 1fr; }
      .gf-section, .gf-section-alt { padding: 2.5rem 1.5rem; }
    }
    @media (max-width: 560px) {
      .gf-products { grid-template-columns: 1fr; }
      .gf-blog-grid { grid-template-columns: 1fr; }
      .gf-stat-grid { grid-template-columns: 1fr 1fr; }
      .gf-footer-grid { grid-template-columns: 1fr; }
      .gf-form-row { flex-direction: column; }
      .gf-trust-bar { gap: 1rem; justify-content: flex-start; }
      .gf-hero-actions { flex-direction: column; }
      .gf-toggle-label { display: none; }
      .gf-footer-bottom { flex-direction: column; gap: 8px; text-align: center; }
    }
  </style>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ══ NAV ══ -->
<nav class="gf-nav">
  <a href="<?php echo esc_url(home_url('/')); ?>" class="gf-logo">
    <img
      src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/greenfarm-logo.png"
      alt="GreenFarm International Import and Export Corporation"
      height="44"
    >
  </a>

  <ul class="gf-nav-links">
    <li><a href="<?php echo esc_url(home_url('/aboutus_cashew-nuts/')); ?>">About us</a></li>
    <li><a href="<?php echo esc_url(home_url('/product')); ?>">Products</a></li>
    <li><a href="<?php echo esc_url(home_url('/certifications/')); ?>">Certifications</a></li>
    <li><a href="<?php echo esc_url(home_url('/sample-page-packing-and-loading/')); ?>">Packaging</a></li>
    <li><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">News</a></li>
  </ul>

  <div class="gf-nav-right">
    <!-- Dark / Light Toggle -->
    <button class="gf-theme-toggle" id="themeToggle" aria-label="Toggle dark mode">
      <span class="gf-toggle-knob" id="toggleIcon">☀️</span>
      <span class="gf-toggle-label" id="toggleLabel">Light</span>
    </button>
    <a href="<?php echo esc_url(home_url('/contact-us/')); ?>" class="gf-nav-cta">Contact us</a>
    <button class="gf-hamburger" id="hamburger" aria-label="Open menu">
      <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
      </svg>
    </button>
  </div>
</nav>

<!-- Mobile nav drawer -->
<div class="gf-mobile-nav" id="mobileNav">
  <a href="<?php echo esc_url(home_url('/aboutus_cashew-nuts/')); ?>">About us</a>
  <a href="<?php echo esc_url(home_url('/product')); ?>">Products</a>
  <a href="<?php echo esc_url(home_url('/certifications/')); ?>">Certifications</a>
  <a href="<?php echo esc_url(home_url('/sample-page-packing-and-loading/')); ?>">Packaging</a>
  <a href="<?php echo esc_url(home_url('/contact-us/')); ?>">News</a>
  <a href="<?php echo esc_url(home_url('/contact-us/')); ?>" class="gf-nav-cta" style="text-align:center">Contact us</a>
</div>

<!-- ══ HERO ══ -->
<section class="gf-hero">
  <div>
    <p class="gf-hero-eyebrow">Vietnam · Factory Direct</p>
    <h1>Premium dried fruits &amp; nuts, <em>direct from Vietnam</em></h1>
    <p class="gf-hero-body">Factory-direct cashew kernels, crispy dried fruits, and mixed vegetables — exported to the Philippines, Malaysia, and Singapore. Wholesale, B2B, and exclusive distributor opportunities available.</p>
    <div class="gf-hero-actions">
      <a href="<?php echo esc_url(home_url('/product')); ?>" class="gf-btn-primary">Browse products</a>
      <a href="<?php echo esc_url(home_url('/contact-us/')); ?>" class="gf-btn-outline">Request a quote</a>
    </div>
  </div>
  <div class="gf-hero-right">
    <div class="gf-stat-grid">
      <div class="gf-stat-card"><div class="gf-stat-num">4</div><div class="gf-stat-label">Export markets</div></div>
      <div class="gf-stat-card"><div class="gf-stat-num">20+</div><div class="gf-stat-label">Product SKUs</div></div>
      <div class="gf-stat-card"><div class="gf-stat-num">B2B</div><div class="gf-stat-label">Wholesale &amp; distributor</div></div>
      <div class="gf-stat-card"><div class="gf-stat-num">VN</div><div class="gf-stat-label">Factory-direct sourcing</div></div>
    </div>
    <div class="gf-cert-strip">
      <span class="gf-cert-pill">ISO certified</span>
      <span class="gf-cert-pill">HACCP</span>
      <span class="gf-cert-pill">Halal</span>
    </div>
  </div>
</section>

<!-- ══ TRUST BAR ══ -->
<div class="gf-trust-bar">
  <div class="gf-trust-item">
    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg>
    Free delivery from 1 tonne+
  </div>
  <div class="gf-trust-item">
    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
    Quality warranty included
  </div>
  <div class="gf-trust-item">
    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>
    2 packaging types available
  </div>
  <div class="gf-trust-item">
    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/></svg>
    PH · MY · SG · TH markets
  </div>
  <div class="gf-trust-item">
    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5"/></svg>
    HACCP &amp; Halal certified
  </div>
</div>

<!-- ══ MARKETS ══ -->
<section class="gf-section-alt">
  <div class="gf-inner">
    <div class="gf-section-label">Where we ship</div>
    <div class="gf-section-title">Our connected warehouses</div>
    <p class="gf-section-sub">Click your region to browse country-specific products and pricing.</p>
    <div class="gf-markets">
      <a href="<?php echo esc_url(home_url('/product-category/philippines/')); ?>" class="gf-market-card">
        <span class="gf-market-flag">🇵🇭</span>
        <div class="gf-market-name">Philippines</div>
        <div class="gf-market-skus">Cashews · Dried fruit · Mixed veg</div>
      </a>
      <a href="<?php echo esc_url(home_url('/product-category/malaysia/')); ?>" class="gf-market-card">
        <span class="gf-market-flag">🇲🇾</span>
        <div class="gf-market-name">Malaysia</div>
        <div class="gf-market-skus">Cashew kernels · Jackfruit</div>
      </a>
      <a href="<?php echo esc_url(home_url('/product-category/singapore/')); ?>" class="gf-market-card">
        <span class="gf-market-flag">🇸🇬</span>
        <div class="gf-market-name">Singapore</div>
        <div class="gf-market-skus">Premium dried nuts</div>
      </a>
      <a href="https://cashew.greenfarmsinternational.com/" class="gf-market-card" target="_blank" rel="noopener">
        <span class="gf-market-flag">🇹🇭</span>
        <div class="gf-market-name">Thailand</div>
        <div class="gf-market-skus">Cashew kernels</div>
      </a>
    </div>
  </div>
</section>

<!-- ══ PRODUCTS ══ -->
<section class="gf-section">
  <div class="gf-inner">
    <div class="gf-section-label">Best sellers</div>
    <div class="gf-section-title">Popular wholesale products</div>
    <p class="gf-section-sub">Factory-direct from Vietnam. MOQ per box. Free delivery from 1 tonne mixed orders.</p>
    <div class="gf-products">
      <div class="gf-product-card">
        <div class="gf-product-placeholder">🥜</div>
        <div class="gf-product-body">
          <span class="gf-product-badge">13% off</span>
          <div class="gf-product-name">Cashew WS2 — Medium split kernel</div>
          <div class="gf-product-moq">22.68 kg / box</div>
          <div><span class="gf-product-old">₱9,000</span><span class="gf-product-price">₱7,800</span></div>
        </div>
        <a href="<?php echo esc_url(home_url('/product/fresh-cashew-nut-kernel-ws2-vn/')); ?>" class="gf-product-cta">Add to cart</a>
      </div>
      <div class="gf-product-card">
        <div class="gf-product-placeholder">🌰</div>
        <div class="gf-product-body">
          <span class="gf-product-badge">12% off</span>
          <div class="gf-product-name">Cashew WS1 — Super jumbo split</div>
          <div class="gf-product-moq">22.68 kg / box</div>
          <div><span class="gf-product-old">₱10,000</span><span class="gf-product-price">₱8,800</span></div>
        </div>
        <a href="<?php echo esc_url(home_url('/product/cashew-nut-ws1-22-68kg-vietnam/')); ?>" class="gf-product-cta">Add to cart</a>
      </div>
      <div class="gf-product-card">
        <div class="gf-product-placeholder">🌿</div>
        <div class="gf-product-body">
          <span class="gf-product-badge">10% off</span>
          <div class="gf-product-name">Crunchy dried okra</div>
          <div class="gf-product-moq">4 kg / box</div>
          <div><span class="gf-product-old">₱4,000</span><span class="gf-product-price">₱3,600</span></div>
        </div>
        <a href="<?php echo esc_url(home_url('/product/dried-okra-free-delivery/')); ?>" class="gf-product-cta">Add to cart</a>
      </div>
      <div class="gf-product-card">
        <div class="gf-product-placeholder">🍈</div>
        <div class="gf-product-body">
          <span class="gf-product-badge">18% off</span>
          <div class="gf-product-name">Dried mixed veg &amp; fruits</div>
          <div class="gf-product-moq">10 kg / box</div>
          <div><span class="gf-product-old">₱5,000</span><span class="gf-product-price">₱4,100</span></div>
        </div>
        <a href="<?php echo esc_url(home_url('/product/dried-mix-veggies-and-fruits/')); ?>" class="gf-product-cta">Add to cart</a>
      </div>
    </div>
  </div>
</section>

<!-- ══ WHY ══ -->
<section class="gf-section-alt">
  <div class="gf-inner">
    <div class="gf-section-label">Why GreenFarm</div>
    <div class="gf-section-title">Factory-direct advantage</div>
    <p class="gf-section-sub">Cut out the middlemen. Work directly with our Vietnam processing facility.</p>
    <div class="gf-why">
      <div class="gf-why-card">
        <div class="gf-why-icon">
          <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z"/></svg>
        </div>
        <div class="gf-why-title">Direct from the source</div>
        <div class="gf-why-desc">Our processing plant in Vietnam means no third-party markups. Factory prices with full traceability from farm to shipment.</div>
      </div>
      <div class="gf-why-card">
        <div class="gf-why-icon">
          <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5"/></svg>
        </div>
        <div class="gf-why-title">Certified quality</div>
        <div class="gf-why-desc">HACCP, Halal, and ISO-aligned processes ensure consistent food safety standards across every shipment to every market.</div>
      </div>
      <div class="gf-why-card">
        <div class="gf-why-icon">
          <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
        </div>
        <div class="gf-why-title">Exclusive distributor program</div>
        <div class="gf-why-desc">Become the sole distributor in your territory. Competitive margins, ongoing support, and co-marketing opportunities included.</div>
      </div>
    </div>
  </div>
</section>

<!-- ══ BLOG ══ -->
<section class="gf-section">
  <div class="gf-inner">
    <div class="gf-section-label">News &amp; insights</div>
    <div class="gf-section-title">Latest from the cashew market</div>
    <p class="gf-section-sub">Industry updates, nutrition research, and market data for buyers.</p>
    <div class="gf-blog-grid">
      <a href="<?php echo esc_url(home_url('/vietnam-cashew-market-update-end-of-july-2024/')); ?>" class="gf-blog-card">
        <div class="gf-blog-thumb">🌏</div>
        <div class="gf-blog-body">
          <div class="gf-blog-date">Sep 2024</div>
          <div class="gf-blog-title">Vietnam accounts for ~80% of global cashew exports — what this means for buyers</div>
          <div class="gf-blog-read">Read more →</div>
        </div>
      </a>
      <a href="<?php echo esc_url(home_url('/asia-pacific-cashew-market-size-share-analysis-growth-trends-forecasts-2024-2029-source-https-www-mordorintelligence-com-industry-reports-asia-pacific-cashew-market/')); ?>" class="gf-blog-card">
        <div class="gf-blog-thumb">📊</div>
        <div class="gf-blog-body">
          <div class="gf-blog-date">Sep 2024</div>
          <div class="gf-blog-title">Asia-Pacific cashew market forecast 2024–2029</div>
          <div class="gf-blog-read">Read more →</div>
        </div>
      </a>
      <a href="<?php echo esc_url(home_url('/are-cashews-good-for-you-nutrition-benefits-and-downsides/')); ?>" class="gf-blog-card">
        <div class="gf-blog-thumb">🥜</div>
        <div class="gf-blog-body">
          <div class="gf-blog-date">Sep 2024</div>
          <div class="gf-blog-title">Are cashews good for you? Nutrition facts and health benefits</div>
          <div class="gf-blog-read">Read more →</div>
        </div>
      </a>
    </div>
  </div>
</section>

<!-- ══ CTA ══ -->
<div class="gf-cta-banner">
  <div class="gf-cta-inner">
    <div>
      <h2>Ready to source directly from Vietnam?</h2>
      <p>Register your details and Ms. Cherry will reach out within 1 business day with pricing tailored to your needs.</p>
    </div>
    <div>
      <?php
      // Option A — Contact Form 7 (replace id with your form's ID):
      // echo do_shortcode('[contact-form-7 id="YOUR_CF7_ID" title="Homepage Enquiry"]');
      // Option B — plain HTML form (active by default):
      ?>
      <form method="post" action="<?php echo esc_url(home_url('/contact-us/')); ?>">
        <div class="gf-form-row">
          <input class="gf-form-input" type="text"  name="your-name"  placeholder="Your name"     required>
          <input class="gf-form-input" type="email" name="your-email" placeholder="Email address" required>
        </div>
        <div class="gf-form-row">
          <input class="gf-form-input" type="tel"  name="your-phone" placeholder="Phone / WhatsApp">
          <button type="submit" class="gf-form-submit">Get in touch</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ══ FOOTER ══ -->
<footer class="gf-footer">
  <div class="gf-footer-grid">
    <div>
      <img
        src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/greenfarm-logo.png"
        alt="GreenFarm International"
        class="gf-footer-logo-img"
      >
      <div class="gf-footer-tagline">Leading exporter of premium cashew kernels and dried fruits from Vietnam to Southeast Asia.</div>
      <div class="gf-footer-contact">
        <a href="tel:+84869868396">+84 869 868 396 (Ms. Cherry)</a>
        <a href="mailto:info@greenfarmsinternational.com">info@greenfarmsinternational.com</a>
        <a href="#">Unit 2B, Merville Access Rd, Pasay, Manila</a>
      </div>
    </div>
    <div>
      <h4>Company</h4>
      <ul>
        <li><a href="<?php echo esc_url(home_url('/aboutus_cashew-nuts/')); ?>">About us</a></li>
        <li><a href="<?php echo esc_url(home_url('/certifications/')); ?>">Certifications</a></li>
        <li><a href="<?php echo esc_url(home_url('/sample-page-packing-and-loading/')); ?>">Packaging &amp; loading</a></li>
        <li><a href="<?php echo esc_url(home_url('/warranty-center/')); ?>">Warranty</a></li>
      </ul>
    </div>
    <div>
      <h4>Products</h4>
      <ul>
        <li><a href="<?php echo esc_url(home_url('/product-category/philippines/')); ?>">Philippines</a></li>
        <li><a href="<?php echo esc_url(home_url('/product-category/malaysia/')); ?>">Malaysia</a></li>
        <li><a href="<?php echo esc_url(home_url('/product-category/singapore/')); ?>">Singapore</a></li>
        <li><a href="https://cashew.greenfarmsinternational.com/" target="_blank" rel="noopener">Thailand</a></li>
      </ul>
    </div>
    <div>
      <h4>Support</h4>
      <ul>
        <li><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact us</a></li>
        <li><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Request a quote</a></li>
        <li><a href="<?php echo esc_url(home_url('/warranty-center/')); ?>">Warranty centre</a></li>
        <li><a href="<?php echo esc_url(home_url('/wishlist/')); ?>">Wishlist</a></li>
      </ul>
    </div>
  </div>
  <div class="gf-footer-bottom">
    <span>© <?php echo date('Y'); ?> Greenfarm International Import and Export Corporation. All rights reserved.</span>
    <div class="gf-footer-markets">
      <span title="Philippines">🇵🇭</span>
      <span title="Malaysia">🇲🇾</span>
      <span title="Singapore">🇸🇬</span>
      <span title="Thailand">🇹🇭</span>
    </div>
  </div>
</footer>

<!-- ══ THEME TOGGLE JS ══ -->
<script>
(function () {
  var html    = document.documentElement;
  var btn     = document.getElementById('themeToggle');
  var icon    = document.getElementById('toggleIcon');
  var label   = document.getElementById('toggleLabel');
  var burger  = document.getElementById('hamburger');
  var mobileNav = document.getElementById('mobileNav');

  // Persist preference
  var saved = localStorage.getItem('gf-theme') || 'light';
  setTheme(saved);

  btn.addEventListener('click', function () {
    var next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    setTheme(next);
    localStorage.setItem('gf-theme', next);
  });

  burger.addEventListener('click', function () {
    mobileNav.classList.toggle('open');
  });

  function setTheme(t) {
    html.setAttribute('data-theme', t);
    if (t === 'dark') {
      icon.textContent  = '🌙';
      label.textContent = 'Dark';
    } else {
      icon.textContent  = '☀️';
      label.textContent = 'Light';
    }
  }
})();
</script>

<?php wp_footer(); ?>
</body>
</html>
