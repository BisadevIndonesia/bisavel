@extends('layouts.public')

@section('title', 'Home')

@php
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'Bisadev',
        'url' => 'https://bisadev.id',
        'logo' => 'https://bisadev.id/logo-laravel-react-inertia.png',
    ];
@endphp


@push('head')
    <script type="application/ld+json">
        {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
@endpush
    

@section('content')
    {{-- Hero Section --}}
    <x-home.hero-section :laravel-version="$laravelVersion" :react-version="$reactVersion" />

    {{-- Feature Section --}}
    <x-home.feature-section />

    {{-- Why Section --}}
    <x-home.why-section />

    {{-- CTA Section --}}
    <x-home.cta-section />
@endsection
