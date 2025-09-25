# نظام تتبع القوى العاملة (Manpower Tracking System)

## نظرة عامة على النظام

نظام تتبع القوى العاملة هو تطبيق ويب شامل مصمم لإدارة ومراقبة القوى العاملة في المشاريع المختلفة. يدعم النظام أربعة أدوار مستخدم رئيسية مع صلاحيات متدرجة ويوفر واجهات مخصصة لكل دور.

## بنية النظام والأدوار

### الأدوار الأربعة:

1. **المشرف (Supervisor)**
   - يدخل بيانات القوى العاملة اليومية لمشروع واحد محدد
   - يراجع ويحرر بياناته فقط
   - يتابع حالة الموافقة على بياناته

2. **المدير (Manager)**
   - يراجع ويعتمد بيانات عدة مشرفين
   - يدير عدة مشاريع
   - يصدر تقارير تفصيلية لمشاريعه

3. **المدير العام (Director)**
   - يعرض جميع البيانات المعتمدة
   - يصل للتقارير التنفيذية والتحليلات
   - يراقب الأداء العام للنظام

4. **المدير التقني (Admin)**
   - يدير المستخدمين (إضافة، تعديل، حذف)
   - يدير المشاريع والإعدادات
   - يصل لجميع وظائف النظام

## هيكل الملفات والمجلدات

```
manpower/
├── assets/                     # الموارد الثابتة
│   ├── css/                   # ملفات التنسيق
│   ├── js/                    # ملفات JavaScript
│   └── images/                # الصور والأيقونات
├── backend/                   # معالجة الطلبات والبيانات
│   ├── export_users.php      # تصدير بيانات المستخدمين
│   ├── get_dashboard_data.php # جلب بيانات لوحة التحكم
│   ├── submit_manpower.php    # إرسال بيانات القوى العاملة
│   ├── toggle_user_status.php # تغيير حالة المستخدم
│   └── update_entry_status.php # تحديث حالة الإدخال
├── config/                    # إعدادات النظام
│   ├── database.php          # اتصال قاعدة البيانات
│   └── database_schema.sql   # هيكل قاعدة البيانات
├── frontend/                  # واجهات المستخدم
│   ├── admin_dashboard.php    # لوحة تحكم المدير التقني
│   ├── director_dashboard.php # لوحة تحكم المدير العام
│   ├── manager_dashboard.php  # لوحة تحكم المدير
│   ├── supervisor_dashboard.php # لوحة تحكم المشرف
│   ├── add_user.php          # إضافة مستخدم جديد
│   └── admin_edit_user.php   # تعديل المستخدم
├── includes/                  # الوظائف المشتركة
│   ├── auth.php              # التحقق والتصريح
│   ├── functions.php         # الوظائف العامة
│   ├── admin_header.php      # رأس صفحة المدير التقني
│   ├── director_header.php   # رأس صفحة المدير العام
│   ├── manager_header.php    # رأس صفحة المدير
│   └── supervisor_header.php # رأس صفحة المشرف
├── index.php                  # الصفحة الرئيسية
├── login.php                  # صفحة تسجيل الدخول
├── logout.php                 # تسجيل الخروج
└── unauthorized.php           # صفحة عدم التصريح
```

## تدفق التحقق والتصريح (Authentication & Authorization)

### 1. تسجيل الدخول (`login.php`)

```php
// التحقق من بيانات المستخدم
$user = validateCredentials($username, $password);
if ($user) {
    // إنشاء جلسة المستخدم
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    
    // توجيه المستخدم حسب دوره
    redirectUserBasedOnRole($user['role']);
}
```

### 2. التحقق من الجلسة (`includes/auth.php`)

```php
function requireAuth() {
    if (!isLoggedIn()) {
        // توجيه للتسجيل مع تحديد المسار الصحيح
        $redirect_path = strpos($_SERVER['REQUEST_URI'], '/frontend/') !== false 
            ? '../login.php' 
            : 'login.php';
        header("Location: $redirect_path");
        exit();
    }
}

function requireRole($required_roles) {
    requireAuth();
    if (!hasRole($required_roles)) {
        // توجيه لصفحة عدم التصريح
        $redirect_path = strpos($_SERVER['REQUEST_URI'], '/frontend/') !== false 
            ? '../unauthorized.php' 
            : 'unauthorized.php';
        header("Location: $redirect_path");
        exit();
    }
}
```

### 3. التحكم في الوصول حسب الدور

كل صفحة محمية تتحقق من الصلاحيات:

