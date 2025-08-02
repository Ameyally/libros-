
<?php
  $page_title = 'Editar libros';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(1);
?>
<?php
  $generodidactico = find_by_id('generodidactico',(int)$_GET['id']);
  if(!$generodidactico){
    redirect('generodidactico.php');
  }

?>
<?php
  if(isset($_POST['generodidactico'])){

   $req_fields = array('Nombre','imagenes','Escritor','Publicacion','Num_pag');
   validate_fields($req_fields);

   if(empty($errors)){
          $Nombre = remove_junk($db->escape($_POST['Nombre']));
          $Escritor = remove_junk($db->escape($_POST['Escritor']));
          $Publicacion = remove_junk($db->escape($_POST['Publicacion']));
          $Num_pag = remove_junk($db->escape($_POST['Num_pag']));
          $imagenes = remove_junk($db->escape($_POST['imagenes']));



        $query  = "UPDATE generodidactico SET ";
        $query .= "Nombre='{$Nombre}',imagen='{$imagenes}',Escritor='{$Escritor}',Publicacion='{$Publicacion}',Num_pag='{$Num_pag}'";
        $query .= "WHERE id='{$generodidactico['id']}'";
        $result = $db->query($query);
         if($result && $db->affected_rows() === 1){
          //sucess
          $session->msg('s',"el libro y la imagen se han actualizado! ");
          redirect('edit_generodidactico.php?id=', false);
        } else {
          //failed
          $session->msg('d','Lamentablemente no se ha actualizado el libro!');
          redirect('edit_generodidactico.php?id='.$generodidactico['id'], false);
        }
   } else {
     $session->msg("d", $errors);
    redirect('edit_generodidactico.php?id='.$generodidactico['id'], false);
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
      <div class="panel panel-default">
        <div class="panel-heading">
          <strong>
            <span class="glyphicon glyphicon-th"></span>
            <span>Editar Libro</span>
          </strong>
        </div>
      <form method="post" action="edit_generodidactico.php?id=<?php echo (int)$generodidactico['id'];?>">
        <div class="form-group">
            <div class="input-group">
                <span class="input-group-addon">
                   <i class="glyphicon glyphicon-th-large"></i>
                  </span>
                  <input type="text" class="form-control" name="Nombre" value="<?php echo remove_junk($generodidactico['Nombre']);?>">
               </div>
              </div>


              <div class="form-group">
            <div class="input-group">
                <span class="input-group-addon">
                   <i class="glyphicon glyphicon-th-large"></i>
                  </span>
                  <input type="text" class="form-control" name="Escritor" value="<?php echo remove_junk($generodidactico['Escritor']);?>">
               </div>
              </div>
              
              <div class="form-group">
            <div class="input-group">
                <span class="input-group-addon">
                   <i class="glyphicon glyphicon-th-large"></i>
                  </span>
                  <input type="text" class="form-control" name="Publicacion" value="<?php echo remove_junk($generodidactico['Publicacion']);?>">
               </div>
              </div>

              <div class="form-group">
            <div class="input-group">
                <span class="input-group-addon">
                   <i class="glyphicon glyphicon-th-large"></i>
                  </span>
                  <input type="text" class="form-control" name="Num_pag" value="<?php echo remove_junk($generodidactico['Num_pag']);?>">
               </div>
              </div>


              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon">
                   <i class="glyphicon glyphicon-th-large"></i>
                  </span>
                  
                  <input type="text" class="form-control" name="imagenes" value="<?php echo remove_junk($generodidactico['imagenes']);?>">
                </div>
              </div>
              
            <button type="submit" name="pais" class="btn btn-info">Actualizar</button>
        </div>
    </form>
</div>

<?php include_once('layouts/footer.php'); ?>