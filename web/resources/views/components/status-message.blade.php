@php
    $styles = [
        'success' => 'border-green-300 bg-green-50 text-green-800',
        'error'   => 'border-red-300 bg-red-50 text-red-800',
        'warning' => 'border-amber-300 bg-amber-50 text-amber-800',
        'status'  => 'border-blue-300 bg-blue-50 text-blue-800',
    ];
@endphp

@foreach ($styles as $type => $classes)
    @if (session()->has($type))
        <div role="alert" class="mb-4 rounded-lg border px-4 py-3 {{ $classes }}">
            {{ session($type) }}
        </div>
    @endif
@endforeach

@if ($errors->any())
    <ul role="alert" class="mb-4 list-inside list-disc rounded-lg border px-4 py-3 {{ $styles['error'] }}">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif