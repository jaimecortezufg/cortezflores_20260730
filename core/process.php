<?php

$hosts_aceptados = array('localhost','127.0.0.1','192.168.165.16');
$metodo_aceptado = "POST";
$usuario_correcto = base64_encode(hash("sha1","Admin"));
$password_correcto = base64_encode(hash("sha1","Admin"));
$txt_usuario = ((isset($_POST["txt_usuario"])) ? $_POST["txt_usuario"] : null);
$txt_password = ((isset($_POST["txt_password"])) ? $_POST["txt_password"] : null);
$token = "";

if(in_array($_SERVER["HTTP_HOST"],$hosts_aceptados)){
    //LA DIRECCIÓN IP ESTÁ DENTRO DE LAS AUTORIZADAS
    if($_SERVER["REQUEST_METHOD"]== $metodo_aceptado){
        //EL MÉTODO ENVIADO DESDE EL FORMULARIO ES CORRECTO (GET/POST)
        if(isset($txt_usuario) && !empty($txt_usuario)){
            //EL CAMPO DE USUARIO NO VIENE VACÍO
            if(isset($txt_password) && !empty($txt_password)){
                //EL CAMPO DE CONTRASEÑA NO VIENE VACÍO
                if($txt_usuario == $usuario_correcto){
                    //EL VALOR DEL USUARIO QUE VIENE DEL FORMULARO ES EL CORRECTO
                    if($txt_password == $password_correcto){
                        //EL VALOR DE LA CONTRASEÑA QUE VIENE DEL FORMULARO ES EL CORRECTO
                        $ruta = "welcome.php";
                        $msg = "";
                        $codigo_estado = 200;
                        $texto_estado = "OK";
                        list($usec,$sec) = explode(' ',microtime());
                        $token = base64_encode(date("Y-m-d H:i:s",$sec).substr($usec,1));
                    }else{
                        // NO COINCIDEN LOS VALORES DE LA CONTRASEÑA CON EL CORRECTO
                        //EL VALOR DE LA CONTRASEÑA QUE VIENE DEL FORMULARO ES EL CORRECTO
                        $ruta = "";
                        $msg = "La contraseña no es correcta";
                        $codigo_estado = 401;
                        $texto_estado = "Unauthorized";
                        $token = "";
                    }
                }else{
                    //NO COINCIDEN LOS VALORES DEL USUARIO CON EL CORRECTO
                    // EL VALOR DEL CAMPO DE USUARIO QUE VIENE DEL FORMULARIO NO ES EL AUTORIZADO
                    $ruta = "";
                    $msg = "El usuario no es el correcto";
                    $codigo_estado = 401;
                    $texto_estado = "Unauthorized";
                    $token = "";
                }
            }else{
                //EL CAMPO DE LA CONTRASEÑA ESTÁ VACÍO O NO EXISTE EN MEMORIA
                $ruta = "";
                $msg = "El campo de la contraseña no debe quedar vacío";
                $codigo_estado = 412;
                $texto_estado = "Precondition Failed";
                $token = "";
            }    
        }else{
            //EL CAMPO DEL USUARIO ESTÁ VACIO O NO EXISTE EN MEMORIA
            $ruta = "";
            $msg = "El campo de usuario no debe quedar vacío";
            $codigo_estado = 412;
            $texto_estado = "Precondition Failed";
            $token = "";
        }
    }else{
        //EL FORMULARIO ENVIÓ UNA PETICIÓN DE TIPO DIFERENTE A GET O POST (EL AUTORIZADO ES POST)
        $ruta = "";
        $msg = "El método HTTP no es permitido";
        $codigo_estado = 405;
        $texto_estado = "Method Not Allowed";
        $token = "";
    }
}else{
    // LA DIRECCIÓN IP NO ESTÁ AUTORIZADA
    $ruta = "";
    $msg = "La dirección IP no está permitida";
    $codigo_estado = 403;
    $texto_estado = "Forbidden";
    $token = "";
}

$arreglo_respuesta = array(
    "status" => ((intval($codigo_estado) == 200 ) ? "success" : "error"),
    "error" => (    (intval($codigo_estado) == 200 )      ?      ""        :     array("code"=> $codigo_estado,"message"=>$msg)        ),
        //                        ¿¿                            true                            false
    "data" => array(
        "url" => $ruta,
        "token" => $token 
    ),
    "count" => 1
);

header("HTTP/1.1 ".$codigo_estado." ".$texto_estado);
header("Content-Type: application/json");
echo(json_encode($arreglo_respuesta));
?>