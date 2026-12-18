<main id="main-container">
    <div class="content">
        <!-- Inline -->
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Kategori</h3>
            </div>
            <div class="block-content block-content-full">
                <div class="row">
                    <div class="col-lg-12 space-y-5">
                        <!-- Form Labels on top - Default Style -->
                        <form wire:submit.prevent='submit'>
                            <div class="mb-4">
                                <label class="form-label" for="example-ltf-email">Alamat</label>
                                <input type="text" wire:model="alamat" class="form-control" id="example-ltf-email"
                                    required name="example-ltf-email" placeholder="Alamat..">
                                @error('alamat')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="example-ltf-email">Nomor Hp</label>
                                <input type="number" wire:model="no_hp" class="form-control" id="example-ltf-email"
                                    name="example-ltf-email" placeholder="Nomor Hp..">
                                @error('no_hp')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="example-ltf-email">Email</label>
                                <input type="email" wire:model="email" class="form-control" id="example-ltf-email"
                                    name="example-ltf-email" placeholder="Email..">
                                @error('email')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="example-ltf-email">Nama CV</label>
                                <input type="nama_cv" wire:model="nama_cv" class="form-control" id="example-ltf-email"
                                    name="example-ltf-email" placeholder="Nama CV..">
                                @error('nama_cv')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="example-ltf-password">Deskripsi</label>
                                <textarea class="form-control" required wire:model="deskripsi" placeholder="Deskripsi.."></textarea>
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
                                            @else
                                            
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <button class="btn rounded-pill btn-hero btn-primary btn-sm w-100" type="submit">
                                    Tambah
                                </button>
                            </div>
                        </form>
                        <!-- END Form Labels on top - Default Style -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
