<?php get_header(); while (have_posts()) : the_post(); ?>
<div class="wrap">
  <div class="page-head">
    <div class="micro">Journal · <?php echo esc_html(get_the_date('j F Y')); ?></div>
    <h1><?php the_title(); ?></h1>
  </div>
  <div class="prose page-prose"><?php the_content(); ?></div>
  <p style="margin:60px 0 120px"><a class="btn ghost" href="<?php echo esc_url(home_url('/journal/')); ?>">← All journal entries</a></p>
</div>
<?php endwhile; get_footer(); ?>
