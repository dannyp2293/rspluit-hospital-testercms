@extends('layouts.base-adminpage')
@section('title', 'Log API Dashboard')

@section('content')
<section class="page-content container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Log API Dashboard</h5>
        </div>

        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3">
                    <select id="api-filter-level" class="form-select form-select-sm">
                        <option value="">All Levels</option>
                        <option value="error">ERROR</option>
                        <option value="warning">WARNING</option>
                        <option value="info">INFO</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="text" id="api-filter-date" class="form-control form-control-sm" placeholder="Filter by Date" autocomplete="off" readonly>
                </div>
                 <div class="col-md-3">
                    <input type="text" id="api-filter-search" class="form-control form-control-sm" placeholder="Search log...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-sm" id="api-log-table">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 20%">Time</th>
                            <th style="width: 10%">Level</th>
                            <th>Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td colspan="3" class="text-center">Loading API logs...</td></tr>
                    </tbody>
                </table>
            </div>
            <div id="api-pagination" class="mt-3"></div>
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
let apiCurrentPage = 1;
let apiCurrentLevel = '';
let apiCurrentDate = '';
let apiCurrentSearch = '';

function renderApiLogs(tbody, logs) {
    tbody.innerHTML = '';
    logs.forEach(log => {
        let textColor = 'text-dark';
        if (log.level === 'error') textColor = 'text-danger';
        else if (log.level === 'warning') textColor = 'text-warning';
        else if (log.level === 'info') textColor = 'text-primary';

        const escapedMsg = (log.message || '').replace(/</g, "&lt;").replace(/>/g, "&gt;");
        const escapedFull = (log.full || '').replace(/</g, "&lt;").replace(/>/g, "&gt;");

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="${textColor}">${log.time || '-'}</td>
            <td class="${textColor}"><strong>${(log.level || '').toUpperCase()}</strong></td>
            <td><a href="#" class="log-detail-link ${textColor}" data-full="${encodeURIComponent(escapedFull)}">${escapedMsg}</a></td>
        `;
        tbody.appendChild(tr);
    });
}

function loadApiLogs(page = 1, level = '', date = '', search = '') {
    let url = `{{ route('log-dashboard.api.data') }}?page=${page}`;
    if (level) url += `&level=${level}`;
    if (date) url += `&date=${date}`;
    if (search) url += `&search=${encodeURIComponent(search)}`;

    fetch(url)
        .then(res => res.json())
        .then(res => {
            const tbody = document.querySelector('#api-log-table tbody');
            const pagination = document.getElementById('api-pagination');
            tbody.innerHTML = '';
            pagination.innerHTML = '';

            if (!res.data || res.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center">No API logs found.</td></tr>';
                return;
            }

            renderApiLogs(tbody, res.data);

            let pag = res.pagination;
            for (let i = 1; i <= pag.last_page; i++) {
                const btn = document.createElement('button');
                btn.textContent = i;
                btn.className = 'btn btn-sm me-1 ' + (i === pag.current_page ? 'btn-primary' : 'btn-outline-primary');
                btn.onclick = () => {
                    apiCurrentPage = i;
                    loadApiLogs(apiCurrentPage, apiCurrentLevel, apiCurrentDate);
                };
                pagination.appendChild(btn);
            }
        })
        .catch(err => {
            const tbody = document.querySelector('#api-log-table tbody');
            tbody.innerHTML = `<tr><td colspan="3" class="text-danger">Error loading API logs: ${err.message}</td></tr>`;
        });
}

document.addEventListener('DOMContentLoaded', function () {
    // Datepicker API
    $('#api-filter-date').datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true,
        todayHighlight: true,
        orientation: 'bottom auto'
    }).on('changeDate', function () {
        apiCurrentDate = $('#api-filter-date').val();
        apiCurrentPage = 1;
        loadApiLogs(apiCurrentPage, apiCurrentLevel, apiCurrentDate, apiCurrentSearch);
    });

    // Default tanggal hari ini
    const today = new Date();
    const formattedToday = today.toISOString().split('T')[0];
    $('#api-filter-date').datepicker('update', formattedToday);
    apiCurrentDate = formattedToday;

    // Load default API logs
    loadApiLogs();

    // Event click API log detail
    document.querySelector('#api-log-table').addEventListener('click', function (e) {
        if (e.target.classList.contains('log-detail-link')) {
            e.preventDefault();
            const full = decodeURIComponent(e.target.dataset.full || '');
            document.getElementById('log-detail-content').innerText = full;
            new bootstrap.Modal(document.getElementById('logDetailModal')).show();
        }
    });

    // Filter level API
    document.getElementById('api-filter-level').addEventListener('change', function () {
        apiCurrentLevel = this.value;
        apiCurrentPage = 1;
        loadApiLogs(apiCurrentPage, apiCurrentLevel, apiCurrentDate, apiCurrentSearch);
    });

    document.getElementById('api-filter-search').addEventListener('input', function () {
        apiCurrentSearch = this.value;
        apiCurrentPage = 1;
        loadApiLogs(apiCurrentPage, apiCurrentLevel, apiCurrentDate, apiCurrentSearch);
    });

    // Auto-refresh tiap 5 detik
    setInterval(() => loadApiLogs(apiCurrentPage, apiCurrentLevel, apiCurrentDate, apiCurrentSearch), 5000);
});
</script>
@endpush
