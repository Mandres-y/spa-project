<form class="search-form" action="<?= esc_url(home_url('/'))?>">
  <input type="search" name="s" class="search" placeholder="Recherche" value="<?= get_search_query()?>">
</form>