
<!-- MEDIA GRID SECTION -->
<section class="profile-media-section">

    <!-- Section Header -->
    <div class="media-header">
        <div>
            <h4>My Media</h4>
            <p>Photos and videos shared on your profile</p>
        </div>

        <button
            type="button"
            class="btn btn-primary btn-sm"
            data-open-upload-media
        >
            <i class="bi bi-plus-lg me-1"></i>
            Add Media
        </button>
    </div>


    <!-- Media Grid -->
    <div class="media-grid">

        @forelse ($media as $item)
            @php($isVideo = in_array(strtolower(pathinfo((string) $item->path_to_file, PATHINFO_EXTENSION)), ['mp4', 'mov', 'webm', 'mkv', 'avi', 'm4v', '3gp', 'ogv', 'mpeg', 'mpg'], true))

            <div class="media-card">
                <button
                    type="button"
                    class="media-card-preview"
                    data-media-src="{{ asset('storage/' . $item->path_to_file) }}"
                    data-media-type="{{ $isVideo ? 'video' : 'image' }}"
                    data-media-title="{{ $item->title }}"
                    data-media-description="{{ $item->description }}"
                    data-media-updated-at="{{ $item->updated_at?->diffForHumans(['parts' => 2]) ?? '' }}"
                    aria-label="View {{ $item->title }}"
                >

                @if ($isVideo)

                    <video
                        class="media-thumbnail"
                        src="{{ asset('storage/' . $item->path_to_file) }}"
                        muted
                        playsinline
                        loop
                        preload="metadata"
                    ></video>

                    <span class="media-play-icon">
                        <i class="bi bi-play-fill"></i>
                    </span>

                @else

                    <img
                        src="{{ isset($item) ? asset('storage/' . $item->path_to_file) : '' }}"
                        class="media-thumbnail"
                        loading="lazy"
                    >

                @endif

                </button>

                <div class="media-card-actions">
                    <form method="POST" action="/delete={{ $item->id }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="media-card-action" data-media-action="delete" aria-label="Delete media" onclick="return confirm('Delete this media anyway?')">
                            <i class="bi bi-trash3" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
            </div>

        @empty

            <div class="media-empty">
                <i class="bi bi-images"></i>
                <h5>No media yet</h5>
                <p>Your photos and videos will appear here.</p>
            </div>

        @endforelse

    </div>

</section>

<button
    type="button"
    class="media-upload-fab"
    data-open-upload-media
    aria-label="Add media"
    title="Add media"
>
    <i class="bi bi-plus-lg" aria-hidden="true"></i>
</button>



<!-- Isolated modal; it does not depend on the page's Bootstrap runtime. -->
<dialog class="gallery-modal" id="galleryDemoModal" aria-labelledby="galleryDemoModalLabel">
    <div class="gallery-modal-content">
        <div class="card text-bg-dark">
            <img
                id="galleryModalImage"
                src=""
                class="card-img"
                alt=""
                loading="eager"
            >
            <video
                id="galleryModalVideo"
                class="card-img gallery-modal-video"
                controls
                playsinline
                preload="metadata"
                hidden
            ></video>
            <div class="card-img-overlay">
                <h5 class="card-title" id="galleryModalTitle" style="font-size:3rem;"></h5>
                <p class="card-text" id="galleryModalDescription"></p>
                <p class="card-text" style="color:orange"><small>Last updated <span id="galleryModalUpdatedAt"></span></small></p>
            </div>
        </div>
        <button
            type="button"
            class="gallery-modal-zoom"
            data-gallery-zoom
            aria-label="Zoom in image"
            title="Zoom in image"
        >
            <i class="bi bi-zoom-in" aria-hidden="true"></i>
        </button>
        <button
            type="button"
            class="gallery-modal-stop"
            data-gallery-video-stop
            aria-label="Stop video"
            title="Stop video"
            hidden
        >
            <i class="bi bi-stop-fill" aria-hidden="true"></i>
        </button>
    </div>
</dialog>

