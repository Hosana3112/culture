@extends('layout')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Détails de l'Utilisateur</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">ID:</th>
                            <td>{{ $utilisateur->id }}</td>
                        </tr>
                        <tr>
                            <th>Nom complet:</th>
                            <td><strong>{{ $utilisateur->nom }} {{ $utilisateur->prenom }}</strong></td>
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <td>{{ $utilisateur->email }}</td>
                        </tr>
                        <tr>
                            <th>Sexe:</th>
                            <td>
                                @if($utilisateur->sexe == 'M')
                                    <span class="badge bg-primary">Homme</span>
                                @else
                                    <span class="badge bg-pink">Femme</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Date de naissance:</th>
                            <td>{{ $utilisateur->date_naissance->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Âge:</th>
                            <td>{{ $utilisateur->date_naissance->age }} ans</td>
                        </tr>
                        <tr>
                            <th>Statut:</th>
                            <td>
                                <span class="badge bg-{{ $utilisateur->statut ? 'success' : 'secondary' }}">
                                    {{ $utilisateur->statut ?? 'Inactif' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Photo:</th>
                            <td>{{ $utilisateur->photo ?? 'Aucune photo' }}</td>
                        </tr>
                        <tr>
                            <th>Langue:</th>
                            <td>
                                @if($utilisateur->langue)
                                    {{ $utilisateur->langue->nom }} ({{ $utilisateur->langue->code_langue }})
                                @else
                                    <span class="text-muted">Non définie</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Rôle:</th>
                            <td>
                                @if($utilisateur->role)
                                    <span class="badge bg-secondary">{{ $utilisateur->role->nom }}</span>
                                @else
                                    <span class="badge bg-warning">Non défini</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Date d'inscription:</th>
                            <td>{{ $utilisateur->date_inscription->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Créé le:</th>
                            <td>{{ $utilisateur->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Modifié le:</th>
                            <td>{{ $utilisateur->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('utilisateurs.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Retour à la liste
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

<style>
.bg-pink {
    background-color: #e83e8c !important;
}
</style>