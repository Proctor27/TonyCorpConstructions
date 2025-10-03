<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceModel;
class ServiceController extends Controller
{
    public function Serve(){
         $result = ServiceModel::get();
         return $result;
    }
}
