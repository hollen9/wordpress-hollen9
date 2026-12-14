<?php get_header(); ?>
<div class="content-area">
  <?php if (have_posts()) : while (have_posts()) : the_post(); get_template_part('card'); endwhile; ?>
    <nav class="pagination"><?php echo paginate_links(); ?></nav>
  <?php else : ?>
    <article class="post-card"><h2 class="entry-title"><?php echo esc_html(h9_text('找不到文章', 'No posts found', '記事が見つかりません')); ?></h2></article>
  <?php endif; ?>
</div>
<?php get_sidebar(); get_footer(); ?>
