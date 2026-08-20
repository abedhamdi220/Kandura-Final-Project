/**
 * Unified UI Logic for Permissions
 * Works for both Admin and Customer views.
 */
document.addEventListener('DOMContentLoaded', function() {

    const roleCheckboxes = document.querySelectorAll('.role-checkbox');
    const permissionItems = document.querySelectorAll('.permission-item');
    const selectAllGroupCheckboxes = document.querySelectorAll('.select-all-group');
    const searchInput = document.getElementById('permissionSearch');
    const globalToggleBtn = document.getElementById('btnToggleAllGlobal');

    // Icons
    const ICONS = {
        check: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>',
        lock: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>',
        circle: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle></svg>'
    };

    // 1. Update UI based on Roles & Selection
    function updateState() {
        // Get inherited permissions from checked roles
        let inherited = new Set();
        roleCheckboxes.forEach(cb => {
            if (cb.checked) {
                const perms = JSON.parse(cb.getAttribute('data-role-permissions') || '[]');
                perms.forEach(p => inherited.add(p));
            }
        });

        permissionItems.forEach(item => {
            const checkbox = item.querySelector('.permission-checkbox');
            const iconBox = item.querySelector('.state-icon-wrapper');
            const val = checkbox.value;

            item.classList.remove('is-inherited', 'is-manual');

            if (inherited.has(val)) {
                // Inherited State
                item.classList.add('is-inherited');
                checkbox.checked = true;
                checkbox.disabled = true;
                iconBox.innerHTML = ICONS.lock;
                item.title = "Inherited from Role";
            } else {
                // Manual or Empty State
                checkbox.disabled = false;
                if (checkbox.checked) {
                    item.classList.add('is-manual');
                    iconBox.innerHTML = ICONS.check;
                } else {
                    iconBox.innerHTML = ICONS.circle;
                }
                item.title = "";
            }
        });
    }

    // 2. Click Event on Permission Item
    permissionItems.forEach(item => {
        item.addEventListener('click', function(e) {
            const cb = this.querySelector('.permission-checkbox');
            if (cb.disabled) return;

            // Prevent double toggle
            if (e.target !== cb) cb.checked = !cb.checked;

            // Animation
            this.style.transform = "scale(0.98)";
            setTimeout(() => this.style.transform = "", 100);

            updateState();
        });
    });

    // 3. Role Change Event
    roleCheckboxes.forEach(cb => cb.addEventListener('change', updateState));

    // 4. Search Filter
    if(searchInput) {
        searchInput.addEventListener('keyup', function() {
            const val = this.value.toLowerCase();
            document.querySelectorAll('.permission-group-wrapper').forEach(group => {
                let hasVisible = false;
                group.querySelectorAll('.permission-item').forEach(item => {
                    const txt = item.getAttribute('data-perm-name').toLowerCase();
                    if(txt.includes(val)) {
                        item.style.display = "flex";
                        hasVisible = true;
                    } else {
                        item.style.display = "none";
                    }
                });
                group.style.display = hasVisible ? "" : "none";
            });
        });
    }

    // 5. Select All per Group
    selectAllGroupCheckboxes.forEach(toggle => {
        toggle.addEventListener('change', function() {
            const gName = this.getAttribute('data-group');
            document.querySelectorAll(`.permission-checkbox[data-group="${gName}"]:not(:disabled)`)
                    .forEach(cb => cb.checked = this.checked);
            updateState();
        });
    });

    // 6. Global Toggle
    if(globalToggleBtn) {
        let allOn = false;
        globalToggleBtn.addEventListener('click', function() {
            allOn = !allOn;
            document.querySelectorAll('.permission-checkbox:not(:disabled)').forEach(cb => cb.checked = allOn);
            document.querySelectorAll('.select-all-group').forEach(cb => cb.checked = allOn);

            // Update Text
            this.textContent = allOn
                ? (this.dataset.textDeselect || "Deselect All")
                : (this.dataset.textSelect || "Select All");

            updateState();
        });
    }

    // Init
    updateState();
});
