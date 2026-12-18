<div>
    <div wire:ignore.self id="myModal" class="modal">

        <!-- Modal content -->
        <div class="modal-content">
            <span class="close" wire:click='close'>&times;</span>
            <p> {{ $categoryproduct->nama_produk ?? '' }}</p>
            @if (!empty($categoryproduct->foto))
                <img src="{{ asset('storage/' . $categoryproduct->foto) }}" style="width: 100%; height: ;100px">
            @endif
            {!! $categoryproduct->deskripsi ?? '' !!}
        </div>

    </div>
</div>
