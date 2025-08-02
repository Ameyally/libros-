<?php
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(1);
?>
<?php
  $generodidactico = find_by_id('generodidactico',(int)$_GET['id']);
  if(!$generodidactico){
    $session->msg("d","ID vacío");
    redirect('generodidactico.php');
  }
?>
<?php
  $delete_id = delete_by_id('generodidacticos',(int)$generodidactico['id']);
  if($delete_id){
      $session->msg("s","se a eliminado el libro");
      redirect('generodidactico.php');
  } else {
      $session->msg("d","Eliminación falló");
      redirect('generodidactico.php');
  }
?>
