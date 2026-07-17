<section>

    <div class="mb-4">

        <h4 class="fw-bold mb-1">
            Informasi Profil
        </h4>

        <p class="text-muted mb-0">
            Perbarui nama dan email administrator.
        </p>

    </div>

    <form method="POST"
          action="{{ route('profile.update') }}">

        @csrf
        @method('PATCH')

        <div class="mb-4">

            <label class="form-label fw-semibold">
                Nama Administrator
            </label>

            <input
                type="text"
                name="name"
                class="form-control form-control-lg rounded-3 @error('name') is-invalid @enderror"
                value="{{ old('name',$user->name) }}"
                required>

            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>


        <div class="mb-4">

            <label class="form-label fw-semibold">
                Email
            </label>

            <input
                type="email"
                name="email"
                class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror"
                value="{{ old('email',$user->email) }}"
                required>

            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>


        <div class="d-flex justify-content-end">

            <button
                type="submit"
                class="btn btn-primary rounded-pill px-4">

                <i class="bi bi-check-circle me-1"></i>

                Simpan Perubahan

            </button>

        </div>

    </form>

</section>