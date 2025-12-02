<?php

class UsuariosController
{
    /**
     * Login user and create session
     */
    public static function ctrIngresoUsuario()
    {

        if (isset($_POST["usr_email"])) {

            //Evitamos caracteres especiales para evitar sql injection
            /*if (
                preg_match('/^[a-zA-Z0-9]+$/', $_POST["usr_email"]) &&
                preg_match('/^[a-zA-Z0-9]+$/', $_POST["usr_pass"])
            ) {*/

            $password = $_POST["usr_pass"];

            $tabla = "usuarios";

            $item = "email";
            $valor = $_POST["usr_email"];

            $respuesta = UsuariosModel::mdlMostrarUsuarios($tabla, $item, $valor);
            
            if (
                is_array($respuesta) &&
                $respuesta["email"] == $_POST["usr_email"] &&
                $respuesta["password"] == $password
            ) {

                

                if ($respuesta["estatusUsuario"] == 1) {

                    $_SESSION["iniciarSesion"] = "ok";
                    $_SESSION["id"] = $respuesta["idUsuario"];
                    $_SESSION["nombre"] = $respuesta["nombreUsuario"];
                    $_SESSION["email"] = $respuesta["email"];
                    $_SESSION["foto"] = $respuesta["url"];
                    $_SESSION["idRol"] = $respuesta["idRol"];
                    $_SESSION["rol"] = $respuesta["rol"];

                    //=============================================
                    //     REGISTRO DE FECHA DE ULTIMO LOGIN
                    //=============================================

                    date_default_timezone_set("America/Mexico_City"); // zona horaria del pais
                    $fecha = date("Y-m-d");
                    $hora = date("H:i:s");

                    $fechaActual = $fecha . " " . $hora;

                    $item1 = "ultimoLogin";
                    $valor1 = $fechaActual;

                    $item2 = "idUsuario";
                    $valor2 = $respuesta["idUsuario"];

                    $ultimoLogin = UsuariosModel::mdlActualizarUsuario($tabla, $item1, $valor1, $item2, $valor2);

                    if ($ultimoLogin == "ok") {

                        echo "<script>
                                window.location = 'pedidoRapido';
                            </script>";
                    }
                } else {

                    echo "<br><br><div class='alert alert-danger'>
                            No tienes permisos de ingresar, el administrador debe activar la opción
                        </div>";
                }
            } else {

                echo "<br><br><div class='alert alert-danger'>Error al ingresar vuelve a intentarlo</div>";
            }
            //}
        }
    }

    public static function ctrAgregarUsuario($data)
    {
        $tabla = "usuarios";

        $respuestaProducto = UsuariosModel::mdlAgregarUsuario($tabla, $data);

        if ($respuestaProducto["success"] == true) {
            $idUsuario = $respuestaProducto["id"];
            if (isset($data["foto"])) {
              $archivo = $data["foto"];
              if ($archivo) {
                $carpeta = "../upload/users/usuarioImg_" . $idUsuario . "/";
                if (!file_exists($carpeta)) {
                  mkdir($carpeta, 0777, true);
                }
                if (isset($data["foto"]) && $data["foto"]["error"] == 0) {
                  date_default_timezone_set('America/Mexico_City');
                  $fecha = date('Y-m-d H:i:s');
                  if (move_uploaded_file($data["foto"]["tmp_name"], $carpeta . $data["foto"]["name"])) {
                    $url = 'upload/users/usuarioImg_' . $idUsuario . '/' . $data["foto"]["name"];
                    $tabla = "fotos_usuarios";

                    $datos = array(
                      "url" =>  $url,
                      "idUsuario" => $idUsuario,
                      "fecha" => $fecha,
                    );
                    //require_once "../database/fotosEmbarque.model.php";
                    $foto = new UsuariosModel();
                    $respuesta2 = $foto->mdlAgregarFotoUsuario($tabla, $datos);
                    //print_r($respuesta);
    
                    if ($respuesta2 == "ok") {
                    #print_r("entro");exit();
                      $resp = array(
                        "success" => true,
                        "msg" => "ok",
                        "data" => $respuestaProducto
                      );
                    } else {
                      $resp = array(
                        "success" => false,
                        "msg" => "no",
                      );
                    }
                    return $resp;
                  }
                }
                } else {
                    $resp = array(
                    "success" => true,
                    "msg" => "ok",
                    );
                }
            }
    
            $resp = array(
              "success" => true,
              "msg" => "ok",
              "data" => $respuestaProducto
            );
          }
        return $resp;
    }

