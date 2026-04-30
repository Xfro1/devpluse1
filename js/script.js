
// 1. وظيفة إضافة نشاط جديد (تُستدعى عند أي إضافة، حذف، أو تشطيب)
function addActivity(action, detail) {
    const now = new Date();
    const activity = {
        action,
        detail,
        time: now.getHours() + ":" + now.getMinutes().toString().padStart(2, '0'),
        timestamp: Date.now() // نحفظ الوقت الحالي بالملي ثانية للمقارنة لاحقاً
    };
    
    // جلب الأنشطة المخزنة مسبقاً من الذاكرة
    let activities = JSON.parse(localStorage.getItem('devPulseActivities')) || [];
    activities.push(activity);
    
    // حفظ القائمة الجديدة في الذاكرة (localStorage) لضمان بقائها بعد الرفرش
    localStorage.setItem('devPulseActivities', JSON.stringify(activities));
    
    // تحديث الواجهة فوراً
    loadActivities();
}

// 2. وظيفة تحميل وتصفية الأنشطة (تعمل عند فتح الصفحة أو عند إضافة نشاط جديد)
function loadActivities() {
    const feed = document.querySelector('.activity-feed');
    if (!feed) return;

    // جلب البيانات من الذاكرة
    let activities = JSON.parse(localStorage.getItem('devPulseActivities')) || [];
    const oneDayInMs = 24 * 60 * 60 * 1000; // مقدار 24 ساعة بالملي ثانية
    const currentTime = Date.now();
    
    // الفلترة الذكية: الاحتفاظ فقط بالأنشطة التي عمرها أقل من 24 ساعة
    // أي نشاط أقدم من يوم سيُحذف من الذاكرة نهائياً هنا
    activities = activities.filter(a => (currentTime - a.timestamp) < oneDayInMs);
    
    // تحديث الذاكرة المحلية بالقائمة المفلترة (لضمان المسح الدائم)
    localStorage.setItem('devPulseActivities', JSON.stringify(activities));

    // تصفير محتوى الـ HTML قبل الرسم لضمان عدم التكرار
    feed.innerHTML = ""; 

    if (activities.length === 0) {
        // حالة الصفر: إذا كان الموقع جديداً أو انتهت مدة الـ 24 ساعة للأنشطة
        feed.innerHTML = `<p style="text-align:center; opacity:0.5; padding:20px; font-size:13px;">No recent activity</p>`;
    } else {
        // عرض آخر 5 أنشطة فقط بحيث "الأحدث فوق"
        activities.reverse().slice(0, 5).forEach(a => {
            const item = document.createElement('div');
            item.className = 'activity-item';
            item.innerHTML = `
                <p>${a.action}: <strong>"${a.detail}"</strong></p>
                <span>Today at ${a.time}</span>
            `;
            feed.appendChild(item);
        });
    }
}
// 3. التحكم بالنافذة المنبثقة (Modal)
function openModal() {
    const modal = document.getElementById('taskModal');
    if (modal) modal.style.display = "block";
}

function closeModal() {
    const modal = document.getElementById('taskModal');
    if (modal) modal.style.display = "none";
}

// 4. تحديث الإحصائيات (Stats) تلقائياً
function updateStats() {
    // 1. حساب المهام من الذاكرة (localStorage) لضمان الدقة حتى بعد الريفرش
    const tasks = JSON.parse(localStorage.getItem('devPulseTasks')) || [];
    const activeTasksCount = tasks.filter(t => !t.completed).length;
    const totalTasksCount = tasks.length;
    const completedCount = tasks.filter(t => t.completed).length;

    // 2. تحديث عداد الداشبورد (Active Tasks) - إذا كنا بصفحة الداشبورد
    const dashboardActiveCounter = document.getElementById('activeTasksCount');
    if (dashboardActiveCounter) {
        dashboardActiveCounter.innerText = activeTasksCount.toString().padStart(2, '0');
    }

    // 3. تحديث عدادات صفحة التاسكات - إذا كنا بصفحة التاسكات
    const totalDisplay = document.getElementById('totalTasks');
    const completedDisplay = document.getElementById('completedTasks');
    
    if (totalDisplay) totalDisplay.innerText = totalTasksCount;
    if (completedDisplay) completedDisplay.innerText = completedCount;

    // 4. تحديث حالة الـ Empty State (رسالة لا توجد مهام)
    const emptyState = document.querySelector('.empty-state');
    if (emptyState) {
        emptyState.style.display = (totalTasksCount === 0) ? 'block' : 'none';
    }
}
// 5. إضافة مهمة جديدة
function addNewTask() {
    const taskInput = document.getElementById('taskInput');
    const prioritySelect = document.getElementById('taskPriority');

    if (!taskInput || taskInput.value.trim() === "") {
        alert("Please enter a task description!");
        return;
    }

    const taskData = {
        text: taskInput.value,
        priority: prioritySelect.value,
        completed: false
    };

    renderTask(taskData);    // رسمها في الصفحة
    saveTaskToLocal(taskData); // حفظها في الذاكرة
    addActivity("Created task", taskData.text); // تسجيل النشاط
    updateStats(); // تحديث الأرقام فوق

    taskInput.value = ""; // تفريغ الحقل
    closeModal();         // إغلاق النافذة
}

