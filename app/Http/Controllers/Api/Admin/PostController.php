<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $posts = Post::with('user', 'category', 'comments')->when(request()->q, function ($posts) {
            $posts = $posts->where('title', 'like', '%'.request()->q.'%');
        })->latest()->paginate(5);

        // return with Api Resource
        return new PostResource(true, 'List Data Posts', $posts);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,jpg,png|max:2000',
            'title' => 'required|unique:posts',
            'category_id' => 'required',
            'content' => 'required',
            'description' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // upload image
        $image = $request->file('image');
        $image->storeAs('posts', $image->hashName(), 'public');

        $post = Post::create([
            'image' => $image->hashName(),
            'title' => $request->title,
            'slug' => Str::slug($request->title, '-'),
            'category_id' => $request->category_id,
            'user_id' => auth()->guard('api')->user()->id,
            'content' => $request->content,
            'description' => $request->description,
        ]);

        // assign tags
        $post->tags()->attach($request->tags);
        $post->save();

        if ($post) {
            // return success with Api Resource
            return new PostResource(true, 'Data Post Berhasil Disimpan!', $post);
        }

        // return failed with Api Resource
        return new PostResource(false, 'Data Post Gagal Disimpan!', null);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        $post = Post::with('tags', 'category')->whereId($id)->first();

        if ($post) {
            // return success with Api Resource
            return new PostResource(true, 'Detail Data Post!', $post);
        }

        // return failed with Api Resource
        return new PostResource(false, 'Detail Data Post Tidak DItemukan!', null);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, Post $post)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|unique:posts,title,'.$post->id,
            'category_id' => 'required',
            'content' => 'required',
            'description' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // check image update
        if ($request->file('image')) {

            // remove old image
            Storage::disk('public')->delete('posts/'.basename($post->image));

            // upload new image
            $image = $request->file('image');
            $image->storeAs('posts', $image->hashName(), 'public');

            $post->update([
                'image' => $image->hashName(),
                'title' => $request->title,
                'slug' => Str::slug($request->title, '-'),
                'category_id' => $request->category_id,
                'user_id' => auth()->guard('api')->user()->id,
                'content' => $request->content,
                'description' => $request->description,
            ]);

        }

        $post->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title, '-'),
            'category_id' => $request->category_id,
            'user_id' => auth()->guard('api')->user()->id,
            'content' => $request->content,
            'description' => $request->description,
        ]);

        // sync tags
        $post->tags()->sync($request->tags);
        $post->save();

        if ($post) {
            // return success with Api Resource
            return new PostResource(true, 'Data Post Berhasil Diupdate!', $post);
        }

        // return failed with Api Resource
        return new PostResource(false, 'Data Post Gagal Disupdate!', null);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy(Post $post)
    {
        $post->tags()->detach();
        // remove image
        Storage::disk('public')->delete('posts/'.basename($post->image));

        if ($post->delete()) {
            // return success with Api Resource
            return new PostResource(true, 'Data Post Berhasil Dihapus!', null);
        }

        // return failed with Api Resource
        return new PostResource(false, 'Data Post Gagal Dihapus!', null);
    }
}
