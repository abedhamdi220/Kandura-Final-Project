/**
 * Mailbox / Notifications Logic
 * Handles AJAX requests for reading/deleting notifications
 */

document.addEventListener('DOMContentLoaded', function() {
    // إعداد CSRF Token لطلبات Ajax
    if ($) {
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
        });

        // Single Read Logic
        $('.btn-mark-read').on('click', function(e) {
            e.preventDefault();
            let btn = $(this);
            let id = btn.data('id');
            btn.prop('disabled', true);

            // تأكد من المسار الصحيح في Blade أو مرره كمتغير
            const url = window.mailboxRoutes ? window.mailboxRoutes.read : '/admin/notifications/read';

            $.ajax({
                url: url,
                method: 'POST',
                data: { id: id },
                success: function(response) {
                    if(response.success) {
                        Snackbar.show({ text: 'Marked as read', pos: 'bottom-right', actionTextColor: '#fff', backgroundColor: '#1abc9c' });
                        $('#mail-item-' + id).removeClass('mailInbox');
                        btn.remove();
                    }
                },
                error: function() { btn.prop('disabled', false); }
            });
        });

        // Mark All Read Logic
        $('#mark-all-read-btn').on('click', function(e) {
            e.preventDefault();
            let btn = $(this);
            btn.prop('disabled', true);

            const url = window.mailboxRoutes ? window.mailboxRoutes.readAll : '/admin/notifications/read-all';

            $.ajax({
                url: url,
                method: 'GET',
                success: function(response) {
                    Snackbar.show({ text: 'All notifications marked as read', pos: 'bottom-right', backgroundColor: '#1abc9c' });
                    $('.mail-item').removeClass('mailInbox');
                    $('.btn-mark-read').remove();
                    $('.mail-badge').text('0');
                },
                error: function() { btn.prop('disabled', false); }
            });
        });

        // Delete Logic
        $('.btn-delete-notification').on('click', function(e) {
            e.preventDefault();
            let btn = $(this);
            let id = btn.data('id');

            const url = window.mailboxRoutes ? window.mailboxRoutes.delete : '/admin/notifications/delete';

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        method: 'POST',
                        data: { id: id },
                        success: function(response) {
                            if(response.success) {
                                $('#mail-item-' + id).slideUp(300, function() { $(this).remove(); });
                                if(document.querySelector('.close-message')) {
                                    document.querySelector('.close-message').click();
                                }
                                Swal.fire('Deleted!', 'Notification has been deleted.', 'success');
                            }
                        }
                    });
                }
            });
        });
    }
});
