<main id="main-container">
    <div class="content">
        <!-- Inline -->
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Pelayanan</h3>
            </div>
            <div class="block-content block-content-full">
                <div class="row">
                    <div class="col-lg-12 space-y-5">
                        <!-- Form Labels on top - Default Style -->
                        <form wire:submit.prevent='submit'>
                            <div class="mb-4">
                                <label class="form-label" for="example-ltf-email">Nama Pelayanan</label>
                                <input type="text" wire:model="nama_kategori" class="form-control"
                                    id="example-ltf-email" name="example-ltf-email" placeholder="Nama Pelayanan..">
                                @error('nama_kategori')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="example-ltf-email">Pelayanan Caption</label>
                                <input type="text" wire:model="kategori_caption" class="form-control"
                                    id="example-ltf-email" name="example-ltf-email" placeholder="Pelayanan Caption..">
                                @error('kategori_caption')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="example-ltf-password">Deskripsi</label>
                                <textarea class="form-control" wire:model="deskripsi" placeholder="Deskripsi.."></textarea>
                                @error('deskripsi')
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
                                                    class="img-fluid" style="height: 300px;object-fit: contain;">
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4">
                                @if (!$data_id)
                                    <button class="btn rounded-pill btn-hero btn-primary btn-sm w-100" type="submit">
                                        Tambah
                                    </button>
                                @else
                                    <div class="row">
                                        <div class="col-6">
                                            <button class="btn rounded-pill btn-hero btn-alt-secondary btn-sm w-100"
                                                type="button" wire:click="clear">Batal
                                            </button>
                                        </div>
                                        <div class="col-6">
                                            <button class="btn rounded-pill btn-hero btn-warning btn-sm w-100"
                                                type="submit">
                                                Perbarui
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </form>
                        <!-- END Form Labels on top - Default Style -->
                    </div>
                </div>
            </div>
        </div>
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Table Pelayanan</h3>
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
                            <th>Nama Pelayanan</th>
                            <th>Pelayanan Caption</th>
                            <th>Deskripsi</th>
                            <th class="text-center" style="width: 100px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($category as $item)
                            <tr>
                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="fw-semibold fs-sm">
                                    {{ $item->nama_kategori }}
                                </td>
                                <td class="d-none d-md-table-cell fs-sm">
                                    {{ $item->kategori_caption }}
                                </td>
                                <td class="d-none d-sm-table-cell">
                                    {{ $item->deskripsi }}
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        @if (!$data_id)
                                            <button type="button" class="btn btn-sm btn-alt-secondary" title="Edit"
                                                wire:click="view({{ $item->id }})">
                                                <i class="fa fa-fw fa-pencil-alt"></i>
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-sm btn-alt-secondary"
                                                wire:click="clear" title="Edit">
                                                <i class="fa fa-fw fa-window-close"></i>
                                            </button>
                                        @endif
                                        <button type="button" class="btn btn-sm btn-alt-secondary" onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                        wire:click="delete({{ $item->id }})" data-toggle="tooltip" title="Delete">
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
    </div>
</main>
