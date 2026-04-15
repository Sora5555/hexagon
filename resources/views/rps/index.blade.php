@extends("layouts.app")
@section("content")
    <div>
        <audio src="{{ asset("parry.mp3") }}" style="display: none;" id="audio-player"></audio>
        <audio src="{{ asset("strike.mp3") }}" style="display: none;" id="audio-player-strike"></audio>
        <audio src="{{ asset("shield.mp3") }}" style="display: none;" id="audio-player-shield"></audio>
    </div>
    <div class="game-container" style="">
        <div class="ui">
            <h1 class="rounds">Round <span class="round-count"></span></h1>
            <h1 class="result" style="text-align: center">Result:</h1>
            <h1 class="current_score" style="text-align: center">Score:</h1>
        </div>
        <div class="arena" style="">
            <div class="user-choices">
                <ul style="">
                    <li><button id="1" class="player-choice">✊</button></li>
                    <li><button id="2" class="player-choice">🖐️</button></li>
                    <li><button id="3" class="player-choice">✌️</button></li>
                </ul>
                <h4>Choose wisely!</h4>
            </div>
            <div class="player-side">
                <h1 class="player-hp"></h1>
                <h1 class="player-hand">-</h1>
                <div class="player-avatar">player</div>
                <div class="ability">
                    <ul>
                        <li><button id="double-damage">⚔️</button></li>
                        <li><button id="immune">🛡️</button></li>
                        <li><button id="parry-damage">↪️</button></li>
                    </ul>
                    <h4>Ability: <span class="ability-container">-</span> </h4>
                </div>
            </div>
            <div class="enemy-side">
                <h1 class="enemy-hp"></h1>
                <h1 class="enemy-hand">-</h1>
                <div class="enemy-avatar">enemy</div>
            </div>
        </div>
    </div>

    <script>
        let choiceButtons = document.querySelectorAll(".player-choice");
        const parrySound = document.querySelector("#audio-player");
        const strikeSound = document.querySelector("#audio-player-strike");
        const shieldSound = document.querySelector("#audio-player-shield");
        let doubleDamage = document.querySelector("#double-damage");
        let immune = document.querySelector("#immune");
        let parryDamage = document.querySelector("#parry-damage");
        let choiceContainer = document.querySelector(".user-choices");
        let abilityContainer = document.querySelector(".ability-container");
        let animationTiming;
        let animationEase = ["ease-in", "ease-out", "ease-in-out", "linear"];
        let enemySelections = ["Rock", "Paper", "Scissors"];
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        let score = 0;
        let player = {
            hp: 3,
            abilities: "",
            isParried: false,
            playerHand: document.querySelector(".player-hand"),
            playerAvatar: document.querySelector('.player-avatar'),
            playerChoice: null,
            abilityUse: 3,
            enableAbilities: function () {
                if (this.abilities != "") {
                    this.abilityUse--;
                }
                if (this.abilityUse > 0) {
                    doubleDamage.disabled = false;
                    immune.disabled = false;
                    parryDamage.disabled = false;
                    doubleDamage.classList.remove("disable")
                    immune.classList.remove("disable")
                    parryDamage.classList.remove("disable")
                }
                doubleDamage.classList.remove("ability-active")
                immune.classList.remove("ability-active")
                parryDamage.classList.remove("ability-active")
                abilityContainer.innerHTML = "-"
                this.abilities = "";
            },
            attack: function () {
                if (event.animationName == "attack") {
                    player.playerAvatar.classList.remove("attack");
                    player.playerAvatar.classList.add("return");
                    if (player.abilities == "doubledamage") {
                        gameManager.score += 2;
                        enemy.hp -= 2;
                        gameManager.scoreElem.innerHTML = "Score: " + gameManager.score;
                    } else {
                        gameManager.score++;
                        gameManager.scoreElem.innerHTML = "Score: " + gameManager.score;
                        enemy.hp--;
                        strikeSound.play();
                    }
                    gameManager.rewriteHP();
                    if (enemy.hp <= 0) {
                        gameManager.roundManagement();
                    }
                } else {
                    gameManager.showChoices();
                    player.playerAvatar.classList.remove("return");
                }
            },



        }
        let enemy = {
            hp: 3,
            enemyHand: document.querySelector(".enemy-hand"),
            enemyAvatar: document.querySelector(".enemy-avatar"),
            enemySelections: ["Rock", "Paper", "Scissors"],
            enemyChoice: null,
            attack: function () {
                if (event.animationName == "attack") {
                    setTimeout(() => {
                        enemy.enemyAvatar.classList.remove("attack");
                        enemy.enemyAvatar.classList.add("return");
                    }, 200);
                    parryWindow();
                } else {
                    enemy.enemyAvatar.classList.remove("return");
                    gameManager.showChoices();
                }
            }

        }
        let gameManager = {
            roundCount: 1,
            score: 0,
            scoreElem: document.querySelector(".current_score"),
            distance: function () {
                const rect1 = player.playerAvatar.getBoundingClientRect();
                const rect2 = enemy.enemyAvatar.getBoundingClientRect();

                const center1X = rect1.left + rect1.width / 2;
                const center1Y = rect1.top + rect1.height / 2;
                const center2X = rect2.left + rect2.width / 2;
                const center2Y = rect2.top + rect2.height / 2;

                const dx = center1X - center2X;
                const dy = center1Y - center2Y;

                return Math.sqrt(dx * dx + dy * dy);
            },
            setup: function () {
                document.querySelector(".round-count").innerHTML = this.roundCount;
                document.querySelector(".player-hp").innerHTML = player.hp;
                document.querySelector(".enemy-hp").innerHTML = enemy.hp;
                this.scoreElem.innerHTML = "Score: " + this.score;
            },
            gameOver: function () {
                let form = document.createElement("form");
                form.setAttribute("method", "post");
                form.setAttribute("action", "/rps");
                form.setAttribute("id", "formScore")

                let inputScore = document.createElement("input");
                inputScore.setAttribute("name", "score");
                inputScore.setAttribute("type", "hidden");
                inputScore.setAttribute("value", gameManager.score);

                let csrf = document.createElement("input");
                csrf.setAttribute("name", "_token");
                csrf.setAttribute("type", "hidden");
                csrf.setAttribute("value", csrfToken);

                form.append(inputScore, csrf);
                document.body.appendChild(form);
                let formElem = document.getElementById("formScore");
                formElem.submit();
                formElem.remove();
            },
            showChoices: function () {
                choiceContainer.classList.remove("hidden");
                player.enableAbilities();
            },
            gameLogic: function (element) {
                let result = document.querySelector(".result");
                player.playerChoice = parseInt(element.getAttribute("id"));
                enemy.enemyChoice = Math.floor(Math.random() * 3) + 1;
                enemy.enemyHand.innerHTML = enemySelections[enemy.enemyChoice - 1];
                player.playerHand.innerHTML = enemySelections[player.playerChoice - 1];

                if (player.playerChoice == enemy.enemyChoice) {
                    result.innerHTML = "Draw";
                    doubleDamage.classList.add("disable")
                    immune.classList.add("disable")
                    parryDamage.classList.add("disable")
                    setTimeout(gameManager.showChoices, 2000);
                }
                if ((enemy.enemyChoice == 1 && player.playerChoice == 3) || (enemy.enemyChoice == 2 && player.playerChoice == 1) || (enemy.enemyChoice == 3 && player.playerChoice == 2)) {
                    result.innerHTML = "Lose";
                    animationTiming = Math.random() * 3;
                    let easeSelection = Math.floor(Math.random() * 4)
                    document.documentElement.style.setProperty('--animation-distance', `${-gameManager.distance() + 30}px`);
                    document.documentElement.style.setProperty("--animationTiming", `${animationTiming}s`);
                    document.documentElement.style.setProperty("--animationEase", `${animationEase[easeSelection]}`)
                    immune.disabled = true;
                    parryDamage.disabled = true;
                    doubleDamage.disabled = true;
                    doubleDamage.classList.add("disable")
                    immune.classList.add("disable")
                    parryDamage.classList.add("disable")
                    enemy.enemyAvatar.classList.add("attack");
                }
                if ((player.playerChoice == 1 && enemy.enemyChoice == 3) || (player.playerChoice == 2 && enemy.enemyChoice == 1) || (player.playerChoice == 3 && enemy.enemyChoice == 2)) {
                    result.innerHTML = "Win";
                    document.documentElement.style.setProperty("--animationTiming", `1s`);
                    document.documentElement.style.setProperty("--animationEase", `ease-in`)
                    document.documentElement.style.setProperty('--animation-distance', `${gameManager.distance() - 30}px`);
                    player.playerAvatar.classList.add("attack");
                    immune.disabled = true;
                    parryDamage.disabled = true;
                    doubleDamage.disabled = true;
                    doubleDamage.classList.add("disable")
                    immune.classList.add("disable")
                    parryDamage.classList.add("disable")
                }
            },
            roundManagement: function () {
                if (enemy.hp <= 0) {
                    enemy.hp = 3;
                    this.roundCount++;
                    player.abilityUse = 4;
                    this.rewriteHP();
                    document.querySelector(".round-count").innerHTML = gameManager.roundCount;
                } else {
                    this.gameOver();

                }
            },
            rewriteHP: function () {
                document.querySelector(".player-hp").innerHTML = player.hp;
                document.querySelector(".enemy-hp").innerHTML = enemy.hp;
            }


        }
        gameManager.setup();


        doubleDamage.addEventListener("click", () => {
            player.abilities = "doubledamage";
            doubleDamage.classList.add("ability-active")
            immune.classList.remove("ability-active")
            parryDamage.classList.remove("ability-active")
            abilityContainer.innerHTML = "Deal double damage on successful hits";
        })
        immune.addEventListener("click", () => {
            player.abilities = "immune";
            doubleDamage.classList.remove("ability-active")
            immune.classList.add("ability-active")
            parryDamage.classList.remove("ability-active")
            abilityContainer.innerHTML = "Be Immune if hit the next time";
        })
        parryDamage.addEventListener("click", () => {
            player.abilities = "parrydamage";
            doubleDamage.classList.remove("ability-active")
            immune.classList.remove("ability-active")
            parryDamage.classList.add("ability-active")
            abilityContainer.innerHTML = "Deal damage on the enemies on successful parry";
        })


        player.playerAvatar.addEventListener("animationend", player.attack);
        enemy.enemyAvatar.addEventListener("animationend", enemy.attack)
        choiceButtons.forEach(element => {
            element.addEventListener("click", () => {
                choiceContainer.classList.add("hidden");
                gameManager.gameLogic(element)
            })
        });


        function applyParry() {
            parrySound.play();
            if (player.abilities == "parrydamage") {
                enemy.hp--;
                gameManager.score++;
                gameManager.scoreElem.innerHTML = "Score: " + gameManager.score;
            }
            player.isParried = true;
        }


        function removeParry() {
            document.removeEventListener("keydown", applyParry);
            if (player.isParried) {
                player.isParried = false;
            } else {
                if (player.abilities != "immune") {
                    player.hp--;
                    strikeSound.play();
                } else {
                    shieldSound.play();
                }
            }
            if (enemy.hp <= 0 || player.hp <= 0) {
                gameManager.roundManagement();
            }
            gameManager.rewriteHP()
        }

        function parryWindow() {
            document.addEventListener("keydown", applyParry);
            setTimeout(removeParry, 200);
        }

    </script>
@endsection