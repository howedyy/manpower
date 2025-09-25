/**
 * API Client for Manpower Tracking System
 * Centralized API handling with modern fetch API
 */

class ManpowerAPI {
    constructor() {
        this.baseURL = '/manpower/backend/';
        this.csrfToken = null;
        this.init();
    }

    /**
     * Initialize API client
     */
    async init() {
        await this.loadCSRFToken();
        this.setupInterceptors();
    }

    /**
     * Load CSRF token
     */
    async loadCSRFToken() {
        try {
            const response = await fetch(this.baseURL + 'get_current_user.php');
            if (response.ok) {
                const data = await response.json();
                // CSRF token should be available in session
                this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                              document.querySelector('input[name="csrf_token"]')?.value;
            }
        } catch (error) {
            // Silently handle CSRF token loading errors
        }
    }

    /**
     * Setup fetch interceptors
     */
    setupInterceptors() {
        // Global error handler
        window.addEventListener('unhandledrejection', (event) => {
            if (event.reason?.name === 'APIError') {
                this.handleAPIError(event.reason);
                event.preventDefault();
            }
        });
    }

    /**
     * Make API request
     */
    async request(endpoint, options = {}) {
        const url = this.baseURL + endpoint;
        
        // Create AbortController for timeout
        const controller = new AbortController();
        const timeoutId = setTimeout(() => {
            controller.abort();
        }, 20000); // 10 second timeout
        
        const config = {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                ...options.headers
            },
            credentials: 'same-origin',
            signal: controller.signal,
            ...options
        };

        // Handle different body types
        if (config.method && config.method !== 'GET') {
            if (config.body instanceof FormData) {
                // FormData already - just add CSRF token
                config.body.append('csrf_token', this.csrfToken);
                // Don't set Content-Type for FormData, let browser handle it
            } else if (typeof config.body === 'string') {
                try {
                    // Convert JSON to FormData for PHP compatibility
                    const data = JSON.parse(config.body);
                    const formData = new FormData();
                    
                    // Add CSRF token
                    formData.append('csrf_token', this.csrfToken);
                    
                    // Convert JSON data to FormData
                    Object.keys(data).forEach(key => {
                        if (Array.isArray(data[key])) {
                            // Handle arrays
                            data[key].forEach((item, index) => {
                                if (typeof item === 'object') {
                                    // Handle array of objects
                                    Object.keys(item).forEach(subKey => {
                                        formData.append(`${key}[${index}][${subKey}]`, item[subKey]);
                                    });
                                } else {
                                    formData.append(`${key}[]`, item);
                                }
                            });
                        } else if (typeof data[key] === 'object' && data[key] !== null) {
                            // Handle nested objects
                            Object.keys(data[key]).forEach(subKey => {
                                formData.append(`${key}[${subKey}]`, data[key][subKey]);
                            });
                        } else {
                            formData.append(key, data[key]);
                        }
                    });
                    
                    config.body = formData;
                } catch (e) {
                    // If not valid JSON, treat as plain text
                    const formData = new FormData();
                    formData.append('csrf_token', this.csrfToken);
                    formData.append('data', config.body);
                    config.body = formData;
                }
            } else if (config.body && typeof config.body === 'object') {
                // Convert object directly to FormData
                const formData = new FormData();
                formData.append('csrf_token', this.csrfToken);
                
                Object.keys(config.body).forEach(key => {
                    if (Array.isArray(config.body[key])) {
                        config.body[key].forEach((item, index) => {
                            if (typeof item === 'object') {
                                Object.keys(item).forEach(subKey => {
                                    formData.append(`${key}[${index}][${subKey}]`, item[subKey]);
                                });
                            } else {
                                formData.append(`${key}[]`, item);
                            }
                        });
                    } else {
                        formData.append(key, config.body[key]);
                    }
                });
                
                config.body = formData;
            }
        } else {
            // GET requests - add Content-Type header
            config.headers['Content-Type'] = 'application/json';
        }

