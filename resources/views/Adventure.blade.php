@extends('layouts.master')
@section('title', 'Adventure Manga')

@section('content')

<div class="row">
       @foreach ($adventureMangas as $manga ) 
           
  
        <div class="col-md-4 mb-4">
            <div class="card category-card">
                <a href="{{ route('manga.show',$manga->id) }}">
                    <img src="{{url($manga->cover_image)}}" class="card-img-top" alt="Action Manga">
                    
                    <div class="card-body">
                        <h5 class="card-title text-center">{{$manga->title}}</h5>
                    </div>
                </a>
            </div>
        </div>
        @endforeach
 </div>
 
 <style>
    .category-card {
        transition: transform 0.3s ease;
    }
    .category-card:hover {
        transform: scale(1.03);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .category-card a {
        text-decoration: none;
        color: inherit;
    }
    .category-card img {
        height: 200px;
        object-fit: cover;
    }
</style>




@endsection