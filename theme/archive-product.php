<?php
/** Works archive — filter by artist, medium, availability. Grid/list toggle. */
get_header();
$strip = ej_is_strip();
$f_artist = isset($_GET['ej_artist']) ? sanitize_text_field(wp_unslash($_GET['ej_artist'])) : '';
$f_medium = isset($_GET['ej_medium']) ? sanitize_text_field(wp_unslash($_GET['ej_medium'])) : '';
$f_avail  = isset($_GET['ej_avail']) ? sanitize_text_field(wp_unslash($_GET['ej_avail'])) : '';
$f_lane   = isset($_GET['ej_lane']) ? sanitize_text_field(wp_unslash($_GET['ej_lane'])) : 'original';
$paged = max(1, (int) get_query_var('paged'));
$meta_query = [['key' => '_ej_lane', 'value' => $f_lane === 'print' ? 'print' : 'original', 'compare' => '=']];
if ($f_medium) $meta_query[] = ['key' => '_ej_medium', 'value' => $f_medium, 'compare' => '='];
if ($f_avail) $meta_query[] = ['key' => '_ej_availability', 'value' => $f_avail, 'compare' => '='];
$args = [
    'post_type' => 'product', 'posts_per_page' => 24, 'paged' => $paged,
    'orderby' => 'title', 'order' => 'ASC', 'meta_query' => $meta_query,
];
if ($f_artist) $args['tax_query'] = [['taxonomy' => 'artist', 'field' => 'slug', 'terms' => $f_artist]];
$q = new WP_Query($args);
// Medium options from the catalogue itself.
global $wpdb;
$mediums = $wpdb->get_col("SELECT DISTINCT meta_value FROM {$wpdb->postmeta} WHERE meta_key='_ej_medium' AND meta_value<>'' ORDER BY meta_value");
$roster = ej_roster();
$base = home_url('/art-gallery/');
?>
<div class="wrap">
  <div class="page-head">
    <div class="micro"><?php echo esc_html(ej_site_name()); ?> · <?php echo $f_lane === 'print' ? 'Prints & editions' : 'Originals'; ?></div>
    <h1><?php echo $f_lane === 'print' ? 'Prints & editions' : 'Works'; ?></h1>
    <p><?php echo $strip
        ? 'Originals by seven West African painters — matted, labelled, and available by inquiry direct from the gallery. Filter by artist, medium or availability.'
        : 'Originals by Adubi Makinde, John Ogbeta and Kingsley Obasi — matted, labelled, and available by inquiry direct from the studio. Filter by artist, medium or availability.'; ?></p>
  </div>

  <form class="filters" method="get" action="<?php echo esc_url($base); ?>" id="worksFilters">
    <div class="filter-field">
      <label for="f-artist">Artist</label>
      <select id="f-artist" name="ej_artist">
        <option value="">All artists</option>
        <?php foreach ($roster as $t) : ?><option value="<?php echo esc_attr($t->slug); ?>"<?php selected($f_artist, $t->slug); ?>><?php echo esc_html($t->name); ?> (<?php echo esc_html($t->count); ?>)</option><?php endforeach; ?>
      </select>
    </div>
    <div class="filter-field">
      <label for="f-medium">Medium</label>
      <select id="f-medium" name="ej_medium">
        <option value="">All media</option>
        <?php foreach ($mediums as $m) : ?><option value="<?php echo esc_attr($m); ?>"<?php selected($f_medium, $m); ?>><?php echo esc_html($m); ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="filter-field">
      <label for="f-avail">Availability</label>
      <select id="f-avail" name="ej_avail">
        <option value="">Any</option>
        <option value="available"<?php selected($f_avail, 'available'); ?>>Available</option>
        <option value="reserved"<?php selected($f_avail, 'reserved'); ?>>Reserved</option>
        <option value="sold"<?php selected($f_avail, 'sold'); ?>>Sold</option>
      </select>
    </div>
    <input type="hidden" name="ej_lane" value="<?php echo esc_attr($f_lane); ?>">
    <button type="submit" class="btn solid filter-btn">Filter</button>
    <?php if ($f_artist || $f_medium || $f_avail) : ?><a class="btn ghost filter-btn" href="<?php echo esc_url($base); ?>">Clear</a><?php endif; ?>
    <div class="view-toggle" role="group" aria-label="Layout">
      <button type="button" id="viewGrid" class="on" aria-pressed="true">Grid</button>
      <button type="button" id="viewList" aria-pressed="false">List</button>
    </div>
  </form>

  <p class="works-count" role="status"><?php echo esc_html($q->found_posts); ?> <?php echo $q->found_posts === 1 ? 'work' : 'works'; ?><?php echo $f_artist ? ' by ' . esc_html(get_term_by('slug', $f_artist, 'artist')->name ?? '') : ''; ?></p>

  <?php if ($q->have_posts()) : ?>
  <div class="grid" id="worksGrid">
    <?php while ($q->have_posts()) : $q->the_post(); ?><?php echo ej_work_card(get_the_ID()); ?><?php endwhile; wp_reset_postdata(); ?>
  </div>
  <?php
  $links = paginate_links(['base' => $base . '%_%', 'format' => 'page/%#%/', 'current' => $paged, 'total' => $q->max_num_pages, 'add_args' => array_filter(['ej_artist' => $f_artist, 'ej_medium' => $f_medium, 'ej_avail' => $f_avail, 'ej_lane' => $f_lane !== 'original' ? $f_lane : ''])]);
  if ($links) echo '<nav class="pagination" aria-label="Works pages">' . $links . '</nav>';
  ?>
  <?php else : ?>
  <div class="empty-state">
    <h2>Nothing on this wall — yet.</h2>
    <p>No works match those filters. Try widening the medium or availability, or browse the full hang.</p>
    <p><a class="btn" href="<?php echo esc_url($base); ?>">See all works</a></p>
  </div>
  <?php endif; ?>
</div>
<?php get_footer(); ?>
