@extends("layouts.app")
@section("content")
    <div class="score-body">
        <div class="table-container">
            <h1 class="leaderboard-header">LEADERBOARD</h1>
            <table>
                <thead class="leaderboard-thead">
                    <tr>
                        <th>No.</th>
                        <th>Username</th>
                        <th>Score</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($scores as $key => $score)
                        <tr>
                            <td><?= $key + 1; ?></td>
                            <td><?= $score->username ?></td>
                            <td><?= $score->pivot->score; ?></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <table class="result-table">
            <tr>
                <th>Rank</th>
                <th>Username</th>
                <th>Score</th>
            </tr>
            <tr>
                <td>{{ $user_rank + 1 }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ request("score") }}</td>
            </tr>
        </table>
    </div>
@endsection