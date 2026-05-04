@extends('layouts.user')

@section('content')
    <h1 class="text-4xl md:text-5xl font-extrabold mb-4 mt-10 ml-10 drop-shadow-lg">
        Selamat datang, {{ auth()->user()->name }}!
    </h1>
    <h5 class="text-lg md:text-xl font-medium opacity-90 ml-10">
        Ayo sewa lapangan dan jadi juara 🏆
    </h5>
@endsection
