@extends('app')

@section('content')
<div class="dashboard-container">
    <aside class="sidebar">
        @yield('sidebar')
    </aside>
    <section class="dashboard-content">
        @yield('content-dashboard')   {{-- to avoid conflict --}}
    </section>
</div>
@endsection
