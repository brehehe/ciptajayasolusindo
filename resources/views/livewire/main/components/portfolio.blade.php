<div>
    <div class="o-mainFooter__footerLinksColumn medium-4 large-2">
        <span>PORTFOLIO</span>
        <div class="o-mainFooter__footerLinksContent">
            @php
                    $kat = App\Models\Category::get();
                @endphp
            <ul>
                @foreach ($kat as $item)
                <li>
                    <a class="a-link - " href="/produk/{{ $item->slug }}" aria-label="{{ $item->nama_kategori }}"
                        title="{{ $item->nama_kategori }}" target="">{{$item->nama_kategori}}</a></li>
                <li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
