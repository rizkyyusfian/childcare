@extends('dashboards.employees.layouts.employee-dash-layout')
@section('title','Dashboard')

@section('content')

<section class="p-3">
    <h1>Pengasuhan harian</h1>
    <a class="btn btn-primary" href="{{ url('/employee/child') }}">Daftar anak</a>
    <a class="btn btn-primary" href="{{ url('/employee/attendance') }}">Kehadiran</a>
</section>

@endsection