<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
   return"ciao "
.  $user->name;

     
    }
    public function profile()
    {
        return "pagina profilo";
    }
    
}
