<form action="<?= esc_url(home_url('/'))?>">
  <input type="text" name="search" class="search" placeholder="Recherche" value="<?= get_search_query()?>">
</form>