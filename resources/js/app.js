
import { gsap } from 'gsap';

document.addEventListener('DOMContentLoaded', () => {
    const celebration = document.querySelector('[data-signup-celebration]');

    if (celebration) {
        const decorations = celebration.querySelector('[data-celebration-decorations]');
        const message = celebration.querySelector('[data-celebration-message]');
        const soundButton = celebration.querySelector('[data-celebration-sound]');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (!reducedMotion) {
            const balloonColors = ['#ff5f7e', '#ffc857', '#4dd4ac', '#7b8cff', '#ff8f5b', '#dc73d1'];

            for (let index = 0; index < 12; index += 1) {
                const balloon = document.createElement('span');
                balloon.className = 'celebration-balloon';
                balloon.style.setProperty('--balloon-color', balloonColors[index % balloonColors.length]);
                balloon.style.setProperty('--balloon-width', `${42 + Math.random() * 34}px`);
                balloon.style.left = `${5 + Math.random() * 90}%`;
                decorations.appendChild(balloon);

                gsap.to(balloon, {
                    y: -(window.innerHeight + 260),
                    duration: 7 + Math.random() * 3,
                    delay: Math.random() * 1.8,
                    ease: 'none',
                    onComplete: () => {
                        gsap.killTweensOf(balloon);
                        balloon.remove();
                    },
                });

                gsap.to(balloon, {
                    x: `${Math.random() * 90 - 45}px`,
                    rotation: Math.random() * 18 - 9,
                    duration: 1.5 + Math.random() * 1.5,
                    repeat: -1,
                    yoyo: true,
                    ease: 'sine.inOut',
                });
            }

            for (let index = 0; index < 95; index += 1) {
                const strip = document.createElement('span');
                strip.className = 'celebration-confetti';
                strip.style.setProperty('--confetti-color', balloonColors[index % balloonColors.length]);
                strip.style.left = `${Math.random() * 100}%`;
                decorations.appendChild(strip);

                gsap.to(strip, {
                    y: window.innerHeight + 80,
                    x: Math.random() * 150 - 75,
                    rotation: Math.random() * 900 - 450,
                    duration: 3.5 + Math.random() * 3,
                    delay: Math.random() * 1.8,
                    ease: 'none',
                    onComplete: () => strip.remove(),
                });
            }
        }

        gsap.to(message, {
            autoAlpha: 1,
            y: 0,
            scale: 1,
            rotation: 0,
            duration: reducedMotion ? 0 : 0.75,
            ease: 'elastic.out(1, 0.72)',
            delay: reducedMotion ? 0 : 0.15,
        });

        const title = message.querySelector('h2');
        if (!reducedMotion && title) {
            gsap.from(title, {
                y: 26,
                scale: 0.88,
                filter: 'blur(12px)',
                duration: 0.8,
                delay: 0.3,
                ease: 'power3.out',
            });
        }

        let audioContext;
        const playCelebrationSound = async () => {
            const AudioContextClass = window.AudioContext || window.webkitAudioContext;

            if (!AudioContextClass) return;

            audioContext ??= new AudioContextClass();
            await audioContext.resume();

            [523.25, 659.25, 783.99, 1046.5].forEach((frequency, index) => {
                const oscillator = audioContext.createOscillator();
                const volume = audioContext.createGain();
                const startAt = audioContext.currentTime + index * 0.13;

                oscillator.type = 'sine';
                oscillator.frequency.value = frequency;
                volume.gain.setValueAtTime(0.001, startAt);
                volume.gain.exponentialRampToValueAtTime(0.12, startAt + 0.025);
                volume.gain.exponentialRampToValueAtTime(0.001, startAt + 0.48);
                oscillator.connect(volume);
                volume.connect(audioContext.destination);
                oscillator.start(startAt);
                oscillator.stop(startAt + 0.5);
            });
        };

        const playSound = () => {
            playCelebrationSound()
                .then(() => {
                    soundButton.textContent = '♫ Replay celebration sound';
                })
                .catch(() => {
                    soundButton.textContent = '♫ Play celebration sound';
                });
        };

        soundButton.addEventListener('click', playSound);
        playSound();

        window.setTimeout(() => {
            gsap.to(celebration, {
                autoAlpha: 0,
                duration: reducedMotion ? 0 : 0.6,
                delay: reducedMotion ? 7 : 8,
                onComplete: () => celebration.remove(),
            });
        }, 0);
    }

    const viewer = document.getElementById('mediaViewer');
    const viewerBody = document.getElementById('mediaViewerBody');
    const mediaTitle = document.getElementById('mediaTitle');
    const mediaDescription = document.getElementById('mediaDescription');

    if (!viewer || !viewerBody || !mediaTitle || !mediaDescription) return;

    // Delegate clicks so the grid needs one listener, even when it has many cards.
    document.querySelector('.media-grid')?.addEventListener('click', (event) => {
        const card = event.target.closest('.media-card');

        if (!card || !event.currentTarget.contains(card)) return;

        const type = card.dataset.mediaType;
        const src = card.dataset.mediaSrc;
        const title = card.dataset.mediaTitle || 'Media Preview';
        const description = card.dataset.mediaDescription || '';

        mediaTitle.textContent = title;
        mediaDescription.textContent = description;
        viewerBody.replaceChildren();

        let mediaElement;

        if (type === 'video') {
            mediaElement = document.createElement('video');
            mediaElement.controls = true;
            mediaElement.autoplay = true;
            mediaElement.playsInline = true;
        } else {
            mediaElement = document.createElement('img');
            mediaElement.alt = title;
        }

        mediaElement.src = src;
        mediaElement.className = 'media-viewer-content';

        viewerBody.appendChild(mediaElement);

        if (!viewer.open) viewer.showModal();
    });

    viewer.querySelectorAll('[data-dialog-close]').forEach((button) => {
        button.addEventListener('click', () => viewer.close());
    });

    viewer.addEventListener('click', (event) => {
        if (event.target === viewer) viewer.close();
    });

    viewer.addEventListener('close', () => {
        const video = viewerBody.querySelector('video');

        if (video) {
            video.pause();
            video.removeAttribute('src');
            video.load();
        }

        viewerBody.replaceChildren();
    });
});




