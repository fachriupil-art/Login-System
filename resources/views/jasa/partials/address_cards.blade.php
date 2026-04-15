@forelse($addresses as $addr)
    <div class="col-md-6 address-item animate-in" data-id="{{ $addr->id }}">
        <div class="card h-100 border-2 rounded-4 address-card p-3 shadow-sm bg-white" style="cursor: pointer; transition: all 0.3s ease;">
            <div class="d-flex justify-content-between align-items-start">
                <div class="flex-grow-1">
                    <div class="fw-bold text-dark mb-1 d-flex align-items-center small">
                        <i class="lni lni-map-marker me-2 text-primary"></i>
                        {{ $addr->nama_penerima }}
                    </div>
                    <div class="small text-muted text-truncate-2" style="font-size: 11px; line-height: 1.4;">
                        {{ $addr->alamat_lengkap }}
                    </div>
                    <div class="small fw-bold text-primary mt-2" style="font-size: 10.5px;">
                        <i class="lni lni-phone me-1"></i> {{ $addr->no_hp }}
                    </div>
                </div>
                <button type="button" class="btn btn-sm text-danger border-0 p-1 opacity-50 btn-delete-address" data-id="{{ $addr->id }}">
                    <i class="lni lni-trash-can"></i>
                </button>
            </div>
            <div class="selected-check d-none position-absolute top-0 end-0 p-2">
                <i class="lni lni-checkmark-circle text-primary" style="font-size: 20px;"></i>
            </div>
        </div>
    </div>
@empty
    <div class="col-12" id="emptyAddressMsg text-center p-5">
        <div class="p-4 bg-light rounded-4 text-center text-muted small border-dashed">
            Belum ada alamat tersimpan.
        </div>
    </div>
@endforelse
