<?php
  $page_title = 'generodramatico';
  require_once('includes/load.php');
?>
<?php
// Checkin What level user has permission to view this page
 page_require_level(1);
//pull out all user form database
 $all_generodramatico = find_all_generodramatico();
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
          <span>generodramatico</span>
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
        <?php foreach($all_generodramatico as $generodramatico): ?>
          <tr>
           <td class="text-center"><?php echo count_id();?></td>
           <td><?php echo remove_junk(ucwords($generodramatico['Nombre']))?></td>
           <td><?php echo remove_junk(ucwords($generodramatico['Escritor']))?></td>
           <td><?php echo remove_junk(ucwords($generodramatico['Publicacion']))?></td>
           <td><?php echo remove_junk(ucwords($generodramatico['Num_pag']))?></td>
           <td><img src="uploads/imagenes/<?php echo $generodramatico['imagenes'];?>"class="img-thumbnail"/></td>
           <td class="text-center">
                      <div class="btn-group">
                        <a href="edit_generodramatico.php? id=<?php echo (int)$halo['id'];?>"  class="btn btn-xs btn-warning" data-toggle="tooltip" title="Editar">
                          <span class="glyphicon glyphicon-edit"></span>
                        </a>
                        <a href="delete_generodramatico.php?id=<?php echo (int)$halo['id'];?>"  class="btn btn-xs btn-danger" data-toggle="tooltip" title="Eliminar">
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