<script>
    (() => {
        const grid = document.querySelector('.media-grid');
        const modal = document.getElementById('galleryDemoModal');

        if (!grid || !modal) return;

        const image = document.getElementById('galleryModalImage');
        const video = document.getElementById('galleryModalVideo');
        const title = document.getElementById('galleryModalTitle');
        const description = document.getElementById('galleryModalDescription');
        const updatedAt = document.getElementById('galleryModalUpdatedAt');
        const zoomButton = modal.querySelector('[data-gallery-zoom]');
        const zoomIcon = zoomButton?.querySelector('i');
        const stopButton = modal.querySelector('[data-gallery-video-stop]');

        if (!image || !video || !title || !description || !updatedAt || !zoomButton || !zoomIcon || !stopButton) return;

        grid.querySelectorAll('.media-thumbnail').forEach((thumbnail) => {
            if (thumbnail instanceof HTMLVideoElement) {
                thumbnail.addEventListener('loadedmetadata', () => {
                    if (thumbnail.duration > 0) thumbnail.currentTime = Math.min(0.1, thumbnail.duration);
                }, { once: true });

                const card = thumbnail.closest('.media-card-preview');
                const playPreview = () => thumbnail.play().catch(() => {});
                const stopPreview = () => {
                    thumbnail.pause();
                    if (thumbnail.duration > 0) thumbnail.currentTime = Math.min(0.1, thumbnail.duration);
                };

                card?.addEventListener('pointerenter', playPreview);
                card?.addEventListener('pointerleave', stopPreview);
                card?.addEventListener('focus', playPreview);
                card?.addEventListener('blur', stopPreview);
            }
        });

        const resetZoom = () => {
            modal.classList.remove('is-zoomed');
            zoomButton.setAttribute('aria-label', 'Zoom in image');
            zoomButton.title = 'Zoom in image';
            zoomIcon.className = 'bi bi-zoom-in';
        };

        const openForCard = (card) => {
            resetZoom();
            grid.querySelectorAll('.media-thumbnail').forEach((thumbnail) => {
                if (thumbnail instanceof HTMLVideoElement) thumbnail.pause();
            });
            const isVideo = card.dataset.mediaType === 'video';
            modal.classList.toggle('is-video', isVideo);
            image.hidden = isVideo;
            video.hidden = !isVideo;
            stopButton.hidden = !isVideo;

            video.pause();
            video.removeAttribute('src');
            video.load();

            if (isVideo) {
                video.src = card.dataset.mediaSrc || '';
            } else {
                image.src = card.dataset.mediaSrc || '';
            }
            image.alt = card.dataset.mediaTitle || 'Profile media';
            title.textContent = card.dataset.mediaTitle || '';
            description.textContent = card.dataset.mediaDescription || '';
            updatedAt.textContent = card.dataset.mediaUpdatedAt || '';

            if (!modal.open) modal.showModal();
        };

        stopButton.addEventListener('click', () => {
            video.pause();
            video.currentTime = 0;
        });

        zoomButton.addEventListener('click', () => {
            const isZoomed = modal.classList.toggle('is-zoomed');
            const label = isZoomed ? 'Zoom out image' : 'Zoom in image';

            zoomButton.setAttribute('aria-label', label);
            zoomButton.title = label;
            zoomIcon.className = isZoomed ? 'bi bi-zoom-out' : 'bi bi-zoom-in';
        });

        grid.addEventListener('click', (event) => {
            if (event.target.closest('[data-media-action]')) return;

            const card = event.target.closest('.media-card-preview');

            if (card) openForCard(card);
        });

        modal.querySelectorAll('[data-gallery-modal-close]').forEach((button) => {
            button.addEventListener('click', () => modal.close());
        });

        modal.addEventListener('click', (event) => {
            if (event.target === modal) modal.close();
        });

        modal.addEventListener('close', () => {
            resetZoom();
            video.pause();
            video.removeAttribute('src');
            video.load();
            modal.classList.remove('is-video');
        });
    })();
</script>
