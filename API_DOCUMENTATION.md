# توثيق APIs - نظام تتبع القوى العاملة

## 📋 نظرة عامة

هذا التوثيق يغطي جميع APIs المتاحة في نظام تتبع القوى العاملة. جميع APIs تعيد البيانات بصيغة JSON وتدعم المصادقة والتحقق من الصلاحيات.

## 🔐 المصادقة والأمان

- جميع APIs تتطلب تسجيل دخول صحيح
- يتم التحقق من صلاحيات المستخدم حسب نوع العملية
- حماية CSRF للعمليات التي تغير البيانات (POST, PUT, DELETE)
- جميع المدخلات يتم تنظيفها وفلترتها

## 📊 هيكل الاستجابة العام

```json
{
  "success": true|false,
  "message": "رسالة توضيحية",
  "data": {}, // البيانات المطلوبة
  "pagination": { // للطلبات التي تدعم التصفح
    "total": 0,
    "limit": 50,
    "offset": 0,
    "has_more": false
  }
}
```

## 🛠️ APIs المتاحة

### 1. إدارة المستخدمين

#### جلب المستخدم الحالي
```
GET /backend/get_current_user.php
```
**الاستجابة:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "username": "admin",
    "full_name": "مدير النظام",
    "email": "admin@company.com",
    "role": "admin",
    "assigned_project_id": null,
    "is_active": true
  }
}
```

#### جلب جميع المستخدمين
```
GET /backend/get_users.php?role=manager&project_id=1
```
**المعاملات:**
- `role` (اختياري): فلترة حسب الدور
- `project_id` (اختياري): فلترة حسب المشروع

#### إنشاء مستخدم جديد
```
POST /backend/create_user.php
```
**البيانات المطلوبة:**
```json
{
  "username": "new_user",
  "email": "user@example.com",
  "password": "password123",
  "full_name": "اسم المستخدم",
  "role": "supervisor",
  "assigned_project_id": 1,
  "manager_id": 2,
  "csrf_token": "token"
}
```

#### تفعيل/إلغاء تفعيل المستخدم
```
POST /backend/toggle_user_status.php
```
**البيانات المطلوبة:**
```json
{
  "user_id": 1,
  "csrf_token": "token"
}
```

### 2. إدارة المشاريع

#### جلب جميع المشاريع
```
GET /backend/get_projects.php
```
**الاستجابة:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "project_name": "مشروع الأمن",
      "project_code": "SEC-001",
      "description": "وصف المشروع",
      "location": "الرياض",
      "is_active": true
    }
  ]
}
```

#### جلب نقاط الأمان للمشروع
```
GET /backend/get_security_points.php?project_id=1
```
**المعاملات:**
- `project_id` (مطلوب): معرف المشروع

### 3. إدارة الورديات

