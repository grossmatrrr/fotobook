<div class="my-0 mx-auto" style="max-width:1100px;">

    <!-- Cover Photo -->
    <section class="position-relative overflow-hidden" style="height:350px;background:#18191a;border-radius:1rem;">

        @if (isset($cover) && $cover->cover_photo_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($cover->cover_photo_path))
            <img
                class="position-absolute top-0 start-0 w-100 h-100"
                style="object-fit:cover;border:0;outline:0;box-shadow:none;"
                src="{{ asset('storage/' . $cover->cover_photo_path) }}"
                alt=""
                aria-hidden="true"
            >
        @endif


        <div class="position-absolute" style="right:30px;bottom:18px;">

            <form method="POST" action="/cover_picture={{ $user->id }}" enctype="multipart/form-data">
                @csrf
                <label for="coverUpload" class="btn btn-light fw-semibold pt-1 pb-2">
                    <i class="bi bi-camera-fill me-1"></i>
                    Edit cover photo
                </label>


                <input
                    name="cover_picture"
                    placeholder="Edit cover photo"
                    type="file"
                    id="coverUpload"
                    class="d-none theme-primary"
                    accept="image/*"
                    role="button"
                >
            </form>

            <!-- auto submit form once cover image is selected without submit button -->
            <script>
                document.getElementById('coverUpload').addEventListener('change', function () {
                    if (this.files.length > 0) {
                        this.form.requestSubmit();
                    }
                });
            </script>

        </div>

    </section>



    <!-- Profile Information -->
    <section class="profile-info d-flex">

        <!-- Profile Picture -->
        <div class="profile-picture-wrapper">

            <img
                src="{{ isset($photo) ? asset('storage/' . $photo->profile_photo_path) : '' }}"
            >


            <form method="POST" action="/profile_picture={{ $user->id }}" enctype="multipart/form-data">
                @csrf

                <label for="profileUpload"
                    class="position-absolute bottom-0 end-0 btn btn-light rounded-circle shadow-sm"
                    style="width:38px;height:38px;display:flex;align-items:center;justify-content:center;cursor:pointer;">
                    <i class="bi bi-camera-fill"></i>
                </label>

                <input
                    name="profile_picture"
                    type="file"
                    id="profileUpload"
                    class="image-upload"
                    accept="images/*"
                >
            </form>

            <!-- auto submit form once image is selected without submit button -->
            <script>
                document.getElementById('profileUpload').addEventListener('change', function () {
                    if (this.files.length > 0) {
                        this.form.requestSubmit();
                    }
                });
            </script>

        </div>

        <!-- Profile Details -->
        <div class="profile-details">
            <h2>{!! ucwords($user->__get('full_name') ?? '') !!}</h2>
            <p style="color:;">
                {!! $count ?? '' !!} posts <span style="color:#fff">·</span>
                {!! $mediaCounts['image_count'] ?? '' !!} pictures <span style="color:#fff">·</span>
                {!! $mediaCounts['video_count'] ?? '' !!} videos
            </p>

            <!-- upload success alert -->
            @if (session('success'))
                <div class="alert ms-0 mt-2 p-0 theme-subtle" style="width:fit-content;border:none;" role="alert">
                    <small class="fw-bold" style="color:rgb(4, 126, 4)">{{ session('success') }}</small>
                    <i class="bi bi-cloud-upload" style="color:rgb(4, 126, 4)"></i>
                </div>
            @endif

            @error('profile_picture')
                <div class="alert d-flex align-items-center ps-0 justify-content-center gap-2 text-center ms-0 mt-2 py-2 px-3 theme-subtle" style="width:fit-content;border:none;" role="alert">
                    <i class="bi bi-exclamation-triangle-fill" style="color:goldenrod;text-shadow:0 1px 2px rgb(0 0 0 / 12%);"></i>
                    <small style="color:goldenrod;">{{ $message }}</small>
                </div>
            @enderror

            @error('cover_picture')
                <div class="alert d-flex align-items-center ps-0 justify-content-center gap-2 text-center ms-0 mt-2 py-2 px-3 theme-subtle" style="width:fit-content;border:none;" role="alert">
                    <i class="bi bi-exclamation-triangle-fill" style="color:goldenrod;text-shadow:0 1px 2px rgb(0 0 0 / 12%);"></i>
                    <small style="color:goldenrod;">{{ $message }}</small>
                </div>
            @enderror

            <script>
                setTimeout(() => {
                    document.querySelectorAll('.alert').forEach(alert => {
                        alert.style.transition = 'opacity 0.5s ease';
                        alert.style.opacity = '0';

                        setTimeout(() => alert.remove(), 500);
                    });
                }, 5000);
            </script>
        </div>

    </section>


    @include('inc.gallery')


    <!-- UPLOAD MEDIA DIALOG MODAL -->
    @include('inc.upload_modal')


</div>