// 6. رسم عنصر المهمة في الـ HTML
function renderTask(task) {
    const taskList = document.querySelector('.task-list');
    if (!taskList) return;

    const newTask = document.createElement('div');
    newTask.className = 'task-item';
    
    const priorityText = task.priority.charAt(0).toUpperCase() + task.priority.slice(1);
    const isChecked = task.completed ? 'checked' : '';
    const textStyle = task.completed ? 'style="text-decoration: line-through; opacity: 0.5;"' : '';

    newTask.innerHTML = `
        <div class="task-left">
            <input type="checkbox" onchange="toggleComplete(this)" ${isChecked}>
            <span ${textStyle}>${task.text}</span>
        </div>
        <div class="task-right">
            <span class="tag ${task.priority}">${priorityText}</span>
            <button class="delete-task-btn" onclick="deleteTask(this)">
                <i class="fas fa-trash-alt"></i>
            </button>
        </div>
    `;

    taskList.prepend(newTask);
}

// 7. تشطيب المهمة وتحديث حالتها
function toggleComplete(checkbox) {
    const text = checkbox.nextElementSibling;
    const taskContent = text.innerText;
    let tasks = JSON.parse(localStorage.getItem('devPulseTasks')) || [];

    if (checkbox.checked) {
        text.style.textDecoration = "line-through";
        text.style.opacity = "0.5";
        addActivity("Completed task", taskContent); // تسجيل النشاط
    } else {
        text.style.textDecoration = "none";
        text.style.opacity = "1";
    }

    tasks = tasks.map(t => {
        if (t.text === taskContent) t.completed = checkbox.checked;
        return t;
    });
    localStorage.setItem('devPulseTasks', JSON.stringify(tasks));
    updateStats();
}

// 8. حذف المهمة نهائياً
function deleteTask(button) {
    const taskItem = button.closest('.task-item');
    const taskText = taskItem.querySelector('.task-left span').innerText;

    taskItem.style.transform = "translateX(20px)";
    taskItem.style.opacity = "0";
    
    setTimeout(() => {
        taskItem.remove();
        let tasks = JSON.parse(localStorage.getItem('devPulseTasks')) || [];
        tasks = tasks.filter(t => t.text !== taskText);
        localStorage.setItem('devPulseTasks', JSON.stringify(tasks));
        
        addActivity("Deleted task", taskText); // تسجيل النشاط
        updateStats();
    }, 300);
}

// 9. نظام الأنشطة (Activity System) مع ميزة الـ 24 ساعة
function addActivity(action, detail) {
    const activityFeed = document.querySelector('.activity-feed');
    if (!activityFeed) return;

    const now = new Date();
    const timeStr = now.getHours() + ":" + now.getMinutes().toString().padStart(2, '0');
    
    const activityData = { 
        action, 
        detail, 
        time: timeStr, 
        timestamp: Date.now() // الختم الزمني للمقارنة
    };

    renderActivity(activityData);
    saveActivityToLocal(activityData);
}

function renderActivity(data) {
    const activityFeed = document.querySelector('.activity-feed');
    if (!activityFeed) return;

    const item = document.createElement('div');
    item.className = 'activity-item';
    item.innerHTML = `
        <p>${data.action}: <strong>"${data.detail}"</strong></p>
        <span>Today at ${data.time}</span>
    `;
    
    activityFeed.prepend(item);
    // نبقي العرض مقتصر على آخر 5 أنشطة فقط في الواجهة
    if (activityFeed.children.length > 5) activityFeed.lastElementChild.remove();
}

function saveActivityToLocal(activity) {
    let activities = JSON.parse(localStorage.getItem('devPulseActivities')) || [];
    activities.push(activity);
    localStorage.setItem('devPulseActivities', JSON.stringify(activities));
}

