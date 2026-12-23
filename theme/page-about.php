<?php
/** Template Name: About / Studio */
get_header();
$strip = ej_is_strip();
while (have_posts()) : the_post();
$roster = ej_roster();
$room_img = (int) get_option('ej_room_image_id', 0);
?>
<div class="wrap">
  <div class="page-head">
    <div class="micro"><?php echo $strip ? 'About the gallery' : 'About & studio'; ?></div>
    <h1><?php echo $strip ? 'Seven painters.<br>One long table.' : 'A gallery that<br>also mends.'; ?></h1>
  </div>
  <?php ej_editor_note('The statement below is a dignified draft built only from facts already published on the gallery websites. Replace it with the gallery\'s own words in Pages → About (the text is fully editable; nothing here is locked).'); ?>
  <div class="about-grid">
    <div class="prose page-prose"><?php the_content(); ?></div>
    <aside class="about-aside">
      <?php if ($room_img) : ?><div class="mat"><?php echo ej_picture($room_img, 'ej-800', ['alt' => 'Gallery works installed at an art fair']); ?></div><p class="aside-cap">The gallery in the world — installed at the fair.</p><?php endif; ?>
      <div class="visit-box">
        <h3>Visit by appointment</h3>
        <p>21 Duke Street<br>St. Catharines, ON L2R 5W1</p>
        <p><a href="tel:+16479858157">+1 647-985-8157</a><br><a href="mailto:<?php echo esc_attr(ej_contact_email()); ?>"><?php echo esc_html(ej_contact_email()); ?></a></p>
        <a class="btn solid" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Request a visit</a>
      </div>
    </aside>
  </div>

  <div class="sec-head" style="margin-top:90px">
    <div><span class="sec-num">—</span> <div class="micro" style="display:inline">The roster</div><h2><?php echo $strip ? 'The seven' : 'The three'; ?></h2></div>
    <p><?php echo $strip ? 'A century of West African painting at one table — Osogbo modernism, Afrobeat graphics, and the figurative painters carrying it forward.' : 'Three Nigerian painters, represented deeply: full catalogues, studio notes and available works.'; ?></p>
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

  <div class="trust-strip rv" style="margin:80px 0 120px"><ul>
    <li>Signed certificate with every original</li>
    <li>Insured, tracked worldwide shipping</li>
    <li>7-day inspection on delivery</li>
    <li>Direct from the gallery — no middlemen</li>
  </ul></div>
</div>
<?php endwhile; get_footer(); ?>
