<?php
/** Artwork page — wall label, magnification lightbox, lights-down, inquiry / prints buy box. */
get_header();
while (have_posts()) : the_post();
$id = get_the_ID();
$artist = ej_artist($id);
$artist_term = ej_artist_term($id);
$year = ej_meta($id, '_ej_year');
$medium = ej_meta($id, '_ej_medium');
$dims = ej_dimensions($id);
$edition = ej_meta($id, '_ej_edition', 'Unique original');
$framing = ej_meta($id, '_ej_framing');
$location = ej_meta($id, '_ej_location');
$lane = ej_meta($id, '_ej_lane', 'original');
$avail = ej_meta($id, '_ej_availability', 'available');
$story = ej_meta($id, '_ej_story');
if (!$story) { $c = wp_strip_all_tags(get_the_content()); if (strlen($c) > 80) $story = $c; }
$h_cm = (float) ej_meta($id, '_ej_height_cm', 0);
$gallery_ids = [];
$main_id = get_post_thumbnail_id($id);
if ($main_id) $gallery_ids[] = $main_id;
$gal = get_post_meta($id, '_product_image_gallery', true);
if ($gal) foreach (array_filter(explode(',', $gal)) as $g) $gallery_ids[] = (int) $g;
$gallery_ids = array_values(array_unique($gallery_ids));
$views = [];
foreach ($gallery_ids as $i => $aid) {
    $full = wp_get_attachment_image_src($aid, 'full');
    $stage = wp_get_attachment_image_src($aid, 'ej-1600');
    $thumb = wp_get_attachment_image_src($aid, 'ej-400');
    $alt = get_post_meta($aid, '_wp_attachment_image_alt', true) ?: (get_the_title() . ' by ' . $artist);
    $att_title = get_the_title($aid);
    $vlabel = $i === 0 ? 'Full view' : 'Detail ' . $i;
    if ($i > 0 && strpos($att_title, '—') !== false) $vlabel = trim(substr($att_title, strpos($att_title, '—') + 3));
    $views[] = ['full' => $full[0] ?? '', 'stage' => $stage[0] ?? ($full[0] ?? ''), 'thumb' => $thumb[0] ?? '', 'alt' => $alt, 'label' => $vlabel];
}
?>
<div class="wrap">
  <div class="artwork">
    <figure class="stage">
      <div class="mat" id="stageMat" role="button" tabindex="0" aria-label="Magnify <?php echo esc_attr(get_the_title()); ?>">
        <?php echo ej_img($id, 'ej-1600', ['loading' => 'eager', 'fetchpriority' => 'high', 'id' => 'stageImg', 'sizes' => '(max-width: 950px) 92vw, 58vw']); ?>
      </div>
      <figcaption class="stage-cap label"><span><span class="artist"><?php echo esc_html($artist); ?></span> · <span class="title"><?php echo esc_html(get_the_title()); ?><?php echo $year ? ', ' . esc_html($year) : ''; ?></span></span><span><?php echo esc_html(trim($medium . ($dims ? ' · ' . $dims : ''))); ?></span></figcaption>
      <div class="stage-tools">
        <button type="button" id="magnifyBtn">Magnify</button>
        <span>Detail · Edge · Signature</span>
        <span id="viewCount">1 / <?php echo esc_html(max(1, count($views))); ?></span>
      </div>
      <?php if (count($views) > 1) : ?>
      <div class="thumbs" role="tablist" aria-label="Artwork views">
        <?php foreach ($views as $i => $v) : ?>
        <button type="button" class="<?php echo $i === 0 ? 'on' : ''; ?>" data-view="<?php echo esc_attr($i); ?>" aria-label="<?php echo esc_attr($v['label']); ?>"><img src="<?php echo esc_url($v['thumb']); ?>" alt="" loading="lazy"></button>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </figure>

    <div class="panel">
      <div class="crumb"><a href="<?php echo esc_url(home_url('/art-gallery/')); ?>">Works</a> / <?php if ($artist_term) : ?><a href="<?php echo esc_url(get_term_link($artist_term)); ?>"><?php echo esc_html($artist); ?></a><?php else : ?><?php echo esc_html($artist); ?><?php endif; ?></div>
      <h1><?php the_title(); ?></h1>
      <div class="byline"><?php echo esc_html($artist); ?><?php echo $year ? ', ' . esc_html($year) : ''; ?></div>

      <dl class="spec">
        <?php if ($medium) : ?><div><dt>Medium</dt><dd><?php echo esc_html($medium); ?></dd></div><?php endif; ?>
        <?php if ($dims) : ?><div><dt>Dimensions</dt><dd><?php echo esc_html($dims); ?></dd></div><?php endif; ?>
        <div><dt>Edition</dt><dd><?php echo esc_html($edition); ?></dd></div>
        <?php if ($framing) : ?><div><dt>Framing</dt><dd><?php echo esc_html($framing); ?></dd></div><?php endif; ?>
        <?php if ($location) : ?><div><dt>Location</dt><dd><?php echo esc_html($location); ?></dd></div><?php endif; ?>
        <div><dt>Lane</dt><dd><?php echo $lane === 'print' ? 'Print / edition — priced, buy online' : 'Original — inquire'; ?></dd></div>
      </dl>

      <div class="price-line"><span class="p"><?php echo wp_kses_post(ej_price_display($id)); ?></span><span class="n">Replies within 2 working days</span><?php echo ej_avail_badge($id); ?></div>

      <?php if ($lane === 'print' && $avail === 'available' && ej_meta($id, '_ej_price_mode', 'request') === 'posted') : ?>
      <div class="buy-box">
        <?php woocommerce_template_single_add_to_cart(); ?>
        <p class="buy-note">Secure checkout · Insured, tracked shipping · 7-day inspection on delivery</p>
      </div>
      <?php else : ?>
      <div style="display:flex;gap:12px;flex-wrap:wrap">
        <a class="btn solid" href="#inquire">Inquire about this work</a>
        <button type="button" class="btn ghost" id="lightsToggle2" aria-pressed="false">Lights down</button>
      </div>
      <?php endif; ?>

      <ul class="trust">
        <li>Signed certificate of authenticity included</li>
        <li>Insured, tracked worldwide shipping — cost quoted before payment</li>
        <li>7-day inspection period on delivery</li>
        <li>Direct from the gallery — no middlemen</li>
      </ul>

      <?php if ($h_cm) : ?>
      <div class="scale-cue">
        <div class="micro grey">Scale</div>
        <p style="margin-top:8px">At <?php echo esc_html(rtrim(rtrim(number_format($h_cm, 1), '0'), '.')); ?> cm tall, <i><?php echo esc_html(get_the_title()); ?></i> <?php echo $h_cm >= 100 ? 'hangs at roughly chest height on a standard wall — a presence that meets your eye' : 'sits comfortably above a console or desk — an intimate work for close looking'; ?>. Magnify the image to read the paint handling up close.</p>
      </div>
      <?php endif; ?>

      <?php if ($story) : ?>
      <div class="story"><h3>About this work</h3><?php echo wpautop(esc_html($story)); ?></div>
      <?php endif; ?>

      <?php if ($artist_term) : ?>
      <div class="artist-mini">
        <?php echo ej_artist_visual($artist_term); ?>
        <div>
          <h3><?php echo esc_html($artist_term->name); ?></h3>
          <p><?php echo esc_html(get_term_meta($artist_term->term_id, 'ej_bio_short', true)); ?></p>
          <a class="view-link" href="<?php echo esc_url(get_term_link($artist_term)); ?>">All works by <?php echo esc_html($artist_term->name); ?> →</a>
        </div>
      </div>
      <?php endif; ?>

      <div class="inquiry" id="inquire">
        <h3>Inquire about this work</h3>
        <p class="sub">Tell us where it would hang and any questions on price, framing or shipping. We reply within 2 working days.</p>
        <?php ej_inquiry_form('artwork', $id); ?>
      </div>
    </div>
  </div>

  <?php
  $rel_args = ['post_type' => 'product', 'posts_per_page' => 3, 'post__not_in' => [$id], 'orderby' => 'rand'];
  if ($artist_term) $rel_args['tax_query'] = [['taxonomy' => 'artist', 'field' => 'term_id', 'terms' => $artist_term->term_id]];
  $rel = new WP_Query($rel_args);
  if ($rel->have_posts()) : ?>
  <div class="related">
    <div class="sec-head rv"><div><div class="micro">Continue looking</div><h2>More from this wall</h2></div></div>
    <div class="grid">
      <?php while ($rel->have_posts()) : $rel->the_post(); ?><?php echo ej_work_card(get_the_ID()); ?><?php endwhile; wp_reset_postdata(); ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<div class="lb" id="lightbox" role="dialog" aria-modal="true" aria-label="Artwork magnification">
  <div class="lb-top">
    <span class="lb-title"><?php echo esc_html(get_the_title()); ?> — <?php echo esc_html($artist); ?></span>
    <button type="button" id="lbClose">Close ✕</button>
  </div>
  <div class="lb-stage" id="lbStage"><img class="lb-img" id="lbImg" src="" alt=""></div>
  <div class="lb-bottom">
    <span class="lb-label"><b><?php echo esc_html($artist); ?></b> · <i><?php echo esc_html(get_the_title()); ?><?php echo $year ? ', ' . esc_html($year) : ''; ?></i><?php echo $dims ? ' · ' . esc_html($dims) : ''; ?></span>
    <span class="lb-hint">Click image to zoom · drag to pan · ← → views</span>
    <span class="lb-nav">
      <button type="button" id="lbPrev">← Prev</button>
      <button type="button" id="lbZoom">Zoom</button>
      <button type="button" id="lbNext">Next →</button>
    </span>
  </div>
</div>
<script>window.EJ_VIEWS = <?php echo wp_json_encode($views); ?>;</script>
<?php endwhile; get_footer(); ?>
