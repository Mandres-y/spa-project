<?php
/*
Template Name : Connexion
*/
$error = false;
if (!empty($_POST)) {
  $user = wp_signon($_POST);
  if (is_wp_error($user)) {
    $error = $user->get_error_message();
  } else {
    header('location:index.php');
  }
} else {
  $user = wp_get_current_user();
  if ($user->ID != 0) {
    header('location:index.php');
  }
}


?>
<?php get_header() ?>

<h1 class="text-center my-5">Page de connexion</h1>

<?php if ($error) : ?>

  <div class="error text-danger text-center">
    <?= $error; ?>
  </div>

<?php endif ?>

<div class="container col-10 mb-5">
  <div class="card col-12 bgc-connect">
    <form action="<?= $_SERVER['REQUEST_URI']; ?>" method="post">
      <div class="form-group mt-5">
        <label for="user_login">Votre Pseudo:</label>
        <input type="user_login" class="form-control input-connect" id="user_login" name="user_login">
      </div>
      <div class="form-group mt-3">
        <label for="pwd" class="text-left">Mots de passe:</label>
        <input type="password" class="form-control input-connect" id="user_password" name="user_password">
      </div>
      <a href="<?= bloginfo('url'); ?>/wp-login.php?action=lostpassword">
        <label for="forgot_pwd" class="text-primary">Mots de passe oublier?</label>
      </a>
      <div class="form-group form-check mt-3">
        <label class="form-check-label ">
          <input class="form-check-input input-connect" type="checkbox"> Se souvenir de moi
        </label>
      </div>
      <button type="submit" class="btn btn_readmore w-100 mb-5">Connecter</button>
    </form>

  </div>
</div>


<?php get_footer() ?>