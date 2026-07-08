@props(['title' => 'ShopWave Marketplace'])

@extends('layouts.app', ['title' => $title])

@section('content')
    {{ $slot }}
@endsection
