<?php
require_once '../includes/auth.php';

// Require supervisor role
requireRole(['supervisor', 'section_head', 'director']);

$current_user = getCurrentUser();

// Data will be loaded via APIs in JavaScript
?>

<?php include '../header.php'; ?>

<style>
        /* Searchable Dropdown Styles */
        .searchable-dropdown {
            position: relative;
            width: 100%;
        }
        
        .searchable-dropdown input {
            width: 100%;
            padding: 8px 30px 8px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
            background: white;
        }
        
        .searchable-dropdown input:focus {
            border-color: #66afe9;
            outline: 0;
            box-shadow: 0 0 0 2px rgba(102, 175, 233, 0.3);
        }
        
        .searchable-dropdown .dropdown-arrow {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            color: #999;
        }
        
        .searchable-dropdown .dropdown-list {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #ccc;
            border-top: none;
            border-radius: 0 0 4px 4px;
            max-height: 200px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
        }
        
        .searchable-dropdown .dropdown-list.show {
            display: block;
        }
        
        .searchable-dropdown .dropdown-item {
            padding: 10px 12px;
            cursor: pointer;
            border-bottom: 1px solid #eee;
            text-align: right;
        }
        
        .searchable-dropdown .dropdown-item:last-child {
            border-bottom: none;
        }
        
        .searchable-dropdown .dropdown-item:hover {
            background-color: #f5f5f5;
        }
        
        .searchable-dropdown .dropdown-item.highlighted {
            background-color: #337ab7;
            color: white;
        }
        
        .searchable-dropdown .dropdown-item.no-results {
            padding: 10px 12px;
            color: #999;
            cursor: default;
            text-align: center;
        }
        
        .searchable-dropdown .dropdown-item.no-results:hover {
            background-color: transparent;
        }

        /* Personnel Counter Styles */
        .personnel-counter {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .counter-header {
            text-align: center;
            margin-bottom: 15px;
        }

        .counter-header h4 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }

        .counter-stats {
            display: flex;
            justify-content: space-around;
            align-items: center;
            flex-wrap: wrap;
        }

        .counter-item {
            text-align: center;
            padding: 10px;
            min-width: 80px;
        }

        .counter-number {
            font-size: 24px;
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        .counter-label {
            font-size: 12px;
            opacity: 0.9;
            text-transform: uppercase;
        }

        .counter-current {
            color: #fff;
        }

        .counter-required {
            color: #ffeb3b;
        }

        .counter-minimum {
            color: #ff9800;
        }

        .counter-progress {
            margin-top: 15px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            height: 8px;
            overflow: hidden;
        }

        .counter-progress-bar {
            background: #4caf50;
            height: 100%;
            border-radius: 10px;
            transition: width 0.3s ease;
            width: 0%;
        }

        .counter-progress-bar.warning {
            background: #ff9800;
        }

        .counter-progress-bar.danger {
            background: #f44336;
        }

        .counter-status {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
            font-weight: bold;
        }

        .status-ok {
            color: #4caf50;
        }

        .status-warning {
            color: #ff9800;
        }

        .status-danger {
            color: #f44336;
        }

        /* تحسين عرض عناصر الفورم */
        .form-control {
            padding: 8px 12px !important;
            font-size: 14px !important;
            line-height: 1.4 !important;
            height: 38px !important;
            border: 1px solid #ddd !important;
            border-radius: 4px !important;
        }

        /* تحسين عرض الـ select dropdowns */
        select.form-control {
            padding: 8px 12px !important;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml;charset=US-ASCII,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 4 5'><path fill='%23666' d='M2 0L0 2h4zm0 5L0 3h4z'/></svg>");
            background-repeat: no-repeat;
            background-position: right 8px center;
            background-size: 12px;
            padding-right: 30px !important;
        }

        /* تحسين عرض inputs النص */
        input[type="text"].form-control,
        input[type="date"].form-control {
            height: 38px !important;
        }

        /* تحسين عرض الـ personnel entries */
        .personnel-entry {
            margin-bottom: 25px !important;
            padding: 20px !important;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            background: #fafafa;
            position: relative;
        }

        /* تحسين عرض الـ labels */
        .form-group label {
            font-weight: 500 !important;
            color: #555 !important;
            margin-bottom: 6px !important;
            display: block !important;
            font-size: 14px !important;
        }

        /* إصلاح المسافات بين الأعمدة */
        .row {
            margin-left: -10px !important;
            margin-right: -10px !important;
        }

        .row > [class*="col-"] {
            padding-left: 10px !important;
            padding-right: 10px !important;
        }

        /* تحسين الـ form groups */
        .form-group {
            margin-bottom: 18px !important;
            position: relative !important;
            clear: both !important;
        }

        /* منع التداخل والتأكد من التخطيط الصحيح */
        .form-control,
        .security-point-input {
            box-sizing: border-box !important;
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
        }

        /* إصلاح التخطيط للـ Bootstrap columns */
        .col-md-2, .col-md-3, .col-md-4, .col-md-6 {
            float: right !important; /* RTL layout */
        }

        /* تنظيف الـ floats */
        .row::after {
            content: "" !important;
            display: table !important;
            clear: both !important;
        }

        /* تحسين الأزرار */
        .btn {
            min-height: 40px !important;
            padding: 10px 20px !important;
            font-size: 14px !important;
            font-weight: 600 !important;
            border-radius: 6px !important;
            transition: all 0.3s ease !important;
        }

        /* أزرار الحفظ والإعادة تعيين */
        .btn-lg {
            height: 45px !important;
            padding: 10px 25px !important;
            font-size: 16px !important;
            margin: 0 10px 10px 0 !important;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            border: none !important;
            color: white !important;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%) !important;
            transform: translateY(-1px) !important;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4) !important;
        }

        .btn-default {
            background: #f8f9fa !important;
            border: 1px solid #dee2e6 !important;
            color: #6c757d !important;
        }

        .btn-default:hover {
            background: #e9ecef !important;
            border-color: #adb5bd !important;
            color: #495057 !important;
            transform: translateY(-1px) !important;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1) !important;
        }

        .add-personnel-btn {
            width: 100% !important;
            margin: 20px 0 !important;
            height: 45px !important;
            background: #28a745 !important;
            border: none !important;
            color: white !important;
            border-radius: 8px !important;
            font-size: 15px !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
            box-shadow: 0 2px 6px rgba(40, 167, 69, 0.2) !important;
        }

        .add-personnel-btn:hover {
            background: #218838 !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3) !important;
            color: white !important;
        }

        .add-personnel-btn:active {
            transform: translateY(0) !important;
            box-shadow: 0 2px 6px rgba(40, 167, 69, 0.2) !important;
        }

        .add-personnel-btn i {
            margin-left: 8px !important;
            font-size: 16px !important;
        }

        /* تصميم container للملاحظات مع زرار الحذف */
        .notes-input-container {
            position: relative !important;
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
        }

        .notes-input {
            flex: 1 !important;
            border-radius: 6px !important;
            border: 2px solid #e0e0e0 !important;
            padding: 10px 15px !important;
            font-size: 14px !important;
            transition: all 0.3s ease !important;
            background: #fafafa !important;
        }

        .notes-input:focus {
            border-color: #4dabf7 !important;
            background: white !important;
            box-shadow: 0 0 0 3px rgba(77, 171, 247, 0.1) !important;
            outline: none !important;
        }

        .notes-input::placeholder {
            color: #999 !important;
            font-style: italic !important;
        }

        .remove-personnel-btn {
            width: 45px !important;
            height: 45px !important;
            padding: 0 !important;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%) !important;
            border: none !important;
            color: white !important;
            border-radius: 50% !important;
            font-size: 16px !important;
            transition: all 0.3s ease !important;
            cursor: pointer !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            box-shadow: 0 2px 8px rgba(255, 107, 107, 0.3) !important;
            flex-shrink: 0 !important;
        }

        .remove-personnel-btn:hover {
            background: linear-gradient(135deg, #ff5252 0%, #d32f2f 100%) !important;
            transform: scale(1.1) !important;
            box-shadow: 0 4px 15px rgba(255, 82, 82, 0.4) !important;
            color: white !important;
        }

        .remove-personnel-btn:active {
            transform: scale(0.95) !important;
            box-shadow: 0 2px 8px rgba(255, 107, 107, 0.3) !important;
        }

        .remove-personnel-btn i {
            font-size: 16px !important;
            font-weight: bold !important;
        }

        /* التأكد من عدم إخفاء الزرار للإدخال الأول */
        .personnel-entry:first-child .remove-personnel-btn {
            display: flex !important;
        }

        /* تحسين شكل الـ container العام */
        .personnel-entry {
            background: #f8f9fa !important;
            border-radius: 10px !important;
            padding: 20px !important;
            margin-bottom: 20px !important;
            border: 2px solid #e9ecef !important;
            transition: all 0.3s ease !important;
        }

        .personnel-entry:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
            border-color: #dee2e6 !important;
        }

        /* تحسين label للملاحظات */
        .notes-input-container .form-group label {
            font-weight: 600 !important;
            color: #495057 !important;
            margin-bottom: 8px !important;
            font-size: 14px !important;
        }

        /* إضافة أيقونة للملاحظات */
        /* إضافة tooltip hover للزرار */
        .remove-personnel-btn[title]:hover::after {
            content: attr(title);
            position: absolute;
            bottom: -35px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0,0,0,0.8);
            color: white;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 12px;
            white-space: nowrap;
            z-index: 1000;
        }

        .remove-personnel-btn {
            position: relative !important;
        }

        /* تحسين responsive */
        @media (max-width: 768px) {
            .notes-input-container {
                flex-direction: column !important;
                align-items: stretch !important;
            }
            
            .remove-personnel-btn {
                margin-top: 10px !important;
                width: 100% !important;
                height: 40px !important;
                border-radius: 6px !important;
            }
        }

        /* تحسين عرض آخر الإدخالات */
        #recent-entries-container {
            overflow: visible !important;
            max-height: none !important;
            height: auto !important;
        }

        .entry-item {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 10px;
            border-left: 4px solid #007bff;
        }

        /* إزالة كل الحركة والتأثيرات */
        .entry-item * {
            transition: none !important;
            transform: none !important;
        }

        .entry-item:hover * {
            transform: none !important;
        }

        .form-section {
            overflow: visible !important;
        }

        /* إزالة تأثيرات إضافية */
        .entry-item:hover {
            background: #e9ecef !important;
            box-shadow: none !important;
            transform: none !important;
        }

        /* عرض الإدخالات بشكل طبيعي */
        .entry-item {
            display: block !important;
            position: static !important;
        }

        /* تصميم Personnel Counter الأصلي المحسن */
        .personnel-counter {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            color: white;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }

        .personnel-counter::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            pointer-events: none;
        }

        .counter-header h4 {
            margin: 0 0 20px 0;
            font-size: 18px;
            font-weight: 600;
            text-align: center;
            color: white;
        }

        .counter-stats {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
            position: relative;
            z-index: 2;
        }

        .counter-item {
            text-align: center;
            flex: 1;
        }

        .counter-number {
            display: block;
            font-size: 32px;
            font-weight: bold;
            color: #fff;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
            margin-bottom: 5px;
        }

        .counter-label {
            font-size: 13px;
            color: rgba(255,255,255,0.9);
            font-weight: 500;
        }

        .counter-progress {
            background: rgba(255,255,255,0.2);
            height: 8px;
            border-radius: 4px;
            overflow: hidden;
            margin: 15px 0;
            position: relative;
            z-index: 2;
        }

        .counter-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #28a745 0%, #20c997 100%);
            transition: width 0.5s ease;
            border-radius: 4px;
        }

        .counter-progress-bar.warning {
            background: linear-gradient(90deg, #ffc107 0%, #fd7e14 100%);
        }

        .counter-progress-bar.danger {
            background: linear-gradient(90deg, #dc3545 0%, #e74c3c 100%);
        }

        .counter-status {
            text-align: center;
            font-size: 13px;
            margin-top: 10px;
            padding: 8px 12px;
            border-radius: 20px;
            background: rgba(255,255,255,0.15);
            position: relative;
            z-index: 2;
        }

        .counter-status.status-ok {
            background: rgba(40,167,69,0.3);
        }

        .counter-status.status-warning {
            background: rgba(255,193,7,0.3);
        }

        .counter-status.status-danger {
            background: rgba(220,53,69,0.3);
        }

        /* تصميم Project Card المحسن */
        .project-card {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            color: white;
            box-shadow: 0 8px 25px rgba(79, 172, 254, 0.3);
            position: relative;
            overflow: hidden;
        }

        .project-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            pointer-events: none;
        }

        .project-code {
            font-size: 14px;
            opacity: 0.9;
            font-weight: 500;
            margin-bottom: 8px;
            position: relative;
            z-index: 2;
        }

        .project-name {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
            position: relative;
            z-index: 2;
        }

        .project-location {
            font-size: 14px;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }

        .project-location i {
            margin-left: 6px;
        }

        .entry-date {
            font-weight: 600;
            color: #495057;
            margin-bottom: 4px;
        }

        .entry-date i {
            color: #007bff;
            margin-left: 5px;
        }

        .entry-shift {
            font-size: 13px;
            color: #6c757d;
            margin-bottom: 4px;
        }

        .entry-personnel {
            font-size: 13px;
            color: #28a745;
            margin-bottom: 6px;
        }

        .entry-personnel i {
            margin-left: 4px;
        }

        .entry-status .label {
            font-size: 11px;
            padding: 3px 8px;
            border-radius: 12px;
        }

        /* تحسين الـ Searchable Dropdown للنقطة الأمنية */
        .searchable-dropdown {
            position: relative !important;
            width: 100% !important;
        }

        .searchable-dropdown .security-point-input {
            width: 100% !important;
            padding: 8px 35px 8px 12px !important;
            font-size: 14px !important;
            border: 1px solid #ddd !important;
            border-radius: 4px !important;
            height: 38px !important;
        }

        .searchable-dropdown .dropdown-arrow {
            position: absolute !important;
            right: 12px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            color: #666 !important;
            pointer-events: none !important;
        }

        .searchable-dropdown .dropdown-list {
            position: absolute !important;
            top: 100% !important;
            left: 0 !important;
            right: 0 !important;
            background: white !important;
            border: 1px solid #ddd !important;
            border-radius: 4px !important;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1) !important;
            z-index: 1000 !important;
            max-height: 200px !important;
            overflow-y: auto !important;
            width: 100% !important;
        }

        .searchable-dropdown .dropdown-list .option {
            padding: 10px 12px !important;
            cursor: pointer !important;
            font-size: 14px !important;
            border-bottom: 1px solid #f0f0f0 !important;
        }

        .searchable-dropdown .dropdown-list .option:hover {
            background-color: #f5f5f5 !important;
        }

        .searchable-dropdown .dropdown-list .option.selected {
            background-color: #e3f2fd !important;
            color: #1976d2 !important;
        }

        /* تحسين عرض الأعمدة على الشاشات الصغيرة */
        @media (max-width: 768px) {
            .form-group {
                margin-bottom: 15px !important;
            }
            
            .personnel-entry {
                padding: 15px !important;
                margin-bottom: 20px !important;
            }
            
            .row > [class*="col-"] {
                margin-bottom: 10px !important;
            }
        }

        /* تحسين عام للتخطيط */
        .form-section {
            background: white !important;
            border-radius: 12px !important;
            padding: 25px !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1) !important;
            margin-bottom: 20px !important;
        }

        .form-section h3 {
            color: #333 !important;
            border-bottom: 3px solid #667eea !important;
            padding-bottom: 10px !important;
            margin-bottom: 25px !important;
        }

        /* تحسين spacing بين الحقول */
        .form-group {
            margin-bottom: 20px !important;
        }

        /* تحسين عرض النص داخل الـ options */
        select option {
            padding: 8px !important;
            font-size: 14px !important;
        }

        /* تحسين الـ placeholder text */
        .form-control::placeholder,
        .security-point-input::placeholder {
            color: #999 !important;
            font-style: italic !important;
        }
        
        /* Fix page layout */
        body {
            background-color: #f8f9fa;
        }
        
        .main-content {
            margin-top: 20px;
            padding: 20px 0;
        }
        
        .page-title {
            color: #333;
            margin-bottom: 30px;
            padding: 15px 0;
            border-bottom: 2px solid #667eea;
        }
        
        .form-section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            margin-bottom: 25px;
            border: 1px solid rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        
        .form-section:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.12);
        }
        
        .form-section h3 {
            color: #2c3e50;
            border-bottom: 3px solid #667eea;
            padding-bottom: 12px;
            margin-bottom: 25px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-section h3 i {
            color: #667eea;
            font-size: 20px;
        }
        
        .project-card {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 10px 30px rgba(44, 62, 80, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .project-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(-45deg);
            transition: all 0.8s ease;
        }
        
        .project-card:hover::before {
            left: -150%;
        }
        
        .project-card h4 {
            margin-bottom: 20px;
            font-size: 18px;
            font-weight: 600;
            text-align: center;
            position: relative;
            z-index: 2;
        }
        
        .project-code, .project-name {
            background: rgba(255, 255, 255, 0.1);
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            font-weight: 500;
            position: relative;
            z-index: 2;
        }
        
        .project-location {
            background: rgba(255, 255, 255, 0.1);
            padding: 12px 15px;
            border-radius: 8px;
            font-weight: 500;
            position: relative;
            z-index: 2;
        }
        
        .project-location i {
            margin-left: 8px;
            color: #3498db;
        }
        
        .personnel-counter {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .personnel-counter::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(-45deg);
            transition: all 0.8s ease;
        }
        
        .personnel-counter:hover::before {
            right: -150%;
        }
        
        .counter-header h4 {
            color: white;
            margin-bottom: 20px;
            font-size: 20px;
            font-weight: 600;
            text-align: center;
            position: relative;
            z-index: 2;
        }
        
        .counter-stats {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
            position: relative;
            z-index: 2;
        }
        
        .counter-item {
            background: rgba(255, 255, 255, 0.95);
            color: #333;
            padding: 20px 15px;
            border-radius: 12px;
            text-align: center;
            min-width: 140px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .counter-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        
        .counter-number {
            display: block;
            font-size: 32px;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 8px;
        }
        
        .counter-current .counter-number {
            color: #3498db;
        }
        
        .counter-minimum .counter-number {
            color: #e74c3c;
        }
        
        .counter-required .counter-number {
            color: #27ae60;
        }
        
        .counter-label {
            font-size: 14px;
            font-weight: 500;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .counter-progress {
            margin-top: 20px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            height: 8px;
            overflow: hidden;
            position: relative;
            z-index: 2;
        }
        
        .counter-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #00ff87, #60efff);
            border-radius: 10px;
            transition: width 0.8s ease;
            position: relative;
        }
        
        .counter-progress-bar::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 2s infinite;
        }
        
        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        .counter-status {
            margin-top: 15px;
            padding: 12px 20px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
            border-left: 4px solid #ff6b6b;
            position: relative;
            z-index: 2;
        }
        
        .counter-status.success {
            border-left-color: #51cf66;
            background: rgba(81, 207, 102, 0.15);
        }
        
        .counter-status.warning {
            border-left-color: #ffd43b;
            background: rgba(255, 212, 59, 0.15);
        }
        
        /* Enhanced Form Styling */
        .form-group label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            background: white;
            transform: translateY(-1px);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }
        
        .btn-primary:active {
            transform: translateY(0);
            box-shadow: 0 3px 10px rgba(102, 126, 234, 0.3);
        }
        
        /* Alert Messages */
        .alert {
            border: none;
            border-radius: 12px;
            padding: 15px 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .alert-success {
            background: linear-gradient(135deg, #00b894 0%, #00a085 100%);
            color: white;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
        }
        
        .alert-warning {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
            color: white;
        }
        
        .dashboard-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            border: 1px solid rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .dashboard-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(52, 152, 219, 0.1), transparent);
            transition: left 0.8s ease;
        }
        
        .dashboard-card:hover::before {
            left: 100%;
        }
        
        .dashboard-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.12);
        }
        
        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
            position: relative;
            z-index: 2;
        }
        
        .card-icon i {
            color: white;
            font-size: 20px;
        }
        
        .card-title {
            font-weight: 600;
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 15px;
            position: relative;
            z-index: 2;
        }
        
        .page-title {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .page-title::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(-45deg);
            animation: slideShine 3s infinite;
        }
        
        @keyframes slideShine {
            0% { right: -200%; }
            50% { right: -50%; }
            100% { right: 100%; }
        }
        
        .page-title i {
            margin-left: 10px;
            font-size: 24px;
            position: relative;
            z-index: 2;
        }
        
        .page-title h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
            position: relative;
            z-index: 2;
        }
        
        /* Personnel form styling - fix double display issue */
        .personnel-entry .form-group {
            position: relative;
        }
        
        .personnel-entry .name-input,
        .personnel-entry .name-dropdown {
            width: 100%;
            position: relative;
            z-index: 1;
        }
        
        .personnel-entry .name-input[style*="display: none"],
        .personnel-entry .name-dropdown[style*="display: none"] {
            display: none !important;
        }
        
        .personnel-entry .name-input:not([style*="display: none"]) {
            display: block !important;
        }
        
        .personnel-entry .name-dropdown:not([style*="display: none"]) {
            display: block !important;
        }
        
        /* Searchable dropdown for employee names */
        .name-dropdown {
            position: relative;
        }
        
        .name-dropdown .employee-name-input {
            width: 100%;
            padding-right: 30px; /* Space for arrow */
        }
        
        .name-dropdown .dropdown-arrow {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #999;
        }
        
        .name-dropdown .dropdown-list {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            max-height: 200px;
            overflow-y: auto;
            background: white;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 4px 4px;
            z-index: 1000;
            display: none;
        }
        
        .name-dropdown .dropdown-option {
            padding: 10px;
            cursor: pointer;
            border-bottom: 1px solid #eee;
        }
        
        .name-dropdown .dropdown-option:hover {
            background-color: #f8f9fa;
        }
        
        .name-dropdown .dropdown-option:last-child {
            border-bottom: none;
        }
        
        /* Better spacing for personnel entries */
        .personnel-entry {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f9f9f9;
        }
        
        .personnel-entry .row {
            margin-bottom: 10px;
        }
        
        .personnel-entry .row:last-child {
            margin-bottom: 0;
        }
        
        /* Better visibility for form inputs */
        .personnel-entry .form-control {
            font-size: 14px;
            padding: 8px 12px;
        }
        
        .personnel-entry .form-control option {
            padding: 5px;
        }
        
        .personnel-entry label {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
 </style>



<div class="container main-content">

        
        <div class="row">
            <div class="col-md-12">
                <h1 class="page-title">
                    <i class="fa fa-dashboard"></i>
                    مرحباً <?php echo htmlspecialchars($current_user['full_name']); ?>
                </h1>
                
                <!-- Project Card -->
                <div class="project-card" id="project-card">
                    <h4><i class="fas fa-project-diagram"></i> معلومات المشروع</h4>
                    <div class="project-code" id="project-code">كود المشروع: سيتم التحميل...</div>
                    <div class="project-name" id="project-name">اسم المشروع: سيتم التحميل...</div>
                    <div class="project-location">
                        <i class="fa fa-map-marker"></i>
                        <span id="project-location">الموقع: سيتم التحميل...</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-8">
                <div class="form-section">
                    <h3><i class="fa fa-plus-circle"></i> إدخال بيانات القوى العاملة</h3>
                    
                    <!-- Personnel Counter -->
                    <div class="personnel-counter" id="personnel-counter">
                        <div class="counter-header">
                            <h4><i class="fa fa-users"></i> عداد أفراد الأمن</h4>
                        </div>
                        <div class="counter-stats">
                            <div class="counter-item counter-current">
                                <span class="counter-number" id="currentCount">0</span>
                                <div class="counter-label">الحالي</div>
                            </div>
                            <div class="counter-item counter-minimum">
                                <span class="counter-number" id="minimumCount">0</span>
                                <div class="counter-label">الحد الأدنى</div>
                            </div>
                            <div class="counter-item counter-required">
                                <span class="counter-number" id="requiredCount">0</span>
                                <div class="counter-label">المطلوب</div>
                            </div>
                        </div>
                        <div class="counter-progress">
                            <div class="counter-progress-bar" id="progressBar"></div>
                        </div>
                        <div class="counter-status" id="counterStatus">
                            يرجى إضافة أفراد الأمن للوصول للحد الأدنى
                        </div>
                    </div>
                    
                    <!-- Alert Messages (will be populated by JavaScript) -->
                    <div id="alert-container"></div>
                    
                    <form id="manpowerForm">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="row">
                            <div class="col-md-6" id="project-selection">
                                    <div class="form-group">
                                        <label for="project_id">المشروع *</label>
                                        <select class="form-control" id="project_id" name="project_id" required>
                                            <option value="">جاري تحميل المشاريع...</option>
                                        </select>
                                    </div>
                                </div>
                            
                            <input type="hidden" id="assigned_project_id" name="project_id" value="">
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="shift_id">الوردية *</label>
                                    <select class="form-control" id="shift_id" name="shift_id" required>
                                        <option value="">اختر الوردية</option>
                                        <option value="1">الورقة الصباحية (08:00 - 20:00)</option>
                                        <option value="2">الورقة المسائية (20:00 - 08:00)</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="entry_date">التاريخ *</label>
                                    <input type="date" class="form-control" id="entry_date" name="entry_date" required>
                                </div>
                            </div>
                        </div>
                        
                        <h4><i class="fa fa-users"></i> بيانات الأفراد</h4>
                        
                        <div id="personnelContainer">
                            <div class="personnel-entry">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>التعيين</label>
                                            <select class="form-control assignment-type" name="personnel_details[0][assignment_type]" onchange="handleAssignmentChange(this, 0)">
                                                <option value="">اختر نوع التعيين</option>
                                                <option value="company_management">شركه اداره</option>
                                                <option value="external_assignment">تعيين خارجي</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>اسم الفرد *</label>
                                            <!-- Searchable dropdown للشركة إدارة -->
                                            <div class="searchable-dropdown name-dropdown" data-name="personnel_names[0]" style="display: none;">
                                                <input type="text" 
                                                       class="employee-name-input" 
                                                       placeholder="اختر أو ابحث عن الموظف..."
                                                       autocomplete="off">
                                                <i class="fa fa-chevron-down dropdown-arrow"></i>
                                                <div class="dropdown-list">
                                                    <!-- Options will be populated by JavaScript -->
                                                </div>
                                                <input type="hidden" name="personnel_names[]" class="employee-name-value">
                                                <input type="hidden" name="personnel_employee_ids[]" class="employee-id-value">
                                            </div>
                                            <!-- Input للتعيين الخارجي -->
                                            <input type="text" class="form-control name-input" name="personnel_names[]" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>رقم الموظف</label>
                                            <input type="text" class="form-control employee-id-field" name="personnel_details[0][employee_id]" disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>المنصب</label>
                                            <select class="form-control position-select" name="personnel_details[0][position]">
                                                <option value="">اختر المنصب</option>
                                                <option value="مشرف اول">مشرف اول</option>
                                                <option value="مشرف">مشرف</option>
                                                <option value="م . مشرف">م . مشرف</option>
                                                <option value="مراقب امن">مراقب امن</option>
                                                <option value="سائق">سائق</option>
                                                <option value="فرد امن">فرد امن</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>النقطه الامنيه</label>
                                            <div class="searchable-dropdown" data-name="personnel_details[0][security_point_id]">
                                                <input type="text" 
                                                       class="security-point-input" 
                                                       placeholder="اختر أو ابحث عن النقطة الأمنية..."
                                                       autocomplete="off">
                                                <i class="fa fa-chevron-down dropdown-arrow"></i>
                                                <div class="dropdown-list">
                                                    <!-- Options will be populated by JavaScript -->
                                                </div>
                                                <input type="hidden" name="personnel_details[0][security_point_id]" class="security-point-value">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>الحضور</label>
                                            <select class="form-control" name="personnel_details[0][attendance_status]">
                                                <option value="present">حاضر</option>
                                                <option value="absent">غائب</option>
                                                <option value="late">متأخر</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>ملاحظات</label>
                                            <div class="notes-input-container">
                                                <input type="text" class="form-control notes-input" name="personnel_details[0][notes]" placeholder="أضف ملاحظات إضافية...">
                                                <button type="button" class="btn remove-personnel-btn" onclick="removePersonnel(this)" style="display: block;" title="حذف هذا الفرد">
                                                    <i class="fa fa-times"></i>
                                            </button>
                                            </div>
                                            <input type="hidden" name="personnel_details[0][name]" class="personnel-name-hidden">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <button type="button" class="btn add-personnel-btn" onclick="addPersonnel()">
                                    <i class="fa fa-plus"></i> إضافة فرد آخر
                                </button>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="supervisor_notes">ملاحظات المشرف</label>
                            <textarea class="form-control" id="supervisor_notes" name="supervisor_notes" 
                                      rows="3"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fa fa-save"></i> حفظ البيانات
                            </button>
                            <button type="reset" class="btn btn-default btn-lg">
                                <i class="fa fa-refresh"></i> إعادة تعيين
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-section">
                    <h4><i class="fa fa-history"></i> آخر الإدخالات</h4>
                    
                    <!-- Recent entries will be populated by JavaScript -->
                    <div id="recent-entries-container">
                        <p class="text-muted">جاري تحميل الإدخالات...</p>
                                    </div>
                </div>
                
                <div class="dashboard-card">
                    <div class="card-icon" style="background: #3498db;">
                        <i class="fa fa-info-circle"></i>
                    </div>
                    <div class="card-title">تعليمات مهمة</div>
                    <ul style="text-align: right; font-size: 14px; line-height: 1.6;">
                        <li>يجب إدخال بيانات كل وردية قبل انتهائها</li>
                        <li>تأكد من دقة أسماء الأفراد</li>
                        <li>أضف أي ملاحظات مهمة في الحقل المخصص</li>
                        <li>في حالة وجود مشكلة، تواصل مع المدير</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <!-- jQuery and Bootstrap are loaded in header.php -->
    
    <!-- Include AJAX functions for compatibility -->
    <script src="../assets/js/ajax-functions.js?v=<?php echo time(); ?>"></script>
    <script>
        // Initialize global variables for compatibility
        var securityPoints = [];
        var projectRequirements = null;
        var selectedEmployees = new Set(); // Track selected employee IDs to prevent duplicates
        var selectedSecurityPoints = new Set(); // Track selected security point IDs to prevent duplicates
        
        // Initialize page-specific components when page loads
        $(document).ready(function() {
            console.log('Supervisor dashboard loaded');
            
            // Only initialize page-specific components, not navigation
            // The header.php handles all navigation functionality
            
            // Initialize tooltips for page content only
            setTimeout(function() {
                if (typeof $.fn.tooltip === 'function') {
                    $('[data-toggle="tooltip"]').tooltip();
                    console.log('✅ Tooltips initialized successfully');
                }
            }, 500);
            
            console.log('Page-specific components initialized successfully');
        });

        let personnelCount = 1;
        
        // Personnel Counter Functions
        function updatePersonnelCounter() {
            if (!projectRequirements) return;
            
            const entries = document.querySelectorAll('.personnel-entry');
            let securityCount = 0;
            
            entries.forEach(entry => {
                const positionSelect = entry.querySelector('select[name*="[position]"]');
                if (positionSelect && positionSelect.value) {
                    const position = positionSelect.value;
                    if (position === 'مشرف' || position === 'فرد امن') {
                        securityCount++;
                    }
                }
            });
            
            updateCounterDisplay(securityCount);
        }
        
        function updateCounterDisplay(currentCount) {
            if (!projectRequirements) return;
            
            const requiredPersonnel = parseInt(projectRequirements.required_personnel);
            const minimumPersonnel = parseInt(projectRequirements.minimum_personnel);
            
            // Update counter numbers using original IDs
            document.getElementById('currentCount').textContent = currentCount;
            document.getElementById('requiredCount').textContent = requiredPersonnel;
            document.getElementById('minimumCount').textContent = minimumPersonnel;
            
            // Calculate progress percentage
            const progressPercentage = Math.min((currentCount / requiredPersonnel) * 100, 100);
            const progressBar = document.getElementById('progressBar');
            progressBar.style.width = progressPercentage + '%';
            
            // Update status and colors
            const statusElement = document.getElementById('counterStatus');
            
            if (currentCount >= requiredPersonnel) {
                // Target achieved
                progressBar.className = 'counter-progress-bar';
                statusElement.innerHTML = '<i class="fa fa-check-circle"></i> تم الوصول للعدد المطلوب';
                statusElement.className = 'counter-status status-ok';
            } else if (currentCount >= minimumPersonnel) {
                // Above minimum but below target
                progressBar.className = 'counter-progress-bar warning';
                statusElement.innerHTML = '<i class="fa fa-exclamation-triangle"></i> تم الوصول للحد الأدنى - يحتاج ' + (requiredPersonnel - currentCount) + ' أفراد إضافيين للوصول للعدد المطلوب';
                statusElement.className = 'counter-status status-warning';
            } else if (currentCount > 0) {
                // Below minimum
                progressBar.className = 'counter-progress-bar warning';
                statusElement.innerHTML = '<i class="fa fa-exclamation-triangle"></i> أقل من الحد الأدنى - يمكن الحفظ بالعدد الحالي أو إضافة ' + (minimumPersonnel - currentCount) + ' أفراد إضافيين';
                statusElement.className = 'counter-status status-warning';
            } else {
                // No personnel added
                progressBar.className = 'counter-progress-bar danger';
                statusElement.innerHTML = '<i class="fa fa-info-circle"></i> يرجى إضافة فرد واحد على الأقل لحفظ البيانات';
                statusElement.className = 'counter-status status-danger';
            }
        }
        
        function addPersonnel() {
            const container = document.getElementById('personnelContainer');
            const newEntry = document.createElement('div');
            newEntry.className = 'personnel-entry';
            newEntry.innerHTML = `
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>التعيين</label>
                            <select class="form-control assignment-type" name="personnel_details[${personnelCount}][assignment_type]" onchange="handleAssignmentChange(this, ${personnelCount})">
                                <option value="">اختر نوع التعيين</option>
                                <option value="company_management">شركه اداره</option>
                                <option value="external_assignment">تعيين خارجي</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>اسم الفرد *</label>
                            <!-- Searchable dropdown للشركة إدارة -->
                            <div class="searchable-dropdown name-dropdown" data-name="personnel_names[${personnelCount}]" style="display: none;">
                                <input type="text" 
                                       class="employee-name-input" 
                                       placeholder="اختر أو ابحث عن الموظف..."
                                       autocomplete="off">
                                <i class="fa fa-chevron-down dropdown-arrow"></i>
                                <div class="dropdown-list">
                                    <!-- Options will be populated by JavaScript -->
                                </div>
                                <input type="hidden" name="personnel_names[]" class="employee-name-value">
                                <input type="hidden" name="personnel_employee_ids[]" class="employee-id-value">
                            </div>
                            <!-- Input للتعيين الخارجي -->
                            <input type="text" class="form-control name-input" name="personnel_names[]" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>رقم الموظف</label>
                            <input type="text" class="form-control employee-id-field" name="personnel_details[${personnelCount}][employee_id]" disabled>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>المنصب</label>
                            <select class="form-control position-select" name="personnel_details[${personnelCount}][position]">
                                <option value="">اختر المنصب</option>
                                <option value="مشرف اول">مشرف اول</option>
                                <option value="مشرف">مشرف</option>
                                <option value="م . مشرف">م . مشرف</option>
                                <option value="مراقب امن">مراقب امن</option>
                                <option value="سائق">سائق</option>
                                <option value="فرد امن">فرد امن</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>النقطه الامنيه</label>
                            <div class="searchable-dropdown" data-name="personnel_details[${personnelCount}][security_point_id]">
                                <input type="text" 
                                       class="security-point-input" 
                                       placeholder="اختر أو ابحث عن النقطة الأمنية..."
                                       autocomplete="off">
                                <i class="fa fa-chevron-down dropdown-arrow"></i>
                                <div class="dropdown-list">
                                    <!-- Options will be populated by JavaScript -->
                                </div>
                                <input type="hidden" name="personnel_details[${personnelCount}][security_point_id]" class="security-point-value">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>الحضور</label>
                            <select class="form-control" name="personnel_details[${personnelCount}][attendance_status]">
                                <option value="present">حاضر</option>
                                <option value="absent">غائب</option>
                                <option value="late">متأخر</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>ملاحظات</label>
                            <div class="notes-input-container">
                                <input type="text" class="form-control notes-input" name="personnel_details[${personnelCount}][notes]" placeholder="أضف ملاحظات إضافية...">
                                <button type="button" class="btn remove-personnel-btn" onclick="removePersonnel(this)" title="حذف هذا الفرد">
                                    <i class="fa fa-times"></i>
                            </button>
                            </div>
                            <input type="hidden" name="personnel_details[${personnelCount}][name]" class="personnel-name-hidden">
                        </div>
                    </div>
                </div>
            `;
            
            container.appendChild(newEntry);
            
            // Initialize security points dropdown for the new entry (skip employee name dropdown)
            const securityPointsDropdown = newEntry.querySelector('.searchable-dropdown:not(.name-dropdown)');
            if (securityPointsDropdown) {
                initializeSearchableDropdown(securityPointsDropdown);
            }
            
            // Initialize employee name dropdown for the new entry 
            const employeeNameDropdown = newEntry.querySelector('.name-dropdown');
            if (employeeNameDropdown && !employeeNameDropdown.classList.contains('initialized')) {
                initializeEmployeeSearchableDropdown(employeeNameDropdown);
                employeeNameDropdown.classList.add('initialized');
            }
            
            // Initialize name input/dropdown state for the new entry
            const nameInput = newEntry.querySelector('.name-input');
            const nameDropdown = newEntry.querySelector('.name-dropdown');
            const employeeIdField = newEntry.querySelector('.employee-id-field');
            
            if (nameInput && nameDropdown && employeeIdField) {
                // Default state: show input, hide searchable dropdown
                nameInput.style.display = 'block';
                nameInput.required = true;
                nameDropdown.style.display = 'none';
                
                const searchInput = nameDropdown.querySelector('.employee-name-input');
                if (searchInput) searchInput.required = false;
                
                employeeIdField.disabled = true;
                employeeIdField.style.backgroundColor = '#f5f5f5';
                

            }
            
            // Add event listener for position change to update counter
            const positionSelect = newEntry.querySelector('select[name*="[position]"]');
            if (positionSelect) {
                positionSelect.addEventListener('change', updatePersonnelCounter);
            }
            
            personnelCount++;
            updateRemoveButtons();
            updatePersonnelCounter();
        }
        
        function removePersonnel(button) {
            const entry = button.closest('.personnel-entry');
            
            // Remove selected employee from the set before removing the entry
            const hiddenIdValue = entry.querySelector('.employee-id-value');
            if (hiddenIdValue && hiddenIdValue.value) {
                selectedEmployees.delete(hiddenIdValue.value);
            }
            
            // Remove selected security point from the set before removing the entry
            const hiddenSecurityPointValue = entry.querySelector('.security-point-value');
            if (hiddenSecurityPointValue && hiddenSecurityPointValue.value) {
                selectedSecurityPoints.delete(String(hiddenSecurityPointValue.value));
            }
            
            entry.remove();
            updateRemoveButtons();
            updatePersonnelCounter();
            
            // Update all dropdowns to make the removed items available again
            updateAllEmployeeDropdowns();
            updateAllSecurityPointDropdowns();
        }
        
        function updateRemoveButtons() {
            const entries = document.querySelectorAll('.personnel-entry');
            entries.forEach((entry, index) => {
                const removeBtn = entry.querySelector('.remove-personnel-btn');
                // إظهار زرار الحذف دائماً
                removeBtn.style.display = 'flex';
                
                // إذا كان الإدخال الوحيد، نجعل الزرار غير فعال
                if (entries.length === 1) {
                    removeBtn.style.opacity = '0.6';
                    removeBtn.onclick = function(e) {
                        e.preventDefault();
                        alert('لا يمكن حذف الإدخال الوحيد. أضف إدخال آخر أولاً.');
                        return false;
                    };
                } else {
                    removeBtn.style.opacity = '1';
                    removeBtn.onclick = function() {
                        removePersonnel(this);
                    };
                }
            });
        }
        
        // Function to initialize searchable dropdown
        function initializeSearchableDropdown(dropdownElement) {
            // Check if this is a security points dropdown or employee name dropdown
            const isSecurityPointDropdown = !dropdownElement.classList.contains('name-dropdown');
            
            if (!isSecurityPointDropdown) {
                console.log('🚫 Skipping employee name dropdown - handled separately');
                return;
            }
            
            const input = dropdownElement.querySelector('.security-point-input');
            const dropdownList = dropdownElement.querySelector('.dropdown-list');
            const hiddenInput = dropdownElement.querySelector('.security-point-value');
            
            console.log('🔧 Initializing security points dropdown with', window.securityPoints ? window.securityPoints.length : 0, 'points');
            
            // Check if required elements exist
            if (!input || !dropdownList || !hiddenInput) {
                console.error('❌ Missing required elements in security points dropdown');
                return;
            }
            
            // Initialize selected security points first (if not already done)
            if (typeof selectedSecurityPoints === 'undefined') {
                selectedSecurityPoints = new Set();
            }
            
            // Populate initial options
            populateDropdownOptions(dropdownList, window.securityPoints || []);
            
            // Add event listeners
            input.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const currentSecurityPoints = window.securityPoints || [];
                const filteredPoints = currentSecurityPoints.filter(point => 
                    point.point_name.toLowerCase().includes(searchTerm)
                );
                populateDropdownOptions(dropdownList, filteredPoints);
                showDropdown(dropdownList);
                
                // Clear hidden value if input is modified
                if (hiddenInput.value && this.value !== getPointNameById(hiddenInput.value)) {
                    hiddenInput.value = '';
                }
            });
            
            input.addEventListener('click', function() {
                const currentSecurityPoints = window.securityPoints || [];
                populateDropdownOptions(dropdownList, currentSecurityPoints);
                showDropdown(dropdownList);
            });
            
            input.addEventListener('focus', function() {
                const currentSecurityPoints = window.securityPoints || [];
                populateDropdownOptions(dropdownList, currentSecurityPoints);
                showDropdown(dropdownList);
            });
            
            // Keyboard navigation
            input.addEventListener('keydown', function(e) {
                const items = dropdownList.querySelectorAll('.dropdown-item:not(.no-results)');
                const highlighted = dropdownList.querySelector('.dropdown-item.highlighted');
                
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    if (highlighted) {
                        highlighted.classList.remove('highlighted');
                        const next = highlighted.nextElementSibling;
                        if (next && !next.classList.contains('no-results')) {
                            next.classList.add('highlighted');
                        } else if (items.length > 0) {
                            items[0].classList.add('highlighted');
                        }
                    } else if (items.length > 0) {
                        items[0].classList.add('highlighted');
                    }
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    if (highlighted) {
                        highlighted.classList.remove('highlighted');
                        const prev = highlighted.previousElementSibling;
                        if (prev && !prev.classList.contains('no-results')) {
                            prev.classList.add('highlighted');
                        } else if (items.length > 0) {
                            items[items.length - 1].classList.add('highlighted');
                        }
                    } else if (items.length > 0) {
                        items[items.length - 1].classList.add('highlighted');
                    }
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    if (highlighted && !highlighted.classList.contains('no-results')) {
                        selectOption(highlighted, input, hiddenInput, dropdownList);
                    }
                } else if (e.key === 'Escape') {
                    hideDropdown(dropdownList);
                }
            });
        }
        
        // Function to populate dropdown options
        function populateDropdownOptions(dropdownList, points) {
            dropdownList.innerHTML = '';
            
            // Get current selected security point for this dropdown
            const dropdown = dropdownList.closest('.searchable-dropdown');
            const hiddenValue = dropdown ? dropdown.querySelector('.security-point-value') : null;
            const currentSelectedId = hiddenValue ? hiddenValue.value : null;
            
            if (points && points.length > 0) {
                points.forEach(function(point) {
                    const item = document.createElement('div');
                    item.className = 'dropdown-item';
                    item.textContent = point.point_name;
                    item.setAttribute('data-value', point.id);
                    item.setAttribute('data-text', point.point_name);
                    
                    // Hide if this point is selected in another dropdown (but show if it's selected in current dropdown)
                    // Convert to string for consistent comparison
                    const pointId = String(point.id);
                    const currentId = String(currentSelectedId);
                    
                    if (pointId !== currentId && selectedSecurityPoints.has(pointId)) {
                        item.style.display = 'none';
                        console.log('🚫 Hiding already selected point:', point.point_name, '(ID:', pointId, ')');
                    }
                    
                    item.addEventListener('click', function() {
                        const input = dropdownList.parentElement.querySelector('.security-point-input');
                        const hiddenInput = dropdownList.parentElement.querySelector('.security-point-value');
                        selectOption(this, input, hiddenInput, dropdownList);
                    });
                    
                    dropdownList.appendChild(item);
                });
            } else {
                const noResults = document.createElement('div');
                noResults.className = 'dropdown-item no-results';
                noResults.textContent = 'لا توجد نتائج';
                dropdownList.appendChild(noResults);
            }
        }
        
        // Function to select an option
        function selectOption(item, input, hiddenInput, dropdownList) {
            const value = item.getAttribute('data-value');
            const text = item.getAttribute('data-text');
            
            console.log('🎯 Security point selected:', text);
            console.log('📋 Current selected security points before update:', Array.from(selectedSecurityPoints));
            
            // Check if this dropdown already had a selected security point and remove it from selected set
            const previousSecurityPointId = String(hiddenInput.value);
            const newSecurityPointId = String(value);
            
            if (previousSecurityPointId && previousSecurityPointId !== newSecurityPointId) {
                selectedSecurityPoints.delete(previousSecurityPointId);
            }
            
            // Add new security point to selected set
            selectedSecurityPoints.add(newSecurityPointId);
            
            input.value = text;
            hiddenInput.value = value;
            hideDropdown(dropdownList);
            
            // Remove any highlighted items
            dropdownList.querySelectorAll('.dropdown-item').forEach(i => i.classList.remove('highlighted'));
            
            console.log('📋 Updated selected security points:', Array.from(selectedSecurityPoints));
            
            // Update all other security point dropdowns to hide the selected point
            updateAllSecurityPointDropdowns();
        }
        
        // Function to show dropdown
        function showDropdown(dropdownList) {
            dropdownList.classList.add('show');
        }
        
        // Function to hide dropdown
        function hideDropdown(dropdownList) {
            dropdownList.classList.remove('show');
            dropdownList.querySelectorAll('.dropdown-item').forEach(i => i.classList.remove('highlighted'));
        }
        
        // Helper function to get point name by ID
        function getPointNameById(id) {
            const point = securityPoints.find(p => p.id == id);
            return point ? point.point_name : '';
        }

        // Old toggleEmployeeId function removed - now using handleAssignmentChange

        // Sync personnel names with hidden fields
        document.addEventListener('input', function(e) {
            if (e.target.name === 'personnel_names[]') {
                const entry = e.target.closest('.personnel-entry');
                const hiddenField = entry.querySelector('.personnel-name-hidden');
                if (hiddenField) {
                    hiddenField.value = e.target.value;
                }
            }
        });
        
        // Form validation
        document.getElementById('manpowerForm').addEventListener('submit', function(e) {
            const personnelNames = document.querySelectorAll('input[name="personnel_names[]"]');
            let hasValidNames = false;
            
            personnelNames.forEach(input => {
                if (input.value.trim() !== '') {
                    hasValidNames = true;
                }
            });
            
            if (!hasValidNames) {
                e.preventDefault();
                alert('يجب إدخال اسم فرد واحد على الأقل');
                return false;
            }
        });
        
        // Initialize employee ID fields on page load
        function initializeEmployeeIdFields() {
            const employeeIdFields = document.querySelectorAll('.employee-id-field');
            employeeIdFields.forEach(field => {
                field.style.backgroundColor = '#f5f5f5';
                field.setAttribute('placeholder', 'اختر نوع التعيين أولاً');
            });
        }

        // Initialize security points searchable dropdowns on page load
        function initializeSecurityPointsDropdowns() {
            // Only select security points dropdowns (not employee name dropdowns)
            const securityPointDropdowns = document.querySelectorAll('.searchable-dropdown:not(.name-dropdown)');
            
            securityPointDropdowns.forEach((dropdown, index) => {
                initializeSearchableDropdown(dropdown);
            });
        }
        
        // Initialize personnel counter and position listeners
        function initializePersonnelCounter() {
            // Add event listener for the initial position select
            const initialPositionSelect = document.querySelector('select[name="personnel_details[0][position]"]');
            if (initialPositionSelect) {
                initialPositionSelect.addEventListener('change', updatePersonnelCounter);
            }
            
            // Initialize counter display
            updatePersonnelCounter();
        }
        
        // Global event handler to close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.searchable-dropdown')) {
                const dropdownLists = document.querySelectorAll('.dropdown-list');
                dropdownLists.forEach(list => {
                    hideDropdown(list);
                });
            }
        });

        // Initialize
        updateRemoveButtons();
        initializeEmployeeIdFields();
        initializeSecurityPointsDropdowns();
        initializePersonnelCounter();
        initializeSelectedEmployees();
        initializeSelectedSecurityPoints();
    </script>

    <!-- API Client -->
    <script src="../assets/js/api-client.js?v=<?php echo time(); ?>"></script>
    
    <script>
        // Supervisor Dashboard with APIs
        class SupervisorDashboard {
            constructor() {
                this.currentUser = null;
                this.assignedProject = null;
                this.shifts = [];
                this.securityPoints = [];
                this.projectRequirements = null;
                this.init();
            }

            async init() {
                try {
                    await this.loadCurrentUser();
                    await this.loadData();
                    this.setupFormHandler();
                    this.updateFormDisplay();
                    this.loadRecentEntries();
                    
                    // Check if we're in edit mode
                    const urlParams = new URLSearchParams(window.location.search);
                    const editEntryId = urlParams.get('edit');
                    
                    if (editEntryId) {
                        await this.loadEntryForEdit(editEntryId);
                    } else {
                        // Set today's date only if not in edit mode
                        document.getElementById('entry_date').value = new Date().toISOString().split('T')[0];
                    }
                } catch (error) {
                    console.error('Dashboard initialization error:', error);
                    this.showAlert('خطأ في تحميل البيانات', 'danger');
                }
            }

            async loadEntryForEdit(entryId) {
                try {
                    // For now, just show an alert that edit mode is not fully implemented
                    this.showAlert('وضع التعديل قيد التطوير. يرجى إنشاء إدخال جديد.', 'info');
                    
                    // Clear the edit parameter from URL
                    const url = new URL(window.location);
                    url.searchParams.delete('edit');
                    window.history.replaceState({}, '', url);
                } catch (error) {
                    console.error('Error loading entry for edit:', error);
                    this.showAlert('خطأ في تحميل الإدخال للتعديل', 'danger');
                }
            }

            async loadCurrentUser() {
                console.log('🔄 Loading current user...');
                const response = await api.getCurrentUser();
                console.log('👤 getCurrentUser response:', response);
                
                if (response.success) {
                    this.currentUser = response.data;
                    console.log('✅ Current user loaded:', {
                        username: this.currentUser.username,
                        full_name: this.currentUser.full_name,
                        assigned_project_id: this.currentUser.assigned_project_id
                    });
                }
            }

            async loadData() {
                try {
                    // Load shifts
                    const shiftsResponse = await api.getShifts();
                    if (shiftsResponse.success) {
                        this.shifts = shiftsResponse.data;
                        this.populateShifts();
                    }

                    // Load assigned project data if user has one
                    if (this.currentUser.assigned_project_id) {
                        await this.loadAssignedProjectData();
                    } else {
                        // Load all projects if user is not assigned to specific project
                        const projectsResponse = await api.getProjects();
                        if (projectsResponse.success) {
                            this.populateProjects(projectsResponse.data);
                            document.getElementById('project-selection').style.display = 'block';
                        }
                    }
                } catch (error) {
                    console.error('Error loading data:', error);
                    this.showAlert('خطأ في تحميل البيانات', 'danger');
                }
            }

            async loadAssignedProjectData() {
                try {
                    // Get assigned project details
                    const projectsResponse = await api.getProjects();
                    
                    if (projectsResponse.success) {
                        this.assignedProject = projectsResponse.data.find(
                            p => p.id == this.currentUser.assigned_project_id
                        );
                        
                        if (this.assignedProject) {
                            document.getElementById('assigned_project_id').value = this.assignedProject.id;
                            // Update project card display
                            this.updateProjectCard();
                        }
                    }

                    // Load security points for assigned project
                    const securityResponse = await api.getSecurityPoints(this.currentUser.assigned_project_id);
                    
                    if (securityResponse.success) {
                        this.securityPoints = securityResponse.data;
                        // Update global security points for existing JavaScript
                        window.securityPoints = this.securityPoints;
                        console.log('✅ Loaded', window.securityPoints.length, 'security points for project', this.currentUser.assigned_project_id);
                        
                        this.initializeSecurityPointsDropdowns();
                    } else {
                        console.error('❌ Failed to load security points:', securityResponse.message);
                    }

                    // Update project requirements display if available
                    await this.updateProjectRequirements();

                } catch (error) {
                    console.error('Error loading assigned project data:', error);
                }
            }

            populateShifts() {
                const shiftSelect = document.getElementById('shift_id');
                shiftSelect.innerHTML = '<option value="">اختر الوردية</option>';
                
                this.shifts.forEach(shift => {
                    const option = document.createElement('option');
                    option.value = shift.id;
                    option.textContent = `${shift.shift_name} (${shift.start_time} - ${shift.end_time})`;
                    shiftSelect.appendChild(option);
                });
            }

            populateProjects(projects) {
                const projectSelect = document.getElementById('project_id');
                projectSelect.innerHTML = '<option value="">اختر المشروع</option>';
                
                projects.forEach(project => {
                    const option = document.createElement('option');
                    option.value = project.id;
                    option.textContent = project.project_name;
                    projectSelect.appendChild(option);
                });
            }

            async updateProjectRequirements() {
                const counterElement = document.querySelector('.personnel-counter');
                
                // Always show counter for supervisors and section heads
                if (counterElement) {
                    counterElement.style.display = 'block';
                }
                
                // If no assigned project, use general defaults and return
                if (!this.currentUser.assigned_project_id) {
                    this.projectRequirements = {
                        required_personnel: 10,
                        minimum_personnel: 5
                    };
                    
                    // Update global project requirements for existing JavaScript
                    window.projectRequirements = this.projectRequirements;
                    
                    // Update personnel counter with default requirements
                    updatePersonnelCounter();
                    return;
                }

                try {
                    // Get selected shift
                    const shiftSelect = document.getElementById('shift_id');
                    const selectedShift = shiftSelect ? shiftSelect.value : null;
                    
                    if (!selectedShift) {
                        // Set default requirements if no shift selected
                        this.projectRequirements = {
                            required_personnel: 10,
                            minimum_personnel: 5
                        };

                    } else {
                        // Fetch requirements from API
                        const response = await api.getProjectRequirements(this.currentUser.assigned_project_id, selectedShift);
                        if (response.success) {
                            this.projectRequirements = response.data;
                        } else {
                            // Fallback to defaults
                            this.projectRequirements = {
                                required_personnel: 10,
                                minimum_personnel: 5
                            };
                        }
                    }

                    // Update global project requirements for existing JavaScript
                    window.projectRequirements = this.projectRequirements;
                    
                    // Show counter if we have requirements
                    if (counterElement && this.projectRequirements) {
                        counterElement.style.display = 'block';
                    }

                    // Update personnel counter with new requirements
                    updatePersonnelCounter();

                } catch (error) {
                    console.error('Error loading project requirements:', error);
                    // Set default requirements on error
                    this.projectRequirements = {
                        required_personnel: 10,
                        minimum_personnel: 5
                    };
                    window.projectRequirements = this.projectRequirements;
                    
                    // Update personnel counter with default requirements
                    updatePersonnelCounter();
                }
            }

            updateProjectCard() {
                const projectCard = document.getElementById('project-card');
                const projectCode = document.getElementById('project-code');
                const projectName = document.getElementById('project-name');
                const projectLocation = document.getElementById('project-location');

                if (!this.assignedProject) {
                    // Hide project card if no assigned project
                    if (projectCard) {
                        projectCard.style.display = 'none';
                    }
                    return;
                }

                // Update project card elements
                if (projectCode) {
                    projectCode.textContent = this.assignedProject.project_code || '';
                }
                if (projectName) {
                    projectName.textContent = this.assignedProject.project_name || '';
                }
                if (projectLocation) {
                    projectLocation.textContent = this.assignedProject.location || '';
                }

                // Show project card
                if (projectCard) {
                    projectCard.style.display = 'block';
                }
            }

            initializeSecurityPointsDropdowns() {
                console.log('🔄 Re-initializing', window.securityPoints ? window.securityPoints.length : 0, 'security points...');
                
                // Re-initialize security points dropdowns with new data
                setTimeout(() => {
                    // Only select security points dropdowns (not employee name dropdowns)  
                    const securityPointDropdowns = document.querySelectorAll('.searchable-dropdown:not(.name-dropdown)');
                    
                    securityPointDropdowns.forEach((dropdown, index) => {
                        initializeSearchableDropdown(dropdown);
                    });
                    
                    // After initializing dropdowns, update selected security points and hide them
                    initializeSelectedSecurityPoints();
                    updateAllSecurityPointDropdowns();
                }, 100);
            }

            updateFormDisplay() {
                if (this.assignedProject) {
                    // Hide project selection for assigned supervisors
                    document.getElementById('project-selection').style.display = 'none';
                    
                    // Set the assigned project ID in the hidden field
                    const assignedProjectField = document.getElementById('assigned_project_id');
                    if (assignedProjectField && this.assignedProject.id) {
                        assignedProjectField.value = this.assignedProject.id;
                        // Remove required attribute from the visible project select
                        const projectSelect = document.getElementById('project_id');
                        if (projectSelect) {
                            projectSelect.removeAttribute('required');
                        }
                    }
                    
                    // Show project info in header
                    const projectInfo = document.querySelector('.project-card');
                    if (projectInfo) {
                        projectInfo.style.display = 'block';
                    }
                } else {
                    // Show project selection for non-assigned users
                    document.getElementById('project-selection').style.display = 'block';
                    
                    // Make sure the visible project select is required
                    const projectSelect = document.getElementById('project_id');
                    if (projectSelect) {
                        projectSelect.setAttribute('required', 'required');
                    }
                    
                    // Clear the hidden field
                    const assignedProjectField = document.getElementById('assigned_project_id');
                    if (assignedProjectField) {
                        assignedProjectField.value = '';
                    }
                }
            }

            setupFormHandler() {
                const form = document.getElementById('manpowerForm');
                form.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    await this.handleFormSubmit(form);
                });

                // Add listener for shift change to update requirements
                const shiftSelect = document.getElementById('shift_id');
                if (shiftSelect) {
                    shiftSelect.addEventListener('change', async () => {
                        await this.updateProjectRequirements();
                    });
                }
            }

            async handleFormSubmit(form) {
                const submitButton = form.querySelector('button[type="submit"]');
                
                if (!submitButton) {
                    return;
                }
                
                try {
                    // Show loading state
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<i class="fa fa-spinner fa-spin"></i> جاري الحفظ...';

                    // Safety timeout as backup
                    const safetyTimeout = setTimeout(() => {
                        if (submitButton && submitButton.disabled) {
                            submitButton.disabled = false;
                            submitButton.innerHTML = '<i class="fa fa-save"></i> حفظ البيانات';
                        }
                    }, 15000); // 15 seconds as final backup

                    // Prepare form data
                    const formData = new FormData(form);
                    const entryData = this.prepareEntryData(formData);

                    // Validate form
                    if (!this.validateForm(entryData)) {
                        clearTimeout(safetyTimeout);
                        return; // Will trigger finally block
                    }

                    // Submit via API
                    const response = await api.submitManpowerEntry(entryData);
                    
                    clearTimeout(safetyTimeout);
                    
                    if (response && response.success === true) {
                        this.showAlert('تم حفظ البيانات بنجاح ✅', 'success');
                        this.resetForm();
                        this.loadRecentEntries(); // Reload recent entries
                    } else {
                        this.showAlert(response.message || 'حدث خطأ أثناء حفظ البيانات', 'danger');
                    }

                } catch (error) {
                    this.showAlert('خطأ في إرسال البيانات', 'danger');
                } finally {
                    // Reset button state always
                    if (submitButton) {
                        submitButton.disabled = false;
                        submitButton.innerHTML = '<i class="fa fa-save"></i> حفظ البيانات';
                    }
                }
            }

            prepareEntryData(formData) {
                const entryData = {};
                
                // Basic form fields
                for (let [key, value] of formData.entries()) {
                    if (key === 'personnel_names[]') {
                        if (!entryData.personnel_names) entryData.personnel_names = [];
                        if (value.trim()) entryData.personnel_names.push(value.trim());
                    } else if (key.startsWith('personnel_details[')) {
                        if (!entryData.personnel_details) entryData.personnel_details = [];
                        // Handle nested personnel details structure
                        // This would need more complex parsing
                    } else {
                        entryData[key] = value;
                    }
                }

                // Process personnel details properly
                entryData.personnel_details = this.extractPersonnelDetails();
                entryData.total_personnel = entryData.personnel_names ? entryData.personnel_names.length : 0;

                return entryData;
            }

            extractPersonnelDetails() {
                const details = [];
                const entries = document.querySelectorAll('.personnel-entry');
                
                entries.forEach((entry, index) => {
                    const nameInput = entry.querySelector('input[name="personnel_names[]"]');
                    if (nameInput && nameInput.value.trim()) {
                        const detail = {
                            name: nameInput.value.trim(),
                            employee_id: entry.querySelector(`input[name*="employee_id"]`)?.value || '',
                            assignment_type: entry.querySelector(`select[name*="assignment_type"]`)?.value || '',
                            position: entry.querySelector(`select[name*="position"]`)?.value || '',
                            security_point_id: entry.querySelector(`input[name*="security_point_id"]`)?.value || '',
                            attendance_status: entry.querySelector(`select[name*="attendance_status"]`)?.value || 'present',
                            notes: entry.querySelector(`input[name*="notes"]`)?.value || ''
                        };
                        details.push(detail);
                    }
                });

                return details;
            }

            validateForm(entryData) {
                const errors = [];

                // Check for required fields - only if project selection is visible
                const projectSelectionVisible = document.getElementById('project-selection').style.display !== 'none';
                if (projectSelectionVisible && !entryData.project_id) {
                    errors.push('يجب اختيار المشروع');
                } else if (!projectSelectionVisible) {
                    // For assigned supervisors, use the hidden field value
                    const assignedProjectField = document.getElementById('assigned_project_id');
                    if (!assignedProjectField || !assignedProjectField.value) {
                        errors.push('خطأ في تحديد المشروع المخصص');
                    } else {
                        // Set project_id from the hidden field for assigned supervisors
                        entryData.project_id = assignedProjectField.value;
                    }
                }

                if (!entryData.shift_id) {
                    errors.push('يجب اختيار الوردية');
                }

                if (!entryData.entry_date) {
                    errors.push('يجب تحديد تاريخ الإدخال');
                }

                if (!entryData.personnel_names || entryData.personnel_names.length === 0) {
                    errors.push('يجب إدخال اسم فرد واحد على الأقل');
                }

                if (errors.length > 0) {
                    this.showAlert(errors.join('<br>'), 'danger');
                    return false;
                }

                return true;
            }

            resetForm() {
                document.getElementById('manpowerForm').reset();
                document.getElementById('entry_date').value = new Date().toISOString().split('T')[0];
                
                // Reset personnel container to single entry
                const container = document.getElementById('personnelContainer');
                const entries = container.querySelectorAll('.personnel-entry');
                entries.forEach((entry, index) => {
                    if (index > 0) entry.remove();
                });
                
                // Reset first entry
                const firstEntry = container.querySelector('.personnel-entry');
                if (firstEntry) {
                    firstEntry.querySelectorAll('input').forEach(input => input.value = '');
                    firstEntry.querySelectorAll('select').forEach(select => select.value = '');
                }
                
                updateRemoveButtons();
                updatePersonnelCounter();
                this.clearAlerts();
            }

            async loadRecentEntries() {
                const container = document.getElementById('recent-entries-container');
                if (!container) return;
                
                try {
                    const response = await api.getRecentEntries(5);
                    
                    if (response && response.success) {
                        this.renderRecentEntries(response.data || []);
                    } else {
                        container.innerHTML = '<p class="text-muted"><i class="fa fa-info-circle"></i> لا توجد إدخالات سابقة</p>';
                    }
                } catch (error) {
                    console.warn('Could not load recent entries:', error);
                    // Show a simple message without alarming the user
                    container.innerHTML = '<p class="text-muted"><i class="fa fa-refresh"></i> انقر <a href="#" onclick="window.supervisorDashboard.loadRecentEntries(); return false;" style="color: #007bff;">هنا</a> لإعادة التحميل</p>';
                }
            }

            renderRecentEntries(entries) {
                const container = document.getElementById('recent-entries-container');
                if (!container) return;

                if (!entries || entries.length === 0) {
                    container.innerHTML = '<p class="text-muted">لا توجد إدخالات سابقة</p>';
                    return;
                }

                let html = '';
                entries.slice(0, 5).forEach(entry => {
                    const statusBadge = this.getStatusBadge(entry.status || entry.approval_status || 'pending');
                    const entryDate = entry.entry_date_formatted || entry.entry_date || '';
                    const shiftName = entry.shift_name || 'غير محدد';
                    const totalPersonnel = entry.total_personnel || 0;
                    
                    html += `
                        <div class="entry-item">
                            <div class="entry-date">
                                <i class="fa fa-calendar"></i>
                                ${entryDate}
                            </div>
                            <div class="entry-shift">${shiftName}</div>
                            <div class="entry-personnel">
                                <i class="fa fa-users"></i>
                                ${totalPersonnel} أفراد
                            </div>
                            <div class="entry-status">${statusBadge}</div>
                        </div>
                        <hr>
                    `;
                });

                container.innerHTML = html;
            }

            getStatusBadge(status) {
                const badges = {
                    'pending': '<span class="label label-warning">في الانتظار</span>',
                    'approved': '<span class="label label-success">معتمد</span>',
                    'rejected': '<span class="label label-danger">مرفوض</span>',
                    'needs_revision': '<span class="label label-info">يحتاج مراجعة</span>'
                };
                return badges[status] || `<span class="label label-default">${status}</span>`;
            }

            showAlert(message, type = 'info') {
                const alertContainer = document.getElementById('alert-container');
                const alertClass = type === 'danger' ? 'alert-danger' : 
                                 type === 'success' ? 'alert-success' : 
                                 type === 'warning' ? 'alert-warning' : 'alert-info';

                const alertHTML = `
                    <div class="alert ${alertClass} alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fa ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
                        ${message}
                    </div>
                `;

                alertContainer.innerHTML = alertHTML;

                // Auto-hide success messages after 5 seconds
                if (type === 'success') {
                    setTimeout(() => {
                        this.clearAlerts();
                    }, 5000);
                }

                // Scroll to top to show alert
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            clearAlerts() {
                document.getElementById('alert-container').innerHTML = '';
            }

            // New methods for handling employee selection
            async loadEmployees(projectId, shiftId) {
                try {
                    const url = `../backend/get_employees.php?project_id=${projectId}&shift_id=${shiftId}`;
                    console.log('🔍 Fetching employees from:', url);
                    
                    const response = await fetch(url);
                    console.log('📡 Response status:', response.status);
                    
                    const data = await response.json();
                    console.log('📋 API Response:', data);
                    
                    if (data.success) {
                        console.log('✅ Employees loaded successfully:', data.data.length, 'employees');
                        return data.data;
                    } else {
                        console.warn('⚠️ Error loading employees:', data.message);
                        return [];
                    }
                } catch (error) {
                    console.error('❌ Error loading employees:', error);
                    return [];
                }
            }

            async updateEmployeeDropdowns() {
                const shiftSelect = document.getElementById('shift_id');
                
                // Check if shift is selected and user has assigned project
                if (!shiftSelect.value || !this.currentUser || !this.currentUser.assigned_project_id) {
                    console.log('Missing shift or assigned project:', {
                        shift: shiftSelect.value,
                        currentUser: this.currentUser,
                        assigned_project_id: this.currentUser?.assigned_project_id
                    });
                    return;
                }
                
                console.log('🚀 Loading employees for project:', this.currentUser.assigned_project_id, 'shift:', shiftSelect.value);
                const employees = await this.loadEmployees(this.currentUser.assigned_project_id, shiftSelect.value);
                
                const allNameDropdowns = document.querySelectorAll('.name-dropdown');
                console.log('🎯 Updating', allNameDropdowns.length, 'employee dropdowns with', employees.length, 'employees');
                
                allNameDropdowns.forEach((dropdown, index) => {
                    
                    const dropdownList = dropdown.querySelector('.dropdown-list');
                    if (!dropdownList) {
                        console.warn(`⚠️ No dropdown-list found in dropdown ${index + 1}`);
                        return;
                    }
                    
                    // Clear existing options
                    dropdownList.innerHTML = '';
                    
                    // Add employee options
                    employees.forEach((employee, empIndex) => {
                        const option = document.createElement('div');
                        option.className = 'dropdown-option';
                        option.textContent = employee.name;
                        option.dataset.value = employee.id;
                        option.dataset.name = employee.name;
                        option.dataset.codeNumber = employee.code_number;
                        option.dataset.position = employee.position;
                        
                        // Add click handler for employee selection
                        option.addEventListener('click', () => {
                            handleEmployeeSelection(dropdown, employee);
                        });
                        
                        dropdownList.appendChild(option);
                        

                    });
                    
                                        // Initialize searchable functionality if not already initialized
                    if (!dropdown.classList.contains('initialized')) {
                        initializeEmployeeSearchableDropdown(dropdown);
                        dropdown.classList.add('initialized');
                    }
                    
 
                });
                
                // After updating all dropdowns, initialize selected employees and hide them
                initializeSelectedEmployees();
                updateAllEmployeeDropdowns();
            }
        }

        // Functions for handling employee selection
        function handleAssignmentChange(select, index) {
            const entry = select.closest('.personnel-entry');
            const nameInput = entry.querySelector('.name-input');
            const nameDropdown = entry.querySelector('.name-dropdown');
            const employeeIdField = entry.querySelector('.employee-id-field');
            const positionSelect = entry.querySelector('.position-select');
            
            // Clear all fields first
            if (nameInput) nameInput.value = '';
            if (employeeIdField) employeeIdField.value = '';
            
            // Clear searchable dropdown and remove from selected employees
            if (nameDropdown) {
                const searchInput = nameDropdown.querySelector('.employee-name-input');
                const hiddenNameValue = nameDropdown.querySelector('.employee-name-value');
                const hiddenIdValue = nameDropdown.querySelector('.employee-id-value');
                
                // Remove previously selected employee from the set
                if (hiddenIdValue && hiddenIdValue.value) {
                    selectedEmployees.delete(hiddenIdValue.value);
                }
                
                if (searchInput) searchInput.value = '';
                if (hiddenNameValue) hiddenNameValue.value = '';
                if (hiddenIdValue) hiddenIdValue.value = '';
            }
            
            if (select.value === 'company_management') {
                // Show searchable dropdown, hide input
                if (nameInput) {
                    nameInput.style.display = 'none';
                    nameInput.required = false;
                }
                if (nameDropdown) {
                    nameDropdown.style.display = 'block';
                    const searchInput = nameDropdown.querySelector('.employee-name-input');
                    if (searchInput) searchInput.required = true;
                }
                
                if (employeeIdField) {
                    employeeIdField.disabled = false;
                    employeeIdField.style.backgroundColor = '';
                }
                
                // Load employees from user's assigned project
                if (window.supervisorDashboard) {
                    window.supervisorDashboard.updateEmployeeDropdowns();
                }
            } else if (select.value === 'external_assignment') {
                // Show input, hide searchable dropdown
                if (nameInput) {
                    nameInput.style.display = 'block';
                    nameInput.required = true;
                }
                if (nameDropdown) {
                    nameDropdown.style.display = 'none';
                    const searchInput = nameDropdown.querySelector('.employee-name-input');
                    if (searchInput) searchInput.required = false;
                }
                
                if (employeeIdField) {
                    employeeIdField.disabled = true;
                    employeeIdField.value = '';
                    employeeIdField.style.backgroundColor = '#f5f5f5';
                }
                
                // Set position to "فرد امن" for external assignment
                if (positionSelect) {
                    positionSelect.value = 'فرد امن';
                }
                

            } else {
                // Reset to default - show input, hide searchable dropdown
                if (nameInput) {
                    nameInput.style.display = 'block';
                    nameInput.required = true;
                }
                if (nameDropdown) {
                    nameDropdown.style.display = 'none';
                    const searchInput = nameDropdown.querySelector('.employee-name-input');
                    if (searchInput) searchInput.required = false;
                }
                
                if (employeeIdField) {
                    employeeIdField.disabled = true;
                    employeeIdField.value = '';
                    employeeIdField.style.backgroundColor = '#f5f5f5';
                }
                

            }
            
            // Update all dropdowns to reflect the current selected items
            updateAllEmployeeDropdowns();
            updateAllSecurityPointDropdowns();
        }
        
        // Initialize selected employees set based on current form state
        function initializeSelectedEmployees() {
            selectedEmployees.clear(); // Clear any existing data
            
            const allNameDropdowns = document.querySelectorAll('.name-dropdown');
            allNameDropdowns.forEach(dropdown => {
                const hiddenIdValue = dropdown.querySelector('.employee-id-value');
                if (hiddenIdValue && hiddenIdValue.value) {
                    selectedEmployees.add(hiddenIdValue.value);
                }
            });
            
            // Initialized selected employees based on current form state
        }
        
        // Initialize selected security points set based on current form state
        function initializeSelectedSecurityPoints() {
            selectedSecurityPoints.clear(); // Clear any existing data
            
            const allSecurityPointDropdowns = document.querySelectorAll('.searchable-dropdown:not(.name-dropdown)');
            allSecurityPointDropdowns.forEach(dropdown => {
                const hiddenValue = dropdown.querySelector('.security-point-value');
                if (hiddenValue && hiddenValue.value) {
                    selectedSecurityPoints.add(String(hiddenValue.value));
                }
            });
            
            if (selectedSecurityPoints.size > 0) {
                console.log('🔄 Initialized selected security points:', Array.from(selectedSecurityPoints));
            }
        }

        // Handle employee selection from searchable dropdown
        function handleEmployeeSelection(dropdown, employee) {
            const entry = dropdown.closest('.personnel-entry');
            const searchInput = dropdown.querySelector('.employee-name-input');
            const hiddenNameValue = dropdown.querySelector('.employee-name-value');
            const hiddenIdValue = dropdown.querySelector('.employee-id-value');
            const employeeIdField = entry.querySelector('.employee-id-field');
            const positionSelect = entry.querySelector('.position-select');
            const dropdownList = dropdown.querySelector('.dropdown-list');
            
            console.log('🎯 Employee selected:', employee.name);
            
            // Check if this dropdown already had a selected employee and remove it from selected set
            const previousEmployeeId = hiddenIdValue ? hiddenIdValue.value : null;
            if (previousEmployeeId && previousEmployeeId !== employee.id) {
                selectedEmployees.delete(previousEmployeeId);
            }
            
            // Add new employee to selected set
            selectedEmployees.add(employee.id);
            
            // Set values
            if (searchInput) searchInput.value = employee.name;
            if (hiddenNameValue) hiddenNameValue.value = employee.name;
            if (hiddenIdValue) hiddenIdValue.value = employee.id;
            if (employeeIdField) employeeIdField.value = employee.code_number || '';
            if (positionSelect && employee.position) {
                positionSelect.value = employee.position;
            }
            
            // Hide dropdown list
            if (dropdownList) {
                dropdownList.style.display = 'none';
            }
            
            // Update all other dropdowns to hide the selected employee
            updateAllEmployeeDropdowns();
            
            console.log('✅ Employee data filled:', {
                name: employee.name,
                id: employee.id,
                code_number: employee.code_number,
                position: employee.position
            });
        }

        // Initialize searchable dropdown functionality
        function initializeEmployeeSearchableDropdown(dropdown) {
            const searchInput = dropdown.querySelector('.employee-name-input');
            const dropdownList = dropdown.querySelector('.dropdown-list');
            const dropdownArrow = dropdown.querySelector('.dropdown-arrow');
            
            if (!searchInput || !dropdownList) return;
            
            // Show/hide dropdown on input focus
            searchInput.addEventListener('focus', () => {
                dropdownList.style.display = 'block';
            });
            
            // Search functionality
            searchInput.addEventListener('input', (e) => {
                const searchValue = e.target.value.toLowerCase();
                const options = dropdownList.querySelectorAll('.dropdown-option');
                
                options.forEach(option => {
                    const text = option.textContent.toLowerCase();
                    if (text.includes(searchValue)) {
                        option.style.display = 'block';
                    } else {
                        option.style.display = 'none';
                    }
                });
                
                dropdownList.style.display = 'block';
            });
            
            // Toggle dropdown on arrow click
            if (dropdownArrow) {
                dropdownArrow.addEventListener('click', () => {
                    const isVisible = dropdownList.style.display === 'block';
                    dropdownList.style.display = isVisible ? 'none' : 'block';
                });
            }
            
            // Hide dropdown when clicking outside
            document.addEventListener('click', (e) => {
                if (!dropdown.contains(e.target)) {
                    dropdownList.style.display = 'none';
                }
            });
            
            console.log('🔧 Initialized searchable dropdown for employee names');
        }
        
        // Update all employee dropdowns to hide selected employees
        function updateAllEmployeeDropdowns() {
            const allNameDropdowns = document.querySelectorAll('.name-dropdown');
            
            allNameDropdowns.forEach(dropdown => {
                const dropdownList = dropdown.querySelector('.dropdown-list');
                if (!dropdownList) return;
                
                // Get current selected employee for this dropdown
                const hiddenIdValue = dropdown.querySelector('.employee-id-value');
                const currentSelectedId = hiddenIdValue ? hiddenIdValue.value : null;
                
                // Show/hide options based on selection status
                const options = dropdownList.querySelectorAll('.dropdown-option');
                options.forEach(option => {
                    const employeeId = option.dataset.value;
                    
                    // Show if it's the current dropdown's selected employee, or if it's not selected elsewhere
                    if (employeeId === currentSelectedId || !selectedEmployees.has(employeeId)) {
                        option.style.display = 'block';
                    } else {
                        option.style.display = 'none';
                    }
                });
            });
            
            // Updated all employee dropdowns to hide selected employees
        }
        
        // Update all security point dropdowns to hide selected security points
        function updateAllSecurityPointDropdowns() {
            const allSecurityPointDropdowns = document.querySelectorAll('.searchable-dropdown:not(.name-dropdown)');
            
            allSecurityPointDropdowns.forEach(dropdown => {
                const dropdownList = dropdown.querySelector('.dropdown-list');
                if (!dropdownList) return;
                
                // Get current selected security point for this dropdown
                const hiddenValue = dropdown.querySelector('.security-point-value');
                const currentSelectedId = hiddenValue ? String(hiddenValue.value) : null;
                
                // Show/hide options based on selection status
                const options = dropdownList.querySelectorAll('.dropdown-item');
                options.forEach(option => {
                    const securityPointId = String(option.getAttribute('data-value'));
                    
                    // Show if it's the current dropdown's selected security point, or if it's not selected elsewhere
                    if (securityPointId === currentSelectedId || !selectedSecurityPoints.has(securityPointId)) {
                        option.style.display = 'block';
                    } else {
                        option.style.display = 'none';
                    }
                });
            });
            
            // Updated all security point dropdowns to hide selected security points
        }

        // Initialize when DOM is ready and API client is available
        document.addEventListener('DOMContentLoaded', () => {
            // Initialize remove buttons display immediately
            updateRemoveButtons();
            
            // Show loading message immediately
            const container = document.getElementById('recent-entries-container');
            if (container) {
                container.innerHTML = '<p class="text-muted"><i class="fa fa-spinner fa-spin"></i> جاري تحميل الإدخالات...</p>';
            }
            
            // Set initial state for all personnel entries
            document.querySelectorAll('.personnel-entry').forEach(entry => {
                const nameInput = entry.querySelector('.name-input');
                const nameDropdown = entry.querySelector('.name-dropdown');
                const employeeIdField = entry.querySelector('.employee-id-field');
                
                if (nameInput && nameDropdown && employeeIdField) {
                    // Default state: show input, hide searchable dropdown
                    nameInput.style.display = 'block';
                    nameInput.required = true;
                    nameDropdown.style.display = 'none';
                    
                    const searchInput = nameDropdown.querySelector('.employee-name-input');
                    if (searchInput) searchInput.required = false;
                    
                    employeeIdField.disabled = true;
                    employeeIdField.style.backgroundColor = '#f5f5f5';
                }
            });

            // Add event listeners for shift changes (project comes from user's assignment)
            const shiftSelect = document.getElementById('shift_id');
            
            if (shiftSelect) {
                shiftSelect.addEventListener('change', () => {
                    if (window.supervisorDashboard && shiftSelect.value) {
                        console.log('Shift changed to:', shiftSelect.value);
                        window.supervisorDashboard.updateEmployeeDropdowns();
                    }
                });
            }
            
            // Check if API client is available and initialize
            function initializeDashboard() {
                if (window.api) {
                    console.log('API client found, initializing dashboard...');
                    window.supervisorDashboard = new SupervisorDashboard();
                } else {
                    console.log('API client not ready, waiting...');
                    setTimeout(initializeDashboard, 100);
                }
            }
            
            // Start checking after a short delay
            setTimeout(initializeDashboard, 200);
        });
    </script>
