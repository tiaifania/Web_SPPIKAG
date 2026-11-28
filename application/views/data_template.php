<main class="main-content">
    <h1 class="page-title"><?= $title ?></h1>
    
    <div class="action-bar" style="display: flex; justify-content: space-between; margin-bottom: 15px; align-items: center;">
        <button class="btn-soft-primary" id="btnTambah">Tambah <?= $title ?></button>
        <div class="search-box">
            <input type="text" id="searchInput" class="search-input" placeholder="Cari data..." style="border: 1px solid #cbd5e1; background: #fff;">
        </div>
    </div>
    
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <?php foreach($columns as $col): ?>
                        <th><?= $col ?></th>
                    <?php endforeach; ?>
                    <?php if(isset($data_list[0]['id'])): ?>
                        <th style="width: 80px; text-align: center;">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($data_list)): ?>
                    <?php $no = 1; foreach($data_list as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <?php 
                            $cells = isset($row['data']) ? $row['data'] : $row;
                            foreach($cells as $cell): 
                            ?>
                                <td><?= $cell ?></td>
                            <?php endforeach; ?>
                            <?php if(isset($row['id'])): ?>
                                <td>
                                    <div style="display: flex; justify-content: center; gap: 8px; align-items: center; width: 100%;">
                                        <button class="btn-soft-warning btn-edit" data-id="<?= $row['id'] ?>" data-raw='<?= htmlspecialchars(json_encode($row['raw']), ENT_QUOTES, 'UTF-8') ?>' style="margin: 0;">Ubah</button>
                                        <button class="btn-soft-danger btn-delete" data-id="<?= $row['id'] ?>">Hapus</button>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?= isset($data_list[0]['id']) ? count($columns) + 2 : count($columns) + 1 ?>" style="text-align: center;">Tidak ada data</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination Container -->
    <div id="pagination-controls" style="display: flex; justify-content: center; margin-top: 15px; gap: 5px;"></div>
</main>

<!-- Modal Add Data -->
<div id="addDataModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Tambah <?= $title ?></h2>
            <span class="close-modal">&times;</span>
        </div>
        <form id="formAdd" action="<?= isset($submit_url) ? $submit_url : '#' ?>" method="post">
            <div class="modal-body">
                <?php if(isset($form_fields)): ?>
                    <?php foreach($form_fields as $field): ?>
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label style="display: block; margin-bottom: 5px;"><?= $field['label'] ?></label>
                            <?php if(isset($field['type']) && $field['type'] == 'select'): ?>
                                <select name="<?= $field['name'] ?>" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" <?= isset($field['required']) && $field['required'] ? 'required' : '' ?>>
                                    <option value="">-- Pilih --</option>
                                    <?php if(isset($field['options'])): ?>
                                        <?php foreach($field['options'] as $opt): ?>
                                            <option value="<?= $opt['value'] ?>"><?= $opt['label'] ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            <?php elseif(isset($field['type']) && $field['type'] == 'searchable-select'): ?>
                                <?php $optionsJson = isset($field['options']) ? htmlspecialchars(json_encode($field['options']), ENT_QUOTES, 'UTF-8') : '[]'; ?>
                                <div class="custom-searchable-select">
                                    <input type="hidden" name="<?= $field['name'] ?>" id="<?= $field['name'] ?>_value" <?= isset($field['required']) && $field['required'] ? 'required' : '' ?> />
                                    <div class="custom-select-control">
                                        <input type="text" id="<?= $field['name'] ?>_label" class="form-control searchable-select-input" placeholder="Cari atau pilih <?= strtolower($field['label']) ?>..." autocomplete="off" data-options='<?= $optionsJson ?>' />
                                        <span class="custom-select-arrow"></span>
                                    </div>
                                    <div class="custom-select-dropdown" id="<?= $field['name'] ?>_dropdown"></div>
                                </div>
                            <?php elseif(isset($field['type']) && $field['type'] == 'checkbox-group'): ?>
                                <div style="display: flex; gap: 12px; flex-wrap: wrap; margin-top: 8px; padding: 4px 0;">
                                    <?php if(isset($field['options'])): ?>
                                        <?php foreach ($field['options'] as $opt): ?>
                                            <label style="display: inline-flex; align-items: center; font-weight: 500; color: #334155; margin-right: 15px; cursor: pointer; user-select: none;">
                                                <input type="checkbox" name="<?= $field['name'] ?>[]" value="<?= $opt['value'] ?>" style="margin-right: 6px; width: 16px; height: 16px; accent-color: #2563eb; cursor: pointer;">
                                                <?= $opt['label'] ?>
                                            </label>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <input type="<?= $field['type'] ?>" name="<?= $field['name'] ?>" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" <?= isset($field['required']) && $field['required'] ? 'required' : '' ?>>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="modal-footer" style="margin-top: 20px; text-align: right;">
                <button type="button" class="btn-action btn-cancel close-modal-btn">Batal</button>
                <button type="submit" class="btn-action btn-confirm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Data -->
<div id="editDataModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Ubah <?= $title ?></h2>
            <span class="close-modal">&times;</span>
        </div>
        <form id="formEdit" action="<?= isset($edit_url) ? $edit_url : '#' ?>" method="post">
            <input type="hidden" name="id" id="edit_id">
            <input type="hidden" name="force" id="edit_force" value="0">
            <div class="modal-body" id="editModalBody">
            </div>
            <div class="modal-footer" style="margin-top: 20px; text-align: right;">
                <button type="button" class="btn-action btn-cancel close-modal-btn">Batal</button>
                <button type="submit" class="btn-action btn-confirm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<style>
/* Soft Button Styles */
.btn-soft-primary { background-color: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; font-weight: 500; border-radius: 6px; padding: 8px 16px; font-size: 14px; cursor: pointer; transition: all 0.2s; }
.btn-soft-primary:hover { background-color: #bfdbfe; }
.btn-soft-warning { background-color: #fef08a; color: #854d0e; border: 1px solid #fde047; font-weight: 500; border-radius: 4px; padding: 4px 8px; font-size: 12px; cursor: pointer; transition: all 0.2s; margin-right: 4px; }

.custom-searchable-select { position: relative; width: 100%; }
.custom-select-control { position: relative; width: 100%; }
.custom-select-control .form-control { width: 100%; padding: 8px 36px 8px 12px; border: 1px solid #ccc; border-radius: 4px; height: 40px; box-sizing: border-box; }
.custom-select-control .form-control:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 1px rgba(37, 99, 235, 0.25); }
.custom-select-arrow { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; pointer-events: none; color: #6b7280; font-size: 10px; display: inline-flex; align-items: center; justify-content: center; }
.custom-select-arrow::before { content: '\25BE'; }
.custom-select-dropdown { position: absolute; top: calc(100% + 5px); left: 0; right: 0; z-index: 1001; background: #ffffff; border: 1px solid #d1d5db; border-radius: 8px; box-shadow: 0 12px 24px rgba(15, 23, 42, 0.12); max-height: 220px; overflow-y: auto; display: none; }
.custom-select-dropdown .custom-select-option { padding: 10px 12px; cursor: pointer; color: #0f172a; transition: background 0.2s ease; }
.custom-select-dropdown .custom-select-option:hover, .custom-select-dropdown .custom-select-option.active { background: #eff6ff; }
.custom-select-dropdown .custom-select-no-options { padding: 10px 12px; color: #64748b; }
select.form-control { appearance: none; -webkit-appearance: none; -moz-appearance: none; background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 20 20' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M5 7L10 12L15 7' stroke='%236b7280' stroke-width='1.7' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; background-size: 12px; padding-right: 36px; }
select.form-control:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 1px rgba(37, 99, 235, 0.25); }
.btn-soft-warning:hover { background-color: #fde047; }
.btn-soft-danger { background-color: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; font-weight: 500; border-radius: 4px; padding: 4px 8px; font-size: 12px; cursor: pointer; transition: all 0.2s; }
.btn-soft-danger:hover { background-color: #fecaca; }
.btn-cancel { background-color: #dc2626; color: white; border: 1px solid #b91c1c; border-radius: 4px; padding: 8px 16px; cursor: pointer; transition: all 0.2s; margin-right: 10px; }
.btn-cancel:hover { background-color: #b91c1c; }
.btn-confirm { background-color: #16a34a; color: white; border: 1px solid #15803d; border-radius: 4px; padding: 8px 16px; cursor: pointer; transition: all 0.2s; }
.btn-confirm:hover { background-color: #15803d; }

/* Pagination Styles */
.page-btn {
    padding: 6px 12px;
    border: 1px solid #cbd5e1;
    background-color: white;
    color: #475569;
    cursor: pointer;
    border-radius: 4px;
    transition: all 0.2s;
    font-weight: 500;
}
.page-btn:hover { background-color: #f1f5f9; }
.page-btn.active {
    background-color: #2563eb;
    color: white;
    border-color: #2563eb;
}

/* Basic Modal Styles */
.modal {
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.5);
    display: flex;
    justify-content: center;
    align-items: center;
}
.modal-content {
    background-color: #fefefe;
    margin: auto;
    padding: 20px;
    border: 1px solid #888;
    width: 50%;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #eee;
    padding-bottom: 10px;
    margin-bottom: 20px;
}
.close-modal {
    color: #aaa;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}
.close-modal:hover,
.close-modal:focus {
    color: black;
    text-decoration: none;
    cursor: pointer;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var modal = document.getElementById("addDataModal");
    var btn = document.getElementById("btnTambah");
    var spans = document.getElementsByClassName("close-modal");
    var btnClose = document.getElementsByClassName("close-modal-btn");

    if (btn) {
        btn.onclick = function() {
            modal.style.display = "flex";
        }
    }

    if (spans.length > 0) {
        spans[0].onclick = function() {
            modal.style.display = "none";
        }
    }
    
    if (btnClose.length > 0) {
        btnClose[0].onclick = function() {
            modal.style.display = "none";
        }
    }

    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
        if (event.target == document.getElementById("editDataModal")) {
            document.getElementById("editDataModal").style.display = "none";
        }
    }

    // --- PAGINATION & SEARCH LOGIC ---
    var table = document.querySelector('.data-table');
    var tbody = table.querySelector('tbody');
    var allRows = Array.from(tbody.querySelectorAll('tr'));
    
    // Check if empty state row exists
    var isEmptyState = allRows.length === 1 && allRows[0].querySelector('td[colspan]');
    
    if (!isEmptyState && allRows.length > 0) {
        var rowsPerPage = 10;
        var currentPage = 1;
        var paginationControls = document.getElementById('pagination-controls');
        var searchInput = document.getElementById('searchInput');
        
        var filteredRows = [...allRows];

        function renderTable() {
            var totalPages = Math.ceil(filteredRows.length / rowsPerPage) || 1;
            if (currentPage > totalPages) currentPage = totalPages;
            
            var start = (currentPage - 1) * rowsPerPage;
            var end = start + rowsPerPage;

            // Hide all first
            allRows.forEach(row => row.style.display = 'none');

            // Show only filtered and paginated
            filteredRows.forEach((row, index) => {
                if (index >= start && index < end) {
                    row.style.display = '';
                }
            });

            updatePaginationControls(totalPages);
        }

        function updatePaginationControls(totalPages) {
            paginationControls.innerHTML = '';
            // Only hide controls if there's strictly 1 page without any filtering, 
            // but for filtering it's nice to show "1" to indicate it's paginated.
            if (totalPages <= 1 && filteredRows.length === allRows.length) return; 

            if (filteredRows.length === 0) {
                paginationControls.innerHTML = '<span style="color: #64748b; font-size: 14px;">Tidak ada data yang cocok dengan pencarian.</span>';
                return;
            }

            // Prev button
            var prevBtn = document.createElement('button');
            prevBtn.innerText = 'Prev';
            prevBtn.className = 'page-btn';
            if (currentPage === 1) prevBtn.disabled = true;
            prevBtn.onclick = function() { currentPage--; renderTable(); };
            paginationControls.appendChild(prevBtn);

            // Page numbers
            for (let i = 1; i <= totalPages; i++) {
                var pageBtn = document.createElement('button');
                pageBtn.innerText = i;
                pageBtn.className = 'page-btn' + (i === currentPage ? ' active' : '');
                pageBtn.onclick = (function(pageNum) {
                    return function() { 
                        currentPage = pageNum;
                        renderTable(); 
                    };
                })(i);
                paginationControls.appendChild(pageBtn);
            }

            // Next button
            var nextBtn = document.createElement('button');
            nextBtn.innerText = 'Next';
            nextBtn.className = 'page-btn';
            if (currentPage === totalPages) nextBtn.disabled = true;
            nextBtn.onclick = function() { currentPage++; renderTable(); };
            paginationControls.appendChild(nextBtn);
        }

        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                var term = e.target.value.toLowerCase();
                filteredRows = allRows.filter(row => {
                    // Exclude "Aksi" column text from search if possible, or just search all text
                    // textContent includes all cells "Ubah Hapus" so it's fine.
                    return row.textContent.toLowerCase().includes(term);
                });
                currentPage = 1;
                renderTable();
            });
        }

        // Initialize table
        renderTable();
    }

    function closeAllSearchableDropdowns() {
        document.querySelectorAll('.custom-select-dropdown').forEach(function(dropdown) {
            dropdown.style.display = 'none';
        });
    }

    function initSearchableSelects(container) {
        var base = container || document;
        base.querySelectorAll('.searchable-select-input').forEach(function(input) {
            var wrapper = input.closest('.custom-searchable-select');
            if (!wrapper) return;

            var hidden = wrapper.querySelector('input[type="hidden"]');
            var dropdown = wrapper.querySelector('.custom-select-dropdown');
            var options = [];
            try {
                options = JSON.parse(input.dataset.options || '[]');
            } catch (e) {
                options = [];
            }
            options = options.map(function(opt) {
                return { label: opt.label, value: opt.value };
            });

            function renderDropdown(filterText) {
                var search = String(filterText || '').toLowerCase();
                var filtered = options.filter(function(opt) {
                    return opt.label.toLowerCase().includes(search);
                });
                dropdown.innerHTML = '';
                if (filtered.length === 0) {
                    var empty = document.createElement('div');
                    empty.className = 'custom-select-no-options';
                    empty.textContent = 'Tidak ditemukan';
                    dropdown.appendChild(empty);
                } else {
                    filtered.forEach(function(opt) {
                        var item = document.createElement('div');
                        item.className = 'custom-select-option';
                        item.textContent = opt.label;
                        item.tabIndex = 0;
                        item.addEventListener('mousedown', function(event) {
                            event.preventDefault();
                            hidden.value = opt.value;
                            input.value = opt.label;
                            dropdown.style.display = 'none';
                        });
                        item.addEventListener('keydown', function(event) {
                            if (event.key === 'Enter') {
                                event.preventDefault();
                                hidden.value = opt.value;
                                input.value = opt.label;
                                dropdown.style.display = 'none';
                            }
                        });
                        dropdown.appendChild(item);
                    });
                }
                dropdown.style.display = 'block';
            }

            input.addEventListener('input', function() {
                hidden.value = '';
                renderDropdown(input.value);
            });

            input.addEventListener('focus', function() {
                renderDropdown(input.value);
            });

            input.addEventListener('blur', function() {
                setTimeout(function() {
                    if (!wrapper.contains(document.activeElement)) {
                        dropdown.style.display = 'none';
                    }
                    var exact = options.find(function(opt) {
                        return opt.label === input.value;
                    });
                    if (!exact) {
                        hidden.value = '';
                    } else {
                        hidden.value = exact.value;
                    }
                }, 120);
            });

            wrapper.addEventListener('click', function() {
                input.focus();
            });

            if (hidden.value && !input.value) {
                var selected = options.find(function(opt) {
                    return String(opt.value) === String(hidden.value);
                });
                if (selected) {
                    input.value = selected.label;
                }
            }
        });
    }

    if (!window.__customSearchableSelectHandlerAttached) {
        window.__customSearchableSelectHandlerAttached = true;
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.custom-searchable-select')) {
                closeAllSearchableDropdowns();
            }
        });
    }

    initSearchableSelects(document);

    // --- ADD LOGIC ---
    var formAdd = document.getElementById("formAdd");
    if (formAdd) {
        formAdd.addEventListener('submit', function(e) {
            e.preventDefault();

            var searchableSelects = this.querySelectorAll('.custom-searchable-select');
            var missingLabel = null;
            searchableSelects.forEach(function(sel) {
                var hidden = sel.querySelector('input[type="hidden"]');
                if (hidden && hidden.hasAttribute('required') && !hidden.value) {
                    var group = sel.closest('.form-group');
                    var labelText = group ? group.querySelector('label').textContent : 'pilihan';
                    if (!missingLabel) missingLabel = labelText;
                }
            });
            if (missingLabel) {
                Swal.fire({
                    title: 'SPPIK-AG',
                    text: 'Harap pilih ' + missingLabel + ' dari daftar pilihan yang tersedia.',
                    icon: 'warning',
                    confirmButtonColor: '#6c5ce7'
                });
                return;
            }

            var formData = new FormData(this);
            fetch(this.action, { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    window.location.reload();
                } else {
                    Swal.fire({
                        title: 'SPPIK-AG',
                        text: data.message || 'Gagal menyimpan data.',
                        icon: 'error',
                        confirmButtonColor: '#6c5ce7'
                    });
                }
            }).catch(err => {
                console.error(err);
                if (err instanceof SyntaxError) {
                    Swal.fire({
                        title: 'SPPIK-AG',
                        text: 'Server error: Server mengembalikan HTML bukan JSON (Cek Logs/PHP errors).',
                        icon: 'error',
                        confirmButtonColor: '#6c5ce7'
                    });
                } else {
                    Swal.fire({
                        title: 'SPPIK-AG',
                        text: 'Kesalahan jaringan, gagal memproses data.',
                        icon: 'error',
                        confirmButtonColor: '#6c5ce7'
                    });
                }
            });
        });
    }

    // --- EDIT LOGIC ---
    var editModal = document.getElementById("editDataModal");
    var formEdit = document.getElementById("formEdit");

    document.querySelectorAll('.btn-edit').forEach(function(btn) {
        btn.onclick = function() {
            var id = this.getAttribute('data-id');
            var rawData = JSON.parse(this.getAttribute('data-raw'));
            
            document.getElementById("edit_id").value = id;
            document.getElementById("edit_force").value = "0";
            
            // Clone fields from addModal body to editModal
            var addBody = document.querySelector('#addDataModal .modal-body');
            var editBody = document.getElementById('editModalBody');
            editBody.innerHTML = addBody.innerHTML;
            initSearchableSelects(editBody);
            
            // Populate values mapped from raw json
            Object.keys(rawData).forEach(function(key) {
                // Handle checkbox group
                var checkboxes = editBody.querySelectorAll('[name="' + key + '[]"]');
                if (checkboxes.length > 0) {
                    var values = [];
                    try {
                        if (typeof rawData[key] === 'string') {
                            values = JSON.parse(rawData[key]);
                        } else if (Array.isArray(rawData[key])) {
                            values = rawData[key];
                        }
                    } catch (e) {
                        values = [];
                    }
                    if (Array.isArray(values)) {
                        checkboxes.forEach(function(checkbox) {
                            checkbox.checked = values.includes(checkbox.value);
                        });
                    }
                } else {
                    var input = editBody.querySelector('[name="'+key+'"]');
                    if(input) {
                        input.value = rawData[key];
                    }
                }
            });
            initSearchableSelects(editBody);

            editModal.style.display = "flex";
        }
    });

    if(formEdit) {
        formEdit.addEventListener('submit', function(e) {
            e.preventDefault();

            var searchableSelects = this.querySelectorAll('.custom-searchable-select');
            var missingLabel = null;
            searchableSelects.forEach(function(sel) {
                var hidden = sel.querySelector('input[type="hidden"]');
                if (hidden && hidden.hasAttribute('required') && !hidden.value) {
                    var group = sel.closest('.form-group');
                    var labelText = group ? group.querySelector('label').textContent : 'pilihan';
                    if (!missingLabel) missingLabel = labelText;
                }
            });
            if (missingLabel) {
                Swal.fire({
                    title: 'SPPIK-AG',
                    text: 'Harap pilih ' + missingLabel + ' dari daftar pilihan yang tersedia.',
                    icon: 'warning',
                    confirmButtonColor: '#6c5ce7'
                });
                return;
            }

            var formData = new FormData(this);
            fetch(this.action, { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'warning') {
                    Swal.fire({
                        title: 'SPPIK-AG',
                        html: data.message.replace(/\n/g, '<br>'),
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#6c5ce7',
                        cancelButtonColor: '#aaa',
                        confirmButtonText: 'Lanjutkan',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('edit_force').value = '1';
                            // Re-trigger submit with force=1
                            formEdit.dispatchEvent(new Event('submit', {cancelable: true, bubbles: true}));
                        }
                    });
                } else if (data.status === 'success') {
                    window.location.reload();
                } else {
                    Swal.fire({
                        title: 'SPPIK-AG',
                        text: 'Terjadi kesalahan: ' + (data.message || 'Server error'),
                        icon: 'error',
                        confirmButtonColor: '#6c5ce7'
                    });
                }
            }).catch(err => {
                console.error(err);
                if (err instanceof SyntaxError) {
                    Swal.fire({
                        title: 'SPPIK-AG',
                        text: 'Server error: Server mengembalikan HTML bukan JSON (Cek Logs/PHP errors).',
                        icon: 'error',
                        confirmButtonColor: '#6c5ce7'
                    });
                } else {
                    Swal.fire({
                        title: 'SPPIK-AG',
                        text: 'Kesalahan jaringan, gagal memproses data.',
                        icon: 'error',
                        confirmButtonColor: '#6c5ce7'
                    });
                }
            });
        });
    }

    // --- DELETE LOGIC ---
    var deleteUrl = "<?= isset($delete_url) ? $delete_url : '' ?>";
    
    document.querySelectorAll('.btn-delete').forEach(function(btn) {
        btn.onclick = function() {
            var id = this.getAttribute('data-id');
            Swal.fire({
                title: 'SPPIK-AG',
                text: "Apakah Anda yakin ingin menghapus data ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    var formData = new FormData();
                    formData.append('id', id);
                    
                    fetch(deleteUrl, { method: 'POST', body: formData })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            window.location.reload();
                        } else {
                            Swal.fire({
                                title: 'SPPIK-AG',
                                text: data.message || 'Gagal menghapus data.',
                                icon: 'error',
                                confirmButtonColor: '#6c5ce7'
                            });
                        }
                    }).catch(err => {
                        console.error(err);
                        Swal.fire({
                            title: 'SPPIK-AG',
                            text: 'Kesalahan jaringan, gagal memproses penghapusan.',
                            icon: 'error',
                            confirmButtonColor: '#6c5ce7'
                        });
                    });
                }
            });
        }
    });

    // Attach close logic to newly cloned buttons/close for edit modal
    var allSpans = document.getElementsByClassName("close-modal");
    var allBtnClose = document.getElementsByClassName("close-modal-btn");
    
    for (var i = 0; i < allSpans.length; i++) {
        allSpans[i].onclick = function() {
            modal.style.display = "none";
            editModal.style.display = "none";
        }
    }
    for (var i = 0; i < allBtnClose.length; i++) {
        allBtnClose[i].onclick = function() {
            modal.style.display = "none";
            editModal.style.display = "none";
        }
    }
});
</script>
