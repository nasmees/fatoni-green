# Landing page (GitHub Pages)

Static site served from `/docs` on GitHub Pages → https://nasmees.github.io/fatoni-green/

## Rebuild CSS after editing index.html

CSS ถูก compile แบบ static (ไม่ใช้ Tailwind CDN) เพื่อให้แสดงผลได้แม้ CDN ถูกบล็อก:

```bash
cd docs
npx --yes tailwindcss@3.4.17 -c tailwind.config.js -i tailwind.input.css -o css/site.css --minify
```

แล้ว commit `css/site.css` + `index.html` — Pages จะ rebuild อัตโนมัติ

ไฟล์ที่เกี่ยวข้อง:
- `index.html` — หน้า landing (Tailwind classes)
- `tailwind.config.js` — theme colors (primary green) + font
- `tailwind.input.css` — entry point
- `css/site.css` — output ที่ commit ไว้ (ห้ามแก้มือ)
