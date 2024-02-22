<?php
/*
Template Name : Profil
*/
$user = wp_get_current_user();
if($user->ID == 0){
    header('location:index.php'); 
}
if(!empty($_POST)){
  update_user_meta(get_current_user_id(),'nickname',$_POST['nickname']);
}
?>
<?php wp_head(); ?>

<h1 class="text-center my-5">Mes informations</h1>

<div class="container col-6 ">
  <div class="card col-12">
    <form action="<?= $_SERVER['REQUEST_URI']; ?>" method="POST">
      <div class="form-group mt-5">
        <label>Votre Pseudo:</label>
        <input type="text" class="form-control" id="user_login" name="nickname" value="<?= get_user_meta(get_current_user_id(),'user_login',true)?>">
      </div>
      <button type="submit" class="btn btn-primary w-100 mb-5" value="modifier">Modifier</button>
    </form>
  </div>
</div>

<?php wp_footer();
die();
?>