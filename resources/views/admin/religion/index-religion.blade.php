@extends('layouts.app')

@section('content')
    <!-- START: Page Header Banner -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Basic Tables</h1>
            <p class="page-subtitle">Highly customizable, responsive tabular data component templates.</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.html" class="text-decoration-none text-muted-green">Home</a></li>
                <li class="breadcrumb-item text-muted-green">Components</li>
                <li class="breadcrumb-item active text-main" aria-current="page">Basic Tables</li>
            </ol>
        </nav>
    </div>
    <!-- END: Page Header Banner -->
    @if (session('success'))
        {{-- <div class="alert alert-success">{{ session('success') }}</div> --}}
        <!-- Alert Success -->
        <div class="alert-custom alert-custom-success">
            <i class="bi bi-check-circle-fill alert-custom-icon"></i>
            <div class="alert-custom-content">
                <strong>Success Alert:</strong> {{ session('success') }}
            </div>
            <button class="alert-custom-close" type="button" aria-label="Close" onclick="this.parentElement.remove();">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif
    <!-- START: Basic Table Card Container -->
    <div class="table-card-custom">
        <!-- Header Controls -->
        <div class="table-header-control">
            <!-- Search bar -->
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" class="table-search-input" placeholder="Search orders or products...">
            </div>
            <!-- Action buttons / Filter options -->
            <div class="table-filter-group">
                <div class="dropdown">
                    <button class="btn-table-action dropdown-toggle" type="button" id="dropdownFilterStatus"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-funnel"></i> Status Filter
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownFilterStatus">
                        <li><a class="dropdown-item" href="#">All Statuses</a></li>
                        <li><a class="dropdown-item" href="#">Paid / Success</a></li>
                        <li><a class="dropdown-item" href="#">Processing</a></li>
                        <li><a class="dropdown-item" href="#">Cancelled / Failed</a></li>
                    </ul>
                </div>
                <button class="btn-table-action" type="button">
                    <i class="bi bi-file-earmark-arrow-down"></i> Export
                </button>
                <a href="{{ route('religions.create') }}" class="btn-custom btn-custom-secondary" type="button">Create
                    Religion</a>
            </div>
        </div>

        @if (!empty($religions))
            <!-- Responsive Table Wrapper -->
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Sl</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Row 1 -->
                        @foreach ($religions as $religion)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $religion->name }}</td>
                                <td>{{ $religion->slug }}</td>
                                <td><span
                                        class="badge-table {{ $religion->status ? 'success' : 'failed' }}">{{ $religion->status ? 'Active' : 'Inactive' }}</span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('religions.show', $religion) }}" class="table-btn-action"
                                            title="View details"><i class="bi bi-eye"></i></a>
                                        <a href="{{ route('religions.edit', $religion) }}" class="table-btn-action"
                                            title="Edit row"><i class="bi bi-pencil"></i></a>
                                        {{-- <a href="#" class="table-btn-action delete" title="Delete row"><i
                                            class="bi bi-trash"></i></a> --}}
                                        <form action="{{ route('religions.destroy', $religion) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="table-btn-action delete"
                                                onclick="return confirm('Are you sure you want to delete this product?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>


            <!-- Footer Controls / Pagination -->
            <div class="table-footer-control">

                <span class="table-pagination-info">
                    Showing {{ $religions->firstItem() ?? 0 }}
                    to {{ $religions->lastItem() ?? 0 }}
                    of {{ $religions->total() }} entries
                </span>

                <nav aria-label="Page navigation">
                    <ul class="pagination mb-0 gap-1">

                        {{-- Previous Page --}}
                        <li class="page-item {{ $religions->onFirstPage() ? 'disabled' : '' }}">
                            @if ($religions->onFirstPage())
                                <span class="page-link border-0">
                                    <i class="bi bi-chevron-left"></i>
                                </span>
                            @else
                                <a class="page-link border-0" href="{{ $religions->previousPageUrl() }}"
                                    aria-label="Previous page">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            @endif
                        </li>

                        {{-- Page Numbers --}}
                        @for ($page = 1; $page <= $religions->lastPage(); $page++)
                            <li class="page-item {{ $religions->currentPage() == $page ? 'active' : '' }}">
                                <a class="page-link border-0" href="{{ $religions->url($page) }}"
                                    aria-current="{{ $religions->currentPage() == $page ? 'page' : 'false' }}">
                                    {{ $page }}
                                </a>
                            </li>
                        @endfor

                        {{-- Next Page --}}
                        <li class="page-item {{ $religions->hasMorePages() ? '' : 'disabled' }}">
                            @if ($religions->hasMorePages())
                                <a class="page-link border-0" href="{{ $religions->nextPageUrl() }}"
                                    aria-label="Next page">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            @else
                                <span class="page-link border-0">
                                    <i class="bi bi-chevron-right"></i>
                                </span>
                            @endif
                        </li>

                    </ul>
                </nav>

            </div>
        @else
            <div class="alert alert-soft-warning mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-bell-fill alert-icon-wrapper"></i>
                <div><strong>Soft Warning:</strong> No data found.</div>
            </div>
        @endif


    </div>
    <!-- END: Basic Table Card Container -->
@endsection
