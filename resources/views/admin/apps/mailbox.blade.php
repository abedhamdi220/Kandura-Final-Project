@extends('layouts.app')

@section('styles')
{{-- Style Here --}}
    <link rel="stylesheet" href="{{asset('plugins/src/notification/snackbar/snackbar.min.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/src/sweetalerts2/sweetalerts2.css')}}">
    @vite(['resources/scss/light/assets/components/modal.scss'])
    @vite(['resources/scss/light/plugins/editors/quill/quill.snow.scss'])
    @vite(['resources/scss/light/assets/apps/mailbox.scss'])
    @vite(['resources/scss/light/plugins/sweetalerts2/custom-sweetalert.scss'])

    @vite(['resources/scss/dark/assets/components/modal.scss'])
    @vite(['resources/scss/dark/plugins/editors/quill/quill.snow.scss'])
    @vite(['resources/scss/dark/assets/apps/mailbox.scss'])
    @vite(['resources/scss/dark/plugins/sweetalerts2/custom-sweetalert.scss'])
@endsection

@section('content')
<div class="row layout-top-spacing">
    <div class="col-xl-12 col-lg-12 col-md-12">
        <div class="row">
            <div class="col-xl-12 col-md-12">
                <div class="mail-box-container">
                    <div class="mail-overlay"></div>

                    <div class="tab-title">
                        <div class="row">
                            <div class="col-md-12 col-sm-12 col-12 text-center mail-btn-container">
                                <a id="btn-compose-mail" class="btn btn-block" href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg></a>
                            </div>
                            <div class="col-md-12 col-sm-12 col-12 mail-categories-container">
                                <div class="mail-sidebar-scroll">
                                    <ul class="nav nav-pills d-block" id="pills-tab" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link list-actions active" id="mailInbox"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-inbox"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path></svg> <span class="nav-names">Inbox</span> <span class="mail-badge badge">{{ auth()->guard('admin')->user()->unreadNotifications->count() }}</span></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="mailbox-inbox" class="accordion mailbox-inbox">
                        <div class="search">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-menu mail-menu d-lg-none"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
                            <input type="text" class="form-control input-search" placeholder="Search Notifications...">
                        </div>

                        <div class="action-center">
                            <div class="">
                                <div class="form-check form-check-primary form-check-inline mt-1" data-bs-toggle="collapse" data-bs-target>
                                    <input class="form-check-input inbox-chkbox" type="checkbox" id="inboxAll">
                                </div>
                            </div>

                            <div class="">
                                {{-- تم تحويل زر قراءة الكل ليعمل مباشرة بدون AJAX بسيط هنا لأنه يعيد تحميل الصفحة عادة، ولكن يمكن تحويله لاحقاً --}}
                                <a href="{{ route('notifications.readAll') }}" class="btn btn-secondary btn-sm" data-toggle="tooltip" title="Mark All Read">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-square"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg> Mark All Read
                                </a>
                            </div>
                        </div>
                
                        <div class="message-box">
                            <div class="message-box-scroll" id="ct">
                                @forelse($notifications as $notification)
                                    @php
                                        // Dynamic class for read/unread
                                        $statusClass = $notification->read_at ? 'personal' : 'mailInbox'; 
                                        $isUnread = $notification->read_at == null;
                                        $typeColor = match($notification->data['type'] ?? 'info') {
                                            'success' => 'g-dot-success',
                                            'danger' => 'g-dot-danger',
                                            'warning' => 'g-dot-warning',
                                            default => 'g-dot-primary',
                                        };
                                    @endphp

                                <div class="mail-item {{ $isUnread ? 'mailInbox' : '' }}" id="mail-item-{{ $notification->id }}">
                                    <div class="animated animatedFadeInUp fadeInUp" id="mailHeading{{ $notification->id }}">
                                        <div class="mb-0">
                                            <div class="mail-item-heading {{ $isUnread ? '' : 'collapsed' }}"  data-bs-toggle="collapse" role="navigation" data-bs-target="#mailCollapse{{ $notification->id }}" aria-expanded="false">
                                                <div class="mail-item-inner">
                                                    <div class="d-flex">
                                                        <div class="f-body">
                                                            <div class="meta-mail-time">
                                                                <p class="user-email">{{ $notification->data['sender_name'] ?? 'System' }}</p>
                                                            </div>
                                                            <div class="meta-title-tag">
                                                                <p class="mail-content-excerpt">
                                                                    <span class="mail-title">{{ $notification->data['title'] ?? 'No Title' }} - </span>
                                                                    {{ Str::limit($notification->data['message'] ?? '', 50) }}
                                                                </p>
                                                                <div class="tags">
                                                                    <span class="{{ $typeColor }}"></span>
                                                                </div>
                                                                <p class="meta-time align-self-center">{{ $notification->created_at->format('d M, h:i A') }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                    <div class="text-center p-5">
                                        <h4>No notifications found.</h4>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <div class="content-box">
                            <div class="d-flex msg-close">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left close-message"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                                <h2 class="mail-title" data-selectedMailTitle=""></h2>
                            </div>

                            @foreach($notifications as $notification)
                            <div id="mailCollapse{{ $notification->id }}" class="collapse" aria-labelledby="mailHeading{{ $notification->id }}" data-bs-parent="#mailbox-inbox">
                                <div class="mail-content-container">
                                    <div class="d-flex justify-content-between mb-5">
                                        <div class="d-flex user-info">
                                            <div class="f-body">
                                                <div class="meta-title-tag">
                                                    <h4 class="mail-usr-name">{{ $notification->data['title'] ?? 'Notification' }}</h4>
                                                </div>
                                                <div class="meta-mail-time">
                                                    <p class="user-email">From: {{ $notification->data['sender_name'] ?? 'System' }}</p>
                                                    <p class="meta-time align-self-center">{{ $notification->created_at->format('F d, Y - h:i A') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="action-btns">
                                            @if(!$notification->read_at)
                                            {{-- تم استبدال الـ Form بأزرار تدعم AJAX --}}
                                            <button type="button" class="btn btn-sm btn-info btn-mark-read" data-id="{{ $notification->id }}" data-toggle="tooltip" title="Mark as Read">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                            </button>
                                            @endif
                                            
                                            {{-- زر الحذف --}}
                                            <button type="button" class="btn btn-sm btn-danger btn-delete-notification" data-id="{{ $notification->id }}" data-toggle="tooltip" title="Delete">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                            </button>
                                        </div>
                                    </div>

                                    <p class="mail-content">
                                        {{ $notification->data['message'] ?? '' }}
                                    </p>

                                    @if(isset($notification->data['url']) && $notification->data['url'] != '#')
                                        <a href="{{ $notification->data['url'] }}" class="btn btn-primary mt-3">View Details</a>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script src="{{asset('plugins/src/global/vendors.min.js')}}"></script>
    <script src="{{asset('plugins/src/editors/quill/quill.js')}}"></script>
    <script src="{{asset('plugins/src/sweetalerts2/sweetalerts2.min.js')}}"></script>
    <script src="{{asset('plugins/src/notification/snackbar/snackbar.min.js')}}"></script>
    @vite(['resources/js/apps/mailbox.js'])
    
    {{-- إضافة سكريبت AJAX للتعامل مع الأزرار --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Setup CSRF Token for AJAX
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Mark as Read Logic
            $('.btn-mark-read').on('click', function(e) {
                e.preventDefault();
                let btn = $(this);
                let id = btn.data('id');

                // Disable button to prevent double click
                btn.prop('disabled', true);

                $.ajax({
                    url: "{{ route('notifications.read') }}",
                    method: 'POST',
                    data: { id: id },
                    success: function(response) {
                        if(response.success) {
                            // Show success message
                            Snackbar.show({
                                text: 'Notification marked as read',
                                pos: 'bottom-right',
                                actionTextColor: '#fff',
                                backgroundColor: '#1abc9c'
                            });
                            
                            // Visual Update: Remove 'mailInbox' class to unbold text
                            $('#mail-item-' + id).removeClass('mailInbox');
                            // Remove the check button
                            btn.remove();
                        }
                    },
                    error: function() {
                        btn.prop('disabled', false);
                        Snackbar.show({ text: 'Error marking notification', pos: 'bottom-right', backgroundColor: '#e7515a' });
                    }
                });
            });

            // Delete Logic
            $('.btn-delete-notification').on('click', function(e) {
                e.preventDefault();
                let btn = $(this);
                let id = btn.data('id');
                
                // Confirm dialog (Optional, utilizing SweetAlert since it's loaded)
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('notifications.delete') }}",
                            method: 'POST',
                            data: { id: id },
                            success: function(response) {
                                if(response.success) {
                                    // Remove the item from DOM nicely
                                    $('#mail-item-' + id).slideUp(300, function() {
                                        $(this).remove();
                                    });
                                    // Close the reading pane if open
                                    $('.close-message').click();

                                    Swal.fire('Deleted!', 'Notification has been deleted.', 'success');
                                }
                            },
                            error: function() {
                                Swal.fire('Error!', 'Something went wrong.', 'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection