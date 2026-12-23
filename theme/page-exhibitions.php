<?php
/** Template Name: Exhibitions & Fairs */
get_header();
while (have_posts()) : the_post();
?>
<div class="wrap">
  <div class="page-head">
    <div class="micro"><?php echo esc_html(ej_site_name()); ?> · Programme</div>
    <h1>Exhibitions<br>&amp; fairs</h1>
    <p>The gallery in the world — fairs, features and the current online viewing room.</p>
  </div>
  <div class="prose page-prose"><?php the_content(); ?></div>

  <div class="room-band-mini rv">
    <div>
      <div class="micro">Now open · Gallery Noir</div>
      <h2>The online viewing room</h2>
      <p>A time-boxed hang under spotlights, closing <?php echo esc_html(date('j F Y', strtotime(ej_viewing_room_end()))); ?>.</p>
    </div>
    <a class="btn solid" href="<?php echo esc_url(home_url('/viewing-room/')); ?>">Enter the room</a>
  </div>
</div>
<?php endwhile; get_footer(); ?>
