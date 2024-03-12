<?php
/*
Template Name : Inscription
*/
$error = false;
$error5 = false;
$error1 = false;
$error2 = false;
$error3 = false;
$error4 = false;
if (!empty($_POST)) {
    $d = $_POST;
    if ($d['user_pass'] != $d['user_pass2']) {
        $error5 = '<p class="text-danger">Les 2 mots de passe ne correspondent pas</p>';
    } else {
        if (empty($d['user_login'])) {
            $error1 = '<p class="text-danger">Veuillez renseigner ce champ</p>';
        }
        if (empty($d['user_pass'])) {
            $error3 = '<p class="text-danger">Veuillez renseigner ce champ</p>';
        }
        if (empty($d['user_pass2'])) {
            $error4 = '<p class="text-danger">Veuillez renseigner ce champ</p>';
        }
        if (!is_email($d['user_email'])) {
            $error2 = '<p class="text-danger">Email invalide</p>';
        } else {

            $user =  wp_insert_user(array(
                'user_login' => $d['user_login'],
                'user_pass' => $d['user_pass'],
                'user_email' => $d['user_email'],
                'user_registered' => date('Y-m-d H:i:s')

            ));
            if (is_wp_error($user)) {
                $error = $user->get_error_message();
            } else {
                // Générer le lien de confirmation
                $confirmation_link = site_url('/confirmation-page/?user_email=' . $d['user_email']);

                $msg_html = 'Merci pour votre inscription. Cliquez sur le lien suivant pour confirmez votre compte :<a href="' . $confirmation_link . '">Confirmer votre compte</a>';
                $headers[] = 'Content-type: text/html; charset=UTF-8';
                // $headers = 'From: ' . get_option('admin_email') . "\r\n";
                wp_mail($d['user_email'], 'Inscription réussie', $msg_html, $headers);

                // Do not reset $d here
                // $d = array();

                // Instead, construct an array with user credentials for wp_signon
                $credentials = array(
                    'user_login'    => $d['user_login'],
                    'user_password' => $d['user_pass'],
                    'remember'      => true,
                );

                // Sign in the user
                $user_signon = wp_signon($credentials, false);

                if (is_wp_error($user_signon)) {
                    $error = $user_signon->get_error_message();
                } else {
                    // Redirect to the desired location
                    wp_safe_redirect(home_url('/')); // Change 'home_url' as needed
                    exit();
                }
            }
        }
    }
}
?>
<?php get_header(); ?>

<h1 class="text-center my-2">Page d'Inscription</h1>

<?php if ($error) : ?>

    <div class="error text-center">
        <?= $error; ?>
    </div>

<?php endif ?>

<div class="container col-6 mb-5">
    <div class="card col-12">
        <form action="<?= $_SERVER['REQUEST_URI']; ?>" method="post">
            <div class="form-group mt-5">
                <div class="form-group mt-3">
                    <label for="user_login">Votre Pseudo:</label>
                    <input type="user_login" class="form-control" id="user_login" name="user_login" value="<?= isset($d['user_login']) ? $d['user_login'] : '' ?>">
                    <?php if ($error1) : ?>
                        <div class="error">
                            <?= $error1; ?>
                        </div>
                    <?php endif ?>
                </div>
                <label for="user_email">Votre email:</label>
                <input type="user_email" class="form-control" id="user_email" name="user_email" value="<?= isset($d['user_email']) ? $d['user_email'] : '' ?>">
                <?php if ($error2) : ?>
                    <div class="error">
                        <?= $error2; ?>
                    </div>
                <?php endif ?>
            </div>
            <div class="form-group mt-3">
                <label for="password">Mots de passe:</label>
                <input type="password" class="form-control" id="user_pass" name="user_pass">
                <?php if ($error3) : ?>
                    <div class="error">
                        <?= $error3; ?>
                    </div>
                <?php endif ?>
            </div>
            <div class="form-group mt-3">
                <label for="password">Confirmez votre mots de passe:</label>
                <input type="password" class="form-control" id="user_pass2" name="user_pass2">

                <?php if ($error4) : ?>
                    <div class="error">
                        <?= $error4; ?>
                    </div>
                <?php endif ?>
                <?php if ($error5) : ?>

                    <div class="error">
                        <?= $error5; ?>
                    </div>

                <?php endif ?>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-5">Envoyer</button>
        </form>

    </div>
</div>



<?php get_footer() ?>