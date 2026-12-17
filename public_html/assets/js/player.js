(function () {
    'use strict';

    const audio = document.getElementById('audio-player');
    const toggleButton = document.getElementById('player-toggle');
    const stopButton = document.getElementById('player-stop');
    const status = document.getElementById('player-status');
    const trackButtons = Array.from(document.querySelectorAll('.js-track-play'));

    if (!audio || !toggleButton || !stopButton) {
        return;
    }

    let currentTitle = '';

    function setStatus(text) {
        if (status) {
            status.textContent = text;
        }
    }

    function hasSource() {
        return Boolean(audio.getAttribute('src'));
    }

    function updateButtons() {
        const hasTracks = trackButtons.length > 0;
        toggleButton.textContent = audio.paused ? 'Старт' : 'Пауза';
        toggleButton.disabled = !hasSource() && !hasTracks;
        stopButton.disabled = !hasSource();
    }

    function markActive(activeButton) {
        trackButtons.forEach(function (button) {
            const active = button === activeButton;
            button.classList.toggle('btn-primary', active);
            button.classList.toggle('btn-outline-primary', !active);
        });
    }

    function playAudio() {
        const promise = audio.play();
        if (promise && typeof promise.catch === 'function') {
            promise.catch(function () {
                if (currentTitle) {
                    setStatus('Не удалось воспроизвести: ' + currentTitle);
                }
            });
        }
    }

    function loadTrack(button, autoplay) {
        const src = button.dataset.src;
        if (!src) {
            return;
        }

        currentTitle = button.dataset.title || 'Трек';

        if (audio.getAttribute('src') !== src) {
            audio.src = src;
            audio.load();
        }

        markActive(button);
        setStatus('Сейчас: ' + currentTitle);

        if (autoplay) {
            playAudio();
        }

        updateButtons();
    }

    trackButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const sameTrack = audio.getAttribute('src') === button.dataset.src;

            if (sameTrack) {
                if (audio.paused) {
                    playAudio();
                } else {
                    audio.pause();
                }
            } else {
                loadTrack(button, true);
            }

            updateButtons();
        });
    });

    toggleButton.addEventListener('click', function () {
        if (!hasSource()) {
            if (trackButtons.length > 0) {
                loadTrack(trackButtons[0], true);
            }
            return;
        }

        if (audio.paused) {
            playAudio();
        } else {
            audio.pause();
        }

        updateButtons();
    });

    stopButton.addEventListener('click', function () {
        if (!hasSource()) {
            return;
        }

        audio.pause();
        audio.currentTime = 0;
        if (currentTitle) {
            setStatus('Остановлено: ' + currentTitle);
        }
        updateButtons();
    });

    audio.addEventListener('play', updateButtons);
    audio.addEventListener('pause', updateButtons);
    audio.addEventListener('ended', function () {
        updateButtons();
        if (currentTitle) {
            setStatus('Трек завершён: ' + currentTitle);
        }
    });

    updateButtons();
})();
