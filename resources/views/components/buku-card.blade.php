{{--
    Blade Component: BukuCard
    ========================
    Props:
        $buku        (object Buku)
        $showActions (boolean, default: true)

    Usage:
        <x-buku-card :buku="$buku" />
        <x-buku-card :buku="$buku" :show-actions="false" />
--}}

<div class="card buku-card mb-3 shadow-sm border-0" style="border-radius:14px; overflow:hidden; transition: transform .2s, box-shadow .2s;"
     onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 28px rgba(0,0,0,0.13)'"
     onmouseout="this.style.transform='';this.style.boxShadow=''">
    <div class="card-body">
        <div class="row align-items-center">

            {{-- ===== Cover (Icon) + Badge Kategori ===== --}}
            <div class="col-auto text-center" style="width:90px;">
                <div class="rounded-3 d-flex align-items-center justify-content-center mx-auto mb-2"
                     style="width:62px;height:72px; background:linear-gradient(135deg,#e8f0fe,#c5d8fc);">
                    <i class="bi bi-book-fill text-primary" style="font-size:2rem;"></i>
                </div>
                <span class="badge bg-{{ $kategoriColor() }} text-wrap" style="font-size:0.7rem;">
                    {{ $buku->kategori }}
                </span>
            </div>

            {{-- ===== Info Buku ===== --}}
            <div class="col">
                {{-- Judul --}}
                <h5 class="card-title mb-1 fw-bold" style="font-size:1rem;">
                    <a href="{{ route('buku.show', $buku->id) }}" class="text-decoration-none text-dark stretched-link-override">
                        {{ $buku->judul }}
                    </a>
                </h5>

                {{-- Pengarang & Penerbit --}}
                <p class="card-text text-muted mb-1" style="font-size:0.85rem;">
                    <i class="bi bi-person-fill me-1"></i>{{ $buku->pengarang }}
                    &nbsp;|&nbsp;
                    <i class="bi bi-building me-1"></i>{{ $buku->penerbit }}
                    &nbsp;|&nbsp;
                    <i class="bi bi-calendar3 me-1"></i>{{ $buku->tahun_terbit }}
                </p>

                {{-- Harga --}}
                <p class="text-primary fw-bold mb-2" style="font-size:1.05rem;">
                    {{ $buku->harga_format }}
                </p>

                {{-- Status Ketersediaan --}}
                <div class="d-flex align-items-center gap-2">
                    @if ($buku->stok > 0)
                        <span class="badge bg-success">
                            <i class="bi bi-check-circle me-1"></i>Tersedia
                        </span>
                        <small class="text-muted">Stok: <strong>{{ $buku->stok }}</strong></small>
                    @else
                        <span class="badge bg-danger">
                            <i class="bi bi-x-circle me-1"></i>Habis
                        </span>
                    @endif

                    {{-- Badge Kode Buku --}}
                    <span class="badge bg-light text-secondary border" style="font-size:0.7rem;">
                        {{ $buku->kode_buku }}
                    </span>
                </div>
            </div>

            {{-- ===== Action Buttons ===== --}}
            @if ($showActions)
            <div class="col-auto text-end">
                <div class="btn-group-vertical d-grid gap-2">
                    <a href="{{ route('buku.show', $buku->id) }}" class="btn btn-sm btn-info text-white" style="min-width:80px;">
                        <i class="bi bi-eye"></i> Detail
                    </a>
                    <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-sm btn-warning" style="min-width:80px;">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    
                    {{-- Delete Button dengan SweetAlert --}}
                    <form action="{{ route('buku.destroy', $buku->id) }}" 
                          method="POST" 
                          class="d-inline delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-sm btn-danger w-100 btn-delete" 
                                data-judul="{{ $buku->judul }}"
                                style="min-width:80px;">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>