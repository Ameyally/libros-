<?php
  $page_title = 'Agregar libros';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(1);
  $groups = find_all('user_groups');
?>
<?php
  if(isset($_POST['add_user'])){

   $req_fields = array('name','username','year','pages' );
   validate_fields($req_fields);

   if(empty($errors)){
           $name   = remove_junk($db->escape($_POST['name']));
       $username   = remove_junk($db->escape($_POST['username']));
       $year   = remove_junk($db->escape($_POST['year']));
       $pages   = remove_junk($db->escape($_POST['pages']));
        $query = "INSERT INTO users (";
        $query .="name,username,year,pages";
        $query .=") VALUES (";
        $query .=" '{$name}', '{$username}', '{$year}', '{$pages}','1'";
        $query .=")";
        if($db->query($query)){
          //sucess
          $session->msg('s'," Cuenta de usuario ha sido creada");
          redirect('add_user.php', false);
        } else {
          //failed
          $session->msg('d',' No se pudo crear la cuenta.');
          redirect('add_user.php', false);
        }
   } else {
     $session->msg("d", $errors);
      redirect('add_user.php',false);
   }
 }
?>
<?php include_once('layouts/header.php'); ?>
  <?php echo display_msg($msg); ?>
  <div class="row">
    <div class="panel panel-default">
      <div class="panel-heading">
        <strong>
          <span class="glyphicon glyphicon-th"></span>
          <span>Agregar usuario</span>
       </strong>
      </div>
      <div class="panel-body">
        <div class="col-md-6">
          <form method="post" action="add_user.php">
            <div class="form-group">
                <label for="name">Nombre</label>
                <input type="text" class="form-control" name="name" placeholder="Nombre de libro" required>
            </div>
            <div class="form-group">
                <label for="username">Escritor</label>
                <input type="text" class="form-control" name="username" placeholder="Nombre de escritor">
            </div>
            <div class="form-group">
                <label for="year">Publicacion</label>
                <input type="text" class="form-control" name="year" placeholder="Año de publicación">
            </div>
            <div class="form-group">
                <label for="pages">Paginas</label>
                <input type="text" class="form-control" name="pages" placeholder="Numero de paginas">
            </div>
            <div class="form-group clearfix">
              <button type="submit" name="add_user" class="btn btn-primary">Guardar</button>
            </div>
        </form>
        </div>
        </form>
        </div>

      </div>

    </div>
  </div>

<?php include_once('layouts/footer.php'); ?>
