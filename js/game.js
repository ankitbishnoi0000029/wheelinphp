// =============================================
// MULTIPLE WHEEL GAME WITH TIMED ROUNDS
// Match: 9:00 AM - 9:15 PM IST (Indian Time)
// Each Round: 15 minutes
// All users see same synchronized timer
// =============================================

var wheels = [];
var segments = ["0", "1", "2", "3", "4", "5", "6", "7", "8", "9"];
var colors = ["#EC2721", "#008200", "#EC2721", "#008200",
    "#EC2721", "#008200", "#EC2721", "#008200", "#444C38", "#16a34a"];

var CANVAS_SIZE = 300;
var WHEEL_RADIUS = CANVAS_SIZE / 2;
var CENTER = CANVAS_SIZE / 2;
var SPIN_DURATION = 10000; // 10 seconds

// ── TIMING CONFIGURATION ──
var MATCH_START_HOUR = 9;   // 9 AM
var MATCH_START_MIN = 0;
var MATCH_END_HOUR = 21;  // 9 PM (21:00 in 24-hour format)
var MATCH_END_MIN = 15;
var ROUND_DURATION = 2;  // 15 minutes per round

var currentRound = {
    number: 0,
    startTime: null,
    endTime: null,
    isActive: false,
    showResultdisplay: [],
    result: []
};

var timerInterval = null;

// ── utility ──
function randomDigit() {
    return String(Math.floor(Math.random() * 10));
}

function easeOutCubic(t) {
    return 1 - Math.pow(1 - t, 3);
}

function fontSize(base) {
    return base * (CANVAS_SIZE / 500);
}

// =============================================
// TIMER & ROUND MANAGEMENT
// =============================================

// Get current IST time
function getISTTime() {
    var now = new Date();
    // Convert to IST (UTC +5:30)
    var utc = now.getTime() + (now.getTimezoneOffset() * 60000);
    var istTime = new Date(utc + (3600000 * 5.5)); // +5:30 hours
    return istTime;
}

// Check if current time is within match hours
function isMatchTime() {
    var ist = getISTTime();
    var hours = ist.getHours();
    var mins = ist.getMinutes();

    var currentMinutes = hours * 60 + mins;
    var startMinutes = MATCH_START_HOUR * 60 + MATCH_START_MIN;
    var endMinutes = MATCH_END_HOUR * 60 + MATCH_END_MIN;

    return currentMinutes >= startMinutes && currentMinutes <= endMinutes;
}

// Get current round number
function getCurrentRoundNumber() {
    var ist = getISTTime();
    var hours = ist.getHours();
    var mins = ist.getMinutes();

    var currentMinutes = hours * 60 + mins;
    var startMinutes = MATCH_START_HOUR * 60 + MATCH_START_MIN;

    if (currentMinutes < startMinutes) return 0;

    var minutesSinceStart = currentMinutes - startMinutes;
    return Math.floor(minutesSinceStart / ROUND_DURATION) + 1;
}

// Calculate round start and end times
function getRoundTimes(roundNum) {
    if (roundNum === 0) return { start: null, end: null };

    var ist = getISTTime();
    ist.setHours(MATCH_START_HOUR, MATCH_START_MIN, 0, 0);

    var minutesToAdd = (roundNum - 1) * ROUND_DURATION;
    var roundStart = new Date(ist.getTime() + minutesToAdd * 60000);
    var roundEnd = new Date(roundStart.getTime() + ROUND_DURATION * 60000);

    return { start: roundStart, end: roundEnd };
}

// Format time as HH:MM:SS
function formatTime(seconds) {
    var hrs = Math.floor(seconds / 3600);
    var mins = Math.floor((seconds % 3600) / 60);
    var secs = seconds % 60;

    return (hrs > 0 ? padZero(hrs) + ':' : '') +
        padZero(mins) + ':' + padZero(secs);
}

function padZero(num) {
    return num < 10 ? '0' + num : num;
}

