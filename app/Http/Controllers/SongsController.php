<?php

namespace App\Http\Controllers;

use App\Models\songs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SongsController extends Controller
{
    //
    public function index(){
        $songs = songs::all();
        return view("Songs.home", compact("songs"));
    }
    public function Create(Request $request){
        $song = new songs();
        $filePath = null;
        if($request->hasFile("song")){
            $filePath = $request->file("song")->store("songs","public");
        }
        $imagePath = null;
        if($request->hasFile("image")){
            $imagePath = $request->file("image")->store("photos","public");
        }
        $song->singer = $request->singer;
        $song->song = $filePath;
        $song->image = $imagePath;
        $song->save();
        return redirect("/song");
    }

    public function destroy(Request $request, $song_id){
        $song = songs::findOrFail( $song_id );
        if($song->song){
            Storage::disk("public")->delete($song->song);
        }
        if($song->image){
            Storage::disk("public")->delete($song->image);
        }
        $song->delete();
        return redirect("/song");
    }
}
