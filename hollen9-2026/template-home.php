<?php
/*
 * Template Name: Hollen9 Home Template
 */
get_header();
$page_size = isset($_GET['page_size']) ? max(1, intval($_GET['page_size'])) : 10;
$paged = get_query_var('paged') ? get_query_var('paged') : (get_query_var('page') ? get_query_var('page') : 1);
?>
<div class="content-area">
  <?php while (have_posts()) : the_post(); ?>
    <?php if (trim(get_the_content())) : ?>
      <article class="post-card reveal"><div class="entry-content"><?php the_content(); ?></div></article>
    <?php endif; ?>
  <?php endwhile; ?>
  <?php
  $loop = new WP_Query(array(
      'post_type' => 'post', 'posts_per_page' => $page_size, 'paged' => $paged,
      'post_status' => 'publish', 'orderby' => 'date', 'order' => 'DESC',
  ));
  if ($loop->have_posts()) :
      while ($loop->have_posts()) : $loop->the_post(); get_template_part('card'); endwhile;
  endif;
  ?>
  <nav class="pagination">
    <?php echo paginate_links(array('total' => $loop->max_num_pages, 'current' => $paged,
        'prev_text' => '← ' . h9_text('上一頁', 'Prev', '前へ'),
        'next_text' => h9_text('下一頁', 'Next', '次へ') . ' →')); ?>
    <span class="page-size"><?php echo esc_html(h9_text('每頁', 'Per page', '表示件数')); ?>
      <select>
        <?php foreach (array(5, 10, 20, 50) as $n) : ?>
          <option value="<?php echo $n; ?>" <?php selected($page_size, $n); ?>><?php echo $n; ?></option>
        <?php endforeach; ?>
      </select>
    </span>
  </nav>
  <?php wp_reset_postdata(); ?>
</div>
<?php get_sidebar(); get_footer(); ?>
