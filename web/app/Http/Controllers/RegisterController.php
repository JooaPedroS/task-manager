<?php
namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequests;
use App\Models\User;

class RegisterController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'New Account',
        ];
        return view('pages.auth.register', $data);
    }

    public function store(RegisterRequests $request)
    {
        // $data = [
        //     'name' => $request->input('name'),
        //     'email' => $request->input('email'),
        //     'password' => $request->input('password'),
        // ];

        // return redirect('/')
        // ->with('success','User Register Successful');

         User::create($request->validated());

        return redirect('/')->with('success', 'Usuário cadastrado com sucesso!');
    }
}