// Update timer display
function updateTimer() {
    var timerDisplay = document.getElementById('timerDisplay');
    var roundDisplay = document.getElementById('roundNumber');
    var statusDisplay = document.getElementById('matchStatus');

    if (!isMatchTime()) {
        var ist = getISTTime();
        var hours = ist.getHours();

        if (hours < MATCH_START_HOUR) {
            // Before match starts
            statusDisplay.textContent = '⏰ Match Not Started';
            statusDisplay.className = 'match-status waiting';
            timerDisplay.textContent = 'Match starts at 9:00 AM IST';
            roundDisplay.textContent = 'Round: -';
            currentRound.isActive = false;
        } else {
            // After match ends
            statusDisplay.textContent = '✅ Match Ended';
            statusDisplay.className = 'match-status ended';
            timerDisplay.textContent = 'Match ended at 9:15 PM IST';
            roundDisplay.textContent = 'Round: Finished';
            currentRound.isActive = false;
        }
        return;
    }

    // Match is active
    var roundNum = getCurrentRoundNumber();
    var times = getRoundTimes(roundNum);

    if (!times.start || !times.end) return;

    var now = getISTTime();
    var timeLeft = Math.floor((times.end - now) / 1000);

    if (timeLeft < 0) {
        timeLeft = 0;
    }

    // Update round if changed
    if (currentRound.number !== roundNum) {
        currentRound.number = roundNum;
        currentRound.startTime = times.start;
        currentRound.endTime = times.end;
        currentRound.isActive = true;

        console.log("🎯 NEW ROUND STARTED!");
        console.log("Round: " + roundNum);
        console.log("Start: " + times.start.toLocaleTimeString('en-IN'));
        console.log("End: " + times.end.toLocaleTimeString('en-IN'));
    }

    // Update displays
    statusDisplay.textContent = '🔴 LIVE';
    statusDisplay.className = 'match-status live';
    roundDisplay.textContent = 'Round: ' + roundNum;
    timerDisplay.textContent = formatTime(timeLeft);

    // Enable/disable spin button
    var anySpinning = false;
    for (var i = 0; i < wheels.length; i++) {
        if (wheels[i].spinning) {
            anySpinning = true;
            break;
        }
    }

    // Warning when time is low
    if (timeLeft <= 30 && timeLeft > 0) {
        timerDisplay.style.color = '#ff4444';
        timerDisplay.style.fontWeight = 'bold';

    } else {
        timerDisplay.style.color = '#fff';
        timerDisplay.style.fontWeight = '600';
    }
    if (timeLeft <= 30 && timeLeft > 29) {
        $.ajax({
            url: "../config/functions.php",
            data: { action: 'get_selected_value' },
            type: "GET",
            dataType: "json",
            success: function (response) {
                console.log("Server Result:", response);
                currentRound.result = response;
            }
        });

    }
    if (timeLeft <= 10 && timeLeft > 0) {
        spinAll();
    }
    if (timeLeft === 0) {

        $.ajax({
            url: "../config/functions.php",
            data: { action: 'get_history_result' },
            type: "GET",
            dataType: "json",
            success: function (response) {
                console.log("History Result:", response);
                showResultUi(response.data);
                if (response.status === "success") {
                    currentRound.result = response.data;   // store result
                    // show on screen

                    $.ajax({
                        url: "../config/functions.php",
                        data: { action: 'clear' },
                        type: "GET",
                        dataType: "json",
                        success: function (clr) {
                            console.log("History Cleared:", clr);
                        },
                        error: function (xhr) {
                            console.error("Clear Error:", xhr.responseText);
                        }
                    });

                } else {
                    console.warn("No history result found");
                }
            },
            error: function (xhr) {
                console.error("Fetch Error:", xhr.responseText);
            }
        });

    }

}

// Start timer system
function startTimerSystem() {
    updateTimer(); // Initial update
    timerInterval = setInterval(updateTimer, 1000);
}

