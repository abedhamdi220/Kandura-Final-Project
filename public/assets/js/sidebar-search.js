/**
 * Sidebar Search Logic
 * Filters menu items based on input and expands relevant submenus.
 */
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('sidebarSearchInput');
    const menuItems = document.querySelectorAll('.menu-categories > .menu');
    const menuHeadings = document.querySelectorAll('.menu-heading');

    if (!searchInput) return;

    searchInput.addEventListener('keyup', function() {
        const searchText = this.value.toLowerCase().trim();

        if (searchText === '') {
            // Reset: Show all, restore original state
            menuItems.forEach(item => {
                item.style.display = '';
                // Optional: Collapse submenus that weren't originally open
                const collapse = item.querySelector('.collapse');
                const toggle = item.querySelector('.dropdown-toggle');
                if (collapse && !collapse.classList.contains('show-originally')) {
                    // This logic depends on if you store original state.
                    // For simplicity, we just leave them as user left them or collapse all.
                }
            });
            menuHeadings.forEach(h => h.style.display = '');
            return;
        }

        // Hide Headings during search
        menuHeadings.forEach(h => h.style.display = 'none');

        menuItems.forEach(item => {
            const linkTextSpan = item.querySelector('.menu-title') || item.querySelector('span');
            const linkText = linkTextSpan ? linkTextSpan.textContent.toLowerCase() : '';

            // Check Submenus
            const subItems = item.querySelectorAll('.submenu li a');
            let hasChildMatch = false;

            subItems.forEach(sub => {
                const subText = sub.textContent.toLowerCase();
                if (subText.includes(searchText)) {
                    hasChildMatch = true;
                    sub.parentElement.style.display = ''; // Show matching li
                } else {
                    sub.parentElement.style.display = 'none'; // Hide non-matching
                }
            });

            // Logic: If parent matches OR child matches
            if (linkText.includes(searchText) || hasChildMatch) {
                item.style.display = '';

                // If child matched, ensure parent is expanded
                if (hasChildMatch) {
                    const collapseDiv = item.querySelector('.collapse');
                    const toggleBtn = item.querySelector('.dropdown-toggle');

                    if (collapseDiv && !collapseDiv.classList.contains('show')) {
                        // Use Bootstrap collapse API or manual class manipulation
                        collapseDiv.classList.add('show');
                        if(toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
                    }
                }
            } else {
                item.style.display = 'none';
            }
        });
    });
});
