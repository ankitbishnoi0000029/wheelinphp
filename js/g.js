// =============================================
// MULTIPLE WHEEL GAME — No classes, plain JS
// Single master input + single SPIN ALL button
// Empty input = random values for all wheels
// =============================================

var wheels = []; // har wheel ka data ek object mein

var segments = ["0","1","2","3","4","5","6","7","8","9"];
var colors   = ["#EC2721","#008200","#EC2721","#008200",
                "#EC2721","#008200","#EC2721","#008200","#444C38","#16a34a"];

var CANVAS_SIZE  = 300;
var WHEEL_RADIUS = CANVAS_SIZE / 2;
var CENTER       = CANVAS_SIZE / 2;
var SPIN_DURATION = 10000; // 10 seconds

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
// DRAW — ek wheel draw karna
// =============================================
function drawWheel(w) {
    var ctx   = w.ctx;
    var arcSize = (2 * Math.PI) / segments.length;

    ctx.clearRect(0, 0, CANVAS_SIZE, CANVAS_SIZE);

    // segments draw karo
    for (var i = 0; i < segments.length; i++) {
        var startAngle = w.currentAngle + (i * arcSize);
        var endAngle   = startAngle + arcSize;

        // slice
        ctx.beginPath();
        ctx.moveTo(CENTER, CENTER);
        ctx.arc(CENTER, CENTER, WHEEL_RADIUS, startAngle, endAngle);
        ctx.closePath();
        ctx.fillStyle = colors[i];
        ctx.fill();

        // inner dark border
        ctx.lineWidth   = fontSize(4);
        ctx.strokeStyle = "#181a17";
        ctx.stroke();

        // outer yellow border per segment
        ctx.beginPath();
        ctx.arc(CENTER, CENTER, WHEEL_RADIUS, startAngle, endAngle);
        ctx.lineWidth   = fontSize(25);
        ctx.strokeStyle = "yellow";
        ctx.stroke();

        // text
        var textAngle  = startAngle + arcSize / 2;
        var textRadius = WHEEL_RADIUS - fontSize(50);
        var textX      = CENTER + Math.cos(textAngle) * textRadius;
        var textY      = CENTER + Math.sin(textAngle) * textRadius;

        ctx.save();
        ctx.translate(textX, textY);
        ctx.textAlign    = "center";
        ctx.textBaseline = "middle";
        ctx.fillStyle    = "#ecf2eb";
        ctx.font         = "900 " + fontSize(50) + "px Courier New";
        ctx.lineWidth    = fontSize(6);
        ctx.strokeStyle  = "black";
        ctx.strokeText(segments[i], 0, 0);
        ctx.fillText(segments[i], 0, 0);
        ctx.restore();
    }

    // outer thick yellow circle
    ctx.beginPath();
    ctx.arc(CENTER, CENTER, WHEEL_RADIUS, 0, 2 * Math.PI);
    ctx.lineWidth   = fontSize(12);
    ctx.strokeStyle = "yellow";
    ctx.stroke();

    // thin dark circle
    ctx.beginPath();
    ctx.arc(CENTER, CENTER, WHEEL_RADIUS, 0, 2 * Math.PI);
    ctx.lineWidth   = fontSize(2);
    ctx.strokeStyle = "#181a17";
    ctx.stroke();

    // center yellow circle
    ctx.beginPath();
    ctx.arc(CENTER, CENTER, fontSize(45), 0, 2 * Math.PI);
    ctx.fillStyle = "yellow";
    ctx.fill();

    // center result text
    ctx.fillStyle    = "#000";
    ctx.font         = "900 " + fontSize(40) + "px Arial";
    ctx.textAlign    = "center";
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
    ctx.fillStyle   = "yellow";
    ctx.fill();
    ctx.strokeStyle = "black";
    ctx.lineWidth   = fontSize(2);
    ctx.stroke();
}

// =============================================
// ANIMATION LOOP — har frame update + draw
// =============================================
function animateWheel(w) {
    if (w.spinning) {
        var elapsed  = Date.now() - w.spinStartTime;

        if (elapsed < SPIN_DURATION) {
            var progress      = elapsed / SPIN_DURATION;
            var easedProgress = easeOutCubic(progress);
            w.currentAngle    = w.startAngle + ((w.targetAngle - w.startAngle) * easedProgress);
        } else {
            // spin khatam
            w.currentAngle = w.targetAngle;
            w.spinning     = false;
            getResult(w);   // result calculate karo
        }
    }

    drawWheel(w);
    requestAnimationFrame(function() { animateWheel(w); });
}

