@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Réinitialiser le mot de passe</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <label for="email">Adresse e-mail</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="form-control">
        </div>

        <div class="mb-3">
            <label for="password">Nouveau mot de passe</label>
            <input type="password" name="password" required class="form-control">
        </div>

        <div class="mb-3">
            <label for="password_confirmation">Confirmez le mot de passe</label>
            <input type="password" name="password_confirmation" required class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Réinitialiser</button>
    </form>
</div>
@endsection
