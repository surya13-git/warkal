@extends('layouts.admin')

@section('title', 'Ubah Akun Admin')
@section('heading', 'Ubah akun admin')
@section('subheading', $account->name)

@section('content')
    @include('admin.accounts._form', ['account' => $account])
@endsection