        try {
            const response = await fetch(url, config);
            const data = await response.json();

            if (!response.ok) {
                throw new APIError(data.message || 'Request failed', response.status, data);
            }

            clearTimeout(timeoutId);
            return data;
        } catch (error) {
            clearTimeout(timeoutId);
            
            // Force reset any loading states on error
            setTimeout(() => {
                const submitButtons = document.querySelectorAll('button[type="submit"]');
                submitButtons.forEach(btn => {
                    if (btn.disabled && btn.innerHTML.includes('جاري')) {
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fa fa-save"></i> حفظ البيانات';
                    }
                });
            }, 100);
            
            if (error instanceof APIError) {
                throw error;
            }
            
            if (error.name === 'AbortError') {
                throw new APIError('Request timeout - please try again', 408, error);
            }
            
            throw new APIError('Network error: ' + error.message, 0, error);
        }
    }

    /**
     * GET request
     */
    async get(endpoint, params = {}) {
        const url = new URL(this.baseURL + endpoint, window.location.origin);
        Object.keys(params).forEach(key => {
            if (params[key] !== null && params[key] !== undefined) {
                url.searchParams.append(key, params[key]);
            }
        });

        return fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        }).then(response => response.json());
    }

    /**
     * POST request
     */
    async post(endpoint, data = {}) {
        return this.request(endpoint, {
            method: 'POST',
            body: JSON.stringify(data)
        });
    }

    /**
     * POST request with FormData
     */
    async postForm(endpoint, formData) {
        return this.request(endpoint, {
            method: 'POST',
            headers: {}, // Let browser set Content-Type for FormData
            body: formData
        });
    }

    /**
     * Handle API errors
     */
    handleAPIError(error) {
        let message = error.message;
        
        switch (error.status) {
            case 401:
                message = 'انتهت صلاحية الجلسة. يرجى تسجيل الدخول مرة أخرى.';
                // Redirect to login after delay
                setTimeout(() => {
                    window.location.href = '../login.php';
                }, 2000);
                break;
            case 403:
                message = 'غير مصرح لك بهذا الإجراء.';
                break;
            case 404:
                message = 'الصفحة المطلوبة غير موجودة.';
                break;
            case 500:
                message = 'خطأ في الخادم. يرجى المحاولة لاحقاً.';
                break;
        }

        this.showAlert(message, 'danger');
        console.error('API Error:', error);
    }

    /**
     * Show alert message
     */
    showAlert(message, type = 'info', duration = 5000) {
        // Use existing showAlert function if available, otherwise create our own
        if (window.showAlert) {
            window.showAlert(message, type, duration);
            return;
        }

        const alertClass = `alert-${type}`;
        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade in" style="position: fixed; top: 70px; right: 20px; z-index: 9999; min-width: 300px;">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                ${message}
            </div>
        `;
        
        document.body.insertAdjacentHTML('beforeend', alertHtml);
        
        // Auto-dismiss after duration
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, duration);
    }

    // =============================================================================
    // API METHODS
    // =============================================================================

    /**
     * Get current user
     */
    async getCurrentUser() {
        return this.get('get_current_user.php');
    }

    /**
     * Get all projects
     */
    async getProjects() {
        return this.get('get_projects.php');
    }

    /**
     * Get all shifts
     */
    async getShifts() {
        return this.get('get_shifts.php');
    }

    /**
     * Get users by role
     */
    async getUsers(role = null, projectId = null) {
        const params = {};
        if (role) params.role = role;
        if (projectId) params.project_id = projectId;
        return this.get('get_users.php', params);
    }

    /**
     * Get security points for project
     */
    async getSecurityPoints(projectId) {
        return this.get('get_security_points.php', { project_id: projectId });
    }

    /**
     * Get project requirements for specific project and shift
     */
    async getProjectRequirements(projectId, shiftId) {
        return this.get('get_project_requirements.php', { 
            project_id: projectId, 
            shift_id: shiftId 
        });
    }

    /**
     * Get manpower entries
     */
    async getManpowerEntries(filters = {}) {
        return this.get('get_manpower_entries.php', filters);
    }

    /**
     * Get recent entries (simplified for recent entries display)
     */
    async getRecentEntries(limit = 5) {
        return this.get('get_recent_entries.php', { limit: limit });
    }

    /**
     * Get dashboard data
     */
    async getDashboardData(date = null) {
        const params = {};
        if (date) params.date = date;
        return this.get('get_dashboard_data.php', params);
    }

    /**
     * Create new user
     */
    async createUser(userData) {
        const formData = new FormData();
        Object.keys(userData).forEach(key => {
            if (userData[key] !== null && userData[key] !== undefined) {
                formData.append(key, userData[key]);
            }
        });
        formData.append('csrf_token', this.csrfToken);
        
        return this.postForm('create_user.php', formData);
    }

    /**
     * Submit manpower entry
     */
    async submitManpowerEntry(entryData) {
        const formData = new FormData();
        Object.keys(entryData).forEach(key => {
            if (Array.isArray(entryData[key])) {
                entryData[key].forEach((item, index) => {
                    if (typeof item === 'object') {
                        Object.keys(item).forEach(subKey => {
                            formData.append(`${key}[${index}][${subKey}]`, item[subKey]);
                        });
                    } else {
                        formData.append(`${key}[]`, item);
                    }
                });
            } else {
                formData.append(key, entryData[key]);
            }
        });
        formData.append('csrf_token', this.csrfToken);
        
        return this.postForm('submit_manpower.php', formData);
    }

    /**
     * Update entry status
     */
    async updateEntryStatus(entryId, status, comments = '') {
        const formData = new FormData();
        formData.append('entry_id', entryId);
        formData.append('status', status);
        formData.append('comments', comments);
        formData.append('csrf_token', this.csrfToken);
        
        return this.postForm('update_entry_status.php', formData);
    }

    /**
     * Toggle user status
     */
    async toggleUserStatus(userId) {
        const formData = new FormData();
        formData.append('user_id', userId);
        formData.append('csrf_token', this.csrfToken);
        
        return this.postForm('toggle_user_status.php', formData);
    }

    /**
     * Get entry details
     */
    async getEntryDetails(entryId) {
        return this.get('get_entry_details.php', { entry_id: entryId });
    }

    /**
     * Upload file
     */
    async uploadFile(file, entryId) {
        const formData = new FormData();
        formData.append('file', file);
        formData.append('entry_id', entryId);
        formData.append('csrf_token', this.csrfToken);
        
        return this.postForm('upload_file.php', formData);
    }

    /**
     * Get notifications
     */
    async getNotifications() {
        return this.get('get_notifications.php');
    }

    /**
     * Export users
     */
    async exportUsers() {
        // This will trigger a download
        window.open(this.baseURL + 'export_users.php', '_blank');
    }
}

/**
 * Custom API Error class
 */
class APIError extends Error {
    constructor(message, status, data) {
        super(message);
        this.name = 'APIError';
        this.status = status;
        this.data = data;
    }
}

// Initialize global API client
window.ManpowerAPI = ManpowerAPI;
window.api = new ManpowerAPI(); 