@extends('layouts.master')

@section('title', 'Manga Home')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Categories</h1>
    
    <div class="row">
        <!-- Action Category -->
        <div class="col-md-4 mb-4">
            <div class="card category-card">
                <a href="{{ route('action') }}">
                    <img src="images/categories/Action.jpg" class="card-img-top" alt="Action Manga">
                    <div class="card-body">
                        <h5 class="card-title text-center">Action</h5>
                    </div>
                </a>
            </div>
        </div>
        
        <!-- Romance Category -->
        <div class="col-md-4 mb-4">
            <div class="card category-card">
                <a href="{{ route('romance') }}">
                    <img src="images/categories/Romance.jpg" class="card-img-top" alt="Romance Manga">
                    <div class="card-body">
                        <h5 class="card-title text-center">Romance</h5>
                    </div>
                </a>
            </div>
        </div>
        
        <!-- Adventure Category -->
        <div class="col-md-4 mb-4">
            <div class="card category-card">
                <a href="{{ route('adventure')}}">
                    <img src="images/categories/Adventure.jpg" class="card-img-top" alt="Adventure Manga">
                    <div class="card-body">
                        <h5 class="card-title text-center">Adventure</h5>
                    </div>
                </a>
            </div>
        </div>
        
        <!-- Comedy Category -->
        <div class="col-md-4 mb-4">
            <div class="card category-card">
                <a href="{{ route('comedy') }}">
                    <img src="images/categories/Comedy.jpg" class="card-img-top" alt="Comedy Manga">
                    <div class="card-body">
                        <h5 class="card-title text-center">Comedy</h5>
                    </div>
                </a>
            </div>
        </div>
        
        <!-- Horror Category -->
        <div class="col-md-4 mb-4">
            <div class="card category-card">
                <a href="{{ route('horror') }}">
                    <img src="images/categories/Horror.jpg" class="card-img-top" alt="Horror Manga">
                    <div class="card-body">
                        <h5 class="card-title text-center">Horror</h5>
                    </div>
                </a>
            </div>
        </div>
        
        <!-- Fantasy Category -->
        <div class="col-md-4 mb-4">
            <div class="card category-card">
                <a href="{{ route('fantasy')}}">
                    <img src="images/categories/Fantasy.jpg" class="card-img-top" alt="Fantasy Manga">
                    <div class="card-body">
                        <h5 class="card-title text-center">Fantasy</h5>
                    </div>
                </a>
            </div>
        </div>
    </div>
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