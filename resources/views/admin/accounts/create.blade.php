@extends('layouts.admin')

@section('title', 'Akun Admin Baru')
@section('heading', 'Akun admin baru')
@section('subheading', 'Buat akses untuk pengelola kedai.')

@section('content')
    @include('admin.accounts._form', ['account' => $account])
@endsection
