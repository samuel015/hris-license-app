
<?php $documentOwnerOptions = $documentOwnerOptions ?? []; ?>
<style>
.document-form-page{max-width:1100px;margin:0 auto;display:flex;flex-direction:column;gap:22px}
.document-form-top{display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap}
.document-form-title h1{margin:0;font-size:40px;line-height:1.08;color:#111a35;letter-spacing:-.04em}
.document-form-title p{margin:8px 0 0;font-size:18px;color:#7c8ca9}
.document-back-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-width:148px;height:54px;padding:0 24px;border-radius:18px;background:#ff3b69;color:#fff;font-weight:800;text-decoration:none;box-shadow:0 14px 28px rgba(255,59,105,.22)}
.document-back-btn svg{width:18px;height:18px;stroke:currentColor;stroke-width:2;fill:none}
.document-form-card{background:#fff;border:1px solid #e8eef7;border-radius:32px;box-shadow:0 18px 42px rgba(15,23,42,.06);padding:32px}
.document-grid{display:grid;grid-template-columns:1fr 1fr;gap:22px}
.document-field{display:flex;flex-direction:column;gap:10px}
.document-field label{font-size:12px;font-weight:800;letter-spacing:.16em;text-transform:uppercase;color:#8a9ab8}
.document-field input,.document-field select,.document-field textarea{width:100%;border:1px solid #dce5f1;border-radius:18px;background:#f9fbff;color:#1a2842;padding:0 18px;font-size:16px;font-weight:600;outline:none;box-sizing:border-box}
.document-field input,.document-field select{height:58px}
.document-field textarea{min-height:160px;padding:16px 18px;resize:vertical}
.document-field-full{grid-column:1/-1}
.document-submit{display:inline-flex;align-items:center;justify-content:center;min-width:220px;height:58px;border:none;border-radius:20px;background:linear-gradient(180deg,#2c5b83 0%,#23486b 100%);color:#fff;font-size:18px;font-weight:800;cursor:pointer;box-shadow:0 18px 32px rgba(35,72,107,.24)}
.document-helper{margin-top:4px;color:#8ea0bb;font-size:14px}
@media (max-width:900px){.document-grid{grid-template-columns:1fr}.document-form-card{padding:24px}.document-form-title h1{font-size:32px}.document-submit,.document-back-btn{width:100%}}
</style>
<div class="document-form-page">
    <div class="document-form-top">
        <div class="document-form-title">
            <h1>Upload Dokumen</h1>
            <p>Unggah arsip penting pegawai ke penyimpanan digital terpusat.</p>
        </div>
        <a href="<?php echo route_url('documents'); ?>" class="document-back-btn">
            <svg viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"></path></svg>
            Kembali
        </a>
    </div>
    <form class="document-form-card" method="post" action="<?php echo route_url('documents/save'); ?>" enctype="multipart/form-data">
        <div class="document-grid">
            <div class="document-field">
                <label for="document-user">Pemilik Dokumen</label>
                <select id="document-user" name="user_id">
                    <option value="">Pilih pemilik...</option>
                    <?php foreach ($documentOwnerOptions as $owner): ?>
                        <option value="<?php echo (int) ($owner['id'] ?? 0); ?>"><?php echo e($owner['label'] ?? '-'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="document-field">
                <label for="document-category">Kategori</label>
                <input id="document-category" type="text" name="category" placeholder="Contoh: Kontrak, Identitas, Sertifikat">
            </div>
            <div class="document-field document-field-full">
                <label for="document-title">Nama Dokumen</label>
                <input id="document-title" type="text" name="title" placeholder="Masukkan judul dokumen">
            </div>
            <div class="document-field document-field-full">
                <label for="document-file">File Dokumen</label>
                <input id="document-file" type="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png" required>
                <div class="document-helper">Format: PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG.</div>
            </div>
            <div class="document-field document-field-full">
                <label for="document-notes">Catatan</label>
                <textarea id="document-notes" name="notes" placeholder="Tambahkan deskripsi singkat dokumen..."></textarea>
            </div>
        </div>
        <div style="margin-top:28px;display:flex;justify-content:flex-end">
            <button type="submit" class="document-submit">Simpan Dokumen</button>
        </div>
    </form>
</div>
