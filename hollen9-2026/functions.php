<?php
/**
 * Hollen9 2026 theme functions.
 * Keeps the original site's shortcodes, locale strings, search guard,
 * menu location and sidebar IDs so existing content/widgets carry over.
 */

require_once get_template_directory() . '/inc/includes/helpers/string-helper.php';
require_once get_template_directory() . '/inc/shortcodes.php';

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array('height' => 120, 'width' => 432, 'flex-height' => true, 'flex-width' => true));
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    register_nav_menus(array('primary' => __('Primary Menu', 'hollen9-2026')));
});

add_action('widgets_init', function () {
    $common = array(
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    );
    register_sidebar(array_merge($common, array('name' => 'Sidebar', 'id' => 'sidebar-1')));
    register_sidebar(array_merge($common, array('name' => 'Footer', 'id' => 'sidebar-footer')));
    register_sidebar(array_merge($common, array('name' => 'Header', 'id' => 'sidebar-header')));
});

add_action('wp_enqueue_scripts', function () {
    $ver = wp_get_theme()->get('Version');
    wp_enqueue_style('hollen9-2026', get_stylesheet_uri(), array(), $ver);
    wp_enqueue_script('hollen9-2026', get_template_directory_uri() . '/assets/main.js', array(), $ver, true);
    if (is_singular('post')) {
        wp_enqueue_style('prism-css', 'https://cdn.jsdelivr.net/npm/prismjs@1.28.0/themes/prism.min.css');
        wp_enqueue_script('prism-js', 'https://cdn.jsdelivr.net/npm/prismjs@1.28.0/prism.min.js', array(), null, true);
        wp_enqueue_script('prism-autoloader', 'https://cdn.jsdelivr.net/npm/prismjs@1.28.0/plugins/autoloader/prism-autoloader.min.js', array('prism-js'), null, true);
    }
});

add_action('wp_head', function () {
    echo '<link rel="shortcut icon" href="' . esc_url(get_site_url() . '/favicon.ico') . '" />' . "\n";
    // Set the color scheme before first paint to avoid a flash.
    echo '<script>(function(){try{var t=localStorage.getItem("h9-theme");'
        . 'if(t!=="dark"&&t!=="light"){t=window.matchMedia("(prefers-color-scheme: dark)").matches?"dark":"light";}'
        . 'document.documentElement.dataset.theme=t;}catch(e){}})();</script>' . "\n";
}, 1);

/* Locale strings kept from the original theme (zh/en), ja falls back to en. */
add_filter('gettext', function ($translated, $text, $domain) {
    if ($domain !== 'hollen9-locale-string') {
        return $translated;
    }
    static $data = null;
    if ($data === null) {
        $file = get_template_directory() . '/hollen9-locale.json';
        $data = file_exists($file) ? json_decode(file_get_contents($file), true) : array();
    }
    $key = substr($translated, 1, strlen($translated) - 2);
    if (empty($data['strings'][$key])) {
        return $translated;
    }
    $idx = array_search(get_locale(), $data['orderBindings'], true);
    return $data['strings'][$key][$idx === false ? 0 : $idx];
}, 11, 3);

/* Allow ?posts_per_page= / ?page_size= like the original home template. */
add_filter('query_vars', function ($qvars) {
    $qvars[] = 'posts_per_page';
    return $qvars;
});
add_action('pre_get_posts', function ($query) {
    if (!empty($query->query['posts_per_page']) && is_numeric($query->query['posts_per_page'])) {
        $query->set('posts_per_page', (int) $query->query['posts_per_page']);
    }
    if ((is_category() || is_tag()) && $query->is_archive() && empty($query->query_vars['suppress_filters'])) {
        $query->set('post_type', array('post', 'documentation'));
    }
});

add_action('init', function () {
    global $wp_post_types;
    $user = wp_get_current_user();
    if (in_array('author', (array) $user->roles, true)) {
        return;
    }
    if (post_type_exists('documentation')) {
        $wp_post_types['documentation']->exclude_from_search = true;
    }
}, 99);

/** Small helpers for templates. */
function h9_lang()
{
    return function_exists('pll_current_language') ? pll_current_language() : 'zh';
}
function h9_text($zh, $en, $ja)
{
    $lang = h9_lang();
    return $lang === 'ja' ? $ja : ($lang === 'en' ? $en : $zh);
}
function h9_excerpt($words = 42)
{
    $text = wp_strip_all_tags(apply_filters('the_content', get_the_content()));
    return wp_trim_words($text, $words, ' …');
}

/** Bangumi watched list shortcode: [h9_bgm] */
function h9_bgm_fetch($subject_type, $type)
{
    $key = 'h9_bgm5_' . $subject_type . '_' . $type;
    $cached = get_transient($key);
    if ($cached !== false) {
        return $cached;
    }
    $items = array();
    $offset = 0;
    do {
        $url = 'https://api.bgm.tv/v0/users/1308667/collections?subject_type=' . $subject_type . '&type=' . $type . '&limit=50&offset=' . $offset;
        $res = wp_remote_get($url, array('timeout' => 15, 'headers' => array('User-Agent' => 'hollen9/blog (https://blog.hollen9.com)')));
        if (is_wp_error($res) || wp_remote_retrieve_response_code($res) !== 200) {
            break;
        }
        $data = json_decode(wp_remote_retrieve_body($res), true);
        if (empty($data['data'])) {
            break;
        }
        foreach ($data['data'] as $row) {
            $s = $row['subject'];
            $items[] = array(
                'id' => $row['subject_id'],
                'name' => !empty($s['name_cn']) ? $s['name_cn'] : $s['name'],
                'orig' => $s['name'],
                'img' => isset($s['images']['common']) ? $s['images']['common'] : '',
                'date' => isset($s['date']) ? substr($s['date'], 0, 4) : '',
            );
        }
        $offset += 50;
    } while ($offset < (isset($data['total']) ? $data['total'] : 0));
    if ($items) {
        set_transient($key, $items, 6 * HOUR_IN_SECONDS);
    }
    return $items;
}
function h9_bgm_grid($items)
{
    $titles_file = get_template_directory() . '/bgm-titles.json';
    $titles = file_exists($titles_file) ? json_decode(file_get_contents($titles_file), true) : array();
    $lang = h9_lang();
    $html = '<div class="h9-bgm-grid">';
    foreach ($items as $it) {
        $name = $it['name'];
        if (!empty($titles[$it['id']][$lang])) {
            $name = $titles[$it['id']][$lang];
        } elseif ($lang === 'ja' && !empty($it['orig'])) {
            $name = $it['orig'];
        }
        $html .= '<a class="h9-bgm-item" href="https://bgm.tv/subject/' . esc_attr($it['id']) . '" target="_blank" rel="noopener">'
            . ($it['img'] ? '<img loading="lazy" src="' . esc_url($it['img']) . '" alt="' . esc_attr($name) . '">' : '')
            . '<span>' . esc_html($name) . ($it['date'] ? ' <small class="h9-meta">(' . esc_html($it['date']) . ')</small>' : '') . '</span></a>';
    }
    return $html . '</div>';
}
add_shortcode('h9_bgm', function () {
    $anime = h9_bgm_fetch(2, 2);
    $real = h9_bgm_fetch(6, 2);
    $html = '<h2>' . h9_text('看過的動畫', 'Anime I have watched', '観たアニメ') . ' (' . count($anime) . ')</h2>' . h9_bgm_grid($anime);
    $html .= '<h2>' . h9_text('看過的真人劇與電影', 'Drama & movies I have watched', '観たドラマ・映画') . ' (' . count($real) . ')</h2>' . h9_bgm_grid($real);
    $html .= '<p class="h9-bgm-note">' . h9_text(
        '資料來源：收藏清單與封面來自 <a href="https://bgm.tv/user/1308667" target="_blank" rel="noopener">Bangumi</a>（伺服器端撈公開 API，6 小時快取）；標題依頁面語言向 <a href="https://www.themoviedb.org" target="_blank" rel="noopener">TMDB</a> 查詢（繁中用 zh-TW 台灣譯名、英文用 en-US、日文用 ja-JP／原名），以原名與年份比對，續季條目以本篇譯名加季別補齊；不做簡繁硬轉，避免中國與台灣譯名混淆。',
        'Source: collection and covers from <a href="https://bgm.tv/user/1308667" target="_blank" rel="noopener">Bangumi</a> (public API fetched server-side, cached 6 hours). Titles come from <a href="https://www.themoviedb.org" target="_blank" rel="noopener">TMDB</a> per page language (zh-TW for Traditional Chinese, en-US for English, ja-JP/original for Japanese), matched by original title and year, with season entries built from the base title plus season label. No Simplified-to-Traditional conversion, to avoid mixing Chinese and Taiwanese titles.',
        '出典：コレクションとカバーは <a href="https://bgm.tv/user/1308667" target="_blank" rel="noopener">Bangumi</a>（公開APIをサーバー側で取得、6時間キャッシュ）。タイトルはページ言語ごとに <a href="https://www.themoviedb.org" target="_blank" rel="noopener">TMDB</a> から取得（繁体字は zh-TW 台湾訳名、英語は en-US、日本語は ja-JP／原題）、原題と年で照合し、続編は本編タイトルにシーズン表記を補完。簡体字から繁体字への機械変換は行わない。'
    ) . '</p>';
    return $html;
});
add_shortcode('h9_spotify', function ($atts) {
    $id = isset($atts['id']) ? preg_replace('/[^A-Za-z0-9]/', '', $atts['id']) : '';
    if (!$id) {
        return '';
    }
    return '<iframe style="border-radius:12px" src="https://open.spotify.com/embed/track/' . esc_attr($id) . '" width="100%" height="152" frameborder="0" allowfullscreen allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy" title="Spotify"></iframe>';
});

