<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CareerController extends Controller
{

 private $prefix = 'frontend.';
    private $folder = 'careers.';


    //Index Function
    public function index(){

    return view($this->prefix.$this->folder.'index');
    }
}
