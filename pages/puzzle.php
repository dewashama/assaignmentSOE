<?php
/**
 * Puzzle page (view only).
 *
 * All game rules live in backend/services/GameService.php and are reached through
 * the JSON endpoints in backend/api/. This page just renders the shell and hands
 * the CSRF token to the JavaScript (assets/js/game.js), which does the rest.
 *
 * AI assistance: structured/rewritten with Claude (Anthropic), Nov 2026 - see docs/AI-ACKNOWLEDGEMENTS.md.
 */

declare(strict_types=1);
require_once __DIR__ . '/../backend/config.php';

$userId = require_login('login.php');

$game        = new GameService($pdo, new BananaApiService());
$points      = $game->getPoints($userId);
$solvedCount = $game->getSolvedCount($userId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Royal Puzzle | Banana Quest</title>
    <link rel="stylesheet" href="../assets/css/common.css">
    <link rel="stylesheet" href="../assets/css/puzzle.css">
</head>
<body class="puzzle-page">

<main class="welcome" id="game"
      data-csrf="<?= e(csrf_token()) ?>"
      data-api="../backend/api">

    <p class="eyebrow">🌼 THE ROYAL PUZZLE CHAMBER 🌼</p>
    <h1>Solve the Puzzle!</h1>

    <p class="points-banner">✨ Star Points: <span id="points"><?= $points ?></span> ✨</p>
    <p class="status">Adventure progress: <span id="progress"><?= $solvedCount ?></span> / <?= GameService::TOTAL_PUZZLES ?> puzzles</p>

    <p id="message" class="status" role="status" aria-live="polite" hidden></p>
    <div id="hint-box" class="hint-box" hidden></div>

    <div id="revealed-box" class="revealed-box" hidden>
        🔮 The correct answer was <strong id="revealed-value"></strong>.
    </div>

    <!-- Active puzzle (filled in by game.js) -->
    <section id="puzzle-area" hidden>
        <p class="subtitle">Study the picture and find the missing number.</p>

        <div class="difficulty-panel">
            <h3>🌟 Choose Your Challenge!</h3>
            <form id="difficulty-form" class="difficulty-form">
                <select id="difficulty" name="difficulty">
                    <option value="easy">Easy — 10 Attempts — 20 ⭐</option>
                    <option value="medium">Medium — 5 Attempts — 30 ⭐</option>
                    <option value="hard">Hard — 3 Attempts — 50 ⭐</option>
                </select>
                <button type="submit" id="difficulty-btn" class="quest-button">Confirm Difficulty ✨</button>
                <p id="difficulty-locked" class="difficulty-locked" hidden>🔒 Difficulty locked for this puzzle.</p>
            </form>
            <p>Current mode: <strong id="mode"></strong></p>
            <div class="attempt-counter">
                ❤️ Attempts remaining: <span id="attempts-left"></span> / <span id="attempts-max"></span>
            </div>
        </div>

        <div class="puzzle-frame">
            <img id="puzzle-image" class="puzzle-image" alt="Banana number puzzle">
        </div>

        <form id="answer-form" autocomplete="off">
            <p><label for="answer">What is the missing number? 🍌</label></p>
            <input type="text" id="answer" name="answer" inputmode="numeric"
                   pattern="[0-9]*" maxlength="10" placeholder="Your magical answer..." required>
            <button type="submit" id="answer-btn" class="quest-button" disabled>Submit Answer ✨</button>
        </form>

        <div class="puzzle-actions">
            <button type="button" id="hint-btn" class="hint-button">🍃 Get a Hint — <?= GameService::HINT_COST ?> ⭐</button>
            <button type="button" id="reveal-btn" class="reveal-button">🔮 Reveal Answer — <?= GameService::REVEAL_COST ?> ⭐</button>
        </div>
        <p id="action-note" class="action-note"></p>
        <p class="coming-soon">A correct answer earns <span id="reward"></span> Star Points!</p>
    </section>

    <!-- Between puzzles / after an error -->
    <section id="between" hidden>
        <p id="between-text"></p>
        <button type="button" id="next-btn" class="quest-button">Next Puzzle ✨</button>
    </section>

    <!-- All puzzles solved -->
    <section id="finished" class="grand-finale" hidden>
        <h2>👑 You completed Banana Quest!</h2>
        <p>You've solved all <?= GameService::TOTAL_PUZZLES ?> puzzles and explored the Banana Kingdom,
           Whispering Woods, and Crystal Mountains!</p>
        <p>You're a true Royal Champion! 🌟</p>
        <a class="quest-button" href="adventure.php">View My Adventure Map 🗺️</a>
    </section>

    <noscript><p class="status">Banana Quest needs JavaScript to play the puzzles.</p></noscript>

    <p><a class="back-link" href="adventure.php">← Back to Adventure Map</a></p>
    <p><a class="back-link" href="../dashboard.php">Back to Your Kingdom</a></p>
</main>

<script src="../assets/js/api.js"></script>
<script src="../assets/js/points.js"></script>
<script src="../assets/js/game.js"></script>
</body>
</html>
