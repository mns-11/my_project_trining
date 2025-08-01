<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الأعضاء</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        /* الأساسيات */
        :root {
            --primary-color: #197e3a;
            --secondary-color: #0b461f;
            --dark-color: #1c4028;
            --light-color: #f9fafb;
            --text-color: #374151;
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
            z-index: 100;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .settings-btn {
            background: none;
            border: none;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
        }

        /* السايدبار */
        .sidebar {
            width: 250px;
            background-color: var(--dark-color);
            color: white;
            height: 100vh;
            position: fixed;
            top: 60px;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .sidebar-menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            transition: all 0.3s;
        }

        .sidebar-menu a:hover {
            background-color: var(--primary-color);
            padding-right: 25px;
        }

        .sidebar-menu a i {
            margin-left: 10px;
        }

        .sidebar-menu a.active {
            background-color: var(--primary-color);
        }

        /* المحتوى الرئيسي */
        .main-content {
            margin-right: 250px;
            margin-top: 60px;
            padding: 20px;
        }

        /* أنماط صفحة الأعضاء */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .table-container {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th, .data-table td {
            padding: 12px 15px;
            text-align: right;
            border-bottom: 1px solid #eee;
        }

        .data-table th {
            background-color: #f5f5f5;
            font-weight: 600;
        }

        .member-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }

        .btn {
            padding: 8px 12px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-edit {
            background-color: #3b82f6;
            color: white;
            margin-left: 5px;
        }

        .btn-danger {
            background-color: #ef4444;
            color: white;
        }

        .btn-cancel {
            background-color: #ccc;
            color: #333;
        }

        /* أنماط المودال */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            border-radius: 8px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
        }

        .member-form {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 15px;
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
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <!-- الهيدر -->
    <header class="dashboard-header">
        <div class="logo">لوحة التحكم</div>
        <div class="user-controls">
            <button class="settings-btn">
                <i class="fas fa-cog"></i>
            </button>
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
            <h1>إدارة الأعضاء</h1>
            <button class="btn btn-primary" onclick="openAddMemberModal()">
                <i class="fas fa-plus"></i> إضافة عضو جديد
            </button>
        </div>
        
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>الصورة</th>
                        <th>الاسم</th>
                        <th>المنصب</th>
                        <th>التخصص</th>
                        <th>البريد الإلكتروني</th>
                        <th>رقم الجوال</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><img src="https://via.placeholder.com/50" alt="عضو" class="member-img"></td>
                        <td>أحمد محمد</td>
                        <td>رئيس الفريق</td>
                        <td>تطوير الويب</td>
                        <td>ahmed@example.com</td>
                        <td>0501234567</td>
                        <td>
                            <button class="btn btn-edit" onclick="editMember(this)"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-danger" onclick="deleteMember(this)"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td><img src="https://via.placeholder.com/50" alt="عضو" class="member-img"></td>
                        <td>سارة علي</td>
                        <td>الأمين العام</td>
                        <td>التصميم الجرافيكي</td>
                        <td>sara@example.com</td>
                        <td>0557654321</td>
                        <td>
                            <button class="btn btn-edit" onclick="editMember(this)"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-danger" onclick="deleteMember(this)"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- مودال إضافة عضو -->
        <div id="addMemberModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>إضافة عضو جديد</h3>
                    <button class="close-btn" onclick="closeAddMemberModal()">&times;</button>
                </div>
                <form class="member-form" onsubmit="addNewMember(event)">
                    <div class="form-group">
                        <label for="memberName">الاسم الكامل</label>
                        <input type="text" id="memberName" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="memberPosition">المنصب</label>
                            <select id="memberPosition" required>
                                <option value="">اختر المنصب</option>
                                <option value="president">رئيس</option>
                                <option value="secretary">الأمين العام</option>
                                <option value="pr">علاقات عامة</option>
                                <option value="technical">مسؤول تقني</option>
                                <option value="content">كاتب محتوى</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="memberSpecialty">التخصص</label>
                            <input type="text" id="memberSpecialty" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="memberEmail">البريد الإلكتروني</label>
                            <input type="email" id="memberEmail" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="memberPhone">رقم الجوال</label>
                            <input type="tel" id="memberPhone" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="memberImage">صورة العضو</label>
                        <input type="file" id="memberImage" accept="image/*">
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-cancel" onclick="closeAddMemberModal()">إلغاء</button>
                        <button type="submit" class="btn btn-primary">حفظ العضو</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- مودال تعديل العضو -->
        <div id="editMemberModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>تعديل بيانات العضو</h3>
                    <button class="close-btn" onclick="closeEditMemberModal()">&times;</button>
                </div>
                <form class="member-form" onsubmit="updateMember(event)">
                    <input type="hidden" id="editMemberIndex">
                    <div class="form-group">
                        <label for="editMemberName">الاسم الكامل</label>
                        <input type="text" id="editMemberName" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="editMemberPosition">المنصب</label>
                            <select id="editMemberPosition" required>
                                <option value="">اختر المنصب</option>
                                <option value="president">رئيس</option>
                                <option value="secretary">الأمين العام</option>
                                <option value="pr">علاقات عامة</option>
                                <option value="technical">مسؤول تقني</option>
                                <option value="content">كاتب محتوى</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="editMemberSpecialty">التخصص</label>
                            <input type="text" id="editMemberSpecialty" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="editMemberEmail">البريد الإلكتروني</label>
                            <input type="email" id="editMemberEmail" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="editMemberPhone">رقم الجوال</label>
                            <input type="tel" id="editMemberPhone" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="editMemberImage">صورة العضو</label>
                        <input type="file" id="editMemberImage" accept="image/*">
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-cancel" onclick="closeEditMemberModal()">إلغاء</button>
                        <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        // متغير لتخزين مؤشر الصف الذي يتم تعديله
        let currentEditingRow = null;

        // وظائف إدارة المودال
        function openAddMemberModal() {
            document.getElementById('addMemberModal').style.display = 'flex';
        }
        
        function closeAddMemberModal() {
            document.getElementById('addMemberModal').style.display = 'none';
            document.querySelector('.member-form').reset();
        }

        function openEditMemberModal(row) {
            currentEditingRow = row;
            const cells = row.cells;
            
            // تعبئة النموذج ببيانات العضو الحالي
            document.getElementById('editMemberName').value = cells[1].textContent;
            document.getElementById('editMemberPosition').value = getPositionValue(cells[2].textContent);
            document.getElementById('editMemberSpecialty').value = cells[3].textContent;
            document.getElementById('editMemberEmail').value = cells[4].textContent;
            document.getElementById('editMemberPhone').value = cells[5].textContent;
            
            document.getElementById('editMemberModal').style.display = 'flex';
        }
        
        function closeEditMemberModal() {
            document.getElementById('editMemberModal').style.display = 'none';
            document.querySelector('#editMemberModal .member-form').reset();
            currentEditingRow = null;
        }

        // مساعدة للحصول على قيمة المنصب من النص
        function getPositionValue(positionText) {
            const positions = {
                'رئيس': 'president',
                'الأمين العام': 'secretary',
                'علاقات عامة': 'pr',
                'مسؤول تقني': 'technical',
                'كاتب محتوى': 'content'
            };
            return positions[positionText] || '';
        }

        // إضافة عضو جديد
        function addNewMember(event) {
            event.preventDefault();
            
            // الحصول على قيم النموذج
            const name = document.getElementById('memberName').value;
            const position = document.getElementById('memberPosition').value;
            const specialty = document.getElementById('memberSpecialty').value;
            const email = document.getElementById('memberEmail').value;
            const phone = document.getElementById('memberPhone').value;
            const imageFile = document.getElementById('memberImage').files[0];
            
            // إنشاء صورة مصغرة أو استخدام صورة افتراضية
            let imageUrl = 'https://via.placeholder.com/50';
            if (imageFile) {
                imageUrl = URL.createObjectURL(imageFile);
            }
            
            // إضافة العضو الجديد للجدول
            const tableBody = document.querySelector('.data-table tbody');
            const newRow = document.createElement('tr');
            
            newRow.innerHTML = `
                <td><img src="${imageUrl}" alt="عضو جديد" class="member-img"></td>
                <td>${name}</td>
                <td>${document.getElementById('memberPosition').options[document.getElementById('memberPosition').selectedIndex].text}</td>
                <td>${specialty}</td>
                <td>${email}</td>
                <td>${phone}</td>
                <td>
                    <button class="btn btn-edit" onclick="editMember(this)"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-danger" onclick="deleteMember(this)"><i class="fas fa-trash"></i></button>
                </td>
            `;
            
            tableBody.appendChild(newRow);
            
            // إغلاق المودال وإعادة تعيين النموذج
            closeAddMemberModal();
            
            // عرض رسالة نجاح
            alert('تمت إضافة العضو بنجاح');
        }

        // تعديل العضو
        function editMember(button) {
            const row = button.closest('tr');
            openEditMemberModal(row);
        }

        function updateMember(event) {
            event.preventDefault();
            
            if (!currentEditingRow) return;
            
            // الحصول على قيم النموذج
            const name = document.getElementById('editMemberName').value;
            const position = document.getElementById('editMemberPosition').value;
            const specialty = document.getElementById('editMemberSpecialty').value;
            const email = document.getElementById('editMemberEmail').value;
            const phone = document.getElementById('editMemberPhone').value;
            const imageFile = document.getElementById('editMemberImage').files[0];
            
            // تحديث الصورة إذا تم اختيار صورة جديدة
            if (imageFile) {
                const imageUrl = URL.createObjectURL(imageFile);
                currentEditingRow.cells[0].innerHTML = `<img src="${imageUrl}" alt="عضو" class="member-img">`;
            }
            
            // تحديث بيانات الصف
            currentEditingRow.cells[1].textContent = name;
            currentEditingRow.cells[2].textContent = document.getElementById('editMemberPosition').options[document.getElementById('editMemberPosition').selectedIndex].text;
            currentEditingRow.cells[3].textContent = specialty;
            currentEditingRow.cells[4].textContent = email;
            currentEditingRow.cells[5].textContent = phone;
            
            // إغلاق المودال
            closeEditMemberModal();
            
            // عرض رسالة نجاح
            alert('تم تحديث بيانات العضو بنجاح');
        }

        // حذف عضو
        function deleteMember(button) {
            if (confirm('هل أنت متأكد من حذف هذا العضو؟')) {
                const row = button.closest('tr');
                row.remove();
                alert('تم حذف العضو بنجاح');
            }
        }
    </script>
</body>
</html>