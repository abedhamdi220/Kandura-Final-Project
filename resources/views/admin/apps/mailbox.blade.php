@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{asset('plugins/src/notification/snackbar/snackbar.min.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/src/sweetalerts2/sweetalerts2.css')}}">
    @vite(['resources/scss/light/assets/components/modal.scss'])
    @vite(['resources/scss/light/assets/apps/mailbox.scss'])
    @vite(['resources/scss/light/plugins/sweetalerts2/custom-sweetalert.scss'])
    @vite(['resources/scss/dark/assets/apps/mailbox.scss'])

    <style>
        /* تنسيق بسيط لأزرار التنقل */
        .pagination { justify-content: center; margin-top: 20px; }
        .page-item.active .page-link { background-color: #4361ee; border-color: #4361ee; color: #fff; }
        .mail-content-container { padding: 20px; }
    </style>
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
                                <a id="btn-compose-mail" class="btn btn-block" href="javascript:void(0);">
                                    Notifications Center
                                </a>
                            </div>
                            <div class="col-md-12 col-sm-12 col-12 mail-categories-container">
                                <div class="mail-sidebar-scroll">
                                    <ul class="nav nav-pills d-block" id="pills-tab" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link list-actions active" id="mailInbox">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-inbox"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path></svg>
                                                <span class="nav-names">Inbox</span>
                                                <span class="mail-badge badge">{{ auth()->guard('admin')->user()->unreadNotifications()->count() }}</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="mailbox-inbox" class="accordion mailbox-inbox">
                        <!-- Search Form -->
                        <form action="{{ route('admin.notifications.index') }}" method="GET" class="search">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                            <input type="text" name="search" class="form-control input-search" placeholder="Search Notifications..." value="{{ request('search') }}">
                        </form>

                        <div class="action-center">
                            <div class="">
                                <div class="form-check form-check-primary form-check-inline mt-1">
                                    <input class="form-check-input inbox-chkbox" type="checkbox" id="inboxAll">
                                </div>
                            </div>
                            <div class="">
                                <button id="mark-all-read-btn" class="btn btn-secondary btn-sm" data-toggle="tooltip" title="Mark All Read">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-square"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg> Mark All Read
                                </button>
                            </div>
                        </div>

                        <div class="message-box">
                            <div class="message-box-scroll" id="ct">
                                @forelse($notifications as $notification)
                                    @php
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

                                {{-- PAGINATION LINKS --}}
                                <div class="p-3">
                                    {{ $notifications->links() }}
                                </div>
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
                                            <button type="button" class="btn btn-sm btn-info btn-mark-read" data-id="{{ $notification->id }}" data-toggle="tooltip" title="Mark as Read">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                            </button>
                                            @endif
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
    <script src="{{asset('plugins/src/sweetalerts2/sweetalerts2.min.js')}}"></script>
    <script src="{{asset('plugins/src/notification/snackbar/snackbar.min.js')}}"></script>
    @vite(['resources/js/apps/mailbox.js'])

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            $.ajaxSetup({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            });

            // Single Read Logic
            $('.btn-mark-read').on('click', function(e) {
                e.preventDefault();
                let btn = $(this);
                let id = btn.data('id');
                btn.prop('disabled', true);
                $.ajax({
                    url: "{{ route('admin.notifications.read') }}",
                    method: 'POST',
                    data: { id: id },
                    success: function(response) {
                        if(response.success) {
                            Snackbar.show({ text: 'Marked as read', pos: 'bottom-right', actionTextColor: '#fff', backgroundColor: '#1abc9c' });
                            $('#mail-item-' + id).removeClass('mailInbox');
                            btn.remove();
                            // Update badge count slightly if possible or reload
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

                $.ajax({
                    url: "{{ route('admin.notifications.readAll') }}",
                    method: 'GET', // Or POST if configured
                    success: function(response) {
                        Snackbar.show({ text: 'All notifications marked as read', pos: 'bottom-right', backgroundColor: '#1abc9c' });
                        $('.mail-item').removeClass('mailInbox'); // Remove bold style from all
                        $('.btn-mark-read').remove(); // Remove all tick buttons
                        $('.mail-badge').text('0'); // Reset badge
                    },
                    error: function() { btn.prop('disabled', false); }
                });
            });

            // Delete Logic
            $('.btn-delete-notification').on('click', function(e) {
                e.preventDefault();
                let btn = $(this);
                let id = btn.data('id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('admin.notifications.delete') }}",
                            method: 'POST',
                            data: { id: id },
                            success: function(response) {
                                if(response.success) {
                                    $('#mail-item-' + id).slideUp(300, function() { $(this).remove(); });
                                    $('.close-message').click();
                                    Swal.fire('Deleted!', 'Notification has been deleted.', 'success');
                                }
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
