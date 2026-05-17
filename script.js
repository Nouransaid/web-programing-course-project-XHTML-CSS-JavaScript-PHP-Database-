document.addEventListener('DOMContentLoaded', function() {
    
    // 1. تحديد مكان وضع زر الـ AJAX
    const ajaxContainer = document.getElementById('ajax-container');
    
    if (ajaxContainer) {
        // إنشاء الزرار برمجياً (DOM Manipulation)
        const loadBtn = document.createElement('button');
        loadBtn.innerHTML = "Show Extra Experts (AJAX)";
        loadBtn.className = "book-btn"; // هياخد نفس ستايل الموقع
        loadBtn.style.margin = "20px auto";
        loadBtn.style.display = "inline-block";
        loadBtn.style.cursor = "pointer";
        
        // إضافة الزرار للصفحة
        ajaxContainer.appendChild(loadBtn);

        // 2. إضافة الحدث عند الضغط على الزرار (Event Handling)
        loadBtn.addEventListener('click', function() {
            // جلب البيانات من ملف JSON خارجي (AJAX/Fetch)
            fetch('data.json')
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    // تحديد المكان اللي هنضيف فيه المدرسين الجدد
                    const grid = document.querySelector('.mentor-grid');
                    
                    data.forEach(mentor => {
                        // إنشاء كارت المدرس الجديد (Creating Elements Programmatically)
                        const card = document.createElement('div');
                        card.className = 'mentor-card';
                        
                        // بناء محتوى الكارت (Changing Content & Attributes)
                        card.innerHTML = `
                            <div class="profile-img">
                                <img src="images/m1.jpg.jpeg" alt="mentor" />
                            </div>
                            <h3>${mentor.name}</h3>
                            <p class="spec">${mentor.skill}</p>
                            <div class="rating-box">
                                <span class="stars">⭐⭐⭐⭐⭐</span>
                                <span class="rate-num">${mentor.rate}</span>
                            </div>
                            <button class="book-btn" style="background:#9c27b0; border:none; color:white;">AJAX Expert</button>
                        `;
                        
                        // إضافة الكارت للـ Grid الموجود فعلياً
                        if (grid) {
                            grid.appendChild(card);
                        }
                    });

                    // إخفاء الزرار بعد التحميل بنجاح
                    loadBtn.style.display = 'none'; 
                    console.log("Data loaded successfully via AJAX");
                })
                .catch(err => {
                    console.error("Error loading JSON:", err);
                    alert("Make sure data.json exists and is formatted correctly!");
                });
        });
    }

    // 3. Unobtrusive JavaScript (تفعيل ميزات تفاعلية بسيطة)
    const navLinks = document.querySelectorAll('#nav a');
    navLinks.forEach(link => {
        link.addEventListener('mouseover', function() {
            this.style.color = '#ab47bc'; // تغيير اللون عند مرور الماوس
        });
        link.addEventListener('mouseout', function() {
            this.style.color = ''; // العودة للون الأصلي
        });
    });
});