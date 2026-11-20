@extends('layouts.admin')

@section('title', 'Menu Baru')
@section('heading', 'Menu baru')
@section('subheading', 'Tambahkan menu beserta harga dan fotonya.')

@section('content')
    @include('admin.menus._form', ['menu' => $menu, 'categories' => $categories])
@endsection