```php
// مثال: في supervisor_dashboard.php
requireRole(['supervisor']);

// مثال: في admin_dashboard.php  
requireRole(['admin']);

// مثال: في manager_dashboard.php
requireRole(['manager', 'admin']);
```

## إدارة البيانات والقاعدة

### هيكل قاعدة البيانات الرئيسية:

#### جدول المستخدمين (users)
```sql
- id: معرف المستخدم
- username: اسم المستخدم (فريد)
- email: البريد الإلكتروني
- password: كلمة المرور المشفرة
- full_name: الاسم الكامل
- role: الدور (admin/director/manager/supervisor)
- assigned_project_id: المشروع المخصص (للمشرف والمدير)
- status: حالة المستخدم (active/inactive)
- created_at: تاريخ الإنشاء
- last_login: آخر تسجيل دخول
```

#### جدول المشاريع (projects)
```sql
- id: معرف المشروع
- name: اسم المشروع
- description: وصف المشروع
- manager_id: معرف المدير المسؤول
- status: حالة المشروع
- created_at: تاريخ الإنشاء
```

#### جدول إدخالات القوى العاملة (manpower_entries)
```sql
- id: معرف الإدخال
- project_id: معرف المشروع
- supervisor_id: معرف المشرف
- entry_date: تاريخ الإدخال
- total_workers: إجمالي العمال
- present_workers: العمال الحاضرين
- absent_workers: العمال الغائبين
- overtime_hours: ساعات العمل الإضافي
- status: حالة الإدخال (pending/approved/rejected)
- notes: ملاحظات
- approved_by: معرف المعتمد
- approved_at: تاريخ الاعتماد
- created_at: تاريخ الإنشاء
```

### تصفية البيانات حسب الدور

```php
function getManpowerEntries($project_id = null, $status = null) {
    requireRole(['supervisor', 'manager', 'director', 'admin']);
    
    $current_user = getCurrentUser();
    
    // المشرف يرى بياناته فقط
    if ($current_user['role'] === 'supervisor') {
        $query .= " WHERE me.supervisor_id = ?";
        $params[] = $current_user['id'];
    }
    // المدير يرى بيانات مشاريعه
    elseif ($current_user['role'] === 'manager') {
        $query .= " WHERE p.manager_id = ?";
        $params[] = $current_user['id'];
    }
    // المدير العام والمدير التقني يريان كل شيء
    
    return executeQuery($query, $params);
}
```

## الواجهات والتفاعل

### نظام الرؤوس (Headers)

كل دور له رأس صفحة مخصص يحتوي على:

1. **شريط التنقل الرئيسي**: قوائم متخصصة حسب الدور
2. **أزرار التحكم**: إشعارات، مساعدة، خروج
3. **قائمة المستخدم**: الملف الشخصي وخيارات إضافية
4. **تنسيق متجاوب**: يعمل على جميع الأجهزة

```php
// مثال: في manager_header.php
<ul class="nav navbar-nav">
    <li><a href="manager_dashboard.php">لوحة التحكم</a></li>
    <li class="dropdown">
        <a href="#" class="dropdown-toggle">الإدخالات</a>
        <ul class="dropdown-menu">
            <li><a href="manager_pending.php">المعلقة للمراجعة</a></li>
            <li><a href="manager_approved.php">المعتمدة</a></li>
        </ul>
    </li>
</ul>
```

### التحكم الديناميكي في النماذج

مثال: نموذج إضافة المستخدم مع إظهار/إخفاء حقل المشروع:

```javascript
$('#role').on('change', function() {
    var selectedRole = $(this).val();
    var projectGroup = $('#project-group');
    var projectSelect = $('#assigned_project_id');

    if (selectedRole === 'supervisor' || selectedRole === 'manager') {
        // إظهار حقل المشروع وجعله مطلوباً
        projectGroup.show();
        projectSelect.prop('required', true);
    } else {
        // إخفاء حقل المشروع وإلغاء الإلزامية
        projectGroup.hide();
        projectSelect.prop('required', false);
    }
});
```

### معالجة AJAX

```javascript
// مثال: إرسال بيانات القوى العاملة
function submitManpowerData(formData) {
    $.ajax({
        url: '../backend/submit_manpower.php',
        method: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showSuccessMessage('تم حفظ البيانات بنجاح');
                refreshDashboard();
            } else {
                showErrorMessage(response.message);
            }
        },
        error: function() {
            showErrorMessage('حدث خطأ في الاتصال');
        }
    });
}
```

## الأمان والحماية

