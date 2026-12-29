<style>
.ps-wrap { display: grid; gap: 18px; }
.ps-flash { padding: 12px 16px; border-radius: 14px; font-size: 13.5px; font-weight: 600; }
.ps-flash.ok { background: #F0FDF4; color: #15803D; border: 1px solid #BBF7D0; }
.ps-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; align-items: start; }
.ps-card { background: #FFFFFF; border: 1px solid #E6EBF3; border-radius: 22px; box-shadow: 0 10px 30px -18px rgba(15, 23, 42, .25); overflow: hidden; }
.ps-card.lebar { grid-column: 1 / -1; }
.ps-head { display: flex; gap: 14px; align-items: center; padding: 18px 22px; border-bottom: 1px solid #EEF2F7; }
.ps-ikon { width: 42px; height: 42px; flex: 0 0 42px; display: grid; place-items: center; border-radius: 14px; background: linear-gradient(135deg, #1D4ED8, #3B82F6); color: #FFFFFF; }
.ps-ikon svg { width: 20px; height: 20px; }
.ps-judul { margin: 0; font-size: 15.5px; font-weight: 700; color: #0F172A; }
.ps-sub { margin: 3px 0 0; font-size: 12.5px; color: #64748B; }
.ps-body { padding: 18px 22px 22px; display: grid; gap: 14px; }
.ps-field label { display: block; margin-bottom: 6px; font-size: 12.5px; font-weight: 600; color: #334155; }
.ps-field input, .ps-field textarea { width: 100%; padding: 10px 12px; border: 1.5px solid #E2E8F0; border-radius: 12px; font: inherit; font-size: 13.5px; color: #0F172A; background: #F8FAFC; transition: border-color .2s, background .2s; }
.ps-field textarea { min-height: 78px; resize: vertical; }
.ps-field input:focus, .ps-field textarea:focus { outline: none; border-color: #2563EB; background: #FFFFFF; box-shadow: 0 0 0 4px rgba(37, 99, 235, .12); }
.ps-field > small { display: block; margin-top: 6px; font-size: 12px; color: #64748B; }
.ps-field .ps-err { margin-top: 5px; font-size: 12px; color: #DC2626; }
.ps-dua { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

.ps-saklar { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 16px 18px; border-radius: 16px; background: #F8FAFC; border: 1.5px solid #E2E8F0; }
.ps-saklar b { display: block; font-size: 14px; color: #0F172A; }
.ps-saklar small { display: block; margin-top: 3px; font-size: 12.5px; color: #64748B; }
.ps-status { display: inline-flex; align-items: center; gap: 6px; margin-top: 8px; padding: 4px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
.ps-status.buka { background: #DCFCE7; color: #15803D; }
.ps-status.tutup { background: #FEE2E2; color: #B91C1C; }
.ps-status i { width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
.ps-toggle { position: relative; width: 52px; height: 30px; flex: 0 0 52px; }
.ps-toggle input { position: absolute; opacity: 0; inset: 0; cursor: pointer; z-index: 1; margin: 0; }
.ps-toggle span { position: absolute; inset: 0; border-radius: 999px; background: #CBD5E1; transition: background .25s; }
.ps-toggle span::after { content: ""; position: absolute; top: 3px; left: 3px; width: 24px; height: 24px; border-radius: 50%; background: #FFFFFF; box-shadow: 0 2px 6px rgba(15, 23, 42, .25); transition: transform .25s; }
.ps-toggle input:checked + span { background: #2563EB; }
.ps-toggle input:checked + span::after { transform: translateX(22px); }
.ps-toggle input:focus-visible + span { box-shadow: 0 0 0 4px rgba(37, 99, 235, .25); }

.ps-aksi { display: flex; justify-content: flex-end; gap: 10px; }
.ps-btn { display: inline-flex; align-items: center; gap: 8px; height: 44px; padding: 0 22px; border: 0; border-radius: 999px; background: #2563EB; color: #FFFFFF; font: inherit; font-size: 14px; font-weight: 700; cursor: pointer; box-shadow: 0 10px 24px -10px rgba(37, 99, 235, .7); }
.ps-btn:hover { background: #1D4ED8; }
.ps-btn svg { width: 16px; height: 16px; }

@media (max-width: 900px) { .ps-grid, .ps-dua { grid-template-columns: 1fr; } }
</style>
<style>
.ps-tabel { width: 100%; border-collapse: collapse; font-size: 13px; }
.ps-tabel th { padding: 11px 14px; text-align: left; font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #64748B; background: #F8FAFC; border-bottom: 1px solid #EEF2F7; }
.ps-tabel td { padding: 13px 14px; border-bottom: 1px solid #F1F5F9; color: #334155; vertical-align: top; }
.ps-tabel tr:last-child td { border-bottom: 0; }
.ps-scroll { overflow-x: auto; }
.ps-chip { display: inline-flex; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; background: #EFF6FF; color: #1D4ED8; white-space: nowrap; }
.ps-chip.pendaftaran { background: #EFF6FF; color: #1D4ED8; }
.ps-chip.divisi { background: #F5F3FF; color: #6D28D9; }
.ps-chip.alumni { background: #ECFDF5; color: #047857; }
.ps-chip.akun { background: #FFF7ED; color: #C2410C; }
.ps-chip.pengaturan { background: #FEF2F2; color: #B91C1C; }
.ps-chip.masuk { background: #F1F5F9; color: #475569; }
.ps-chip.aktif { background: #DCFCE7; color: #166534; }
.ps-chip.belum { background: #FEF3C7; color: #92400E; }
.ps-pelaku b { display: block; color: #0F172A; }
.ps-pelaku small { color: #94A3B8; font-size: 11.5px; }
.ps-waktu b { display: block; color: #0F172A; font-weight: 600; white-space: nowrap; }
.ps-waktu small { color: #94A3B8; font-size: 11.5px; white-space: nowrap; }
.ps-filter { display: flex; flex-wrap: wrap; gap: 10px; padding: 16px 22px; border-bottom: 1px solid #EEF2F7; }
.ps-filter input, .ps-filter select { height: 42px; padding: 0 12px; border: 1.5px solid #E2E8F0; border-radius: 12px; background: #F8FAFC; font: inherit; font-size: 13px; }
.ps-filter input { flex: 1 1 240px; }
.ps-filter .ps-btn { height: 42px; padding: 0 18px; }
.ps-kosong { padding: 40px 22px; text-align: center; color: #94A3B8; font-size: 13.5px; }
.ps-hal { padding: 14px 22px; }
.ps-ringkas { margin: 0; padding: 12px 22px; font-size: 13px; color: #64748B; }
.ps-metode { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
.ps-metode-opsi { display: flex; gap: 10px; align-items: flex-start; padding: 13px 14px; border: 1.5px solid #E2E8F0; border-radius: 14px; background: #F8FAFC; cursor: pointer; }
.ps-metode-opsi:has(input:checked) { border-color: #2563EB; background: #EFF6FF; }
.ps-metode-opsi input { margin-top: 3px; accent-color: #2563EB; width: 16px; height: 16px; flex: 0 0 16px; }
.ps-metode-opsi b { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; font-size: 14px; color: #0F172A; }
.ps-metode-opsi small { display: block; margin-top: 4px; font-size: 12px; line-height: 1.5; color: #64748B; }
.ps-siap { font-style: normal; padding: 2px 8px; border-radius: 999px; font-size: 10.5px; font-weight: 700; }
.ps-siap.ya { background: #DCFCE7; color: #15803D; }
.ps-siap.tidak { background: #FEF3C7; color: #B45309; }
.ps-btn.ps-btn-light { background: #EFF6FF; color: #1D4ED8; box-shadow: none; border: 1px solid #DBEAFE; height: 40px; font-size: 13px; }
.ps-btn.ps-btn-light:hover { background: #DBEAFE; }
.ps-baris-aksi { display: flex; justify-content: flex-end; gap: 8px; }
.ps-btn.ps-btn-hijau, .ps-btn.ps-btn-merah { height: 38px; padding: 0 14px; border-radius: 10px; font-size: 13px; white-space: nowrap; box-shadow: none; }
.ps-btn.ps-btn-hijau { background: #15803D; }
.ps-btn.ps-btn-hijau:hover { background: #166534; }
.ps-btn.ps-btn-merah { background: #DC2626; }
.ps-btn.ps-btn-merah:hover { background: #B91C1C; }
@media (max-width: 760px) { .ps-metode { grid-template-columns: 1fr; } }
.ps-flash.err { background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA; }
.ps-tips { margin: 0; padding-left: 18px; list-style: disc; color: #475569; font-size: 13px; line-height: 1.7; }
@media (max-width: 640px) {
  .ps-head, .ps-body, .ps-filter { padding-left: 16px; padding-right: 16px; }
  .ps-saklar { padding: 14px; }
  .ps-aksi .ps-btn { width: 100%; justify-content: center; }
}
</style>