// =============================================
// DRAW — ek wheel draw karna
// =============================================
function drawWheel(w) {
    var ctx = w.ctx;
    var arcSize = (2 * Math.PI) / segments.length;

    ctx.clearRect(0, 0, CANVAS_SIZE, CANVAS_SIZE);

    // segments draw karo
    for (var i = 0; i < segments.length; i++) {
        var startAngle = w.currentAngle + (i * arcSize);
        var endAngle = startAngle + arcSize;

        // slice
        ctx.beginPath();
        ctx.moveTo(CENTER, CENTER);
        ctx.arc(CENTER, CENTER, WHEEL_RADIUS, startAngle, endAngle);
        ctx.closePath();
        ctx.fillStyle = colors[i];
        ctx.fill();

        // inner dark border
        ctx.lineWidth = fontSize(4);
        ctx.strokeStyle = "#181a17";
        ctx.stroke();

        // outer yellow border per segment
        ctx.beginPath();
        ctx.arc(CENTER, CENTER, WHEEL_RADIUS, startAngle, endAngle);
        ctx.lineWidth = fontSize(25);
        ctx.strokeStyle = "yellow";
        ctx.stroke();

        // text
        var textAngle = startAngle + arcSize / 2;
        var textRadius = WHEEL_RADIUS - fontSize(50);
        var textX = CENTER + Math.cos(textAngle) * textRadius;
        var textY = CENTER + Math.sin(textAngle) * textRadius;

        ctx.save();
        ctx.translate(textX, textY);
        ctx.textAlign = "center";
        ctx.textBaseline = "middle";
        ctx.fillStyle = "#ecf2eb";
        ctx.font = "900 " + fontSize(50) + "px Courier New";
        ctx.lineWidth = fontSize(6);
        ctx.strokeStyle = "black";
        ctx.strokeText(segments[i], 0, 0);
        ctx.fillText(segments[i], 0, 0);
        ctx.restore();
    }

    // outer thick yellow circle
    ctx.beginPath();
    ctx.arc(CENTER, CENTER, WHEEL_RADIUS, 0, 2 * Math.PI);
    ctx.lineWidth = fontSize(12);
    ctx.strokeStyle = "yellow";
    ctx.stroke();

    // thin dark circle
    ctx.beginPath();
    ctx.arc(CENTER, CENTER, WHEEL_RADIUS, 0, 2 * Math.PI);
    ctx.lineWidth = fontSize(2);
    ctx.strokeStyle = "#181a17";
    ctx.stroke();

    // center yellow circle
    ctx.beginPath();
    ctx.arc(CENTER, CENTER, fontSize(45), 0, 2 * Math.PI);
    ctx.fillStyle = "yellow";
    ctx.fill();

    // center result text
    ctx.fillStyle = "#000";
    ctx.font = "900 " + fontSize(40) + "px Arial";
    ctx.textAlign = "center";
    ctx.textBaseline = "middle";
    ctx.fillText(w.result, CENTER, CENTER);

    // top pointer (triangle)
    var pw = fontSize(10);
    var pt = fontSize(10);
    var pb = fontSize(50);

    ctx.beginPath();
    ctx.moveTo(CENTER - pw, pt);
    ctx.lineTo(CENTER + pw, pt);
    ctx.lineTo(CENTER, pb);
    ctx.fillStyle = "yellow";
    ctx.fill();
    ctx.strokeStyle = "black";
    ctx.lineWidth = fontSize(2);
    ctx.stroke();
}

// =============================================
// ANIMATION LOOP — har frame update + draw
// =============================================
function animateWheel(w) {
    if (w.spinning) {
        var elapsed = Date.now() - w.spinStartTime;

        if (elapsed < SPIN_DURATION) {
            var progress = elapsed / SPIN_DURATION;
            var easedProgress = easeOutCubic(progress);
            w.currentAngle = w.startAngle + ((w.targetAngle - w.startAngle) * easedProgress);
        } else {
            // spin khatam
            w.currentAngle = w.targetAngle;
            w.spinning = false;
            getResult(w);   // result calculate karo
        }
    }

    drawWheel(w);
    requestAnimationFrame(function () { animateWheel(w); });
}

// =============================================
// SPIN — ek wheel ko specific value pe spin karna
// =============================================
function spinWheel(w, targetValue) {
    if (w.spinning) return;

    w.result = '';
    w.targetResult = String(targetValue);

    var targetIndex = segments.indexOf(w.targetResult);
    if (targetIndex === -1) return; // invalid

    var arcSize = (2 * Math.PI) / segments.length;
    var rotations = 60;

    // desired final angle jahan pointer pe target segment aaye
    var desiredAngle = -Math.PI / 2 - targetIndex * arcSize - arcSize / 2;
    var normalizedCurrent = ((w.currentAngle % (2 * Math.PI)) + (2 * Math.PI)) % (2 * Math.PI);
    var normalizedDesired = ((desiredAngle % (2 * Math.PI)) + (2 * Math.PI)) % (2 * Math.PI);

    var angleDiff = normalizedDesired - normalizedCurrent;
    if (angleDiff > 0) {
        angleDiff = angleDiff - (2 * Math.PI);
    }

    w.startAngle = w.currentAngle;
    w.targetAngle = w.currentAngle + angleDiff - (rotations * 2 * Math.PI);

    w.spinStartTime = Date.now();
    w.spinning = true;
}

