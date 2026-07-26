@extends('layouts.app')

@section('title', 'Admin Dashboard - Trademarkapply')

@section('content')
<!-- Include Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="bg-gray-100 min-h-screen py-10 px-4 sm:px-8">
    <div class="max-w-7xl mx-auto space-y-8">
        
        <!-- Header & Add Button -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-[#0B1C3F] p-6 rounded-2xl shadow-lg text-white">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold">Admin Analytics & CRM</h1>
                <p class="text-gray-300 text-sm mt-1">Manage form submissions and track website performance</p>
            </div>
            <button onclick="openModal('createModal')" class="mt-4 sm:mt-0 bg-orange-500 hover:bg-orange-600 text-white font-semibold px-5 py-2.5 rounded-lg shadow transition flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Add New Lead
            </button>
            <!-- Logout Form Button -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2.5 rounded-lg shadow transition flex items-center gap-2 text-sm">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>

        <!-- Alert Messages -->
        @if(session('success'))
            <div class="p-4 bg-green-100 border-l-4 border-green-500 text-green-700 font-medium rounded shadow-sm">
                <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="p-4 bg-red-100 border-l-4 border-red-500 text-red-700 font-medium rounded shadow-sm">
                <i class="fa-solid fa-triangle-exclamation mr-2"></i> {{ session('error') }}
            </div>
        @endif

        <!-- Metric Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold uppercase">Total Submissions</p>
                    <h3 class="text-3xl font-bold text-[#0B1C3F] mt-1">{{ $totalLeads }}</h3>
                </div>
                <div class="w-14 h-14 bg-blue-50 text-[#0B1C3F] rounded-full flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold uppercase">Today's Leads</p>
                    <h3 class="text-3xl font-bold text-orange-500 mt-1">{{ $todayLeads }}</h3>
                </div>
                <div class="w-14 h-14 bg-orange-50 text-orange-500 rounded-full flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-calendar-day"></i>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold uppercase">Conversion Status</p>
                    <h3 class="text-3xl font-bold text-green-600 mt-1">Active</h3>
                </div>
                <div class="w-14 h-14 bg-green-50 text-green-600 rounded-full flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Line Chart: Submissions Over Time -->
            <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100">
                <h3 class="text-lg font-bold text-[#0B1C3F] mb-4"><i class="fa-solid fa-arrow-trend-up text-orange-500 mr-2"></i>Submissions (Last 7 Days)</h3>
                <canvas id="dateChart" class="max-h-[300px]"></canvas>
            </div>

            <!-- Doughnut Chart: Top States -->
            <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100">
                <h3 class="text-lg font-bold text-[#0B1C3F] mb-4"><i class="fa-solid fa-map-location-dot text-orange-500 mr-2"></i>Top Performing States</h3>
                <canvas id="stateChart" class="max-h-[300px]"></canvas>
            </div>
        </div>

        <!-- Leads Data Table (CRUD) -->
        <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-lg font-bold text-[#0B1C3F]"><i class="fa-solid fa-table-list text-orange-500 mr-2"></i>Recent Form Submissions</h3>
                <span class="text-sm text-gray-500">Showing latest records</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 uppercase text-xs font-semibold">
                            <th class="p-4 border-b">ID</th>
                            <th class="p-4 border-b">Applicant Name</th>
                            <th class="p-4 border-b">Phone Number</th>
                            <th class="p-4 border-b">State</th>
                            <th class="p-4 border-b">Submitted On</th>
                            <th class="p-4 border-b text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                        @forelse($leads as $lead)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium text-gray-500">#{{ $lead->id }}</td>
                                <td class="p-4 font-bold text-[#0B1C3F]">{{ $lead->name }}</td>
                                <td class="p-4"><a href="tel:{{ $lead->phone }}" class="text-blue-600 hover:underline">{{ $lead->phone }}</a></td>
                                <td class="p-4"><span class="bg-gray-100 text-gray-700 px-2.5 py-1 rounded-md text-xs font-medium">{{ $lead->state }}</span></td>
                                <td class="p-4 text-gray-500">{{ $lead->created_at->format('d M, Y - h:i A') }}</td>
                                <td class="p-4 flex justify-center gap-3">
                                    <!-- Edit Button -->
                                    <button onclick="openEditModal('{{ $lead->id }}', '{{ addslashes($lead->name) }}', '{{ $lead->phone }}', '{{ addslashes($lead->state) }}')" class="w-8 h-8 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition flex items-center justify-center" title="Edit">
                                        <i class="fa-solid fa-pen text-xs"></i>
                                    </button>
                                    
                                    <!-- Delete Button -->
                                    <form action="{{ route('admin.leads.destroy', $lead->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this lead?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-8 h-8 bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition flex items-center justify-center" title="Delete">
                                            <i class="fa-solid fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-gray-400 font-medium">No applications found in the database yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Links -->
            <div class="p-4 bg-gray-50 border-t border-gray-100">
                {{ $leads->links() }}
            </div>
        </div>

        <!-- Admin Users Management Section -->
        <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden mt-8">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-bold text-[#0B1C3F]"><i class="fa-solid fa-user-shield text-orange-500 mr-2"></i>Admin Access Management</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Users listed here have full access to this dashboard and database</p>
                </div>
                <button onclick="openModal('createUserModal')" class="bg-[#0B1C3F] hover:bg-blue-900 text-white font-semibold px-4 py-2 rounded-lg text-sm transition flex items-center gap-2">
                    <i class="fa-solid fa-user-plus"></i> Add New Admin
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 uppercase text-xs font-semibold">
                            <th class="p-4 border-b">ID</th>
                            <th class="p-4 border-b">Admin Name</th>
                            <th class="p-4 border-b">Email Address</th>
                            <th class="p-4 border-b">Created On</th>
                            <th class="p-4 border-b text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                        @foreach($users as $user)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium text-gray-500">#{{ $user->id }}</td>
                                <td class="p-4 font-bold text-[#0B1C3F]">
                                    {{ $user->name }} 
                                    @if(auth()->id() === $user->id)
                                        <span class="ml-2 bg-orange-100 text-orange-600 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">You</span>
                                    @endif
                                </td>
                                <td class="p-4 text-gray-600">{{ $user->email }}</td>
                                <td class="p-4 text-gray-500">{{ $user->created_at->format('d M, Y') }}</td>
                                <td class="p-4 flex justify-center">
                                    @if(auth()->id() !== $user->id)
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to revoke admin access for {{ addslashes($user->name) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-8 h-8 bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition flex items-center justify-center" title="Remove Admin">
                                                <i class="fa-solid fa-trash-can text-xs"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400 italic">Current User</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Modal: Create New Lead -->
<div id="createModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <h3 class="text-xl font-bold text-[#0B1C3F] mb-4">Add New Lead</h3>
        <form action="{{ route('admin.leads.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                <input type="text" name="name" required class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-orange-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Mobile Number</label>
                <input type="tel" name="phone" required class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-orange-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">State</label>
                <input type="text" name="state" required placeholder="e.g. Maharashtra" class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-orange-500 focus:outline-none">
            </div>
            <div class="flex justify-end gap-2 mt-6">
                <button type="button" onclick="closeModal('createModal')" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-md">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-orange-500 text-white font-semibold rounded-md hover:bg-orange-600">Save Lead</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Lead -->
<div id="editModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <h3 class="text-xl font-bold text-[#0B1C3F] mb-4">Edit Lead #<span id="edit_id_display"></span></h3>
        <form id="editForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                <input type="text" name="name" id="edit_name" required class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-orange-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Mobile Number</label>
                <input type="tel" name="phone" id="edit_phone" required class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-orange-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">State</label>
                <input type="text" name="state" id="edit_state" required class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-orange-500 focus:outline-none">
            </div>
            <div class="flex justify-end gap-2 mt-6">
                <button type="button" onclick="closeModal('editModal')" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-md">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-[#0B1C3F] text-white font-semibold rounded-md hover:bg-blue-900">Update Lead</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Create New Admin User -->
<div id="createUserModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <h3 class="text-xl font-bold text-[#0B1C3F] mb-1">Create New Admin</h3>
        <p class="text-xs text-gray-500 mb-4">This user will be able to log in and manage all data.</p>
        
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                <input type="text" name="name" required placeholder="John Doe" class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-orange-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email Address</label>
                <input type="email" name="email" required placeholder="admin@legalsuccessindia.com" class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-orange-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required minlength="8" placeholder="Minimum 8 characters" class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-orange-500 focus:outline-none">
            </div>
            <div class="flex justify-end gap-2 mt-6">
                <button type="button" onclick="closeModal('createUserModal')" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-md">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-orange-500 text-white font-semibold rounded-md hover:bg-orange-600">Create Account</button>
            </div>
        </form>
    </div>
</div>

<!-- Scripts for Charts and Modals -->
<script>
    // Modal Control Functions
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
        document.getElementById(id).classList.add('flex');
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
        document.getElementById(id).classList.remove('flex');
    }
    function openEditModal(id, name, phone, state) {
        document.getElementById('edit_id_display').innerText = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_phone').value = phone;
        document.getElementById('edit_state').value = state;
        
        // Dynamically update form action URL
        let form = document.getElementById('editForm');
        form.action = "/admin/leads/" + id;
        
        openModal('editModal');
    }

    // Chart 1: Submissions Over Time (Line Chart)
    const ctxDate = document.getElementById('dateChart').getContext('2d');
    new Chart(ctxDate, {
        type: 'line',
        data: {
            labels: {!! json_encode($leadsByDate->keys()) !!},
            datasets: [{
                label: 'New Applications',
                data: {!! json_encode($leadsByDate->values()) !!},
                borderColor: '#F97316', // Orange 500
                backgroundColor: 'rgba(249, 115, 22, 0.1)',
                borderWidth: 3,
                tension: 0.3,
                fill: true
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // Chart 2: Top States (Doughnut Chart)
    const ctxState = document.getElementById('stateChart').getContext('2d');
    new Chart(ctxState, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($leadsByState->keys()) !!},
            datasets: [{
                data: {!! json_encode($leadsByState->values()) !!},
                backgroundColor: ['#0B1C3F', '#F97316', '#3B82F6', '#10B981', '#64748B']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
</script>
@endsection