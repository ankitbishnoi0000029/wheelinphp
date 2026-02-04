<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiple Wheel Game - Timed Rounds</title>
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>
    <div class="main-section">

        <!-- LEFT: 6 wheels -->
        <div class="wheels-wrapper left-section">

            <!-- A GROUP -->
            <div class="wheel-group">
                <h2 class="group-title">A</h2>
                <div class="group-wheels">
                    <div class="container">
                        <h3>A1</h3>
                        <div class="wheel-container" id="wheel-container-A1">
                            <canvas class="canvas"></canvas>
                        </div>
                    </div>
                    <div class="container">
                        <h3>A2</h3>
                        <div class="wheel-container" id="wheel-container-A2">
                            <canvas class="canvas"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- B GROUP -->
            <div class="wheel-group">
                <h2 class="group-title">B</h2>
                <div class="group-wheels">
                    <div class="container">
                        <h3>B1</h3>
                        <div class="wheel-container" id="wheel-container-B1">
                            <canvas class="canvas"></canvas>
                        </div>
                    </div>
                    <div class="container">
                        <h3>B2</h3>
                        <div class="wheel-container" id="wheel-container-B2">
                            <canvas class="canvas"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- C GROUP -->
            <div class="wheel-group">
                <h2 class="group-title">C</h2>
                <div class="group-wheels">
                    <div class="container">
                        <h3>C1</h3>
                        <div class="wheel-container" id="wheel-container-C1">
                            <canvas class="canvas"></canvas>
                        </div>
                    </div>
                    <div class="container">
                        <h3>C2</h3>
                        <div class="wheel-container" id="wheel-container-C2">
                            <canvas class="canvas"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- RIGHT: master control -->
        <div class="right-section">
            <div class="master-panel">
                <h2>🎡 Master Control</h2>

                <!-- Timer Section -->
                <div class="timer-section">
                    <div class="match-status waiting" id="matchStatus">⏰ Loading...</div>
                    <div class="round-info" id="roundNumber">Round: -</div>
                    <div class="timer-display" id="timerDisplay">--:--</div>
                    <div class="match-time-info">
                        Match Time: 9:00 AM - 9:15 PM IST<br>
                        <small>15 minutes per round</small>
                    </div>
                </div>

                <label>
                    Enter values for all 6 wheels<br>
                    <small>
                        <code>3,5,1,7,2,8</code> or <code>351728</code><br>
                        Leave empty for random
                    </small>
                </label>

                <input
                    type="text"
                    id="masterInput"
                    class="masterInput"
                    placeholder="e.g. 1,2,3,4,5,6"
                    maxlength="20"
                    autocomplete="off">

                <div class="wheel-labels">
                    <span>A1</span>
                    <span>A2</span>
                    <span>B1</span>
                    <span>B2</span>
                    <span>C1</span>
                    <span>C2</span>
                </div>

                <button id="masterSpinBtn" class="masterSpinBtn">
                    🔄 SPIN ALL
                </button>
                <div class="live-results">
                    <div class="results-header">
                        <div class="header-content">
                            <h2>LIVE RESULTS</h2>
                            <div class="live-indicator">
                                <span class="pulse-dot"></span>
                                LIVE
                            </div>
                        </div>
                    </div>

                    <div class="results-grid">
                        <div class="result-card card-a">
                            <div class="card-label">A</div>
                            <div class="card-value">05</div>
                        </div>

                        <div class="result-card card-b">
                            <div class="card-label">B</div>
                            <div class="card-value">81</div>
                        </div>

                        <div class="result-card card-c">
                            <div class="card-label">C</div>
                            <div class="card-value">94</div>
                        </div>
                    </div>
                </div>


                <a href="./history/index.php">History</a>
            </div>
        </div>

    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
        crossorigin="anonymous"></script>

    <script type="text/javascript" src="./js/game.js"></script>
</body>

</html>