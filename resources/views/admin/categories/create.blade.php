@extends('layouts.admin')

@section('title', 'Kategori Baru')
@section('heading', 'Kategori baru')
@section('subheading', 'Tambahkan kategori untuk mengelompokkan menu.')

@section('content')
    @include('admin.categories._form', ['category' => $category])
@endsection
