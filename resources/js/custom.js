/*
=========================================
|                                       |
|       Multi-Check checkbox            |
|                                       |
=========================================
*/

// function checkall(clickchk, relChkbox) {

//     var checker = $('#' + clickchk);
//     var multichk = $('.' + relChkbox);


//     checker.click(function () {
//         multichk.prop('checked', $(this).prop('checked'));
//     });
// }


/*
=========================================
|                                       |
|           MultiCheck                  |
|                                       |
=========================================
*/

/*
    This MultiCheck Function is recommanded for datatable
*/

// function multiCheck(tb_var) {
//     tb_var.on("change", ".chk-parent", function() {
//         var e=$(this).closest("table").find("td:first-child .child-chk"), a=$(this).is(":checked");
//         $(e).each(function() {
//             a?($(this).prop("checked", !0), $(this).closest("tr").addClass("active")): ($(this).prop("checked", !1), $(this).closest("tr").removeClass("active"))
//         })
//     }),
//     tb_var.on("change", "tbody tr .new-control", function() {
//         $(this).parents("tr").toggleClass("active")
//     })
// }
/**
 * initMultiCheck(options)
 * options:
 *  - master: selector للـ master checkbox (مثال: '.chk-parent' أو '#master')
 *  - child: selector للـ child checkboxes داخل tbody (مثال: '.child-chk')
 *  - scopeTable: (اختياري) selector للـ table التي تستخدم بها (مثال: '#myTable').
 *                إن وُجد يستخدم event delegation داخل تلك الطاولة فقط.
 */
function initMultiCheck(options) {
  var masterSel = options.master || '.chk-parent';
  var childSel = options.child || '.child-chk';
  var tableSel  = options.scopeTable || null;

  // helper: يضبط حالة الـ master (checked/indeterminate) بناءً على children داخل table
  function updateMasterState($table) {
    var $parent = $table.find(masterSel);
    if ($parent.length === 0) return;
    var $children = $table.find('tbody ' + childSel);
    var total = $children.length;
    var checked = $children.filter(':checked').length;
    $parent.prop('checked', checked === total);
    $parent.prop('indeterminate', checked > 0 && checked < total);
    // accessibility
    $parent.attr('aria-checked', checked === total ? 'true' : (checked === 0 ? 'false' : 'mixed'));
  }

  // Scope delegation: داخل طاولة محددة أو في الـ document كله
  var $delegateRoot = tableSel ? $(tableSel) : $(document);

  // Master checkbox toggles children in its table (or global if not scoped)
  $delegateRoot.on('change', masterSel, function () {
    var $this = $(this);
    var checked = $this.is(':checked');
    // إذا الmaster داخل table، نعمل فقط على children داخل نفس الـ table
    var $table = $this.closest('table');
    var $targets = $table.length ? $table.find('tbody ' + childSel) : $(childSel);
    $targets.prop('checked', checked).closest('tr').toggleClass('active', checked)
            .attr('aria-checked', checked);
    // تحديث master (ممكن أن يكون واحد أو أكثر)
    if ($table.length) updateMasterState($table);
  });

  // كل child checkbox يحدث صفه وحدث تحديث للـ master في نفس الطاولة
  $delegateRoot.on('change', 'tbody ' + childSel, function () {
    var $row = $(this).closest('tr');
    var isChecked = $(this).is(':checked');
    $row.toggleClass('active', isChecked).attr('aria-checked', isChecked);
    var $table = $(this).closest('table');
    if ($table.length) updateMasterState($table);
  });

  // إذا في طاولات موجودة مسبقاً نهيئ حالة الـ master في البداية
  if (tableSel) {
    $(tableSel).each(function () { updateMasterState($(this)); });
  } else {
    // لو مش محدد scope، نهيئ لكل طاولة تحتوي على master
    $('table').has(masterSel).each(function () { updateMasterState($(this)); });
  }
}

// usage examples:
// 1) لتفعيل السلوك الافتراضي (يفترض أنك تستخدم .chk-parent و .child-chk داخل الـ table)
initMultiCheck({});

// 2) لو عندك table محددة:
initMultiCheck({ master: '.chk-parent', child: '.child-chk', scopeTable: '#ecommerce-list' });