function loadActivities() {
    let activities = JSON.parse(localStorage.getItem('devPulseActivities')) || [];
    const activityFeed = document.querySelector('.activity-feed');
    if (!activityFeed) return;

    const oneDayInMs = 24 * 60 * 60 * 1000;
    const now = Date.now();

    // فلترة الأنشطة التي مر عليها أكثر من 24 ساعة
    const freshActivities = activities.filter(activity => {
        if (!activity.timestamp) return true; // للأمان
        return (now - activity.timestamp) < oneDayInMs;
    });

    // تحديث الذاكرة ورسم الأنشطة المتبقية
    localStorage.setItem('devPulseActivities', JSON.stringify(freshActivities));
    activityFeed.innerHTML = '';
    freshActivities.forEach(a => renderActivity(a));
}

// 10. إدارة ذاكرة المهام
function saveTaskToLocal(task) {
    let tasks = JSON.parse(localStorage.getItem('devPulseTasks')) || [];
    tasks.push(task);
    localStorage.setItem('devPulseTasks', JSON.stringify(tasks));
}

function loadTasks() {
    let tasks = JSON.parse(localStorage.getItem('devPulseTasks')) || [];
    const taskList = document.querySelector('.task-list');
    if (taskList) {
        taskList.innerHTML = ''; 
        tasks.forEach(task => renderTask(task));
    }
}

// إغلاق المودال عند الضغط خارجه
window.onclick = function(event) {
    const modal = document.getElementById('taskModal');
    if (event.target == modal) closeModal();
}
// وظيفة فلترة الأدوات حسب التصنيف
function filterTools(category, button) {
    const cards = document.querySelectorAll('.tool-card');
    const buttons = document.querySelectorAll('.cat-btn');

    // 1. تغيير حالة الزر النشط (Active)
    buttons.forEach(btn => btn.classList.remove('active'));
    button.classList.add('active');

    // 2. إظهار وإخفاء الكاردات بناءً على التصنيف
    cards.forEach(card => {
        const cardCategory = card.getAttribute('data-category');
        
        if (category === 'all' || cardCategory === category) {
            card.style.display = 'block';
            // إضافة أنيميشن بسيط عند الظهور
            card.style.animation = 'fadeIn 0.5s ease forwards';
        } else {
            card.style.display = 'none';
        }
    });
}

