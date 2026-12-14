<?php get_header(); ?>
<div class="content-area">
  <header class="archive-head reveal in">
    <div class="kicker"><?php echo esc_html(h9_text('分類／彙整', 'ARCHIVE', 'アーカイブ')); ?></div>
    <h1><?php the_archive_title(); ?></h1>
    <?php the_archive_description('<p>', '</p>'); ?>
  </header>
  <?php if (have_posts()) : while (have_posts()) : the_post(); get_template_part('card'); endwhile; ?>
    <nav class="pagination"><?php echo paginate_links(); ?></nav>
  <?php else : ?>
    <article class="post-card"><p><?php echo esc_html(h9_text('這個分類還沒有文章。', 'No posts here yet.', 'まだ記事がありません。')); ?></p></article>
  <?php endif; ?>
</div>
<?php get_sidebar(); get_footer(); ?>
