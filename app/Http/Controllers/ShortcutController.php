<?php

namespace App\Http\Controllers;

use App\Models\Shortcut;
use Illuminate\Foundation\Auth\User;
use Illuminate\Http\Request;

class ShortcutController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth')->only(['create', 'edit',]);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $shortcuts = Shortcut::paginate(20);
        return view('shortcuts.index', ['shortcuts' => $shortcuts]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('shortcuts.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = request()->validate([
            'title'  => ['required', 'string'],
            'body'   => ['required', 'string'],
            'icon'   => ['nullable', 'string'],
            'color'  => ['required', 'string'],    
        ]);

        auth()->user()->shortcuts()->create([
            'title' => $data['title'],
            'body' => $data['body'],
            'icon' => $data['icon'] ?? 'fas fa-hashtag',
            'color' => $data['color'],
        ]);

        return redirect('/shortcuts')->with('success', 'تم انشاء السياق بنجاح !');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Shortcut  $shortcut
     * @return \Illuminate\Http\Response
     */
    public function show(Shortcut $shortcut)
    {
        if($shortcut == null)
        {
            abort(404);
        }
        $shortcut->load(['tweets' => function($query) {
            $query->orderBy('created_at', 'desc');
        }]);
        return view('shortcuts.show', compact('shortcut'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Shortcut  $shortcut
     * @return \Illuminate\Http\Response
     */
    public function edit(Shortcut $shortcut)
    {
        if($shortcut == null)
        {
            abort(404);
        }
        //$this->authorize('update', $shortcut);
        return view('shortcuts.edit', ['shortcut' => $shortcut]); 
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Shortcut  $shortcut
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Shortcut $shortcut)
    {
        if($shortcut == null)
        {
            abort(404);
        }
        //$this->authorize('update', $shortcut);
        $data = request()->validate([
            'title'  => ['required', 'string'],
            'body'   => ['required', 'string'],
            'icon'   => ['nullable', 'string'],
            'color'  => ['required', 'string'],
        ]);

        $shortcut->update([
            'title' => $data['title'],
            'body' => $data['body'],
            'icon' => $data['icon'] ?? $shortcut->icon,
            'color' => $data['color'],
        ]);

        return redirect('/shortcuts/'.$shortcut->id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Shortcut  $shortcut
     * @return \Illuminate\Http\Response
     */
    public function destroy(Shortcut $shortcut)
    {
        if($shortcut == null)
        {
            abort(404);
        }
        $this->authorize('update', $shortcut);
        $shortcut->delete();
        return redirect('/shortcuts');
    }

    public function likeShort($id)
    {
        $short = Shortcut::find($id);
        $short->like();
        $short->save();

        return redirect('/shortcuts/'.$id)->with('success', 'تم الاعجاب !');
    }

    public function unlikeShort($id)
    {
        $short = Shortcut::find($id);
        $short->unlike();
        $short->save();
        
        return redirect('/shortcuts/'.$id)->with('warning', 'تم الغاء الاعجاب !');
    }

    /**
     * Display tweets for a specific context/shortcut
     *
     * @param  \App\Models\Shortcut  $shortcut
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function tweets(Shortcut $shortcut, Request $request)
    {
        if($shortcut == null)
        {
            abort(404);
        }

        $query = $shortcut->tweets()->with('user', 'comments', 'retweets');

        // البحث في التغريدات
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('content', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhereHas('user', function($q) use ($searchTerm) {
                      $q->where('name', 'LIKE', '%' . $searchTerm . '%')
                        ->orWhere('username', 'LIKE', '%' . $searchTerm . '%');
                  });
            });
        }

        $tweets = $query->latest()->paginate(20);
        
        return view('shortcuts.tweets', compact('shortcut', 'tweets'));
    }
}
