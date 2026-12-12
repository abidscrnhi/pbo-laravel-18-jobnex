<!DOCTYPE html><html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;color:#17506e;font-size:11px} h1{font-size:18px} table{width:100%;border-collapse:collapse} th,td{border:1px solid #B9E2FA;padding:5px} th{background:#EAF6FE}
</style></head><body>
<h1>Laporan Rekrutmen JOBNEX</h1><p>Find Your Career, Build Your Future. · Dibuat {{ $report['generated_at'] }}</p>
<p>Total: {{ $report['total_applications'] }} · Lolos: {{ $report['passed'] }} · Belum/Tidak Lolos: {{ $report['failed'] }}</p>
<table><thead><tr><th>No</th><th>Pelamar</th><th>Lowongan</th><th>Status</th><th>Admin</th><th>Teknis</th><th>Wawancara</th><th>Akhir</th><th>Grade</th><th>Hasil</th></tr></thead><tbody>
@foreach($applications as $a)<tr><td>{{ $loop->iteration }}</td><td>{{ $a->user->name }}</td><td>{{ $a->jobVacancy->title }}</td><td>{{ $a->status }}</td><td>{{ $a->selectionResult?->admin_score ?? '-' }}</td><td>{{ $a->selectionResult?->technical_score ?? '-' }}</td><td>{{ $a->selectionResult?->interview_score ?? '-' }}</td><td>{{ $a->selectionResult?->final_score ?? '-' }}</td><td>{{ $a->selectionResult?->grade ?? '-' }}</td><td>{{ $a->selectionResult?->result ?? '-' }}</td></tr>@endforeach
</tbody></table></body></html>
