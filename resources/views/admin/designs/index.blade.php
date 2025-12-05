@extends('layouts.app')

@section('content')
<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 mb-0"> {{ __('menu.Designs Managament') }}</h2>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0"> {{ __('menu.Filtering and Search') }}</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.designs.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">{{ __('menu.Search') }}</label>
                        <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder=" ...{{ __('menu.Design Name') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">{{ __('menu.Size') }}</label>
                        <select name="size_id" class="form-control">
                            <option value="">{{ __('menu.All') }}</option>
                            @foreach($sizes as $size)
                                <option value="{{ $size->id }}" {{ request('size_id') == $size->id ? 'selected' : '' }}>
                                    {{ $size->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label"> {{ __('menu.Design Type') }}</label>
                        <select name="option_id" class="form-control">
                            <option value="">{{ __('menu.All') }}</option>
                            @foreach($designOptions as $option)
                                <option value="{{ $option->id }}" {{ request('option_id') == $option->id ? 'selected' : '' }}>
                                    {{ $option->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label"> {{ __('menu.Price Range') }}</label>
                        <div class="input-group">
                            <input type="number" name="min_price" class="form-control" placeholder="{{ __('menu.From') }}" value="{{ request('min_price') }}">
                            <span class="input-group-text">-</span>
                            <input type="number" name="max_price" class="form-control" placeholder="{{ __('menu.To') }}" value="{{ request('max_price') }}">
                        </div>
                    </div>
                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary w-100">{{ __('menu.Search') }}</button>
                        <a href="{{ route('admin.designs.index') }}" class="btn btn-secondary">{{ __('menu.cancel') }}</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @if(isset($designs) && $designs->count())
        <div class="row row-cols-1 row-cols-md-3 g-4">
            @foreach($designs as $design)
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        @php
                            $media = optional($design->media->first());
                            $imageUrl = $media ? $media->getUrl() : null; 
                        @endphp

                        <div class="position-relative">
                            @if($imageUrl)
                                <img src="{{ $imageUrl }}" class="card-img-top object-fit-cover" style="height: 200px;" alt="{{ $design->name }}">
                            @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height:200px;">
                                    <span class="text-muted"><i class="bi bi-image"></i>   {{ __('menu.No photo') }}</span>
                                </div>
                            @endif
                            
                            <span class="position-absolute top-0 end-0 m-2 badge {{ $design->is_active ? 'bg-success' : 'bg-danger' }}">
                                {{ $design->is_active ?  __('menu.active')  : __('menu.inactive') }}
                            </span>
                        </div>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-truncate">{{ $design->name }}</h5>
                            <p class="card-text text-muted small mb-3">
                                {{ Str::limit($design->description ?? '', 80) }}
                            </p>

                            <ul class="list-unstyled mb-3 small bg-light p-2 rounded">
                                <li class="d-flex justify-content-between mb-1">
                                    <span>: {{ __('menu.Customer') }}</span>
                                    <strong>{{ optional($design->customer)->name ??  __('menu.Unknown')  }}</strong>
                                </li>
                                <li class="d-flex justify-content-between mb-1">
                                    <span>:{{ __('menu.Size') }}</span>
                                    <strong>{{ optional($design->size)->name ?? '-' }}</strong>
                                </li>
                                <li class="d-flex justify-content-between">
                                    <span>:{{ __('menu.price') }}</span>
                                    <strong class="text-primary">{{ number_format($design->total_price, 2) }} {{ __('menu.SAR') }}</strong>
                                </li>
                            </ul>

                            <div class="mt-auto d-grid">

                                <a href="{{ route('admin.designs.show', $design->id) }}" class="btn btn-outline-primary btn-sm">
                                   {{ __('menu.showing details') }}
                                </a>
                            </div>
                        </div>

                        <div class="card-footer bg-white text-muted small d-flex justify-content-between">
                            <span><i class="bi bi-clock"></i> {{ $design->created_at}}</span>
                            <span>#{{ $design->id }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $designs->appends(request()->query())->links() }}
        </div>
    @else
        <div class="alert alert-info d-flex align-items-center" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i>
            <div>
               {{ __('menu.there is no  record match your search.') }}
                <a href="{{ route('admin.designs.index') }}" class="alert-link"> {{ __('menu.All') }}</a>
            </div>
        </div>
    @endif

</div>
@endsection