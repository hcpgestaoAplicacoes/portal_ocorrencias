@push('styles')
    <link rel="stylesheet" href="{{ asset('vendor/sweetalert2/sweetalert2.min.css') }}?v=11.26.25">
    <link rel="stylesheet" href="{{ asset('css/sweetalert-hcp.css') }}?v={{ filemtime(public_path('css/sweetalert-hcp.css')) }}">
@endpush

@push('scripts')
    <script src="{{ asset('vendor/sweetalert2/sweetalert2.min.js') }}?v=11.26.25"></script>
    @include('partials.mensagens_sweetalert')
@endpush
