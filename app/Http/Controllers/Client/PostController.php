<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function detail($id)
    {
        $post = Post::where('id', $id)->firstOrFail();
        return view('client.pages.post_details', compact('post'));
    }
}
