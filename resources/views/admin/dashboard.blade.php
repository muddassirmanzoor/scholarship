<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Scholarship Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-gray-800 text-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <h1 class="text-xl font-bold">Admin Dashboard</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span id="adminName" class="text-gray-300"></span>
                        <button id="logoutBtn" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded">Logout</button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Scholarships</dt>
                                    <dd id="totalScholarships" class="text-lg font-medium text-gray-900">-</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Applications</dt>
                                    <dd id="totalApplications" class="text-lg font-medium text-gray-900">-</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-yellow-500 rounded-md flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Users</dt>
                                    <dd id="totalUsers" class="text-lg font-medium text-gray-900">-</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-purple-500 rounded-md flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Pending Reviews</dt>
                                    <dd id="pendingReviews" class="text-lg font-medium text-gray-900">-</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="bg-white shadow rounded-lg">
                <div class="border-b border-gray-200">
                    <nav class="-mb-px flex space-x-8 px-6">
                        <button id="scholarshipsTab" class="tab-button border-b-2 border-blue-500 py-4 px-1 text-sm font-medium text-blue-600">
                            Scholarships
                        </button>
                        <button id="applicationsTab" class="tab-button border-b-2 border-transparent py-4 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300">
                            Applications
                        </button>
                        <button id="usersTab" class="tab-button border-b-2 border-transparent py-4 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300">
                            Users
                        </button>
                    </nav>
                </div>

                <!-- Scholarships Tab -->
                <div id="scholarshipsContent" class="tab-content p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-medium text-gray-900">Manage Scholarships</h3>
                        <button id="addScholarshipBtn" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Add New Scholarship
                        </button>
                    </div>
                    <div id="scholarshipsList" class="space-y-4">
                        <!-- Scholarships will be loaded here -->
                    </div>
                </div>

                <!-- Applications Tab -->
                <div id="applicationsContent" class="tab-content p-6 hidden">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Review Applications</h3>
                        <div class="flex space-x-4 mb-4">
                            <select id="statusFilter" class="border border-gray-300 rounded px-3 py-2">
                                <option value="">All Statuses</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                            <select id="scholarshipFilter" class="border border-gray-300 rounded px-3 py-2">
                                <option value="">All Scholarships</option>
                            </select>
                        </div>
                    </div>
                    <div id="applicationsList" class="space-y-4">
                        <!-- Applications will be loaded here -->
                    </div>
                </div>

                <!-- Users Tab -->
                <div id="usersContent" class="tab-content p-6 hidden">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-medium text-gray-900">Manage Users</h3>
                        <button id="addUserBtn" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                            Add New User
                        </button>
                    </div>
                    <div id="usersList" class="space-y-4">
                        <!-- Users will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Scholarship Modal -->
    <div id="scholarshipModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Add New Scholarship</h3>
                <form id="scholarshipForm">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Title</label>
                        <input type="text" name="title" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" required rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Max Amount</label>
                        <input type="number" name="max_amount" step="0.01" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Deadline</label>
                        <input type="date" name="deadline" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" id="cancelScholarship" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">Cancel</button>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div id="userModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Add New User</h3>
                <form id="userForm">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Name</label>
                        <input type="text" name="name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Password</label>
                        <input type="password" name="password" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
                        <input type="password" name="password_confirmation" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Role</label>
                        <select name="role" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                            <option value="student">Student</option>
                            <option value="reviewer">Reviewer</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" id="cancelUser" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">Cancel</button>
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let authToken = localStorage.getItem('authToken');
        let currentUser = null;

        // API base URL
        const API_BASE = '/api';

        // Check authentication
        if (!authToken) {
            window.location.href = '/';
        }

        // Initialize dashboard
        async function initializeDashboard() {
            try {
                const response = await axios.get(`${API_BASE}/profile`, {
                    headers: { 'Authorization': `Bearer ${authToken}` }
                });
                
                currentUser = response.data.data;
                if (currentUser.role !== 'admin') {
                    alert('Access denied. Admin privileges required.');
                    window.location.href = '/';
                    return;
                }

                document.getElementById('adminName').textContent = currentUser.name;
                loadStats();
                loadScholarships();
                loadApplications();
                loadUsers();
                loadScholarshipOptions();
            } catch (error) {
                console.error('Failed to initialize dashboard:', error);
                window.location.href = '/';
            }
        }

        // Load dashboard statistics
        async function loadStats() {
            try {
                const [scholarshipsRes, applicationsRes, usersRes] = await Promise.all([
                    axios.get(`${API_BASE}/scholarships`, { headers: { 'Authorization': `Bearer ${authToken}` } }),
                    axios.get(`${API_BASE}/applications`, { headers: { 'Authorization': `Bearer ${authToken}` } }),
                    axios.get(`${API_BASE}/users`, { headers: { 'Authorization': `Bearer ${authToken}` } })
                ]);

                document.getElementById('totalScholarships').textContent = scholarshipsRes.data.meta.total;
                document.getElementById('totalApplications').textContent = applicationsRes.data.meta.total;
                document.getElementById('totalUsers').textContent = usersRes.data.meta.total;

                // Count pending reviews
                const pendingCount = applicationsRes.data.data.filter(app => app.status === 'pending').length;
                document.getElementById('pendingReviews').textContent = pendingCount;
            } catch (error) {
                console.error('Failed to load stats:', error);
            }
        }

        // Tab functionality
        document.querySelectorAll('.tab-button').forEach(button => {
            button.addEventListener('click', () => {
                // Remove active state from all tabs
                document.querySelectorAll('.tab-button').forEach(btn => {
                    btn.classList.remove('border-blue-500', 'text-blue-600');
                    btn.classList.add('border-transparent', 'text-gray-500');
                });
                
                // Hide all content
                document.querySelectorAll('.tab-content').forEach(content => {
                    content.classList.add('hidden');
                });
                
                // Activate clicked tab
                button.classList.remove('border-transparent', 'text-gray-500');
                button.classList.add('border-blue-500', 'text-blue-600');
                
                // Show corresponding content
                const targetId = button.id.replace('Tab', 'Content');
                document.getElementById(targetId).classList.remove('hidden');
            });
        });

        // Load scholarships
        async function loadScholarships() {
            try {
                const response = await axios.get(`${API_BASE}/scholarships`, {
                    headers: { 'Authorization': `Bearer ${authToken}` }
                });
                
                const scholarships = response.data.data;
                const container = document.getElementById('scholarshipsList');
                
                if (scholarships.length === 0) {
                    container.innerHTML = '<p class="text-gray-500">No scholarships found.</p>';
                    return;
                }
                
                container.innerHTML = scholarships.map(scholarship => `
                    <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h4 class="text-lg font-semibold text-gray-900">${scholarship.title}</h4>
                                <p class="text-gray-600 mt-2">${scholarship.description}</p>
                                <div class="mt-4 grid grid-cols-2 gap-4 text-sm text-gray-500">
                                    <div>
                                        <span class="font-medium">Max Amount:</span> $${scholarship.max_amount}
                                    </div>
                                    <div>
                                        <span class="font-medium">Deadline:</span> ${new Date(scholarship.deadline).toLocaleDateString()}
                                    </div>
                                    <div>
                                        <span class="font-medium">Status:</span> 
                                        <span class="capitalize px-2 py-1 rounded text-xs ${
                                            scholarship.status === 'active' ? 'bg-green-100 text-green-800' :
                                            scholarship.status === 'inactive' ? 'bg-red-100 text-red-800' :
                                            'bg-gray-100 text-gray-800'
                                        }">${scholarship.status}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <button onclick="editScholarship(${scholarship.id})" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">Edit</button>
                                <button onclick="deleteScholarship(${scholarship.id})" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">Delete</button>
                            </div>
                        </div>
                    </div>
                `).join('');
            } catch (error) {
                console.error('Failed to load scholarships:', error);
            }
        }

        // Load applications
        async function loadApplications() {
            try {
                const response = await axios.get(`${API_BASE}/applications`, {
                    headers: { 'Authorization': `Bearer ${authToken}` }
                });
                
                const applications = response.data.data;
                const container = document.getElementById('applicationsList');
                
                if (applications.length === 0) {
                    container.innerHTML = '<p class="text-gray-500">No applications found.</p>';
                    return;
                }
                
                container.innerHTML = applications.map(app => `
                    <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900">${app.scholarship.title}</h4>
                                <p class="text-sm text-gray-600 mt-1">Applicant: ${app.student.name}</p>
                                <p class="text-sm text-gray-600">Amount: $${app.requested_amount}</p>
                                <p class="text-sm text-gray-600 mt-2">${app.motivation}</p>
                                <div class="mt-3">
                                    <span class="text-sm font-medium">Status:</span> 
                                    <span class="capitalize px-2 py-1 rounded text-xs ${
                                        app.status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                        app.status === 'approved' ? 'bg-green-100 text-green-800' :
                                        'bg-red-100 text-red-800'
                                    }">${app.status}</span>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                ${app.status === 'pending' ? `
                                    <button onclick="updateApplicationStatus(${app.id}, 'approved')" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">Approve</button>
                                    <button onclick="updateApplicationStatus(${app.id}, 'rejected')" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">Reject</button>
                                ` : ''}
                                <button onclick="viewApplication(${app.id})" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">View</button>
                            </div>
                        </div>
                    </div>
                `).join('');
            } catch (error) {
                console.error('Failed to load applications:', error);
            }
        }

        // Load users
        async function loadUsers() {
            try {
                const response = await axios.get(`${API_BASE}/users`, {
                    headers: { 'Authorization': `Bearer ${authToken}` }
                });
                
                const users = response.data.data;
                const container = document.getElementById('usersList');
                
                if (users.length === 0) {
                    container.innerHTML = '<p class="text-gray-500">No users found.</p>';
                    return;
                }
                
                container.innerHTML = users.map(user => `
                    <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-center">
                            <div>
                                <h4 class="font-semibold text-gray-900">${user.name}</h4>
                                <p class="text-sm text-gray-600">${user.email}</p>
                                <div class="mt-2 flex space-x-2">
                                    <span class="capitalize px-2 py-1 rounded text-xs ${
                                        user.role === 'admin' ? 'bg-purple-100 text-purple-800' :
                                        user.role === 'reviewer' ? 'bg-blue-100 text-blue-800' :
                                        'bg-green-100 text-green-800'
                                    }">${user.role}</span>
                                    <span class="capitalize px-2 py-1 rounded text-xs ${
                                        user.status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'
                                    }">${user.status}</span>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <button onclick="editUser(${user.id})" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">Edit</button>
                                ${user.id !== currentUser.id ? `
                                    <button onclick="deleteUser(${user.id})" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">Delete</button>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                `).join('');
            } catch (error) {
                console.error('Failed to load users:', error);
            }
        }

        // Load scholarship options for filter
        async function loadScholarshipOptions() {
            try {
                const response = await axios.get(`${API_BASE}/scholarships`, {
                    headers: { 'Authorization': `Bearer ${authToken}` }
                });
                
                const select = document.getElementById('scholarshipFilter');
                select.innerHTML = '<option value="">All Scholarships</option>';
                
                response.data.data.forEach(scholarship => {
                    select.innerHTML += `<option value="${scholarship.id}">${scholarship.title}</option>`;
                });
            } catch (error) {
                console.error('Failed to load scholarship options:', error);
            }
        }

        // Filter applications
        document.getElementById('statusFilter').addEventListener('change', loadApplications);
        document.getElementById('scholarshipFilter').addEventListener('change', loadApplications);

        // Modal functionality
        document.getElementById('addScholarshipBtn').addEventListener('click', () => {
            document.getElementById('scholarshipModal').classList.remove('hidden');
        });

        document.getElementById('cancelScholarship').addEventListener('click', () => {
            document.getElementById('scholarshipModal').classList.add('hidden');
        });

        document.getElementById('addUserBtn').addEventListener('click', () => {
            document.getElementById('userModal').classList.remove('hidden');
        });

        document.getElementById('cancelUser').addEventListener('click', () => {
            document.getElementById('userModal').classList.add('hidden');
        });

        // Form submissions
        document.getElementById('scholarshipForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            try {
                await axios.post(`${API_BASE}/scholarships`, {
                    title: formData.get('title'),
                    description: formData.get('description'),
                    max_amount: parseFloat(formData.get('max_amount')),
                    deadline: formData.get('deadline'),
                    status: formData.get('status')
                }, {
                    headers: { 'Authorization': `Bearer ${authToken}` }
                });
                
                alert('Scholarship created successfully!');
                document.getElementById('scholarshipModal').classList.add('hidden');
                e.target.reset();
                loadScholarships();
                loadStats();
            } catch (error) {
                alert('Failed to create scholarship: ' + (error.response?.data?.message || error.message));
            }
        });

        document.getElementById('userForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            try {
                await axios.post(`${API_BASE}/users`, {
                    name: formData.get('name'),
                    email: formData.get('email'),
                    password: formData.get('password'),
                    password_confirmation: formData.get('password_confirmation'),
                    role: formData.get('role')
                }, {
                    headers: { 'Authorization': `Bearer ${authToken}` }
                });
                
                alert('User created successfully!');
                document.getElementById('userModal').classList.add('hidden');
                e.target.reset();
                loadUsers();
                loadStats();
            } catch (error) {
                alert('Failed to create user: ' + (error.response?.data?.message || error.message));
            }
        });

        // Application status update
        async function updateApplicationStatus(applicationId, status) {
            try {
                await axios.put(`${API_BASE}/applications/${applicationId}`, {
                    status: status,
                    notes: `Status updated to ${status}`
                }, {
                    headers: { 'Authorization': `Bearer ${authToken}` }
                });
                
                alert(`Application ${status} successfully!`);
                loadApplications();
                loadStats();
            } catch (error) {
                alert('Failed to update application: ' + (error.response?.data?.message || error.message));
            }
        }

        // Logout
        document.getElementById('logoutBtn').addEventListener('click', () => {
            if (authToken) {
                axios.post(`${API_BASE}/logout`, {}, {
                    headers: { 'Authorization': `Bearer ${authToken}` }
                }).catch(() => {}); // Ignore errors on logout
            }
            
            authToken = null;
            currentUser = null;
            localStorage.removeItem('authToken');
            window.location.href = '/';
        });

        // Initialize
        initializeDashboard();
    </script>
</body>
</html> 