    /**
     * Get users or user
     */
    public static function ctrMostrarUsuarios($item, $valor)
    {

        $tabla = "usuarios";

        $respuesta = UsuariosModel::mdlMostrarUsuarios($tabla, $item, $valor);

        return $respuesta;
    }


       /**
     * Get user by id
     */
    public static function ctrCategoriaRolController($item, $valor)
    {

        $tabla = "roles";

        $respuesta = UsuariosModel::mdlCategoriaRol($tabla, $item, $valor);

        return $respuesta;
    }

     /**
     * Editar usuario por id 
     */

    public static function ctrEdit($data)
    {
      if(!empty($data)){

          $tabla = "usuarios";
          $respuestaActualizar = UsuariosModel::mdlEditarUsuario($tabla, $data);
            #var_dump($respuestaActualizar);
          if ($respuestaActualizar == "ok") {
            $idUsuario = $data["idUsuario"];
            
            #var_dump($id_fotos);
            //var_dump($data["idFotosUsuarios"]);exit();
            if (isset($data["foto"])) {
              $id_fotos = $data["idFotosUsuarios"];
              
              $archivo = $data["foto"];

              if ($id_fotos != "" || $id_fotos != null) {
                $foto = new UsuariosModel();
                $eliminarRes = $foto->mdlEliminarImg($tabla, $id_fotos);
              }

              if ($archivo) {
                $carpeta = "../upload/users/usuarioImg_" . $idUsuario . "/";
                if (!file_exists($carpeta)) {
                  mkdir($carpeta, 0777, true);
                }
                if (isset($data["foto"]) && $data["foto"]["error"] == 0) {
                  date_default_timezone_set('America/Mexico_City');
                  $fecha = date('Y-m-d H:i:s');
                  if (move_uploaded_file($data["foto"]["tmp_name"], $carpeta . $data["foto"]["name"])) {
                    $url = 'upload/users/usuarioImg_' . $idUsuario . '/' . $data["foto"]["name"];
                    $tabla = "fotos_usuarios";
                    //var_dump($url_pdf);
                    $datos = array(
                      "url" =>  $url,
                      "idUsuario" => $idUsuario,
                      "fecha" => $fecha,
                    );
                    
                        #var_dump($eliminarRes);
                        //require_once "../database/fotosEmbarque.model.php";
                    $foto = new UsuariosModel();
                    $tablaFotos = "fotos_usuarios";
                    $respuesta2 = $foto->mdlAgregarFotoUsuario($tablaFotos, $datos);
                    //print_r($respuesta);
    
                    if ($respuesta2 == "ok") {
                    #print_r("entro");exit();
                      $resp = array(
                        "success" => true,
                        "msg" => "ok",
                        "data" => $respuestaActualizar
                      );
                    } else {
                      $resp = array(
                        "success" => false,
                        "msg" => "no",
                      );
                    }
                
                    return $resp;
                  }
                }
                } else {
                    $resp = array(
                    "success" => true,
                    "msg" => "ok",
                    );
                }
            }
    
            $resp = array(
              "success" => true,
              "msg" => "ok",
              "data" => $respuestaActualizar
            );
          }
            $resp = array(
              "success" => true,
              "msg" => "ok",
            );
          return $resp;
          }
        
    }

    public static function ctrEliminarUsuario($data)
    {
      if(!empty($data)){

          $tabla = "usuarios";
          $respuestaEliminar = UsuariosModel::mdlEliminarUsuario($tabla, $data);
            #var_dump($respuestaActualizar);
          if ($respuestaEliminar == "ok") {
            $idUsuario = $data["idUsuario"];
            
            #var_dump($id_fotos);
            //var_dump($data["foto"]);exit();
            if (isset($data["foto"])) {
              $id_fotos = $data["idFotosUsuarios"];
              
              $archivo = $data["foto"];

              if ($id_fotos != "" || $id_fotos != null) {
                $foto = new UsuariosModel();
                $eliminarRes = $foto->mdlEliminarImg($tabla, $id_fotos);
              }
            }
    
            $resp = array(
              "success" => true,
              "msg" => "ok",
              "data" => $respuestaEliminar
            );
          }
            $resp = array(
              "success" => true,
              "msg" => "ok",
            );
          return $resp;
          }
        
    }


    public static function ctrInfoUserById($item, $valor)
    {
        $tabla = "usuarios";
        $respuesta = UsuariosModel::mdlInfoUserById($tabla, $item, $valor);
        return $respuesta;
    }

    



}
