@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('plugins/src/table/datatable/datatables.css') }}">
@vite(['resources/scss/light/assets/apps/invoice-list.scss'])
@vite(['resources/scss/dark/assets/apps/invoice-list.scss'])
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

<style>

.filter-bar {
  display: flex;
  gap: .75rem;
  align-items: center;
  flex-wrap: wrap;
  padding: .6rem;
  border-radius: .6rem;
  background: linear-gradient(180deg, #ffffff, #fbfbff);
  box-shadow: 0 8px 30px rgba(12,38,63,0.04);
  margin-bottom: 1rem;
}

.filter-item { flex: 1 1 200px; min-width: 160px; }

.input-group .form-control {
  border-radius: .45rem;
  height: 44px;
  box-shadow: none;
  border: 1px solid rgba(15, 23, 42, 0.06);
}
.input-group .btn {
  border-radius: .45rem;
  height: 44px;
}

.form-select {
  height: 44px;
  border-radius: .45rem;
  border: 1px solid rgba(15, 23, 42, 0.06);
}

.input-with-icon {
  position: relative;
}
.input-with-icon .search-icon {
  position: absolute;
  left: 12px;
  top: 50%;
  transform: translateY(-50%);
  pointer-events: none;
  font-size: 14px;
  color: rgba(2,6,23,0.35);
}
.input-with-icon .form-control { padding-left: 36px; }

.table-responsive {
  overflow-x: auto;
  overflow-y: visible; 
}

.table td, .table th {
  overflow: visible;
}

.table-hover tbody tr {
  transition: transform .12s ease, box-shadow .12s ease, background-color .12s ease;
  transform-origin: center;
  position: relative; 
  z-index: 1;
}
.table-hover tbody tr:hover {
  transform: translateY(-6px);
  box-shadow: 0 14px 40px rgba(12,38,63,0.08);
  background-color: #fbfbff;
  z-index: 5;
}


.btn-sm {
  padding: .35rem .5rem;
  border-radius: .375rem;
  box-shadow: 0 8px 20px rgba(2,6,23,0.07);
  transition: transform .12s ease, box-shadow .12s ease;
  position: relative;
}
.btn-sm:active { transform: translateY(1px); box-shadow: 0 6px 16px rgba(2,6,23,0.06); }


.badge {
  border-radius: .5rem;
  padding: .3rem .5rem;
  font-size: .8125rem;
}
@media (max-width: 768px) {
  .filter-bar { padding: .5rem; gap: .5rem; }
  .filter-item { flex: 1 1 140px; }
  .input-with-icon .search-icon { left: 10px; }
}

.pagination {
  margin: 0;
}
</style>
@endsection

@section('content')
<div class="layout-px-spacing">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">{{ __('menu.Admin Management') }}</h4>

        <div class="d-flex gap-2">
            @can('create', App\Models\Admin::class)
            <a href="{{ route('admin.admins.create') }}" class="btn btn-primary">{{ __('menu.add_new_admin') }}</a>
            @endcan
        </div>
    </div>

    <div class="row layout-top-spacing">
        <div class="col-12">
            <div class="widget-content widget-content-area br-6">
                <form method="GET" id="filterForm" class="mb-3">
  <div class="filter-bar">
    <div class="filter-item input-with-icon">
      <span class="search-icon">
        🔍
      </span>
      <input type="search" name="q" class="form-control" value="{{ request('q') }}" placeholder="{{ __('menu.Search') }}">
    </div>

    <div class="filter-item">
      <select name="perPage" id="perPageSelect" class="form-select">
        @foreach([7,20,50,100] as $n) 
          <option value="{{ $n }}" {{ (int)request('perPage', 7) === $n ? 'selected' : '' }}>
            {{ $n }} {{ __('menu.results') }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="d-flex gap-2 align-items-center">
      <button class="btn btn-outline-primary" type="submit">{{ __('menu.Filter') }}</button>

 
      <a href="{{ route('admin.admins.index') }}" class="btn btn-outline-secondary" title="{{ __('Reset') }}">
        {{ __('menu.Reset') }}
      </a>
    </div>
  </div>
</form>

                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('menu.Record no.') }}</th>
                                <th>{{ __('menu.Admin Id') }}</th>
                                <th>{{ __('menu.Name') }}</th>
                                <th>{{ __('menu.Email') }}</th>
                                <th>{{ __('menu.Status') }}</th>
                                <th>{{ __('menu.Roles') }}</th>
                                <th>{{ __('menu.Date') }}</th>
                                <th>{{ __('menu.Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($admins as $admin)
                            <tr data-aos="fade-up" class="fade-in">
                                <td>{{ $loop->iteration + ($admins->currentPage() - 1) * $admins->perPage() }}</td>
                                <td>{{ $admin->id }}</td>
                                <td class="d-flex align-items-center gap-2">
                                    <div class="usr-img-frame me-2 rounded-circle">
                                        @php
                                            $avatar = $admin->media->first ?? null;
                                            $avatarUrl = $avatar?->getUrl() ?? Vite::asset('resources/images/profile-12.jpeg');
                                        @endphp
                                        <img alt="avatar" class="img-fluid rounded-circle" src="{{ $avatarUrl }}" style="width:36px;height:36px;">
                                    </div>
                                    <div>{{ $admin->profile?->name ?? $admin->email ?? 'N/A' }}</div>
                                </td>
                                <td>{{ $admin->email ?? '-' }}</td>
                                <td>
                                    @if($admin->profile?->is_active ?? true)
                                        <span class="badge badge-light-success">{{ __('menu.active') }}</span>
                                    @else
                                        <span class="badge badge-light-warning">{{ __('menu.inactive') }}</span>
                                    @endif
                                </td>
                                <td><span class="badge badge-light-info">{{ $admin->getRoleNames()->count() }}</span></td>
                                <td>{{ optional($admin->created_at)->format('d M') }}</td>
                                <td class="d-flex gap-2">
                                    <a href="{{ route('admin.admins.edit', $admin->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                        {{ __('menu.edit') }}
                                    </a>

                                    <form action="{{ route('admin.admins.destroy', $admin->id) }}" method="POST" class="delete-admin" onsubmit="return false;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('menu.Delete') }}</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">{{ __('menu.No data available in table') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                  <div class="small text-muted">
                    @php
                      $from = ($admins->currentPage() - 1) * $admins->perPage() + ($admins->total() ? 1 : 0);
                      $to = min($admins->currentPage() * $admins->perPage(), $admins->total());
                    @endphp
                    {{ __('Showing') }} <strong>{{ $from }}</strong> {{ __('to') }} <strong>{{ $to }}</strong> {{ __('of') }} <strong>{{ $admins->total() }}</strong>
                  </div>

                  <div>
                    {{ $admins->withQueryString()->links('pagination::bootstrap-5') }}
                  </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    if (window.AOS) {
        AOS.init({
            duration: 600,
            easing: 'ease-out-cubic',
            once: true,
            offset: 80
        });
    }

    document.querySelectorAll('.fade-in').forEach((el, idx) => {
        setTimeout(() => el.classList.add('show'), 80 * (idx+1));
    });

    document.querySelectorAll('form.delete-admin').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: '{{ __("Are you sure?") }}',
                text: "{{ __('This action cannot be undone.') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: '{{ __("Yes, delete it!") }}',
                cancelButtonText: '{{ __("Cancel") }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    @if(session('success'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: {!! json_encode(session('success')) !!},
            showConfirmButton: false,
            timer: 2200,
            timerProgressBar: true
        });
    @endif

    @if(session('error'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: {!! json_encode(session('error')) !!},
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    @endif

    const perPageSelect = document.getElementById('perPageSelect');
    if (perPageSelect) {
      perPageSelect.addEventListener('change', function () {
        const form = document.getElementById('filterForm');

        const urlParams = new URLSearchParams(new FormData(form));


        urlParams.set('page', 1);


        urlParams.set('perPage', this.value);


        window.location.search = urlParams.toString();
      });
    }
});
</script>

@endsection
