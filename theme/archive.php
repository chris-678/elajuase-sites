<?php get_header(); ?>
<div class="wrap">
  <div class="page-head">
    <div class="micro"><?php echo esc_html(ej_site_name()); ?></div>
    <h1><?php echo esc_html(get_the_archive_title()); ?></h1>
  </div>
  <?php if (have_posts()) : ?>
  <div class="grid">
    <?php while (have_posts()) : the_post(); ?>
      <?php if (get_post_type() === 'product') : ?><?php echo ej_work_card(get_the_ID()); ?>
      <?php else : ?>
      <article class="work rv search-result"><h3 class="search-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html(wp_trim_words(wp_strip_all_tags(get_the_excerpt()), 28)); ?></p><a class="view" href="<?php the_permalink(); ?>">Open →</a></article>
      <?php endif; ?>
    <?php endwhile; ?>
  </div>
  <?php else : ?>
  <div class="empty-state"><h2>Nothing here yet.</h2><p><a class="btn" href="<?php echo esc_url(home_url('/art-gallery/')); ?>">Browse the works</a></p></div>
  <?php endif; ?>
</div>
<?php get_footer(); ?>
