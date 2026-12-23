<?php
/** Homepage — one system, two expressions. */
get_header();
$strip = ej_is_strip();
$featured = ej_featured_works(3);
$room_works = ej_viewing_works(3);
$room_end = ej_viewing_room_end();
$total_works = wp_count_posts('product')->publish ?? 0;
$roster = ej_roster();
$room_img = (int) get_option('ej_room_image_id', 0);
$hero_product = null;
$hero_slug = get_option('ej_hero_slug', $strip ? 'fela' : 'focus');
$hero_product = get_page_by_path($hero_slug, OBJECT, 'product');
if (!$hero_product && $featured) $hero_product = $featured[0];
$hero_img_id = (int) get_option('ej_hero_image_id', 0);
$blurbs = [
    'adunni-in-regal-pose' => 'A seated portrait in pink and gold — fan in hand, gaze level with yours. Makinde\'s red-lidded eyes turn a domestic interior into a throne room.',
    'focus' => 'Ultramarine and crimson, bound by gold spirals. Magnify it on the artwork page to read the paint handling at full resolution.',
    'lady' => 'Obasi paints women the way cathedrals paint light — frontal, solemn, unforgettable. A quiet picture with a long memory.',
    'fela' => 'Lemi Ghariokwu\'s pop-art profile of Fela Kuti, built from the titles of the songs themselves — the King of Album Covers at full voltage.',
    'dialogue' => 'A woman and a white horse in a blue-green pointillist garden — Ifesieh\'s 2019 acrylic, catalogued here under its recovered title.',
    'motivation-series-i' => 'Rope and textile relief on a saturated ground — one of Olajumoke\'s six Motivation works, built from paint, discarded egg crate, rope and rubber.',
];
?>
<?php if ($strip) : ?>
<div class="hero-strip">
  <div class="hero-strip-copy">
    <div class="micro">Strip of Gaza · St. Catharines — Lagos</div>
    <h1>Seven painters.<br>One long <i>table.</i></h1>
    <p class="lede">A rich diversity of contemporary art from West Africa — presented to collectors, enthusiasts and institutions worldwide, from Art Basel's Focus to Art Vancouver.</p>
    <div class="hero-ctas">
      <a class="btn solid" href="<?php echo esc_url(home_url('/art-gallery/')); ?>">Enter the gallery</a>
      <a class="btn ghost" href="<?php echo esc_url(home_url('/exhibitions/')); ?>">Exhibitions &amp; fairs</a>
    </div>
    <div class="hero-stats">
      <div><b><?php echo esc_html($total_works); ?></b><span>Originals</span></div>
      <div><b>7</b><span>Artists</span></div>
      <div><b>2011</b><span>Basel debut</span></div>
    </div>
  </div>
  <figure class="hero-fig wide">
    <?php if ($hero_img_id) : ?>
    <div class="mat"><?php echo ej_picture($hero_img_id, 'ej-1600', ['alt' => 'Adubi Makinde group painting — figures gathered around a long table', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 900px) 92vw, 58vw']); ?></div>
    <figcaption class="mat-cap label"><span><span class="artist">Adubi Makinde</span> · <span class="title">The long table</span></span><span>Gallery hero work</span></figcaption>
    <?php elseif ($hero_product) : ?>
    <a href="<?php echo esc_url(get_permalink($hero_product)); ?>"><div class="mat"><?php echo ej_img($hero_product->ID, 'ej-1600', ['loading' => 'eager', 'fetchpriority' => 'high']); ?></div></a>
    <figcaption class="mat-cap label"><span><span class="artist"><?php echo esc_html(ej_artist($hero_product->ID)); ?></span> · <span class="title"><?php echo esc_html(get_the_title($hero_product)); ?></span></span></figcaption>
    <?php endif; ?>
  </figure>
</div>
<?php else : ?>
<div class="hero">
  <div>
    <div class="micro">Elajuase Gallery · St. Catharines — Lagos</div>
    <h1>Paintings that<br>look back <i>at you.</i></h1>
    <p class="lede">Contemporary Nigerian art on luminous walls — matted, labelled and lit like the museum pieces they are. Originals by Adubi Makinde, John Ogbeta and Kingsley Obasi, direct from the studio.</p>
    <div class="hero-ctas">
      <a class="btn solid" href="<?php echo esc_url(home_url('/art-gallery/')); ?>">Enter the gallery</a>
      <a class="btn ghost" href="<?php echo esc_url(home_url('/about-us/')); ?>">The studio</a>
    </div>
    <div class="hero-stats">
      <div><b><?php echo esc_html($total_works); ?></b><span>Originals</span></div>
      <div><b>3</b><span>Artists</span></div>
      <div><b>2</b><span>Galleries</span></div>
    </div>
  </div>
  <?php if ($hero_product) : ?>
  <figure class="hero-fig">
    <span class="tag">Now showing</span>
    <a href="<?php echo esc_url(get_permalink($hero_product)); ?>"><div class="mat"><?php echo ej_img($hero_product->ID, 'ej-1600', ['loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 900px) 92vw, 48vw']); ?></div></a>
    <figcaption class="mat-cap label"><span><span class="artist"><?php echo esc_html(ej_artist($hero_product->ID)); ?></span> · <span class="title"><?php echo esc_html(get_the_title($hero_product)); ?><?php echo ej_meta($hero_product->ID, '_ej_year') ? ', ' . esc_html(ej_meta($hero_product->ID, '_ej_year')) : ''; ?></span></span><span><?php echo esc_html(ej_meta($hero_product->ID, '_ej_medium', '')); ?></span></figcaption>
  </figure>
  <?php endif; ?>
</div>
<?php endif; ?>

<section><div class="wrap">
  <div class="sec-head rv">
    <div><span class="sec-num">01 —</span> <div class="micro" style="display:inline">Featured works</div><h2>On the wall<br>this season</h2></div>
    <p>Each painting is presented matted and labelled, the way it would hang in the studio — medium, dimensions, availability, nothing hidden.</p>
  </div>
  <?php foreach ($featured as $i => $p) : ?>
  <div class="feature<?php echo $i === 1 ? ' flip' : ''; ?> rv">
    <div class="f-art"><a href="<?php echo esc_url(get_permalink($p)); ?>"><div class="mat"><?php echo ej_img($p->ID, 'ej-1600', ['sizes' => '(max-width: 900px) 92vw, 55vw']); ?></div></a></div>
    <div class="f-copy">
      <div class="micro"><?php echo esc_html(ej_artist($p->ID)); ?></div>
      <h3><?php echo esc_html(get_the_title($p)); ?></h3>
      <p><?php echo esc_html($blurbs[$p->post_name] ?? wp_trim_words(wp_strip_all_tags(ej_meta($p->ID, '_ej_story')), 34)); ?></p>
      <div class="label"><?php echo ej_label_html($p->ID); ?></div>
      <a class="btn" href="<?php echo esc_url(get_permalink($p)); ?>">View the work</a>
    </div>
  </div>
  <?php endforeach; ?>
</div></section>

<section id="artists" style="padding-top:0"><div class="wrap">
  <div class="sec-head rv">
    <div><span class="sec-num">02 —</span> <div class="micro" style="display:inline">The artists</div><h2><?php echo $strip ? 'Seven hands,<br>one table' : 'Three hands,<br>one wall'; ?></h2></div>
    <p><?php echo $strip ? 'From a first-generation Osogbo modernist to the King of Album Covers — a roster that carries a century of West African painting.' : 'A small roster, represented deeply — full catalogues, studio notes and available works for each artist.'; ?></p>
  </div>
  <div class="artists <?php echo $strip ? 'seven' : ''; ?> rv">
    <?php foreach ($roster as $term) : ?>
    <a class="artist-card" href="<?php echo esc_url(get_term_link($term)); ?>">
      <?php echo ej_artist_visual($term); ?>
      <h3><?php echo esc_html($term->name); ?></h3>
      <p><?php echo esc_html(get_term_meta($term->term_id, 'ej_bio_short', true)); ?></p>
      <div class="count"><?php echo esc_html($term->count); ?> works →</div>
    </a>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="room"><div class="wrap">
  <div class="room-grid">
    <div class="rv"><?php if ($room_img) : ?><div class="mat"><?php echo ej_picture($room_img, 'ej-1600', ['alt' => 'Works installed at an art fair', 'sizes' => '(max-width: 900px) 92vw, 50vw']); ?></div><?php elseif ($room_works) : ?><div class="mat"><?php echo ej_img($room_works[0]->ID, 'ej-1600'); ?></div><?php endif; ?></div>
    <div class="rv">
      <div class="micro">Online viewing room · Gallery Noir</div>
      <h2>Ten days. One room.<br>Every price on the wall.</h2>
      <p>Each season we open a time-boxed viewing room: a small hang of works under gallery spotlights, a short essay per painting, and direct inquiry to the studio.</p>
      <div class="countdown" data-room-end="<?php echo esc_attr($room_end); ?>">
        <div><b data-cd="d">–</b><span>Days</span></div>
        <div><b data-cd="h">–</b><span>Hours</span></div>
        <div><b><?php echo esc_html(count(ej_viewing_works(6))); ?></b><span>Works</span></div>
      </div>
      <a class="btn solid" href="<?php echo esc_url(home_url('/viewing-room/')); ?>">Enter the viewing room</a>
    </div>
  </div>
  <div class="room-works rv">
    <?php foreach ($room_works as $p) : ?><?php echo ej_work_card($p->ID, 'View in the room'); ?><?php endforeach; ?>
  </div>
</div></section>

<?php if ($strip) : ?>
<section><div class="wrap">
  <div class="sec-head rv">
    <div><span class="sec-num">03 —</span> <div class="micro" style="display:inline">Exhibitions &amp; fairs</div><h2>Basel to Toronto,<br>carrying the work</h2></div>
    <p>Strip of Gaza has presented West African painting at international fairs since FOCUS 11 at Art Basel in 2011.</p>
  </div>
  <div class="fair-strip rv">
    <div class="fair"><span class="fair-year">2011</span><h3>FOCUS 11 · Art Basel</h3><p>The Afrodelia Art Project — Olu Amoda, Richmond Ogolo, Lemi Ghariokwu, Unoma Giese.</p></div>
    <div class="fair"><span class="fair-year">2016–17</span><h3>Art Vancouver</h3><p>Booths 238 and 234 — Ghariokwu, Ogbeta, and a first fair outing for Lateef Olajumoke.</p></div>
    <div class="fair"><span class="fair-year">2022</span><h3>Lyon &amp; Art O'Rama</h3><p>Art3F Lyon with Muraina Oyelami; Art O'Rama France with Kingsley Obasi.</p></div>
  </div>
  <p style="margin-top:36px"><a class="btn" href="<?php echo esc_url(home_url('/exhibitions/')); ?>">The full fair history</a></p>
  <div class="trust-strip rv" style="margin-top:60px"><ul>
    <li>Signed certificate with every original</li>
    <li>Insured, tracked worldwide shipping</li>
    <li>7-day inspection on delivery</li>
    <li>Direct from the gallery — no middlemen</li>
  </ul></div>
</div></section>
<?php else : ?>
<section id="studio"><div class="wrap">
  <div class="sec-head rv">
    <div><span class="sec-num">03 —</span> <div class="micro" style="display:inline">The studio</div><h2>More than a gallery —<br>a working atelier</h2></div>
    <p>Elajuase is also a conservation and commission studio. The same hands that hang the work can restore yours.</p>
  </div>
  <div class="services rv">
    <div class="svc"><div class="n">i.</div><h3>Restoration</h3><p>Cleaning, repair and re-lining for paintings that have lived hard lives — assessed in-studio, quoted honestly.</p><p style="margin-top:16px"><a class="view-link" href="<?php echo esc_url(home_url('/restoration/')); ?>">How restoration works →</a></p></div>
    <div class="svc"><div class="n">ii.</div><h3>Commissions</h3><p>Portraits and bespoke works from our roster artists, with studio visits by appointment in St. Catharines.</p><p style="margin-top:16px"><a class="view-link" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Start a commission →</a></p></div>
    <div class="svc"><div class="n">iii.</div><h3>Certificates</h3><p>Every original ships with a signed certificate of authenticity, care notes and insured, tracked delivery.</p></div>
  </div>
  <div class="trust-strip rv" style="margin-top:60px"><ul>
    <li>Signed certificate with every original</li>
    <li>Insured, tracked worldwide shipping</li>
    <li>7-day inspection on delivery</li>
    <li>Direct from the studio — no middlemen</li>
  </ul></div>
</div></section>
<?php endif; ?>

<section class="prints-teaser"><div class="wrap rv">
  <div class="prints-grid">
    <div>
      <div class="micro">Prints &amp; editions</div>
      <h2>Own the image,<br>priced in the open.</h2>
      <p>Our prints lane is being prepared: limited editions of gallery works, priced openly with direct checkout — the accessible way into the collection. Originals remain inquiry-only, one of one.</p>
    </div>
    <div><a class="btn solid" href="<?php echo esc_url(home_url('/prints/')); ?>">See the prints lane</a></div>
  </div>
</div></section>

<?php get_footer(); ?>
