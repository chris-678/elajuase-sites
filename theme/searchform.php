<form class="search-form" method="get" action="<?php echo esc_url(home_url('/')); ?>" role="search">
  <label class="sr-only" for="ej-search-input">Search artworks, artists and pages</label>
  <input id="ej-search-input" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Search a title or artist…" autocomplete="off">
  <button type="submit" class="btn solid">Search</button>
</form>
