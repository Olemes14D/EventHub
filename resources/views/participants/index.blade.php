@section('title', "Participants de l'événement : " . $event->title)

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Participants pour l'événement : <strong>{{ $event->title }}</strong></h1>

    @if($participants->isEmpty())
        <div class="alert alert-info">
            Aucun participant inscrit pour cet événement.
        </div>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom complet</th>
                    <th>Email</th>
                    <th>Inscription le</th>
                    {{-- Ajoute d'autres colonnes utiles si besoin --}}
                </tr>
            </thead>
            <tbody>
                @foreach($participants as $participant)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $participant->full_name ?? $participant->name ?? 'N/A' }}</td>
                        <td>{{ $participant->email ?? 'N/A' }}</td>
                        <td>{{ $participant->created_at ? $participant->created_at->format('d/m/Y H:i') : 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('organizer.events.show', $event->id) }}" class="btn btn-secondary mt-3">
        Retour à l'événement
    </a>
</div>
@endsection
