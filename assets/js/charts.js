// Tiny dependency-free SVG bar chart: drawBar('elementId', labels[], values[], prefix)
function drawBar(id, labels, values, prefix) {
  const el = document.getElementById(id); if (!el) return;
  if (!values.length) { el.innerHTML = '<p class="muted">No data yet.</p>'; return; }
  const W = 560, H = 240, pad = 38, max = Math.max(...values, 1);
  const bw = (W - pad * 2) / values.length;
  let s = `<svg viewBox="0 0 ${W} ${H}" style="width:100%;height:auto">`;
  for (let i = 0; i <= 4; i++) {
    const y = H - pad - ((H - pad * 2) * i / 4);
    s += `<line x1="${pad}" x2="${W - pad}" y1="${y}" y2="${y}" stroke="#262b36"/>` +
         `<text x="${pad - 6}" y="${y + 4}" font-size="10" fill="#8b92a5" text-anchor="end">${Math.round(max * i / 4)}</text>`;
  }
  values.forEach((v, i) => {
    const h = (H - pad * 2) * v / max, x = pad + i * bw + bw * 0.15, y = H - pad - h;
    s += `<rect x="${x}" y="${y}" width="${bw * 0.7}" height="${h}" rx="4" fill="#ff5a1f"><title>${labels[i]}: ${prefix || ''}${v}</title></rect>` +
         `<text x="${x + bw * 0.35}" y="${y - 5}" font-size="10" fill="#e8eaf0" text-anchor="middle">${prefix || ''}${v}</text>` +
         `<text x="${x + bw * 0.35}" y="${H - pad + 15}" font-size="10" fill="#8b92a5" text-anchor="middle">${labels[i]}</text>`;
  });
  el.innerHTML = s + '</svg>';
}
