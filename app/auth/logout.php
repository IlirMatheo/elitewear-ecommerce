<?php
// app/auth/logout.php
// Plus besoin de require ici, index.php s'en est chargé !

unset($_SESSION['user'], $_SESSION['admin'], $_SESSION['cart']);

set_flash('Vous avez été déconnecté.', 'success');

header('Location: /elitewear/public/');
exit;