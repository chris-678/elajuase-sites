<?php
/** Generic page — elegant prose room. */
get_header();
while (have_posts()) : the_post();
?>
<div class="wrap">
  <div class="page-head">
    <div class="micro"><?php echo esc_html(ej_site_name()); ?></div>
    <h1><?php the_title(); ?></h1>
  </div>
  <div class="prose page-prose"><?php the_content(); ?></div>
</div>
<?php endwhile; get_footer(); ?>
