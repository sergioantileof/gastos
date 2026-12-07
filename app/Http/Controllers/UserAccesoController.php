<?php

namespace App\Http\Controllers;

use Validator;
use App\Http\Helpers;
use App\Models\UserAcceso;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validations\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\UserAccesoRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class UserAccesoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        
        $datos = UserAcceso::leftJoin("users", "users.id", "user_accesos.user_invitado_id")
                        ->leftJoin("estados", "estados.id", "user_accesos.estado_id")
                        ->select(
                                    "user_accesos.*"
                                    ,"users.name"
                                    ,"users.apellido"
                                    ,"users.email"
                                    ,"estados.descripcion as estado_descripcion"
                                )
                        ->where("user_id", "=", $user->id)
                        ->get();

        return view('admin.usuarioacceso.index')->with('datos', $datos)->with('user', $user);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = Auth::user();
        
        return view('admin.usuarioacceso.create')->with('user', $user);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserAccesoRequest $request)
    {

        $email = $request['user_invitado_id'];

        $user = User::where("users.email", "=", $email)->first();

        if( $user ){

            $user_invitado_id = $user->id;

            if( $user_invitado_id === Auth::id() ){
                Session::flash('mensaje','No puedes invitarte a ti mismo');
                return redirect('usuarioacceso/create');
            }

            $existeInvitado = UserAcceso::where("user_invitado_id", "=", $user_invitado_id)->first();

            if( !$existeInvitado ){
            
                UserAcceso::insert([
                    'user_id' => Auth::id(),
                    'user_invitado_id' => $user_invitado_id,
                    'campo' => $request['campo'],
                    'estado_id' => $request['estado_id'],
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')               
                ]);

                Session::flash('mensaje','Se ha agregado un nuevo Usuario Invitado: ' . $request['user_invitado_id']);
                return redirect('usuarioacceso'); 
            
            }else{
    
               Session::flash('mensaje','El usuario ' . ucwords($email) . ' ya está configurado');
               return redirect('usuarioacceso/create');
    
            }


        }else{

            Session::flash('mensaje','El usuario ' . ucwords($email) . ' no está registrado en el sistema. Primero debe registrarse y posteriormente podrás asignarlo a tus invitados');
            return redirect('usuarioacceso/create');

        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\UserAcceso  $userAcceso
     * @return \Illuminate\Http\Response
     */
    public function show(UserAcceso $userAcceso)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\UserAcceso  $userAcceso
     * @return \Illuminate\Http\Response
     */
    public function edit(UserAcceso $userAcceso)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\UserAcceso  $userAcceso
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, UserAcceso $userAcceso)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\UserAcceso  $userAcceso
     * @return \Illuminate\Http\Response
     */
    public function destroy(UserAcceso $userAcceso)
    {
        //
    }
}