// =============================================
// RESULT — spin khatam hone pe result dekho
// =============================================
function getResult(w) {
    var arcSize = (2 * Math.PI) / segments.length;
    var normalizedAngle = ((w.currentAngle % (2 * Math.PI)) + (2 * Math.PI)) % (2 * Math.PI);
    var pointerAngle = (3 * Math.PI / 2);
    var relativeAngle = (pointerAngle - normalizedAngle + 2 * Math.PI) % (2 * Math.PI);
    var index = Math.floor(relativeAngle / arcSize) % segments.length;

    w.result = segments[index];

    // console.log("╔════════════════════════════╗");
    // console.log("║  " + w.name + " - RESULT          ║");
    // console.log("╠════════════════════════════╣");
    // console.log("  Round   : " + currentRound.number);
    // console.log("  Target  : " + w.targetResult);
    // console.log("  Result  : " + w.result);
    // console.log("  Match   : " + (w.result === w.targetResult ? "✅ CORRECT!" : "❌ WRONG!"));
    // console.log("╚════════════════════════════╝");


}

// =============================================
// PARSE INPUT — master input se values array banao
// =============================================

function parseInputValues(totalWheels) {

    var raw = currentRound.result;

    var values = [];

    // 🎯 CASE 1: Server ne array diya
    if (Array.isArray(raw) && raw.length > 0) {

        for (var i = 0; i < totalWheels; i++) {
            var val = raw[i];

            if (/^[0-9]$/.test(String(val))) {
                values.push(String(val));
            } else {
                values.push(randomDigit());
            }
        }

        return values;
    }

    // 🎯 CASE 2: null / undefined / empty → random
    if (!raw || raw.length === 0) {
        for (var i = 0; i < totalWheels; i++) {
            values.push(randomDigit());
        }
        return values;
    }

    // 🎯 CASE 3: Agar kabhi string aaye
    var parts;

    if (typeof raw === "string") {
        if (raw.indexOf(',') !== -1) {
            parts = raw.split(',');
        } else if (raw.indexOf(' ') !== -1) {
            parts = raw.split(/\s+/);
        } else {
            parts = raw.split('');
        }
    } else {
        parts = [];
    }

    for (var i = 0; i < totalWheels; i++) {
        var val = parts[i] ? parts[i].trim() : '';
        if (/^[0-9]$/.test(val)) {
            values.push(val);
        } else {
            values.push(randomDigit());
        }
    }

    return values;
}



// function parseInputValues(totalWheels) {
//     var raw = currentRound.result;
//     // empty hai to sab random
//     if (raw === '') {
//         var arr = [];
//         for (var i = 0; i < totalWheels; i++) {
//             arr.push(randomDigit());
//         }
//         return arr;
//     }

//     // split karo — comma, space, ya har character
//     var parts;
//     if (raw.indexOf(',') !== -1) {
//         parts = raw.split(',');
//     } else if (raw.indexOf(' ') !== -1) {
//         parts = raw.split(/\s+/);
//     } else {
//         parts = raw.split(''); // har char alag
//     }

//     // validate, missing = random
//     var values = [];
//     for (var i = 0; i < totalWheels; i++) {
//         var val = parts[i] ? parts[i].trim() : '';
//         if (/^[0-9]$/.test(val)) {
//             values.push(val);
//         } else {
//             values.push(randomDigit());
//         }
//     }
//     return values;
// }

