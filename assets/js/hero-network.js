(() => {
  const hero = document.querySelector('.hero');
  const canvas = hero?.querySelector('.hero-network-canvas');
  const context = canvas?.getContext('2d');
  if (!hero || !canvas || !context) return;

  const colors = ['#009FA3', '#59c4c3', '#00686c', '#73cfce', '#00575b', '#a32d2d'];
  const nodes = [];
  const edges = [];
  const packets = [];
  const mouse = { x: -1, y: -1 };
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  let width = 0;
  let height = 0;
  let lastPacket = 0;
  let animationId;

  function addPacket() {
    if (!edges.length || packets.length >= 20) return;
    const edge = edges[Math.floor(Math.random() * edges.length)];
    packets.push({ edge, t: Math.random(), direction: Math.random() < 0.5 ? 1 : -1,
      speed: 0.0018 + Math.random() * 0.0022, color: edge.encrypted ? '#73cfce' : '#009FA3' });
  }

  function resize() {
    const bounds = hero.getBoundingClientRect();
    const ratio = Math.min(window.devicePixelRatio || 1, 2);
    width = bounds.width;
    height = bounds.height;
    canvas.width = Math.round(width * ratio);
    canvas.height = Math.round(height * ratio);
    context.setTransform(ratio, 0, 0, ratio, 0, 0);

    nodes.length = 0;
    edges.length = 0;
    packets.length = 0;
    const count = Math.min(34, Math.max(14, Math.floor((width * height) / 18000)));
    for (let i = 0; i < count; i += 1) {
      const color = colors[Math.floor(Math.random() * colors.length)];
      nodes.push({
        x: 28 + Math.random() * Math.max(1, width - 56),
        y: 28 + Math.random() * Math.max(1, height - 56),
        vx: (Math.random() - 0.5) * 0.18,
        vy: (Math.random() - 0.5) * 0.18,
        radius: 3.5 + Math.random() * 3.5,
        color,
        threat: color === '#a32d2d',
        phase: Math.random() * Math.PI * 2,
      });
    }

    const reach = Math.min(190, Math.max(105, width / 8));
    nodes.forEach((node, a) => {
      nodes.slice(a + 1).forEach((other, offset) => {
        const b = a + 1 + offset;
        const dx = node.x - other.x;
        const dy = node.y - other.y;
        if (dx * dx + dy * dy < reach * reach && Math.random() < 0.5) {
          edges.push({ a, b, encrypted: Math.random() < 0.42 });
        }
      });
    });
    for (let i = 0; i < 12; i += 1) addPacket();
  }

  function draw(time) {
    context.clearRect(0, 0, width, height);

    context.strokeStyle = 'rgba(0, 159, 163, .08)';
    context.lineWidth = 0.6;
    for (let x = 0; x < width; x += 60) {
      context.beginPath(); context.moveTo(x, 0); context.lineTo(x, height); context.stroke();
    }
    for (let y = 0; y < height; y += 60) {
      context.beginPath(); context.moveTo(0, y); context.lineTo(width, y); context.stroke();
    }

    nodes.forEach((node) => {
      if (!reducedMotion) {
        const dx = node.x - mouse.x;
        const dy = node.y - mouse.y;
        const distance = Math.hypot(dx, dy);
        if (distance < 90 && distance > 0) {
          node.vx += (dx / distance) * 0.025;
          node.vy += (dy / distance) * 0.025;
        }
        node.vx *= 0.994;
        node.vy *= 0.994;
        node.x += node.vx;
        node.y += node.vy;
        if (node.x < 16 || node.x > width - 16) node.vx *= -1;
        if (node.y < 16 || node.y > height - 16) node.vy *= -1;
        node.x = Math.max(16, Math.min(width - 16, node.x));
        node.y = Math.max(16, Math.min(height - 16, node.y));
      }
    });

    edges.forEach((edge) => {
      const a = nodes[edge.a];
      const b = nodes[edge.b];
      const nearMouse = Math.hypot(a.x - mouse.x, a.y - mouse.y) < 100 || Math.hypot(b.x - mouse.x, b.y - mouse.y) < 100;
      context.beginPath();
      context.moveTo(a.x, a.y);
      context.lineTo(b.x, b.y);
      context.strokeStyle = nearMouse ? 'rgba(163, 45, 45, .36)' : edge.encrypted ? 'rgba(115, 207, 206, .28)' : 'rgba(0, 159, 163, .16)';
      context.lineWidth = edge.encrypted ? 1 : 0.6;
      context.setLineDash(edge.encrypted ? [4, 6] : []);
      context.stroke();
    });
    context.setLineDash([]);

    packets.forEach((packet) => {
      if (!reducedMotion) {
        packet.t += packet.speed * packet.direction;
        if (packet.t > 1 || packet.t < 0) {
          packet.direction *= -1;
          packet.t = Math.max(0, Math.min(1, packet.t));
        }
      }
      const a = nodes[packet.edge.a];
      const b = nodes[packet.edge.b];
      context.beginPath();
      context.arc(a.x + (b.x - a.x) * packet.t, a.y + (b.y - a.y) * packet.t, 2.2, 0, Math.PI * 2);
      context.fillStyle = packet.color;
      context.shadowColor = packet.color;
      context.shadowBlur = 8;
      context.fill();
      context.shadowBlur = 0;
    });

    nodes.forEach((node) => {
      const pulse = reducedMotion ? 0.9 : 0.72 + Math.sin(time * 0.0015 + node.phase) * 0.22;
      if (node.threat) {
        context.beginPath(); context.arc(node.x, node.y, node.radius * 2.5, 0, Math.PI * 2);
        context.strokeStyle = `rgba(163, 45, 45, ${0.16 * pulse})`; context.lineWidth = 1; context.stroke();
      }
      context.beginPath(); context.arc(node.x, node.y, node.radius, 0, Math.PI * 2);
      context.globalAlpha = pulse; context.fillStyle = node.color; context.fill(); context.globalAlpha = 1;
    });

    if (!reducedMotion && time - lastPacket > 1800) {
      addPacket();
      lastPacket = time;
    }
    if (!reducedMotion) animationId = requestAnimationFrame(draw);
  }

  hero.addEventListener('mousemove', (event) => {
    const bounds = hero.getBoundingClientRect();
    mouse.x = event.clientX - bounds.left;
    mouse.y = event.clientY - bounds.top;
  });
  hero.addEventListener('mouseleave', () => { mouse.x = -1; mouse.y = -1; });
  window.addEventListener('resize', () => {
    resize();
    if (reducedMotion) draw(performance.now());
  }, { passive: true });
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) cancelAnimationFrame(animationId);
    else if (!reducedMotion) animationId = requestAnimationFrame(draw);
  });

  resize();
  draw(0);
})();
