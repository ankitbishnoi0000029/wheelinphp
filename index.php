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
                            <div class="card-value " id="resultA">--</div>
                        </div>

                        <div class="result-card card-b">
                            <div class="card-label">B</div>
                            <div class="card-value" id="resultB">--</div>
                        </div>

                        <div class="result-card card-c">
                            <div class="card-label">C</div>
                            <div class="card-value" id="resultC">--</div>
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