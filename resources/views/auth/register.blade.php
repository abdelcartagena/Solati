@extends('layouts.app')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-5">

        <div class="card shadow border-0">

            <div class="card-body p-4">

                <div class="text-center mb-4">

                    <h2>
                        Register
                    </h2>

                    <p class="text-muted">
                        Create your account
                    </p>

                </div>

                <form id="registerForm">

                    <div class="mb-3">

                        <label class="form-label">
                            Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Enter your email"
                            required
                        >
                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Enter password"
                            required
                        >
                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Confirm password
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Confirm password"
                            required
                        >
                    </div>

                    <button
                        type="submit"
                        class="btn btn-success w-100"
                    >
                        Register
                    </button>

                </form>

                <div class="text-center mt-3">

                    <small>
                        Already have an account?
                    </small>

                    <a href="/login">
                        Login
                    </a>

                </div>

            </div>
        </div>

    </div>
</div>

@endsection

@section('scripts')
    <script src="/js/auth.js"></script>
@endsection