<?php
/** Single artist page. */
get_header();
$term = get_queried_object();
$short = get_term_meta($term->term_id, 'ej_bio_short', true);
$statement = get_term_meta($term->term_id, 'ej_statement', true);
$facts = array_filter(array_map('trim', explode("\n", (string) get_term_meta($term->term_id, 'ej_facts', true))));
$bio = term_description($term->term_id, 'artist');
$q = new WP_Query(['post_type' => 'product', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC',
    'tax_query' => [['taxonomy' => 'artist', 'field' => 'term_id', 'terms' => $term->term_id]]]);
?>
<div class="wrap">
  <div class="artist-head">
    <div class="artist-head-visual"><?php echo ej_artist_visual($term, 'ej-800'); ?></div>
    <div>
      <div class="micro">Artist · <?php echo esc_html(ej_site_name()); ?></div>
      <h1><?php echo esc_html($term->name); ?></h1>
      <?php if ($short) : ?><p class="lede"><?php echo esc_html($short); ?></p><?php endif; ?>
      <div class="hero-stats">
        <div><b><?php echo esc_html($q->found_posts); ?></b><span>Works here</span></div>
        <div><b><?php echo esc_html(count(array_filter($q->posts, fn($p) => ej_meta($p->ID, '_ej_availability', 'available') === 'available'))); ?></b><span>Available</span></div>
      </div>
      <?php if ($statement) : ?><blockquote class="pull-quote">“<?php echo esc_html($statement); ?>”</blockquote><?php endif; ?>
    </div>
  </div>

  <?php if ($bio || $facts) : ?>
  <div class="artist-body">
    <?php if ($bio) : ?><div class="prose"><?php echo wp_kses_post($bio); ?></div><?php endif; ?>
    <?php if ($facts) : ?>
    <aside class="facts"><h3>Selected facts</h3><ul>
      <?php foreach ($facts as $f) : ?><li><?php echo esc_html($f); ?></li><?php endforeach; ?>
    </ul></aside>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <div class="sec-head" style="margin-top:80px">
    <div><div class="micro">Catalogue</div><h2>Works by <?php echo esc_html($term->name); ?></h2></div>
    <p>Every work carries its full wall label — medium, dimensions in cm and inches, availability. Inquire direct from the gallery.</p>
  </div>
  <?php if ($q->have_posts()) : ?>
  <div class="grid">
    <?php while ($q->have_posts()) : $q->the_post(); ?><?php echo ej_work_card(get_the_ID()); ?><?php endwhile; wp_reset_postdata(); ?>
  </div>
  <?php endif; ?>

  <div class="roster-nav">
    <h3>More from the roster</h3>
    <div class="roster-links">
      <?php foreach (ej_roster() as $t) : if ($t->term_id === $term->term_id) continue; ?>
      <a href="<?php echo esc_url(get_term_link($t)); ?>"><?php echo esc_html($t->name); ?> →</a>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php get_footer(); ?>
