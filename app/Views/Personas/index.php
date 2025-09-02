<?=$header;?>


<div class="container mt-2">
  <div class="my-2">
    <h4>Lista De Personas</h4>
     <a href="<?= base_url("Personas/crear"); ?>" class="btn btn-sm btn-info">Registrar</a>
  </div> 


  <div class="table-responsive">
    <table class="table table-sm table-striped">
      <thead>
        <tr>
          <td>#</td>
          <td>DNI</td>
          <td>APELLIDOS</td>
          <td>NOMBRES</td>
          <td>TELEFONO</td>
          <td>UBIGEO</td>
          <td>ACCIONES</td>
        </tr>
      </thead>
<tbody>
<?php foreach($personas as $persona): ?>
<tr>
  <td><?= $persona['idpersona'] ?></td>
  <td><?= $persona['dni'] ?></td>
  <td><?= $persona['apellidos'] ?></td>
  <td><?= $persona['nombres'] ?></td>
  <td><?= $persona['telefono'] ?></td>
  <td><?= $persona['iddistrito'] ?></td>
  <td>
    <a href="<?= base_url("personas/editar/".$persona['idpersona']) ?>" class="btn btn-sm btn-warning">Editar</a>
    <a href="<?= base_url("personas/eliminar/".$persona['idpersona']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de eliminar esta persona?')">Eliminar</a>
  </td>
</tr>
<?php endforeach; ?>
</tbody>

    </table>
  </div>
</div>

<script>
</script>

<?=$footer;?>