<?php get_header(); ?>
<div class="wrap">
  <div class="empty-state notfound">
    <div class="micro"><?php echo esc_html(ej_site_name()); ?> · 404</div>
    <h1>This wall is<br>empty.</h1>
    <p>The page you are looking for has moved or was never hung here. The paintings, however, are all present.</p>
    <?php get_search_form(); ?>
    <div class="notfound-links">
      <a class="btn solid" href="<?php echo esc_url(home_url('/art-gallery/')); ?>">Browse the works</a>
      <a class="btn ghost" href="<?php echo esc_url(home_url('/artists/')); ?>">Meet the artists</a>
      <a class="btn ghost" href="<?php echo esc_url(home_url('/viewing-room/')); ?>">Viewing room</a>
    </div>
  </div>
</div>
<?php get_footer(); ?>
