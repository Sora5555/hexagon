@extends("layouts.app")
@section("content")
    <section class="profile-container">
        <h1>Profile</h1>
        <form action="{{ route("profile.update") }}" method="post" class="profile-form">
            @csrf
            @method("PUT")
            <div class="input-container">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ $user->email }}">
            </div>
            <div class="input-container">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" value="{{ $user->username }}">
            </div>
            <div class="input-container">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" autocomplete="new-password">
            </div>
            <div class="input-container">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
            </div>
            <button type="submit">Update</button>
        </form>
    </section>
    <section class="song-section">
        <h1>Uploaded Songs</h1>
        <div class="card-container">
            @foreach ($songs as $song)
                <div class="song-card">
                    <h1>{{ $song->song_name }}</h1>
                    <form action="{{ route("rhytm.destroy", $song->id) }}" method="post">
                        @csrf
                        @method("DELETE")
                        <button type="submit">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>
    </section>
    <section class="song-section">
        <h1>Score on games</h1>
        <div class="card-container">
            @foreach ($scores as $score)
                <div class="song-card">
                    <h1>{{ $score->name }}</h1>
                    <h1>
                        {{ $score->pivot->score }}
                    </h1>
                </div>
            @endforeach
        </div>
    </section>
@endsection