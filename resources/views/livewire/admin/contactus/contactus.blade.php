<main id="main-container">
    <div class="content">
        <!-- Inline -->
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Table Contact Us</h3>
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
                            <th>Nama Depan</th>
                            <th>Nama Belakang</th>
                            <th>Email</th>
                            <th>Nomor Hp</th>
                            <th>Deskripsi</th>
                            <th class="text-center" style="width: 100px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($crud as $item)
                            <tr>
                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="fw-semibold fs-sm">
                                    {{ $item->first_name }}
                                </td>
                                <td class="d-none d-md-table-cell fs-sm">
                                    {{ $item->last_name }}
                                </td>
                                <td class="d-none d-sm-table-cell">
                                    {{ $item->email }}
                                </td>
                                <td class="d-none d-sm-table-cell">
                                    {{ $item->no_hp }}
                                </td>
                                <td class="d-none d-sm-table-cell">
                                    {{ $item->deskripsi }}
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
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
