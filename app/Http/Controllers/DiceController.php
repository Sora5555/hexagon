<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return view("dice.index");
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
        try {
            $user = User::find(Auth::user()->id);
            $score = $request->score;
            $user_record = $user->Games()->where("game_id", 2)->first();
            if (isset($user_record)) {
                if ($user_record->pivot->score < $score) {
                    $user->Games()->updateExistingPivot(2, ["score" => $score]);
                }
            } else {
                $user->Games()->attach(2, ["score" => $score]);
            }
            return redirect()->route("dice.score", ["id" => 2, "score" => $score])->with("success", "Game over");
        } catch (\Throwable $th) {
            dd($th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
    }
    public function scoreIndex($id)
    {
        $user = User::find(Auth::user()->id);
        $user_record = $user->Games()->where("game_id", $id)->first();
        $game = Game::find($id);
        $scores = $game->Users()->orderByDesc("score")->get();
        $user_rank = array_search($user_record->pivot->score, $scores->pluck("pivot.score")->toArray());
        return view("rps.score", compact("scores", "user_record", "user", "user_rank"));
    }
}
