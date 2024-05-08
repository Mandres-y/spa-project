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
<?php wp_head() ?>

<h1 class="text-center my-5">Page de connexion</h1>

<?php if ($error) : ?>

  <div class="error text-danger text-center">
    <?= $error; ?>
  </div>

<?php endif ?>

<div class="container col-4">
  <div class="card col-12 align bgc-connect">
    <form action="<?= $_SERVER['REQUEST_URI']; ?>" method="post" class="">
    <div class="web_name text-center mt-4 display-4 btn_readmore">
        <?php bloginfo('name') ?>
        </div>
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
      <a href="<?= bloginfo('url'); ?>/inscription">
        <label for="register_user" class="text-primary float-right">S'inscrire</label>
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


<?php wp_footer() ?>