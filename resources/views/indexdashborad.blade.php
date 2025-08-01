<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم</title>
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

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .card h3 {
            font-size: 1rem;
            color: #666;
            margin-bottom: 10px;
        }

        .card .count {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        .card .details {
            margin-top: 15px;
            font-size: 0.9rem;
            color: #666;
        }

        .recent-activities {
            margin-top: 30px;
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .recent-activities h2 {
            margin-bottom: 15px;
            color: var(--dark-color);
        }

        .activity-list {
            list-style: none;
        }

        .activity-item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            background-color: #e6f7ed;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 15px;
            color: var(--primary-color);
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            font-weight: 500;
        }

        .activity-time {
            font-size: 0.8rem;
            color: #999;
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
        <h1>مرحباً بك في لوحة التحكم</h1>
        
        <div class="stats-cards">
            <div class="card" id="hackathons-card">
                <h3>عدد الهاكاثونات</h3>
                <p class="count">0</p>
                <p class="details">هاكاثون نشط: <span id="active-hackathon">0</span></p>
            </div>
            <div class="card" id="members-card">
                <h3>عدد الأعضاء</h3>
                <p class="count">0</p>
                <p class="details">أعضاء جدد هذا الشهر: <span id="new-members">0</span></p>
            </div>
            <div class="card" id="upcoming-card">
                <h3>هاكاثونات قادمة</h3>
                <p class="count">0</p>
                <p class="details">القادم: <span id="next-hackathon">لا يوجد</span></p>
            </div>
        </div>

        <div class="recent-activities">
            <h2>النشاطات الأخيرة</h2>
            <ul class="activity-list" id="activity-list">
                <!-- سيتم ملؤها بواسطة JavaScript -->
            </ul>
        </div>
    </main>

    <script>
        // بيانات وهمية لمحاكاة قاعدة البيانات
        const mockData = {
            hackathons: [
                { id: 1, name: "هاكاثون الذكاء الاصطناعي", date: "2023-11-15", status: "active" },
                { id: 2, name: "هاكاثون تطبيقات الجوال", date: "2023-12-20", status: "upcoming" },
                { id: 3, name: "هاكاثون الأمن السيبراني", date: "2024-01-10", status: "upcoming" },
                { id: 4, name: "هاكاثون تطوير الويب", date: "2023-10-05", status: "completed" }
            ],
            members: [
                { id: 1, name: "أحمد محمد", joinDate: "2023-10-15", role: "مطور" },
                { id: 2, name: "سارة علي", joinDate: "2023-11-02", role: "مصممة" },
                { id: 3, name: "خالد عبدالله", joinDate: "2023-11-10", role: "مدير مشروع" },
                { id: 4, name: "نورة أحمد", joinDate: "2023-09-20", role: "مسوقة" },
                { id: 5, name: "محمد خالد", joinDate: "2023-11-12", role: "مطور" }
            ],
            activities: [
                { type: "hackathon", title: "تم إضافة هاكاثون جديد", description: "هاكاثون الذكاء الاصطناعي", time: "2023-11-01T10:30:00" },
                { type: "member", title: "عضو جديد انضم", description: "سارة علي", time: "2023-11-02T14:15:00" },
                { type: "hackathon", title: "تم تحديث هاكاثون", description: "هاكاثون تطبيقات الجوال", time: "2023-11-05T09:45:00" },
                { type: "member", title: "عضو جديد انضم", description: "خالد عبدالله", time: "2023-11-10T11:20:00" },
                { type: "member", title: "عضو جديد انضم", description: "محمد خالد", time: "2023-11-12T16:00:00" }
            ]
        };

        // دالة لتحميل البيانات وعرضها
        function loadDashboardData() {
            // حساب الإحصائيات
            const totalHackathons = mockData.hackathons.length;
            const activeHackathon = mockData.hackathons.find(h => h.status === "active");
            const upcomingHackathons = mockData.hackathons.filter(h => h.status === "upcoming").length;
            const nextHackathon = mockData.hackathons.find(h => h.status === "upcoming");
            
            const totalMembers = mockData.members.length;
            const currentMonth = new Date().getMonth() + 1;
            const currentYear = new Date().getFullYear();
            const newMembersThisMonth = mockData.members.filter(m => {
                const joinDate = new Date(m.joinDate);
                return joinDate.getMonth() + 1 === currentMonth && joinDate.getFullYear() === currentYear;
            }).length;

            // تحديث بطاقات الإحصائيات
            document.querySelector('#hackathons-card .count').textContent = totalHackathons;
            document.querySelector('#active-hackathon').textContent = activeHackathon ? activeHackathon.name : "لا يوجد";
            
            document.querySelector('#members-card .count').textContent = totalMembers;
            document.querySelector('#new-members').textContent = newMembersThisMonth;
            
            document.querySelector('#upcoming-card .count').textContent = upcomingHackathons;
            document.querySelector('#next-hackathon').textContent = nextHackathon ? `${nextHackathon.name} (${formatDate(nextHackathon.date)})` : "لا يوجد";

            // عرض النشاطات الأخيرة
            const activityList = document.getElementById('activity-list');
            activityList.innerHTML = '';
            
            // ترتيب النشاطات من الأحدث إلى الأقدم
            const sortedActivities = [...mockData.activities].sort((a, b) => new Date(b.time) - new Date(a.time));
            
            sortedActivities.slice(0, 5).forEach(activity => {
                const activityItem = document.createElement('li');
                activityItem.className = 'activity-item';
                
                let iconClass = 'fa-calendar';
                if (activity.type === 'member') iconClass = 'fa-user-plus';
                
                activityItem.innerHTML = `
                    <div class="activity-icon">
                        <i class="fas ${iconClass}"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">${activity.title}: ${activity.description}</div>
                        <div class="activity-time">${formatDateTime(activity.time)}</div>
                    </div>
                `;
                
                activityList.appendChild(activityItem);
            });
        }

        // دالة لتنسيق التاريخ
        function formatDate(dateString) {
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(dateString).toLocaleDateString('ar-EG', options);
        }

        // دالة لتنسيق التاريخ والوقت
        function formatDateTime(dateTimeString) {
            const date = new Date(dateTimeString);
            const options = { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            };
            return date.toLocaleDateString('ar-EG', options);
        }

        // عند تحميل الصفحة، قم بتحميل البيانات
        document.addEventListener('DOMContentLoaded', loadDashboardData);

        // محاكاة تحديث البيانات كل 30 ثانية (في تطبيق حقيقي، يمكن استبدالها بطلب AJAX)
        setInterval(loadDashboardData, 30000);
    </script>
</body>
</html>