#### جلب جميع الورديات
```
GET /backend/get_shifts.php
```
**الاستجابة:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "shift_name": "الوردية الصباحية",
      "start_time": "08:00:00",
      "end_time": "20:00:00",
      "is_active": true
    }
  ]
}
```

### 4. إدارة إدخالات القوى العاملة

#### جلب إدخالات القوى العاملة
```
GET /backend/get_manpower_entries.php?status=pending&project_id=1&date_from=2024-01-01&limit=20
```
**المعاملات:**
- `project_id` (اختياري): فلترة حسب المشروع
- `status` (اختياري): فلترة حسب الحالة (pending, approved, rejected)
- `date_from` (اختياري): من تاريخ
- `date_to` (اختياري): إلى تاريخ
- `supervisor_id` (اختياري): فلترة حسب المشرف
- `limit` (اختياري): عدد النتائج (افتراضي: 50)
- `offset` (اختياري): بداية النتائج (افتراضي: 0)

#### إضافة إدخال قوى عاملة جديد
```
POST /backend/submit_manpower.php
```
**البيانات المطلوبة:**
```json
{
  "project_id": 1,
  "shift_id": 1,
  "entry_date": "2024-01-15",
  "personnel_names": ["أحمد محمد", "علي أحمد"],
  "personnel_details": [
    {
      "name": "أحمد محمد",
      "employee_id": "12345",
      "position": "فرد أمن",
      "security_point_id": "1",
      "attendance_status": "present",
      "notes": "ملاحظات"
    }
  ],
  "supervisor_notes": "ملاحظات المشرف",
  "csrf_token": "token"
}
```

#### تحديث حالة الإدخال
```
POST /backend/update_entry_status.php
```
**البيانات المطلوبة:**
```json
{
  "entry_id": 1,
  "status": "approved",
  "comments": "تم الاعتماد",
  "csrf_token": "token"
}
```

#### جلب تفاصيل إدخال محدد
```
GET /backend/get_entry_details.php?entry_id=1
```

### 5. لوحة التحكم والإحصائيات

#### جلب بيانات لوحة التحكم
```
GET /backend/get_dashboard_data.php?date=2024-01-15
```
**المعاملات:**
- `date` (اختياري): التاريخ المحدد (افتراضي: اليوم)

**الاستجابة:**
```json
{
  "success": true,
  "total_entries": 25,
  "pending_entries": 5,
  "approved_entries": 18,
  "total_personnel": 150,
  "manpower_data": [
    {
      "project_name": "مشروع الأمن",
      "morning_personnel": 30,
      "evening_personnel": 25
    }
  ]
}
```

### 6. إدارة الملفات والإشعارات

#### رفع ملف
```
POST /backend/upload_file.php
```
**البيانات المطلوبة:**
- `file`: الملف المراد رفعه
- `entry_id`: معرف الإدخال
- `csrf_token`: رمز الأمان

#### جلب الإشعارات
```
GET /backend/get_notifications.php
```

#### تصدير بيانات المستخدمين
```
GET /backend/export_users.php
```
**ملاحظة:** هذا الطلب يقوم بتحميل ملف Excel مباشرة

## 🔧 أكواد الحالة

- `200`: نجح الطلب
- `400`: خطأ في البيانات المرسلة
- `401`: غير مصرح (تسجيل دخول مطلوب)
- `403`: ممنوع (صلاحيات غير كافية)
- `404`: غير موجود
- `405`: طريقة الطلب غير مسموحة
- `500`: خطأ في الخادم

## 📝 أمثلة الاستخدام مع JavaScript

### إنشاء مستخدم جديد:
```javascript
const userData = {
    username: 'new_supervisor',
    email: 'supervisor@company.com',
    password: 'password123',
    full_name: 'أحمد المشرف',
    role: 'supervisor',
    assigned_project_id: 1,
    manager_id: 2
};

const response = await api.createUser(userData);
if (response.success) {
    console.log('تم إنشاء المستخدم بنجاح');
} else {
    console.error('خطأ:', response.message);
}
```

### جلب إدخالات القوى العاملة:
```javascript
const filters = {
    status: 'pending',
    project_id: 1,
    limit: 10
};

const response = await api.getManpowerEntries(filters);
if (response.success) {
    console.log('الإدخالات:', response.data);
    console.log('إجمالي النتائج:', response.pagination.total);
}
```

### إرسال إدخال قوى عاملة:
```javascript
const entryData = {
    project_id: 1,
    shift_id: 1,
    entry_date: '2024-01-15',
    personnel_names: ['أحمد محمد', 'علي أحمد'],
    personnel_details: [
        {
            name: 'أحمد محمد',
            employee_id: '12345',
            position: 'فرد أمن',
            attendance_status: 'present'
        }
    ],
    supervisor_notes: 'جميع الأفراد في مواقعهم'
};

const response = await api.submitManpowerEntry(entryData);
if (response.success) {
    console.log('تم حفظ الإدخال بنجاح');
}
```

## 🔒 الأمان والصلاحيات

### صلاحيات الأدوار:
- **Admin**: الوصول لجميع APIs
- **Director**: قراءة جميع البيانات + إدارة محدودة  
- **Manager**: إدارة المشاريع المخصصة + اعتماد الإدخالات
- **Supervisor**: إدخال البيانات للمشاريع المخصصة

### نصائح الأمان:
1. تأكد من تضمين CSRF token في جميع طلبات POST
2. تحقق من صلاحيات المستخدم قبل عرض واجهات الإدارة
3. فلتر وتنظيف جميع المدخلات
4. استخدم HTTPS في البيئة الإنتاجية

## 🚀 العمل مع API Client

يوفر النظام API Client جاهز في `assets/js/api-client.js`:

```javascript
// تحميل المستخدم الحالي
const user = await api.getCurrentUser();

// جلب المشاريع
const projects = await api.getProjects();

// إنشاء مستخدم
const newUser = await api.createUser(userData);

// جلب إدخالات القوى العاملة
const entries = await api.getManpowerEntries(filters);
```

## 📞 الدعم

للحصول على المساعدة أو الإبلاغ عن مشاكل في APIs، يرجى التواصل مع فريق التطوير. 