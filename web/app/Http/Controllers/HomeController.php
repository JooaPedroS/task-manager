<?php
namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Main Page',
        ];
        return view('pages.home.index', $data);
    }

}