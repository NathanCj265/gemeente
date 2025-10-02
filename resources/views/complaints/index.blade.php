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
    <!-- Navigation Header -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <div class="text-2xl font-bold text-blue-600">🏛️ Gemeente Portal</div>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-blue-600 font-medium hover:text-blue-800 transition duration-300">
                        🏠 Home
                    </a>
                    <a href="{{ route('complaints.create') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-300 font-medium">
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
    <header class="gradient-bg text-white shadow-xl">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="text-center">
                <h1 class="text-4xl font-bold mb-4">🏛️ Gemeente Klachtenportaal</h1>
                <p class="text-xl text-purple-100 mb-6">Samen maken we onze gemeente beter</p>
                <a href="{{ route('complaints.create') }}" class="bg-white text-blue-600 px-8 py-3 rounded-xl font-semibold hover:bg-blue-50 transition duration-300 inline-block">
                    Klacht Indienen →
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

    <!-- Services Section -->
    <section class="py-16 bg-gray-100">
        <div class="max-w-7xl mx-auto px-4">
            <h3 class="text-3xl font-bold text-center mb-12 text-gray-800">Wat kunt u melden?</h3>
            <div class="grid md:grid-cols-3 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-xl text-center card-hover">
                    <div class="text-4xl mb-4">🌳</div>
                    <h4 class="text-lg font-semibold mb-2">Omgewaaide Bomen</h4>
                    <p class="text-gray-600 text-sm">Gevaarlijke of omgewaaide bomen</p>
                </div>
                <div class="bg-white p-6 rounded-xl text-center card-hover">
                    <div class="text-4xl mb-4">💡</div>
                    <h4 class="text-lg font-semibold mb-2">Straatverlichting</h4>
                    <p class="text-gray-600 text-sm">Kapotte lantaarnpalen</p>
                </div>
                <div class="bg-white p-6 rounded-xl text-center card-hover">
                    <div class="text-4xl mb-4">🗑️</div>
                    <h4 class="text-lg font-semibold mb-2">Zwerfvuil</h4>
                    <p class="text-gray-600 text-sm">Illegaal afval en vervuiling</p>
                </div>
                <div class="bg-white p-6 rounded-xl text-center card-hover">
                    <div class="text-4xl mb-4">🚧</div>
                    <h4 class="text-lg font-semibold mb-2">Wegen & Stoepen</h4>
                    <p class="text-gray-600 text-sm">Kuilen en wegproblemen</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How it works -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <h3 class="text-3xl font-bold text-center mb-12 text-gray-800">Hoe werkt het?</h3>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="bg-blue-600 text-white w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">1</div>
                    <h4 class="text-xl font-semibold mb-2">Meld het Probleem</h4>
                    <p class="text-gray-600">Vul het formulier in met details over het probleem</p>
                </div>
                <div class="text-center">
                    <div class="bg-blue-600 text-white w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">2</div>
                    <h4 class="text-xl font-semibold mb-2">Wij Pakken het Op</h4>
                    <p class="text-gray-600">Onze diensten gaan direct aan de slag met uw melding</p>
                </div>
                <div class="text-center">
                    <div class="bg-blue-600 text-white w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">3</div>
                    <h4 class="text-xl font-semibold mb-2">Probleem Opgelost</h4>
                    <p class="text-gray-600">U krijgt bericht wanneer het probleem is opgelost</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="gradient-bg text-white py-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h3 class="text-3xl font-bold mb-4">Klaar om een melding te doen?</h3>
            <p class="text-xl mb-8">Het duurt slechts een paar minuten om uw klacht in te dienen</p>
            <a href="{{ route('complaints.create') }}" class="bg-white text-blue-600 px-8 py-4 rounded-xl text-lg font-bold hover:bg-blue-50 transition duration-300 inline-block">
                Start Nu →
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; 2025 Gemeente Portal. Alle rechten voorbehouden.</p>
            <p class="text-gray-400 text-sm mt-2">
                Uw privacy is belangrijk voor ons. Gegevens worden alleen gebruikt voor het behandelen van uw klacht.
            </p>
        </div>
    </footer>
</body>
</html>