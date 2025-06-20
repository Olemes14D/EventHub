@section('title', 'Page non trouvée')

@section('content')
<div class="text-center mt-10">
    <h1 class="text-5xl font-bold text-red-600">404</h1>
    <p class="text-xl mt-4">Désolé, la page que vous recherchez n'existe pas.</p>
    <a href="{{ url('/') }}" class="mt-6 inline-block px-4 py-2 bg-blue-600 text-white rounded">Retour à l'accueil</a>
</div>
@endsection
