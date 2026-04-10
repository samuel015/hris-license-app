from docx import Document
from docx.shared import Inches, Pt, Cm, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_BREAK
from docx.enum.section import WD_SECTION
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_CELL_VERTICAL_ALIGNMENT
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.oxml.shared import OxmlElement as SharedOxmlElement
from docx.oxml.ns import nsmap
from docx.enum.style import WD_STYLE_TYPE
from pathlib import Path

BASE = Path('/mnt/data/work_manual_update')
DOC_DIR = BASE / 'DOKUMEN_PENJUALAN_MULTI_PLATFORM'
LOGO = DOC_DIR / 'logo_web_absensi.png'

ACCENT = RGBColor(31, 78, 121)
ACCENT2 = RGBColor(47, 117, 181)
TEXT = RGBColor(40, 40, 40)
MUTED = RGBColor(92, 92, 92)
GREEN = RGBColor(0, 128, 96)
RED = RGBColor(170, 40, 40)


def set_cell_shading(cell, fill):
    tcPr = cell._tc.get_or_add_tcPr()
    shd = OxmlElement('w:shd')
    shd.set(qn('w:fill'), fill)
    tcPr.append(shd)


def set_cell_margins(cell, top=90, start=120, bottom=90, end=120):
    tc = cell._tc
    tcPr = tc.get_or_add_tcPr()
    tcMar = tcPr.first_child_found_in('w:tcMar')
    if tcMar is None:
        tcMar = OxmlElement('w:tcMar')
        tcPr.append(tcMar)
    for m, val in [('top', top), ('start', start), ('bottom', bottom), ('end', end)]:
        node = tcMar.find(qn(f'w:{m}'))
        if node is None:
            node = OxmlElement(f'w:{m}')
            tcMar.append(node)
        node.set(qn('w:w'), str(val))
        node.set(qn('w:type'), 'dxa')


def remove_table_borders(table):
    tbl = table._tbl
    tblPr = tbl.tblPr
    borders = tblPr.first_child_found_in('w:tblBorders')
    if borders is None:
        borders = OxmlElement('w:tblBorders')
        tblPr.append(borders)
    for edge in ('top', 'left', 'bottom', 'right', 'insideH', 'insideV'):
        el = borders.find(qn(f'w:{edge}'))
        if el is None:
            el = OxmlElement(f'w:{edge}')
            borders.append(el)
        el.set(qn('w:val'), 'single')
        el.set(qn('w:sz'), '4')
        el.set(qn('w:space'), '0')
        el.set(qn('w:color'), 'D9E2F3')


def setup_document(doc: Document):
    sec = doc.sections[0]
    sec.top_margin = Cm(1.8)
    sec.bottom_margin = Cm(1.8)
    sec.left_margin = Cm(2)
    sec.right_margin = Cm(2)

    styles = doc.styles
    styles['Normal'].font.name = 'Arial'
    styles['Normal'].font.size = Pt(10.5)
    styles['Normal'].font.color.rgb = TEXT
    pf = styles['Normal'].paragraph_format
    pf.space_after = Pt(6)
    pf.line_spacing = 1.15

    for style_name, size, color in [('Title', 22, ACCENT), ('Heading 1', 15, ACCENT), ('Heading 2', 12, ACCENT2)]:
        st = styles[style_name]
        st.font.name = 'Arial'
        st.font.size = Pt(size)
        st.font.bold = True
        st.font.color.rgb = color
        st.paragraph_format.space_before = Pt(8)
        st.paragraph_format.space_after = Pt(6)


def add_cover(doc: Document, title: str, subtitle: str):
    if LOGO.exists():
        p = doc.add_paragraph()
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p.add_run().add_picture(str(LOGO), width=Inches(1.45))
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r = p.add_run(title)
    r.bold = True
    r.font.size = Pt(22)
    r.font.name = 'Arial'
    r.font.color.rgb = ACCENT

    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r = p.add_run(subtitle)
    r.italic = True
    r.font.size = Pt(11)
    r.font.color.rgb = MUTED

    tbl = doc.add_table(rows=1, cols=1)
    tbl.alignment = WD_TABLE_ALIGNMENT.CENTER
    cell = tbl.cell(0,0)
    set_cell_shading(cell, 'F6F9FE')
    set_cell_margins(cell, top=110, bottom=110, start=140, end=140)
    cell.vertical_alignment = WD_CELL_VERTICAL_ALIGNMENT.CENTER
    p = cell.paragraphs[0]
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r = p.add_run('Dokumen pendukung untuk penjualan source code aplikasi Web HRIS & Absensi di berbagai platform marketplace maupun penjualan langsung.')
    r.font.size = Pt(10.5)
    r.font.color.rgb = TEXT
    doc.add_paragraph('')


