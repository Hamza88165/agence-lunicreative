@extends('layouts.public')

@section('title', config('agence.seo.home.title'))
@section('meta_description', config('agence.seo.home.description'))
@section('meta_keywords', config('agence.seo.home.keywords'))
@section('og_title', config('agence.seo.home.og_title'))

@section('content')

    {{-- 1. Hero Slider --}}
    @include('public.home._hero', ['slider' => $slider])

    {{-- 2. Stats --}}
    @include('public.home._stats')

    {{-- 3. Services --}}
    @include('public.home._services', ['services' => $services])

    {{-- 4. Réalisations aperçu --}}
    @include('public.home._realisations', ['realisations' => $realisations])

    {{-- 5. Valeurs --}}
    @include('public.home._valeurs', ['valeurs' => $valeurs])

    {{-- 6. Clients carousel --}}
    @include('public.home._clients', ['clients' => $clients])

    {{-- 7. CTA final --}}
    @include('public.home._cta')

@endsection