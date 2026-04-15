<?php

namespace App\Http\Controllers;

use App\Models\Song;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class rhytmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $songs = Song::all();
        return view("rhytm.index", compact("songs"));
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
        //
        $path;
        $file;
        try {
            $request->validate([
                "songFile" => "required|file|mimes:mp3,wav"
            ]);
            if ($request->hasFile("songFile")) {
                $path = "stored_song";
                $file = $request->file("songFile");
                $file->move($path, $file->getClientOriginalName());
            }
            Song::create([
                "beat_data" => $request->beatData,
                "song_name" => $file->getClientOriginalName(),
                "song_path" => $path,
                "user_id" => Auth::user()->id,
            ]);
            return redirect()->back()->with("success", "Successfully uploaded new song");

        } catch (\Throwable $th) {
            //throw $th;
            dd($th->getMessage(), $request->all());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $song = Song::find($id);
        return view("rhytm.show", compact("song", "id"));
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        try {
            $song = Song::find($id);
            $song->Users()->detach();
            $song->delete();
            return redirect()->back()->with("success", "Item deleted successfully");
        } catch (\Throwable $th) {
            //throw $th;
            return redirect()->back()->with("failure", "item was not successfully deleted due to an error");
        }
    }


    public function updateScore(Request $request)
    {

        try {
            //code...
            $user = User::find(Auth::user()->id);
            $song_id = $request->song_id;
            $score = $request->integer("score");
            $user_record = $user->Songs()->where("song_id", $song_id)->first();
            if (isset($user_record)) {
                if ($user_record->pivot->score < $score) {
                    $user->Songs()->updateExistingPivot($song_id, ["score" => $score]);
                }
            } else {
                $user->Songs()->attach($song_id, ["score" => $score]);
            }
            return redirect()->route("rhytm.score", ["score" => $score, "id" => $song_id])->with("success", "Score updated");
        } catch (\Throwable $th) {
            return redirect()->back()->with("failure", "Something went wrong");
        }
    }


    public function scoreIndex($id)
    {
        $user = User::find(Auth::user()->id);
        $user_record = $user->Songs()->where("song_id", $id)->first();
        $song = Song::find($id);
        $scores = $song->Users()->orderByDesc("score")->get();
        $user_rank = array_search($user_record->pivot->score, $scores->pluck("pivot.score")->toArray());

        return view("rhytm.score", compact("scores", "user_record", "user", "user_rank"));
    }
}
