<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Projectse;
class ProjectController extends Controller
{
    public function Project(){
         $result = Projectse::get();
         return $result;
    }
}
