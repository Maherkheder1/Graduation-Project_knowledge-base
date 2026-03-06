<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\KBWiki;
use App\KBWikiCategory;
use App\KBWikiFile;
use Validator;
use Auth;
use File;

class KBWikisController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $cats = KBWikiCategory::all();
        $wikis = KBWiki::all();
        return view('knowledge_base.wikis',compact('cats','wikis'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $cats = KBWikiCategory::all();
        return view('knowledge_base.create_wiki',compact('cats'));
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
            'title' => 'required',
            'article' => 'required',
            'category_id'=> 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error',$validator->messages()->first());
        }

        $requestData = $request->all();
        $requestData['user_id']=Auth::user()->id;
        $wiki = KBWiki::create($requestData);

        if($request->hasFile('attached_files'))
        {
            $files = $request->file('attached_files');
            $i=0;
            foreach ($files as $file) {
                $ext = $file->getClientOriginalExtension();
                // filename to store
                $image= $request->input('title').'_'.time().$i. '.' .$ext;
                // upload image
                $path = public_path().'/files/wikis';
                $uplaod = $file->move($path,$image);
                $add_file = KBWikiFile::create([
                    'file_name' => $image,
                    'wiki_id' => $wiki->id,
                ]);
                $i++;
            }
        }

        return redirect('/wikis');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $wiki = KBWiki::find($id);
        return view('knowledge_base.wiki_view',compact('wiki'));

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $wiki = KBWiki::find($id);
        $categories = KBWikiCategory::all();
        return view('knowledge_base.wiki_edit',compact('wiki','categories'));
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
            'title' => 'required',
            'article' => 'required',
            'category_id'=> 'required',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->with('error',$validator->messages()->first());
        }

        $requestData = $request->all();
        $wiki = KBWiki::find($id);
        

        if($request->hasFile('attached_files'))
        {
            $files = $request->file('attached_files');
            $i=0;
            foreach ($files as $file) {
                $ext = $file->getClientOriginalExtension();
                // filename to store
                $image= $request->input('title').'_'.time().$i. '.' .$ext;
                // upload image
                $path = public_path().'/files/wikis';
                $uplaod = $file->move($path,$image);
                $add_file = KBWikiFile::create([
                    'file_name' => $image,
                    'wiki_id' => $wiki->id,
                ]);
                $i++;
            }
        }
        $wiki->update($requestData);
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
        $wiki = KBWiki::find($id);
        $files = KBWikiFile::where('wiki_id',$id)->get();
        foreach($files as $file){
            // delete image
            $image_path= public_path('/files/wikis/'.$file->file_name);

            if(File::exists($image_path)){
                File::delete($image_path);
            }
            $file->delete();
        }
        
        $wiki->delete();
    }

    public function view_wiki_category($cat_id)
    {
        $wikis = KBWiki::with('category')->where('category_id',$cat_id)->get();
        return response()->json($wikis);
    }

    public function create_category()
    {
        return view('knowledge_base.create_category');
    }

    public function store_category(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_name' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error',$validator->messages()->first());
        }
        $requestData = $request->all();
        $rand_color = str_pad(dechex(rand(0x000000, 0xFFFFFF)), 6, 0, STR_PAD_LEFT);
        $requestData['color'] = '#' . $rand_color;
        $store = KBWikiCategory::create($requestData);

        return redirect('/wikis');
    }

    public function my_wikis()
    {
        $wikis = KBWiki::where('user_id',Auth::user()->id)->get();
        return view('knowledge_base.my_wikis',compact('wikis'));
    }

    public function delete_attached_file($id)
    {
        $file = KBWikiFile::find($id);
        // delete image
        $image_path= public_path('/files/wikis/'.$file->file_name);

        if(File::exists($image_path)){
            File::delete($image_path);
        }
        
        $file->delete();
    }

    public function wiki_categories(){
        $cats = KBWikiCategory::all();
        return view('knowledge_base.categories',compact('cats'));
    }

    public function delete_wiki_categories($id){
        $cat = KBWikiCategory::find($id);
        $wikis = KBWiki::where('category_id',$id)->get();
        foreach($wikis as $wiki){
            $files = KBWikiFile::where('wiki_id',$wiki->id)->get();
            foreach($files as $file){
                // delete image
                $image_path= public_path('/files/wikis/'.$file->file_name);

                if(File::exists($image_path)){
                    File::delete($image_path);
                }
                $file->delete();
            }
            $wiki->delete();
        }
        
        $cat->delete();
    }

    public function edit_wiki_categories($id){
        $cat = KBWikiCategory::find($id);
        return view('knowledge_base.edit_category',compact('cat'));
    }

    public function update_wiki_categories(Request $request, $id){
        $validator = Validator::make($request->all(), [
            'category_name' => 'required'
        ]);
        if ($validator->fails()) {
            return redirect()->back()->with('error',$validator->messages()->first());
        }

        $requestData = $request->all();
        $cat = KBWikiCategory::find($id);
        $cat->update($requestData);
        return redirect()->back();
    }
}
