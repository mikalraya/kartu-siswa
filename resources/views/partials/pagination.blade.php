{{-- Paginasi sederhana bergaya panel. Laravel 13 tidak lagi menyertakan view "simple-default". --}}
@if ($paginator->hasPages())
    <nav class="pager" aria-label="Halaman">
        @if ($paginator->onFirstPage())
            <span class="btn btn-ghost btn-small ikon-kiri" aria-disabled="true">Sebelumnya</span>
        @else
            <a class="btn btn-ghost btn-small ikon-kiri" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
        @endif

        <span class="sub">Halaman {{ $paginator->currentPage() }}</span>

        @if ($paginator->hasMorePages())
            <a class="btn btn-ghost btn-small ikon-kanan" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>
        @else
            <span class="btn btn-ghost btn-small ikon-kanan" aria-disabled="true">Berikutnya</span>
        @endif
    </nav>
@endif
