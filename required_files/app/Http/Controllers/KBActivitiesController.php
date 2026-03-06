<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\KBPost;
use App\KBComment;
use App\KBLike;
use Validator;
use Auth;

class KBActivitiesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $my_posts = KBPost::where('user_id',Auth::id())->orderBy('created_at','desc')->get();
        $all_posts = KBPost::with('comments')->with('likes')->orderBy('created_at','desc')->get();
        $likes = KBLike::select('post_id')->where('user_id',Auth::user()->id)->get();
        $likes_array = array_flatten($likes->toArray()); //convert multidimensional array to single array for easy access
        return view('knowledge_base.activities',compact('my_posts','all_posts','likes_array'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'body' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error',$validator->messages()->first());
        }
        $requestData = $request->all();
        $requestData['user_id'] = Auth::id();
        $KBPost = KBPost::create($requestData);
        return redirect()->back()->with('success', 'Added successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'body' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error',$validator->messages()->first());
        }
        $post = KBPost::find($id);
        $requestData = $request->all();
        $post->update($requestData);

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = KBPost::find($id);
        $post->delete();
        return redirect()->back()->with('success', 'Added successfully');

    }

    public function add_comment(Request $request)
    {
        $requestData = $request->all();
        $requestData['user_id'] = Auth::id();
        $comment = KBComment::create($requestData);
        // $comments_num = KBComment::count();
        return response()->json($comment);
    }

    public function add_like(Request $request)
    {
        $requestData = $request->all();
        $requestData['user_id'] = Auth::id();
        $like = KBLike::create($requestData);
        $likes_users = KBLike::with('user')->where('post_id',$requestData['post_id'])->get();
        return response()->json($likes_users);
        // return response()->json($comment);
    }

    public function remove_like(Request $request)
    {
        $like = KBLike::where('post_id',$request->post_id)->where('user_id',Auth::id())->first();
        $like->delete();
        $likes_users = KBLike::with('user')->where('post_id',$request->post_id)->get();
        return response()->json($likes_users);
    }
}
