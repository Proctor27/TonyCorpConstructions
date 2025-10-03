<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SiteInfo;
class SiteInfoController extends Controller
{
    public function SiteInfo(){
         $result = SiteInfo::get();
         return $result;
    }
}
