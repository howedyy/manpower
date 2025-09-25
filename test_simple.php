<?php
require_once '../includes/auth.php';
requireRole(['supervisor', 'section_head', 'director']);
$current_user = getCurrentUser();
?>

<?php include '../header.php'; ?>

<style>
    .test-content {
        background: #ffeb3b;
        padding: 30px;
        margin: 30px;
        border: 3px solid #ff5722;
        border-radius: 10px;
        text-align: center;
    }
</style>

<div class="container" style="margin-top: 100px;">
    <div class="test-content">
        <h1>🎯 TEST PAGE</h1>
        <h2>مرحباً <?php echo htmlspecialchars($current_user['full_name']); ?></h2>
        <p><strong>If you can see this, the header and content are working!</strong></p>
        <p>الآن جرب الـ dropdowns في الـ navbar فوق ↑</p>
        
        <div style="background: white; padding: 20px; margin: 20px 0; border-radius: 5px;">
            <h3>Test Content Below:</h3>
            <ul style="text-align: right;">
                <li>الـ navbar شغال؟</li>
                <li>الـ dropdowns بتفتح؟</li>
                <li>المحتوى ظاهر؟</li>
                <li>الـ styling شغال؟</li>
            </ul>
        </div>
        
        <a href="supervisor_dashboard.php" class="btn btn-primary">
            🔙 العودة لـ supervisor dashboard
        </a>
    </div>
</div> 