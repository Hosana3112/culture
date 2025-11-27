<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <!-- Prénom et Nom sur la même ligne -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Prénom -->
            <div>
                <x-input-label for="prenom" :value="__('Prénom')" />
                <x-text-input 
                    id="prenom" 
                    class="block mt-1 w-full" 
                    type="text" 
                    name="prenom" 
                    :value="old('prenom')" 
                    required 
                    autofocus 
                    autocomplete="given-name" 
                    placeholder="Votre prénom" 
                />
                <x-input-error :messages="$errors->get('prenom')" class="mt-2" />
            </div>

            <!-- Nom -->
            <div>
                <x-input-label for="nom" :value="__('Nom')" />
                <x-text-input 
                    id="nom" 
                    class="block mt-1 w-full" 
                    type="text" 
                    name="nom" 
                    :value="old('nom')" 
                    required 
                    autocomplete="family-name" 
                    placeholder="Votre nom"
                />
                <x-input-error :messages="$errors->get('nom')" class="mt-2" />
            </div>
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input 
                id="email" 
                class="block mt-1 w-full" 
                type="email" 
                name="email" 
                :value="old('email')" 
                required 
                autocomplete="email" 
                placeholder="exemple@email.com"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Sexe et Date de Naissance sur la même ligne -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Sexe -->
            <div>
                <x-input-label for="sexe" :value="__('Sexe')" />
                <select 
                    id="sexe" 
                    name="sexe" 
                    class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                    required
                >
                    <option value="">Sélectionnez</option>
                    <option value="M" {{ old('sexe') == 'M' ? 'selected' : '' }}>Masculin</option>
                    <option value="F" {{ old('sexe') == 'F' ? 'selected' : '' }}>Féminin</option>
                </select>
                <x-input-error :messages="$errors->get('sexe')" class="mt-2" />
            </div>

            <!-- Date de Naissance -->
            <div>
                <x-input-label for="date_naissance" :value="__('Date de Naissance')" />
                <x-text-input 
                    id="date_naissance" 
                    class="block mt-1 w-full" 
                    type="date" 
                    name="date_naissance" 
                    :value="old('date_naissance')" 
                    required 
                    max="{{ date('Y-m-d', strtotime('-18 years')) }}"
                />
                <x-input-error :messages="$errors->get('date_naissance')" class="mt-2" />
            </div>
        </div>

        <!-- Rôle et Langue sur la même ligne -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <!-- Langue -->
            <div>
                <x-input-label for="langue_id" :value="__('Langue')" />
                <select 
                    id="langue_id" 
                    name="langue_id" 
                    class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                    required
                >
                    <option value="">Sélectionnez votre langue préférée</option>
                    @foreach($langues as $langue)
                        <option value="{{ $langue->id }}" {{ old('langue_id') == $langue->id ? 'selected' : '' }}>
                            {{ $langue->nom }}
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('langue_id')" class="mt-2" />
            </div>
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Mot de passe')" />
            <x-text-input 
                id="password" 
                class="block mt-1 w-full"
                type="password"
                name="password"
                required 
                autocomplete="new-password"
                placeholder="Minimum 8 caractères"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirmer le mot de passe')" />
            <x-text-input 
                id="password_confirmation" 
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation" 
                required 
                autocomplete="new-password"
                placeholder="Répétez votre mot de passe"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-6">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Déjà inscrit ?') }}
            </a>

            <x-primary-button class="bg-indigo-600 hover:bg-indigo-700 px-6 py-3">
                {{ __("S'inscrire") }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>