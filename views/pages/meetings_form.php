<?php
$employees = $meetingEmployees ?? [];
$types = $meetingTypes ?? ['offline' => 'Offline', 'online' => 'Online', 'hybrid' => 'Hybrid'];
$edit = $meetingEditRow ?? null;
$selectedParticipants = [];
if ($edit && !empty($edit['participant_ids'])) {
    $selectedParticipants = array_filter(array_map('intval', explode(',', (string) $edit['participant_ids'])));
}
?>
<style>
.meeting-form-page{display:flex;flex-direction:column;gap:18px;padding:8px 0 0}
.meeting-form-card{background:#fff;border:1px solid #e8edf5;border-radius:26px;box-shadow:0 14px 32px rgba(21,34,72,.06)}
.meeting-form-header{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px 22px}
.meeting-form-header h1{margin:0;font-size:22px;color:#13233f}
.meeting-back-btn{display:inline-flex;align-items:center;justify-content:center;min-width:92px;height:40px;padding:0 18px;border-radius:14px;background:linear-gradient(135deg,#ff4b74,#ff255d);color:#fff;text-decoration:none;font-size:14px;font-weight:700;box-shadow:0 12px 24px rgba(255,59,104,.22)}
.meeting-form-shell{padding:22px 24px 26px}
.meeting-form-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:18px}
.meeting-field label{display:block;margin-bottom:8px;font-size:13px;font-weight:700;color:#21314f}
.meeting-field input,.meeting-field select,.meeting-field textarea{width:100%;border:1px solid #d9e0ec;border-radius:14px;background:#fdfefe;color:#22314f;font-size:14px;box-sizing:border-box}
.meeting-field input,.meeting-field select{height:42px;padding:0 14px}
.meeting-field textarea{min-height:120px;padding:14px;resize:vertical}
.meeting-field-full{grid-column:1 / -1}
.meeting-participants-box{border:1px solid #d9e0ec;border-radius:16px;padding:16px 18px;max-height:146px;overflow:auto;background:#fff}
.meeting-participants-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px 20px}
.meeting-check{display:flex;align-items:center;gap:10px;color:#33455f;font-size:14px}
.meeting-check input{width:16px;height:16px;margin:0}
.meeting-check.repeat-toggle{padding:12px 14px;border:1px solid #d9e0ec;border-radius:14px;background:#f8fbff}
.meeting-submit{margin-top:6px;display:inline-flex;align-items:center;justify-content:center;min-width:94px;height:42px;padding:0 28px;border:none;border-radius:14px;background:#1f4170;color:#fff;font-weight:700;box-shadow:0 10px 20px rgba(23,43,77,.14);cursor:pointer}
.meeting-hint{display:block;margin-top:6px;font-size:12px;color:#73839d}
@media (max-width:980px){.meeting-form-grid{grid-template-columns:1fr 1fr}.meeting-field-full{grid-column:1 / -1}}
@media (max-width:680px){.meeting-form-header{flex-direction:column;align-items:stretch}.meeting-back-btn{width:100%}.meeting-form-shell{padding:18px 16px 22px}.meeting-form-grid{grid-template-columns:1fr}.meeting-participants-grid{grid-template-columns:1fr}}
</style>

<div class="meeting-form-page">
    <div class="meeting-form-card">
        <div class="meeting-form-header">
            <h1><?php echo $edit ? 'Edit Event' : 'Tambah Event'; ?></h1>
            <a href="index.php?route=meetings" class="meeting-back-btn">Kembali</a>
        </div>
    </div>

    <div class="meeting-form-card">
        <div class="meeting-form-shell">
            <form method="post" action="index.php?route=meetings/save" class="meeting-form-grid">
                <?php if ($edit): ?>
                    <input type="hidden" name="id" value="<?php echo (int) ($edit['id'] ?? 0); ?>">
                <?php endif; ?>

                <div class="meeting-field meeting-field-full">
                    <label for="meeting-name">Nama Event</label>
                    <input id="meeting-name" type="text" name="meeting_name" value="<?php echo e((string) ($edit['meeting_name'] ?? '')); ?>" required>
                </div>

                <div class="meeting-field">
                    <label for="meeting-date">Tanggal Dasar</label>
                    <input id="meeting-date" type="date" name="meeting_date" value="<?php echo e((string) ($edit['meeting_date'] ?? '')); ?>" required>
                    <span class="meeting-hint">Untuk event bulanan, sistem akan memakai tanggal ini sebagai patokan setiap bulan.</span>
                </div>
                <div class="meeting-field">
                    <label for="meeting-start">Jam Mulai</label>
                    <input id="meeting-start" type="time" name="start_time" value="<?php echo e((string) ($edit['start_time'] ?? '')); ?>">
                </div>
                <div class="meeting-field">
                    <label for="meeting-end">Jam Selesai</label>
                    <input id="meeting-end" type="time" name="end_time" value="<?php echo e((string) ($edit['end_time'] ?? '')); ?>">
                </div>

                <div class="meeting-field">
                    <label for="meeting-location">Lokasi Event</label>
                    <input id="meeting-location" type="text" name="location" value="<?php echo e((string) ($edit['location'] ?? '')); ?>">
                </div>
                <div class="meeting-field">
                    <label for="meeting-type">Jenis Event</label>
                    <select id="meeting-type" name="meeting_type">
                        <option value="">Pilih Jenis Event</option>
                        <?php foreach ($types as $value => $label): ?>
                            <option value="<?php echo e((string) $value); ?>" <?php echo ((string) ($edit['meeting_type'] ?? '') === (string) $value) ? 'selected' : ''; ?>><?php echo e((string) $label); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="meeting-field">
                    <label for="event-category">Kategori Event</label>
                    <input id="event-category" type="text" name="event_category" value="<?php echo e((string) ($edit['event_category'] ?? '')); ?>" placeholder="Contoh: Rapat, Training, Kegiatan, Operasional">
                </div>

                <div class="meeting-field meeting-field-full">
                    <label class="meeting-check repeat-toggle">
                        <input type="checkbox" name="repeat_monthly" value="1" <?php echo ((int) ($edit['repeat_monthly'] ?? 0) === 1) ? 'checked' : ''; ?>>
                        <span>Event ini berulang setiap bulan</span>
                    </label>
                </div>

                <div class="meeting-field meeting-field-full">
                    <label>Peserta</label>
                    <div class="meeting-participants-box">
                        <div class="meeting-participants-grid">
                            <?php foreach ($employees as $employee): ?>
                                <label class="meeting-check">
                                    <input type="checkbox" name="participant_ids[]" value="<?php echo (int) ($employee['id'] ?? 0); ?>" <?php echo in_array((int) ($employee['id'] ?? 0), $selectedParticipants, true) ? 'checked' : ''; ?>>
                                    <span><?php echo e((string) ($employee['name'] ?? '-')); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="meeting-field meeting-field-full">
                    <label for="meeting-detail">Detail Event</label>
                    <textarea id="meeting-detail" name="detail_text"><?php echo e((string) ($edit['detail_text'] ?? '')); ?></textarea>
                </div>

                <div class="meeting-field meeting-field-full">
                    <button class="meeting-submit" type="submit">Simpan Event</button>
                </div>
            </form>
        </div>
    </div>
</div>
