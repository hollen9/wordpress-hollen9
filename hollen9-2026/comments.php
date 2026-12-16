<?php if (!comments_open() && !have_comments()) return; ?>
<section class="comments" id="comments">
<div class="h9-comment-scene" aria-hidden="true"></div>
  <?php if (have_comments()) : ?>
    <h2><?php echo esc_html(h9_text('留言', 'Comments', 'コメント')); ?> (<?php echo get_comments_number(); ?>)</h2><div class="h9-comment-scene" aria-hidden="true"></div><a class="h9-submit" href="#respond" style="display:inline-block;text-decoration:none;margin-bottom:12px"><?php echo esc_html(h9_text('寫留言','Write a comment','コメントを書く')); ?></a>
    <ol class="comment-list"><?php wp_list_comments(array('style'=>'ol','avatar_size'=>48,'callback'=>'h9_comment_callback')); ?></ol>
    <?php the_comments_pagination(); ?>
  <?php endif; ?>
  <?php
  $h9_u = wp_get_current_user();
  comment_form(array(
    'logged_in_as' => $h9_u->ID ? '<p class="h9-logged">' . get_avatar($h9_u, 40, '', '', array('class'=>'h9-c-avatar')) . '<span>' . esc_html($h9_u->display_name) . '</span><a href="' . esc_url(admin_url('profile.php')) . '">✎ ' . esc_html(h9_text('個人資料','Profile','プロフィール')) . '</a><a href="' . esc_url(wp_logout_url(get_permalink())) . '">⏻ ' . esc_html(h9_text('登出','Log out','ログアウト')) . '</a></p>' : '',
    'label_submit' => h9_text('送出','Post','書き込む'),
    'class_submit' => 'h9-submit',
  ));
  ?>
</section>
