<!DOCTYPE html>
<html>
<head>
    <title>Réinitialisation du mot de passe</title>
</head>
<body>
    <h2>Mot de passe oublié</h2>

    @if (session('status'))
        <p style="color: green;">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <label>Email :</label><br>
        <input type="email" name="email" required><br><br>
        <button type="submit">Envoyer le lien</button>
    </form>
</body>
</html>
