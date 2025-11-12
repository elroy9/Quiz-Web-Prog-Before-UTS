@extends('layout.master')
@section('title','writersPage')
@section('writersactive','active')

@section('content')

    <h1>Our Writer</h1>
    @foreach($writers as $writer)

        <div class="col-6 text-center">

                <a href="{{ route('edufun.writerdetail', ['id' => $writer->id]) }}"
                    style="text-decoration: none; color:black">
                    <img width="400px" height="400px" src="{{ asset('img/' . $writer->image) }}" alt=""
                        style="border-radius: 50%">

                    <h4>{{ $writer->name }}</h4>
                    <p>{{ $writer->description }}</p>
                </a>

        </div>
    @endforeach

@endsection