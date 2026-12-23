<?php
/** Template Name: Restoration */
get_header();
while (have_posts()) : the_post();
?>
<div class="wrap">
  <div class="page-head">
    <div class="micro">Elajuase Studio · Conservation</div>
    <h1>Restoration,<br>done patiently.</h1>
    <p>Preserving the beauty of masterpieces — cleaning, repair and conservation for paintings that have lived hard lives, assessed in-studio and quoted honestly.</p>
  </div>
  <div class="prose page-prose"><?php the_content(); ?></div>

  <div class="contact-grid" style="margin-top:70px">
    <div class="detail-block">
      <h3>Request an assessment</h3>
      <p>Describe the work — artist if known, size, and what has happened to it. Photographs help: reply to our email with images attached. Assessment comes before any quote, and no work begins without your approval.</p>
      <p><a href="mailto:<?php echo esc_attr(ej_contact_email()); ?>"><?php echo esc_html(ej_contact_email()); ?></a><br><a href="tel:+16479858157">+1 647-985-8157</a> (by appointment)</p>
    </div>
    <div class="inquiry contact-form" id="contact-form">
      <h3>Restoration inquiry</h3>
      <p class="sub">Replies within 2 working days.</p>
      <?php ej_inquiry_form('restoration', 0); ?>
    </div>
  </div>
</div>
<?php endwhile; get_footer(); ?>
