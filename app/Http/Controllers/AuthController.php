<?php

namespace App\Http\Controllers;

use App\Models\Song;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //
    public function loginView()
    {
        return view("auth.login");
    }

    public function auth(Request $request)
    {
        try {
            //code...
            $credentials = $request->validate([
                "username" => "required|min:8",
                "password" => "required|min:8"
            ]);
            if (Auth::attempt($credentials)) {
                $request->session()->regenerate();

                return redirect()->intended("/");
            } else {
                dd("A");
            }
        } catch (\Throwable $th) {
            //throw $th;
            return redirect()->back()->with("Failure", "Wrong username and password");
        }

    }

    public function registerView()
    {
        return view("auth.register");
    }
    public function register(Request $request)
    {
        try {
            $request->validate([
                "username" => "required|min:8",
                "email" => "required",
                "password" => "required|confirmed|min:8",
            ]);
            $request->password = Hash::make($request->password);
            User::create($request->all());
            return redirect()->route("login")->with("success", "Account successfully created");
        } catch (\Throwable $th) {
            //throw $th;
            dd($th->getMessage());
            return redirect()->back();
        }
    }

    public function logout()
    {
        try {
            Auth::logout();
            return redirect()->route("login");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Failed to logout");
            //throw $th;
        }
    }
    public function profileIndex()
    {
        $user = Auth::user();
        $scores = $user->Games()->get();
        $songs = Song::where("user_id", Auth::user()->id)->get();
        return view("auth.profile", compact("user", "songs", "scores"));
    }
    public function profileUpdate(Request $request)
    {
        try {
            $request->validate([
                "username" => "required|min:8",
                "email" => "required",
            ]);
            $user = Auth::user();
            if ($request->password) {
                $request->validate([
                    "password" => "confirmed|min:8",
                ]);
                $request->password = Hash::make($request->password);
            } else {
                $request->password = $user->password;
            }
            $user->update([
                "username" => $request->username,
                "email" => $request->email,
                "password" => $request->password,
            ]);
            return redirect()->back()->with("success", "Profile updated successfully!!");
        } catch (\Throwable $th) {
            //throw $th;
            dd($th->getMessage());
        }
    }
}
