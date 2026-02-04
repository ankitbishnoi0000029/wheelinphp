<?php
// alert.php - Save this in your project root or includes folder

/**
 * Display beautiful alert and redirect
 * 
 * @param string $type      Type of alert ('success', 'error', 'warning', 'info')
 * @param string $message   Message to display
 * @param string $redirect  URL to redirect to (optional)
 * @param int    $delay     Auto-redirect delay in milliseconds (default: 3000ms for redirects)
 * @param bool   $showClose Show close button (default: true)
 * @return void
 */
function showAlert($type = 'success', $message = '', $redirect = null, $delay = 3000, $showClose = true)
{
    // Define color schemes for different alert types
    $themes = [
        'success' => [
            'bg' => '#d1fae5',
            'border' => '#10b981',
            'text' => '#065f46',
            'icon' => '✓',
            'title' => 'Success!'
        ],
        'error' => [
            'bg' => '#fee2e2',
            'border' => '#ef4444',
            'text' => '#991b1b',
            'icon' => '✗',
            'title' => 'Error!'
        ],
        'warning' => [
            'bg' => '#fef3c7',
            'border' => '#f59e0b',
            'text' => '#92400e',
            'icon' => '⚠',
            'title' => 'Warning!'
        ],
        'info' => [
            'bg' => '#dbeafe',
            'border' => '#3b82f6',
            'text' => '#1e40af',
            'icon' => 'ⓘ',
            'title' => 'Info'
        ]
    ];

    $theme = $themes[$type] ?? $themes['info'];

    // Generate unique ID for the alert
    $alertId = 'alert-' . uniqid();

    // Start output buffering to send HTML
    ob_start();
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($theme['title']); ?></title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            }

            body {
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                padding: 20px;
            }

            .alert-container {
                background: white;
                border-radius: 20px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
                overflow: hidden;
                animation: slideIn 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
                max-width: 500px;
                width: 100%;
                transform-origin: center;
            }

            .alert-header {
                background: <?php echo $theme['bg']; ?>;
                padding: 30px;
                text-align: center;
                border-bottom: 3px solid <?php echo $theme['border']; ?>;
                position: relative;
                overflow: hidden;
            }

            .alert-header::before {
                content: '';
                position: absolute;
                top: -50%;
                left: -50%;
                width: 200%;
                height: 200%;
                background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
                transform: rotate(45deg);
                animation: shine 3s infinite linear;
            }

            .alert-icon {
                font-size: 80px;
                color: <?php echo $theme['border']; ?>;
                margin-bottom: 20px;
                animation: bounce 1s infinite alternate;
                display: inline-block;
            }

            .alert-title {
                font-size: 32px;
                font-weight: 700;
                color: <?php echo $theme['text']; ?>;
                margin-bottom: 10px;
            }

            .alert-body {
                padding: 40px 30px;
                text-align: center;
            }

            .alert-message {
                font-size: 18px;
                color: #4b5563;
                line-height: 1.6;
                margin-bottom: 30px;
            }

            .alert-actions {
                display: flex;
                gap: 15px;
                justify-content: center;
                flex-wrap: wrap;
            }

            .alert-btn {
                padding: 15px 30px;
                border: none;
                border-radius: 50px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                display: flex;
                align-items: center;
                gap: 8px;
                min-width: 150px;
                justify-content: center;
            }

            .btn-ok {
                background: <?php echo $theme['border']; ?>;
                color: white;
                box-shadow: 0 4px 15px <?php echo $theme['bg']; ?>;
            }

            .btn-ok:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px <?php echo $theme['bg']; ?>;
            }

            .btn-ok:active {
                transform: translateY(0);
            }

            .btn-close {
                background: #f3f4f6;
                color: #6b7280;
            }

            .btn-close:hover {
                background: #e5e7eb;
            }

            .progress-bar {
                height: 4px;
                background: <?php echo $theme['bg']; ?>;
                border-radius: 2px;
                overflow: hidden;
                margin-top: 20px;
            }

            .progress-fill {
                height: 100%;
                background: <?php echo $theme['border']; ?>;
                width: 100%;
                border-radius: 2px;
                animation: progressShrink <?php echo $delay / 1000; ?>s linear forwards;
            }

            @keyframes slideIn {
                from {
                    opacity: 0;
                    transform: translateY(-30px) scale(0.9);
                }

                to {
                    opacity: 1;
                    transform: translateY(0) scale(1);
                }
            }

            @keyframes bounce {
                from {
                    transform: translateY(0);
                }

                to {
                    transform: translateY(-10px);
                }
            }

            @keyframes shine {
                0% {
                    transform: rotate(45deg) translateX(-100%);
                }

                100% {
                    transform: rotate(45deg) translateX(100%);
                }
            }

            @keyframes progressShrink {
                from {
                    width: 100%;
                }

                to {
                    width: 0%;
                }
            }

            @keyframes pulse {

                0%,
                100% {
                    opacity: 1;
                }

                50% {
                    opacity: 0.8;
                }
            }

            .pulse {
                animation: pulse 2s infinite;
            }

            @media (max-width: 480px) {
                .alert-container {
                    border-radius: 15px;
                }

                .alert-header {
                    padding: 20px;
                }

                .alert-icon {
                    font-size: 60px;
                }

                .alert-title {
                    font-size: 24px;
                }

                .alert-body {
                    padding: 30px 20px;
                }

                .alert-btn {
                    padding: 12px 25px;
                    min-width: 130px;
                }
            }
        </style>
    </head>

    <body>
        <div class="alert-container" id="<?php echo $alertId; ?>">
            <div class="alert-header">
                <div class="alert-icon"><?php echo $theme['icon']; ?></div>
                <h1 class="alert-title"><?php echo htmlspecialchars($theme['title']); ?></h1>
            </div>

            <div class="alert-body">
                <p class="alert-message"><?php echo nl2br(htmlspecialchars($message)); ?></p>

                <div class="alert-actions">
                    <?php if ($redirect): ?>
                        <button class="alert-btn btn-ok pulse" onclick="handleRedirect()">
                            <span>OK</span>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M5 12l5 5L20 7" />
                            </svg>
                        </button>
                    <?php else: ?>
                        <button class="alert-btn btn-ok" onclick="window.history.back()">
                            <span>Go Back</span>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M19 12H5M12 19l-7-7 7-7" />
                            </svg>
                        </button>
                    <?php endif; ?>

                    <?php if ($showClose): ?>
                        <button class="alert-btn btn-close" onclick="closeAlert()">
                            <span>Close</span>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M18 6L6 18M6 6l12 12" />
                            </svg>
                        </button>
                    <?php endif; ?>
                </div>

                <?php if ($redirect && $delay > 0): ?>
                    <div class="progress-bar">
                        <div class="progress-fill"></div>
                    </div>
                    <p style="margin-top: 10px; color: #6b7280; font-size: 14px;">
                        Redirecting in <span id="countdown"><?php echo $delay / 1000; ?></span> seconds...
                    </p>
                <?php endif; ?>
            </div>
        </div>

        <script>
            const alertId = '<?php echo $alertId; ?>';
            const redirectUrl = '<?php echo $redirect ? htmlspecialchars($redirect) : ''; ?>';
            const delay = <?php echo $redirect ? $delay : 0; ?>;
            let countdown = redirectUrl ? delay / 1000 : 0;
            let countdownInterval;
            let redirectTimeout;

            function handleRedirect() {
                if (redirectUrl) {
                    window.location.href = redirectUrl;
                }
            }

            function closeAlert() {
                const alert = document.getElementById(alertId);
                if (alert) {
                    alert.style.animation = 'slideIn 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55) reverse';
                    setTimeout(() => {
                        alert.style.display = 'none';
                    }, 600);

                    // Clear timers
                    if (countdownInterval) clearInterval(countdownInterval);
                    if (redirectTimeout) clearTimeout(redirectTimeout);
                }
            }

            function startCountdown() {
                if (!redirectUrl || countdown <= 0) return;

                const countdownElement = document.getElementById('countdown');
                if (countdownElement) {
                    countdownInterval = setInterval(() => {
                        countdown--;
                        countdownElement.textContent = countdown;
                        if (countdown <= 0) {
                            clearInterval(countdownInterval);
                        }
                    }, 1000);
                }

                redirectTimeout = setTimeout(() => {
                    window.location.href = redirectUrl;
                }, delay);
            }

            // Start countdown if redirect is set
            if (redirectUrl) {
                startCountdown();
            }

            // Close on escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeAlert();
                }
                if (e.key === 'Enter' && redirectUrl) {
                    handleRedirect();
                }
            });

            // Close when clicking outside the alert (optional)
            document.addEventListener('click', (e) => {
                const alert = document.getElementById(alertId);
                if (alert && !alert.contains(e.target) && e.target.tagName !== 'BUTTON') {
                    closeAlert();
                }
            });
        </script>
    </body>

    </html>
<?php

    $html = ob_get_clean();
    echo $html;
    exit();
}
?>