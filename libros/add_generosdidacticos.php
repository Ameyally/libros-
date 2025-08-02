<?php
  $page_title = 'Agregar libro';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(1);
  $all_generodidactico = find_all('generodidactico');
  $all_photo = find_all('generodidactico');
?>
<?php
 if(isset($_POST['add_generosdidacticos'])){
   $req_fields = array('Nombre','Escritor','Publicacion','Num_pag','imagenes' );
   validate_fields($req_fields);
   if(empty($errors)){
     $Nombre  = remove_junk($db->escape($_POST['Nombre']));
     $Escritor  = remove_junk($db->escape($_POST['Escritor']));
     $Publicacion  = remove_junk($db->escape($_POST['Publicacion']));
     $Num_pag  = remove_junk($db->escape($_POST['Num_pag']));
     $imagenes   = remove_junk($db->escape($_POST['imagenes']));
     if (is_null($_POST['imagenes']) || $_POST['imagenes'] === "") {
       $id = '0';
     } else {
       $id = remove_junk($db->escape($_POST['imagenes']));
     }
     $date    = make_date();
     $query  = "INSERT INTO generodidactico(";
     $query .=" Nombre,Escritor,Publicacion,Num_pag,imagenes ";
     $query .=") VALUES (";
     $query .=" '{$Nombre}','{$Escritor}','{$Publicacion}','{$Num_pag}','{$imagenes}' ";
     $query .=")";
     $query .=" ON DUPLICATE KEY UPDATE Nombre='{$Nombre}'";
     if($db->query($query)){
       $session->msg('s',"libros agregado exitosamente. ");
       redirect('generodidactico.php', false);
     } else {
       $session->msg('d',' Lo siento, registro falló.');
       redirect('generodidactico.php', false);
     }

   } else{
     $session->msg("d", $errors);
     redirect('add_generosdidacticos.php',false);
   }

 }

?>
<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>
  <div class="row">
  <div class="col-md-9">
      <div class="panel panel-default">
        <div class="panel-heading">
          <strong>
            <span class="glyphicon glyphicon-th"></span>
            <span>Agregar Libro</span>
         </strong>
        </div>

        <div class="panel-body">
         <div class="col-md-12">
          <form method="post" action="add_generosdidacticos.php" class="clearfix">

          <div class="form-group">
                <div class="input-group">
                  <input type="text" class="form-control" name="Nombre" placeholder="Nombre del libro">
               </div>
              </div> 

              <div class="form-group">
                <div class="input-group">
                  <input type="text" class="form-control" name="Escritor" placeholder="Escritor del libro">
               </div>
              </div> 

              <div class="form-group">
                <div class="input-group">
                  <input type="text" class="form-control" name="Publicacion" placeholder="Publicacion del libro">
               </div>
              </div> 

              <div class="form-group">
                <div class="input-group">
                  <input type="text" class="form-control" name="Num_pag" placeholder="Numero de paginas">
               </div>
              </div> 


              <div class="form-group">
                <div class="row">
                  <div class="col-md-6">
                  <div class="input-group">
                  <input type="text" class="form-control" name="imagenes" placeholder="Nombre de la imagen">

                    </div>
                  </div>
                </div>
              </div>
                        
                  </div>
               </div>
              </div>
              <button type="submit" name="add_generosdidacticos" class="btn btn-danger">Agregar libro</button>
          </form>
         </div>
        </div>
      </div>
    </div>
  </div>

<?php include_once('layouts/footer.php'); ?>