### 1. تشفير كلمات المرور
```php
// عند إنشاء المستخدم
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// عند التحقق من تسجيل الدخول
if (password_verify($entered_password, $stored_hash)) {
    // كلمة المرور صحيحة
}
```

### 2. حماية من SQL Injection
```php
// استخدام Prepared Statements
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND status = 'active'");
$stmt->execute([$username]);
```

### 3. تنظيف المدخلات
```php
// تنظيف البيانات المعروضة
echo htmlspecialchars($user_input, ENT_QUOTES, 'UTF-8');

// تنظيف البيانات المدخلة
$clean_input = filter_var($input, FILTER_SANITIZE_STRING);
```

### 4. حماية الجلسات
```php
// إعدادات الجلسة الآمنة
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.use_only_cookies', 1);
```

## إدارة الأخطاء والتسجيل

### تسجيل العمليات المهمة
```php
// تسجيل محاولات تسجيل الدخول
error_log("Login attempt: username=$username, IP=" . $_SERVER['REMOTE_ADDR']);

// تسجيل العمليات الناجحة
error_log("User $username logged in successfully");

// تسجيل الأخطاء
error_log("Access denied: User role=$user_role, Required roles=" . implode(',', $required_roles));
```

### معالجة الأخطاء
```php
try {
    // العملية الأساسية
    $result = performDatabaseOperation();
} catch (PDOException $e) {
    // تسجيل الخطأ
    error_log("Database error: " . $e->getMessage());
    // عرض رسالة ودية للمستخدم
    $error_message = "حدث خطأ في النظام. يرجى المحاولة لاحقاً.";
}
```

## كيفية إضافة وظائف جديدة

### 1. إضافة صفحة جديدة
```php
<?php
// تضمين الملفات المطلوبة
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// التحقق من الصلاحيات
requireRole(['admin', 'manager']);

// معالجة البيانات
if ($_POST) {
    // معالجة النموذج
}

// عرض الصفحة
include '../includes/manager_header.php';
?>

<div class="container">
    <!-- محتوى الصفحة -->
</div>
```

### 2. إضافة وظيفة في backend
```php
<?php
require_once '../includes/auth.php';
require_once '../config/database.php';

// التحقق من الصلاحيات
requireRole(['admin']);

// معالجة الطلب
if ($_POST) {
    try {
        // العملية المطلوبة
        $result = performOperation($_POST);
        
        // إرسال الاستجابة
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'data' => $result]);
    } catch (Exception $e) {
        error_log("Operation failed: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'فشل في العملية']);
    }
}
?>
```

### 3. إضافة وظيفة مساعدة
```php
// في includes/functions.php
function newHelperFunction($param1, $param2) {
    // التحقق من الصلاحيات إذا لزم الأمر
    requireRole(['admin', 'manager']);
    
    try {
        // منطق الوظيفة
        $result = processData($param1, $param2);
        return $result;
    } catch (Exception $e) {
        error_log("Helper function error: " . $e->getMessage());
        throw $e;
    }
}
```

## التوسعات المستقبلية المقترحة

1. **نظام الإشعارات**: إشعارات فورية للمستخدمين
2. **التقارير المتقدمة**: تقارير تفاعلية ومخصصة
3. **API RESTful**: للتكامل مع أنظمة أخرى
4. **نظام المرفقات**: رفع وإدارة الملفات
5. **التطبيق المحمول**: واجهة للهواتف الذكية
6. **نظام النسخ الاحتياطي**: آلي ومجدول
7. **التحليلات والذكاء الاصطناعي**: للتنبؤ والتحليل

## الصيانة والتطوير

### تحديث النظام
1. أخذ نسخة احتياطية من قاعدة البيانات
2. تحديث الملفات المطلوبة
3. تشغيل سكريبت تحديث قاعدة البيانات
4. اختبار النظام

### مراقبة الأداء
1. مراجعة ملفات السجلات بانتظام
2. مراقبة استخدام قاعدة البيانات
3. فحص أمان النظام دورياً
4. تحديث التبعيات والمكتبات

## الخلاصة

هذا النظام مصمم ليكون قابلاً للتوسع والصيانة بسهولة. الهيكل المنطقي يفصل بين طبقات العرض والمعالجة والبيانات، مما يجعل التطوير والصيانة أكثر كفاءة. نظام الأدوار والصلاحيات يضمن الأمان والتحكم الدقيق في الوصول للبيانات.

---

**ملاحظة**: هذا النظام قيد التطوير المستمر. يرجى مراجعة التحديثات بانتظام والالتزام بأفضل الممارسات الأمنية.