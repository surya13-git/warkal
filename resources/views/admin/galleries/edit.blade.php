@extends('layouts.admin')

@section('title', 'Ubah Foto')
@section('heading', 'Ubah foto')
@section('subheading', $gallery->title ?: 'Foto galeri')

@section('content')
    @include('admin.galleries._form', ['gallery' => $gallery])
@endsection
