<main id="main-container">
    <div class="content">
        <!-- Inline -->
        @if ($type == 'tambah' || is_numeric($type))
            <a href="/admin/kategori_produk/data">Back</a>
        @else
            <a href="/admin/kategori_produk/tambah">Tambah</a>
        @endif

        @if ($type == 'data')

            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Table Produk</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option">
                            <i class="si si-settings"></i>
                        </button>
                    </div>
                </div>
                <div class="block-content">
                    <table class="table table-bordered table-striped table-vcenter">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 100px;">
                                    #
                                </th>
                                <th>Nama Produk</th>
                                <th>Deskripsi</th>
                                <th class="text-center" style="width: 100px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categoryproduct as $item)
                                <tr>
                                    <td class="text-center">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="fw-semibold fs-sm">
                                        {{ $item->nama_produk }}
                                    </td>
                                    <td class="d-none d-sm-table-cell">
                                        {{ $item->deskripsi }}
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="/admin/kategori_produk/{{ $item->id }}"
                                                class="btn btn-sm btn-alt-secondary" title="Edit"
                                                wire:click="view({{ $item->id }})">
                                                <i class="fa fa-fw fa-pencil-alt"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-alt-secondary"
                                                onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                                wire:click="delete({{ $item->id }})" data-toggle="tooltip"
                                                title="Delete">
                                                <i class="fa fa-fw fa-times"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @elseif ($type == 'tambah' || is_numeric($this->type))
            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Produk</h3>
                </div>
                <div class="block-content block-content-full">
                    <div class="row">
                        <div class="col-lg-12 space-y-5">
                            <!-- Form Labels on top - Default Style -->
                            <form wire:submit.prevent='submit'>
                                <div class="mb-4">
                                    <label class="form-label" for="example-ltf-email">Nama Produk</label>
                                    <input type="text" wire:model="nama_produk" class="form-control"
                                        id="example-ltf-email" name="example-ltf-email" placeholder="Nama Produk..">
                                    @error('nama_produk')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label class="form-label" for="example-ltf-password">Deskripsi</label>
                                    <select class="form-control" wire:model="category_id">
                                        <option value=" ">Pilih Produk</option>
                                        @foreach ($category as $item)
                                            <option value="{{ $item->id }}">{{ $item->nama_kategori }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-4">
                                            <label for="exampleInputFile">Foto Input</label>
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <div x-data="{ isUploading: false, progress: 0 }"
                                                        x-on:livewire-upload-start="isUploading = true"
                                                        x-on:livewire-upload-finish="isUploading = false"
                                                        x-on:livewire-upload-error="isUploading = false"
                                                        x-on:livewire-upload-progress="progress = $event.detail.progress">
                                                        <input wire:model="foto" type="file"
                                                            class="custom-file-label @error('foto') is-invalid @enderror">
                                                        <div x-show="isUploading">
                                                            <progress max="100" x-bind:value="progress"></progress>
                                                        </div>
                                                    </div>
                                                </div>
                                                @error('foto')
                                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-4">
                                            @if ($foto)
                                                <img src="{{ $foto->temporaryUrl() }}" class="img-fluid"
                                                    style="height: 300px;object-fit: contain;">
                                            @else
                                                @if (!empty($fotopreview))
                                                    <img src="{{ asset('storage/' . $fotopreview) }}"
                                                        class="img-fluid"
                                                        style="height: 300px;object-fit: contain;">
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label for="">Deskripsi</label>
                                    <div wire:ignore>
                                        <textarea wire:model.defer="deskripsi" class="form-control">{{ $deskripsi }}</textarea>
                                    </div>
                                    @error('deskripsi')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <button type="submit" class="btn rounded-pill btn-hero btn-primary btn-sm w-100"
                                        id="submit">
                                        Simpan
                                    </button>
                                </div>
                            </form>
                            <!-- END Form Labels on top - Default Style -->
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</main>