// =============================================
// SPIN — ek wheel ko specific value pe spin karna
// =============================================
function spinWheel(w, targetValue) {
    if (w.spinning) return;

    w.result       = '';
    w.targetResult = String(targetValue);

    var targetIndex = segments.indexOf(w.targetResult);
    if (targetIndex === -1) return; // invalid

    var arcSize  = (2 * Math.PI) / segments.length;
    var rotations = 60;

    // desired final angle jahan pointer pe target segment aaye
    var desiredAngle     = -Math.PI / 2 - targetIndex * arcSize - arcSize / 2;
    var normalizedCurrent = ((w.currentAngle % (2 * Math.PI)) + (2 * Math.PI)) % (2 * Math.PI);
    var normalizedDesired = ((desiredAngle % (2 * Math.PI)) + (2 * Math.PI)) % (2 * Math.PI);

    var angleDiff = normalizedDesired - normalizedCurrent;
    if (angleDiff > 0) {
        angleDiff = angleDiff - (2 * Math.PI);
    }

    w.startAngle  = w.currentAngle;
    w.targetAngle = w.currentAngle + angleDiff - (rotations * 2 * Math.PI);

    w.spinStartTime = Date.now();
    w.spinning      = true;
}

// =============================================
// RESULT — spin khatam hone pe result dekho
// =============================================
function getResult(w) {
    var arcSize          = (2 * Math.PI) / segments.length;
    var normalizedAngle  = ((w.currentAngle % (2 * Math.PI)) + (2 * Math.PI)) % (2 * Math.PI);
    var pointerAngle     = (3 * Math.PI / 2);
    var relativeAngle    = (pointerAngle - normalizedAngle + 2 * Math.PI) % (2 * Math.PI);
    var index            = Math.floor(relativeAngle / arcSize) % segments.length;

    w.result = segments[index];

    console.log("╔════════════════════════════╗");
    console.log("║  " + w.name + " - RESULT          ║");
    console.log("╠════════════════════════════╣");
    console.log("  Target  : " + w.targetResult);
    console.log("  Result  : " + w.result);
    console.log("  Match   : " + (w.result === w.targetResult ? "✅ CORRECT!" : "❌ WRONG!"));
    console.log("╚════════════════════════════╝");
}

// =============================================
// PARSE INPUT — master input se values array banao
// =============================================
function parseInputValues(totalWheels) {
    var raw = document.getElementById('masterInput').value.trim();

    // empty hai to sab random
    if (raw === '') {
        var arr = [];
        for (var i = 0; i < totalWheels; i++) {
            arr.push(randomDigit());
        }
        return arr;
    }

    // split karo — comma, space, ya har character
    var parts;
    if (raw.indexOf(',') !== -1) {
        parts = raw.split(',');
    } else if (raw.indexOf(' ') !== -1) {
        parts = raw.split(/\s+/);
    } else {
        parts = raw.split(''); // har char alag
    }

    // validate, missing = random
    var values = [];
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

// =============================================
// SPIN ALL — master button click
// =============================================
function spinAll() {
    // agar koi wheel spin kar raha hai to block karo
    for (var i = 0; i < wheels.length; i++) {
        if (wheels[i].spinning) return;
    }

    var values = parseInputValues(wheels.length);

    document.getElementById('masterSpinBtn').disabled = true;

    for (var i = 0; i < wheels.length; i++) {
        spinWheel(wheels[i], values[i]);
    }

    // 10.5 second baad button re-enable
    setTimeout(function() {
        document.getElementById('masterSpinBtn').disabled = false;
    }, SPIN_DURATION + 500);
}

// =============================================
// INIT — page load hone pe sab wheels banao
// =============================================
window.addEventListener('load', function() {
    var containers = document.querySelectorAll('.container');

    for (var i = 0; i < containers.length; i++) {
        var canvas  = containers[i].querySelector('.canvas');
        var name    = containers[i].querySelector('h3').textContent;
        var ctx     = canvas.getContext('2d');

        canvas.width  = CANVAS_SIZE;
        canvas.height = CANVAS_SIZE;

        var arcSize = (2 * Math.PI) / segments.length;
        var initAngle = -Math.PI / 2 - arcSize / 2;

        // wheel data object
        var w = {
            name           : name,
            canvas         : canvas,
            ctx            : ctx,
            currentAngle   : initAngle,
            startAngle     : initAngle,
            targetAngle    : initAngle,
            spinStartTime  : 0,
            spinning       : false,
            result         : '',
            targetResult   : ''
        };

        wheels.push(w);
        drawWheel(w);
        animateWheel(w);   // animation loop start

        console.log("✅ " + name + " initialized!");
    }

    console.log("🎡 Total " + wheels.length + " wheels ready!");

    // master button event
    document.getElementById('masterSpinBtn').addEventListener('click', spinAll);

    // Enter key
    document.getElementById('masterInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') spinAll();
    });

    // sirf digits, comma, space allow karo
    document.getElementById('masterInput').addEventListener('input', function(e) {
        e.target.value = e.target.value.replace(/[^0-9,\s]/g, '');
    });
});