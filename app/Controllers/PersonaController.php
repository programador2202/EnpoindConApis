<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\Persona; 
class PersonaController extends BaseController
{

  public function index(): string
  {
    $persona= new Persona();
    //Solicitar las secciones: HEADER+FOOTER
    $datos['personas']=$persona->orderBy('idpersona','DESC')->findAll();
    $datos['header'] = view('Layouts/header');
    $datos['footer'] = view('Layouts/footer');

    return view('Personas/index', $datos);
  }

  public function crear(){
    $datos['header'] = view('Layouts/header');
    $datos['footer'] = view('Layouts/footer');

    return view('Personas/crear',$datos);

  }

  public function searchByDNI($dni){
    //parametros sensibles API 

    $api_endpoint="https://api.decolecta.com/v1/reniec/dni?numero=73989219";
    $api_token="sk_10081.Zrq2xh9dOIso7rBbkklqHdnV0p9G4LyC";
    $content_type="application/json";


    //configuracion de CURL para realizar peticion

    $ch= curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);//RESPUESTA
    curl_setopt($ch, CURLOPT_HTTPHEADER,[
       'Content-Type:'.$content_type,
       'Authorization: Bearer  '.$api_token 
    ]);

    //ejecutar la peticion

   $api_response =curl_exec($ch);
   $http_code=curl_getinfo($ch,CURLINFO_HTTP_CODE);
   curl_close($ch);

   if($api_response===false){
    return $this-> response->setJSON([
      'success'=> false,
      'message'=>'No se pudo manejar la consulta'
    ]);
   }

   //Decodificar la respuesta 
   $decoded_response=json_decode($api_response,true);
   if($http_code === 404){
    return $this ->response->setJSON([
      'success' =>false,
      'message' =>'No encontramos a la persona'
    ]);
   }

   //Persona encontrada por el API
   return $this->response->setJSON([
    'success' => true,
    'data'    => $decoded_response
   ]);
  }

public function guardar() {
    $personas = new Persona();

    // Obtener datos del formulario
    $datos = [
        'dni'          => $this->request->getVar('dni'),
        'apellidos'    => $this->request->getVar('apellidos'),
        'nombres'      => $this->request->getVar('nombres'),
        'telefono'     => $this->request->getVar('telefono'),
        'iddistrito'   => $this ->request->getVar('iddistritos'),
        'direccion'    => $this ->request->getVar('direccion')

      
    ];

    // Guardar en la base de datos
    $personas->insert($datos);

    return $this->response->redirect(base_url('Personas'));
}
  

}
?>