<?php
$filters = $meetingFilters ?? ['start_date' => '', 'end_date' => ''];
$rows = $meetingRows ?? [];
$calendarRows = $meetingCalendarRows ?? [];
$calendarMonth = (string) ($meetingCalendarMonth ?? date('Y-m'));
if (!preg_match('/^\d{4}-\d{2}$/', $calendarMonth)) {
    $calendarMonth = date('Y-m');
}
$monthStart = strtotime($calendarMonth . '-01');
$daysInMonth = (int) date('t', $monthStart);
$firstWeekday = (int) date('N', $monthStart);
$monthNames = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$calendarTitle = ($monthNames[(int) date('n', $monthStart)] ?? date('F', $monthStart)) . ' ' . date('Y', $monthStart);
$prevMonth = date('Y-m', strtotime('-1 month', $monthStart));
$nextMonth = date('Y-m', strtotime('+1 month', $monthStart));
$eventsByDate = [];
foreach ($calendarRows as $row) {
    $dateKey = (string) ($row['calendar_date'] ?? $row['meeting_date'] ?? '');
    if ($dateKey === '') {
        continue;
    }
    if (!isset($eventsByDate[$dateKey])) {
        $eventsByDate[$dateKey] = [];
    }
    $eventsByDate[$dateKey][] = $row;
}
$calendarCells = [];
for ($i = 1; $i < $firstWeekday; $i++) {
    $calendarCells[] = null;
}
for ($day = 1; $day <= $daysInMonth; $day++) {
    $calendarCells[] = sprintf('%s-%02d', $calendarMonth, $day);
}
while (count($calendarCells) % 7 !== 0) {
    $calendarCells[] = null;
}
$today = date('Y-m-d');
?>
<style>
.meeting-calendar-page{display:flex;flex-direction:column;gap:20px;padding:8px 0 0}
.meeting-calendar-header{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap}
.meeting-calendar-header h1{margin:0;font-size:26px;line-height:1.05;color:#102544}
.meeting-calendar-header p{margin:8px 0 0;color:#6c7c95;font-size:14px;max-width:780px}
.meeting-calendar-add-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-width:140px;height:42px;padding:0 18px;border-radius:14px;background:linear-gradient(135deg,#2853f4,#1c7ef7);color:#fff;text-decoration:none;font-size:14px;font-weight:800;box-shadow:0 14px 28px rgba(42,88,244,.24)}
.meeting-calendar-add-btn svg{width:16px;height:16px;stroke:currentColor;stroke-width:2;fill:none}
.meeting-calendar-card,.meeting-list-card{background:#fff;border:1px solid #e7edf7;border-radius:28px;box-shadow:0 18px 38px rgba(18,35,66,.06)}
.meeting-calendar-shell{padding:22px}
.meeting-calendar-toolbar{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:18px}
.meeting-calendar-nav{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.meeting-calendar-nav a,.meeting-calendar-nav span{display:inline-flex;align-items:center;justify-content:center;min-height:40px;padding:0 14px;border-radius:14px;text-decoration:none}
.meeting-calendar-nav a{background:#eef4ff;color:#2157d4;font-weight:700}
.meeting-calendar-nav .meeting-calendar-title{background:#f7f9fc;color:#12294f;font-weight:800;min-width:180px}
.meeting-calendar-subtitle{font-size:13px;color:#8291a8}
.meeting-calendar-grid{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:10px}
.meeting-calendar-weekday{padding:0 10px 4px;font-size:12px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#92a0b8}
.meeting-calendar-day{min-height:158px;border:1px solid #e7edf7;border-radius:20px;padding:12px 12px 10px;background:#fbfcff;display:flex;flex-direction:column;gap:8px}
.meeting-calendar-day.is-today{border-color:#6b8dff;box-shadow:0 0 0 2px rgba(82,119,255,.12)}
.meeting-calendar-day.is-empty{background:linear-gradient(180deg,#fbfcff,#f5f7fb);border-style:dashed}
.meeting-calendar-date{display:flex;align-items:center;justify-content:space-between;font-size:13px;font-weight:800;color:#19345e}
.meeting-calendar-count{display:inline-flex;align-items:center;justify-content:center;min-width:24px;height:24px;padding:0 8px;border-radius:999px;background:#e8f0ff;color:#2157d4;font-size:11px;font-weight:800}
.meeting-calendar-events{display:flex;flex-direction:column;gap:6px;min-height:0}
.meeting-calendar-event{display:flex;flex-direction:column;gap:4px;padding:8px 10px;border-radius:14px;background:linear-gradient(135deg,#eef4ff,#f7f9ff);border:1px solid #dfe8ff}
.meeting-calendar-event-head{display:flex;align-items:center;justify-content:space-between;gap:8px}
.meeting-calendar-event strong{font-size:12px;line-height:1.25;color:#183767}
.meeting-calendar-event span{font-size:11px;color:#64748b}
.meeting-calendar-tag{display:inline-flex;align-items:center;min-height:20px;padding:0 8px;border-radius:999px;background:#dff4ea;color:#107c41;font-size:10px;font-weight:800;letter-spacing:.04em;text-transform:uppercase}
.meeting-calendar-tag.repeat{background:#fff2dd;color:#d97706}
.meeting-calendar-empty-note{font-size:12px;color:#9aa7bb;margin-top:auto}
.meeting-calendar-filter{display:grid;grid-template-columns:minmax(160px,.9fr) minmax(160px,.9fr) 56px;gap:12px;align-items:center}
.meeting-calendar-field,.meeting-calendar-search-btn{height:38px;border:1px solid #d7dfeb;background:#fff;border-radius:14px}
.meeting-calendar-field{padding:0 14px;font-size:13px;color:#253858;width:100%;box-sizing:border-box}
.meeting-calendar-search-btn{display:flex;align-items:center;justify-content:center;color:#5d6b82;box-shadow:0 10px 18px rgba(30,41,59,.05);cursor:pointer}
.meeting-calendar-search-btn svg{width:18px;height:18px;stroke:currentColor;stroke-width:2;fill:none}
.meeting-list-head{padding:20px 22px 0}
.meeting-list-head h2{margin:0;font-size:20px;color:#13233f}
.meeting-list-head p{margin:6px 0 0;color:#7b8aa0;font-size:13px}
.meeting-table-wrap{overflow-x:auto;padding:14px 22px 22px}
.meetings-table{width:100%;min-width:1320px;border-collapse:separate;border-spacing:0}
.meetings-table th{font-size:10px;letter-spacing:.15em;text-transform:uppercase;color:#92a0b8;font-weight:800;padding:16px 18px 14px;text-align:left;border-top:1px solid #eef2f8;border-bottom:1px solid #eef2f8;white-space:nowrap}
.meetings-table td{padding:18px;border-bottom:1px solid #eef2f8;color:#1d2b45;font-size:14px;vertical-align:top}
.meetings-table tbody tr:last-child td{border-bottom:none}
.meetings-type,.meetings-repeat{display:inline-flex;align-items:center;min-height:24px;padding:0 10px;border-radius:999px;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
.meetings-type{background:#fff2dd;color:#f59b13}
.meetings-repeat{background:#e8f0ff;color:#2157d4}
.meetings-actions{display:flex;align-items:center;gap:10px;white-space:nowrap}
.meetings-action{display:inline-flex;align-items:center;justify-content:center;width:18px;height:18px;color:#94a3bd;text-decoration:none}
.meetings-action svg{width:16px;height:16px;stroke:currentColor;stroke-width:1.9;fill:none}
.meetings-empty{padding:42px 22px;text-align:center;color:#7f8da4}
.meetings-empty strong{display:block;font-size:18px;color:#1d2b45;margin-bottom:6px}
@media (max-width:980px){.meeting-calendar-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.meeting-calendar-filter{grid-template-columns:1fr 1fr}.meeting-calendar-search-btn{width:56px}.meeting-calendar-shell,.meeting-table-wrap{padding-left:16px;padding-right:16px}}
@media (max-width:700px){.meeting-calendar-grid{grid-template-columns:1fr}.meeting-calendar-day{min-height:auto}.meeting-calendar-filter{grid-template-columns:1fr}.meeting-calendar-search-btn{width:100%}.meeting-calendar-nav{width:100%}.meeting-calendar-nav .meeting-calendar-title{flex:1}}
</style>

<div class="meeting-calendar-page">
    <div class="meeting-calendar-header">
        <div>
            <h1>Kalender Event Bulanan</h1>
            <p>Isi kalender menampilkan event yang terjadi pada bulan berjalan. Event bisa dibuat sekali saja atau diatur berulang setiap bulan supaya tanggal yang sama otomatis muncul di bulan berikutnya.</p>
        </div>
        <a class="meeting-calendar-add-btn" href="index.php?route=meetings&amp;create=1">
            <svg viewBox="0 0 24 24"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
            <span>Tambah Event</span>
        </a>
    </div>

    <div class="meeting-calendar-card">
        <div class="meeting-calendar-shell">
            <div class="meeting-calendar-toolbar">
                <div>
                    <div class="meeting-calendar-nav">
                        <a href="index.php?route=meetings&amp;month=<?php echo e($prevMonth); ?>">&larr; Bulan Sebelumnya</a>
                        <span class="meeting-calendar-title"><?php echo e($calendarTitle); ?></span>
                        <a href="index.php?route=meetings&amp;month=<?php echo e($nextMonth); ?>">Bulan Berikutnya &rarr;</a>
                    </div>
                    <div class="meeting-calendar-subtitle">Event bulanan akan ditaruh otomatis pada tanggal yang sama di setiap bulan.</div>
                </div>

                <form method="get" action="index.php" class="meeting-calendar-filter">
                    <input type="hidden" name="route" value="meetings">
                    <input type="hidden" name="month" value="<?php echo e($calendarMonth); ?>">
                    <input class="meeting-calendar-field" type="date" name="start_date" value="<?php echo e((string) ($filters['start_date'] ?? '')); ?>" placeholder="Tanggal Mulai">
                    <input class="meeting-calendar-field" type="date" name="end_date" value="<?php echo e((string) ($filters['end_date'] ?? '')); ?>" placeholder="Tanggal Akhir">
                    <button class="meeting-calendar-search-btn" type="submit" aria-label="Cari">
                        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
                    </button>
                </form>
            </div>

            <div class="meeting-calendar-grid" style="margin-bottom:10px;">
                <?php foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $weekday): ?>
                    <div class="meeting-calendar-weekday"><?php echo e($weekday); ?></div>
                <?php endforeach; ?>
            </div>
            <div class="meeting-calendar-grid">
                <?php foreach ($calendarCells as $dateValue): ?>
                    <?php if ($dateValue === null): ?>
                        <div class="meeting-calendar-day is-empty"></div>
                    <?php else: ?>
                        <?php $dateEvents = $eventsByDate[$dateValue] ?? []; ?>
                        <div class="meeting-calendar-day<?php echo $dateValue === $today ? ' is-today' : ''; ?>">
                            <div class="meeting-calendar-date">
                                <span><?php echo e(date('d', strtotime($dateValue))); ?></span>
                                <?php if ($dateEvents): ?><span class="meeting-calendar-count"><?php echo e((string) count($dateEvents)); ?> event</span><?php endif; ?>
                            </div>
                            <div class="meeting-calendar-events">
                                <?php if (!$dateEvents): ?>
                                    <div class="meeting-calendar-empty-note">Belum ada event.</div>
                                <?php else: ?>
                                    <?php foreach (array_slice($dateEvents, 0, 3) as $event): ?>
                                        <div class="meeting-calendar-event">
                                            <div class="meeting-calendar-event-head">
                                                <strong><?php echo e((string) ($event['meeting_name'] ?? 'Event')); ?></strong>
                                                <span class="meeting-calendar-tag<?php echo ((int) ($event['repeat_monthly'] ?? 0) === 1) ? ' repeat' : ''; ?>"><?php echo e((string) ($event['event_category_label'] ?? 'Event')); ?></span>
                                            </div>
                                            <span>
                                                <?php echo e((string) (trim((string) ($event['start_time'] ?? '')) ?: '--:--')); ?>
                                                -
                                                <?php echo e((string) (trim((string) ($event['end_time'] ?? '')) ?: '--:--')); ?>
                                                <?php if (trim((string) ($event['location'] ?? '')) !== ''): ?> · <?php echo e((string) ($event['location'] ?? '')); ?><?php endif; ?>
                                            </span>
                                            <?php if ((int) ($event['repeat_monthly'] ?? 0) === 1): ?>
                                                <span>Berulang setiap bulan</span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                    <?php if (count($dateEvents) > 3): ?>
                                        <div class="meeting-calendar-empty-note">+<?php echo e((string) (count($dateEvents) - 3)); ?> event lainnya</div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="meeting-list-card">
        <div class="meeting-list-head">
            <h2>Daftar Event</h2>
            <p>Daftar ini dipakai untuk edit dan hapus event. Event yang ditandai bulanan akan terus muncul pada kalender setiap bulan.</p>
        </div>
        <div class="meeting-table-wrap">
            <table class="meetings-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Event</th>
                        <th>Tanggal Dasar</th>
                        <th>Jam</th>
                        <th>Lokasi</th>
                        <th>Kategori</th>
                        <th>Perulangan</th>
                        <th>Jenis</th>
                        <th>Peserta</th>
                        <th>Detail</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$rows): ?>
                        <tr>
                            <td colspan="11" class="meetings-empty">
                                <strong>Belum ada data event.</strong>
                                <span>Kalender akan otomatis terisi setelah event ditambahkan.</span>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rows as $index => $row): ?>
                            <tr>
                                <td><?php echo e((string) ($index + 1)); ?></td>
                                <td><?php echo e((string) ($row['meeting_name'] ?? '-')); ?></td>
                                <td><?php echo e((string) ($row['meeting_date'] ?? '-')); ?></td>
                                <td><?php echo e((string) (trim((string) ($row['start_time'] ?? '')) ?: '--:--')); ?> - <?php echo e((string) (trim((string) ($row['end_time'] ?? '')) ?: '--:--')); ?></td>
                                <td><?php echo e((string) ($row['location'] ?? '-')); ?></td>
                                <td><?php echo e((string) ($row['event_category_label'] ?? 'Event')); ?></td>
                                <td><span class="meetings-repeat"><?php echo e((string) ($row['is_recurring_label'] ?? 'Sekali')); ?></span></td>
                                <td><span class="meetings-type"><?php echo e((string) ($row['meeting_type_label'] ?? 'OFFLINE')); ?></span></td>
                                <td><?php echo e((string) ($row['participants_preview'] ?? '-')); ?></td>
                                <td><?php echo e((string) ((trim((string) ($row['detail_text'] ?? '')) ?: '-'))); ?></td>
                                <td>
                                    <div class="meetings-actions">
                                        <a class="meetings-action" href="index.php?route=meetings&amp;create=1&amp;edit=<?php echo (int) ($row['id'] ?? 0); ?>" aria-label="Edit">
                                            <svg viewBox="0 0 24 24"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"></path></svg>
                                        </a>
                                        <form method="post" action="index.php?route=meetings/delete" onsubmit="return confirm('Hapus data event ini?');" style="display:inline;">
                                            <input type="hidden" name="id" value="<?php echo (int) ($row['id'] ?? 0); ?>">
                                            <button type="submit" class="meetings-action" aria-label="Hapus" style="background:none;border:none;padding:0;cursor:pointer;">
                                                <svg viewBox="0 0 24 24"><path d="M3 6h18"></path><path d="M8 6V4h8v2"></path><path d="M19 6l-1 14H6L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
