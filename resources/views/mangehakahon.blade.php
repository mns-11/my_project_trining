<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الهاكاثونات</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #197e3a;
            --secondary-color: #0b461f;
            --dark-color: #1c4028;
            --light-color: #f9fafb;
            --text-color: #374151;
            --border-color: #e5e7eb;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --success-color: #10b981;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--light-color);
            color: var(--text-color);
            line-height: 1.6;
        }

        /* الهيدر */
        .dashboard-header {
            background-color: var(--dark-color);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo i {
            font-size: 1.2rem;
        }

        .user-controls {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .settings-btn {
            background: none;
            border: none;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .settings-btn:hover {
            transform: rotate(90deg);
        }

        /* السايدبار */
        .sidebar {
            width: 250px;
            background-color: var(--dark-color);
            color: white;
            height: calc(100vh - 60px);
            position: fixed;
            top: 60px;
            right: 0;
            transition: all 0.3s;
            overflow-y: auto;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            transition: all 0.3s;
            border-right: 3px solid transparent;
        }

        .sidebar-menu a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            padding-right: 25px;
            border-right-color: var(--primary-color);
        }

        .sidebar-menu a i {
            margin-left: 10px;
            width: 20px;
            text-align: center;
        }

        .sidebar-menu a.active {
            background-color: var(--primary-color);
            border-right-color: white;
        }

        /* المحتوى الرئيسي */
        .main-content {
            margin-right: 250px;
            margin-top: 60px;
            padding: 25px;
            transition: all 0.3s;
        }

        /* أنماط صفحة الهاكاثونات */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .page-header h1 {
            font-size: 1.8rem;
            color: var(--dark-color);
        }

        .table-container {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow-x: auto;
            margin-bottom: 30px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .data-table th, .data-table td {
            padding: 12px 15px;
            text-align: right;
            border-bottom: 1px solid var(--border-color);
        }

        .data-table th {
            background-color: #f8fafc;
            font-weight: 600;
            color: var(--dark-color);
            position: sticky;
            top: 0;
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .data-table tr:hover td {
            background-color: #f8fafc;
        }

        .hackathon-img {
            width: 80px;
            height: 50px;
            object-fit: cover;
            border-radius: 4px;
            transition: transform 0.3s;
        }

        .hackathon-img:hover {
            transform: scale(1.5);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            z-index: 10;
            position: relative;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
            min-width: 70px;
            text-align: center;
        }

        .status-active {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-upcoming {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-completed {
            background-color: #e5e7eb;
            color: #374151;
        }

        .btn {
            padding: 8px 16px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s;
        }

        .btn i {
            font-size: 12px;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
        }

        .btn-edit {
            background-color: #3b82f6;
            color: white;
        }

        .btn-edit:hover {
            background-color: #2563eb;
            transform: translateY(-2px);
        }

        .btn-danger {
            background-color: var(--danger-color);
            color: white;
        }

        .btn-danger:hover {
            background-color: #dc2626;
            transform: translateY(-2px);
        }

        .btn-cancel {
            background-color: #e5e7eb;
            color: #4b5563;
        }

        .btn-cancel:hover {
            background-color: #d1d5db;
        }

        .action-btns {
            display: flex;
            gap: 8px;
        }

        /* أنماط المودال */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(3px);
        }

        .modal-content {
            background: white;
            border-radius: 10px;
            width: 90%;
            max-width: 700px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            animation: modalFadeIn 0.3s ease-out;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .modal-header h3 {
            font-size: 1.5rem;
            color: var(--dark-color);
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #6b7280;
            transition: color 0.3s;
        }

        .close-btn:hover {
            color: var(--danger-color);
        }

        .hackathon-form {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-color);
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            transition: border-color 0.3s, box-shadow 0.3s;
            font-size: 14px;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(25, 126, 58, 0.1);
            outline: none;
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid var(--border-color);
        }

        .image-upload {
            margin-top: 10px;
        }

        .image-preview {
            width: 150px;
            height: 100px;
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-top: 15px;
            position: relative;
            transition: border-color 0.3s;
        }

        .image-preview:hover {
            border-color: var(--primary-color);
        }

        .image-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .image-preview span {
            color: #9ca3af;
            font-size: 14px;
        }

        .file-input {
            display: none;
        }

        .file-label {
            display: inline-block;
            padding: 8px 16px;
            background-color: #f3f4f6;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s;
            font-size: 14px;
            margin-top: 10px;
        }

        .file-label:hover {
            background-color: #e5e7eb;
        }

        /* التنبيهات */
        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .alert-danger {
            background-color: #fee2e2;
            color: #b91c1c;
            border-left: 4px solid #ef4444;
        }

        .alert i {
            font-size: 18px;
        }

        /* التكيف مع الشاشات الصغيرة */
        @media (max-width: 992px) {
            .sidebar {
                right: -250px;
            }
            
            .sidebar.active {
                right: 0;
            }
            
            .main-content {
                margin-right: 0;
            }
            
            .menu-toggle {
                display: block;
            }
        }

        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        /* تأثيرات إضافية */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .shake {
            animation: shake 0.5s;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-5px); }
            40%, 80% { transform: translateX(5px); }
        }
    </style>
</head>
<body>
    <!-- الهيدر -->
    <header class="dashboard-header">
        <div class="logo">
            <i class="fas fa-laptop-code"></i>
            <span>إدارة الهاكاثونات</span>
        </div>
        <div class="user-controls">
            <button class="settings-btn">
                <i class="fas fa-cog"></i>
            </button>
            <div class="user-avatar">مد</div>
        </div>
    </header>

    <!-- السايدبار -->
    <aside class="sidebar">
        <nav class="sidebar-menu">
            <a href="indexdashborad" class="active"><i class="fas fa-tachometer-alt"></i> الرئيسية</a>
            <a href="mangehakahon"><i class="fas fa-laptop-code"></i> الهاكاثونات</a>
            <a href="mangeteam"><i class="fas fa-users"></i> الأعضاء</a>
            <a href="login"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
        </nav>
    </aside>

    <!-- المحتوى الرئيسي -->
    <main class="main-content">
        <div class="page-header">
            <h1><i class="fas fa-laptop-code"></i> إدارة الهاكاثونات</h1>
            <button class="btn btn-primary" onclick="openAddHackathonModal()">
                <i class="fas fa-plus"></i> إضافة هاكاثون جديد
            </button>
        </div>
        
        <!-- رسالة نجاح (مثال) -->
        <div class="alert alert-success fade-in" style="display: none;" id="successAlert">
            <i class="fas fa-check-circle"></i>
            <span id="successMessage">تم حفظ الهاكاثون بنجاح</span>
        </div>
        
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>الصورة</th>
                        <th>العنوان</th>
                        <th>النوع</th>
                        <th>التاريخ</th>
                        <th>المكان</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody id="hackathonTableBody">
                    <!-- سيتم ملؤه بالبيانات من الجافاسكريبت -->
                </tbody>
            </table>
        </div>

        <!-- مودال إضافة/تعديل هاكاثون -->
        <div id="hackathonModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 id="modalTitle">إضافة هاكاثون جديد</h3>
                    <button class="close-btn" onclick="closeHackathonModal()">&times;</button>
                </div>
                <form class="hackathon-form" id="hackathonForm" onsubmit="saveHackathon(event)">
                    <input type="hidden" id="editIndex">
                    
                    <div class="form-group">
                        <label for="hackathonTitle">عنوان الهاكاثون *</label>
                        <input type="text" id="hackathonTitle" required placeholder="أدخل عنوان الهاكاثون">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="hackathonType">نوع الهاكاثون *</label>
                            <select id="hackathonType" required>
                                <option value="">اختر النوع</option>
                                <option value="tech">تقني</option>
                                <option value="health">صحي</option>
                                <option value="social">اجتماعي</option>
                                <option value="education">تعليمي</option>
                                <option value="finance">مالي</option>
                                <option value="environment">بيئي</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="hackathonStatus">الحالة *</label>
                            <select id="hackathonStatus" required>
                                <option value="">اختر الحالة</option>
                                <option value="active">نشط</option>
                                <option value="upcoming">قادم</option>
                                <option value="completed">منتهي</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="hackathonDate">التاريخ *</label>
                            <input type="date" id="hackathonDate" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="hackathonLocation">المكان *</label>
                            <input type="text" id="hackathonLocation" required placeholder="أدخل مكان الهاكاثون">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="hackathonImage">صورة الهاكاثون</label>
                        <input type="file" id="hackathonImage" class="file-input" accept="image/*" onchange="previewImage(this)">
                        <label for="hackathonImage" class="file-label">
                            <i class="fas fa-upload"></i> اختر صورة
                        </label>
                        <div class="image-preview">
                            <span>لا توجد صورة مختارة</span>
                            <img id="imagePreview" style="display: none;">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="hackathonDescription">وصف الهاكاثون</label>
                        <textarea id="hackathonDescription" placeholder="أدخل وصفًا للهاكاثون"></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-cancel" onclick="closeHackathonModal()">إلغاء</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> حفظ الهاكاثون
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        // بيانات الهاكاثونات (يمكن استبدالها بقاعدة بيانات)
        let hackathons = [
            {
                id: 1,
                title: "هاكاثون الصحة الرقمية",
                type: "health",
                date: "2023-10-15",
                location: "الرياض",
                status: "active",
                image: "https://source.unsplash.com/random/300x200/?health,technology",
                description: "هاكاثون يهدف إلى تطوير حلول رقمية لمشاكل القطاع الصحي"
            },
            {
                id: 2,
                title: "هاكاثون الذكاء الاصطناعي",
                type: "tech",
                date: "2023-11-20",
                location: "جدة",
                status: "upcoming",
                image: "https://source.unsplash.com/random/300x200/?ai,technology",
                description: "هاكاثون يركز على تطبيقات الذكاء الاصطناعي في مختلف المجالات"
            },
            {
                id: 3,
                title: "هاكاثون الاستدامة البيئية",
                type: "environment",
                date: "2023-09-05",
                location: "الدمام",
                status: "completed",
                image: "https://source.unsplash.com/random/300x200/?environment,sustainability",
                description: "هاكاثون للبحث عن حلول تكنولوجية لمشاكل البيئة والاستدامة"
            }
        ];

        // تهيئة الجدول عند تحميل الصفحة
        document.addEventListener('DOMContentLoaded', function() {
            renderHackathonTable();
        });

        // عرض بيانات الهاكاثونات في الجدول
        function renderHackathonTable() {
            const tableBody = document.getElementById('hackathonTableBody');
            tableBody.innerHTML = '';
            
            hackathons.forEach((hackathon, index) => {
                const row = document.createElement('tr');
                row.className = 'fade-in';
                
                row.innerHTML = `
                    <td><img src="${hackathon.image}" alt="${hackathon.title}" class="hackathon-img"></td>
                    <td>${hackathon.title}</td>
                    <td>${getTypeText(hackathon.type)}</td>
                    <td>${formatDateForDisplay(hackathon.date)}</td>
                    <td>${hackathon.location}</td>
                    <td><span class="status-badge ${getStatusClass(hackathon.status)}">${getStatusText(hackathon.status)}</span></td>
                    <td class="action-btns">
                        <button class="btn btn-edit" onclick="editHackathon(${hackathon.id})">
                            <i class="fas fa-edit"></i> تعديل
                        </button>
                        <button class="btn btn-danger" onclick="confirmDeleteHackathon(${hackathon.id})">
                            <i class="fas fa-trash"></i> حذف
                        </button>
                    </td>
                `;
                
                tableBody.appendChild(row);
            });
        }

        // وظائف إدارة المودال
        function openAddHackathonModal() {
            document.getElementById('modalTitle').textContent = 'إضافة هاكاثون جديد';
            document.getElementById('editIndex').value = '';
            document.getElementById('hackathonForm').reset();
            document.getElementById('imagePreview').style.display = 'none';
            document.querySelector('.image-preview span').style.display = 'block';
            document.getElementById('hackathonModal').style.display = 'flex';
        }
        
        function closeHackathonModal() {
            document.getElementById('hackathonModal').style.display = 'none';
        }

        // معاينة الصورة قبل الرفع
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const previewSpan = document.querySelector('.image-preview span');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    previewSpan.style.display = 'none';
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }

        // تحرير هاكاثون موجود
        function editHackathon(id) {
            const hackathon = hackathons.find(h => h.id === id);
            if (!hackathon) return;
            
            document.getElementById('modalTitle').textContent = 'تعديل الهاكاثون';
            document.getElementById('editIndex').value = hackathon.id;
            document.getElementById('hackathonTitle').value = hackathon.title;
            document.getElementById('hackathonType').value = hackathon.type;
            document.getElementById('hackathonStatus').value = hackathon.status;
            document.getElementById('hackathonDate').value = hackathon.date;
            document.getElementById('hackathonLocation').value = hackathon.location;
            document.getElementById('hackathonDescription').value = hackathon.description;
            
            const preview = document.getElementById('imagePreview');
            if (hackathon.image) {
                preview.src = hackathon.image;
                preview.style.display = 'block';
                document.querySelector('.image-preview span').style.display = 'none';
            } else {
                preview.style.display = 'none';
                document.querySelector('.image-preview span').style.display = 'block';
            }
            
            document.getElementById('hackathonModal').style.display = 'flex';
        }

        // حفظ الهاكاثون (إضافة/تعديل)
        function saveHackathon(event) {
            event.preventDefault();
            
            const title = document.getElementById('hackathonTitle').value;
            const type = document.getElementById('hackathonType').value;
            const status = document.getElementById('hackathonStatus').value;
            const date = document.getElementById('hackathonDate').value;
            const location = document.getElementById('hackathonLocation').value;
            const description = document.getElementById('hackathonDescription').value;
            const imageFile = document.getElementById('hackathonImage').files[0];
            const editId = document.getElementById('editIndex').value;
            
            // التحقق من الحقول المطلوبة
            if (!title || !type || !status || !date || !location) {
                showAlert('danger', 'الرجاء ملء جميع الحقول المطلوبة');
                document.getElementById('hackathonForm').classList.add('shake');
                setTimeout(() => {
                    document.getElementById('hackathonForm').classList.remove('shake');
                }, 500);
                return;
            }
            
            let imageUrl = 'https://source.unsplash.com/random/300x200/?hackathon';
            if (imageFile) {
                imageUrl = URL.createObjectURL(imageFile);
            } else if (editId) {
                const existingHackathon = hackathons.find(h => h.id == editId);
                if (existingHackathon && existingHackathon.image) {
                    imageUrl = existingHackathon.image;
                }
            }
            
            const hackathon = {
                id: editId ? parseInt(editId) : generateId(),
                title,
                type,
                date,
                location,
                status,
                image: imageUrl,
                description
            };
            
            if (editId) {
                // تعديل هاكاثون موجود
                const index = hackathons.findIndex(h => h.id == editId);
                if (index !== -1) {
                    hackathons[index] = hackathon;
                    showAlert('success', 'تم تحديث الهاكاثون بنجاح');
                }
            } else {
                // إضافة هاكاثون جديد
                hackathons.unshift(hackathon);
                showAlert('success', 'تم إضافة الهاكاثون بنجاح');
            }
            
            renderHackathonTable();
            closeHackathonModal();
        }

        // تأكيد حذف هاكاثون
        function confirmDeleteHackathon(id) {
            Swal.fire({
                title: 'هل أنت متأكد؟',
                text: "لن تتمكن من التراجع عن هذا الإجراء!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#197e3a',
                cancelButtonColor: '#d33',
                confirmButtonText: 'نعم، احذفه!',
                cancelButtonText: 'إلغاء'
            }).then((result) => {
                if (result.isConfirmed) {
                    deleteHackathon(id);
                }
            });
        }

        // حذف هاكاثون
        function deleteHackathon(id) {
            hackathons = hackathons.filter(h => h.id !== id);
            renderHackathonTable();
            showAlert('success', 'تم حذف الهاكاثون بنجاح');
        }

        // عرض رسالة تنبيه
        function showAlert(type, message) {
            const alert = document.getElementById('successAlert');
            const alertMessage = document.getElementById('successMessage');
            
            alert.className = `alert alert-${type} fade-in`;
            alertMessage.textContent = message;
            alert.style.display = 'flex';
            
            setTimeout(() => {
                alert.style.display = 'none';
            }, 5000);
        }

        // وظائف مساعدة
        function generateId() {
            return Math.max(...hackathons.map(h => h.id), 0) + 1;
        }

        function formatDateForDisplay(dateString) {
            if (!dateString) return '';
            const date = new Date(dateString);
            const day = date.getDate().toString().padStart(2, '0');
            const month = (date.getMonth() + 1).toString().padStart(2, '0');
            const year = date.getFullYear();
            return `${day}-${month}-${year}`;
        }

        function getStatusClass(status) {
            return status === 'active' ? 'status-active' : 
                   status === 'upcoming' ? 'status-upcoming' : 'status-completed';
        }

        function getStatusText(status) {
            return status === 'active' ? 'نشط' : 
                   status === 'upcoming' ? 'قادم' : 'منتهي';
        }

        function getTypeText(type) {
            const types = {
                'tech': 'تقني',
                'health': 'صحي',
                'social': 'اجتماعي',
                'education': 'تعليمي',
                'finance': 'مالي',
                'environment': 'بيئي'
            };
            return types[type] || type;
        }
    </script>
    
    <!-- SweetAlert2 لرسائل التأكيد الجميلة -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>