<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<a class="skip" href="#main">Skip to content</a>
<header class="topbar">
  <?php if (ej_is_strip()) : ?>
  <a class="wordmark deco" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Strip of Gaza home">
    <span class="deco-line"></span><span class="deco-text">STRIP <em>OF</em> GAZA</span><span class="deco-line"></span>
  </a>
  <?php else : ?>
  <a class="wordmark" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Elajuase home">ELA<em>J</em>UASE</a>
  <?php endif; ?>
  <nav class="nav" aria-label="Primary">
    <a href="<?php echo esc_url(home_url('/art-gallery/')); ?>">Works</a>
    <a href="<?php echo esc_url(home_url('/artists/')); ?>">Artists</a>
    <?php if (ej_is_strip()) : ?>
    <a href="<?php echo esc_url(home_url('/exhibitions/')); ?>">Exhibitions</a>
    <?php else : ?>
    <a href="<?php echo esc_url(home_url('/restoration/')); ?>">Restoration</a>
    <?php endif; ?>
    <a href="<?php echo esc_url(home_url('/viewing-room/')); ?>">Viewing Room</a>
    <a href="<?php echo esc_url(home_url('/prints/')); ?>">Prints</a>
    <a href="<?php echo esc_url(home_url('/about-us/')); ?>"><?php echo ej_is_strip() ? 'About' : 'Studio'; ?></a>
    <a href="<?php echo esc_url(home_url('/?s=')); ?>" aria-label="Search the gallery">Search</a>
    <button type="button" class="lights-btn" id="lightsToggle" aria-pressed="false">Lights down</button>
    <a class="cta" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Inquire</a>
  </nav>
</header>
<main id="main">
