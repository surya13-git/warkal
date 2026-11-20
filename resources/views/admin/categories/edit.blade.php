@extends('layouts.admin')

@section('title', 'Ubah Kategori')
@section('heading', 'Ubah kategori')
@section('subheading', $category->name)

@section('content')
    @include('admin.categories._form', ['category' => $category])
@endsection
