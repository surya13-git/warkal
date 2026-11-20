@extends('layouts.admin')

@section('title', 'Unggah Foto')
@section('heading', 'Unggah foto')
@section('subheading', 'Tambahkan satu foto ke galeri.')

@section('content')
    @include('admin.galleries._form', ['gallery' => $gallery])
@endsection
