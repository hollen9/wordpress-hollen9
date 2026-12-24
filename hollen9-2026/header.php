<!DOCTYPE html>
<html <?php language_attributes(); ?><?php $h9_fest=h9_festival(); if($h9_fest) echo ' data-festival="'.esc_attr($h9_fest).'"'; ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link rel="profile" href="http://gmpg.org/xfn/11" />
<meta name="description" content="<?php echo esc_attr(__( '{meta_description}', 'hollen9-locale-string' )); ?>" />
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php if($h9_fest): ?><div class="h9-festival-strip"><span><?php
  if($h9_fest!=='christmas') echo esc_html(h9_festival_year().' · '.h9_text('嵐（日本年度字）· 洋（台灣年度代表字）','嵐 (Japan kanji of the year) · 洋 (Taiwan character of the year)','嵐（日本の今年の漢字）· 洋（台湾の年度代表字）').' · Artemis II');
?></span></div><?php endif; ?>
<div id="h9-progress"></div>
<header class="site-header">
  <img class="h9-hero-img" src="https://blog.hollen9.com/wp-content/uploads/2026/12/banner.jpg" alt="" loading="eager">
  <div class="header-inner">
    <div class="header-top">
      <div>
        <div class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php bloginfo('name'); ?>"><?php
          $h9_logo_id = get_theme_mod('custom_logo') ? get_theme_mod('custom_logo') : get_option('site_logo');
          if ($h9_logo_id) { echo wp_get_attachment_image($h9_logo_id, 'full', false, array('class' => 'custom-logo', 'alt' => get_bloginfo('name'))); }
          else { bloginfo('name'); echo '<span class="dot">.</span>'; }
        ?></a></div>
        <p class="site-desc"><?php echo wp_kses_post(h9_text(
          'Fullstack 工程師，兼職ぬい活攝影師。<br>在演唱會的燈光下，確認自己還活著。',
          'Fullstack engineer, part-time plush photographer.<br>I feel most alive under concert lights.',
          'フルスタックエンジニア、兼業ぬい活カメラマン。<br>ライブの光の中で、生きている実感を取り戻す。'
        )); ?></p>
      </div>
      <div class="header-tools">
        <a class="h9-avatar" href="https://twitter.com/hollen9_tw" target="_blank" rel="noopener"
           aria-label="X / Twitter" title="@hollen9_tw"></a>
      </div>
    </div>
  </div>
