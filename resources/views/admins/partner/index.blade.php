@extends('admins.layouts.master')
@section('title', 'Partner Logos Management')

@push('css')
<style>
    .pm-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 18px;
    }
    .pm-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }
    .pm-search {
        position: relative;
        width: 280px;
        max-width: 100%;
    }
    .pm-search input {
        padding-left: 34px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        height: 38px;
    }
    .pm-search i,
    .pm-search svg {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        width: 15px;
        height: 15px;
    }
    .pm-actions {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .pm-hint {
        font-size: 13px;
        color: #6b7280;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .pm-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 14px;
    }
    @media (max-width: 1399px) { .pm-grid { grid-template-columns: repeat(5, minmax(0, 1fr)); } }
    @media (max-width: 1199px) { .pm-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    @media (max-width: 991px)  { .pm-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (max-width: 575px)  { .pm-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }

    .pm-item {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
        cursor: grab;
        transition: border-color 0.15s ease, opacity 0.15s ease;
    }
    .pm-item:active { cursor: grabbing; }
    .pm-item.pm-dragging {
        opacity: 0.45;
        border-color: #f28e2c;
    }
    .pm-item.pm-over {
        border-color: #f28e2c;
    }
    .pm-thumb {
        position: relative;
        width: 100%;
        aspect-ratio: 4 / 3;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 14px;
    }
    .pm-thumb img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        display: block;
        pointer-events: none;
    }
    .pm-badge {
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
    .pm-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 7px 9px;
        border-top: 1px solid #f1f5f9;
        gap: 6px;
    }
    .pm-label {
        font-size: 12px;
        color: #4b5563;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .pm-del {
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
    .pm-del:hover {
        background: #fee2e2;
    }
    .pm-empty {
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
    <div class="pm-card">
        <div class="pm-toolbar">
            <div class="pm-search">
                <i data-feather="search"></i>
                <input type="text" id="pmSearchInput" class="form-control" placeholder="Search partner logos...">
            </div>
            <div class="pm-actions">
                <span class="pm-hint">
                    <i data-feather="grid" style="width:14px;height:14px;"></i>
                    Drag cards to reorder
                </span>
                <input type="file" id="pmBulkInput" accept="image/*" multiple style="display:none;">
                <button type="button" class="btn btn-primary" id="pmUploadBtn">
                    <i data-feather="plus" style="width:15px;height:15px;"></i>
                    <span>Upload Logos</span>
                </button>
            </div>
        </div>

        @if($items->count() > 0)
            <div class="pm-grid" id="pmGrid">
                @foreach($items as $index => $item)
                    <div class="pm-item" draggable="true" data-id="{{ $item->id }}" data-label="{{ strtolower($item->name ?? ('partner #' . $item->id)) }}">
                        <div class="pm-thumb">
                            <span class="pm-badge">#{{ $index + 1 }}</span>
                            <img src="{{ asset($item->logo) }}" alt="{{ $item->name ?? 'Partner Logo' }}" loading="lazy">
                        </div>
                        <div class="pm-meta">
                            <span class="pm-label">{{ $item->name ?: ('Partner #' . $item->id) }}</span>
                            <button type="button"
                                    class="pm-del"
                                    data-url="{{ route('admin.partner.delete', ['id' => $item->id]) }}"
                                    title="Delete">
                                <i data-feather="trash-2" style="width:13px;height:13px;"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="pm-empty">
                <p class="mb-1">No partner logos uploaded yet.</p>
                <small>Click <strong>+ Upload Logos</strong> to upload multiple partner logos at once.</small>
            </div>
        @endif
    </div>
</div>
@endsection

@push('js')
<script>
(function () {
    const uploadBtn = document.getElementById('pmUploadBtn');
    const bulkInput = document.getElementById('pmBulkInput');
    const searchInput = document.getElementById('pmSearchInput');
    const grid = document.getElementById('pmGrid');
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
                formData.append('logos[]', files[i]);

                try {
                    const res = await fetch('{{ route("admin.partner.bulkUpload") }}', {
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
                if (typeof toastr !== 'undefined') toastr.success(uploaded + ' logo(s) uploaded!');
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
            grid.querySelectorAll('.pm-item').forEach(item => {
                const label = (item.getAttribute('data-label') || '').toLowerCase();
                item.style.display = !q || label.includes(q) ? '' : 'none';
            });
        });
    }

    if (grid) {
        let dragged = null;

        function refreshBadges() {
            grid.querySelectorAll('.pm-item').forEach((item, idx) => {
                const badge = item.querySelector('.pm-badge');
                if (badge) badge.textContent = '#' + (idx + 1);
            });
        }

        async function saveOrder() {
            const order = Array.from(grid.querySelectorAll('.pm-item')).map(el => parseInt(el.dataset.id, 10));
            try {
                const res = await fetch('{{ route("admin.partner.reorder") }}', {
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
            const btn = e.target.closest('.pm-del');
            if (!btn) return;
            e.preventDefault();
            e.stopPropagation();

            const url = btn.getAttribute('data-url');
            if (!url) return;

            let confirmed = false;
            if (typeof Swal !== 'undefined') {
                const res = await Swal.fire({
                    title: 'Delete this logo?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Yes, delete'
                });
                confirmed = res.isConfirmed;
            } else {
                confirmed = confirm('Delete this logo?');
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
                    const card = btn.closest('.pm-item');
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
            const item = e.target.closest('.pm-item');
            if (!item) return;
            dragged = item;
            item.classList.add('pm-dragging');
            e.dataTransfer.effectAllowed = 'move';
        });

        grid.addEventListener('dragend', () => {
            if (dragged) dragged.classList.remove('pm-dragging');
            grid.querySelectorAll('.pm-over').forEach(el => el.classList.remove('pm-over'));
            dragged = null;
        });

        grid.addEventListener('dragover', e => {
            e.preventDefault();
            const target = e.target.closest('.pm-item');
            if (!target || target === dragged) return;
            target.classList.add('pm-over');
        });

        grid.addEventListener('dragleave', e => {
            const target = e.target.closest('.pm-item');
            if (target) target.classList.remove('pm-over');
        });

        grid.addEventListener('drop', e => {
            e.preventDefault();
            const target = e.target.closest('.pm-item');
            if (!target || !dragged || target === dragged) return;
            target.classList.remove('pm-over');

            const items = Array.from(grid.querySelectorAll('.pm-item'));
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
