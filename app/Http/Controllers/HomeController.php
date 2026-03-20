<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
//    public function __construct()
//    {
//        $this->middleware('auth');
//    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        //return view('web.pagina.sobremi');
		return view('auth.login');
    }

    public function portafolio()
    {
        return view('web.pagina.portafolio');
    }  

    public function trayectoria()
    {
        return view('web.pagina.trayectoria');
    }

    public function logro($cargo = NULL )
    {
        return view('web.pagina.logro')->with('cargo', $cargo);
    } 

    public function estudio()
    {
        return view('web.pagina.estudio');
    }      

    public function blog()
    {
        return view('web.pagina.blog');
    }  

    public function contacto()
    {
        return view('web.pagina.contacto');
    }  

}
