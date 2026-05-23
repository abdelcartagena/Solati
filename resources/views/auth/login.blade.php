@extends('layouts.app')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-5">

        <div class="card shadow">

            <div class="card-body p-4">

                <h2 class="mb-4">
                    Login
                </h2>

                <form id="loginForm">

                    <div class="mb-3">
                        <label>Email</label>

                        <input
                            type="email"
                            class="form-control"
                            name="email"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label>Password</label>

                        <input
                            type="password"
                            class="form-control"
                            name="password"
                            required
                        >
                    </div>

                    <button
                        class="btn btn-primary w-100"
                    >
                        Login
                    </button>

                </form>

                <div class="mt-3">
                    <a href="/register">
                        Register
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