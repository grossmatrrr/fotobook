<dialog
    class="dialog dialog-lg"
    id="uploadMediaModal"
    aria-labelledby="uploadMediaModalLabel"
    wire:ignore.self
>

    <div class="dialog-header border-secondary">
        <h1 class="dialog-title fw-bolder" id="uploadMediaModalLabel" style="font-size: 1.5rem;">
            <i class="bi bi-cloud-arrow-up me-2"></i>
            Upload Photos & Videos
        </h1>

        <button
            type="button"
            class="btn-close btn-lg"
            data-dialog-close
            aria-label="Close">
        </button>
    </div>

    <!-- upload form -->
    <form wire:submit="saveMedia" method="POST" action="/media={{ $user->id }}" enctype="multipart/form-data">
        @csrf
        <div class="dialog-body">

            <label class="form-label">Select media</label>

            <!-- media -->
            <input
                name="media"
                type="file"
                class="form-control bg-dark text-white border-secondary"
                wire:model="files"
                accept="image/*,video/*"
                multiple
                required
            >

            @error('files')
                <small class="text-danger">{{ $message }}</small>
            @enderror

            @error('files.*')
                <small class="text-danger">{{ $message }}</small>
            @enderror

            <div
                wire:loading
                wire:target="files"
                class="text-info small mt-2"
            >
                Processing selected files...
            </div>

            <div class="mt-3">
                <label class="form-label">Title</label>

                <!-- title -->
                <input
                    name="title"
                    type="text"
                    class="form-control bg-dark text-white border-secondary"
                    wire:model="title"
                    placeholder="Enter media title"
                    required
                >
            </div>

            <div class="mt-3">
                <label class="form-label">Description</label>

                <!-- description -->
                <textarea
                    name="description"
                    class="form-control bg-dark text-white border-secondary"
                    wire:model="description"
                    rows="3"
                    placeholder="Write something about your media..."
                    required
                ></textarea>
            </div>

            <div class="mt-3 small text-secondary">
                <i class="bi bi-globe me-1"></i>
                Your uploaded media will be publicly visible.
            </div>

        </div>

        <div class="dialog-footer border-secondary">

            <button
                type="button"
                class="btn btn-outline-light"
                data-dialog-close
            >
                Cancel
            </button>

            <button
                type="submit"
                class="btn btn-primary"
                wire:loading.attr="disabled"
                wire:target="saveMedia"
            >
                <span wire:loading.remove wire:target="saveMedia">
                    <i class="bi bi-cloud-upload me-1"></i>
                    Publish Media
                </span>

                <span wire:loading wire:target="saveMedia">
                    Uploading...
                </span>
            </button>

        </div>

    </form>

</dialog>
