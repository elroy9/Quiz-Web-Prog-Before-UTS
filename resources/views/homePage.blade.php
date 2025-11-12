@extends('layout.master')
@section('title','Home Page')
@section('homeactive','active')

@section('content')
    <div>
        <img src="{{ asset('image/homePage(1).png')}}" alt="online learn">
    </div>

    @foreach($articles as $article)
        @include('layout.articleDisplay',['article'=> $article])
    @endforeach
@endsection
