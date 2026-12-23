<?php
/** Template Name: Artists Index */
get_header();
$roster = ej_roster();
?>
<div class="wrap">
  <div class="page-head">
    <div class="micro"><?php echo esc_html(ej_site_name()); ?> · Roster</div>
    <h1>Artists</h1>
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?><?php if (get_the_content()) : ?><div class="prose" style="max-width:62ch"><?php the_content(); ?></div><?php endif; ?><?php endwhile; endif; ?>
  </div>
  <div class="artist-index">
    <?php foreach ($roster as $term) : ?>
    <a class="artist-row rv" href="<?php echo esc_url(get_term_link($term)); ?>">
      <?php echo ej_artist_visual($term); ?>
      <div class="artist-row-copy">
        <h2><?php echo esc_html($term->name); ?></h2>
        <p><?php echo esc_html(get_term_meta($term->term_id, 'ej_bio_short', true)); ?></p>
      </div>
      <div class="artist-row-meta"><span><?php echo esc_html($term->count); ?> works</span><span class="view">View artist →</span></div>
    </a>
    <?php endforeach; ?>
  </div>
</div>
<?php get_footer(); ?>
