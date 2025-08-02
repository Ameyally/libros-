<?php
  $page_title = 'generoliterario';
  require_once('includes/load.php');
?>
<?php
// Checkin What level user has permission to view this page
 page_require_level(1);
//pull out all user form database
 $all_generoliterario = find_all_generoliterario();
?>
<?php include_once('layouts/header.php'); ?>
<div class="row">
   <div class="col-md-12">
     <?php echo display_msg($msg); ?>
   </div>
</div>
<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading clearfix">
        <strong>
          <span class="glyphicon glyphicon-th"></span>
          <span>generolirico</span>
       </strong>
         <a href="add_user.php" class="btn btn-info pull-right">Agregar usuario</a>
      </div>
     <div class="panel-body">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th class="text-center" style="width: 50px;">#</th>
            <th>Nombre </th>
            <th>Escritor </th>
            <th>Publicacion</th>
            <th>Numero de paginas</th>
          
            
            
            
          </tr>
        </thead>
        <tbody>
        <?php foreach($all_generoliterario as $generoliterario): ?>
          <tr>
           <td class="text-center"><?php echo count_id();?></td>
           <td><?php echo remove_junk(ucwords($generoliterario['Nombre']))?></td>
           <td><?php echo remove_junk(ucwords($generoliterario['Escritor']))?></td>
           <td><?php echo remove_junk(ucwords($generoliterario['Publicacion']))?></td>
           <td><?php echo remove_junk(ucwords($generoliterario['Num_pag']))?></td>
           <td><img src="uploads/imagenes/<?php echo $generoliterario['imagenes'];?>"class="img-thumbnail"/></td>
           <td class="text-center">
                      <div class="btn-group">
                        <a href="edit_generoliterario.php? id=<?php echo (int)$generoliterario['id'];?>"  class="btn btn-xs btn-warning" data-toggle="tooltip" title="Editar">
                          <span class="glyphicon glyphicon-edit"></span>
                        </a>
                        <a href="delete_generoliterario.php? id=<?php echo (int)$generoliterario['id'];?>"  class="btn btn-xs btn-danger" data-toggle="tooltip" title="Eliminar">
                          <span class="glyphicon glyphicon-trash"></span>
                        </a>
                      </div>
                    </td>
           
           
           
          </tr>
        <?php endforeach;?>
       </tbody>
     </table>
     </div>
    </div>
  </div>
</div>
  <?php include_once('layouts/footer.php'); ?>
