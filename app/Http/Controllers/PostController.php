<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    static $posts = [
        [
            'id' => 1,
            'title' => 'First Post',
            'created_at' => '2024-06-01 12:00:00',
            'author' => 'John Doe',
            'content' => 'This is the content of the first post.'
        ],
        [
            'id' => 2,
            'title' => 'Second Post',
            'created_at' => '2024-06-02 14:30:00',
            'author' => 'Jane Smith',
            'content' => 'This is the content of the second post.'
        ],
        [
            'id' => 3,
            'title' => 'Third Post',
            'created_at' => '2024-06-03 09:15:00',
            'author' => 'Alice Johnson',
            'content' => 'This is the content of the third post.'
        ]
    ];
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('GetPosts', ['posts' => self::$posts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('CreatePost');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $new_post = [
            'id' => count(self::$posts) + 1,
            'title' => $request->input('title'),
            'created_at' => now()->toDateTimeString(),
            'author' => $request->input('author'),
            'content' => $request->input('content')
        ];
        
        self::$posts[] = $new_post;
        return redirect()->route('posts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = null;
        foreach (self::$posts as $p) {
            if ($p['id'] == $id) {
                $post = $p;
                break;
            }
        }
        return view('GetSpecificPost', ['post' => $post]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $edit_post = null;
        foreach (self::$posts as $post) {
            if ($post['id'] == $id) {
                $edit_post = $post;
                break;
            }
        }
        return view('EditPost', ['post' => $edit_post]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $index = array_search($id, array_column(self::$posts, 'id'));
        self::$posts[$index]['title'] = $request->input('title');
        self::$posts[$index]['author'] = $request->input('author');
        self::$posts[$index]['content'] = $request->input('content');
        return redirect()->route('posts.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $index = array_search($id, array_column(self::$posts, 'id'));
        array_splice(self::$posts, $index, 1);
        return redirect()->route('posts.index');
    }
}
