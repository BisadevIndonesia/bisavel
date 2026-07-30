@extends('layouts.docs')

@section('content')

@section('content')
    <article class="prose prose-zinc max-w-none">

        <!-- Render HTML string (nanti didapat dari Markdown parser) -->
        {!! $content !!}
    </article>
@endsection
