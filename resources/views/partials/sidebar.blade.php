@php $peran = auth()->user()->role; @endphp

<nav class="sidebar col-lg-3 col-xl-2 p-0 bg-dark">
    <div class="offcanvas-lg offcanvas-start text-bg-dark" tabindex="-1" id="menuSamping" aria-labelledby="judulMenu">
        <div class="offcanvas-header border-bottom border-secondary">
            <h5 class="offcanvas-title" id="judulMenu">Menu</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                    data-bs-target="#menuSamping" aria-label="Tutup"></button>
        </div>

        <div class="offcanvas-body d-block p-0">
            <div class="accordion accordion-flush" id="akordeonMenu" data-bs-theme="dark">
                @foreach (config('menu') as $i => $m)
                    @if (in_array($peran, $m['peran'], true))
                        @php $buka = request()->is($m['pola']); @endphp

                        <div class="accordion-item bg-transparent">
                            <h2 class="accordion-header">
                                <button class="accordion-button text-white {{ $buka ? '' : 'collapsed' }}" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#modul{{ $i }}"
                                        aria-expanded="{{ $buka ? 'true' : 'false' }}">
                                    <i class="bi {{ $m['ikon'] }} me-2"></i>{{ $m['judul'] }}
                                </button>
                            </h2>
                            <div id="modul{{ $i }}" class="accordion-collapse collapse {{ $buka ? 'show' : '' }}"
                                 data-bs-parent="#akordeonMenu">
                                <div class="list-group list-group-flush">
                                    @foreach ($m['sub'] as $s)
                                        @if (! empty($s['post']))
                                            <form method="POST" action="{{ url($s['url']) }}">
                                                @csrf
                                                <button class="list-group-item list-group-item-action bg-transparent text-white-50 w-100 text-start">
                                                    {{ $s['nama'] }}
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ url($s['url']) }}"
                                               class="list-group-item list-group-item-action bg-transparent text-white-50
                                                      {{ request()->is(ltrim($s['url'], '/')) ? 'active text-white' : '' }}">
                                                {{ $s['nama'] }}
                                            </a>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</nav>