document.addEventListener('DOMContentLoaded', function () {

    const uploadDialog = document.getElementById('uploadMediaModal');
    const openButtons = document.querySelectorAll('[data-open-upload-media]');

    if (!uploadDialog || !openButtons.length) {
        console.error('Upload dialog or trigger button not found.');
        return;
    }

    // Open upload dialog
    openButtons.forEach((button) => button.addEventListener('click', function () {
        if (!uploadDialog.open) uploadDialog.showModal();
    }));

    // Close dialog buttons
    uploadDialog.querySelectorAll('[data-dialog-close]').forEach(button => {
        button.addEventListener('click', function () {
            uploadDialog.close();
        });
    });

    // Close when clicking outside the dialog
    uploadDialog.addEventListener('click', function (event) {
        if (event.target === uploadDialog) {
            uploadDialog.close();
        }
    });

});

// Close after successful Livewire upload
document.addEventListener('livewire:init', function () {

    Livewire.on('media-uploaded', function () {
        const dialog = document.getElementById('uploadMediaModal');

        if (dialog && dialog.open) {
            dialog.close();
        }
    });

});



// light/dark toggle

(() => {
    const html = document.documentElement;
    const toggle = document.getElementById('themeToggle');
    const icon = document.getElementById('themeIcon');

    if (!toggle || !icon) return;

    // Default to dark theme
    const savedTheme = localStorage.getItem('theme') || 'dark';

    function applyTheme(theme) {
        html.setAttribute('data-bs-theme', theme);
        localStorage.setItem('theme', theme);

        icon.className = theme === 'dark'
            ? 'bi bi-sun-fill'
            : 'bi bi-moon-stars-fill';

        toggle.setAttribute(
            'aria-label',
            theme === 'dark'
                ? 'Switch to light theme'
                : 'Switch to dark theme'
        );
    }

    applyTheme(savedTheme);

    toggle.addEventListener('click', () => {
        const currentTheme = html.getAttribute('data-bs-theme');
        applyTheme(currentTheme === 'dark' ? 'light' : 'dark');
    });
})();