// وظيفة البحث بالاسم (حتى يشتغل الـ Search Box)
function searchTools() {
    const input = document.getElementById('toolSearch').value.toLowerCase();
    const cards = document.querySelectorAll('.tool-card');

    cards.forEach(card => {
        const title = card.querySelector('h3').innerText.toLowerCase();
        const description = card.querySelector('p').innerText.toLowerCase();

        if (title.includes(input) || description.includes(input)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}
// فتح وإغلاق النافذة
function openToolModal() {
    document.getElementById('toolModal').style.display = 'block';
}

function closeToolModal() {
    document.getElementById('toolModal').style.display = 'none';
}

// معالجة إضافة الأداة
document.getElementById('addToolForm').onsubmit = function(e) {
    e.preventDefault();

    // جلب القيم من الفورم
    const name = document.getElementById('newToolName').value;
    const desc = document.getElementById('newToolDesc').value;
    const link = document.getElementById('newToolLink').value;
    const cat = document.getElementById('newToolCategory').value;

    // بناء كود الـ HTML للكارد الجديد
    const toolGrid = document.querySelector('.tools-grid');
    const newCard = document.createElement('div');
    newCard.className = 'tool-card';
    newCard.setAttribute('data-category', cat);
    
    // أيقونة افتراضية بناءً على القسم
    let icon = 'fa-robot';
    if(cat === 'coding') icon = 'fa-code';
    if(cat === 'design') icon = 'fa-paint-brush';
    if(cat === 'video') icon = 'fa-video';
    if(cat === 'writing') icon = 'fa-pen-nib';

    newCard.innerHTML = `
        <div class="tool-icon"><i class="fas ${icon}"></i></div>
        <h3>${name}</h3>
        <p>${desc}</p>
        <a href="${link}" target="_blank" class="tool-link">Open Tool</a>
    `;

    // إضافة الكارد في بداية القائمة
    toolGrid.prepend(newCard);

    // إغلاق المودال وتصفير الفورم
    closeToolModal();
    this.reset();
    
    alert('تمت إضافة الأداة بنجاح! 🎉');
};

// إغلاق المودال عند الضغط خارجه
window.onclick = function(event) {
    const modal = document.getElementById('toolModal');
    if (event.target == modal) {
        closeToolModal();
    }
}
// فتح وإغلاق مودال المهام
function openTaskModal() {
    document.getElementById('taskModal').style.display = 'block';
}

function closeTaskModal() {
    document.getElementById('taskModal').style.display = 'none';
}

// إضافة مهمة جديدة
function addNewTask() {
    const input = document.getElementById('taskInput');
    const priority = document.getElementById('taskPriority').value;
    const taskList = document.getElementById('taskList');

    if (input.value.trim() === "") {
        alert("يرجى كتابة وصف للمهمة!");
        return;
    }

    // إخفاء الـ Empty State إذا كان موجوداً
    const emptyState = document.querySelector('.empty-state');
    if (emptyState) emptyState.style.display = 'none';

    // إنشاء الكود الخاص بالمهمة
    const taskDiv = document.createElement('div');
    taskDiv.className = 'task-item';
    
    taskDiv.innerHTML = `
        <div class="task-left">
            <input type="checkbox" onchange="toggleTask(this)">
            <span>${input.value}</span>
        </div>
        <div style="display: flex; align-items: center; gap: 10px;">
            <span class="tag ${priority}">${priority.toUpperCase()}</span>
            <button class="delete-task-btn" onclick="this.parentElement.parentElement.remove(); updateStats();">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;

    taskList.prepend(taskDiv);
    input.value = "";
    closeTaskModal();
    updateStats();
}

// تحديث حالة المهمة (Done)
function toggleTask(checkbox) {
    const taskItem = checkbox.parentElement.parentElement;
    if (checkbox.checked) {
        taskItem.classList.add('done');
    } else {
        taskItem.classList.remove('done');
    }
    updateStats();
}

// تحديث الإحصائيات الفوق
function updateStats() {
    const total = document.querySelectorAll('.task-item').length;
    const completed = document.querySelectorAll('.task-item input:checked').length;
    
    document.getElementById('totalTasks').innerText = total;
    document.getElementById('completedTasks').innerText = completed;
}
// وظيفة تعديل الاسم والمهنة مع تحديث الصورة
function editProfile() {
    Swal.fire({
        title: 'Update Profile',
        customClass: {
            popup: 'custom-swal-popup',
            confirmButton: 'swal-confirm-btn'
        },
        background: '#1a1a1a',
        color: '#fff',
        html:
            '<div style="text-align:left; width:80%; margin:0 auto;">' +
            '<label style="font-size:12px; color:#888;">Full Name</label>' +
            '<input id="nameInput" class="swal2-input swal-input-custom" placeholder="Enter your name">' +
            '<label style="font-size:12px; color:#888; margin-top:10px; display:block;">Job Title</label>' +
            '<input id="roleInput" class="swal2-input swal-input-custom" placeholder="Enter your role">' +
            '</div>',
        showCancelButton: true,
        confirmButtonText: 'Save Changes',
        confirmButtonColor: '#00ff88',
        preConfirm: () => {
            const name = document.getElementById('nameInput').value;
            const role = document.getElementById('roleInput').value;
            if (!name) {
                Swal.showValidationMessage('Name is required!');
            }
            return [name, role];
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // تحديث العناصر في الصفحة
            document.getElementById('userNameDisplay').innerText = result.value[0];
            if(result.value[1]) {
                document.getElementById('userRoleDisplay').innerText = result.value[1];
            }
            // تحديث الصورة الشخصية لتأخذ الحرف الأول من الاسم الجديد
            const newName = encodeURIComponent(result.value[0]);
            document.getElementById('profileImg').src = `https://ui-avatars.com/api/?name=${newName}&background=0D0D0D&color=00ff88&size=128`;
            
            Swal.fire({
                icon: 'success',
                title: 'Saved!',
                background: '#1a1a1a',
                color: '#fff',
                showConfirmButton: false,
                timer: 1000
            });
        }
    });
}

// وظيفة الإعدادات واختيار اللغة
function openSettings() {
    Swal.fire({
        title: 'System Settings',
        customClass: { popup: 'custom-swal-popup' },
        background: '#1a1a1a',
        color: '#fff',
        input: 'select',
        inputOptions: {
            'en': 'English',
            'ar': 'العربية (Arabic)',
           
        },
        inputPlaceholder: 'Choose Language',
        showCancelButton: true,
        confirmButtonColor: '#00ff88',
        confirmButtonText: 'Apply'
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            Swal.fire({
                icon: 'success',
                title: 'Setting Applied',
                text: 'Language changed to: ' + result.value.toUpperCase(),
                background: '#1a1a1a',
                color: '#fff',
                showConfirmButton: false,
                timer: 1500
            });
        }
    });
}

// دالة لإضافة تاسك
function addTask() {
    const title = document.getElementById('taskInput').value;
    const priority = document.getElementById('priorityInput').value;
    
    if (!title.trim()) {
        Swal.fire({ icon: 'warning', title: 'Empty Task!', background: '#121212', color: '#fff' });
        return;
    }

    fetch('update_tasks.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'add', title: title, priority: priority })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            location.reload(); // تحديث الصفحة لرؤية المهمة الجديدة
        }
    })
    .catch(err => console.error('Error:', err));
}