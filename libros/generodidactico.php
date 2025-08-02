<?php
  $page_title = 'Lista de productos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(2);
   $all_generodidactico = find_all_generodidactico();
?>
<?php include_once('layouts/header.php'); ?>
  <div class="row">
     <div class="col-md-12">
       <?php echo display_msg($msg); ?>
     </div>
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
         <div class="pull-right">
           <a href="add_generosdidacticos.php" class="btn btn-primary">Agragar libro</a>
         </div>
        </div>
        <div class="panel-body">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th class="text-center" style="width: 50px;">#</th>
                
                <th class="text-center" style="width: 10%;">Nombre </th>
                <th class="text-center" style="width: 10%;">Escritor </th>
                <th class="text-center" style="width: 10%;"> Num_pag</th>
                <th class="text-center" style="width: 10%;">publicacion </th>
                <th class="text-center" style="width: 10%;"> imagenes</th>





              </tr>
            </thead>
            <tbody>
            <?php foreach($all_generodidactico as $generodidactico): ?>
          <tr>
           <td class="text-center"><?php echo count_id();?></td>
           <td><?php echo remove_junk(ucwords($generodidactico['Nombre']))?></td>
           <td><?php echo remove_junk(ucwords($generodidactico['Escritor']))?></td>
           <td><?php echo remove_junk(ucwords($generodidactico['Publicacion']))?></td>
           <td><?php echo remove_junk(ucwords($generodidactico['Num_pag']))?></td>

           <td><img src="uploads/imagenes/<?php echo $generodidactico['imagenes'];?>"class="img-thumbnail"/></td>
               
           <td class="text-center">
                  <div class="btn-group">
                    <a href="edit_generodidactico.php?id=<?php echo (int)$generodidactico['id'];?>" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip">
                      <span class="glyphicon glyphicon-edit"></span>
                    </a>
                     <a href="delete_generodidactico.php?id=<?php echo (int)$generodidactico['id'];?>" class="btn btn-danger btn-xs"  title="Eliminar" data-toggle="tooltip">
                      <span class="glyphicon glyphicon-trash"></span>
                    </a>
                  </div>
                </td>
              </tr>
             <?php endforeach; ?>
            </tbody>
          </table>
    </div>
      </div>
    </div>
  </div>
  <?php include_once('layouts/footer.php'); ?>
