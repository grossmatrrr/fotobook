
document.addEventListener('DOMContentLoaded', () => {
    const transitionOverlay = document.querySelector('[data-page-transition-overlay]');
    const transitionMessage = transitionOverlay?.querySelector('[data-page-transition-message]');
    const transitionCaption = transitionOverlay?.querySelector('[data-page-transition-caption]');

    document.querySelectorAll('form[data-page-transition]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (event.defaultPrevented || !transitionOverlay || !transitionMessage) return;

            transitionMessage.textContent = form.dataset.pageTransition || 'Just a moment…';
            if (transitionCaption) {
                transitionCaption.textContent = form.dataset.pageTransitionCaption || 'Getting your gallery ready';
            }
            transitionOverlay.hidden = false;
            transitionOverlay.setAttribute('aria-hidden', 'false');
            document.documentElement.setAttribute('aria-busy', 'true');

            const submitButton = event.submitter;
            if (submitButton instanceof HTMLButtonElement) {
                submitButton.disabled = true;
                submitButton.setAttribute('aria-disabled', 'true');
            }
        });
    });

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

