<?php if(isset($_SESSION['user'])): ?>

        </div>

    </div>

<?php endif; ?>


<script>
(function () {
    const clock = document.getElementById('onlineClock');
    const clockText = document.getElementById('onlineClockText');
    if (!clock || !clockText) return;

    const serverEpochSeconds = Number(clock.dataset.serverTime || 0);
    if (!serverEpochSeconds) return;

    const start = performance.now();

    function updateOnlineClock() {
        const elapsedSeconds = Math.floor((performance.now() - start) / 1000);
        const current = new Date((serverEpochSeconds + elapsedSeconds) * 1000);

        clockText.textContent = new Intl.DateTimeFormat('en-GB', {
            timeZone: 'Africa/Kigali',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        }).format(current);
    }

    updateOnlineClock();
    setInterval(updateOnlineClock, 1000);
})();
</script>


<script>
(function () {
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('<?= BASE_URL ?>service-worker.js', {
                scope: '<?= BASE_URL ?>'
            }).catch(function (error) {
                console.warn('SSHMS PRO service worker registration failed:', error);
            });
        });
    }

    let deferredPrompt = null;
    const installButton = document.getElementById('installAppButton');

    window.addEventListener('beforeinstallprompt', function (event) {
        event.preventDefault();
        deferredPrompt = event;

        if (installButton) {
            installButton.style.display = 'inline-flex';
        }
    });

    if (installButton) {
        installButton.addEventListener('click', async function () {
            if (!deferredPrompt) return;

            deferredPrompt.prompt();

            try {
                await deferredPrompt.userChoice;
            } catch (error) {
                console.warn('SSHMS PRO install prompt error:', error);
            }

            deferredPrompt = null;
            installButton.style.display = 'none';
        });
    }

    window.addEventListener('appinstalled', function () {
        deferredPrompt = null;

        if (installButton) {
            installButton.style.display = 'none';
        }
    });
})();
</script>

</body>

</html>