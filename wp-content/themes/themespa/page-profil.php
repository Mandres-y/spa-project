<?php
/*
Template Name : Profil
*/
$user = wp_get_current_user();
if($user->ID == 0){
    header('location:index.php'); 
}
?>
<?php wp_head(); ?>

<h1 class="text-center my-5">Mes informations</h1>


<?php wp_footer();
die();
?>