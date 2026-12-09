export function drawOrgLines() {
    const svg = document.getElementById('org-lines');
    const chart = document.getElementById('org-chart');
    if (!svg || !chart) return;

    const chartRect = chart.getBoundingClientRect();
    svg.innerHTML = '';

    function getPos(id) {
        const el = chart.querySelector('[data-node="' + id + '"]');
        if (!el) return null;
        const r = el.getBoundingClientRect();
        return {
            cx: r.left + r.width / 2 - chartRect.left,
            top: r.top - chartRect.top,
            bottom: r.bottom - chartRect.top
        };
    }

    function addLine(x1, y1, x2, y2) {
        const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
        line.setAttribute('x1', x1);
        line.setAttribute('y1', y1);
        line.setAttribute('x2', x2);
        line.setAttribute('y2', y2);
        line.setAttribute('stroke', '#111827');
        line.setAttribute('stroke-width', '3');
        line.setAttribute('stroke-linecap', 'round');
        svg.appendChild(line);
    }

    function connect(parentId, childIds) {
        const p = getPos(parentId);
        const cs = childIds.map(getPos).filter(Boolean);
        if (!p || !cs.length) return;

        const barY = (p.bottom + Math.min(...cs.map(c => c.top))) / 2;

        addLine(p.cx, p.bottom, p.cx, barY);

        const xs = cs.map(c => c.cx);
        const minX = Math.min(...xs);
        const maxX = Math.max(...xs);
        addLine(minX, barY, maxX, barY);

        cs.forEach(c => addLine(c.cx, barY, c.cx, c.top));
    }

    connect('pelindung', ['pembina-1', 'pembina-2', 'ketua-umum', 'penasehat-1', 'penasehat-2']);
    connect('ketua-umum', ['sekretaris', 'wasek', 'bendahara', 'wabend']);
    connect('ketua-umum', ['wku-1', 'wku-2', 'wku-3']);
    connect('wku-1', ['bidang-ekonomi', 'bidang-media']);
    connect('wku-2', ['bidang-pendidikan', 'bidang-seni', 'bidang-keanggotaan']);
    connect('wku-3', ['bidang-keagamaan', 'bidang-sosial']);
}
