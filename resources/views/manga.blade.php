@extends('layouts.master')

@section('title', $manga->title)

@section('content')
<div class="container mt-4">
    <!-- Manga Header Section -->
    <div class="row mb-5">
        <!-- Cover Image -->
        <div class="col-md-4" style="display: flex; ">
            <div class="manga-cover-container shadow-lg">
                <img src="{{url($manga->cover_image) }}" alt="{{ $manga->title }} Cover" class="img-fluid rounded">
                <div class="rating-badge">
                    <span class="badge bg-warning text-dark">★{{$manga->rate}}</span>
                </div>
            </div>
            
           
        </div>
        
        <!-- Manga Info -->
        <div class="col-md-8">
            <h1 class="display-4">{{ $manga->title }}</h1>
            <h4 class="text-muted">{{ $manga->author }}</h4>
            
            <div class="d-flex flex-wrap gap-2 my-3">
                <span class="badge bg-primary">{{$manga->category}}</span>
                
            </div>

            @php
               if ($manga->status == 'ended') {
                  $T=100;
               } elseif ($manga->status == 'continue') {
                  $T=50;
                
               }else {
                    $T=25;
               }
             @endphp
            <div class="mb-4">
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar bg-info" style="width: {{$T}}%"></div>
                </div>
                <small class="text-muted">{{$T}}% completed ({{$manga->status}})</small>
            </div>
            
            <div class="manga-description">
                {{$manga->description}}
            </div>
            
            <div class="d-flex gap-3 mt-4">
               
                <div class="text-center">
                    <div class="h4 mb-0">{{$manga->release_date}}</div>
                    <small class="text-muted">Published</small>
                </div>
            </div>
        </div>
    </div>




   
    
    <!-- Chapter List Section -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Chapters</h2>
                <div class="dropdown" >
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="chapterSortDropdown" data-bs-toggle="dropdown">
                        <i class="bi bi-filter"></i> Sort by
                    </button>
                    <ul class="dropdown-menu" >
                        <li><a class="dropdown-item" href="?sort=desc">Newest First</a></li>
                        <li><a class="dropdown-item" href="?sort=asc" >Oldest First</a></li>
                    </ul>
                </div>
            </div>
            

            
            <div class="list-group chapter-list">
                <!-- Chapter Item -->
                @foreach ( $manga->chapters  as $chapter) 
                <a href="{{url($chapter->link)}}" class="list-group-item list-group-item-action">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1">Chapter {{$chapter->chapter_number}}: {{$chapter->title}}</h5>
                        <small>{{$chapter->release_date}}</small>
                    </div>
                </a>
                
                @endforeach
                
            </div>
            


            <nav aria-label="Chapter pagination" class="mt-4">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1">Previous</a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
    
   
</div>


<style>
    .manga-cover-container {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
    }
    
    .rating-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 1.1rem;
    }
    
    .manga-description {
        background-color: #f8f9fa;
        padding: 1.5rem;
        border-radius: 8px;
        border-left: 4px solid #0d6efd;
    }
    
    .chapter-list {
        border-radius: 8px;
        overflow: hidden;
    }
    
    .chapter-list a:hover {
        background-color: #f8f9fa;
    }
    
    .recommendation-card {
        transition: transform 0.3s ease;
        height: 100%;
    }
    
    .recommendation-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .recommendation-card img {
        height: 250px;
        object-fit: cover;
    }
</style>



@endsection