/** Steam profile + top played shortcode: [h9_steam] — key from wp-config H9_STEAM_KEY */
function h9_steam_api($path)
{
    $res = wp_remote_get('https://api.steampowered.com' . $path . '&key=' . H9_STEAM_KEY . '&format=json', array('timeout' => 20));
    if (is_wp_error($res) || wp_remote_retrieve_response_code($res) !== 200) {
        return null;
    }
    return json_decode(wp_remote_retrieve_body($res), true);
}
add_shortcode('h9_steam', function () {
    if (!defined('H9_STEAM_KEY') || !H9_STEAM_KEY) {
        return '';
    }
    $sid = '76561198044119149';
    $data = get_transient('h9_steam4_' . h9_lang());
    if ($data === false) {
        $data = array('games' => array());
        $summary = h9_steam_api('/ISteamUser/GetPlayerSummaries/v2/?steamids=' . $sid);
        if (!empty($summary['response']['players'][0])) {
            $pl = $summary['response']['players'][0];
            $data['name'] = $pl['personaname'];
            $data['avatar'] = $pl['avatarfull'];
            $data['url'] = $pl['profileurl'];
            $data['created'] = isset($pl['timecreated']) ? date('Y', $pl['timecreated']) : ''; $data['clan'] = isset($pl['primaryclanid']) ? $pl['primaryclanid'] : '';
        }
        $level = h9_steam_api('/IPlayerService/GetSteamLevel/v1/?steamid=' . $sid);
        $data['level'] = isset($level['response']['player_level']) ? $level['response']['player_level'] : null;
        $badges = h9_steam_api('/IPlayerService/GetBadges/v1/?steamid=' . $sid);
        $data['badges'] = isset($badges['response']['badges']) ? count($badges['response']['badges']) : null;
        $data['xp'] = isset($badges['response']['player_xp']) ? $badges['response']['player_xp'] : null;
        $friends = h9_steam_api('/ISteamUser/GetFriendList/v1/?steamid=' . $sid . '&relationship=friend');
        $data['friends'] = isset($friends['friendslist']['friends']) ? count($friends['friendslist']['friends']) : null;
        $groups = h9_steam_api('/ISteamUser/GetUserGroupList/v1/?steamid=' . $sid);
        $data['groups'] = array();
        if (!empty($groups['response']['groups'])) {
            foreach (array_slice($groups['response']['groups'], 0, 12) as $g) {
                $data['groups'][] = $g['gid'];
            }
        }
        $owned = h9_steam_api('/IPlayerService/GetOwnedGames/v1/?steamid=' . $sid . '&include_appinfo=1&include_played_free_games=1&language=' . (h9_lang()==='zh'?'tchinese':(h9_lang()==='ja'?'japanese':'english')));
        if (!empty($owned['response']['games'])) {
            $all = $owned['response']['games'];
            $data['owned'] = $owned['response']['game_count'];
            usort($all, function ($a, $b) {
                return $b['playtime_forever'] <=> $a['playtime_forever'];
            });
            foreach (array_slice($all, 0, 24) as $g) {
                $data['games'][] = array('appid' => $g['appid'], 'name' => $g['name'], 'hours' => round($g['playtime_forever'] / 60));
            }
        }
        $cust = h9_steam_api('/IPlayerService/GetProfileCustomization/v1/?steamid=' . $sid);
        if (!empty($cust['response']['customizations'])) { foreach ($cust['response']['customizations'] as $cu) { if ($cu['customization_type'] == 6 && !empty($cu['slots'][0]['appid'])) $data['favorite_appid'] = $cu['slots'][0]['appid']; } }
        $eq = h9_steam_api('/IPlayerService/GetProfileItemsEquipped/v1/?steamid=' . $sid);
        if (!empty($eq['response']['profile_background']['image_large'])) $data['bg'] = 'https://cdn.cloudflare.steamstatic.com/steamcommunity/public/images/' . $eq['response']['profile_background']['image_large'];
        if (!empty($data['games'])) {
            set_transient('h9_steam4_' . h9_lang(), $data, 6 * HOUR_IN_SECONDS);
        }
    }
    if (empty($data['games'])) {
        return '';
    }
    $html = '<h2>Steam</h2>' . (!empty($data['bg']) ? '<style>body{background-image:url(' . esc_url($data['bg']) . ')!important;background-size:cover;background-position:center top;background-attachment:fixed;background-repeat:no-repeat}.article,.widget,footer,.h9-quote-box,.post-card,.nav-bar,.comments-area{background:color-mix(in srgb,var(--paper) 72%,transparent)!important;backdrop-filter:blur(1px)}.h9-search{background:color-mix(in srgb,var(--paper) 70%,transparent)!important;backdrop-filter:blur(1px)}.sub-menu,.login-menu{background:color-mix(in srgb,var(--paper) 88%,transparent)!important;backdrop-filter:blur(1px)}@media(max-width:920px){.article,.widget,footer,.h9-quote-box,.post-card,.nav-bar,.comments-area,.h9-search,.sub-menu,.login-menu{backdrop-filter:none!important}body{background-attachment:scroll!important}}</style>' : '') . (!empty($data['bg']) ? '<img src="' . esc_url($data['bg']) . '" alt="" style="width:100%;border-radius:8px;margin-bottom:12px">' : '') . '<div class="h9-steam-profile">';
    if (!empty($data['avatar'])) {
        $html .= '<a href="' . esc_url($data['url']) . '" target="_blank" rel="noopener"><img class="h9-steam-avatar" src="' . esc_url($data['avatar']) . '" alt="' . esc_attr($data['name']) . '"></a>';
    }
    $html .= '<div><strong><a href="' . esc_url($data['url']) . '" target="_blank" rel="noopener">' . esc_html($data['name']) . '</a></strong>';
    $stats = array();
    if ($data['level'] !== null) {
        $stats[] = h9_text('等級', 'Level', 'レベル') . ' ' . $data['level'];
    }
    if (!empty($data['owned'])) {
        $stats[] = h9_text('遊戲', 'Games', 'ゲーム') . ' ' . number_format($data['owned']);
    }
    if ($data['friends'] !== null) {
        $stats[] = h9_text('好友', 'Friends', 'フレンド') . ' ' . $data['friends'];
    }
    if ($data['badges'] !== null) {
        $stats[] = h9_text('徽章', 'Badges', 'バッジ') . ' ' . $data['badges'];
    }
    if (!empty($data['created'])) {
        $stats[] = h9_text('加入於', 'Member since', '登録') . ' ' . $data['created'];
    }
    $html .= '<div class="h9-steam-stats">' . esc_html(implode(' · ', $stats)) . '</div></div></div>';
    $fav = $data['games'][0];
    $html .= '<p>' . h9_text('遊玩最久遊戲：', 'Most-played game: ', '最も長くプレイしたゲーム：')
        . '<a href="https://store.steampowered.com/app/' . esc_attr($fav['appid']) . '" target="_blank" rel="noopener">' . esc_html($fav['name']) . '</a> <small class="h9-meta"><svg viewBox="0 0 512 512" width="11" height="11" fill="currentColor" style="vertical-align:-1px"><path d="M256 0a256 256 0 1 1 0 512A256 256 0 1 1 256 0zM232 120l0 136c0 8 4 15.5 10.7 20l96 64c11 7.4 25.9 4.4 33.3-6.7s4.4-25.9-6.7-33.3L280 243.2 280 120c0-13.3-10.7-24-24-24s-24 10.7-24 24z"/></svg> ' . $fav['hours'] . '</small></p>';
    if (!empty($data['favorite_appid'])) { $fg=null; foreach($data['games'] as $g) if($g['appid']==$data['favorite_appid']) $fg=$g; if($fg) $html .= '<p>' . h9_text('最愛遊戲：','Favorite game: ','お気に入りゲーム：') . '<a href="https://store.steampowered.com/app/' . esc_attr($fg['appid']) . '" target="_blank" rel="noopener">' . esc_html($fg['name']) . '</a></p>'; }
    if (!empty($data['clan'])) { $gx=wp_remote_get('https://steamcommunity.com/gid/'.$data['clan'].'/memberslistxml/?xml=1'); $gn=$data['clan']; if(!is_wp_error($gx)&&preg_match('/<groupName><!\[CDATA\[(.*?)\]\]>/',wp_remote_retrieve_body($gx),$m))$gn=$m[1]; $html .= '<p>' . h9_text('最愛群組：','Favorite group: ','お気に入りグループ：') . '<a href="https://steamcommunity.com/gid/' . esc_attr($data['clan']) . '" target="_blank" rel="noopener">' . esc_html($gn) . '</a></p>'; }
    $html .= '<h3>' . h9_text('遊玩時數排行', 'Most played', 'プレイ時間ランキング') . '</h3><div class="h9-bgm-grid">';
    foreach ($data['games'] as $g) {
        $img = 'https://cdn.cloudflare.steamstatic.com/steam/apps/' . $g['appid'] . '/library_600x900.jpg';
        $html .= '<a class="h9-bgm-item" href="https://store.steampowered.com/app/' . esc_attr($g['appid']) . '" target="_blank" rel="noopener">'
            . '<img loading="lazy" src="' . esc_url($img) . '" alt="' . esc_attr($g['name']) . '" onerror="this.onerror=null;this.src=\'https://cdn.cloudflare.steamstatic.com/steam/apps/' . $g['appid'] . '/header.jpg\'">'
            . '<span>' . '<span class="h9-title">' . esc_html($g['name']) . '</span> <small class="h9-meta"><svg viewBox="0 0 512 512" width="11" height="11" fill="currentColor" style="vertical-align:-1px"><path d="M256 0a256 256 0 1 1 0 512A256 256 0 1 1 256 0zM232 120l0 136c0 8 4 15.5 10.7 20l96 64c11 7.4 25.9 4.4 33.3-6.7s4.4-25.9-6.7-33.3L280 243.2 280 120c0-13.3-10.7-24-24-24s-24 10.7-24 24z"/></svg> ' . $g['hours'] . '</small></span></a>';
    }
    $html .= '</div><p class="h9-bgm-note">' . h9_text(
        '資料來源：Steam Web API（WordPress 伺服器端抓取個人檔案、等級、徽章、好友與遊戲庫，6 小時快取自動更新），排行依總遊玩時數前 24 名。',
        'Source: Steam Web API (profile, level, badges, friends and library fetched server-side by WordPress, cached 6 hours), top 24 by total playtime.',
        '出典：Steam Web API（プロフィール、レベル、バッジ、フレンド、ライブラリを WordPress がサーバー側で取得、6時間キャッシュ）、総プレイ時間上位24本。'
    ) . '</p>';
    return $html;
});

