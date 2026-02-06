@extends('layouts.base-adminpage')
@section('title', 'Log Dashboard')

@section('content')
<section class="page-content container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Log Dashboard</h5>
            <button id="btn-clear-log" class="btn btn-danger btn-sm">🧹 Clear Log</button>
        </div>

        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3">
                    <select id="filter-level" class="form-select form-select-sm">
                        <option value="">All Levels</option>
                        <option value="error">ERROR</option>
                        <option value="warning">WARNING</option>
                        <option value="info">INFO</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="text" id="filter-date" class="form-control form-control-sm" placeholder="Filter by Date" autocomplete="off" readonly>
                </div>
                <div class="col-md-3">
                    <input type="text" id="filter-search" class="form-control form-control-sm" placeholder="Search log...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-sm" id="log-table">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 20%">Time</th>
                            <th style="width: 10%">Level</th>
                            <th>Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td colspan="3" class="text-center">Loading log...</td></tr>
                    </tbody>
                </table>
            </div>

            <div id="pagination" class="mt-3"></div>
        </div>
    </div>
</section>

<!-- Modal -->
<div class="modal fade" id="logDetailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title text-white">Log Detail</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <pre id="log-detail-content" class="text-wrap text-break bg-light p-3 border rounded" style="max-height:500px; overflow:auto"></pre>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script-js')
<script src="{{ asset('assets/frontpage/js/sweetalert2@11.js') }}"></script>
<script>
let currentPage = 1;
let currentLevel = '';
let currentDate = '';
let currentSearch = '';

function loadLogs(page = 1, level = '', date = '', search = '') {
    let url = `{{ route('log-dashboard.data') }}?page=${page}`;
    if (level) url += `&level=${level}`;
    if (date) url += `&date=${date}`;
    if (search) url += `&search=${encodeURIComponent(search)}`;

    fetch(url)
        .then(res => res.json())
        .then(res => {
            const tbody = document.querySelector('#log-table tbody');
            const pagination = document.getElementById('pagination');
            tbody.innerHTML = '';
            pagination.innerHTML = '';

            if (!res.data || res.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center">No logs found.</td></tr>';
                return;
            }

            res.data.forEach(log => {
                const tr = document.createElement('tr');
                // let rowClass = 'bg-white';
                // let textColor = 'text-dark';

                // if (log.level === 'error') {
                //     rowClass = 'bg-danger-subtle';
                //     textColor = 'text-danger';
                // } else if (log.level === 'warning') {
                //     rowClass = 'bg-warning-subtle';
                //     textColor = 'text-dark';
                // } else {
                //     rowClass = 'bg-light';
                //     textColor = 'text-secondary';
                // }

                let rowClass = '';
                let textColor = 'text-dark';

                if (log.level === 'error') {
                    textColor = 'text-danger';
                } else if (log.level === 'warning') {
                    textColor = 'text-warning';
                } else if (log.level === 'info') {
                    textColor = 'text-primary';
                }

                const escapedMsg = (log.message || '').replace(/</g, "&lt;").replace(/>/g, "&gt;");
                const escapedFull = (log.full || '').replace(/</g, "&lt;").replace(/>/g, "&gt;");

                tr.className = rowClass;
                tr.innerHTML = `
                    <td class="${textColor}">${log.time || '-'}</td>
                    <td class="${textColor}"><strong>${(log.level || '').toUpperCase()}</strong></td>
                    <td><a href="#" class="log-detail-link ${textColor}" data-full="${encodeURIComponent(escapedFull)}">${escapedMsg}</a></td>
                `;
                tbody.appendChild(tr);
            });

            let pag = res.pagination;
            for (let i = 1; i <= pag.last_page; i++) {
                const btn = document.createElement('button');
                btn.textContent = i;
                btn.className = 'btn btn-sm me-1 ' + (i === pag.current_page ? 'btn-primary' : 'btn-outline-primary');
                btn.onclick = () => {
                    currentPage = i;
                    loadLogs(currentPage, currentLevel, currentDate, currentSearch);
                };
                pagination.appendChild(btn);
            }
        })
        .catch(err => {
            const tbody = document.querySelector('#log-table tbody');
            tbody.innerHTML = `<tr><td colspan="3" class="text-danger">Error loading logs: ${err.message}</td></tr>`;
        });
}

document.addEventListener('DOMContentLoaded', function () {
    // ⬇ Tambahkan di sini
    $('#filter-date').datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true,
        todayHighlight: true,
        orientation: 'bottom auto'
    }).on('changeDate', function () {
        currentDate = $('#filter-date').val();
        currentPage = 1;
        loadLogs(currentPage, currentLevel, currentDate, currentSearch);
    });

       // ⬇ Tambahkan default tanggal hari ini
    const today = new Date();
    const formattedToday = today.toISOString().split('T')[0];
    $('#filter-date').datepicker('update', formattedToday);
    currentDate = formattedToday;

    loadLogs();

    document.querySelector('#log-table').addEventListener('click', function (e) {
        if (e.target.classList.contains('log-detail-link')) {
            e.preventDefault();
            const full = decodeURIComponent(e.target.dataset.full || '');
            document.getElementById('log-detail-content').innerText = full;
            new bootstrap.Modal(document.getElementById('logDetailModal')).show();
        }
    });

    document.getElementById('btn-clear-log').addEventListener('click', function () {
        Swal.fire({
            title: 'Hapus semua log?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route('log-dashboard.clear') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                }).then(() => {
                    loadLogs();
                    Swal.fire('Log dikosongkan!', '', 'success');
                });
            }
        });
    });

    document.getElementById('filter-level').addEventListener('change', function () {
        currentLevel = this.value;
        currentPage = 1;
        loadLogs(currentPage, currentLevel, currentDate, currentSearch);
    });

     // 👉 **Search textbox realtime**
    document.getElementById('filter-search').addEventListener('input', function () {
        currentSearch = this.value;
        currentPage = 1;
        loadLogs(currentPage, currentLevel, currentDate, currentSearch);
    });

    setInterval(() => loadLogs(currentPage, currentLevel, currentDate, currentSearch), 5000);
});
</script>
@endpush
