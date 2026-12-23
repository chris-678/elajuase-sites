<?php get_header(); ?>
<div class="wrap">
  <div class="page-head">
    <div class="micro"><?php echo esc_html(ej_site_name()); ?> · Search</div>
    <h1>Search the gallery</h1>
    <?php get_search_form(); ?>
  </div>
  <?php if (have_posts()) : ?>
  <p class="works-count" role="status"><?php echo esc_html($GLOBALS['wp_query']->found_posts); ?> results for “<?php echo esc_html(get_search_query()); ?>”</p>
  <div class="grid">
    <?php while (have_posts()) : the_post(); ?>
      <?php if (get_post_type() === 'product') : ?>
        <?php echo ej_work_card(get_the_ID()); ?>
      <?php else : ?>
      <article class="work rv search-result">
        <div class="micro"><?php echo esc_html(get_post_type_object(get_post_type())->labels->singular_name ?? 'Page'); ?></div>
        <h3 class="search-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <p><?php echo esc_html(wp_trim_words(wp_strip_all_tags(get_the_excerpt()), 28)); ?></p>
        <a class="view" href="<?php the_permalink(); ?>">Open →</a>
      </article>
      <?php endif; ?>
    <?php endwhile; ?>
  </div>
  <nav class="pagination" aria-label="Search pages"><?php echo paginate_links(); ?></nav>
  <?php else : ?>
  <div class="empty-state">
    <h2>Nothing under that name.</h2>
    <p>Try an artist — Makinde, Ogbeta, Obasi<?php echo ej_is_strip() ? ', Ghariokwu, Oyelami' : ''; ?> — or a title like <i>Lady</i> or <i>The Gaze</i>.</p>
    <p><a class="btn" href="<?php echo esc_url(home_url('/art-gallery/')); ?>">Browse all works</a></p>
  </div>
  <?php endif; ?>
</div>
<?php get_footer(); ?>
