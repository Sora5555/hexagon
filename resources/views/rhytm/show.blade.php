@extends("layouts.app")
@section("content")
    <style>
        .circle,
        .circlePredict {
            width: 100px;
            height: 100px;
            background: #A379C9;
            border-radius: 100%;
        }
    </style>
    <div class="loading-container" id="loading-container">
        <h1>Now Loading!</h1>
        <div id="loading"></div>
    </div>
    <div class="game-body" id="game-body" style="display:none;">
        <audio src="{{ asset("stored_song/" . $song->song_name) }}" style="display: none;" id="audio-player"></audio>
        <h3 id="score">Press to start!</h3>
        <div class="circle initialCircle" id="startButton"></div>
    </div>

    <script type="module">
        import BeatBeat from "https://cdn.skypack.dev/beat-beat-js";
        let continueScore = false;

        let audio = document.getElementById("audio-player");
        let score = 0;
        const audioContext = new AudioContext();
        const sound = new BeatBeat(audioContext, "../public/<?php echo $song->song_name?>");
        let scoreElem = document.getElementById("score");
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        // let gameBody = document.getElementById("game-body").getBoundingClientRect();
        let gameBodyDiv = document.getElementById("game-body");
        let gameBody;


        window.onload = function () {
            gameBodyDiv.removeAttribute("style");
            gameBody = gameBodyDiv.getBoundingClientRect()
            document.getElementById("loading-container").setAttribute("style", "display:none;")
        }
        let songDuration = 0;
        let beatString = "<?php echo $song->beat_data?>"
        let beatArray = beatString.split(",");
        let toleration = 0.05;
        let ended = false;
        let hoveredElement;
        audio.addEventListener("ended", function () {
            ended = true;
        })
        beatArray = beatArray.map(function (item) {
            return parseFloat(item);
        })
        let beatIndex = 0;
        let checkOnce = false;
        function checkBeats() {
            let currentTime = audio.currentTime;
            while (beatIndex <= beatArray.length) {

                if (currentTime >= beatArray[beatIndex] - toleration) {
                    createCircle(beatArray[beatIndex]);
                    checkOnce = false;
                    beatIndex++
                } else {
                    break;
                }
            }
            if (!ended) {
                requestAnimationFrame(checkBeats);
            } else {
                submitScore()
            }

        }


        const createCircle = (beatId) => {
            let CircleElem = document.createElement("div")

            let viewportWidth = gameBody.width;
            let viewportHeight = gameBody.height;
            console.log(sound.songData.length)
            let anotherCircle = document.querySelector(".circle");
            let positionX = Math.floor(Math.random() * (viewportWidth - 100));
            let positionY = Math.floor(Math.random() * (viewportHeight - 100));
            CircleElem.classList.add("circlePredict");
            CircleElem.setAttribute("style", `position:absolute;top:${positionY}px;left:${positionX}px`);
            CircleElem.setAttribute("id", beatId);
            document.getElementById("game-body").appendChild(CircleElem);
            CircleElem.classList.add("circle", "animate");
            CircleElem.setAttribute("id", beatId);
            CircleElem.addEventListener("animationend", (event) => {
                score--;
                CircleElem.remove();
                scoreElem.innerHTML = score;
            })

        }

        const submitScore = () => {
            let form = document.createElement("form");
            form.setAttribute("method", "post");
            form.setAttribute("action", "/rhytm/updateScore");
            form.setAttribute("style", `position:absolute;`);
            form.setAttribute('id', "formScore");

            let inputScore = document.createElement("input");
            inputScore.setAttribute("name", "score");
            inputScore.setAttribute("type", "hidden");
            inputScore.setAttribute("value", score);

            let csrf = document.createElement("input");
            csrf.setAttribute("name", "_token");
            csrf.setAttribute("type", "hidden");
            csrf.setAttribute("value", csrfToken);

            let inputRoute = document.createElement("input");
            inputRoute.setAttribute("name", "route");
            inputRoute.setAttribute("type", "hidden");
            inputRoute.setAttribute("value", "gameScore");


            let inputSongId = document.createElement("input");
            inputSongId.setAttribute("name", "song_id");
            inputSongId.setAttribute("type", "hidden");
            inputSongId.setAttribute("value", "{{$id}}");

            let maxScore = document.createElement("input");
            maxScore.setAttribute("name", "maxScore");
            maxScore.setAttribute("type", "hidden");
            maxScore.setAttribute("value", sound.songData.length)


            form.append(inputScore, inputRoute, inputSongId, maxScore, csrf);
            document.body.appendChild(form);
            let formElem = document.getElementById("formScore");
            formElem.submit();
            formElem.remove();

        }
        const notifySongEnd = () => {
            submitScore();
        }
        let startButton = document.getElementById("startButton");
        startButton.addEventListener("click", async function startGameOnce(e) {
            audio.play();
            requestAnimationFrame(checkBeats);
        })
        document.addEventListener("click", (e) => {
            const target = e.target.closest(".circle"); // Or any other selector.
            if (target) {
                score++
                scoreElem.innerHTML = score;
                continueScore = true;
                target.remove()
                // Do something with `target`.
            }
            if (continueScore) {
                console.log(score);
                continueScore = false;
            } else {
                console.log("Game Over");
            }
        })
        document.addEventListener('mouseover', function (event) {
            hoveredElement = event.target;
        });
        document.addEventListener("keydown", (e) => {
            if (e.key === "z" || e.key === "x") {
                if (hoveredElement.id == "startButton") {
                    audio.play();
                    requestAnimationFrame(checkBeats);
                }
                if (hoveredElement.classList.contains("circle")) {
                    score++
                    console.log(hoveredElement);
                    scoreElem.innerHTML = score;
                    continueScore = true;
                    hoveredElement.remove()
                }
                if (continueScore) {
                    console.log(score);
                    continueScore = false;
                } else {
                    console.log("Game Over");
                }
            }
        })
        let animated = document.querySelector(".circle");

    </script>
@endsection