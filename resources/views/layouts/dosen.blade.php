@extends('layouts.app')

@section('sidebar')
    @include('layouts.partials.sidebar-dosen')
@endsection

@section('content')
    @yield('dosen-content')
@endsection
