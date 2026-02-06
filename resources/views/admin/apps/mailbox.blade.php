@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{asset('plugins/src/notification/snackbar/snackbar.min.css')}}">
<link rel="stylesheet" href="{{asset('plugins/src/sweetalerts2/sweetalerts2.css')}}">
@vite(['resources/scss/light/assets/components/modal.scss'])

{{-- تم تحديث ملف الـ SCSS ليشمل الإصلاحات --}}
@vite(['resources/scss/light/assets/apps/mailbox.scss'])
@vite(['resources/scss/dark/assets/apps/mailbox.scss'])

@vite(['resources/scss/light/plugins/sweetalerts2/custom-sweetalert.scss'])

<style>
    .pagination {
        justify-content: center;
        margin-top: 20px;
    }

    .page-item.active .page-link {
        background-color: #4361ee;
        border-color: #4361ee;
        color: #fff;
    }

    .mail-content-container {
        padding: 20px;
    }

    #btn-compose-mail {
        width: 100% !important;
        margin: 10px 0 !important;
        border-radius: 6px;
    }

    #mailbox-inbox .search {
        position: relative;
        display: flex;
        align-items: center;
        padding: 10px 15px;
        background: transparent;
    }

    #mailbox-inbox .search svg {
        position: absolute;
        left: 25px;
        color: #888ea8;
        z-index: 1;
    }

    #mailbox-inbox .search .input-search {
        padding-left: 45px !important;
        border: 1px solid #e0e6ed;
        border-radius: 8px;
        background-color: #fff;
    }

    .dark #mailbox-inbox .search .input-search {
        background-color: #1b2e4b;
        border-color: #3b3f5c;
        color: #bfc9d4;
    }

    /* تنسيق إضافي لروابط الفلترة */
    .nav-pills .nav-link.active {
        background-color: #e0e6ed;
        color: #3b3f5c;
    }
    .dark .nav-pills .nav-link.active {
        background-color: #191e3a;
        color: #bfc9d4;
    }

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
                                 {{__("menu.Notifications Center")}}
                                </a>
                            </div>
                            <div class="col-md-12 col-sm-12 col-12 mail-categories-container">
                                <div class="mail-sidebar-scroll">
                                    <ul class="nav nav-pills d-block" id="pills-tab" role="tablist">


                                        <li class="nav-item">
                                            <a class="nav-link list-actions {{ $filter == 'all' ? 'active' : '' }}"
                                               href="{{ route('admin.notifications.index', ['filter' => 'all', 'search' => request('search')]) }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-layers"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
                                                <span class="nav-names">{{__("menu.All")}}</span>
                                            </a>
                                        </li>


                                        <li class="nav-item">
                                            <a class="nav-link list-actions {{ $filter == 'unread' ? 'active' : '' }}"
                                               href="{{ route('admin.notifications.index', ['filter' => 'unread', 'search' => request('search')]) }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-inbox"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path></svg>
                                                <span class="nav-names">Unread</span>
                                                @php $unreadCount = auth()->guard('admin')->user()->unreadNotifications()->count(); @endphp
                                                @if($unreadCount > 0)
                                                    <span class="mail-badge badge">{{ $unreadCount }}</span>
                                                @endif
                                            </a>
                                        </li>


                                        <li class="nav-item">
                                            <a class="nav-link list-actions {{ $filter == 'read' ? 'active' : '' }}"
                                               href="{{ route('admin.notifications.index', ['filter' => 'read', 'search' => request('search')]) }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-circle"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                                                <span class="nav-names">Read</span>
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

                            <input type="hidden" name="filter" value="{{ $filter }}">

                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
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
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-square">
                                        <polyline points="9 11 12 14 22 4"></polyline>
                                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                                    </svg> {{__("menu.Mark All Read")}}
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
                                            <div class="mail-item-heading {{ $isUnread ? '' : 'collapsed' }}" data-bs-toggle="collapse" role="navigation" data-bs-target="#mailCollapse{{ $notification->id }}" aria-expanded="false">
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
                                    <h4>{{__("menu.No notifications found.")}}</h4>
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
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left close-message">
                                    <line x1="19" y1="12" x2="5" y2="12"></line>
                                    <polyline points="12 19 5 12 12 5"></polyline>
                                </svg>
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
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                            </button>
                                            @endif
                                            <button type="button" class="btn btn-sm btn-danger btn-delete-notification" data-id="{{ $notification->id }}" data-toggle="tooltip" title="Delete">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <p class="mail-content">
                                        {{ $notification->data['message'] ?? '' }}
                                    </p>
                                    @if(isset($notification->data['url']) && $notification->data['url'] != '#')
                                    <a href="{{ $notification->data['url'] }}" class="btn btn-primary mt-3">{{__("menu.View Details")}}</a>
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


<script>
    window.mailboxRoutes = {
        read: "{{ route('admin.notifications.read') }}"
        , readAll: "{{ route('admin.notifications.readAll') }}"
        , delete: "{{ route('admin.notifications.delete') }}"
    };

</script>

@vite(['resources/js/apps/mailbox.js'])
@vite(['resources/js/apps/mailbox-custom.js'])
@endsection
