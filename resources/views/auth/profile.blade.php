@extends('layouts.app')

@section('title', 'Mon Profil')

@section('content')
<br><br><br><br><br><br>
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Mon Profil - Role {{ auth()->user()->role }}</span>
                @if(auth()->user()->isAdmin())
                    <a href="" class="btn btn-sm btn-outline-primary">
                        Gérer les utilisateurs
                    </a>
                @endif
            </div>

            <div class="card-body">
                <!-- Informations personnelles -->
                <div class="mb-4">
                    <h5 class="card-title">Informations personnelles</h5>
                    <form method="POST" action="{{ route('profile.user.update', $user->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nom</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                       id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        @if(auth()->user()->isAdmin())
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <input type="hidden" class="form-control"
                                       name="role" value="{{ auth()->user()->role }}">
                            </div>
                        </div>
                        @endif
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Membre depuis</label>
                                <input type="text" class="form-control"
                                       value="{{ auth()->user()->created_at->format('d/m/Y') }}" readonly>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Mettre à jour
                        </button>
                    </form>
                </div>

                <hr>

                <!-- Changer le mot de passe -->
                <div class="mb-4">
                    <h5 class="card-title">Changer le mot de passe</h5>
                    <form method="POST" action="{{ route('profile.password') }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="current_password" class="form-label">Mot de passe actuel</label>
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                                       id="current_password" name="current_password">
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="new_password" class="form-label">Nouveau mot de passe</label>
                                <input type="password" class="form-control @error('new_password') is-invalid @enderror"
                                       id="new_password" name="new_password">
                                @error('new_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="new_password_confirmation" class="form-label">Confirmer le nouveau mot de passe</label>
                                <input type="password" class="form-control"
                                       id="new_password_confirmation" name="new_password_confirmation">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-key"></i> Changer le mot de passe
                        </button>
                    </form>
                </div>

                <!-- Statistiques -->
                <hr>
                <div>
                    <h5 class="card-title">Statistiques</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6>Compte créé</h6>
                                    <p class="mb-0">{{ auth()->user()->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6>ID Utilisateur</h6>
                                    <p class="mb-0">#{{ auth()->user()->id }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
              <div class="mb-8">
                @if(auth()->user()->isAdmin())
<hr>

<div class="mt-4">
    <h5 class="card-title">Gestion des utilisateurs</h5>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th width="220">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <form method="POST" action="{{ route('profile.user.update', $u) }}">
                        @csrf
                        @method('PUT')

                        <td>#{{ $u->id }}</td>
                        <td>
                            <input type="text" name="name" class="form-control"
                                   value="{{ $u->name }}" required>
                        </td>
                        <td>
                            <input type="email" name="email" class="form-control"
                                   value="{{ $u->email }}" required>
                        </td>
                        <td>
                            <select name="role" class="form-select">
                                <option value="admin" @selected($u->role === 'admin')>Admin</option>
                                <option value="moderator" @selected($u->role === 'moderator')>Modérateur</option>
                                <option value="user" @selected($u->role === 'user')>User</option>
                            </select>
                        </td>
                        <td class="d-flex gap-2">
                            <button class="btn btn-sm btn-success">
                                Modifier
                            </button>
                    </form>

                    <form method="POST" action="{{ route('profile.user.delete', $u) }}"
                          onsubmit="return confirm('Supprimer cet utilisateur ?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">
                            Supprimer
                        </button>
                    </form>
                        </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

              </div>
            </div>
        </div>
    </div>
</div>
@endsection
