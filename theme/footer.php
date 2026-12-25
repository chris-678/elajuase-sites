</main>
<footer class="site">
  <div class="wrap">
    <div class="foot-grid">
      <div>
        <?php if (ej_is_strip()) : ?>
        <a class="wordmark deco stacked" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Strip of Gaza home">
          <span class="deco-stack">STRIP<span class="deco-of">OF</span>GAZA</span>
        </a>
        <p class="foot-tag">Seven painters. One long table.</p>
        <p class="foot-blurb">Contemporary art from West Africa, presented to collectors, enthusiasts and institutions worldwide.</p>
        <?php else : ?>
        <a class="wordmark" href="<?php echo esc_url(home_url('/')); ?>">ELA<em>J</em>UASE</a>
        <p class="foot-blurb">Contemporary Nigerian art, presented like a museum and sold with a handshake.</p>
        <?php endif; ?>
      </div>
      <div><h4>Gallery</h4><ul>
        <li><a href="<?php echo esc_url(home_url('/art-gallery/')); ?>">All works</a></li>
        <li><a href="<?php echo esc_url(home_url('/artists/')); ?>">Artists</a></li>
        <li><a href="<?php echo esc_url(home_url('/viewing-room/')); ?>">Viewing room</a></li>
        <li><a href="<?php echo esc_url(home_url('/prints/')); ?>">Prints &amp; editions</a></li>
      </ul></div>
      <div><h4><?php echo ej_is_strip() ? 'Programme' : 'Studio'; ?></h4><ul>
        <?php if (ej_is_strip()) : ?>
        <li><a href="<?php echo esc_url(home_url('/exhibitions/')); ?>">Exhibitions &amp; fairs</a></li>
        <li><a href="<?php echo esc_url(home_url('/about-us/')); ?>">About the gallery</a></li>
        <?php else : ?>
        <li><a href="<?php echo esc_url(home_url('/restoration/')); ?>">Restoration</a></li>
        <li><a href="<?php echo esc_url(home_url('/exhibitions/')); ?>">Exhibitions</a></li>
        <li><a href="<?php echo esc_url(home_url('/about-us/')); ?>">About &amp; studio</a></li>
        <?php endif; ?>
        <li><a href="<?php echo esc_url(home_url('/journal/')); ?>">Journal</a></li>
        <li>Visit by appointment</li>
      </ul></div>
      <div><h4>Contact</h4><ul>
        <li><a href="mailto:<?php echo esc_attr(ej_contact_email()); ?>"><?php echo esc_html(ej_contact_email()); ?></a></li>
        <?php if (ej_is_strip()) : ?><li><a href="mailto:projects@stripofgaza.com">projects@stripofgaza.com</a></li><?php endif; ?>
        <li><a href="tel:+16479858157">+1 647-985-8157</a> (by appointment)</li>
        <li>21 Duke Street, St. Catharines ON L2R 5W1</li>
      </ul></div>
    </div>
    <div class="foot-base">
      <span>© <?php echo esc_html(date('Y')); ?> <?php echo esc_html(ej_site_name()); ?>. All artworks © their artists.</span>
      <?php $sister = ej_sister(); ?><span>Sister gallery — <a href="<?php echo esc_url($sister['url']); ?>"><?php echo esc_html($sister['name']); ?></a></span>
      <span><a href="https://skillzversity.com">Powered by Skillzversity</a></span>
    </div>
  </div>
</footer>
<?php if (ej_is_staging()) : ?>
<div class="staging-badge">Staging — redesign build</div>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
