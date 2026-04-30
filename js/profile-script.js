window.onload = function() {
    // تفعيل حركة أشرطة المهارات
    const progressBars = document.querySelectorAll('.skill-progress');
    progressBars.forEach(bar => {
        const targetWidth = bar.getAttribute('data-width');
        setTimeout(() => { bar.style.width = targetWidth; }, 300);
    });

    // جلب معلومات المتصفح
    document.getElementById('browserInfo').innerText = navigator.userAgent.split(') ')[0] + ')';
};
function editProfile() {
    Swal.fire({
        title: 'Update Profile',
        background: '#1a1a1a',
        color: '#fff',
        html: `
            <input id="nameInput" class="swal2-input swal-input-custom" placeholder="Name" value="${document.getElementById('userNameDisplay').innerText}">
            <input id="roleInput" class="swal2-input swal-input-custom" placeholder="Role" value="${document.getElementById('userRoleDisplay').innerText}">
            <input id="imgInput" class="swal2-input swal-input-custom" placeholder="Image URL (Link)">
        `,
        confirmButtonText: 'Save Changes',
        confirmButtonColor: '#00ff88',
        showCancelButton: true,
        preConfirm: () => {
            return {
                name: document.getElementById('nameInput').value,
                role: document.getElementById('roleInput').value,
                img: document.getElementById('imgInput').value
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // إرسال البيانات إلى السيرفر (PHP) لتحديث الـ Session
            fetch('update_session.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(result.value)
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: 'Profile synced everywhere.',
                        background: '#1a1a1a',
                        color: '#fff',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        // إعادة تحميل الصفحة لتطبيق التغييرات على السايدبار والهيدر
                        location.reload(); 
                    });
                }
            });
        }
    });
}
function changePass() {
    Swal.fire({
        title: 'Change Password',
        background: '#1a1a1a',
        color: '#fff',
        html: `
            <p style="font-size:12px; color:#888; margin-bottom:10px;">Enter your email to verify identity</p>
            <input id="verifyEmail" class="swal2-input swal-input-custom" placeholder="Email Address">
            <input id="newPass" type="password" class="swal2-input swal-input-custom" placeholder="New Password">
            <input id="confirmPass" type="password" class="swal2-input swal-input-custom" placeholder="Confirm New Password">
        `,
        confirmButtonText: 'Update Password',
        confirmButtonColor: '#00ff88',
        showCancelButton: true,
        preConfirm: () => {
            const email = document.getElementById('verifyEmail').value;
            const pass = document.getElementById('newPass').value;
            const confirm = document.getElementById('confirmPass').value;

            if (!email || !pass) {
                Swal.showValidationMessage('Please fill all fields');
            }
            if (pass !== confirm) {
                Swal.showValidationMessage('Passwords do not match');
            }
            return { email: email, newPass: pass };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // إرسال طلب التحديث للـ PHP
            fetch('update_session.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    action: 'change_password',
                    email: result.value.email,
                    password: result.value.newPass 
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Password Updated', background: '#1a1a1a', color: '#fff' });
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: data.message, background: '#1a1a1a', color: '#fff' });
                }
            });
        }
    });
}