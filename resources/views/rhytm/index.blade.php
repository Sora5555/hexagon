@extends("layouts.app")
@section("content")
     <main>
        <div class="dashboard-upload">
            <h1>Welcome Back, Player!</h1>
            <form action="{{ route("rhytm.store") }}" method="post" enctype="multipart/form-data" id="songUpload">
                @csrf
                <input type="hidden" name="route" value="songUpload">
                <label for="songFile" id="songLabel">Choose audio file</label>
                <input type="file" name="songFile" id="songFile">
                <button type="submit" class="buttonSubmit" >Upload Lagu</button>
            </form>
        </div>
        
        <div class="grid-song">
            @foreach ($songs as $key => $song)
                <div class="song-card">
                        <h3 class="song-card-title">{{ $song->song_name }}</h3>
                        <div class="play-button">
                            <a href="{{ route("rhytm.show", $song->id) }}" class="song-link">Play</a>
                            <a href="{{asset("stored_song/".$song->song_name)}}" download>Download</a>
                        </div>
                    </div>
            @endforeach
        </div>
    </main>
    <script type="module">
        import BeatBeat from "https://cdn.skypack.dev/beat-beat-js";
        var form = document.getElementById("songUpload");
        async function getSongData(songData){
            return await songData.load();
        }
        songUpload.addEventListener("submit", function(event){
            event.preventDefault();
            let file = document.getElementById("songFile").files[0];
            let url = URL.createObjectURL(file);
            const audioContext = new AudioContext();
            const sound = new BeatBeat(audioContext, url);
            let songData = getSongData(sound);
            songData.then(function(res){
                let songDataArray = sound.songData;
                let beatArray = songDataArray.map(function(item){
                    return item["time"]
                })
                console.log(beatArray.toString());
                let beatDataInput = document.createElement("input");
                beatDataInput.setAttribute("type", "hidden");
                beatDataInput.setAttribute("name", "beatData");
                beatDataInput.setAttribute("value", beatArray.toString());
                let formSong = document.getElementById("songUpload");
                formSong.append(beatDataInput);
                formSong.submit()
            })

        })
    </script>
@endsection