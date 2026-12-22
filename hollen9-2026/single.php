<?php get_header(); ?>
<div class="content-area">
  <?php while (have_posts()) : the_post(); ?>
  <div class="h9-quote-box article reveal in"><?php echo do_shortcode(strpos(get_the_title(),"BanG Dream")!==false||strpos($_SERVER["REQUEST_URI"],"bangdream")!==false?"[h9_quote work=\"BanG Dream\"]":"[h9_quote]"); ?></div>
  <article <?php post_class('article reveal in'); ?>>
    <div class="entry-meta">
      <span class="date"><?php echo esc_html(get_the_date('Y-m-d')); ?></span>
      <?php $h9s=h9_cf_stats(); $h9path=parse_url(get_permalink(),PHP_URL_PATH); if($h9s): ?><span class="h9-article-views"><svg viewBox="0 0 576 512" width="14" height="14" fill="currentColor" aria-hidden="true" style="vertical-align:-2px"><path d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z"/></svg> <?php echo esc_html(number_format(h9_post_views(get_the_ID()))); ?></span><?php endif; ?>
      <?php foreach (get_the_category() as $cat) : ?>
        <a class="cat-chip" href="<?php echo esc_url(get_category_link($cat)); ?>"><?php echo esc_html($cat->name); ?></a>
      <?php endforeach; ?>
    </div>
    <h1 class="entry-title"><?php the_title(); ?></h1>
    <?php if (has_post_thumbnail()) : ?><?php the_post_thumbnail('large'); ?><?php endif; ?>
    <?php if (function_exists('h9_share_buttons_html')) echo h9_share_buttons_html(); ?>
    <?php echo h9_post_reactions_html(); ?><div class="entry-content"><?php the_content(); ?></div>
    <?php echo h9_post_reactions_html(); ?><?php $tags = get_the_tags(); if ($tags) : ?>
      <div class="tag-list">
        <?php foreach ($tags as $tag) : ?>
          <a href="<?php echo esc_url(get_tag_link($tag)); ?>">#<?php echo esc_html($tag->name); ?></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </article>
  <nav class="post-nav">
    <?php $prev = get_previous_post(); $next = get_next_post(); ?>
    <a class="back-list h9-lava-flow" href="<?php echo esc_url(function_exists('pll_home_url') ? pll_home_url() : home_url('/')); ?>"><span class="label"><svg class="back-icon" viewBox="0 0 448 512" width="14" height="16" fill="currentColor" aria-hidden="true"><path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.2 288 416 288c17.7 0 32-14.3 32-32s-14.3-32-32-32l-306.7 0L214.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z"/></svg> <?php echo esc_html(h9_text('回到文章列表', 'Back to list', '記事一覧へ')); ?></span></a>
    <?php if ($prev) : ?><a class="prev h9-lava-flow" href="<?php echo esc_url(get_permalink($prev)); ?>"><span class="label">← <?php echo esc_html(h9_text('上一篇', 'Previous', '前の記事')); ?></span><br><?php echo esc_html(get_the_title($prev)); ?></a><?php else : ?><span></span><?php endif; ?>
    <?php if ($next) : ?><a class="next h9-lava-flow" href="<?php echo esc_url(get_permalink($next)); ?>"><span class="label"><?php echo esc_html(h9_text('下一篇', 'Next', '次の記事')); ?> →</span><br><?php echo esc_html(get_the_title($next)); ?></a><?php endif; ?>
  </nav>
  <?php comments_template(); ?>
  <?php endwhile; ?>
</div>
<?php get_sidebar(); get_footer(); ?>