def add_bullets(doc, items, level=0):
    for item in items:
        p = doc.add_paragraph(style='Normal')
        p.style = doc.styles['Normal']
        p.paragraph_format.left_indent = Cm(0.5 + (level*0.4))
        p.paragraph_format.first_line_indent = Cm(-0.35)
        run = p.add_run('• ' + item)
        run.font.name = 'Arial'
        run.font.size = Pt(10.5)


def add_numbered(doc, items):
    for idx, item in enumerate(items, start=1):
        p = doc.add_paragraph(style='Normal')
        p.paragraph_format.left_indent = Cm(0.55)
        p.paragraph_format.first_line_indent = Cm(-0.45)
        p.add_run(f'{idx}. {item}')


def add_footer_note(doc, text):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.LEFT
    r = p.add_run(text)
    r.italic = True
    r.font.size = Pt(9)
    r.font.color.rgb = MUTED


def make_license_doc(path: Path):
    doc = Document()
    setup_document(doc)
    add_cover(doc, 'Lisensi Penggunaan Produk', 'Template lisensi penjualan source code untuk multi-platform')

    doc.add_paragraph('Dokumen ini dapat dilampirkan pada penjualan source code agar buyer memahami hak penggunaan, batasan lisensi, dukungan teknis, serta ketentuan komersial yang berlaku.', style='Normal')

    doc.add_heading('1. Identitas Produk', level=1)
    add_bullets(doc, [
        'Nama produk: Source Code Web HRIS & Absensi Karyawan',
        'Jenis produk: source code aplikasi web berbasis PHP dan database',
        'Kontak penjual: WhatsApp / Telepon 082256726860',
        'Lisensi ini berlaku sejak file produk diserahkan kepada buyer.'
    ])

    doc.add_heading('2. Bentuk Lisensi yang Disarankan', level=1)
    doc.add_paragraph('Agar lebih fleksibel untuk beberapa platform, penjual dapat menawarkan dua jenis lisensi berikut:', style='Normal')
    table = doc.add_table(rows=1, cols=4)
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    table.style = 'Table Grid'
    headers = ['Jenis Lisensi', 'Hak Buyer', 'Batasan', 'Saran Harga']
    for i, h in enumerate(headers):
        c = table.rows[0].cells[i]
        c.text = h
        set_cell_shading(c, 'D9EAF7')
        c.vertical_alignment = WD_CELL_VERTICAL_ALIGNMENT.CENTER
        for p in c.paragraphs:
            p.alignment = WD_ALIGN_PARAGRAPH.CENTER
            for r in p.runs:
                r.font.bold = True
                r.font.size = Pt(10)
        set_cell_margins(c)
    rows = [
        ['Lisensi Regular', 'Untuk dipakai oleh 1 perusahaan / 1 entitas usaha', 'Tidak boleh dijual ulang, dibagikan ulang, atau diklaim sebagai produk buyer', 'Harga dasar'],
        ['Lisensi Extended / Komersial', 'Boleh dipakai untuk proyek client akhir dengan pengembangan lanjutan', 'Tetap tidak boleh menjual ulang file mentah sebagai produk marketplace tanpa izin tertulis', 'Harga lebih tinggi 50%–150%'],
    ]
    for row in rows:
        rcells = table.add_row().cells
        for i, val in enumerate(row):
            rcells[i].text = val
            rcells[i].vertical_alignment = WD_CELL_VERTICAL_ALIGNMENT.CENTER
            set_cell_margins(rcells[i])
            if i == 3:
                for p in rcells[i].paragraphs:
                    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    remove_table_borders(table)

    doc.add_heading('3. Hak yang Diberikan kepada Buyer', level=1)
    add_numbered(doc, [
        'Buyer berhak menginstall dan menggunakan aplikasi untuk kebutuhan internal sesuai jenis lisensi yang dibeli.',
        'Buyer berhak melakukan penyesuaian tampilan, konfigurasi, dan modifikasi source code untuk kebutuhan operasionalnya sendiri.',
        'Buyer berhak mendapatkan file source code, database, panduan instalasi, dan panduan penggunaan sesuai paket pembelian.',
        'Buyer berhak memperoleh dukungan teknis selama masa garansi/support yang dijanjikan pada listing.'
    ])

    doc.add_heading('4. Larangan Penggunaan', level=1)
    add_numbered(doc, [
        'Buyer tidak diperkenankan menjual ulang, membagikan ulang, menyewakan ulang, atau mengupload ulang source code asli ke marketplace lain tanpa persetujuan tertulis penjual.',
        'Buyer tidak diperkenankan menghapus identitas kepemilikan penjual apabila paket yang dibeli tidak mencakup branding removal.',
        'Buyer tidak diperkenankan mengklaim file mentah produk ini sebagai hasil karya sendiri untuk dijual ulang dalam bentuk yang sama.',
        'Segala komponen pihak ketiga yang mungkin digunakan tetap tunduk pada lisensi masing-masing komponen tersebut.'
    ])

    doc.add_heading('5. Support dan Garansi', level=1)
    add_bullets(doc, [
        'Penjual bersedia memberikan garansi support selama 1 bulan setelah pembayaran.',
        'Garansi support mencakup bantuan instalasi dasar, konsultasi kendala error standar, dan panduan penggunaan fitur utama.',
        'Garansi support tidak mencakup permintaan penambahan fitur baru yang substantif, integrasi sistem pihak ketiga, atau perubahan besar di luar ruang lingkup listing.',
        'Support dilakukan melalui WhatsApp atau media komunikasi yang disepakati.'
    ])

    doc.add_heading('6. Permintaan Tambahan Berbayar', level=1)
    add_bullets(doc, [
        'Instalasi ke hosting / VPS milik buyer',
        'Custom fitur baru atau revisi besar',
        'Penghapusan branding / white-label',
        'Migrasi data awal dari file Excel/CSV buyer',
        'Perpanjangan support setelah masa garansi berakhir',
        'Lisensi komersial / extended untuk penggunaan pada proyek client akhir'
    ])

    doc.add_heading('7. Template Pernyataan Singkat untuk Listing', level=1)
    quote = doc.add_table(rows=1, cols=1)
    quote.alignment = WD_TABLE_ALIGNMENT.CENTER
    cell = quote.cell(0,0)
    set_cell_shading(cell, 'F8F8F8')
    set_cell_margins(cell, top=140, bottom=140, start=150, end=150)
    p = cell.paragraphs[0]
    r = p.add_run('Produk ini adalah milik penjual dan dijual dalam bentuk lisensi penggunaan. Buyer diperbolehkan menggunakan serta memodifikasi source code sesuai paket lisensi yang dibeli, namun tidak diperkenankan menjual ulang file mentah atau mendistribusikannya kembali tanpa persetujuan tertulis dari penjual. Penjual memberikan garansi support 1 bulan setelah pembayaran.')
    r.font.size = Pt(10.5)
    remove_table_borders(quote)

    add_footer_note(doc, 'Saran penggunaan: dokumen ini dapat disimpan sebagai lampiran lisensi di dalam ZIP produk dan ringkasannya ditempel pada halaman deskripsi listing.')
    doc.save(path)


