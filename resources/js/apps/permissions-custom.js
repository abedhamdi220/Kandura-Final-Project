// هذا الملف يحتوي على منطق الجافاسكربت الخاص بإدارة الصلاحيات (البحث، تحديد الكل)
// المسار المقترح: resources/js/apps/permissions-custom.js

document.addEventListener('DOMContentLoaded', function () {
    
    // منطق تحديد الكل للمجموعة الواحدة
    const groupSelectAlls = document.querySelectorAll('.select-all-group');
    
    groupSelectAlls.forEach(selectAll => {
        selectAll.addEventListener('change', function() {
            const groupName = this.dataset.targetGroup;
            const checkboxes = document.querySelectorAll(`.permission-checkbox[data-group="${groupName}"]`);
            
            checkboxes.forEach(cb => {
                if(cb.closest('.permission-item').style.display !== 'none'){
                    cb.checked = this.checked;
                }
            });
            updateGlobalState();
        });
    });

    // تحديث حالة "تحديد الكل" عند تغيير أي مربع اختيار فردي
    const permissionCheckboxes = document.querySelectorAll('.permission-checkbox');
    
    permissionCheckboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            const groupName = this.dataset.group;
            updateGroupSelectAll(groupName);
            updateGlobalState();
        });
    });

    function updateGroupSelectAll(groupName) {
        const selectAll = document.getElementById(`selectAll_${groupName}`);
        const checkboxes = Array.from(document.querySelectorAll(`.permission-checkbox[data-group="${groupName}"]`));
        const checkedCount = checkboxes.filter(cb => cb.checked).length;
        
        if (selectAll) {
            selectAll.checked = (checkedCount === checkboxes.length && checkboxes.length > 0);
            selectAll.indeterminate = (checkedCount > 0 && checkedCount < checkboxes.length);
        }
    }

    // التهيئة الأولية (في حال إعادة تحميل الصفحة مع وجود اختيارات سابقة)
    document.querySelectorAll('.permission-group-card').forEach(card => {
        const selectAll = card.querySelector('.select-all-group');
        if(selectAll){
            const groupName = selectAll.dataset.targetGroup;
            updateGroupSelectAll(groupName);
        }
    });

    // منطق البحث
    const searchInput = document.getElementById('permissionSearch');
    
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const term = e.target.value.toLowerCase();
            const groups = document.querySelectorAll('.permission-group-wrapper');
            
            groups.forEach(group => {
                let hasVisiblePermissions = false;
                const items = group.querySelectorAll('.permission-item');
                
                items.forEach(item => {
                    const text = item.dataset.permName;
                    if (text.includes(term)) {
                        item.style.display = ''; 
                        item.classList.add('d-flex');
                        hasVisiblePermissions = true;
                    } else {
                        item.style.display = 'none';
                        item.classList.remove('d-flex');
                    }
                });
    
                if (hasVisiblePermissions) {
                    group.style.display = '';
                } else {
                    group.style.display = 'none';
                }
            });
        });
    }

    // زر التحديد العام لكل الصفحة
    const btnToggleAllGlobal = document.getElementById('btnToggleAllGlobal');
    const globalToggleText = document.getElementById('globalToggleText');
    let isAllGlobalSelected = false;

    if (btnToggleAllGlobal) {
        btnToggleAllGlobal.addEventListener('click', function() {
            isAllGlobalSelected = !isAllGlobalSelected;
            
            document.querySelectorAll('.permission-checkbox').forEach(cb => {
                if(cb.closest('.permission-group-wrapper').style.display !== 'none') {
                    cb.checked = isAllGlobalSelected;
                }
            });
    
            document.querySelectorAll('.select-all-group').forEach(cb => {
                 if(cb.closest('.permission-group-wrapper').style.display !== 'none') {
                    cb.checked = isAllGlobalSelected;
                    cb.indeterminate = false;
                 }
            });
    
            updateGlobalButtonUI();
        });
    }

    function updateGlobalState() {
        const allBoxes = Array.from(document.querySelectorAll('.permission-checkbox'));
        const checkedCount = allBoxes.filter(b => b.checked).length;
        
        if (checkedCount === 0) {
            isAllGlobalSelected = false;
        } else if (checkedCount === allBoxes.length) {
            isAllGlobalSelected = true;
        }
        updateGlobalButtonUI(checkedCount, allBoxes.length);
    }

    function updateGlobalButtonUI(checked = null, total = null) {
        if (!globalToggleText || !btnToggleAllGlobal) return;

        if (checked === null) {
            const all = document.querySelectorAll('.permission-checkbox');
            checked = Array.from(all).filter(c => c.checked).length;
            total = all.length;
        }

        if (checked === total && total > 0) {
            globalToggleText.textContent = 'إلغاء تحديد الكل';
            btnToggleAllGlobal.classList.remove('btn-light-primary');
            btnToggleAllGlobal.classList.add('btn-light-danger');
            isAllGlobalSelected = true;
        } else {
            globalToggleText.textContent = 'تحديد الكل';
            btnToggleAllGlobal.classList.add('btn-light-primary');
            btnToggleAllGlobal.classList.remove('btn-light-danger');
            isAllGlobalSelected = false;
        }
    }
});