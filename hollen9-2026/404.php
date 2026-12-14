<?php get_header(); ?>
<div class="content-area">
  <article class="article reveal in" style="text-align:center">
    <div class="site-badge" style="font-size:22px">404</div>
    <h1 class="entry-title"><?php echo esc_html(h9_text('這頁走丟了', 'This page wandered off', 'ページが見つかりません')); ?></h1>
    <p><?php echo esc_html(h9_text('連結可能已經搬家，或是打錯字了。', 'The link may have moved, or there is a typo.', 'リンクが移動したか、入力ミスの可能性があります。')); ?></p>
    <?php get_search_form(); ?>
    <p><a class="read-more" href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html(h9_text('回首頁', 'Back home', 'ホームへ戻る')); ?> <span class="arrow">→</span></a></p>
  </article>
</div>
<?php get_sidebar(); get_footer(); ?>
