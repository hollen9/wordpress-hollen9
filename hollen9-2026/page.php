<?php get_header(); ?>
<div class="content-area">
  <?php while (have_posts()) : the_post(); ?>
  <div class="h9-quote-box article reveal in"><?php echo do_shortcode(strpos(get_the_title(),"BanG Dream")!==false||strpos($_SERVER["REQUEST_URI"],"bangdream")!==false?"[h9_quote work=\"BanG Dream\"]":"[h9_quote]"); ?></div>
  <article <?php post_class('article reveal in'); ?>>
    <h1 class="entry-title"><?php the_title(); ?></h1>
    <?php $h9s=h9_cf_stats(); $h9path=parse_url(get_permalink(),PHP_URL_PATH); if($h9s): ?><div class="entry-meta"><span class="h9-article-views"><svg viewBox="0 0 576 512" width="14" height="14" fill="currentColor" aria-hidden="true" style="vertical-align:-2px"><path d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z"/></svg> <?php echo esc_html(number_format(h9_post_views(get_the_ID()))); ?></span></div><?php endif; ?>
    <?php if (function_exists('h9_share_buttons_html')) echo h9_share_buttons_html(); ?>
    <div class="entry-content"><?php the_content(); ?></div>
  </article>
  <?php comments_template(); ?>
  <?php endwhile; ?>
</div>
<?php get_sidebar(); get_footer(); ?>
