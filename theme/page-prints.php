<?php
/** Template Name: Prints & Editions */
get_header();
$q = new WP_Query(['post_type' => 'product', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC',
    'meta_query' => [['key' => '_ej_lane', 'value' => 'print', 'compare' => '=']]]);
?>
<div class="wrap">
  <div class="page-head">
    <div class="micro"><?php echo esc_html(ej_site_name()); ?> · Priced lane</div>
    <h1>Prints &amp;<br>editions</h1>
    <p>Originals are one of one and sold by inquiry. Prints are the other lane: limited editions, priced openly, bought directly — the accessible way into the collection.</p>
  </div>
  <?php if ($q->have_posts()) : ?>
  <div class="grid">
    <?php while ($q->have_posts()) : $q->the_post(); ?><?php echo ej_work_card(get_the_ID(), 'Buy the edition'); ?><?php endwhile; wp_reset_postdata(); ?>
  </div>
  <?php else : ?>
  <div class="empty-state prints-empty rv">
    <div class="micro">Coming to this wall</div>
    <h2>The first editions are<br>being prepared.</h2>
    <p>No prints are on sale yet — we would rather open this lane properly than fill it with placeholders. When editions launch, each will carry its price, edition size and paper in the open, with direct checkout.</p>
    <p>Join the interest list and the gallery will write to you before the first edition opens.</p>
    <div class="inquiry" id="contact-form" style="max-width:560px;margin:36px auto 0;text-align:left">
      <h3>Prints interest list</h3>
      <p class="sub">One email when the lane opens. Nothing else.</p>
      <?php ej_inquiry_form('prints', 0); ?>
    </div>
  </div>
  <?php endif; ?>
  <div class="trust-strip rv" style="margin:70px 0 120px"><ul>
    <li>Editions numbered and signed</li>
    <li>Prices posted — no inquiry needed</li>
    <li>Insured, tracked shipping</li>
    <li>7-day inspection on delivery</li>
  </ul></div>
</div>
<?php get_footer(); ?>
