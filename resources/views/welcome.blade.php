<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klacht Indienen - Gemeente Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation Header -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <div class="text-2xl font-bold text-blue-600">🏛️ Gemeente Portal</div>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-800 transition duration-300 font-medium">
                        🏠 Home
                    </a>
                    <a href="{{ route('complaints.create') }}" class="text-blue-600 font-medium hover:text-blue-800 transition duration-300">
                        🚨 Klacht Indienen
                    </a>
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-800 transition duration-300">
                        👨‍💼 Admin
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <header class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4 py-6">
            <div class="text-center">
                <h1 class="text-3xl font-bold">🚨 Klacht Indienen</h1>
                <p class="text-blue-100 mt-2">Meld problemen in uw omgeving</p>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-3xl mx-auto">
            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Form Header -->
            <div class="bg-white rounded-lg shadow-lg p-8 mb-6">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">📝 Nieuwe Klacht Indienen</h2>
                <p class="text-gray-600 mb-6">Vul onderstaand formulier in om uw klacht over de openbare ruimte te melden.</p>

                <form action="{{ route('complaints.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Personal Information -->
                    <div class="grid md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Naam *</label>
                            <input type="text" id="name" name="name" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="Uw volledige naam" value="{{ old('name') }}">
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">E-mailadres *</label>
                            <input type="email" id="email" name="email" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="uw.email@example.com" value="{{ old('email') }}">
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Complaint Type -->
                    <div class="mb-6">
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Type Klacht *</label>
                        <select id="type" name="type" required 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Selecteer type klacht</option>
                            <option value="Omgewaaide boom" {{ old('type') == 'Omgewaaide boom' ? 'selected' : '' }}>🌳 Omgewaaide boom</option>
                            <option value="Kapotte straatverlichting" {{ old('type') == 'Kapotte straatverlichting' ? 'selected' : '' }}>💡 Kapotte straatverlichting</option>
                            <option value="Zwerfvuil" {{ old('type') == 'Zwerfvuil' ? 'selected' : '' }}>🗑️ Zwerfvuil</option>
                            <option value="Kapotte weg/stoep" {{ old('type') == 'Kapotte weg/stoep' ? 'selected' : '' }}>🚧 Kapotte weg/stoep</option>
                            <option value="Groenvoorziening" {{ old('type') == 'Groenvoorziening' ? 'selected' : '' }}>🏞️ Groenvoorziening</option>
                            <option value="Overige" {{ old('type') == 'Overige' ? 'selected' : '' }}>🔧 Overige</option>
                        </select>
                        @error('type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Beschrijving *</label>
                        <textarea id="description" name="description" rows="5" required 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                  placeholder="Beschrijf het probleem zo gedetailleerd mogelijk...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Photo Upload -->
                    <div class="mb-6">
                        <label for="photo" class="block text-sm font-medium text-gray-700 mb-2">Foto (optioneel)</label>
                        <input type="file" id="photo" name="photo" accept="image/*" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <p class="text-sm text-gray-500 mt-1">Upload een foto van het probleem (max 2MB, JPEG/PNG)</p>
                        @error('photo')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Location -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Locatie</label>
                        <button type="button" id="getLocation" 
                                class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-300 mb-4">
                            📍 Gebruik Mijn Locatie
                        </button>
                        <div id="locationInfo" class="hidden bg-blue-50 p-4 rounded-lg">
                            <p class="text-sm text-blue-700">Locatie vastgelegd! ✅</p>
                        </div>
                        <input type="hidden" id="latitude" name="latitude">
                        <input type="hidden" id="longitude" name="longitude">
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button type="submit" 
                                class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition duration-300 font-semibold">
                            Klacht Indienen →
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Get Location functionality
        document.getElementById('getLocation').addEventListener('click', function() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    document.getElementById('latitude').value = position.coords.latitude;
                    document.getElementById('longitude').value = position.coords.longitude;
                    document.getElementById('locationInfo').classList.remove('hidden');
                }, function(error) {
                    alert('Kon locatie niet bepalen: ' + error.message);
                });
            } else {
                alert('Geolocatie wordt niet ondersteund door deze browser.');
            }
        });
    </script>
</body>
</html>