<?php
/** Template Name: Viewing Room (Noir) */
get_header();
$works = ej_viewing_works(6);
$room_end = ej_viewing_room_end();
$room_img = (int) get_option('ej_room_image_id', 0);
?>
<div class="room-hero"><div class="wrap">
  <div class="micro">Online viewing room · Gallery Noir</div>
  <h1>Ten days. One room.<br>Every price on the wall.</h1>
  <p>A time-boxed hang under gallery spotlights — a small selection of works with a short essay per painting and direct inquiry to the gallery. When the room closes, the works return to the main gallery walls.</p>
  <div class="countdown" data-room-end="<?php echo esc_attr($room_end); ?>" style="margin-top:34px">
    <div><b data-cd="d">–</b><span>Days</span></div>
    <div><b data-cd="h">–</b><span>Hours</span></div>
    <div><b><?php echo esc_html(count($works)); ?></b><span>Works</span></div>
  </div>
  <p class="room-end-note">This room closes <?php echo esc_html(date('j F Y', strtotime($room_end))); ?>.</p>
</div></div>
<div class="room-body"><div class="wrap">
  <?php if ($room_img) : ?><figure class="room-install rv"><div class="mat"><?php echo ej_picture($room_img, 'ej-1600', ['alt' => 'Gallery works installed at an art fair', 'sizes' => '92vw']); ?></div><figcaption>Installed at the fair — the room, in the world.</figcaption></figure><?php endif; ?>
  <div class="grid">
    <?php foreach ($works as $p) : ?><?php echo ej_work_card($p->ID, 'View in the room'); ?><?php endforeach; ?>
  </div>
  <div class="trust-strip" style="border-color:#2B2B30"><ul>
    <li>Signed certificate with every original</li>
    <li>Insured, tracked worldwide shipping</li>
    <li>7-day inspection on delivery</li>
    <li>Direct from the gallery</li>
  </ul></div>
  <p style="margin-top:40px"><a class="btn solid" href="<?php echo esc_url(home_url('/art-gallery/')); ?>">Browse the full gallery</a></p>
</div></div>
<?php get_footer(); ?>
