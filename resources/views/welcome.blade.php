<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scholarship Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-blue-600 text-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <h1 class="text-xl font-bold">Scholarship Management System</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button id="loginBtn" class="bg-blue-700 hover:bg-blue-800 px-4 py-2 rounded">Login</button>
                        <button id="registerBtn" class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded">Register</button>
                        <button id="logoutBtn" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded hidden">Logout</button>
                        <button id="adminBtn" class="bg-purple-600 hover:bg-purple-700 px-4 py-2 rounded hidden">Admin Dashboard</button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            <!-- Welcome Message -->
            <div class="bg-white shadow rounded-lg p-6 mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Welcome to the Scholarship Management System</h2>
                <p class="text-gray-600">Discover and apply for scholarships that match your academic goals and financial needs. Our platform connects students with opportunities to fund their education.</p>
            </div>

            <!-- Login/Register Forms -->
            <div id="authForms" class="hidden mb-8">
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Login Form -->
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Login</h3>
                            <form id="loginForm">
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700">Email</label>
                                    <input type="email" name="email" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700">Password</label>
                                    <input type="password" name="password" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                                </div>
                                <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700">Login</button>
                            </form>
                        </div>

                        <!-- Register Form -->
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Register</h3>
                            <form id="registerForm">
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
                                <button type="submit" class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700">Register</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Scholarships Section -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Available Scholarships</h3>
                        <div class="flex space-x-2">
                            <select id="statusFilter" class="border border-gray-300 rounded px-3 py-2 text-sm">
                                <option value="">All Statuses</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            <input type="text" id="searchInput" placeholder="Search scholarships..." class="border border-gray-300 rounded px-3 py-2 text-sm">
                        </div>
                    </div>
                    <div id="scholarshipsList" class="space-y-4">
                        <!-- Scholarships will be loaded here -->
                    </div>
                    <div id="pagination" class="mt-6 flex justify-center">
                        <!-- Pagination will be loaded here -->
                    </div>
                </div>
            </div>

            <!-- Applications Section (for logged in users) -->
            <div id="applicationsSection" class="hidden mt-8">
                <div class="bg-white shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">My Applications</h3>
                        <div id="applicationsList" class="space-y-4">
                            <!-- Applications will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Profile Section -->
            <div id="profileSection" class="hidden mt-8">
                <div class="bg-white shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">My Profile</h3>
                        <form id="profileForm" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Name</label>
                                    <input type="text" name="name" id="profileName" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Email</label>
                                    <input type="email" name="email" id="profileEmail" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">New Password</label>
                                    <input type="password" name="password" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Confirm New Password</label>
                                    <input type="password" name="password_confirmation" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                                </div>
                            </div>
                            <div class="flex justify-end">
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update Profile</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        let authToken = localStorage.getItem('authToken');
        let currentUser = null;
        let currentPage = 1;

        // API base URL
        const API_BASE = '/api';

        // Show/hide auth forms
        document.getElementById('loginBtn').addEventListener('click', () => {
            document.getElementById('authForms').classList.toggle('hidden');
        });

        document.getElementById('registerBtn').addEventListener('click', () => {
            document.getElementById('authForms').classList.toggle('hidden');
        });

        // Login form submission
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            try {
                const response = await axios.post(`${API_BASE}/login`, {
                    email: formData.get('email'),
                    password: formData.get('password')
                });

                authToken = response.data.token;
                currentUser = response.data.user;
                localStorage.setItem('authToken', authToken);
                
                updateUI();
                loadScholarships();
                if (currentUser.role === 'student') {
                    loadApplications();
                }
                loadProfile();
                
                document.getElementById('authForms').classList.add('hidden');
                e.target.reset();
            } catch (error) {
                alert('Login failed: ' + (error.response?.data?.message || error.message));
            }
        });

        // Register form submission
        document.getElementById('registerForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            try {
                const response = await axios.post(`${API_BASE}/register`, {
                    name: formData.get('name'),
                    email: formData.get('email'),
                    password: formData.get('password'),
                    password_confirmation: formData.get('password_confirmation')
                });

                authToken = response.data.token;
                currentUser = response.data.user;
                localStorage.setItem('authToken', authToken);
                
                updateUI();
                loadScholarships();
                loadApplications();
                loadProfile();
                
                document.getElementById('authForms').classList.add('hidden');
                e.target.reset();
            } catch (error) {
                alert('Registration failed: ' + (error.response?.data?.message || error.message));
            }
        });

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
            updateUI();
            loadScholarships();
        });

        // Admin dashboard access
        document.getElementById('adminBtn').addEventListener('click', () => {
            window.location.href = '/admin';
        });

        // Profile form submission
        document.getElementById('profileForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            try {
                await axios.put(`${API_BASE}/profile`, {
                    name: formData.get('name'),
                    email: formData.get('email'),
                    password: formData.get('password'),
                    password_confirmation: formData.get('password_confirmation')
                }, {
                    headers: { 'Authorization': `Bearer ${authToken}` }
                });
                
                alert('Profile updated successfully!');
                e.target.reset();
                loadProfile();
            } catch (error) {
                alert('Failed to update profile: ' + (error.response?.data?.message || error.message));
            }
        });

        // Update UI based on authentication state
        function updateUI() {
            if (authToken && currentUser) {
                document.getElementById('loginBtn').classList.add('hidden');
                document.getElementById('registerBtn').classList.add('hidden');
                document.getElementById('logoutBtn').classList.remove('hidden');
                
                if (currentUser.role === 'admin') {
                    document.getElementById('adminBtn').classList.remove('hidden');
                }
                
                if (currentUser.role === 'student') {
                    document.getElementById('applicationsSection').classList.remove('hidden');
                }
                
                document.getElementById('profileSection').classList.remove('hidden');
            } else {
                document.getElementById('loginBtn').classList.remove('hidden');
                document.getElementById('registerBtn').classList.remove('hidden');
                document.getElementById('logoutBtn').classList.add('hidden');
                document.getElementById('adminBtn').classList.add('hidden');
                document.getElementById('applicationsSection').classList.add('hidden');
                document.getElementById('profileSection').classList.add('hidden');
            }
        }

        // Load profile data
        async function loadProfile() {
            if (!authToken) return;
            
            try {
                const response = await axios.get(`${API_BASE}/profile`, {
                    headers: { 'Authorization': `Bearer ${authToken}` }
                });
                
                const user = response.data.data;
                document.getElementById('profileName').value = user.name;
                document.getElementById('profileEmail').value = user.email;
            } catch (error) {
                console.error('Failed to load profile:', error);
            }
        }

        // Load scholarships with filtering and pagination
        async function loadScholarships(page = 1) {
            try {
                const statusFilter = document.getElementById('statusFilter').value;
                const searchQuery = document.getElementById('searchInput').value;
                
                let url = `${API_BASE}/scholarships?page=${page}`;
                if (statusFilter) url += `&status=${statusFilter}`;
                
                const response = await axios.get(url);
                const scholarships = response.data.data;
                const meta = response.data.meta;
                
                const container = document.getElementById('scholarshipsList');
                container.innerHTML = scholarships.map(scholarship => `
                    <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                        <h4 class="text-lg font-semibold text-gray-900">${scholarship.title}</h4>
                        <p class="text-gray-600 mt-2">${scholarship.description}</p>
                        <div class="mt-4 flex justify-between items-center">
                            <div class="text-sm text-gray-500">
                                <span class="font-medium">Max Amount:</span> $${scholarship.max_amount}<br>
                                <span class="font-medium">Deadline:</span> ${new Date(scholarship.deadline).toLocaleDateString()}<br>
                                <span class="font-medium">Status:</span> 
                                <span class="capitalize px-2 py-1 rounded text-xs ${
                                    scholarship.status === 'active' ? 'bg-green-100 text-green-800' :
                                    scholarship.status === 'inactive' ? 'bg-red-100 text-red-800' :
                                    'bg-gray-100 text-gray-800'
                                }">${scholarship.status}</span>
                            </div>
                            ${authToken && currentUser?.role === 'student' ? `
                                <button onclick="applyForScholarship(${scholarship.id})" 
                                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                    Apply Now
                                </button>
                            ` : ''}
                        </div>
                    </div>
                `).join('');
                
                // Update pagination
                updatePagination(meta);
            } catch (error) {
                console.error('Failed to load scholarships:', error);
            }
        }

        // Update pagination controls
        function updatePagination(meta) {
            const container = document.getElementById('pagination');
            if (meta.last_page <= 1) {
                container.innerHTML = '';
                return;
            }
            
            let paginationHTML = '<div class="flex space-x-2">';
            
            // Previous button
            if (meta.current_page > 1) {
                paginationHTML += `<button onclick="loadScholarships(${meta.current_page - 1})" class="px-3 py-2 border rounded hover:bg-gray-50">Previous</button>`;
            }
            
            // Page numbers
            for (let i = 1; i <= meta.last_page; i++) {
                if (i === meta.current_page) {
                    paginationHTML += `<span class="px-3 py-2 bg-blue-600 text-white rounded">${i}</span>`;
                } else {
                    paginationHTML += `<button onclick="loadScholarships(${i})" class="px-3 py-2 border rounded hover:bg-gray-50">${i}</button>`;
                }
            }
            
            // Next button
            if (meta.current_page < meta.last_page) {
                paginationHTML += `<button onclick="loadScholarships(${meta.current_page + 1})" class="px-3 py-2 border rounded hover:bg-gray-50">Next</button>`;
            }
            
            paginationHTML += '</div>';
            container.innerHTML = paginationHTML;
        }

        // Load applications (for students)
        async function loadApplications() {
            if (!authToken || currentUser?.role !== 'student') return;
            
            try {
                const response = await axios.get(`${API_BASE}/applications`, {
                    headers: { 'Authorization': `Bearer ${authToken}` }
                });
                
                const applications = response.data.data;
                const container = document.getElementById('applicationsList');
                
                if (applications.length === 0) {
                    container.innerHTML = '<p class="text-gray-500">No applications yet.</p>';
                    return;
                }
                
                container.innerHTML = applications.map(app => `
                    <div class="border rounded-lg p-4">
                        <h4 class="font-semibold">${app.scholarship.title}</h4>
                        <p class="text-sm text-gray-600 mt-1">Amount: $${app.requested_amount}</p>
                        <p class="text-sm text-gray-600">Status: 
                            <span class="capitalize px-2 py-1 rounded text-xs ${
                                app.status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                app.status === 'approved' ? 'bg-green-100 text-green-800' :
                                'bg-red-100 text-red-800'
                            }">${app.status}</span>
                        </p>
                        <p class="text-sm text-gray-600 mt-2">${app.motivation}</p>
                    </div>
                `).join('');
            } catch (error) {
                console.error('Failed to load applications:', error);
            }
        }

        // Apply for scholarship
        async function applyForScholarship(scholarshipId) {
            if (!authToken) return;
            
            const motivation = prompt('Please provide your motivation for applying (minimum 100 characters):');
            if (!motivation || motivation.length < 100) {
                alert('Motivation must be at least 100 characters long.');
                return;
            }
            
            const amount = prompt('Please enter the amount you are requesting:');
            if (!amount || isNaN(amount) || parseFloat(amount) <= 0) {
                alert('Please enter a valid amount.');
                return;
            }
            
            try {
                await axios.post(`${API_BASE}/applications`, {
                    scholarship_id: scholarshipId,
                    motivation: motivation,
                    requested_amount: parseFloat(amount)
                }, {
                    headers: { 'Authorization': `Bearer ${authToken}` }
                });
                
                alert('Application submitted successfully!');
                loadApplications();
            } catch (error) {
                alert('Failed to submit application: ' + (error.response?.data?.message || error.message));
            }
        }

        // Filter and search functionality
        document.getElementById('statusFilter').addEventListener('change', () => {
            currentPage = 1;
            loadScholarships();
        });

        document.getElementById('searchInput').addEventListener('input', (e) => {
            // Implement search functionality here
            // For now, just reload with current filters
            currentPage = 1;
            loadScholarships();
        });

        // Initialize
        updateUI();
        loadScholarships();
    </script>
</body>
</html>
