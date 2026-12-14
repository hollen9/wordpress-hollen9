<article <?php post_class('post-card reveal'); ?>>
  <?php if (has_post_thumbnail()) : ?>
    <a class="post-thumb" href="<?php the_permalink(); ?>"><?php the_post_thumbnail('large'); ?></a>
  <?php endif; ?>
  <div class="entry-meta">
    <span class="date"><?php echo esc_html(get_the_date('Y-m-d')); ?></span>
    <?php foreach (get_the_category() as $cat) : ?>
      <a class="cat-chip" href="<?php echo esc_url(get_category_link($cat)); ?>"><?php echo esc_html($cat->name); ?></a>
    <?php endforeach; ?>
  </div>
  <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
  <p class="entry-excerpt"><?php echo esc_html(h9_excerpt()); ?></p>
  <a class="read-more" href="<?php the_permalink(); ?>"><?php echo esc_html(h9_text('閱讀全文', 'Read more', '続きを読む')); ?> <span class="arrow">→</span></a>
</article>