/* Recent posts widget: thumbnail + date + comment count. */
add_filter('widget_display_callback', function ($instance, $widget, $args) {
    if ($widget->id_base !== 'recent-posts') {
        return $instance;
    }
    $title = !empty($instance['title']) ? $instance['title'] : h9_text('近期文章', 'Recent Posts', '最近の記事');
    $number = !empty($instance['number']) ? (int) $instance['number'] : 5;
    $q = new WP_Query(array('posts_per_page' => $number, 'post_status' => 'publish', 'ignore_sticky_posts' => true));
    echo $args['before_widget'];
    echo $args['before_title'] . esc_html($title) . $args['after_title'];
    echo '<ul class="h9-recent">';
    while ($q->have_posts()) {
        $q->the_post();
        $thumb = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail');
        if (!$thumb && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/', get_the_content(), $m)) {
            $thumb = $m[1];
        }
        $comments = (int) get_comments_number();
        echo '<li><a class="h9-recent-item" href="' . esc_url(get_permalink()) . '">';
        if ($thumb) {
            echo '<img class="h9-recent-thumb" src="' . esc_url($thumb) . '" alt="" loading="lazy">';
        }
        echo '<span class="h9-recent-body"><span class="h9-recent-title">' . esc_html(get_the_title()) . '</span>';
        echo '<span class="h9-recent-meta">' . esc_html(get_the_date('Y-m-d'));
        if ($comments > 0) {
            echo ' · <svg viewBox="0 0 512 512" width="13" height="13" fill="currentColor" aria-hidden="true" style="vertical-align:-2px"><path d="M512 240c0 114.9-114.6 208-256 208c-37.1 0-72.3-6.4-104.1-17.9c-11.9 8.7-31.3 20.6-54.3 30.6C73.6 471.1 44.7 480 16 480c-6.5 0-12.3-3.9-14.8-9.9c-2.5-6-1.1-12.8 3.4-17.4c0 0 0 0 0 0s0 0 0 0s0 0 0 0c0 0 0 0 0 0l.3-.3c.3-.3 .7-.7 1.3-1.4c1.1-1.2 2.8-3.1 4.9-5.7c4.1-5 9.6-12.4 15.2-21.6c10-16.6 19.5-38.4 21.4-62.9C17.7 326.8 0 285.1 0 240C0 125.1 114.6 32 256 32s256 93.1 256 208z"/></svg> ' . $comments;
        }
        $h9st=h9_cf_stats(); $h9p=parse_url(get_permalink(),PHP_URL_PATH); if($h9st) echo ' · <svg viewBox="0 0 576 512" width="14" height="14" fill="currentColor" aria-hidden="true" style="vertical-align:-2px"><path d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z"/></svg> '.number_format(h9_post_views(get_the_ID()));
        echo '</span></span></a></li>';
    }
    wp_reset_postdata();
    echo '</ul>';
    echo $args['after_widget'];
    return false;
}, 10, 3);

