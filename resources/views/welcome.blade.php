@extends("layouts.app")
@section("content")
    <main class="main-container">
        <h1>Play a game!</h1>
        <div class="game-cards-container">
            <a href="{{ route("rps.index") }}" class="game-card">
                <div>Rock Paper and Scissors
                </div>
            </a>
            <a href="{{ route("dice.index") }}" class="game-card">
                <div>Dice Game</div>
            </a>
            <a href="{{ route("rhytm.index") }}" class="game-card">
                <div>RhytmLab</div>
            </a>
        </div>
    </main>
@endsection