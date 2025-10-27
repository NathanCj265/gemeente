<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Gemeente Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <h1 class="text-2xl font-bold text-blue-600">👨‍💼 Admin Dashboard</h1>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-800 transition duration-300">
                        🏠 Home
                    </a>
                    <a href="{{ route('complaints.create') }}" class="text-gray-600 hover:text-gray-800 transition duration-300">
                        🚨 Klacht Indienen
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="text-3xl text-blue-500">📊</div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Totaal Klachten</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalComplaints }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="text-3xl text-yellow-500">⏳</div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Open Klachten</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $openComplaints }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="text-3xl text-green-500">✅</div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Opgelost</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $resolvedComplaints }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Complaints -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-900">🕒 Recente Klachten (5 meest recente)</h2>
                </div>
                <div class="p-6">
                    @if($recentComplaints->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentComplaints as $complaint)
                                <div class="border-l-4 border-blue-500 pl-4 py-2">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <p class="font-semibold">{{ $complaint->type }}</p>
                                            <p class="text-sm text-gray-600">{{ $complaint->name }} • {{ $complaint->email }}</p>
                                            <p class="text-xs text-gray-500">{{ $complaint->created_at->format('d-m-Y H:i') }}</p>
                                        </div>
                                        <select onchange="updateStatus({{ $complaint->id }}, this.value)"
                                                class="text-sm border rounded px-2 py-1 
                                                @if($complaint->status === 'open') bg-red-100 text-red-800
                                                @elseif($complaint->status === 'in_progress') bg-yellow-100 text-yellow-800
                                                @else bg-green-100 text-green-800 @endif">
                                            <option value="open" {{ $complaint->status === 'open' ? 'selected' : '' }}>Open</option>
                                            <option value="in_progress" {{ $complaint->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                            <option value="resolved" {{ $complaint->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                                        </select>
                                    </div>
                                    <p class="text-sm text-gray-700 mt-1">{{ Str::limit($complaint->description, 100) }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">Geen klachten gevonden.</p>
                    @endif
                </div>
            </div>

            <!-- Search -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-900">🔍 Zoek Klacht</h2>
                </div>
                <div class="p-6">
                    <form onsubmit="searchComplaint(event)">
                        <div class="flex gap-4">
                            <input type="number" id="searchId" placeholder="Klacht ID..." 
                                   class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-300">
                                Zoeken
                            </button>
                        </div>
                    </form>
                    <div id="searchResult" class="mt-4"></div>
                </div>
            </div>
        </div>

        <!-- Map -->
        <div class="bg-white rounded-lg shadow mt-8">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">🗺️ Klachten op Kaart</h2>
            </div>
            <div class="p-6">
                <div id="map" style="height: 500px;" class="rounded-lg"></div>
            </div>
        </div>
    </div>

    <script>
        // Initialize map
        const map = L.map('map').setView([52.0907, 5.1214], 8); // Netherlands center
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Add complaint markers
        const complaints = @json($allComplaints);
        
        complaints.forEach(complaint => {
            if (complaint.latitude && complaint.longitude) {
                const statusColor = complaint.status === 'resolved' ? 'green' : 
                                  complaint.status === 'in_progress' ? 'orange' : 'red';
                
                const marker = L.marker([complaint.latitude, complaint.longitude])
                    .addTo(map)
                    .bindPopup(`
                        <div class="p-2">
                            <h3 class="font-bold">${complaint.type}</h3>
                            <p class="text-sm text-gray-600">ID: ${complaint.id}</p>
                            <p class="text-sm">${complaint.description.substring(0, 100)}...</p>
                            <p class="text-sm"><strong>Status:</strong> ${complaint.status}</p>
                            <p class="text-sm"><strong>Melder:</strong> ${complaint.name}</p>
                        </div>
                    `);
            }
        });

        // Update complaint status
        function updateStatus(complaintId, status) {
            fetch(`/admin/complaints/${complaintId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ status: status })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload(); // Refresh to update counts
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Er is een fout opgetreden bij het bijwerken van de status.');
            });
        }

        // Search complaint
        function searchComplaint(event) {
            event.preventDefault();
            const id = document.getElementById('searchId').value;
            
            if (!id) return;
            
            fetch(`/admin/complaints/search?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    const resultDiv = document.getElementById('searchResult');
                    
                    if (data.complaint) {
                        const complaint = data.complaint;
                        resultDiv.innerHTML = `
                            <div class="border rounded-lg p-4 bg-blue-50">
                                <h4 class="font-bold">${complaint.type}</h4>
                                <p class="text-sm text-gray-600">ID: ${complaint.id} | Status: ${complaint.status}</p>
                                <p class="text-sm"><strong>Melder:</strong> ${complaint.name} (${complaint.email})</p>
                                <p class="text-sm"><strong>Datum:</strong> ${new Date(complaint.created_at).toLocaleDateString('nl-NL')}</p>
                                <p class="text-sm mt-2">${complaint.description}</p>
                                ${complaint.photo ? `<p class="text-sm mt-2"><strong>Foto:</strong> <a href="/storage/${complaint.photo}" target="_blank" class="text-blue-600">Bekijk foto</a></p>` : ''}
                            </div>
                        `;
                    } else {
                        resultDiv.innerHTML = '<p class="text-red-600">Geen klacht gevonden met dit ID.</p>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }
    </script>
</body>
</html>