/* Latest posts block in sidebar: thumbnail + date + comment count. */
add_filter('render_block', function ($content, $block) {
    if (($block['blockName'] ?? '') !== 'core/latest-posts' || !is_active_sidebar('sidebar-1')) {
        return $content;
    }
    $number = !empty($block['attrs']['postsToShow']) ? (int) $block['attrs']['postsToShow'] : 5;
    $q = new WP_Query(array('posts_per_page' => $number, 'post_status' => 'publish', 'ignore_sticky_posts' => true));
    $out = '<ul class="h9-recent">';
    while ($q->have_posts()) {
        $q->the_post();
        $thumb = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail');
        if (!$thumb && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/', get_the_content(), $m)) {
            $thumb = $m[1];
        }
        $comments = (int) get_comments_number();
        $out .= '<li><a class="h9-recent-item" href="' . esc_url(get_permalink()) . '">';
        if ($thumb) {
            $out .= '<img class="h9-recent-thumb" src="' . esc_url($thumb) . '" alt="" loading="lazy">';
        }
        $out .= '<span class="h9-recent-body"><span class="h9-recent-title">' . esc_html(get_the_title()) . '</span>';
        $out .= '<span class="h9-recent-meta">' . esc_html(get_the_date('Y-m-d'));
        if ($comments > 0) {
            $out .= ' · <svg viewBox="0 0 512 512" width="13" height="13" fill="currentColor" aria-hidden="true" style="vertical-align:-2px"><path d="M512 240c0 114.9-114.6 208-256 208c-37.1 0-72.3-6.4-104.1-17.9c-11.9 8.7-31.3 20.6-54.3 30.6C73.6 471.1 44.7 480 16 480c-6.5 0-12.3-3.9-14.8-9.9c-2.5-6-1.1-12.8 3.4-17.4c0 0 0 0 0 0s0 0 0 0s0 0 0 0c0 0 0 0 0 0l.3-.3c.3-.3 .7-.7 1.3-1.4c1.1-1.2 2.8-3.1 4.9-5.7c4.1-5 9.6-12.4 15.2-21.6c10-16.6 19.5-38.4 21.4-62.9C17.7 326.8 0 285.1 0 240C0 125.1 114.6 32 256 32s256 93.1 256 208z"/></svg> ' . $comments;
        }
        $h9st=h9_cf_stats(); $h9p=parse_url(get_permalink(),PHP_URL_PATH); if($h9st) $out .= ' · <svg viewBox="0 0 576 512" width="14" height="14" fill="currentColor" aria-hidden="true" style="vertical-align:-2px"><path d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z"/></svg> '.number_format(h9_post_views(get_the_ID()));
        $out .= '</span></span></a></li>';
    }
    wp_reset_postdata();
    return $out . '</ul>';
}, 10, 2);

/* Latest comments: avatar icon + author + post title, no repeated boilerplate. */
add_filter('render_block', function ($content, $block) {
    if (($block['blockName'] ?? '') !== 'core/latest-comments') {
        return $content;
    }
    $number = !empty($block['attrs']['commentsToShow']) ? (int) $block['attrs']['commentsToShow'] : 5;
    $comments = get_comments(array('number' => $number, 'status' => 'approve', 'post_status' => 'publish', 'lang' => ''));
    $out = '<ul class="h9-comments">';
    foreach ($comments as $c) {
        $parent = $c->comment_parent ? get_comment($c->comment_parent) : null;
        $out .= '<li><a class="h9-comment-item" href="' . esc_url(get_comment_link($c)) . '">'
            . get_avatar($c, 36, '', '', array('class' => 'h9-comment-avatar'))
            . '<span class="h9-comment-body"><span class="h9-comment-author">' . esc_html($c->comment_author) . ' <span class="h9-comment-date">' . esc_html(get_comment_date('Y-m-d H:i', $c)) . '</span></span>'
            . ($parent ? '<span class="h9-comment-reply">↪ ' . esc_html(h9_text('回覆 ', 'Replied to ', '返信先：')) . esc_html($parent->comment_author) . '</span>' : '')
            . '<span class="h9-comment-text">' . esc_html(mb_strimwidth(wp_strip_all_tags($c->comment_content), 0, 90, '…')) . '</span>'
            . '<span class="h9-comment-post">' . esc_html(mb_strimwidth(get_the_title($c->comment_post_ID), 0, 24, '…')) . '</span></span></a></li>';
    }
    return $out . '</ul>';
}, 10, 2);

/* Categories as a readable popularity cloud (moderate size range). */
add_filter('render_block', function ($content, $block) {
    if (($block['blockName'] ?? '') !== 'core/categories') {
        return $content;
    }
    $cats = get_categories(array('hide_empty' => true));
    if (!$cats) {
        return $content;
    }
    $counts = array_map(function ($c) { return (int) $c->count; }, $cats);
    $min = min($counts); $max = max($counts);
    $out = '<div class="h9-cat-cloud">';
    foreach ($cats as $c) {
        $ratio = $max > $min ? ((int) $c->count - $min) / ($max - $min) : 0.5;
        $size = round(13 + $ratio * 7, 1); /* 13–20px, readable */
        $weight = $ratio > 0.66 ? 800 : ($ratio > 0.33 ? 700 : 500);
        $out .= '<a class="h9-cat-chip" style="font-size:' . $size . 'px;font-weight:' . $weight . '" href="'
            . esc_url(get_category_link($c)) . '">' . esc_html($c->name)
            . '<span class="h9-cat-count">' . (int) $c->count . '</span></a>';
    }
    return $out . '</div>';
}, 10, 2);


/* Identicon default avatar: hash-based 5x5 pattern like GitHub. */
add_filter('get_avatar', function ($avatar, $id_or_email, $size, $default, $alt, $args) {
    if (strpos($avatar, 'gravatar.com/avatar/') === false) return $avatar;
    if (strpos($avatar, 'd=') !== false && strpos($avatar, 'd=404') === false && strpos($avatar, 'd=mm') === false && strpos($avatar, 'd=mystery') === false) {
        // keep if custom default set explicitly? still replace mystery
    }
    $seed = '';
    if (is_object($id_or_email)) $seed = $id_or_email->comment_author_email ?: $id_or_email->comment_author;
    elseif (is_string($id_or_email)) $seed = $id_or_email;
    elseif (is_numeric($id_or_email)) { $u = get_userdata($id_or_email); $seed = $u ? $u->user_email : (string)$id_or_email; }
    if (!$seed) return $avatar;
    $hash = md5(strtolower(trim($seed)));
    $hue = hexdec(substr($hash, 0, 2)) / 255 * 360;
    $cells = '';
    for ($y = 0; $y < 5; $y++) for ($x = 0; $x < 3; $x++) {
        if (hexdec($hash[$y * 3 + $x + 2]) % 2 === 0) {
            $cells .= '<rect x="' . ($x * 20) . '" y="' . ($y * 20) . '" width="20" height="20"/>';
            if ($x < 2) $cells .= '<rect x="' . ((4 - $x) * 20) . '" y="' . ($y * 20) . '" width="20" height="20"/>';
        }
    }
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect width="100" height="100" fill="#eef3ea"/><g fill="hsl(' . (int)$hue . ',55%,45%)">' . $cells . '</g></svg>';
    $src = 'data:image/svg+xml;base64,' . base64_encode($svg);
    $cls = isset($args['class']) ? esc_attr(is_array($args['class']) ? implode(' ', $args['class']) : $args['class']) : 'avatar';
    return '<img alt="' . esc_attr($alt) . '" src="' . esc_attr($src) . '" class="' . $cls . '" height="' . (int)$size . '" width="' . (int)$size . '" loading="lazy" decoding="async">';
}, 10, 6);

function h9_comment_callback($comment, $args, $depth) {
    $tag = 'li';
    echo '<' . $tag . ' id="comment-' . get_comment_ID() . '" class="h9-c">';
    echo '<div class="h9-c-head">' . get_avatar($comment, 48, '', '', array('class'=>'h9-c-avatar'));
    echo '<div class="h9-c-meta"><span class="h9-c-author">' . get_comment_author_link($comment) . '</span>';
    echo '<a class="h9-c-date" href="' . esc_url(get_comment_link($comment)) . '">' . esc_html(human_time_diff(get_comment_time('U'), current_time('timestamp'))) . esc_html(h9_text('前',' ago','前')) . '</a></div></div>';
    if ($comment->comment_approved == '0') echo '<p class="h9-c-pending">' . esc_html(h9_text('留言待審核','Awaiting moderation','承認待ち')) . '</p>';
    echo '<div class="h9-c-body">'; comment_text($comment); echo '</div>';
    echo h9_reactions_html($comment); echo '<div class="h9-c-actions">';
    comment_reply_link(array_merge($args, array('depth'=>$depth,'max_depth'=>$args['max_depth'],'reply_text'=>'↩ ' . h9_text('回覆','Reply','返信'))), $comment);
    edit_comment_link('✎ ' . h9_text('編輯','Edit','編集'), ' ', '', $comment);
    echo '</div>';
}

