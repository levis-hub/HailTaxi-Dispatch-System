// admin_profile.js
document.addEventListener('DOMContentLoaded', () => {
    const profileTrigger = document.getElementById('profileTrigger');
    const profileMenu = document.getElementById('profileMenu');

    // 1. Toggle dropdown on click
    profileTrigger.addEventListener('click', (e) => {
        e.stopPropagation(); // Prevents immediate closing
        profileMenu.classList.toggle('active');
    });

    // 2. Close dropdown if clicking anywhere else on the screen
    document.addEventListener('click', (e) => {
        if (!profileTrigger.contains(e.target)) {
            profileMenu.classList.remove('active');
        }
    });

    // 3. Optional: Add a subtle 'hover' icon rotation
    profileTrigger.addEventListener('mouseenter', () => {
        const icon = profileTrigger.querySelector('.fa-chevron-down');
        icon.style.transition = "0.3s";
        icon.style.transform = "rotate(180deg)";
    });

    profileTrigger.addEventListener('mouseleave', () => {
        if (!profileMenu.classList.contains('active')) {
            const icon = profileTrigger.querySelector('.fa-chevron-down');
            icon.style.transform = "rotate(0deg)";
        }
    });
});