@extends('layouts.app')

@section('title', $title)

@section('content')
    <section class="rounded-xl border border-slate-200 bg-white p-8">
        <h1 class="text-3xl font-bold tracking-tight">{{ $title }}</h1>
        <p class="mt-2 text-slate-600">Organize suas tarefas em um só lugar.</p>
    </section>
@endsection