<?php
/** Journal / generic archive. */
get_header();
?>
<div class="wrap">
  <div class="page-head">
    <div class="micro"><?php echo esc_html(ej_site_name()); ?> · Journal</div>
    <h1><?php echo is_home() ? 'Journal' : esc_html(get_the_archive_title()); ?></h1>
    <p>Notes on the artists, the work and the wider world of contemporary African art.</p>
  </div>
  <?php if (have_posts()) : ?>
  <div class="journal-list">
    <?php while (have_posts()) : the_post(); ?>
    <article class="journal-item rv">
      <div class="micro"><?php echo esc_html(get_the_date('j F Y')); ?></div>
      <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
      <p><?php echo esc_html(wp_trim_words(wp_strip_all_tags(get_the_excerpt()), 36)); ?></p>
      <a class="view-link" href="<?php the_permalink(); ?>">Read →</a>
    </article>
    <?php endwhile; ?>
  </div>
  <nav class="pagination" aria-label="Journal pages"><?php echo paginate_links(); ?></nav>
  <?php else : ?>
  <div class="empty-state"><h2>Nothing written yet.</h2><p>The journal opens soon. Meanwhile, the walls are full.</p><p><a class="btn" href="<?php echo esc_url(home_url('/art-gallery/')); ?>">Browse the works</a></p></div>
  <?php endif; ?>
</div>
<?php get_footer(); ?>
