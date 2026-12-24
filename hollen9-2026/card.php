<article <?php post_class('post-card reveal h9-lava-flow'); ?>>
  <?php if (has_post_thumbnail()) : ?>
    <?php $h9_tp = get_post_meta(get_the_ID(), 'h9_thumb_pos', true); $h9_tp = in_array($h9_tp, array('top','bottom'), true) ? 'center '.$h9_tp : 'center'; ?>
    <a class="post-thumb" style="--thumb-pos:<?php echo esc_attr($h9_tp); ?>" href="<?php the_permalink(); ?>"><?php the_post_thumbnail('large'); ?></a>
  <?php endif; ?>
  <div class="entry-meta">
    <span class="date"><?php echo esc_html(get_the_date('Y-m-d')); ?></span><span class="h9-article-views"><svg viewBox="0 0 576 512" width="14" height="14" fill="currentColor" aria-hidden="true" class="h9-va-2"><path d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z"/></svg> <?php echo esc_html(number_format(h9_post_views(get_the_ID()))); ?></span>
    <?php foreach (get_the_category() as $cat) : ?>
      <a class="cat-chip" href="<?php echo esc_url(get_category_link($cat)); ?>"><?php echo esc_html($cat->name); ?></a>
    <?php endforeach; ?>
  </div>
  <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
  <p class="entry-excerpt"><?php echo esc_html(h9_excerpt()); ?></p>
  <a class="read-more" href="<?php the_permalink(); ?>"><?php echo esc_html(h9_text('閱讀全文', 'Read more', '続きを読む')); ?> <span class="arrow">→</span></a>
</article>
