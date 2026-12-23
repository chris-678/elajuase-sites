<?php
/** Template Name: Contact / Inquire */
get_header();
while (have_posts()) : the_post();
?>
<div class="wrap">
  <div class="page-head">
    <div class="micro"><?php echo esc_html(ej_site_name()); ?> · Contact</div>
    <h1>Let's talk<br>about a painting.</h1>
    <p>Inquiries, studio visits by appointment, restoration and commissions — one door, answered within 2 working days.</p>
  </div>
  <div class="contact-grid">
    <div class="contact-details">
      <?php if (get_the_content()) : ?><div class="prose"><?php the_content(); ?></div><?php endif; ?>
      <div class="detail-block"><h3>Email</h3>
        <p><a href="mailto:<?php echo esc_attr(ej_contact_email()); ?>"><?php echo esc_html(ej_contact_email()); ?></a>
        <?php if (ej_is_strip()) : ?><br><a href="mailto:projects@stripofgaza.com">projects@stripofgaza.com</a> (projects &amp; fairs)<?php endif; ?></p></div>
      <div class="detail-block"><h3>Phone</h3><p><a href="tel:+16479858157">+1 647-985-8157</a> — by appointment</p></div>
      <div class="detail-block"><h3>Head office</h3><p>21 Duke Street<br>St. Catharines, ON, Canada L2R 5W1</p></div>
      <div class="detail-block"><h3>How buying works</h3>
        <p>Originals are one of one: inquire, and the gallery replies with price, framing and insured shipping quoted before any payment. Every original carries a signed certificate and a 7-day inspection period.</p></div>
    </div>
    <div class="inquiry contact-form" id="contact-form">
      <h3>Send a message</h3>
      <p class="sub">Replies within 2 working days, from the gallery mailbox.</p>
      <?php ej_inquiry_form('contact', 0); ?>
    </div>
  </div>
</div>
<?php endwhile; get_footer(); ?>
