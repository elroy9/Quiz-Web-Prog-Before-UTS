@extends('layout.master')
@section('title', 'Writer\'s Articles')
@section('writeractive', 'active')

@section('content')

    <div class="row justify-content-start mt-5">
        <div class="col-2 justify-content-end">
            <img width="200px" height="200px" src="{{ asset('img/' . $writer->image) }}" alt=""
                style="border-radius: 50%">
        </div>
        <div class="col-5">
            <h4>{{ $writer->name }}</h4>
            <p>{{ $writer->description }}</p>
        </div>
    </div>

    @foreach ($articles as $article)
        @include('layout.articleDisplay', ['article' => $article])
    @endforeach

@endsection`