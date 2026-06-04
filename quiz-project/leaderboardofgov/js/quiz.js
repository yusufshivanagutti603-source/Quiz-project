let score = 0;
let playerName = "";
let difficulty = "easy";

let questionCount = 0;
let maxQuestions = 10;

let timer;
let timeLeft = 15;

// Start the countdown timer
function startTimer() {
    timeLeft = 30;

    timer = setInterval(function() {
        document.getElementById("timer").innerText = "Time Left: " + timeLeft;
        timeLeft--;

        if (timeLeft < 0) {
            clearInterval(timer);
            nextQuestion(false); // timeout counts as wrong answer
        }
    }, 1000);
}

// Start the quiz
function startQuiz() {
    playerName = document.getElementById("playerName").value;

    if (playerName.trim() === "") {
        alert("Enter your name");
        return;
    }

    score = 0;
    questionCount = 0;
    difficulty = "easy";

    document.getElementById("score").innerText = "Score: " + score;
    document.getElementById("level").innerText = "Difficulty: " + difficulty;

    loadQuestion();
}

// Load a question from the server
function loadQuestion() {
    startTimer();

    fetch("get_question.php?difficulty=" + difficulty)
        .then(res => res.json())
        .then(data => {
            document.getElementById("question").innerText = data.question;

           let html = `
    <button id="btn1" onclick="checkAnswer(1, ${data.correct})">${data.option1}</button><br>
    <button id="btn2" onclick="checkAnswer(2, ${data.correct})">${data.option2}</button><br>
    <button id="btn3" onclick="checkAnswer(3, ${data.correct})">${data.option3}</button><br>
    <button id="btn4" onclick="checkAnswer(4, ${data.correct})">${data.option4}</button><br>
`;

            document.getElementById("options").innerHTML = html;
        });
}

// Check the selected answer
function checkAnswer(selected, correct) {
    clearInterval(timer);

    // Disable all buttons after click
    for (let i = 1; i <= 4; i++) {
        document.getElementById("btn" + i).disabled = true;
    }

    // Correct answer button
    let correctBtn = document.getElementById("btn" + correct);

    if (selected === correct) {
        // ✅ Correct click → green
        correctBtn.classList.add("correct");

        score += 10 + Math.max(timeLeft, 0);

        if (difficulty === "easy") difficulty = "medium";
        else if (difficulty === "medium") difficulty = "hard";

    } else {
        // ❌ Wrong click
        let selectedBtn = document.getElementById("btn" + selected);

        selectedBtn.classList.add("wrong");   // clicked → red
        correctBtn.classList.add("correct");  // correct → green

        if (difficulty === "hard") difficulty = "medium";
        else if (difficulty === "medium") difficulty = "easy";
    }

    setTimeout(() => {
        nextQuestion();
    }, 1500);
}

// Move to the next question
function nextQuestion(correct = true) {
    document.getElementById("score").innerText = "Score: " + score;
    document.getElementById("level").innerText = "Difficulty: " + difficulty;

    questionCount++;

    if (questionCount >= maxQuestions) {
        endQuiz();
        return;
    }

    loadQuestion();
}

// End the quiz and save the score
function endQuiz() {
    document.getElementById("question").innerText = "Quiz Finished!";
    document.getElementById("options").innerHTML = "";
    document.getElementById("result").innerText = "Final Score: " + score;
    document.getElementById("timer").innerText = "";

    fetch("save_score.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "name=" + encodeURIComponent(playerName) + "&score=" + score
    }).then(() => {
        loadLeaderboard();
    });
}

// Load leaderboard from the server
function loadLeaderboard() {
    fetch("get_leaderboard.php")
        .then(res => res.json())
        .then(data => {
            let html = "";
            data.forEach(player => {
                html += `<tr><td>${player.name}</td><td>${player.score}</td></tr>`;
            });
            document.getElementById("leaderboard").innerHTML = html;
        });
}

// Initialize leaderboard on page load
loadLeaderboard();