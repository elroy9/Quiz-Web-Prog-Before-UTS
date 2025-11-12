@extends('layout.master')
@section('title','Category')
@section('categoryactive','active')


@section('content')

    <div class="col-3">
        <h1>
            {{$category}}
        </h1>
    </div>

    @foreach($articles as $article)
        @include('layout.articleDisplay',['article'=>$article])
    @endforeach



@endsection