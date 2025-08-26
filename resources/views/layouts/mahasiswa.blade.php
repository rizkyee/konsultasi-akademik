@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('sidebar')
    @include('layouts.partials.sidebar-mahasiswa')
@endsection

@section('content')
    @yield('mahasiswa-content')
@endsection
