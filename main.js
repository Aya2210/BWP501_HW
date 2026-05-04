// Smooth scrolling
// التمرير السلس
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if(target) {
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

// Show alert on contact form submission
// عرض تنبيه عند إرسال نموذج الاتصال
function submitContactForm(event) {
    event.preventDefault();
    alert('شكراً لتواصلك معنا! سنقوم بالرد عليك قريباً.');
    event.target.reset();
    return false;
}

// year in footer
//السنة في التذييل
const yearElement = document.querySelector('.footer-year');
if(yearElement) {
    yearElement.textContent = new Date().getFullYear();
}

// Lazy loading images
// تحميل الصور عند الطلب
const imageObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
        if(entry.isIntersecting) {
            const img = entry.target;
            img.src = img.dataset.src;
            observer.unobserve(img);
        }
    });
});

document.querySelectorAll('img[data-src]').forEach(img => {
    imageObserver.observe(img);
});