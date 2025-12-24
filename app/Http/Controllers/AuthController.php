<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Afficher le formulaire de connexion
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Traiter la connexion
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Redirection basée sur le rôle
            return $this->redirectBasedOnRole();
        }

        return back()->withErrors([
            'email' => 'Les identifiants ne correspondent pas.',
        ])->onlyInput('email');
    }

    /**
     * Redirection basée sur le rôle de l'utilisateur
     */
    private function redirectBasedOnRole()
    {
       $user = Auth::user();
       if (in_array($user->role, ['admin', 'manager'])) {
            return redirect()->route('dashboard')->with('success', 'Connexion réussie !');
       }
       return redirect()->route('dashboard.user')->with('success', 'Connexion réussie !');
    }

    /**
     * Afficher le formulaire d'inscription
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Traiter l'inscription
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Créer l'utilisateur avec rôle 'user' par défaut
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', // Rôle par défaut
        ]);
      
        Auth::login($user);

        if (in_array($user->role, ['admin', 'manager'])) {
            return redirect()->route('dashboard')->with('success', 'Connexion réussie !');
        }
        return redirect()->route('dashboard.user')->with('success', 'Inscription réussie!');
    }

    /**
     * Déconnexion
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Déconnexion réussie !');
    }

    /**
     * Afficher le profil utilisateur (pour l'utilisateur connecté)
     */
    public function showProfile()
    {
        $user = Auth::user();

        $users = [];
        if ($user->isAdmin()) {
            $users = User::where('id', '!=', $user->id)->get();
        }

        return view('auth.profile', compact('user', 'users'));
    }


    /**
     * Afficher le profil d'un autre utilisateur (pour admin)
     */
    public function showUserProfile(User $user)
    {
        // Seul l'admin peut voir les profils des autres utilisateurs
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Accès non autorisé.');
        }

        $roles = ['admin', 'manager', 'user'];
        return view('admin.users.profile', compact('user', 'roles'));
    }

    /**
     * Mettre à jour son propre profil
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'name'  => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ];

        // Seulement si le rôle est envoyé (admin)
        if ($request->has('role') && $user->isAdmin()) {
            $rules['role'] = 'in:admin,manager,user';
        }

        $validated = $request->validate($rules);

        $user->update($validated);

        return back()->with('success', 'Profil mis à jour avec succès.');
    }


    /**
     * Mettre à jour le mot de passe
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required|current_password',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Mot de passe mis à jour avec succès!');
    }

    /**
     * Mettre à jour le rôle d'un utilisateur (admin seulement)
     */
    public function updateUserRole(Request $request, User $user)
    {
        // Vérifier si l'utilisateur est admin
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Accès non autorisé.');
        }

        // Empêcher de modifier son propre rôle
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas modifier votre propre rôle.');
        }

        $request->validate([
            'role' => 'required|in:admin,manager,user',
        ]);

        $user->update([
            'role' => $request->role,
        ]);

        return back()->with('success', "Rôle de {$user->name} mis à jour avec succès.");
    }

    /**
     * Mettre à jour un utilisateur (admin seulement)
     */
    public function updateUser(Request $request, User $user)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->isManager() && !Auth::user()->isUser()) {
            abort(403);
        }

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role'  => 'required|in:admin,manager,user',
        ]);

        $user->update($request->only(['name', 'email', 'role']));

        return back()->with('success', 'Utilisateur mis à jour avec succès.');
    }


    /**
     * Supprimer un utilisateur (admin seulement)
     */
    public function deleteUser(User $user)
    {
        // Vérifier si l'utilisateur est admin
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Accès non autorisé.');
        }

        // Empêcher de supprimer son propre compte
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->route('profile')
            ->with('success', "Utilisateur {$userName} supprimé avec succès.");
    }
}
