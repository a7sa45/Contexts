<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

use App\Models\Shortcut;
use App\Models\User;
use App\Models\Comment;
use App\Models\Tweet;
use App\Models\TweetComment;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth')->except('profile','search');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }

    /**
     * Show the welcome page with trending data.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function welcome()
    {
        // أشهر 3 سياقات (حسب مجموع الإعجابات + عدد التغريدات)
        $topContexts = Shortcut::withCount(['likes', 'tweets'])
            ->get()
            ->map(function ($shortcut) {
                $shortcut->engagement_score = $shortcut->likes_count + ($shortcut->tweets_count * 2);
                return $shortcut;
            })
            ->sortByDesc('engagement_score')
            ->take(3);

        // أشهر 10 تغريدات اليوم (حسب الإعجابات + التعليقات + الريتويت)
        $topTweetsToday = Tweet::whereDate('created_at', today())
            ->withCount(['likes', 'comments', 'retweets'])
            ->get()
            ->map(function ($tweet) {
                $tweet->engagement_score = $tweet->likes_count + $tweet->comments_count + ($tweet->retweets_count * 2);
                return $tweet;
            })
            ->sortByDesc('engagement_score')
            ->take(10);

        // أكثر 5 مستخدمين تفاعلاً (حسب عدد السياقات + التغريدات + التعليقات)
        $topUsers = User::withCount(['shortcuts', 'tweets', 'comments'])
            ->get()
            ->map(function ($user) {
                $user->activity_score = $user->shortcuts_count + $user->tweets_count + $user->comments_count;
                return $user;
            })
            ->sortByDesc('activity_score')
            ->take(5);

        return view('welcome', compact('topContexts', 'topTweetsToday', 'topUsers'));
    }

    public function profile($username)
    {
        $username = User::all()->where('username', $username)->first();
        if($username == null)
        {
            abort(404);
        }

        $shortcuts = Shortcut::all()->where('user_id', $username->id);
        $likes = Shortcut::whereLikedBy($username->id)->with('likeCounter')->get();
        $comments = Comment::all()->where('user_id', $username->id);
        
        // التغريدات
        $tweets = Tweet::where('user_id', $username->id)->latest()->get();
        $tweetLikes = Tweet::whereLikedBy($username->id)->with('likeCounter')->get();
        $tweetComments = TweetComment::where('user_id', $username->id)->with('tweet')->get();
        
        return view('profile', [
            'username' => $username, 
            'shortcuts' => $shortcuts, 
            'likes' => $likes, 
            'comments' => $comments,
            'tweets' => $tweets,
            'tweetLikes' => $tweetLikes,
            'tweetComments' => $tweetComments
        ]);
    }

    public function edit(User $user)
    {
        if($user == null)
        {
            abort(404);
        }
        $user = Auth::user();
        return view('editProfile', compact('user'));
    }

    public function update(Request $request)
    {
        $data = request()->validate([
            'name'       => ['required', 'string'],
            'username'   => ['required', 'string'],
            'photo_url'  => ['required', 'url'],
            'bio'        => ['required', 'string'],
            'url'        => ['required', 'url'],
        ]);
        
        $user =Auth::user();
        $user->update([
            'name' => $data['name'],
            'username' => $data['username'],
            'photo_url' => $data['photo_url'],
            'bio' => $data['bio'],
            'url' => $data['url'],
        ]);
        $username = Auth::user()->username;
        //$user->save();
        return redirect('/@'.$username)->with('success', 'تم تحديث ملفك الشخصي !');
    }

    public function search(Request $request)
    {
        $search = $request->input('search');

        $shortcuts = Shortcut::where([ 
            ['title', 'LIKE', '%' . $search . '%'],
            ['body', 'LIKE', '%' . $search . '%'],
        ])->get();

        return view('search', compact('shortcuts', 'search'));
    }
}
