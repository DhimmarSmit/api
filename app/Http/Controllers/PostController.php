<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\BaseController;
use Illuminate\Support\Facades\Validator;


class PostController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['posts'] = Post::all();

        // return response()->json([
        //     'status' => true,
        //     'message' => 'All Post data',
        //     'data' => $data,
        // ], 200); 

        //JSON format માં standardized response prepare કરવું
        return $this->sendResponse($data, 'All Post Data.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateUser = Validator::make(
            $request->all(),
            [
                'title' => 'required',
                'description' => 'required',
                'image' => 'required|mimes:png,jpg,jpeg,jpeg,gif',
            ]
        );

        if ($validateUser->fails()) {
            // return response()->json([
            //     'status' => false,
            //     'message' => 'Validation Error',
            //     'errors' => $validateUser->errors()->all()
            // ], 422);
            return $this->sendError('Validation error', $validateUser->errors()->all());
        }

        $img = $request->image;
        $ext = $img->getClientOriginalExtension();
        $imageName = time() . '.' . $ext;
        $img->move(public_path() . '/uploads', $imageName);

        $post = Post::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imageName,
        ]);

        // return response()->json([
        //     'status' => true,
        //     'message' => 'Post created successfully',
        //     'post' => $post, // fixed key
        // ], 201);

        return $this->sendResponse($post, 'Post created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['post'] = Post::select(
            'id',
            'title',
            'description',
            'image',
        )->where(['id' => $id])->get();



        // return response()->json([
        //     'status' => true,
        //     'message' => 'Your Single Post',
        //     'post' => $data, // fixed key
        // ], 201);

        return $this->sendResponse($data, 'Your Single Post');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validateUser = Validator::make(
            $request->all(),
            [
                'title' => 'required',
                'description' => 'required',
                'image' => 'nullable|image|mimes:png,jpg,jpeg,jpeg,gif',
            ]
        );

        if ($validateUser->fails()) {
            // return response()->json([
            //     'status' => false,
            //     'message' => 'Validation Error',
            //     'errors' => $validateUser->errors()->all()
            // ], 422);

            return $this->sendError('Validation error', $validateUser->errors()->all());
        }

        $postImage = Post::select('id', 'image')->where(['id' => $id])->get();

        // if it is not null
        if ($request->image != '') {
            //process of deleting existing image 
            $path = public_path() . '/uploads/';

            //checking in database $post because of database
            if ($postImage[0]->image != '' && $postImage[0]->image != null) {
                //deleting the old file if upper condition is true means blank and null
                $old_file = $path . $postImage[0]->image;
                //if you are deleting the image is it actually there in folder or not that will be check
                if (file_exists($old_file)) {
                    unlink($old_file);
                }
            }
            //saving the new image
            $img = $request->image;
            $ext = $img->getClientOriginalExtension();
            $imageName = time() . '.' . $ext;
            $img->move(public_path() . '/uploads/', $imageName);
        } else {
            //stroing the old file which is there in existing
            $imageName = $postImage[0]->image;
        }

        $post = Post::where(['id' => $id])->update([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imageName,
        ]);

        // return response()->json([
        //     'status' => true,
        //     'message' => 'Post updated successfully',
        //     'post' => $post, // fixed key
        // ], 201);

        return $this->sendResponse($post, 'Post updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'status' => false,
                'message' => 'Post not found',
            ], 404);
        }

        // Delete the image file if exists
        $filePath = public_path('/uploads/' . $post->image);
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Now delete the post
        $post->delete();

        // return response()->json([
        //     'status' => true,
        //     'message' => 'Post deleted successfully',
        // ], 200);

        return $this->sendResponse($post, 'Post deleted successfully');
    }
}
