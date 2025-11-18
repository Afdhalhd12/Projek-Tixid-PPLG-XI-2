@extends('templates.app')
@section('content')
    <form class="w-75 d-block mx-auto my-5" method="POST" action="{{ route('login.auth') }}">
        @csrf
        {{-- nama session seperti nama with --}}
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif

        @if (Session::get('error'))
            <div class="alert alert-danger w-100">{{ Session::get('error') }}</div>
        @endif

        <!-- Email input -->

        <div data-mdb-input-init class="form mb-4">
            <label class="form-label text-dark" for="form2Example1">Email</label>
            <input type="email" id="form2Example1" class="form-control" @error('email') is-invalid @enderror name="email"
                placeholder="example@gmail.com" />
                @error('email')
            <small class="text-danger">{{ $message }}</small>
        @enderror
        </div>

        <!-- Password input -->
        <div data-mdb-input-init class="form mb-4">
            <label class="form-label text-dark" for="form2Example2">Password</label>
            <input type="password" id="form2Example2" class="form-control" @error('password') is-invalid @enderror name="password"
                placeholder="Masukkan password" />
                @error('password')
            <small class="text-danger">{{ $message }}</small>
        @enderror
        </div>

        <!-- 2 column grid layout for inline styling -->
        <div class="row mb-4">
            <div class="col d-flex justify-content-center">
                <!-- Checkbox -->
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="form2Example34" checked />
                    <label class="form-check-label" for="form2Example34"> Simpan </label>
                </div>
            </div>

            <div class="col">
                <!-- Simple link -->
                <a href="#!">Lupa password?</a>
            </div>
        </div>

        <!-- Submit button -->
        <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block mb-4">Login</button>

        <!-- Register buttons -->
        <div class="text-center">
            <p>Belum memiliki akun? <a href="{{ route('signup') }}">Daftar</a></p>
            <p>Atau daftar dengan :</p>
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
