document.addEventListener("DOMContentLoaded", () => {
    // Handling Submenu Toggles
    const toggles = document.querySelectorAll('.sidebar-link.has-submenu');
    
    toggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            const submenu = this.nextElementSibling;
            
            // Close other open submenus if needed (accordion behavior)
            /*
            document.querySelectorAll('.submenu').forEach(sub => {
                if (sub !== submenu) {
                    sub.classList.remove('open');
                    sub.previousElementSibling.classList.remove('open');
                }
            });
            */
            
            submenu.classList.toggle('open');
            this.classList.toggle('open');
        });
    });
});