/* Logged-in comment reactions with who reacted + toggle. */
add_action('rest_api_init', function () {
    register_rest_route('h9/v1', '/react', array('methods'=>'POST','permission_callback'=>function(){return is_user_logged_in();},'callback'=>function($req){
        $cid=(int)$req['comment_id']; $emoji=sanitize_text_field($req['emoji']); $emoji=html_entity_decode($emoji,ENT_QUOTES,'UTF-8');
        $allowed=array('1f44d','2764','1f602','1f914','1f62e','1f622','1f389','1fae0','1fae8','1f525','1f440','1f4af','1f431','1f408','1f422','1f63a','1f63b','1faea','1f62d','1f680','1f634','1f64f','1faf6','2728','2753');
        if(!in_array($emoji,$allowed,true)) return new WP_Error('bad','bad emoji',array('status'=>400));
        $data=get_comment_meta($cid,'h9_reactions',true); if(!is_array($data)) $data=array();
        $uid=get_current_user_id();
        if(!isset($data[$emoji])) $data[$emoji]=array();
        if(in_array($uid,$data[$emoji],true)) $data[$emoji]=array_values(array_diff($data[$emoji],array($uid)));
        else $data[$emoji][]=$uid;
        if(empty($data[$emoji])) unset($data[$emoji]);
        update_comment_meta($cid,'h9_reactions',$data);
        return h9_reactions_out($data);
    }));
});

function h9_emoji_img($e,$size=20){
 $map=array();
 if($e==='2753') return '<img src="https://blog.hollen9.com/wp-content/uploads/2026/12/fisheye-face.png" width="'.$size.'" height="'.$size.'" style="border-radius:50%;vertical-align:-4px">';
 if(preg_match('/^[0-9a-f]+$/',$e)) return '<img src="https://fonts.gstatic.com/s/e/notoemoji/latest/'.$e.'/512.png" width="'.$size.'" height="'.$size.'" style="vertical-align:-4px" alt="'.esc_attr($e).'">';
 return esc_html($e);
}
function h9_reactions_out($data){
    $out=array();
    foreach($data as $e=>$uids){ $names=array(); foreach($uids as $u){$user=get_userdata($u); if($user)$names[]=$user->display_name;} $out[]=array('emoji'=>$e,'count'=>count($uids),'names'=>$names,'mine'=>in_array(get_current_user_id(),$uids,true)); }
    return $out;
}
function h9_reactions_html($comment){
    $data=get_comment_meta($comment->comment_ID,'h9_reactions',true); if(!is_array($data))$data=array();
    $html='<div class="h9-react" data-cid="'.(int)$comment->comment_ID.'">';
    foreach(h9_reactions_out($data) as $r){
        $html.='<button type="button" class="h9-react-btn'.($r['mine']?' mine':'').'" data-emoji="'.esc_attr($r['emoji']).'" title="'.esc_attr(implode('、',$r['names'])).'">'.h9_emoji_img($r['emoji'],20).' '.(int)$r['count'].'</button>';
    }
    if(is_user_logged_in()){
        $html.='<span class="h9-react-add"><button type="button" class="h9-react-plus">＋</button><span class="h9-react-picker">';
        foreach(array('1f44d','2764','1f602','1f914','1f62e','1f622','1f389','1fae0','1fae8','1f525','1f440','1f4af','1f431','1f408','1f422','1f63a','1f63b','1faea','1f62d','1f680','1f634','1f64f','1faf6','2728','2753') as $e) $html.='<button type="button" data-emoji="'.esc_attr($e).'">'.h9_emoji_img($e,24).'</button>';
        $html.='</span></span>';
    }
    return $html.'</div>';
}
add_action('wp_footer', function(){ if(!is_singular())return; ?>
<script>
document.addEventListener('click',async e=>{ const plus=e.target.closest('.h9-react-plus'); if(plus){plus.parentElement.classList.toggle('open');return;} if(!e.target.closest('.h9-react-add'))document.querySelectorAll('.h9-react-add.open').forEach(x=>x.classList.remove('open'));
 const btn=e.target.closest('.h9-react-btn,.h9-react-picker button'); if(!btn)return;
 const box=btn.closest('.h9-react');
 const res=await fetch(box.dataset.pid?'/wp-json/h9/v1/post-react':'/wp-json/h9/v1/react',{method:'POST',headers:{'Content-Type':'application/json','X-WP-Nonce':'<?php echo wp_create_nonce('wp_rest'); ?>'},body:JSON.stringify(box.dataset.pid?{post_id:box.dataset.pid,emoji:btn.dataset.emoji}:{comment_id:box.dataset.cid,emoji:btn.dataset.emoji})});
 if(!res.ok){alert('<?php echo esc_js(h9_text('請先登入','Please log in','ログインしてください')); ?>');return;}
 const data=await res.json(); document.querySelectorAll('.h9-react').forEach(b=>{ if((box.dataset.pid&&b.dataset.pid===box.dataset.pid)||(box.dataset.cid&&b.dataset.cid===box.dataset.cid)) b.outerHTML=data.html; });
});
</script>
<?php });

