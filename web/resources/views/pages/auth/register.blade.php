@extends('layouts.app')

@section('title', $title)

@section('content')
    <section class="rounded-xl border border-slate-200 bg-white p-8">
        <h1 class="text-3xl font-bold tracking-tight">{{ $title }}</h1>
        <form action="{{ route('register.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Username</label>
                <input type="text" required name="name" value="{{ old('name') }}" placeholder="Your username">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" required name="email" value="{{ old('email') }}" placeholder="Your best E-mail">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" required name="password" placeholder="A secure Password">
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" required name="password_confirmation" placeholder="Confirm your password">
            </div>
            <button type="submit">Cadastrar</button>
        </form>
    </section>
@endsection