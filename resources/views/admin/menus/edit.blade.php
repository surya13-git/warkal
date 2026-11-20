@extends('layouts.admin')

@section('title', 'Ubah Menu')
@section('heading', 'Ubah menu')
@section('subheading', $menu->name)

@section('content')
    @include('admin.menus._form', ['menu' => $menu, 'categories' => $categories])
@endsection
