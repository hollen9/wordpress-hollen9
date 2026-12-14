<?php get_header(); ?>
<div class="content-area">
  <header class="archive-head reveal in">
    <div class="kicker"><?php echo esc_html(h9_text('搜尋', 'SEARCH', '検索')); ?></div>
    <h1>「<?php echo esc_html(get_search_query()); ?>」</h1>
  </header>
  <?php if (have_posts()) : while (have_posts()) : the_post(); get_template_part('card'); endwhile; ?>
    <nav class="pagination"><?php echo paginate_links(); ?></nav>
  <?php else : ?>
    <article class="post-card"><p><?php echo esc_html(h9_text('找不到符合的文章，換個關鍵字試試。', 'Nothing matched. Try another keyword.', '見つかりませんでした。別のキーワードをお試しください。')); ?></p>
    <?php get_search_form(); ?></article>
  <?php endif; ?>
</div>
<?php get_sidebar(); get_footer(); ?>
