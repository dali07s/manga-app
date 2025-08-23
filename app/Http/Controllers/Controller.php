<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Manga;
use Error;
use Illuminate\Console\View\Components\Alert;


class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function show_home_page()
    {
        return view('home');
    }
    
 // =====================================================
    public function showaction()
    {
        $actionMangas = Manga::where('category', 'Action')->get();
        return view('Action',[
            'actionMangas' => $actionMangas
        ]);
    }

 // =======================================================
    public function showromance()
    {
        $romanceMangas = Manga::where('category', 'Romance')->get();
        return view('Romance',[
            'romanceMangas' => $romanceMangas
        ]);
    }

// ==========================================================

    public function showadventure()
    {
        // Fetch all mangas in the Adventure category
        $adventureMangas = Manga::where('category', 'Adventure')->get();
        return view('Adventure', [
            'adventureMangas' => $adventureMangas
        ]);
    }

// =============================================================
    public function showcomedy()
    {
        $comedyMangas = Manga::where('category', 'Comedy')->get();
        return view('Comedy',[
            'comedyMangas' => $comedyMangas
        ]);
    }

// =============================================================

    public function showhorror()
    {
        $horrorMangas = Manga::where('category', 'Horror')->get();
        return view('Horror',[
            'horrorMangas' => $horrorMangas
        ]);
    }

// =======================================================
    public function showfantasy()
    {
        $fantasyMangas = Manga::where('category', 'Fantasy')->get();
        return view('Fantasy',[
            'fantasyMangas' => $fantasyMangas
        ]);
    }
// ============================================================
    public function showManga(Request $request,$id){
       
        $sort = $request->input('sort', 'desc'); // Default to descending order if not specified
        $manga = Manga::with(['chapters' => function($query) use ($sort) {
        $query->orderBy('release_date', $sort);
    }])->find($id);
        
        
        return view('manga', ['manga' => $manga]);
    }

    // ===========================================================
    public function search(Request $request)
    {
        $sort = $request->input('sort', 'asc'); // Default to descending order if not specified

        $search = $request->input('search');

        $manga = Manga::where('title','like',"%{$search}%")->first();

       if (!$manga) {
        return "not found";
       }

        return view('manga', ['manga' => $manga]);
    }
    // ===========================================================
     
    // public function sortChaptersByDesc($id)
    // {

    //     $manga = Manga::with('chapters')->find($id);
    //     $sortedChapters = $manga->chapters->sortByDesc('release_date')->values();
        
    //     return view('manga', ['manga' => $manga, 'chapters' => $sortedChapters]);
        
    // }

    // public function sortChaptersByAsc($id)
    // {
    //     $manga = Manga::with('chapters')->find($id);
    //     $sortedChapters = $manga->chapters->sortBy('release_date')->values();
        
    //     return view('manga', ['manga' => $manga, 'chapters' => $sortedChapters]);
    // }

    // ===========================================================
}