def make_price_doc(path: Path):
    doc = Document()
    setup_document(doc)
    add_cover(doc, 'Faktor Penambah Harga Produk', 'Panduan upsell dan penentuan paket penjualan source code')

    doc.add_paragraph('Dokumen ini membantu penjual menjelaskan kenapa harga produk bisa naik dari harga dasar. Sangat berguna saat menjual di beberapa platform, karena buyer bisa memilih paket sesuai kebutuhan dan penjual tidak terjebak memberikan semua layanan dalam satu harga.', style='Normal')

    doc.add_heading('1. Harga Dasar yang Disarankan', level=1)
    add_bullets(doc, [
        'Harga source code only: Rp399.000',
        'Harga promo: Rp299.000 sampai Rp349.000',
        'Harga premium source code + support / instalasi: Rp750.000 sampai Rp1.000.000'
    ])

    doc.add_heading('2. Hal yang Membuat Harga Bertambah', level=1)
    table = doc.add_table(rows=1, cols=4)
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    table.style = 'Table Grid'
    for i, h in enumerate(['Faktor Tambahan', 'Isi Layanan', 'Kenaikan Harga yang Wajar', 'Catatan']) :
        c = table.rows[0].cells[i]
        c.text = h
        set_cell_shading(c, 'D9EAF7')
        c.vertical_alignment = WD_CELL_VERTICAL_ALIGNMENT.CENTER
        set_cell_margins(c)
        for p in c.paragraphs:
            p.alignment = WD_ALIGN_PARAGRAPH.CENTER
            for r in p.runs:
                r.font.bold = True
                r.font.size = Pt(10)
    entries = [
        ['Bantuan instalasi', 'Install di localhost / hosting buyer sampai aplikasi running', '+ Rp150.000 – Rp300.000', 'Nilai tambah paling mudah dijual'],
        ['Support 1 bulan', 'Bantuan tanya jawab, troubleshooting ringan, perbaikan minor', '+ Rp100.000 – Rp250.000', 'Cocok untuk paket premium'],
        ['Custom branding', 'Ganti logo, nama aplikasi, warna, favicon, footer', '+ Rp100.000 – Rp250.000', 'Sering diminta buyer non-teknis'],
        ['White-label / hapus kredit', 'Menghapus identitas default penjual pada aplikasi', '+ Rp150.000 – Rp400.000', 'Sebaiknya dipisahkan dari harga dasar'],
        ['Import data awal', 'Bantu upload data pegawai, shift, lokasi, atau data master awal', '+ Rp150.000 – Rp350.000', 'Naik sesuai volume data'],
        ['Custom fitur baru', 'Penambahan menu, workflow, approval, field baru, export tambahan', 'Mulai + Rp250.000', 'Hitung per scope pekerjaan'],
        ['Deploy ke VPS/domain', 'Konfigurasi server, database, env, email, SSL bila perlu', '+ Rp250.000 – Rp600.000', 'Wajar untuk paket 1 juta'],
        ['Lisensi komersial', 'Dipakai agensi / developer untuk proyek client', '+ 50% – 150% dari harga dasar', 'Jangan disamakan dengan lisensi regular'],
    ]
    for row in entries:
        cells = table.add_row().cells
        for i, val in enumerate(row):
            cells[i].text = val
            set_cell_margins(cells[i])
            cells[i].vertical_alignment = WD_CELL_VERTICAL_ALIGNMENT.CENTER
            if i == 2:
                for p in cells[i].paragraphs:
                    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    remove_table_borders(table)

    doc.add_heading('3. Contoh Paket Jualan yang Lebih Mudah Diterima Buyer', level=1)
    add_bullets(doc, [
        'Paket Basic — Rp399.000: full source code, database, tutorial instalasi, manual book.',
        'Paket Standard — Rp699.000: paket basic + bantuan instalasi + support 2 minggu.',
        'Paket Premium — Rp1.000.000: paket standard + support 1 bulan + branding ringan + bantuan sampai running.'
    ])

    doc.add_heading('4. Kalimat Siap Pakai untuk Menjelaskan Harga', level=1)
    quotes = [
        'Harga dasar berlaku untuk pembelian source code. Bila buyer memerlukan bantuan instalasi, support, custom branding, atau penyesuaian tambahan, biaya akan menyesuaikan ruang lingkup pekerjaan.',
        'Harga Rp1.000.000 cocok untuk paket premium karena sudah mencakup source code, bantuan instalasi, pendampingan hingga running, serta support setelah pembayaran.',
        'Lisensi regular dan lisensi komersial dibedakan agar penggunaan internal perusahaan tidak tercampur dengan kebutuhan proyek client atau penggunaan ulang secara komersial.'
    ]
    for q in quotes:
        box = doc.add_table(rows=1, cols=1)
        box.alignment = WD_TABLE_ALIGNMENT.CENTER
        cell = box.cell(0,0)
        set_cell_shading(cell, 'F8F8F8')
        set_cell_margins(cell, top=120, bottom=120, start=140, end=140)
        p = cell.paragraphs[0]
        r = p.add_run(q)
        r.font.size = Pt(10.5)
        remove_table_borders(box)
        doc.add_paragraph('')

    doc.add_heading('5. Saran Praktis', level=1)
    add_numbered(doc, [
        'Jangan campurkan seluruh layanan ke harga source code dasar.',
        'Selalu bedakan antara harga file, harga jasa instalasi, dan harga custom.',
        'Cantumkan dengan jelas durasi support dan apa saja yang tidak termasuk.',
        'Gunakan sistem paket agar buyer mudah memahami perbedaan nilai layanan.'
    ])
    add_footer_note(doc, 'Dokumen ini dapat dipakai sebagai panduan internal penjual maupun dilampirkan ke ZIP untuk membantu buyer memahami opsi paket dan layanan tambahan.')
    doc.save(path)


make_license_doc(DOC_DIR / '03_Lisensi_Penggunaan_Produk.docx')
make_price_doc(DOC_DIR / '04_Faktor_Penambah_Harga_dan_Opsi_Paket.docx')

# update readme txt
readme = DOC_DIR / '00_BACA_DULU.txt'
extra = """

Tambahan terbaru:
- 03_Lisensi_Penggunaan_Produk.docx
- 04_Faktor_Penambah_Harga_dan_Opsi_Paket.docx
Dokumen tersebut dapat dipakai untuk memperjelas lisensi buyer serta menjelaskan paket layanan tambahan yang membuat harga jual meningkat.
"""
if readme.exists():
    content = readme.read_text(encoding='utf-8', errors='ignore')
    if '03_Lisensi_Penggunaan_Produk.docx' not in content:
        readme.write_text(content.rstrip() + '\n' + extra, encoding='utf-8')
