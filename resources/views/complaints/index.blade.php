<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gemeente Klachtenportaal - Meld Problemen in Uw Omgeving</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="gradient-bg text-white shadow-xl">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold mb-2">🏛️ Gemeente Klachtenportaal</h1>
                    <p class="text-lg text-purple-100">Samen maken we onze gemeente beter</p>
                </div>
                <a href="/admin/dashboard" class="bg-white/20 hover:bg-white/30 backdrop-blur-sm px-6 py-3 rounded-xl text-sm font-medium transition-all duration-300">
                    👨‍💼 Beheerder Dashboard
                </a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Meld Problemen in Uw Omgeving</h2>
            <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                Help ons om uw buurt veiliger en mooier te maken. Meld kapotte straatverlichting, 
                zwerfvuil, omgewaaide bomen en andere problemen snel en eenvoudig.
            </p>
            <div class="grid md:grid-cols-3 gap-8 mt-12">
                <div class="bg-blue-50 p-6 rounded-2xl card-hover">
                    <div class="text-4xl mb-4">🚨</div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Snel Melden</h3>
                    <p class="text-gray-600">Meld problemen binnen enkele minuten via ons eenvoudige formulier</p>
                </div>
                <div class="bg-green-50 p-6 rounded-2xl card-hover">
                    <div class="text-4xl mb-4">📍</div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Locatie Delen</h3>
                    <p class="text-gray-600">Deel automatisch uw locatie zodat we het probleem snel kunnen vinden</p>
                </div>
                <div class="bg-purple-50 p-6 rounded-2xl card-hover">
                    <div class="text-4xl mb-4">📸</div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Foto's Toevoegen</h3>
                    <p class="text-gray-600">Upload foto's om het probleem beter te kunnen illustreren</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 py-12">
        <!-- Success Message -->
        <div id="success-message" class="hidden bg-green-50 border-l-4 border-green-400 p-6 mb-8 rounded-r-lg shadow-sm">
            <div class="flex">
                <div class="text-green-400 text-2xl mr-3">✅</div>
                <div>
                    <h3 class="text-green-800 font-semibold">Klacht Succesvol Ingediend!</h3>
                    <p class="text-green-700"><span id="success-text"></span></p>
                </div>
            </div>
        </div>

        <!-- Error Message -->
        <div id="error-message" class="hidden bg-red-50 border-l-4 border-red-400 p-6 mb-8 rounded-r-lg shadow-sm">
            <div class="flex">
                <div class="text-red-400 text-2xl mr-3">❌</div>
                <div>
                    <h3 class="text-red-800 font-semibold">Er is een Fout Opgetreden</h3>
                    <p class="text-red-700"><span id="error-text"></span></p>
                </div>
            </div>
        </div>

        <!-- Complaint Form -->
        <div class="bg-white rounded-2xl shadow-xl p-8 lg:p-12">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">📝 Nieuwe Klacht Indienen</h2>
                <p class="text-gray-600">Vul het onderstaande formulier in om uw klacht bij ons te melden</p>
            </div>
            
            <form id="complaint-form" enctype="multipart/form-data" class="space-y-8">
                @csrf
                
                <!-- Personal Information Section -->
                <div class="bg-gray-50 p-6 rounded-xl">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        👤 Persoonlijke Gegevens
                    </h3>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-3">
                                Volledige Naam *
                            </label>
                            <input type="text" id="name" name="name" required 
                                   placeholder="Bijv. Jan Jansen"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-3 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                        
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-3">
                                E-mailadres *
                            </label>
                            <input type="email" id="email" name="email" required 
                                   placeholder="bijv. jan.jansen@email.nl"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-3 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- Complaint Details Section -->
                <div class="bg-blue-50 p-6 rounded-xl">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        📋 Klacht Details
                    </h3>
                    
                    <!-- Complaint Type -->
                    <div class="mb-6">
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-3">
                            Type Probleem *
                        </label>
                        <div class="relative">
                            <select id="type" name="type" required 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-3 focus:ring-blue-500/20 focus:border-blue-500 transition-all appearance-none bg-white">
                                <option value="">🔽 Selecteer het type probleem...</option>
                                <option value="omgewaaide_boom">🌳 Omgewaaide boom</option>
                                <option value="kapotte_straatverlichting">💡 Kapotte straatverlichting</option>
                                <option value="zwerfvuil">🗑️ Zwerfvuil / Afval</option>
                                <option value="kapotte_stoep">🚧 Kapotte stoep / Weg</option>
                                <option value="geluidsoverlast">🔊 Geluidsoverlast</option>
                                <option value="graffiti">🎨 Graffiti / Vandalisme</option>
                                <option value="dode_dieren">🐕 Dode dieren</option>
                                <option value="andere">❓ Andere</option>
                            </select>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-3">
                            Gedetailleerde Beschrijving *
                        </label>
                        <textarea id="description" name="description" rows="5" required 
                                  placeholder="Beschrijf het probleem zo gedetailleerd mogelijk. Waar bevindt het zich precies? Wanneer heeft u het opgemerkt? Zijn er gevaarlijke situaties?"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-3 focus:ring-blue-500/20 focus:border-blue-500 transition-all resize-none"></textarea>
                    </div>
                </div>

                <!-- Photo Upload Section -->
                <div class="bg-green-50 p-6 rounded-xl">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        📸 Foto's Toevoegen
                    </h3>
                    <div>
                        <label for="photo" class="block text-sm font-medium text-gray-700 mb-3">
                            Upload een foto van het probleem (optioneel)
                        </label>
                        <div class="relative">
                            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/jpg" 
                                   class="w-full px-4 py-3 border-2 border-dashed border-gray-300 rounded-xl focus:outline-none focus:ring-3 focus:ring-green-500/20 focus:border-green-500 transition-all bg-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                        </div>
                        <p class="text-sm text-gray-500 mt-2 flex items-center">
                            <span class="mr-2">ℹ️</span>
                            Ondersteunde formaten: JPEG, PNG, JPG • Maximale bestandsgrootte: 2MB
                        </p>
                        <div id="photo-preview" class="mt-4 hidden">
                            <img id="preview-image" class="max-w-xs rounded-lg shadow-md" alt="Foto voorvertoning">
                        </div>
                    </div>
                </div>

                <!-- Location Section -->
                <div class="bg-purple-50 p-6 rounded-xl">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        📍 Locatie van het Probleem
                    </h3>
                    <div class="space-y-4">
                        <p class="text-sm text-gray-600 mb-4">
                            Door uw locatie te delen kunnen we het probleem sneller vinden en oplossen.
                        </p>
                        
                        <button type="button" id="get-location" 
                                class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white px-6 py-3 rounded-xl font-medium transition-all duration-300 transform hover:scale-105 flex items-center space-x-2">
                            <span>📍</span>
                            <span>Mijn Huidige Locatie Gebruiken</span>
                        </button>
                        
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label for="latitude" class="block text-sm font-medium text-gray-600 mb-2">Breedtegraad (Latitude)</label>
                                <input type="number" step="any" id="latitude" name="latitude" readonly 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl bg-gray-50 text-gray-600">
                            </div>
                            <div>
                                <label for="longitude" class="block text-sm font-medium text-gray-600 mb-2">Lengtegraad (Longitude)</label>
                                <input type="number" step="any" id="longitude" name="longitude" readonly 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl bg-gray-50 text-gray-600">
                            </div>
                        </div>
                        
                        <div id="location-status" class="text-sm p-3 rounded-lg"></div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="text-center pt-6">
                    <button type="submit" id="submit-btn"
                            class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-12 py-4 rounded-xl font-semibold text-lg transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                        🚀 Klacht Indienen
                    </button>
                    <p class="text-sm text-gray-500 mt-3">
                        Door op "Klacht Indienen" te klikken, gaat u akkoord met het verwerken van uw gegevens voor het behandelen van uw klacht.
                    </p>
                </div>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12">
        <div class="max-w-7xl mx-auto px-4 py-6 text-center">
            <p>&copy; 2025 Gemeente. Alle rechten voorbehouden.</p>
            <p class="text-gray-400 text-sm mt-2">
                Uw privacy is belangrijk voor ons. Gegevens worden alleen gebruikt voor het behandelen van uw klacht.
            </p>
        </div>
    </footer>

    <script>
        // CSRF token setup for AJAX requests
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Location functionality
        document.getElementById('get-location').addEventListener('click', function() {
            const statusDiv = document.getElementById('location-status');
            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');
            
            if (!navigator.geolocation) {
                statusDiv.innerHTML = '<span class="text-red-600">Geolocation wordt niet ondersteund door uw browser.</span>';
                return;
            }

            statusDiv.innerHTML = '<span class="text-blue-600">Locatie ophalen...</span>';
            
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    latInput.value = position.coords.latitude;
                    lngInput.value = position.coords.longitude;
                    statusDiv.innerHTML = '<span class="text-green-600">✓ Locatie succesvol opgehaald!</span>';
                },
                function(error) {
                    let message = 'Er is een fout opgetreden bij het ophalen van uw locatie.';
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            message = 'Locatietoegang geweigerd. Geef toestemming om uw locatie te delen.';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            message = 'Locatie-informatie is niet beschikbaar.';
                            break;
                        case error.TIMEOUT:
                            message = 'Het ophalen van de locatie duurde te lang.';
                            break;
                    }
                    statusDiv.innerHTML = `<span class="text-red-600">${message}</span>`;
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        });

        // Form submission
        document.getElementById('complaint-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submit-btn');
            const originalText = submitBtn.textContent;
            
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.textContent = 'Bezig met indienen...';
            
            // Hide previous messages
            document.getElementById('success-message').classList.add('hidden');
            document.getElementById('error-message').classList.add('hidden');
            
            const formData = new FormData(this);
            
            fetch('/complaints', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    document.getElementById('success-text').textContent = 
                        `${data.message} Uw klacht heeft nummer: ${data.complaint_id}`;
                    document.getElementById('success-message').classList.remove('hidden');
                    
                    // Reset form
                    this.reset();
                    document.getElementById('latitude').value = '';
                    document.getElementById('longitude').value = '';
                    document.getElementById('location-status').innerHTML = '';
                    
                    // Scroll to top to show success message
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                } else {
                    throw new Error(data.message || 'Er is een onbekende fout opgetreden.');
                }
            })
            .catch(error => {
                // Show error message
                document.getElementById('error-text').textContent = 
                    error.message || 'Er is een fout opgetreden bij het indienen van uw klacht.';
                document.getElementById('error-message').classList.remove('hidden');
                
                // Scroll to top to show error message
                window.scrollTo({ top: 0, behavior: 'smooth' });
            })
            .finally(() => {
                // Restore button state
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            });
        });
    </script>
</body>
</html>