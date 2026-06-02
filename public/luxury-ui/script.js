document.addEventListener('DOMContentLoaded', () => {
    // Lucide Icon Initialization
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // Sidebar Submenu Toggle
    const hasSubmenu = document.querySelectorAll('.has-submenu');
    
    hasSubmenu.forEach(item => {
        item.addEventListener('click', () => {
            const parent = item.parentElement;
            const targetId = item.getAttribute('data-target');
            const submenu = document.getElementById(targetId);
            const chevron = item.querySelector('.chevron');

            // Close other submenus if needed (optional)
            // document.querySelectorAll('.submenu').forEach(s => {
            //     if (s !== submenu) s.classList.remove('show');
            // });

            submenu.classList.toggle('show');
            
            // Handle chevron rotation
            if (submenu.classList.contains('show')) {
                chevron.style.transform = 'rotate(0deg)';
                parent.classList.add('active');
            } else {
                chevron.style.transform = 'rotate(-90deg)';
                parent.classList.remove('active');
            }
        });
    });

    // Tab Switching
    const tabs = document.querySelectorAll('.tab');
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
        });
    });

    // Sidebar active item selection
    const submenuItems = document.querySelectorAll('.submenu li');
    submenuItems.forEach(item => {
        item.addEventListener('click', (e) => {
            e.stopPropagation();
            submenuItems.forEach(i => i.classList.remove('active'));
            item.classList.add('active');
        });
    });

    // Add ripple effect to buttons
    const buttons = document.querySelectorAll('.btn, .action-card, .page-btn');
    buttons.forEach(button => {
        button.addEventListener('mousedown', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const ripple = document.createElement('span');
            ripple.className = 'ripple';
            ripple.style.left = `${x}px`;
            ripple.style.top = `${y}px`;
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
});
