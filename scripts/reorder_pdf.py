from pathlib import Path
p = Path(r'D:\xampp\htdocs\jobnex\scripts\make_final_video_pdf.py')
s = p.read_text(encoding='utf-8')
start = s.index("story.append(PageBreak())\nH('PANDUAN GITHUB LENGKAP")
end = s.index("H('WAKTU 02:00–04:00", start)
block = s[start:end]
s = s[:start] + s[end:]
anchor = s.index("story.append(PageBreak())\nH('Pemetaan PBO — lokasi lengkap")
s = s[:anchor] + block + s[anchor:]
p.write_text(s, encoding='utf-8')
