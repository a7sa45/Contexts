<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use App\Models\TweetComment;
use App\Models\Retweet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TweetController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }

    public function index(Request $request)
    {
        $query = Tweet::with('user', 'comments', 'retweets', 'shortcut');

        // تصفية حسب السياق
        if ($request->has('shortcut_id') && $request->shortcut_id != '') {
            $query->where('shortcut_id', $request->shortcut_id);
        }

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
        return view('tweets.index', compact('tweets'));
    }

    public function create()
    {
        return view('tweets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|max:500',
            'shortcut_id' => 'required|exists:shortcuts,id',
        ], [
            'shortcut_id.required' => 'يجب اختيار سياق للتغريدة',
            'shortcut_id.exists' => 'السياق المحدد غير موجود',
        ]);

        Tweet::create([
            'content' => $request->content,
            'user_id' => Auth::id(),
            'shortcut_id' => $request->shortcut_id,
        ]);

        return redirect()->route('tweets.index')->with('success', 'تم نشر التغريدة بنجاح!');
    }

    public function show(Tweet $tweet)
    {
        $tweet->load('user', 'comments.user', 'retweets', 'shortcut');
        return view('tweets.show', compact('tweet'));
    }

    public function edit(Tweet $tweet)
    {
        $this->authorize('update', $tweet);
        return view('tweets.edit', compact('tweet'));
    }

    public function update(Request $request, Tweet $tweet)
    {
        $this->authorize('update', $tweet);

        $request->validate([
            'content' => 'required|max:500',
        ]);

        $tweet->update([
            'content' => $request->content,
        ]);

        return redirect()->route('tweets.show', $tweet)->with('success', 'تم تحديث التغريدة بنجاح!');
    }

    public function destroy(Tweet $tweet)
    {
        $this->authorize('delete', $tweet);
        $tweet->delete();
        return redirect()->route('tweets.index')->with('success', 'تم حذف التغريدة بنجاح!');
    }

    public function likeTweet($id)
    {
        $tweet = Tweet::findOrFail($id);
        $tweet->like(Auth::id());
        return back();
    }

    public function unlikeTweet($id)
    {
        $tweet = Tweet::findOrFail($id);
        $tweet->unlike(Auth::id());
        return back();
    }

    public function storeComment(Request $request, Tweet $tweet)
    {
        $request->validate([
            'comment' => 'required|max:500',
        ]);

        TweetComment::create([
            'comment' => $request->comment,
            'tweet_id' => $tweet->id,
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', 'تم إضافة التعليق بنجاح!');
    }

    public function retweet($id)
    {
        $tweet = Tweet::findOrFail($id);
        
        // التحقق من أن المستخدم لم يعد نشر هذه التغريدة من قبل
        if (!$tweet->retweetedBy(Auth::id())) {
            Retweet::create([
                'user_id' => Auth::id(),
                'tweet_id' => $tweet->id,
            ]);
        }

        return back()->with('success', 'تم إعادة النشر بنجاح!');
    }

    public function unretweet($id)
    {
        $tweet = Tweet::findOrFail($id);
        
        Retweet::where('user_id', Auth::id())
               ->where('tweet_id', $tweet->id)
               ->delete();

        return back()->with('success', 'تم إلغاء إعادة النشر!');
    }
}
