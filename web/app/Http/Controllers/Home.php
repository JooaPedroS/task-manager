<?php
namespace App\Http\Controllers;

class Home extends Controller
{
    public function index()
    {

        $data = [
            'title' => 'Main Page',
        ];
        return view('pages.home.index', $data);
    }

}