<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
   public function index(){

    echo "i'm inside the app";
   
    }

    public function newNote(){

        echo "I'm am creating a new note";

    }
}
