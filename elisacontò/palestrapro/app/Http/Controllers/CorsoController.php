<?php

namespace App\Http\Controllers;
use App\Models\Corso;

use Illuminate\Http\Request;

class CorsoController extends Controller
{
    public function index(){

      $corsi = Corso::all();  
      return view('corsi.index', ['corsi'=>$corsi]);

    } 
}