add_action('rest_api_init', function(){
 register_rest_route('h9/v1','/post-react',array('methods'=>'POST','permission_callback'=>function(){return is_user_logged_in();},'callback'=>function($req){
  $pid=(int)$req['post_id']; $emoji=sanitize_text_field($req['emoji']); $emoji=html_entity_decode($emoji,ENT_QUOTES,'UTF-8');
  $data=get_post_meta($pid,'h9_reactions',true); if(!is_array($data))$data=array();
  $uid=get_current_user_id(); if(!isset($data[$emoji]))$data[$emoji]=array();
  if(in_array($uid,$data[$emoji],true))$data[$emoji]=array_values(array_diff($data[$emoji],array($uid))); else $data[$emoji][]=$uid;
  if(empty($data[$emoji]))unset($data[$emoji]);
  update_post_meta($pid,'h9_reactions',$data); global $post; $old=$post; $post=get_post($pid); setup_postdata($post); $html=h9_post_reactions_html(); $post=$old; return array('html'=>$html);
 }));
});
function h9_post_reactions_html(){
 $data=get_post_meta(get_the_ID(),'h9_reactions',true); if(!is_array($data))$data=array();
 $html='<div class="h9-react h9-post-react" data-pid="'.get_the_ID().'">';
 foreach(h9_reactions_out($data) as $r) $html.='<button type="button" class="h9-react-btn'.($r['mine']?' mine':'').'" data-emoji="'.esc_attr($r['emoji']).'" title="'.esc_attr(implode('、',$r['names'])).'">'.h9_emoji_img($r['emoji'],20).' '.(int)$r['count'].'</button>';
 if(is_user_logged_in()){ $html.='<span class="h9-react-add"><button type="button" class="h9-react-plus">＋ '.esc_html(h9_text('反應','React','リアクション')).'</button><span class="h9-react-picker">';
  foreach(array('1f44d','2764','1f602','1f914','1f62e','1f622','1f389','1fae0','1fae8','1f525','1f440','1f4af','1f431','1f408','1f422','1f63a','1f63b','1faea','1f62d','1f680','1f634','1f64f','1faf6','2728','2753') as $e) $html.='<button type="button" data-emoji="'.esc_attr($e).'">'.h9_emoji_img($e,24).'</button>';
  $html.='</span></span>'; }
 return $html.'</div>';
}
add_action('wp_footer',function(){ $t=h9_text('填完表單寄送後，站長將收到 Email，請耐心等候回覆。','After you submit this form, the site owner will receive an email. Please wait patiently for a reply.','フォームを送信すると管理者にメールが届きます。返信までしばらくお待ちください。'); echo '<script>document.querySelectorAll(".wpforms-container").forEach(function(f){if(f.dataset.h9note)return;f.dataset.h9note=1;var p=document.createElement("p");p.textContent='.json_encode($t).';var art=f.closest(".article");if(art){var w=document.createElement("div");w.className="article";w.style.marginTop="28px";art.parentNode.insertBefore(w,art.nextSibling);w.appendChild(p);w.appendChild(f);}});</script>'; });
add_filter('the_author', function($n){ return in_array($n,['codex-content','muse-content'],true)?'好冷酒':$n; });
add_action('wp_head', function(){
 if(!is_singular()) return;
 global $post; $ex=has_excerpt($post)?get_the_excerpt($post):wp_trim_words(wp_strip_all_tags($post->post_content),40,'…');
 echo '<meta property="og:title" content="'.esc_attr(get_the_title($post)).'">';
 echo '<meta property="og:description" content="'.esc_attr($ex).'">';
 echo '<meta property="og:type" content="article"><meta name="author" content="好冷酒">';
 $img=get_the_post_thumbnail_url($post,'large'); if($img) echo '<meta property="og:image" content="'.esc_url($img).'">';
});
add_filter('oembed_response_data', function($d){ if(isset($d['author_name'])&&in_array($d['author_name'],['codex-content','muse-content'],true)){$d['author_name']='hollen9';$d['author_url']=home_url('/');} return $d; });
add_shortcode('h9_youtube', function($a){ $id=esc_attr($a['id']??''); return '<div style="position:relative;padding-top:56.25%"><iframe src="https://www.youtube.com/embed/'.$id.'" style="position:absolute;inset:0;width:100%;height:100%;border:0;border-radius:8px" allowfullscreen loading="lazy"></iframe></div>'; });
add_shortcode('h9_gphotos', function($a){
 $url=$a['url']??''; $key='h9_gp_'.md5($url); $imgs=get_transient($key);
 if($imgs===false){ $r=wp_remote_get($url); $imgs=[]; if(!is_wp_error($r)){ preg_match_all('#https://lh3\.googleusercontent\.com/pw/[A-Za-z0-9_\-]+#',wp_remote_retrieve_body($r),$m); $imgs=array_values(array_unique($m[0])); } set_transient($key,$imgs,6*HOUR_IN_SECONDS); }
 if(!$imgs) return '';
 $h='<h3>'.h9_text('我最喜歡的樂團 Ave Mujica 成員照片','My favorite band Ave Mujica — member photos','大好きなバンド Ave Mujica メンバーの写真').'</h3><div class="h9-carousel" style="position:relative;height:min(420px,70vw);overflow:hidden;border-radius:8px;background:#000"><img src="'.esc_url($imgs[0].'=w1200').'" alt="Ave Mujica" style="width:100%;height:100%;object-fit:contain"><div style="position:absolute;bottom:8px;left:8px;display:flex;gap:6px;flex-wrap:wrap"><button class="h9-car-prev h9-pager-btn"><svg width="14" height="14" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/></svg></button><button class="h9-car-play h9-pager-btn"><svg width="14" height="14" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M48 64C21.5 64 0 85.5 0 112L0 400c0 26.5 21.5 48 48 48l32 0c26.5 0 48-21.5 48-48l0-288c0-26.5-21.5-48-48-48L48 64zm192 0c-26.5 0-48 21.5-48 48l0 288c0 26.5 21.5 48 48 48l32 0c26.5 0 48-21.5 48-48l0-288c0-26.5-21.5-48-48-48l-32 0z"/></svg></button><button class="h9-car-next h9-pager-btn"><svg width="14" height="14" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/></svg></button><button class="h9-car-rand h9-pager-btn"><svg viewBox="0 0 512 512" width="14" height="14" fill="currentColor"><path d="M403.8 34.4c12-5 25.7-2.2 34.9 6.9l64 64c6 6 9.4 14.1 9.4 22.6s-3.4 16.6-9.4 22.6l-64 64c-9.2 9.2-22.9 11.9-34.9 6.9s-19.8-16.6-19.8-29.6l0-32-32 0c-10.1 0-19.6 4.7-25.6 12.8L284 229.3 244 176l31.2-41.6C293.3 110.2 321.8 96 352 96l32 0 0-32c0-12.9 7.8-24.6 19.8-29.6zM164 282.7L204 336l-31.2 41.6C154.7 401.8 126.2 416 96 416l-64 0c-17.7 0-32-14.3-32-32s14.3-32 32-32l64 0c10.1 0 19.6-4.7 25.6-12.8L164 282.7zm274.6 188c-9.2 9.2-22.9 11.9-34.9 6.9s-19.8-16.6-19.8-29.6l0-32-32 0c-30.2 0-58.7-14.2-76.8-38.4L121.6 172.8c-6-8.1-15.5-12.8-25.6-12.8l-64 0c-17.7 0-32-14.3-32-32s14.3-32 32-32l64 0c30.2 0 58.7 14.2 76.8 38.4L326.4 339.2c6 8.1 15.5 12.8 25.6 12.8l32 0 0-32c0-12.9 7.8-24.6 19.8-29.6s25.7-2.2 34.9 6.9l64 64c6 6 9.4 14.1 9.4 22.6s-3.4 16.6-9.4 22.6l-64 64z"/></svg></button><select class="h9-car-sec h9-pager-btn"><option value="2000">2s</option><option value="4000" selected>4s</option><option value="8000">8s</option></select></div><span class="h9-car-info" style="position:absolute;bottom:8px;right:12px;color:#fff"></span></div><script>(function(){var i=0,rand=true,playing=true,timer,imgs='.json_encode(array_map(fn($u)=>$u.'=w1200',$imgs)).',box=document.currentScript.previousElementSibling,el=box.querySelector("img"),info=box.querySelector(".h9-car-info");function show(){el.src=imgs[i];info.textContent=(i+1)+" / "+imgs.length;}function next(){var n;do{n=rand?Math.floor(Math.random()*imgs.length):(i+1)%imgs.length;}while(rand&&n===i&&imgs.length>1);i=n;show();}function start(){clearInterval(timer);if(playing)timer=setInterval(next,+box.querySelector(".h9-car-sec").value);}box.querySelector(".h9-car-prev").onclick=function(){i=(i-1+imgs.length)%imgs.length;show();start();};box.querySelector(".h9-car-next").onclick=function(){next();start();};box.querySelector(".h9-car-play").onclick=function(){playing=!playing;this.querySelector("path").setAttribute("d",playing?"M48 64C21.5 64 0 85.5 0 112L0 400c0 26.5 21.5 48 48 48l32 0c26.5 0 48-21.5 48-48l0-288c0-26.5-21.5-48-48-48L48 64zm192 0c-26.5 0-48 21.5-48 48l0 288c0 26.5 21.5 48 48 48l32 0c26.5 0 48-21.5 48-48l0-288c0-26.5-21.5-48-48-48l-32 0z":"M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80L0 432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z");this.querySelector("svg").setAttribute("viewBox",playing?"0 0 320 512":"0 0 384 512");start();};box.querySelector(".h9-car-rand").onclick=function(){rand=!rand;this.style.opacity=rand?1:.5;};box.querySelector(".h9-car-sec").onchange=start;show();start();})();</script>';
 return $h;
});


