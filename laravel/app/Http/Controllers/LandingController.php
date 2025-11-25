<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class LandingController extends Controller
{
    public function index()
    {
        return view("landing.index");
    }

    public function uudised()
    {
        $posts = Post::all()->reverse();
        return view("landing.uudised", compact("posts"));
    }

    public function queue()
    {
        return view("landing.queue");
    }

    public function esinejad()
    {
        return view("landing.esinejad");
    }

    public function meeskond()
    {
        return view("landing.meeskond");
    }
    
    public function galerii()
    {
        return view("landing.galerii");
    }

    public function he()
    {
        return view("landing.he");
    }

    public function mtu()
    {
        return view("landing.mtu");
    }

    public function kkk()
    {
        return view("landing.kkk");
    }

    public function paevajuht()
    {
        return view("landing.paevajuht");
    }

}
