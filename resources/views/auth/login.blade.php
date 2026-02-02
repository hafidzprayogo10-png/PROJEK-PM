@extends('layouts.app')

@section('content')
<div class="container vh-100 d-flex justify-content-center align-items-center">

    <div class="card shadow" style="width: 380px;">
        <div class="card-body">

            <h3 class="text-center mb-4">Login</h3>

            @if (session('error'))
                <div class="alert alert-danger text-center">
                    {{ session('error') }}
                </div>
            @endif

            <form action="/login" method="post">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="admin@example.com"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="••••••••"
                        required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Login
                </button>
            </form>

        </div>
    </div>

</div>
@endsection
