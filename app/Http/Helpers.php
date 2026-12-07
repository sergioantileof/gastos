<?php
namespace App\Http;

use Illuminate\Foundation\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validations\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class Helpers
{


    public static function addPeriodo($PeriodoInicial, $Tiempo){

        return date("Y-m-01", strtotime($PeriodoInicial. "+ " . $Tiempo . " month"));

    }

    public static function distruyeGasto($Total, $Porcentaje, $Obligatorio = false){

        $totalCalculado = 0;
        $Total = $Total;
        $PorcentajeFactor = ($Porcentaje/100);

        if( ( empty($Porcentaje) ) && ($Porcentaje == 0) ){
            $totalCalculado = 0;
        }

        if( ( !empty($Porcentaje) ) && ($Porcentaje > 100) ){
            $totalCalculado = $Total;
        }

        if( ( !empty($Porcentaje) ) && ($Porcentaje <= 100) ){
            $totalCalculado = ceil($Total * $PorcentajeFactor);
        }

        return $totalCalculado;

    }

    public static function Visita($ProductoId, $CategoriaId, $Ip, $Navegador, $Equipo, $Email, $UserId, $Ruta, $Url)
    {

        try{
        
            DB::table('visitas')->insert([
                'producto_id' => $ProductoId,
                'categoria_id' => $CategoriaId,
                'ip' => $Ip,
                'navegador' => $Navegador,
                'equipo' => $Equipo,
                'email' => $Email,
                'user_id' => $UserId,
                'ruta' => $Ruta,
                'url' => $Url,
                'created_at' => date('Y-m-d H:i_s'),
                'updated_at' => date('Y-m-d H:i_s')
            ]);

        }catch(\Throwable $e){

            // Antes: catch(Exception) sin "\" no capturaba nada y $e->message() no existe.
            report($e);

        }

    }

    public static function Ip(){

        // request()->ip() respeta la configuración de TrustProxies.
        $result = request()->ip();

        return $result;
         
    }

    public static function Navegador(){

        $user_agent = (string) request()->userAgent();
        
        $navegador = "no detectado";

            if(strpos($user_agent, 'MSIE') !== FALSE){
        
                $navegador = 'Internet Explorer';
        
            }elseif(strpos($user_agent, 'Edge') !== FALSE){
        
                $navegador = 'Microsoft Edge';
        
            }elseif(strpos($user_agent, 'Trident') !== FALSE){

                $navegador = 'Internet Explorer';

            }elseif(strpos($user_agent, 'Opera Mini') !== FALSE){

                $navegador = 'Opera Mini';

            }elseif(strpos($user_agent, 'Opera') || strpos($user_agent, 'OPR') !== FALSE){

                $navegador = 'Opera';

            }elseif(strpos($user_agent, 'Firefox') !== FALSE){

                $navegador = 'Mozilla Firefox';

            }elseif(strpos($user_agent, 'Chrome') !== FALSE){

                $navegador = 'Google Chrome';

            }elseif(strpos($user_agent, 'Safari') !== FALSE){
            
                $navegador = 'Safari';

            }

        return $navegador;

    }

}