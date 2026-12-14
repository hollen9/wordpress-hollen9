<?php get_header(); ?>
<div class="content-area">
  <?php while (have_posts()) : the_post(); ?>
  <div class="h9-quote-box article reveal in"><?php echo do_shortcode(strpos(get_the_title(),"BanG Dream")!==false||strpos($_SERVER["REQUEST_URI"],"bangdream")!==false?"[h9_quote work=\"BanG Dream\"]":"[h9_quote]"); ?></div>
  <article <?php post_class('article reveal in'); ?>>
    <h1 class="entry-title"><?php the_title(); ?></h1>
    <div class="entry-content"><?php the_content(); ?></div>
  </article>
  <?php comments_template(); ?>
  <?php endwhile; ?>
</div>
<?php get_sidebar(); get_footer(); ?>
