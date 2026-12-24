<?php
/**
 * Plugin Name: Hollen9 Admin UI
 * Description: 後台體驗：左選單收放鈕移到最上方、編輯頁右欄 meta 抽屜收放以擴大編輯區。僅供 blog.hollen9.com。
 * Version: 1.2.3
 * Author: Hollen9
 * X-H9-Site: blog.hollen9.com only
 */
if (!defined('ABSPATH')) exit;

add_action('admin_enqueue_scripts', function () {
    wp_register_style('h9-admin-ui', false, [], '1.0.0');
    wp_enqueue_style('h9-admin-ui');
    wp_add_inline_style('h9-admin-ui', '
/* 左選單收放鈕移到最上方 */
#adminmenu #collapse-menu{order:-1;border-bottom:1px solid rgba(255,255,255,.12);margin-bottom:6px;position:sticky;top:32px;z-index:100;background:#1d2327}
#adminmenu{display:flex;flex-direction:column}
#adminmenu>li{order:0}
/* 右欄 meta 抽屜 */
#h9-meta-toggle{position:fixed;right:0;top:120px;z-index:100000;background:#2271b1;color:#fff;border:0;border-radius:6px 0 0 6px;padding:10px 6px;cursor:pointer;writing-mode:vertical-rl;font-size:12px;letter-spacing:2px;box-shadow:-2px 2px 8px rgba(0,0,0,.25)}
#h9-meta-toggle:hover{background:#135e96}
body.h9-meta-hidden #poststuff #post-body.columns-2{margin-right:0!important}
body.h9-meta-hidden #post-body-content{float:none!important;width:auto!important}
body.h9-meta-hidden #poststuff #postbox-container-1{float:none!important;margin:0!important;position:fixed;right:0;top:32px;bottom:0;width:300px;z-index:99999;overflow-y:auto;background:#f0f0f1;padding:12px;box-shadow:-4px 0 16px rgba(0,0,0,.2);transform:translateX(105%);transition:transform .25s ease}
body.h9-meta-hidden.h9-meta-open #poststuff #postbox-container-1{transform:translateX(0)}
body.h9-meta-hidden #post-body-content,body.h9-meta-hidden #postdivrich{width:100%}
body.dark-mode.h9-meta-hidden #poststuff #postbox-container-1{background:#1d1d2b}
@media (max-width:782px){#h9-meta-toggle{display:none}}
');
    wp_register_script('h9-admin-ui', false, [], '1.0.0', true);
    wp_enqueue_script('h9-admin-ui');
    wp_add_inline_script('h9-admin-ui', '
(function(){
  // 左選單收放鈕移到最上方
  var menu=document.getElementById("adminmenu");
  var collapse=document.getElementById("collapse-menu");
  if(menu&&collapse){menu.insertBefore(collapse,menu.firstChild);}
  // 編輯頁右欄抽屜
  var side=document.getElementById("postbox-container-1");
  var body=document.getElementById("post-body");
  if(!side||!body||!body.classList.contains("columns-2"))return;
  var btn=document.createElement("button");
  btn.id="h9-meta-toggle";btn.type="button";
  function label(){btn.textContent=document.body.classList.contains("h9-meta-open")?"收起設定":"文章設定";}
  function apply(hidden){
    document.body.classList.toggle("h9-meta-hidden",hidden);
    if(!hidden)document.body.classList.remove("h9-meta-open");
    btn.style.display=hidden?"":"none";
    label();
  }
  var hidden=true;
  document.body.appendChild(btn);
  btn.title="開啟／收起右側文章設定面板（Languages、Markdown 等）";
  apply(hidden);
  btn.addEventListener("click",function(){
    document.body.classList.toggle("h9-meta-open");label();
  });
})();
');
});

// Dark Mode for WP Dashboard + WP Githuber MD 預覽修正（可開關）
add_action('admin_menu', function () {
    add_options_page('H9 Admin UI', 'H9 Admin UI', 'manage_options', 'h9-admin-ui', function () {
        if (isset($_POST['h9_admin_ui_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['h9_admin_ui_nonce'])), 'h9_admin_ui')) {
            update_option('h9_admin_ui_fix_githuber', isset($_POST['fix_githuber']) ? 1 : 0);
            echo '<div class="notice notice-success"><p>已儲存。</p></div>';
        }
        $on = get_option('h9_admin_ui_fix_githuber', 1);
        echo '<div class="wrap"><h1>H9 Admin UI</h1><form method="post">';
        wp_nonce_field('h9_admin_ui', 'h9_admin_ui_nonce');
        echo '<p><label><input type="checkbox" name="fix_githuber" value="1" ' . checked($on, 1, false) . '> 修正 Dark Mode for WP Dashboard 把 WP Githuber MD 預覽弄壞（暗色下預覽白底白字）</label></p>';
        submit_button('儲存');
        echo '</form></div>';
    });
});
add_action('admin_enqueue_scripts', function () {
    if (!get_option('h9_admin_ui_fix_githuber', 1)) return;
    wp_add_inline_style('h9-admin-ui', '
body.dark-mode .editormd-preview,body.dark-mode .editormd-preview-container{background:#1e1e2e!important;color:#e8e8f0!important}
body.dark-mode .editormd-preview-container h1,body.dark-mode .editormd-preview-container h2,body.dark-mode .editormd-preview-container h3,body.dark-mode .editormd-preview-container h4,body.dark-mode .editormd-preview-container h5,body.dark-mode .editormd-preview-container h6{color:#f2f2f8!important;border-color:#44445e!important}
body.dark-mode .editormd-preview-container a{color:#8ab8ff!important}
body.dark-mode .editormd-preview-container code{background:#2e2e44!important;color:#ffd7a8!important}
body.dark-mode .editormd-preview-container pre{background:#16161f!important;color:#e8e8f0!important}
body.dark-mode .editormd-preview-container pre code{background:transparent!important;color:inherit!important}
body.dark-mode .editormd-preview-container blockquote{color:#b8b8cc!important;border-color:#55556e!important}
body.dark-mode .editormd-preview-container table th,body.dark-mode .editormd-preview-container table td{border-color:#44445e!important;background:transparent!important}
body.dark-mode .editormd-preview-container hr{background:#44445e!important}
body.dark-mode .editormd-toolbar{background:#23233a!important;border-color:#44445e!important}
body.dark-mode .editormd-menu>li>a{color:#c8c8dc!important}
body.dark-mode .editormd-menu>li.divider{border-color:#44445e!important}
body.dark-mode #postcustom table,body.dark-mode #postcustom .inside{background:#23233a!important;border-color:#44445e!important}
body.dark-mode #postcustom td,body.dark-mode #postcustom th{background:transparent!important;color:#e8e8f0!important;border-color:#44445e!important}
/* Githuber MD 2.x（CodeMirror 6）預覽修正；上方 1.x .editormd-* 規則保留相容 */
body.dark-mode .githuber-md-pane-preview{background:#1e1e2e!important}
body.dark-mode .githuber-md-editor .githuber-md-preview{background:#1e1e2e!important;color:#e8e8f0!important}
body.dark-mode .githuber-md-preview h1,body.dark-mode .githuber-md-preview h2,body.dark-mode .githuber-md-preview h3,body.dark-mode .githuber-md-preview h4,body.dark-mode .githuber-md-preview h5,body.dark-mode .githuber-md-preview h6{color:#f2f2f8!important;border-color:#44445e!important}
body.dark-mode .githuber-md-preview a{color:#8ab8ff!important}
body.dark-mode .githuber-md-preview code{background:#2e2e44!important;color:#ffd7a8!important}
body.dark-mode .githuber-md-preview pre{background:#16161f!important;color:#e8e8f0!important}
body.dark-mode .githuber-md-preview pre code{background:transparent!important;color:inherit!important}
body.dark-mode .githuber-md-preview blockquote{color:#b8b8cc!important;border-color:#55556e!important}
body.dark-mode .githuber-md-preview table th,body.dark-mode .githuber-md-preview table td{border-color:#44445e!important;background:transparent!important;color:#e8e8f0!important}
body.dark-mode .githuber-md-preview hr{background:#44445e!important}
body.dark-mode .githuber-md-preview .copy-button{background:#2e2e44!important;color:#e8e8f0!important;border-color:#44445e!important}
');
}, 20);
