@extends('admins.layouts.master')
@section('title', 'Gallery Media Management')

@push('css')
<style>
    .gm-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 18px;
    }
    .gm-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }
    .gm-search {
        position: relative;
        width: 280px;
        max-width: 100%;
    }
    .gm-search input {
        padding-left: 34px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        height: 38px;
    }
    .gm-search i,
    .gm-search svg {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        width: 15px;
        height: 15px;
    }
    .gm-actions {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .gm-hint {
        font-size: 13px;
        color: #6b7280;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .gm-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 14px;
    }
    @media (max-width: 1399px) { .gm-grid { grid-template-columns: repeat(5, minmax(0, 1fr)); } }
    @media (max-width: 1199px) { .gm-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    @media (max-width: 991px)  { .gm-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (max-width: 575px)  { .gm-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }

    .gm-item {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
        cursor: grab;
        transition: border-color 0.15s ease, opacity 0.15s ease;
    }
    .gm-item:active { cursor: grabbing; }
    .gm-item.gm-dragging {
        opacity: 0.45;
        border-color: #f28e2c;
    }
    .gm-item.gm-over {
        border-color: #f28e2c;
    }
    .gm-thumb {
        position: relative;
        width: 100%;
        aspect-ratio: 1 / 1;
        background: #f3f4f6;
        overflow: hidden;
    }
    .gm-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        pointer-events: none;
    }
    .gm-badge {
        position: absolute;
        top: 6px;
        left: 6px;
        background: rgba(17, 24, 39, 0.85);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 4px;
        line-height: 1.4;
    }
    .gm-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 7px 9px;
        border-top: 1px solid #f1f5f9;
        gap: 6px;
    }
    .gm-label {
        font-size: 12px;
        color: #4b5563;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .gm-del {
        border: 0;
        background: #fef2f2;
        color: #dc2626;
        width: 26px;
        height: 26px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
    }
    .gm-del:hover {
        background: #fee2e2;
    }
    .gm-empty {
        text-align: center;
        padding: 48px 16px;
        color: #6b7280;
        border: 1px dashed #d1d5db;
        border-radius: 8px;
    }
</style>
@endpush

@section('content')
<div class="content-body">
    <div class="gm-card">
        <div class="gm-toolbar">
            <div class="gm-search">
                <i data-feather="search"></i>
                <input type="text" id="gmSearchInput" class="form-control" placeholder="Search gallery photos...">
            </div>
            <div class="gm-actions">
                <span class="gm-hint">
                    <i data-feather="grid" style="width:14px;height:14px;"></i>
                    Drag cards to reorder
                </span>
                <input type="file" id="gmBulkInput" accept="image/*" multiple style="display:none;">
                <button type="button" class="btn btn-primary" id="gmUploadBtn">
                    <i data-feather="plus" style="width:15px;height:15px;"></i>
                    <span>Upload Photos</span>
                </button>
            </div>
        </div>

        @if($items->count() > 0)
            <div class="gm-grid" id="gmGrid">
                @foreach($items as $index => $item)
                    <div class="gm-item" draggable="true" data-id="{{ $item->id }}" data-label="photo #{{ $item->id }}">
                        <div class="gm-thumb">
                            <span class="gm-badge">#{{ $index + 1 }}</span>
                            <img src="{{ asset($item->image) }}" alt="Photo #{{ $item->id }}" loading="lazy">
                        </div>
                        <div class="gm-meta">
                            <span class="gm-label">Photo #{{ $item->id }}</span>
                            <button type="button"
                                    class="gm-del"
                                    data-url="{{ route('admin.gallery.delete', ['id' => $item->id]) }}"
                                    title="Delete">
                                <i data-feather="trash-2" style="width:13px;height:13px;"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="gm-empty">
                <p class="mb-1">No gallery photos uploaded yet.</p>
                <small>Click <strong>+ Upload Photos</strong> to upload multiple images at once.</small>
            </div>
        @endif
    </div>
</div>
@endsection

@push('js')
<script>
(function () {
    const uploadBtn = document.getElementById('gmUploadBtn');
    const bulkInput = document.getElementById('gmBulkInput');
    const searchInput = document.getElementById('gmSearchInput');
    const grid = document.getElementById('gmGrid');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

    if (uploadBtn && bulkInput) {
        uploadBtn.addEventListener('click', () => bulkInput.click());
        bulkInput.addEventListener('change', async function () {
            const files = Array.from(this.files || []);
            if (!files.length) return;

            const originalHtml = uploadBtn.innerHTML;
            uploadBtn.disabled = true;

            let uploaded = 0;
            let failedMsg = '';

            for (let i = 0; i < files.length; i++) {
                uploadBtn.innerHTML = '<span>Uploading ' + (i + 1) + '/' + files.length + '...</span>';
                const formData = new FormData();
                formData.append('_token', csrfToken);
                formData.append('images[]', files[i]);

                try {
                    const res = await fetch('{{ route("admin.gallery.bulkUpload") }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });
                    const data = await res.json();
                    if (res.ok && data.status) {
                        uploaded++;
                    } else {
                        const firstErr = data.errors ? Object.values(data.errors)[0]?.[0] : null;
                        failedMsg = firstErr || data.errorMessage || data.message || 'Upload failed.';
                    }
                } catch (e) {
                    failedMsg = 'Network error while uploading ' + files[i].name;
                }
            }

            uploadBtn.disabled = false;
            uploadBtn.innerHTML = originalHtml;
            bulkInput.value = '';

            if (uploaded > 0) {
                if (typeof toastr !== 'undefined') toastr.success(uploaded + ' photo(s) uploaded!');
                if (failedMsg && typeof toastr !== 'undefined') toastr.error(failedMsg);
                window.location.reload();
            } else if (failedMsg && typeof toastr !== 'undefined') {
                toastr.error(failedMsg);
            }
        });
    }

    if (searchInput && grid) {
        searchInput.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            grid.querySelectorAll('.gm-item').forEach(item => {
                const label = (item.getAttribute('data-label') || '').toLowerCase();
                item.style.display = !q || label.includes(q) ? '' : 'none';
            });
        });
    }

    if (grid) {
        let dragged = null;

        function refreshBadges() {
            grid.querySelectorAll('.gm-item').forEach((item, idx) => {
                const badge = item.querySelector('.gm-badge');
                if (badge) badge.textContent = '#' + (idx + 1);
            });
        }

        async function saveOrder() {
            const order = Array.from(grid.querySelectorAll('.gm-item')).map(el => parseInt(el.dataset.id, 10));
            try {
                const res = await fetch('{{ route("admin.gallery.reorder") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ order })
                });
                const data = await res.json();
                if (data.status && typeof toastr !== 'undefined') {
                    toastr.success('Order saved!');
                }
            } catch (e) {
                if (typeof toastr !== 'undefined') toastr.error('Failed to save order.');
            }
        }

        grid.addEventListener('click', async e => {
            const btn = e.target.closest('.gm-del');
            if (!btn) return;
            e.preventDefault();
            e.stopPropagation();

            const url = btn.getAttribute('data-url');
            if (!url) return;

            let confirmed = false;
            if (typeof Swal !== 'undefined') {
                const res = await Swal.fire({
                    title: 'Delete this photo?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Yes, delete'
                });
                confirmed = res.isConfirmed;
            } else {
                confirmed = confirm('Delete this photo?');
            }
            if (!confirmed) return;

            btn.disabled = true;
            try {
                const res = await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (data.status) {
                    const card = btn.closest('.gm-item');
                    if (card) card.remove();
                    refreshBadges();
                    if (typeof toastr !== 'undefined') toastr.success(data.message || 'Deleted!');
                } else {
                    btn.disabled = false;
                    if (typeof toastr !== 'undefined') toastr.error(data.warningMessage || data.errorMessage || 'Delete failed.');
                }
            } catch (err) {
                btn.disabled = false;
                if (typeof toastr !== 'undefined') toastr.error('Delete failed. Please try again.');
            }
        });

        grid.addEventListener('dragstart', e => {
            const item = e.target.closest('.gm-item');
            if (!item) return;
            dragged = item;
            item.classList.add('gm-dragging');
            e.dataTransfer.effectAllowed = 'move';
        });

        grid.addEventListener('dragend', () => {
            if (dragged) dragged.classList.remove('gm-dragging');
            grid.querySelectorAll('.gm-over').forEach(el => el.classList.remove('gm-over'));
            dragged = null;
        });

        grid.addEventListener('dragover', e => {
            e.preventDefault();
            const target = e.target.closest('.gm-item');
            if (!target || target === dragged) return;
            target.classList.add('gm-over');
        });

        grid.addEventListener('dragleave', e => {
            const target = e.target.closest('.gm-item');
            if (target) target.classList.remove('gm-over');
        });

        grid.addEventListener('drop', e => {
            e.preventDefault();
            const target = e.target.closest('.gm-item');
            if (!target || !dragged || target === dragged) return;
            target.classList.remove('gm-over');

            const items = Array.from(grid.querySelectorAll('.gm-item'));
            const dragIdx = items.indexOf(dragged);
            const dropIdx = items.indexOf(target);
            if (dragIdx < dropIdx) {
                target.after(dragged);
            } else {
                target.before(dragged);
            }
            refreshBadges();
            saveOrder();
        });
    }
})();
</script>
@endpush
