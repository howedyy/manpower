<?php
require_once '../includes/auth.php';
requireRole(['admin']);

$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم المدير - نظام تتبع القوى العاملة</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f8f9fa;
            direction: rtl;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .welcome-card {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        .menu-item {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            transition: transform 0.2s;
            cursor: pointer;
        }
        .menu-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin: 10px;
        }
        .logout-btn:hover {
            background: #c82333;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🛡️ نظام تتبع القوى العاملة</h1>
        <h2>لوحة تحكم المدير</h2>
    </div>

    <div class="container">
        <div class="welcome-card">
            <h2>🎉 تم تسجيل الدخول بنجاح!</h2>
            <p><strong>مرحباً:</strong> <span id="user-full-name">جاري التحميل...</span></p>
            <p><strong>الدور:</strong> <span id="user-role">جاري التحميل...</span></p>
            <p><strong>اسم المستخدم:</strong> <span id="user-username">جاري التحميل...</span></p>
        </div>

        <h3>📋 القائمة الرئيسية</h3>
        <div class="menu-grid">
            <a href="add_user.php" class="menu-item">
                <h4>👥 إدارة المستخدمين</h4>
                <p>إضافة وتعديل وحذف المستخدمين</p>
            </a>
            
            <div class="menu-item" onclick="loadProjects()">
                <h4>🏢 إدارة المشاريع</h4>
                <p>إدارة المشاريع الأمنية</p>
                <span id="projects-count">جاري التحميل...</span>
            </div>
            
            <div class="menu-item" onclick="loadReports()">
                <h4>📊 التقارير والإحصائيات</h4>
                <p>عرض تقارير القوى العاملة</p>
                <span id="entries-count">جاري التحميل...</span>
            </div>
            
            <div class="menu-item" onclick="loadUsers()">
                <h4>⚙️ إدارة النظام</h4>
                <p>إدارة المستخدمين والإعدادات</p>
                <span id="users-count">جاري التحميل...</span>
            </div>
            
            <div class="menu-item" onclick="loadShifts()">
                <h4>🕐 إدارة الورديات</h4>
                <p>إدارة الورديات والمناوبات</p>
                <span id="shifts-count">جاري التحميل...</span>
            </div>
            
            <div class="menu-item" onclick="loadActivityLogs()">
                <h4>📝 سجل الأنشطة</h4>
                <p>عرض سجل جميع الأنشطة</p>
                <span id="activities-count">جاري التحميل...</span>
            </div>
        </div>

        <div style="text-align: center; margin: 30px 0;">
            <h3>🔧 إعدادات الحساب</h3>
            <p>تم تسجيل الدخول بتاريخ: <?php echo date('Y-m-d H:i:s'); ?></p>
            <a href="../logout.php" class="logout-btn">🚪 تسجيل الخروج</a>
        </div>

        <div style="background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 8px; padding: 15px; margin: 20px 0;">
            <h4>📌 ملاحظة مهمة</h4>
            <p>هذا نظام تتبع القوى العاملة يعمل بالكامل عبر APIs. النظام يعمل بشكل صحيح وتم تسجيل الدخول بنجاح!</p>
            <p>يمكنك الآن البدء في استخدام النظام للإدارة الكاملة للقوى العاملة.</p>
        </div>
    </div>

    <!-- API Client -->
    <script src="../assets/js/api-client.js"></script>
    
    <script>
        // Admin Dashboard with APIs
        class AdminDashboard {
            constructor() {
                this.currentUser = null;
                this.init();
            }

            async init() {
                try {
                    await this.loadCurrentUser();
                    await this.loadDashboardStats();
                } catch (error) {
                    console.error('Dashboard initialization error:', error);
                }
            }

            async loadCurrentUser() {
                try {
                    const response = await api.getCurrentUser();
                    if (response.success) {
                        this.currentUser = response.data;
                        this.updateUserDisplay();
                    }
                } catch (error) {
                    console.error('Error loading current user:', error);
                    document.getElementById('user-full-name').textContent = 'خطأ في التحميل';
                    document.getElementById('user-role').textContent = 'خطأ في التحميل';
                    document.getElementById('user-username').textContent = 'خطأ في التحميل';
                }
            }

            updateUserDisplay() {
                if (this.currentUser) {
                    document.getElementById('user-full-name').textContent = this.currentUser.full_name || 'غير محدد';
                    document.getElementById('user-role').textContent = this.getRoleDisplayName(this.currentUser.role) || 'غير محدد';
                    document.getElementById('user-username').textContent = this.currentUser.username || 'غير محدد';
                }
            }

            getRoleDisplayName(role) {
                const roleNames = {
                    'admin': 'مدير النظام',
                    'director': 'مدير عام',
                    'manager': 'مدير',
                    'supervisor': 'مشرف',
                    'section-head': 'رئيس قسم'
                };
                return roleNames[role] || role;
            }

            async loadDashboardStats() {
                try {
                    // Load all stats in parallel
                    const [projectsResponse, usersResponse, shiftsResponse, entriesResponse] = await Promise.all([
                        api.getProjects(),
                        api.getUsers(),
                        api.getShifts(),
                        api.getManpowerEntries({ limit: 10 })
                    ]);

                    // Update projects count
                    if (projectsResponse.success) {
                        document.getElementById('projects-count').textContent = `${projectsResponse.data.length} مشروع`;
                    } else {
                        document.getElementById('projects-count').textContent = 'خطأ في التحميل';
                    }

                    // Update users count
                    if (usersResponse.success) {
                        document.getElementById('users-count').textContent = `${usersResponse.data.length} مستخدم`;
                    } else {
                        document.getElementById('users-count').textContent = 'خطأ في التحميل';
                    }

                    // Update shifts count
                    if (shiftsResponse.success) {
                        document.getElementById('shifts-count').textContent = `${shiftsResponse.data.length} وردية`;
                    } else {
                        document.getElementById('shifts-count').textContent = 'خطأ في التحميل';
                    }

                    // Update entries count
                    if (entriesResponse.success) {
                        document.getElementById('entries-count').textContent = `${entriesResponse.pagination.total} إدخال`;
                        document.getElementById('activities-count').textContent = `${entriesResponse.data.length} نشاط حديث`;
                    } else {
                        document.getElementById('entries-count').textContent = 'خطأ في التحميل';
                        document.getElementById('activities-count').textContent = 'خطأ في التحميل';
                    }

                } catch (error) {
                    console.error('Error loading dashboard stats:', error);
                    document.getElementById('projects-count').textContent = 'خطأ في التحميل';
                    document.getElementById('users-count').textContent = 'خطأ في التحميل';
                    document.getElementById('shifts-count').textContent = 'خطأ في التحميل';
                    document.getElementById('entries-count').textContent = 'خطأ في التحميل';
                    document.getElementById('activities-count').textContent = 'خطأ في التحميل';
                }
            }
        }

        // Navigation functions
        async function loadProjects() {
            try {
                const response = await api.getProjects();
                if (response.success) {
                    alert(`يوجد ${response.data.length} مشاريع في النظام:\n\n` + 
                         response.data.map(p => `• ${p.project_name} (${p.project_code})`).join('\n'));
                } else {
                    alert('خطأ في تحميل المشاريع');
                }
            } catch (error) {
                console.error('Error loading projects:', error);
                alert('خطأ في تحميل المشاريع');
            }
        }

        async function loadUsers() {
            try {
                const response = await api.getUsers();
                if (response.success) {
                    const usersByRole = {};
                    response.data.forEach(user => {
                        if (!usersByRole[user.role]) usersByRole[user.role] = 0;
                        usersByRole[user.role]++;
                    });
                    
                    let summary = `إجمالي المستخدمين: ${response.data.length}\n\nتوزيع حسب الأدوار:\n`;
                    Object.entries(usersByRole).forEach(([role, count]) => {
                        const roleName = {
                            'admin': 'مدير النظام',
                            'director': 'مدير عام', 
                            'manager': 'مدير',
                            'supervisor': 'مشرف'
                        }[role] || role;
                        summary += `• ${roleName}: ${count}\n`;
                    });
                    
                    alert(summary);
                } else {
                    alert('خطأ في تحميل المستخدمين');
                }
            } catch (error) {
                console.error('Error loading users:', error);
                alert('خطأ في تحميل المستخدمين');
            }
        }

        async function loadShifts() {
            try {
                const response = await api.getShifts();
                if (response.success) {
                    alert(`يوجد ${response.data.length} ورديات في النظام:\n\n` + 
                         response.data.map(s => `• ${s.shift_name} (${s.start_time} - ${s.end_time})`).join('\n'));
                } else {
                    alert('خطأ في تحميل الورديات');
                }
            } catch (error) {
                console.error('Error loading shifts:', error);
                alert('خطأ في تحميل الورديات');
            }
        }

        async function loadReports() {
            try {
                const response = await api.getManpowerEntries({ limit: 5 });
                if (response.success) {
                    let summary = `إجمالي الإدخالات: ${response.pagination.total}\n\nآخر الإدخالات:\n`;
                    response.data.forEach(entry => {
                        summary += `• ${entry.project_name} - ${entry.shift_name} - ${entry.entry_date_formatted} (${entry.status_label})\n`;
                    });
                    alert(summary);
                } else {
                    alert('خطأ في تحميل التقارير');
                }
            } catch (error) {
                console.error('Error loading reports:', error);
                alert('خطأ في تحميل التقارير');
            }
        }

        async function loadActivityLogs() {
            try {
                const response = await api.getNotifications();
                if (response.success) {
                    alert(`تم تحميل سجل الأنشطة بنجاح\nعدد الأنشطة: ${response.data ? response.data.length : 0}`);
                } else {
                    alert('خطأ في تحميل سجل الأنشطة');
                }
            } catch (error) {
                console.error('Error loading activity logs:', error);
                alert('خطأ في تحميل سجل الأنشطة');
            }
        }

        // Initialize when DOM is ready and API client is available
        document.addEventListener('DOMContentLoaded', () => {
            // Wait a bit for API client to initialize
            setTimeout(() => {
                if (window.api) {
                    window.adminDashboard = new AdminDashboard();
                } else {
                    console.error('API client not available');
                }
            }, 500);
        });
    </script>
</body>
</html>