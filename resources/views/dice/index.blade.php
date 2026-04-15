@extends("layouts.app")
@section("content")
    <main>
        <audio src="{{ asset("dice.mp3") }}" style="display: none;" id="audio-player"></audio>
        <audio src="{{ asset("retake.mp3") }}" style="display: none;" id="audio-player-retake"></audio>
        <div class="game-container">
            <h1>Round <span class="round-count">1</span></h1>
            <div class="main-area">
                <section class="player player-0 player-active" id="section-0">
                    <h2 class="name" id="name-0">Player</h2>
                    <p class="score" id="score-0">0</p>
                    <div class="current">
                        <p class="current-label">Skor Saat ini</p>
                        <p class="current-score" id="current-0">0</p>
                    </div>
                    <div class="ability">
                        <button id="retake" class="btn">Retake</button>
                        <button id="curse" class="btn">curse</button>
                        <button id="double" class="btn">double</button>
                    </div>
                </section>
                <img src="dadu-1.png" alt="Playing dice" class="dice" />
                <section class="player player-1" id="section-1">
                    <h2 class="name" id="name-1">Enemy</h2>
                    <p class="score" id="score-1">0</p>
                    <div class="current">
                        <p class="current-label">Skor Saat Ini</p>
                        <p class="current-score" id="current-1">0</p>
                    </div>
                </section>
            </div>
            <input type="text" class="giliran-main" value="Giliran: Pemain 1" readonly />
            <div class="selection">
                <button class="btn btn-baru" id="btn-baru">🔄 New Game</button>
                <button class="btn btn-putar" id="btn-putar">🎲 Roll Die</button>
                <button class="btn btn-tahan" id="btn-tahan">📥 Hold</button>
            </div>

        </div>
    </main>

    <script>
        //variable//
        const dadu = document.querySelector(".dice");// ini gambar dadu
        const player0 = document.querySelector("#section-0");//ini player 1 animasi button
        const player1 = document.querySelector("#section-1");//ini player 2 animasi button
        const game_baru = document.getElementById("btn-baru");//ini button restart game
        const dadu_putar = document.getElementById("btn-putar");//ini button buat mutar dadu
        const dadu_tahan = document.getElementById("btn-tahan");//ini button buat dadunya ditahan kemudian ditukar player lain
        const giliranMain = document.querySelector(".giliran-main");//giliran siapa yang main
        const roundCount = document.querySelector(".round-count");
        const diceSound = document.getElementById("audio-player");
        const retakeSound = document.getElementById("audio-player-retake");
        let ability;
        let abilityCount = 3;
        let retake = document.querySelector("#retake");
        let curse = document.querySelector("#curse");
        let double = document.querySelector("#double");
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        var skor = [0, 0]; //ini score (makai array karena ada 2 nilai) / tipe data let juga bisa (var cakupannya global/let cuman bisa didalam box function)
        var nilaiSementara = 0;//agar ketika ganti player nanti nilainya jadi 0
        var playerAktif = 0;//player aktif
        let dice;
        let round = 1;
        let enemyStatus;

        retake.addEventListener("click", () => {
            ability = "retake"
            retake.classList.remove('disable');
            curse.classList.add("disable");
            double.classList.add("disable");
        });
        curse.addEventListener("click", () => {
            enemyStatus = "curse";
            curse.classList.remove('disable');
            retake.classList.add("disable");
            double.classList.add("disable");
        });
        double.addEventListener("click", () => {
            ability = "double";
            double.classList.remove('disable');
            curse.classList.add("disable");
            retake.classList.add("disable");
        });

        function gantiPlayer() {
            giliranMain.value = 'Giliran: Pemain ' + (playerAktif + 1); //ganti player panggil giliran main (buat warna activenya) ini array :) player 0 = 1
        }
        function random_dice_value() {
            return Math.floor(Math.random() * 6) + 1;
        }
        function holdDice() {
            if (ability == "double") {
                nilaiSementara = nilaiSementara * 2;
                abilityCount--;
            }
            skor[playerAktif] += nilaiSementara;//nilai asli ditambah dengan nilai sementara (dadu)
            document.getElementById('score-' + playerAktif).textContent = skor[playerAktif]; //mengubah nilai score
            if (skor[playerAktif] >= 100 * round) {//jika nilai asli 100 maka
                if (playerAktif == 1) {
                    document.querySelector('.player-0').classList.add('player-winner');

                    document.getElementById('name-0').textContent = 'Game Over!';//ubah tulisan playernya jadi win kemudian...
                    dadu_putar.disabled = true; //button ditahan
                    dadu_tahan.disabled = true; //tidak bisa ditekan
                    setTimeout(gameOver, 4000);
                } else {
                    roundManagement();
                }
                //document.querySelector('.dice').style.display = 'none'; //menghilangkan dadu
            } else {
                UbahPlayer();//ganti warna
            }
        }
        function roundManagement() {
            round++;
            roundCount.innerHTML = round;
            abilityCount = 3;
        }
        function gameOver() {
            let form = document.createElement("form");
            form.setAttribute("method", "post");
            form.setAttribute("action", "/dice");
            form.setAttribute("id", "formScore")

            let inputScore = document.createElement("input");
            inputScore.setAttribute("name", "score");
            inputScore.setAttribute("type", "hidden");
            inputScore.setAttribute("value", skor[0]);

            let csrf = document.createElement("input");
            csrf.setAttribute("name", "_token");
            csrf.setAttribute("type", "hidden");
            csrf.setAttribute("value", csrfToken);

            form.append(inputScore, csrf);
            document.body.appendChild(form);
            let formElem = document.getElementById("formScore");
            formElem.submit();
            formElem.remove();
        }
        function rollDice() {
            dice = random_dice_value();
            diceSound.pause();
            diceSound.currentTime = 0;
            diceSound.play();
            if (enemyStatus == "curse" && playerAktif == 1) {
                dice = 1;
                enemyStatus = "";
                abilityCount--;
            }
            dadu.src = 'dadu-' + dice + '.png';
            if (dice != 1) {
                nilaiSementara += dice;
                if (playerAktif == 1) {
                    const choice = Math.floor(Math.random() * 2);
                    if (choice == 0) {
                        holdDice();
                    } else {
                        setTimeout(rollDice, 1000);
                    }
                }
                document.getElementById('current-' + playerAktif).textContent = nilaiSementara;//masukkan nilai sementara (dadu) ke nilai asli
            } else {//disini. tuker player
                UbahPlayer();//ganti warna
            }
        }
        function enableAbility() {
            curse.classList.remove('disable')
            double.classList.remove('disable')
            retake.classList.remove('disable')
            curse.disabled = false;
            double.disabled = false;
            retake.disabled = false;
            ability = "";
        }
        function disableAbility() {
            curse.disabled = true;
            double.disabled = true;
            retake.disabled = true;
            curse.classList.add('disable')
            double.classList.add('disable')
            retake.classList.add("disable")
            ability = "";
        }

        //ubah player//
        function UbahPlayer() { // ini tuker player
            if (playerAktif == 0) {
                if (ability == "retake") {
                    playerAktif = 0;
                    abilityCount--;
                    retakeSound.play();
                    if (abilityCount > 0) {
                        enableAbility();
                    } else {
                        disableAbility();
                    }
                } else {
                    playerAktif = 1;
                    dadu_putar.disabled = true; //button ditahan
                    dadu_tahan.disabled = true;
                    disableAbility()
                    dadu_putar.classList.add("disable")
                    dadu_tahan.classList.add("disable")

                    setTimeout(rollDice, 1000);
                }

            } else {
                if (abilityCount > 0) {
                    enableAbility();
                    console.log(abilityCount);
                } else {
                    console.log("a");
                    disableAbility();
                }
                dadu_putar.disabled = false; //button ditahan
                dadu_tahan.disabled = false;
                dadu_putar.classList.remove("disable")
                dadu_tahan.classList.remove("disable")
                playerAktif = 0;

            }
            nilaiSementara = 0;
            document.getElementById('current-0').textContent = '0';//ketika pergantian player nilai menjadi 0
            document.getElementById('current-1').textContent = '0';//ketika pergantian player nilai menjadi 0
            if (ability != "retake") {
                player0.classList.toggle('player-active');//ganti warna
                player1.classList.toggle('player-active');
            }
            gantiPlayer();//ganti warna
        }


        //roll dadu//
        dadu_putar.addEventListener('click', rollDice);

        //dadu ditahan//
        dadu_tahan.addEventListener('click', holdDice);

        //reset//
        game_baru.addEventListener('click', function () {
            location.reload();//reload website dah diganti lebih simple gampang
        });
    </script>
@endsection