/* Cloudflare Web Analytics public stats. Token from wp-config H9_CF_TOKEN */
function h9_cf_stats(){
 $c=get_transient('h9_cf_stats2'); if($c!==false) return $c;
 if(!defined('H9_CF_TOKEN')||!H9_CF_TOKEN) return null;
 $acct='e5c4fdc8b9e854a39b11303a2b87cea4'; $site='c358565364c8473a94ec0b5e9ed9829c';
 $from=gmdate('Y-m-d',time()-30*86400); $today=gmdate('Y-m-d');
 $q='{viewer{accounts(filter:{accountTag:"'.$acct.'"}){all:rumPageloadEventsAdaptiveGroups(limit:1,filter:{date_geq:"'.$from.'",siteTag:"'.$site.'"}){count sum{visits}} today:rumPageloadEventsAdaptiveGroups(limit:1,filter:{date_geq:"'.$today.'",siteTag:"'.$site.'"}){count sum{visits}} paths:rumPageloadEventsAdaptiveGroups(limit:1000,filter:{date_geq:"'.$from.'",siteTag:"'.$site.'"},orderBy:[count_DESC]){count sum{visits} dimensions{requestPath}} todaypaths:rumPageloadEventsAdaptiveGroups(limit:1000,filter:{date_geq:"'.$today.'",siteTag:"'.$site.'"}){count sum{visits} dimensions{requestPath}}}}}';
 $r=wp_remote_post('https://api.cloudflare.com/client/v4/graphql',['timeout'=>20,'headers'=>['Authorization'=>'Bearer '.H9_CF_TOKEN,'Content-Type'=>'application/json'],'body'=>wp_json_encode(['query'=>$q])]);
 if(is_wp_error($r)) return null;
 $d=json_decode(wp_remote_retrieve_body($r),true);
 $a=$d['data']['viewer']['accounts'][0]??null; if(!$a) return null;
 $paths=[]; $home=['/','/zh/','/en/','/ja/','/en','/zh','/ja']; $hv=0; $hviews=0;
 foreach($a['paths']??[] as $p){ $paths[$p['dimensions']['requestPath']]=$p['count']; if(in_array($p['dimensions']['requestPath'],$home,true)){ $hv+=$p['sum']['visits']??0; $hviews+=$p['count']; } }
 $thv=0; $thviews=0; foreach($a['todaypaths']??[] as $p){ if(in_array($p['dimensions']['requestPath'],$home,true)){ $thv+=$p['sum']['visits']??0; $thviews+=$p['count']; } }
 $out=['views'=>max(0,($a['all'][0]['count']??0)-$hviews),'visits'=>max(0,($a['all'][0]['sum']['visits']??0)-$hv),'today_views'=>max(0,($a['today'][0]['count']??0)-$thviews),'today_visits'=>max(0,($a['today'][0]['sum']['visits']??0)-$thv),'paths'=>$paths];
 set_transient('h9_cf_stats2',$out,6*HOUR_IN_SECONDS); return $out;
}
function h9_post_views($id){ if(function_exists('wpp_get_views')){ $ids=[$id]; if(function_exists('pll_get_post_translations')){ $tr=pll_get_post_translations($id); if($tr && isset($tr['zh'])) $ids=[$tr['zh']]; } $sum=0; foreach(array_unique($ids) as $i){ $v=wpp_get_views($i,'all',false,false); if(is_numeric($v)) $sum+=(int)$v; } return $sum; } $s=h9_cf_stats(); $path=parse_url(get_permalink($id),PHP_URL_PATH); return $s['paths'][$path]??0; }
function h9_total_views(){ global $wpdb; $t=$wpdb->prefix.'popularpostsdata'; if($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s',$t))){ return (int)$wpdb->get_var("SELECT SUM(pageviews) FROM $t"); } $s=h9_cf_stats(); return $s['views']??0; }
function h9_visitors_html(){
 $s=h9_cf_stats(); if(!$s) return '';
 return '<div class="h9-visitors">'.h9_text('近 30 天瀏覽','Views (30 days)','過去30日の閲覧').' <strong>'.number_format($s['views']).'</strong> · '.h9_text('近 30 天不重複訪客','Unique visitors (30 days)','過去30日のユニーク訪問者').' <strong>'.number_format($s['visits']).'</strong> · '.h9_text('今日不重複訪客','Unique today','今日のユニーク訪問者').' <strong>'.number_format($s['today_visits']).'</strong>'.'<div style="font-size:.78em;color:var(--ink-soft);opacity:.75;margin-top:4px">'.h9_text('各篇瀏覽為 WordPress Popular Posts 累計（含爬蟲）；全站瀏覽與訪客為 Cloudflare Web Analytics 近 30 天抽樣估計，已扣除只看首頁的流量（多為爬蟲），只計執行 JS 的瀏覽器，每 6 小時更新','Per-post views are WordPress Popular Posts cumulative counts (crawlers included); site views and visitors are Cloudflare Web Analytics 30-day sampled estimates excluding homepage-only traffic (mostly crawlers), JS-capable browsers only, updated every 6 hours','記事別閲覧数は WordPress Popular Posts の累計（クローラー含む）。サイト閲覧数と訪問者は Cloudflare Web Analytics 過去30日のサンプリング推定で、トップページのみのアクセス（多くはクローラー）を除外。JS実行ブラウザのみ、6時間ごとに更新').'</div>'.'</div>';
}
add_shortcode('h9_visitors',function(){ return h9_visitors_html(); });
add_action('wp_footer',function(){ $h=h9_visitors_html(); if($h) echo '<div style="text-align:center;padding:8px">'.$h.'</div>'; });
add_action('wp_dashboard_setup',function(){
 wp_add_dashboard_widget('h9_visitors_widget','Hollen9 訪客統計（三語分開）',function(){
  $s=h9_cf_stats(); if(!$s){ echo '尚無資料'; return; }
  $lang=['zh'=>0,'en'=>0,'ja'=>0,'other'=>0];
  $home=['/','/zh/','/en/','/ja/','/en','/zh','/ja'];
  foreach($s['paths'] as $p=>$n){ if(in_array($p,$home,true)) continue; if(preg_match('#^/(zh|en|ja)(/|$)#',$p,$m)) $lang[$m[1]]+=$n; else $lang['other']+=$n; }
  echo '<table style="width:100%"><tr><th align="left">語言</th><th align="right">近30天瀏覽（已扣除首頁）</th></tr>';
  foreach(['zh'=>'中文','en'=>'English','ja'=>'日本語','other'=>'其他'] as $k=>$label) echo '<tr><td>'.$label.'</td><td align="right">'.number_format($lang[$k]).'</td></tr>';
  echo '<tr><td><strong>總計（公開顯示）</strong></td><td align="right"><strong>'.number_format($s['views']).'</strong></td></tr></table>';
  echo '<p>近30天訪客 '.number_format($s['visits']).' · 今日訪客 '.number_format($s['today_visits']).'（Cloudflare Web Analytics，抽樣估計，已扣除只看首頁的流量）</p>';
 });
});


/* Shared comments across translations: show all languages' comments on each version. */
add_filter('comments_array', function ($comments, $post_id) { if (function_exists('h9_core_opt') && !h9_core_opt('shared_comments')) return $comments;
    if (!function_exists('pll_get_post_translations')) return $comments;
    $tr = pll_get_post_translations($post_id);
    if (!$tr || count($tr) < 2) return $comments;
    $all = get_comments(array('post__in' => array_values($tr), 'status' => 'approve', 'lang' => '', 'orderby' => 'comment_date', 'order' => 'ASC'));
    return $all ?: $comments;
}, 10, 2);
add_filter('get_comments_number', function ($count, $post_id) {
    if (!function_exists('pll_get_post_translations')) return $count;
    $tr = pll_get_post_translations($post_id);
    if (!$tr || count($tr) < 2) return $count;
    return count(get_comments(array('post__in' => array_values($tr), 'status' => 'approve', 'lang' => '', 'fields' => 'ids')));
}, 10, 2);
add_filter('wp_speculation_rules_configuration', function ($config) {
    if (is_array($config)) { $config['mode'] = 'prefetch'; $config['eagerness'] = 'conservative'; }
    return $config;
});
/* Count each view once on the zh version; display sum stays correct. */
add_filter('rest_pre_dispatch', function ($result, $server, $request) {
    if (preg_match('#^/wordpress-popular-posts/v2/views/(\d+)#', $request->get_route(), $m)) {
        $gid = $m[1]; if (function_exists('pll_get_post_translations')) { $tr = pll_get_post_translations((int)$m[1]); if ($tr && isset($tr['zh'])) $gid = $tr['zh']; }
        $key = 'h9_view_' . md5(($_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '') . '|' . ($_SERVER['HTTP_USER_AGENT'] ?? '') . '|' . $gid);
        if ((function_exists('h9_core_opt') ? (float)h9_core_opt('dedupe_hours') : 1) > 0 && get_transient($key)) return new WP_REST_Response(null, 200);
        $h = function_exists('h9_core_opt') ? (float)h9_core_opt('dedupe_hours') : 1; if ($h > 0) set_transient($key, 1, (int)($h * HOUR_IN_SECONDS));
    }
    if (preg_match('#^/wordpress-popular-posts/v2/views/(\d+)#', $request->get_route(), $m) && function_exists('pll_get_post_translations')) {
        $tr = pll_get_post_translations((int)$m[1]);
        if ($tr && isset($tr['zh']) && (int)$tr['zh'] !== (int)$m[1]) {
            $request->set_route('/wordpress-popular-posts/v2/views/' . (int)$tr['zh']);
        }
    }
    return $result;
}, 10, 3);
add_filter('wpp_update_views_count_value', function () { return 1; });
add_action('wp_footer', function () {
    if (!is_singular()) return;
    $id = get_queried_object_id();
    if (function_exists('pll_get_post_translations')) { $tr = pll_get_post_translations($id); if ($tr && isset($tr['zh'])) $id = $tr['zh']; }
    echo '<script>window.h9PostKey=' . (int)$id . ';</script>';
}, 4);

/* Archives: interactive vertical timeline with post-count bars. */
add_filter('render_block', function ($content, $block) {
    if (($block['blockName'] ?? '') !== 'core/archives') return $content;
    global $wpdb;
    $lang = function_exists('pll_current_language') ? pll_current_language() : 'zh';
    $rows = $wpdb->get_results($wpdb->prepare("SELECT YEAR(p.post_date) y, MONTH(p.post_date) m, COUNT(*) c FROM $wpdb->posts p JOIN $wpdb->term_relationships tr ON tr.object_id=p.ID JOIN $wpdb->term_taxonomy tt ON tt.term_taxonomy_id=tr.term_taxonomy_id JOIN $wpdb->terms t ON t.term_id=tt.term_id WHERE p.post_status='publish' AND p.post_type='post' AND tt.taxonomy='language' AND t.slug=%s GROUP BY y,m ORDER BY y DESC,m DESC", $lang));
    // filter by language via pll
    $out = '<div class="h9-timeline">';
    $max = 1; foreach ($rows as $r) $max = max($max, (int)$r->c);
    $curY = null;
    foreach ($rows as $r) {
        if ($r->y !== $curY) { $curY = $r->y; $out .= '<div class="h9-tl-year">' . esc_html($curY) . '</div>'; }
        $url = get_month_link($r->y, $r->m);
        if (function_exists('pll_home_url')) $url = str_replace(home_url('/'), pll_home_url($lang), $url);
        $label = date_i18n('F', mktime(0,0,0,$r->m,1));
        $w = round($r->c / $max * 100);
        $out .= '<a class="h9-tl-item" href="' . esc_url($url) . '"><span class="h9-tl-dot"></span><span class="h9-tl-month">' . esc_html($label) . '</span><span class="h9-tl-bar"><span style="width:' . $w . '%"></span></span><span class="h9-tl-count">' . (int)$r->c . '</span></a>';
    }
    return $out . '</div>';
}, 10, 2);

/* Sidebar order: recent comments before recent posts (server-side swap in group block). */
add_filter('render_block', function ($content, $block) {
    if (($block['blockName'] ?? '') !== 'core/group') return $content;
    foreach (array(array('近期文章','近期留言'),array('Recent Posts','Recent comments'),array('最近の記事','最近のコメント')) as $pair) {
        $p1 = strpos($content, $pair[0]); $p2 = strpos($content, $pair[1]);
        if ($p1 === false || $p2 === false || $p2 < $p1) continue;
        $h1 = strrpos(substr($content,0,$p1), '<h2'); $h2 = strrpos(substr($content,0,$p2), '<h2');
        $end = strpos($content, '<h2', $p2);
        if ($h1===false||$h2===false||$end===false) continue;
        $posts = substr($content,$h1,$h2-$h1); $comments = substr($content,$h2,$end-$h2);
        $content = substr($content,0,$h1) . $comments . $posts . substr($content,$end);
    }
    return $content;
}, 999, 2);
add_action('template_redirect', function () {
    ob_start(function ($html) {
        foreach (array(array('近期文章','近期留言'),array('Recent Posts','Recent comments'),array('最近の記事','最近のコメント')) as $pair) {
            $p1=strpos($html,$pair[0]); $p2=strpos($html,$pair[1]);
            if($p1===false||$p2===false||$p2<$p1) continue;
            $h1=strrpos(substr($html,0,$p1),'<h2'); $h2=strrpos(substr($html,0,$p2),'<h2'); $end=strpos($html,'<h2',$p2);
            if($h1===false||$h2===false||$end===false) continue;
            $html=substr($html,0,$h1).substr($html,$h2,$end-$h2).substr($html,$h1,$h2-$h1).substr($html,$end);
        }
        return $html;
    });
});

add_filter('nav_menu_item_title', function ($title, $item) {
    if (in_array($title, array('首頁','Home','ホーム'), true)) {
        return '<svg viewBox="0 0 576 512" width="18" height="18" fill="currentColor" aria-label="' . esc_attr($title) . '"><path d="M575.8 255.5c0 18-15 32.1-32 32.1l-32 0 .7 160.2c0 2.7-.2 5.4-.5 8.1l0 16.2c0 22.1-17.9 40-40 40l-16 0c-1.1 0-2.2 0-3.3-.1c-1.4 .1-2.8 .1-4.2 .1L416 512l-24 0c-22.1 0-40-17.9-40-40l0-24 0-64c0-17.7-14.3-32-32-32l-64 0c-17.7 0-32 14.3-32 32l0 64 0 24c0 22.1-17.9 40-40 40l-24 0-31.9 0c-1.5 0-3-.1-4.5-.2c-1.2 .1-2.4 .2-3.6 .2l-16 0c-22.1 0-40-17.9-40-40l0-112c0-.9 0-1.9 .1-2.8l0-69.7-32 0c-18 0-32-14-32-32.1c0-9 3-17 10-24L266.4 8c7-7 15-8 22-8s15 2 21 7L564.8 231.5c8 7 12 15 11 24z"/></svg>';
    }
    if (in_array($title, array('文章分類','Categories','カテゴリー'), true)) {
        return '<svg viewBox="0 0 576 512" width="18" height="18" fill="currentColor" aria-label="' . esc_attr($title) . '"><path d="M88.7 223.8L0 375.8 0 96C0 60.7 28.7 32 64 32l117.5 0c17 0 33.3 6.7 45.3 18.7l26.5 26.5c12 12 28.3 18.7 45.3 18.7L416 96c35.3 0 64 28.7 64 64l0 32-336 0c-22.8 0-43.8 12.1-55.3 31.8zm27.6 16.1C122.1 230 132.6 224 144 224l400 0c11.5 0 22 6.1 27.7 16.1s5.7 22.2-.1 32.1l-112 192C453.9 474 443.4 480 432 480L32 480c-11.5 0-22-6.1-27.7-16.1s-5.7-22.2 .1-32.1l112-192z"/></svg>';
    }
    if (in_array($title, array('關於','About','プロフィール'), true)) {
        return '<svg viewBox="0 0 576 512" width="20" height="18" fill="currentColor" aria-label="' . esc_attr($title) . '"><path d="M64 32C28.7 32 0 60.7 0 96L0 416c0 35.3 28.7 64 64 64l448 0c35.3 0 64-28.7 64-64l0-320c0-35.3-28.7-64-64-64L64 32zm80 256l64 0c44.2 0 80 35.8 80 80c0 8.8-7.2 16-16 16L80 384c-8.8 0-16-7.2-16-16c0-44.2 35.8-80 80-80zm-32-96a64 64 0 1 1 128 0 64 64 0 1 1 -128 0zm256-32l128 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-128 0c-8.8 0-16-7.2-16-16s7.2-16 16-16zm0 64l128 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-128 0c-8.8 0-16-7.2-16-16s7.2-16 16-16zm0 64l128 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-128 0c-8.8 0-16-7.2-16-16s7.2-16 16-16z"/></svg>';
    }
    return $title;
}, 10, 2);

add_filter('paginate_links_output', function ($html) {
    $l='<svg viewBox="0 0 448 512" width="14" height="14" fill="currentColor" style="vertical-align:-2px"><path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.2 288 416 288c17.7 0 32-14.3 32-32s-14.3-32-32-32l-306.7 0L214.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z"/></svg>';
    $r='<svg viewBox="0 0 448 512" width="14" height="14" fill="currentColor" style="vertical-align:-2px"><path d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>';
    $e='<svg viewBox="0 0 448 512" width="16" height="16" fill="currentColor" style="vertical-align:-3px"><path d="M8 256a56 56 0 1 1 112 0A56 56 0 1 1 8 256zm160 0a56 56 0 1 1 112 0 56 56 0 1 1 -112 0zm216-56a56 56 0 1 1 0 112 56 56 56 0 1 1 0-112z"/></svg>';
    $html=str_replace(array('←','→','&hellip;','…'),array($l,$r,$e,$e),$html);
    return $html;
});
