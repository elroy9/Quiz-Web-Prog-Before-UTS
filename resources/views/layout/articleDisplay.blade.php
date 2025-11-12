<div class = "articleCollection">

    <div class ="col-4">
        <img src="{{ asset('img/'.$article->image)}}" alt="article">
    </div>
    <div class ="col-6">
        <h4>{{$article->title}}</h4>
        <h6>{{$article->date}}</h6>

        <p>{{Str::limit($article->content,180)}}</p>

        <div class="text-end">
            <a href ="{{route('edufun.detailpage',['id'=>$article->id]) }}">Read More</a>
        </div>

    </div>

</div>