<?=$header;?>

<div class="container mt-2">
  <div class="my-2">
    <h4>Registro de Personas</h4>
    <a href="<?= base_url("Personas"); ?>" class="btn bt-sm btn-info">Listar</a>
  </div>
    <form method="POST" action="<?= base_url('Personas/guardar') ?>" enctype="multipart/form-data">
      <div class="card-body">
        <div class="mb-2">
          <label for="">Buscador Por DNI</label>
          <div class="input-group">
            <input type="text" class="form-control" id="dni" name="dni" maxlength="8" minlength="8" required autofocus>
            <button class="btn btn-outline-success" type="button" id="buscar-dni">Buscar</button>
          </div>
        </div>
    <div class="row">
    <div class="col-md-6 mb-2">
      <label for="apellidos">Apellidos</label>
      <input type="text" class="form-control" name="apellidos" id="apellidos" required>

       <label for="nombres">Nombres</label>
      <input type="text" class="form-control"  name="nombres" id="nombres" required>
      </div>
      
     
      </div>
    </div>

    <div class="row g-2">
      <div class="col-md-4 mb-2">
        <label for="telefono">Telefono</label>
        <input type="text" class="form-control" id="telefono" name="telefono" maxlength="9" pattern="[0-9]*"
        title="Solo Se Permiten Numeros" required>
      </div>
      <div class="cold-md-8 mb-2">
        <label for="direccion">Direccion</label>
        <input type="text" class="form-control" id="direccion" name="direccion">
    </div>
</div>
<div class="row g-2">
  <div class="col-md-4 mb-2">
    <label for="departamentos">Departamentos</label>
    <select name="departamentos" id="departamentos" class="form-select" required>
      <option value="ica">Ica</option>
    </select>
  </div>
  <div class="col-md-4 mb-2">
    <label for="provincias">Provincias</label>
    <select name="provincias" id="provincias" class="form-select" required>
      <option value="Chincha Alta">Chincha Alta</option>

    </select>
  </div>
  <div class="col-md-4 mb-2">
    <label for="distritos">Distritos</label>
    <Select name="iddistritos" id="iddistritos" class="form-select" required ">
    <option value="1011">Tambo De Mora</option>
    </Select>
  </div>
</div>
      
      <button class="btn btn-sm btn-outline-secondary">Cancelar</button>
      <button class="btn btn-sm btn-outline-primary" type="submit">Guardar</button>
    </div>
</div>
  </form>


  <script>
    document.addEventListener("DOMContentLoaded",()=>{
      const botonBusqueda=document.querySelector("#buscar-dni")
      const dni =document.querySelector("#dni")

      botonBusqueda.addEventListener('click',()=>{
        console.log('Buscando....',dni.value)
      })
    })
  </script>
  
<?= $footer; ?>