@extends('templates.app')
@section('content')
    <form class="w-75 d-block mx-auto my-5" method="POST" action="{{ route('signup') }}">
        <!-- 2 column grid layout with text inputs for the first and last names -->
        {{-- csrf = token sebagai kunci agar data form bisa di akses server/controller --}}
        @csrf
        <div class="row mb-4">
            <div class="col">
                <div data-mdb-input-init class="form">
                    <label class="form-label text-dark" for="form3Example1">Nama depan</label>
                    <input type="text" id="form3Example1" name="first_name"
                        class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}"
                        placeholder="Nama depan" />
                </div>
                @error('first_name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>
            <div class="col">
                <div data-mdb-input-init class="form">
                    <label class="form-label text-dark" for="form3Example2">Nama Belakang</label>
                    <input type="text" id="form3Example2" name="last_name"
                        class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}"
                        placeholder="Nama belakang" />
                </div>
                @error('last_name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <!-- Email input -->

        <div data-mdb-input-init class="form mb-4">
            <label class="form-label text-dark" for="form3Example3">Email</label>
            <input type="email" id="form3Example3" name="email"
                class="form-control  @error('email') is-invalid @enderror" value="{{ old('email') }}"
                placeholder="example@gmail.com" />
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Password input -->
        <div data-mdb-input-init class="form mb-4">
            <label class="form-label text-dark" for="form3Example4">Password</label>
            <input type="password" id="form3Example4" name="password"
                class="form-control @error('password') is-invalid @enderror" value="{{ old('password') }}"
                placeholder="Masukkan Password" />
            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>


        <!-- Submit button -->
        <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block mb-4">Sign up</button>

        <!-- Register buttons -->
        <div class="text-center">
            <p>or sign up with:</p>
            <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                <i class="fab fa-facebook-f"></i>
            </button>

            <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                <i class="fab fa-google"></i>
            </button>

            <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                <i class="fab fa-twitter"></i>
            </button>

            <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                <i class="fab fa-github"></i>
            </button>
        </div>
    </form>
@endsection
