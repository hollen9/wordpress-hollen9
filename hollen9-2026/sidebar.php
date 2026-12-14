<?php if (is_active_sidebar('sidebar-1')) : ?>
<aside class="sidebar">
  <section class="widget reveal">
    <h2 class="widget-title"><?php echo esc_html(h9_text('搜尋', 'Search', '検索')); ?></h2>
    <?php get_search_form(); ?>
  </section>
  <?php dynamic_sidebar('sidebar-1'); ?>
</aside>
<?php endif; ?>
