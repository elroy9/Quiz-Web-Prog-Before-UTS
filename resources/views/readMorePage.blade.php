@extends('layout.master')
@section('title','Read More')
@section('categoryactive','active')

@section('content')

    <div class="col-3">
        <h4>{{$article->category}}</h4>
    </div>
    <div>
        <img src="{{asset('image/'. $article->image)}}">
    </div>
    <div>
        
        <h6>{{ $article->date }} | By: {{ $article->writer->name }}</h6>

        <div>
            {{$article->content}}
        </div>
    </div>


@endsection