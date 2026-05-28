<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Muestra el formulario de edición del perfil.
     */
    public function edit()
    {
        $profile = Profile::where('user_id', auth()->id())->first();
        return view('admin.profile.edit', compact('profile'));
    }

    /**
     * Guarda o actualiza el perfil del usuario autenticado.
     */
    public function update(Request $request)
    {
        $request->validate([
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'required|string|max:100',
            'title'         => 'required|string|max:150',
            'bio'           => 'nullable|string|max:2000',
            'phone'         => 'nullable|string|max:30',
            'email'         => 'nullable|email|max:150',
            'address'       => 'nullable|string|max:200',
            'date_of_birth' => 'nullable|date',
            'photo'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'cv'            => 'nullable|mimes:pdf|max:5120',
            'facebook_url'  => 'nullable|url|max:255',
            'twitter_url'   => 'nullable|url|max:255',
            'linkedin_url'  => 'nullable|url|max:255',
            'github_url'    => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'youtube_url'   => 'nullable|url|max:255',
            'footer_text'   => 'nullable|string|max:300',
        ]);

        $data = $request->only([
            'first_name', 'last_name', 'title', 'bio',
            'phone', 'email', 'address', 'date_of_birth',
            'facebook_url', 'twitter_url', 'linkedin_url',
            'github_url', 'instagram_url', 'youtube_url',
            'footer_text',
        ]);

        $data['user_id'] = auth()->id();

        // Buscar perfil existente o preparar uno nuevo
        $profile = Profile::where('user_id', auth()->id())->first();

        // Upload: foto de perfil
        if ($request->hasFile('photo')) {
            if ($profile && $profile->photo_path) {
                Storage::disk('public')->delete($profile->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('profiles/photos', 'public');
        }

        // Upload: CV PDF
        if ($request->hasFile('cv')) {
            if ($profile && $profile->cv_path) {
                Storage::disk('public')->delete($profile->cv_path);
            }
            $data['cv_path'] = $request->file('cv')->store('profiles/cv', 'public');
        }

        // Eliminar foto si se marcó la casilla
        if ($request->boolean('remove_photo') && $profile && $profile->photo_path) {
            Storage::disk('public')->delete($profile->photo_path);
            $data['photo_path'] = null;
        }

        // Eliminar CV si se marcó la casilla
        if ($request->boolean('remove_cv') && $profile && $profile->cv_path) {
            Storage::disk('public')->delete($profile->cv_path);
            $data['cv_path'] = null;
        }

        // updateOrCreate basado en user_id
        Profile::updateOrCreate(
            ['user_id' => auth()->id()],
            $data
        );

        return redirect()->route('admin.profile.edit')
            ->with('success', 'Perfil actualizado correctamente.');
    }
}