// =============================================
// SPIN ALL — master button click
// =============================================
function spinAll() {
    // Check if match is active
    if (!currentRound.isActive || !isMatchTime()) {
        alert('⏰ Match is not active right now!\nMatch timing: 9:00 AM - 9:15 PM IST');
        return;
    }

    // Check if round has time left
    var now = getISTTime();
    var timeLeft = Math.floor((currentRound.endTime - now) / 1000);
    if (timeLeft <= 0) {
        alert('⏱️ Current round has ended!\nPlease wait for next round.');
        return;
    }

    // agar koi wheel spin kar raha hai to block karo
    for (var i = 0; i < wheels.length; i++) {
        if (wheels[i].spinning) return;
    }

    var values = parseInputValues(wheels.length);

    console.log("🎲 SPINNING ALL WHEELS - Round " + currentRound.number);
    console.log("Values: " + values);

    var arr = ['A1', 'A2', 'B1', 'B2', 'C1', 'C2'];
    var payload = {};
    for (var i = 0; i < arr.length; i++) {
        payload[arr[i]] = values[i];
    }
    $.ajax({
        url: "../config/functions.php",
        type: "POST",
        dataType: "json",
        data: {
            action: "saveResult",
            results: payload,
            date: new Date().toISOString()
        },
        success: function (res) {
            console.log(res);
        }
    });




    for (var i = 0; i < wheels.length; i++) {
        spinWheel(wheels[i], values[i]);
    }

    // 10.5 second baad button re-enable (agar round active hai)
    setTimeout(function () {
        if (currentRound.isActive) {
            var now = getISTTime();
            var timeLeft = Math.floor((currentRound.endTime - now) / 1000);
        }
    }, SPIN_DURATION + 500);
}


function showResultUi(result) {
    if (!result) return;

    let A = (result.A1 ?? '') + (result.A2 ?? '');
    let B = (result.B1 ?? '') + (result.B2 ?? '');
    let C = (result.C1 ?? '') + (result.C2 ?? '');

    $("#resultA").text(A || '--');
    $("#resultB").text(B || '--');
    $("#resultC").text(C || '--');
}

function setWheelToResult(w, value) {
    var val = String(value);
    var index = segments.indexOf(val);
    if (index === -1) return;

    var arcSize = (2 * Math.PI) / segments.length;

    // pointer top pe hai, to wheel ko ulta rotate karte hain
    var desiredAngle = -Math.PI / 2 - index * arcSize - arcSize / 2;

    w.currentAngle = desiredAngle;
    w.startAngle = desiredAngle;
    w.targetAngle = desiredAngle;
    w.spinning = false;
    w.result = val;

    drawWheel(w);
}

// =============================================
// INIT — page load hone pe sab wheels banao
// =============================================
window.addEventListener('load', function () {


    var containers = document.querySelectorAll('.container');

    for (var i = 0; i < containers.length; i++) {
        var canvas = containers[i].querySelector('.canvas');
        var name = containers[i].querySelector('h3').textContent;
        var ctx = canvas.getContext('2d');

        canvas.width = CANVAS_SIZE;
        canvas.height = CANVAS_SIZE;

        var arcSize = (2 * Math.PI) / segments.length;
        var initAngle = -Math.PI / 2 - arcSize / 2;

        // wheel data object
        var w = {
            name: name,
            canvas: canvas,
            ctx: ctx,
            currentAngle: initAngle,
            startAngle: initAngle,
            targetAngle: initAngle,
            spinStartTime: 0,
            spinning: false,
            result: '',
            targetResult: ''
        };

        wheels.push(w);
        drawWheel(w);
        animateWheel(w);   // animation loop start

        console.log("✅ " + name + " initialized!");
    }

    console.log("🎡 Total " + wheels.length + " wheels ready!");
    $.ajax({
        url: "../config/functions.php",
        data: { action: 'get_history_result' },
        type: "GET",
        dataType: "json",
        success: function (response) {
            console.log("History Result:", response);

            if (response.status === "success" && response.data) {

                // server object → values array banaya
                var values = Object.values(response.data);

                for (var i = 0; i < wheels.length; i++) {
                    var val = values[i] ?? randomDigit();
                    setWheelToResult(wheels[i], val);  // 🔥 wheel ko correct number pe set karo
                }

                showResultUi(response.data);
            }
        },
        error: function (xhr) {
            console.error("Fetch Error:", xhr.responseText);
        }
    });

    // Start timer system
    startTimerSystem();
    console.log(w.result,"wwwwwwwwwwwwww");

    console.log("⏰ Timer system started!");
    console.log("Match Time: 9:00 AM - 9:15 PM IST");
    console.log("Round Duration: 15 minutes");
});