</header>
<div class="nav-bar" id="nav-bar">
    <div class="nav-bar-inner">
      <a class="nav-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php bloginfo('name'); ?>"><?php
        $h9_logo_id = get_theme_mod('custom_logo') ? get_theme_mod('custom_logo') : get_option('site_logo');
        if ($h9_logo_id) { echo wp_get_attachment_image($h9_logo_id, 'full', false, array('class' => 'custom-logo', 'alt' => get_bloginfo('name'))); }
        else { bloginfo('name'); }
      ?></a>
      <button id="nav-toggle" type="button" aria-expanded="false" aria-label="<?php echo esc_attr(h9_text('選單', 'Menu', 'メニュー')); ?>">☰</button>
      <nav class="main-nav" id="main-nav" aria-label="Primary">
        <?php wp_nav_menu(array('theme_location' => 'primary', 'container' => false, 'fallback_cb' => false)); ?>
      </nav>
      <?php if (function_exists('pll_the_languages')) :
        $h9_flags = array('zh' => 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI5MDAiIGhlaWdodD0iNjAwIiB2aWV3Qm94PSIwIDAgMTIwIDgwIj48cGF0aCBmaWxsPSIjZmUwMDAwIiBkPSJNMCAwaDEyMHY4MEgweiIvPjxwYXRoIGZpbGw9IiMwMDAwOTQiIGQ9Ik0wIDBoNjB2NDBIMHoiLz48cGF0aCBpZD0iYSIgZmlsbD0iI2ZmZiIgZD0ibTMwIDUgNCAxNS00IDE1LTQtMTV6TTE1IDIwbDE1IDQgMTUtNC0xNS00eiIvPjx1c2UgaHJlZj0iI2EiIHRyYW5zZm9ybT0icm90YXRlKDMwIDMwIDIwKSIvPjx1c2UgaHJlZj0iI2EiIHRyYW5zZm9ybT0icm90YXRlKDYwIDMwIDIwKSIvPjxjaXJjbGUgY3g9IjMwIiBjeT0iMjAiIHI9IjgiIGZpbGw9IiNmZmYiIHN0cm9rZT0iIzAwMDA5NCIvPjwvc3ZnPg==', 'en' => 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB3aWR0aD0iMTIzNSIgaGVpZ2h0PSI2NTAiIHZpZXdCb3g9IjAgMCA3NDEwIDM5MDAiPjxwYXRoIGZpbGw9IiNiMzE5NDIiIGQ9Ik0wIDBoNzQxMHYzOTAwSDAiLz48cGF0aCBzdHJva2U9IiNGRkYiIHN0cm9rZS13aWR0aD0iMzAwIiBkPSJNMCA0NTBoNzQxMG0wIDYwMEgwbTAgNjAwaDc0MTBtMCA2MDBIMG0wIDYwMGg3NDEwbTAgNjAwSDAiLz48cGF0aCBmaWxsPSIjMGEzMTYxIiBkPSJNMCAwaDI5NjR2MjEwMEgwIi8+PGcgZmlsbD0iI0ZGRiI+PGcgaWQ9ImQiPjxnIGlkPSJjIj48ZyBpZD0iZSI+PGcgaWQ9ImIiPjxwYXRoIGlkPSJhIiBkPSJtMjQ3IDkwIDcwLjUzNCAyMTcuMDgyLTE4NC42Ni0xMzQuMTY0aDIyOC4yNTNMMTc2LjQ2NiAzMDcuMDgyeiIvPjx1c2UgeGxpbms6aHJlZj0iI2EiIHk9IjQyMCIvPjx1c2UgeGxpbms6aHJlZj0iI2EiIHk9Ijg0MCIvPjx1c2UgeGxpbms6aHJlZj0iI2EiIHk9IjEyNjAiLz48L2c+PHVzZSB4bGluazpocmVmPSIjYSIgeT0iMTY4MCIvPjwvZz48dXNlIHhsaW5rOmhyZWY9IiNiIiB4PSIyNDciIHk9IjIxMCIvPjwvZz48dXNlIHhsaW5rOmhyZWY9IiNjIiB4PSI0OTQiLz48L2c+PHVzZSB4bGluazpocmVmPSIjZCIgeD0iOTg4Ii8+PHVzZSB4bGluazpocmVmPSIjYyIgeD0iMTk3NiIvPjx1c2UgeGxpbms6aHJlZj0iI2UiIHg9IjI0NzAiLz48L2c+PC9zdmc+', 'ja' => 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI5MDAiIGhlaWdodD0iNjAwIj48cGF0aCBmaWxsPSIjZmZmIiBkPSJNMCAwaDkwMHY2MDBIMHoiLz48Y2lyY2xlIGZpbGw9IiNiYzAwMmQiIGN4PSI0NTAiIGN5PSIzMDAiIHI9IjE4MCIvPjwvc3ZnPg==');
        $h9_langs = pll_the_languages(array('raw' => 1, 'hide_current' => 0));
      ?>
      <ul class="lang-inline">
        <?php foreach ($h9_langs as $h9_l) : ?>
        <li class="<?php echo !empty($h9_l['current_lang']) ? 'current-lang' : ''; ?>"><a href="<?php echo esc_url($h9_l['url']); ?>" hreflang="<?php echo esc_attr($h9_l['slug']); ?>"><img class="lang-flag" src="<?php echo esc_attr($h9_flags[$h9_l['slug']] ?? ''); ?>" alt="" width="20" height="15"><?php echo esc_html($h9_l['slug'] === 'zh' ? '台灣國語' : $h9_l['name']); ?></a></li>
        <?php endforeach; ?>
      </ul>
      <div class="lang-dropdown">
        <button class="lang-globe" type="button" aria-label="Language" aria-haspopup="true">
          <svg class="lang-icon" viewBox="0 -960 960 960" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="m476-80 182-480h84L924-80h-84l-43-122H603L560-80h-84ZM160-200l-56-56 202-202q-35-35-63.5-80T190-640h84q20 39 40 68t48 58q33-33 68.5-92.5T484-720H40v-80h280v-80h80v80h280v80H564q-21 72-63 148t-83 116l96 98-30 82-122-125-202 201Zm468-72h144l-72-204-72 204Z"/></svg>
        </button>
        <ul class="lang-menu">
          <?php foreach ($h9_langs as $h9_l) : ?>
          <li class="<?php echo !empty($h9_l['current_lang']) ? 'current-lang' : ''; ?>"><a href="<?php echo esc_url($h9_l['url']); ?>" hreflang="<?php echo esc_attr($h9_l['slug']); ?>"><img class="lang-flag" src="<?php echo esc_attr($h9_flags[$h9_l['slug']] ?? ''); ?>" alt="" width="20" height="15"><?php echo esc_html($h9_l['slug'] === 'zh' ? '台灣國語' : $h9_l['name']); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>
      <div class="login-dropdown">
        <button class="login-btn" type="button" aria-haspopup="true" aria-label="<?php echo esc_attr(is_user_logged_in() ? wp_get_current_user()->display_name : h9_text('登入', 'Log in', 'ログイン')); ?>"><svg viewBox="0 0 512 512" width="15" height="15" fill="currentColor" aria-hidden="true"><path d="M217.9 105.9L340.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L217.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1L32 320c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM352 416l64 0c17.7 0 32-14.3 32-32l0-256c0-17.7-14.3-32-32-32l-64 0c-17.7 0-32-14.3-32-32s14.3-32 32-32l64 0c53 0 96 43 96 96l0 256c0 53-43 96-96 96l-64 0c-17.7 0-32-14.3-32-32s14.3-32 32-32z"/></svg> <span class="login-label"><?php echo esc_html(is_user_logged_in() ? wp_get_current_user()->display_name : h9_text('登入', 'Log in', 'ログイン')); ?></span></button>
        <ul class="login-menu">
          <?php if (is_user_logged_in()) : ?>
          <li><a href="<?php echo esc_url(admin_url('profile.php')); ?>"><?php echo esc_html(h9_text('個人資料', 'Profile', 'プロフィール')); ?></a></li>
          <li><a href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>"><?php echo esc_html(h9_text('登出', 'Log out', 'ログアウト')); ?></a></li>
          <?php else : ?>
          <li><a class="steam-login-link" href="<?php echo esc_url('https://steamcommunity.com/openid/login?' . http_build_query(array('openid.ns' => 'http://specs.openid.net/auth/2.0', 'openid.mode' => 'checkid_setup', 'openid.return_to' => 'https://blog.hollen9.com/?HeateorSlSteamAuth=' . rawurlencode('https://blog.hollen9.com/'), 'openid.realm' => 'https://blog.hollen9.com', 'openid.identity' => 'http://specs.openid.net/auth/2.0/identifier_select', 'openid.claimed_id' => 'http://specs.openid.net/auth/2.0/identifier_select'))); ?>"><svg viewBox="0 0 496 512" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M496 256c0 137-111.2 248-248.4 248-113.8 0-209.6-76.3-239-180.4l95.2 39.3c6.4 32.1 34.9 56.4 68.9 56.4 39.2 0 71.9-32.4 70.2-73.5l84.5-60.2c52.1 1.3 95.8-40.9 95.8-93.5 0-51.6-42-93.5-93.7-93.5s-93.7 42-93.7 93.5v1.2L176.6 279c-15.5-.9-30.7 3.4-43.5 12.1L0 236.1C10.2 108.4 117.1 8 247.6 8 384.8 8 496 119 496 256zM155.7 384.3l-30.5-12.6a52.79 52.79 0 0 0 27.2 25.8c26.9 11.2 57.8-1.6 69-28.4 5.4-13 5.5-27.3.1-40.3-5.4-13-15.5-23.2-28.5-28.6-12.9-5.4-26.7-5.2-38.9-.6l31.5 13c19.8 8.2 29.2 30.9 20.9 50.7-8.3 19.9-31 29.2-50.8 21zm173.8-129.9c-34.4 0-62.4-28-62.4-62.3s28-62.3 62.4-62.3 62.4 28 62.4 62.3-27.9 62.3-62.4 62.3zm.1-15.6c25.9 0 46.9-21 46.9-46.8 0-25.9-21-46.8-46.9-46.8s-46.9 21-46.9 46.8c.1 25.8 21.1 46.8 46.9 46.8z"/></svg>Steam <?php echo esc_html(h9_text('登入', 'login', 'ログイン')); ?></a></li>
          <li><a class="steam-login-link" href="https://blog.hollen9.com/?HeateorSlAuth=Google&amp;heateor_sl_redirect_to=https://blog.hollen9.com/"><svg viewBox="0 0 488 512" width="17" height="17" fill="currentColor" aria-hidden="true"><path d="M488 261.8C488 403.3 391.1 504 248 504 110.8 504 0 393.2 0 256S110.8 8 248 8c66.8 0 122.6 24.5 166.3 64.9l-67.5 64.9C258.5 52.6 94.3 116.6 94.3 256c0 86.5 69.1 156.6 153.7 156.6 98.2 0 135-70.4 140.8-106.9H248v-85.3h236.1c2.3 12.7 3.9 24.9 3.9 41.4z"/></svg>Google <?php echo esc_html(h9_text('登入', 'login', 'ログイン')); ?></a></li>
          <li><a class="steam-login-link" href="<?php echo esc_url(wp_login_url(home_url($_SERVER['REQUEST_URI'] ?? '/'))); ?>"><svg viewBox="0 0 512 512" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M61.7 169.4l101.5 278C92.2 413 43.3 340.2 43.3 256c0-30.9 6.6-60.1 18.4-86.6zm337.9 75.9c0-26.3-9.4-44.5-17.5-58.7-10.8-17.5-20.9-32.4-20.9-49.9 0-19.6 14.8-37.8 35.7-37.8.9 0 1.8.1 2.8.2-37.9-34.7-88.3-55.9-143.7-55.9-74.3 0-139.7 38.1-177.8 95.9 5 .2 9.7.3 13.7.3 22.2 0 56.7-2.7 56.7-2.7 11.5-.7 12.8 16.2 1.4 17.5 0 0-11.5 1.3-24.3 2l77.5 230.4L249.8 247l-33.1-90.8c-11.5-.7-22.3-2-22.3-2-11.5-.7-10.1-18.2 1.3-17.5 0 0 35.1 2.7 56 2.7 22.2 0 56.7-2.7 56.7-2.7 11.5-.7 12.8 16.2 1.4 17.5 0 0-11.5 1.3-24.3 2l76.9 228.7 21.2-70.9c9-29.4 16-50.5 16-68.7zm-139.9 29.3l-63.8 185.5c19.1 5.6 39.2 8.7 60.1 8.7 24.8 0 48.5-4.3 70.6-12.1-.6-.9-1.1-1.9-1.5-2.9l-65.4-179.2zm183-120.7c.9 6.8 1.4 14 1.4 21.9 0 21.6-4 45.8-16.2 76.2l-65 187.9C426.2 403 468.7 334.5 468.7 256c0-37-9.4-71.8-26-102.1zM504 256c0 136.8-111.3 248-248 248C119.2 504 8 392.7 8 256 8 119.2 119.2 8 256 8c136.7 0 248 111.2 248 248zm-11.4 0c0-130.5-106.2-236.6-236.6-236.6C125.5 19.4 19.4 125.5 19.4 256S125.6 492.6 256 492.6c130.5 0 236.6-106.1 236.6-236.6z"/></svg>WordPress <?php echo esc_html(h9_text('登入', 'login', 'ログイン')); ?></a></li>
          <?php endif; ?>
        </ul>
      </div>
      <button id="search-toggle" type="button" aria-expanded="false" aria-label="<?php echo esc_attr(h9_text('搜尋', 'Search', '検索')); ?>" title="<?php echo esc_attr(h9_text('搜尋', 'Search', '検索')); ?>"><svg class="search-open-icon" viewBox="0 0 512 512" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"/></svg><svg class="search-close-icon" viewBox="0 0 512 512" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M233.4 105.4c12.5-12.5 32.8-12.5 45.3 0l192 192c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L256 173.3 86.6 342.6c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3l192-192z"/></svg></button>
      <button id="theme-toggle" type="button" aria-label="<?php echo esc_attr(h9_text('切換亮暗色', 'Toggle light/dark', 'ライト／ダーク切替')); ?>" title="<?php echo esc_attr(h9_text('切換亮暗色', 'Toggle light/dark', 'ライト／ダーク切替')); ?>"><img class="fa-moon" src="/wp-content/themes/hollen9-2026/assets/moon-red.svg?v=3" width="44" height="44" alt=""><svg class="fa-sun" viewBox="0 0 512 512" width="17" height="17" fill="currentColor" aria-hidden="true"><path d="M361.5 1.2c5 2.1 8.6 6.6 9.6 11.9L391 121l107.9 19.8c5.3 1 9.8 4.6 11.9 9.6s1.5 10.7-1.6 15.2L446.9 256l62.3 90.3c3.1 4.5 3.7 10.2 1.6 15.2s-6.6 8.6-11.9 9.6L391 391 371.1 498.9c-1 5.3-4.6 9.8-9.6 11.9s-10.7 1.5-15.2-1.6L256 446.9l-90.3 62.3c-4.5 3.1-10.2 3.7-15.2 1.6s-8.6-6.6-9.6-11.9L121 391 13.1 371.1c-5.3-1-9.8-4.6-11.9-9.6s-1.5-10.7 1.6-15.2L65.1 256 2.8 165.7c-3.1-4.5-3.7-10.2-1.6-15.2s6.6-8.6 11.9-9.6L121 121 140.9 13.1c1-5.3 4.6-9.8 9.6-11.9s10.7-1.5 15.2 1.6L256 65.1 346.3 2.8c4.5-3.1 10.2-3.7 15.2-1.6zM160 256a96 96 0 1 1 192 0 96 96 0 1 1 -192 0zm224 0a128 128 0 1 0 -256 0 128 128 0 1 0 256 0z"/></svg></button>
    </div>
  <div class="search-panel" id="search-panel" hidden>
    <?php get_search_form(); ?>
  </div>
</div>
<main class="site-main<?php echo is_active_sidebar('sidebar-1') ? '' : ' no-sidebar'; ?>">
