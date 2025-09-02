<?= $header;?>


<div class="container mt-2">
  <div class="my-2">
    <h4>Buscador de libros</h4>

    <a href="<?= base_url("libros") ?>" class"btn btn-sm btn-info">Listar</a>
  </div>

  <form action="" autocomplete="off">
    <div class="mb-2">
      <label for="id">Ingrese el ID del libro</label>
      <div class="form-group">
        <input type="text" class="form-control" name="id" id="id" autofocus>
        <button type="button" id="buscar" class="btn btn-sucess">Buscar</button>
      </div>
    </div>
    <div class="mb-2">
      <label for="nombre">Nombre del libro</label>
      <input type="text" class="form-control" name="nombre" id="nombre">
    </div>
    <div class="">
      <img src="" alt="" id="portada">
    </div>


  </form>

</div>


<script>
  document.addEventListener("DOMContentLoaded",()=>{
      const id = document.querySelector("#id")
      const nombre = document.querySelector("#nombre")
      const buscar = document.querySelector("#buscar")

      const portada = document.querySelector("#portada")

      buscar.addEventListener("click", async () => {
        if(!id.value){
          alert("Escriba el ID")
          return 
        }

        try{
          const response  =await fetch('http://biblioteca.test/public/api/buscarlibro',{
            method:'POST',
            headers:{'Content-type': 'application/json'},
            body: JSON.stringify({id: id.value})
          })

          if(!response.ok){
            throw new Error('Error en la comunicacion')
          }

          const data = await response.json()

          if(data.success){
            nombre.value = data.nombre
          }else{
            nombre.value =''
            console.error(data.message)
          }
          
        }catch(error){
          console.error('Error: ', error)
        }
      })
  })
</script>

<?= $footer;?>