/* Centrepieces for days that come from other extensions or the community: a Syllabus course completed, a Rosette contest won, a Festoon day of the admin's own, a milestone or a Community Goal. viewBox 600 x 700. */
import { nr, DEFS, GOLD_STOPS } from './art';

/* A course completed: a mortarboard over a rolled diploma tied with a ribbon, and a plaque */
export function gradSVG() {
  const sparkle = (x: number, y: number, s: number, d: number) =>
    `<path class="twk" style="animation-delay:${d}s" d="M${x} ${y - 12 * s} Q${x + 2 * s} ${y - 2 * s} ${x + 12 * s} ${y} Q${x + 2 * s} ${y + 2 * s} ${x} ${y + 12 * s} Q${x - 2 * s} ${y + 2 * s} ${x - 12 * s} ${y} Q${x - 2 * s} ${y - 2 * s} ${x} ${y - 12 * s}Z" fill="#ffe08a"/>`;
  return `<svg viewBox="0 0 600 700"><defs>${DEFS}
      <linearGradient id="ff-paper" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#fffaf0"/><stop offset="1" stop-color="#efe2c4"/></linearGradient>
      <linearGradient id="ff-roll" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#e9dbb8"/><stop offset=".5" stop-color="#fffaf0"/><stop offset="1" stop-color="#d8c69c"/></linearGradient>
      <linearGradient id="ff-board" x1="0" x2="1" y1="0" y2="1"><stop offset="0" stop-color="#3a3f58"/><stop offset="1" stop-color="#141726"/></linearGradient>
      <linearGradient id="ff-gplaque" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#f1f4fa"/></linearGradient></defs>
    <circle cx="300" cy="300" r="230" fill="rgba(255,214,110,.28)" filter="url(#ff-blur)"/>
    ${sparkle(110, 120, 1, 0)}${sparkle(500, 150, 1.2, -0.7)}${sparkle(470, 400, 0.8, -1.2)}${sparkle(130, 380, 0.7, -0.4)}
    <g class="Diploma">
      <path d="M150 330 L450 300 L450 380 L150 410Z" fill="url(#ff-paper)" stroke="#c9b27a" stroke-width="2"/>
      <ellipse cx="150" cy="370" rx="22" ry="40" fill="url(#ff-roll)" stroke="#c9b27a" stroke-width="2"/>
      <ellipse cx="450" cy="340" rx="22" ry="40" fill="url(#ff-roll)" stroke="#c9b27a" stroke-width="2"/>
      <path d="M200 352 L400 331 M200 372 L380 353 M200 392 L360 375" stroke="#d8c69c" stroke-width="4" stroke-linecap="round"/>
      <path d="M292 312 L292 404 M312 310 L312 402" stroke="#b3123a" stroke-width="14"/>
      <path d="M302 400 L282 470 L298 458 L310 478 Z M302 400 L330 466 L314 458 L306 480Z" fill="#c2385f"/>
      <g class="Lamp" data-i="0"><circle class="Flame" cx="302" cy="400" r="40" fill="url(#ff-glow)"/>
        <circle cx="302" cy="400" r="24" fill="url(#ff-gold)" stroke="#a8761d" stroke-width="2"/>
        <circle cx="302" cy="400" r="15" fill="none" stroke="#fff3c4" stroke-width="2" stroke-dasharray="3 4"/></g>
    </g>
    <g class="Cap">
      <path d="M220 214 Q300 262 380 214 L380 268 Q300 312 220 268Z" fill="#1f2335"/>
      <path d="M300 120 L470 190 L300 262 L130 190Z" fill="url(#ff-board)"/>
      <path d="M300 120 L470 190 L300 262 L130 190Z" fill="none" stroke="rgba(255,255,255,.18)" stroke-width="2"/>
      <circle cx="300" cy="191" r="9" fill="url(#ff-gold)"/>
      <path class="Tassel" d="M300 191 Q380 196 418 214 L418 272" stroke="url(#ff-gold)" stroke-width="5" fill="none" stroke-linecap="round"/>
      <path class="Tassel" d="M408 266 L428 266 L434 318 L402 318Z" fill="url(#ff-gold)"/>
    </g>
    <rect x="60" y="500" width="480" height="192" rx="26" fill="url(#ff-gplaque)" stroke="url(#ff-gold)" stroke-width="4"/></svg>`;
}

/* A Festoon day of the admin's own: a ribbon rosette in its two colors with its emoji at the heart */
export function rosetteSVG(primary: string, secondary: string, emoji: string) {
  const pleats = Array.from({ length: 40 }, (_, i) => {
    const a0 = (i / 40) * 6.283,
      a1 = ((i + 1) / 40) * 6.283,
      am = (a0 + a1) / 2;
    const p = (a: number, r: number) => `${nr(300 + Math.cos(a) * r)} ${nr(250 + Math.sin(a) * r)}`;
    return `<path d="M${p(a0, 150)} L${p(am, 226)} L${p(a1, 150)}Z" fill="${i % 2 ? primary : secondary}"/>`;
  }).join('');
  const sparkle = (x: number, y: number, s: number, d: number) =>
    `<path class="twk" style="animation-delay:${d}s" d="M${x} ${y - 12 * s} Q${x + 2 * s} ${y - 2 * s} ${x + 12 * s} ${y} Q${x + 2 * s} ${y + 2 * s} ${x} ${y + 12 * s} Q${x - 2 * s} ${y + 2 * s} ${x - 12 * s} ${y} Q${x - 2 * s} ${y - 2 * s} ${x} ${y - 12 * s}Z" fill="#fff"/>`;
  return `<svg viewBox="0 0 600 700"><defs>${DEFS}
      <radialGradient id="ff-heart" cx=".42" cy=".36"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#eef1f6"/></radialGradient>
      <linearGradient id="ff-cplaque" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#f1f4fa"/></linearGradient></defs>
    <circle cx="300" cy="250" r="250" fill="${primary}" opacity=".22" filter="url(#ff-blur)"/>
    <path d="M236 360 L190 600 L226 578 L254 614 L284 380Z" fill="${primary}"/><path d="M364 360 L410 600 L374 578 L346 614 L316 380Z" fill="${secondary}"/>
    ${pleats}
    <circle cx="300" cy="250" r="158" fill="url(#ff-gold)"/>
    <g class="Lamp" data-i="0"><circle class="Flame" cx="300" cy="250" r="170" fill="url(#ff-glow)" opacity=".55"/></g>
    <circle cx="300" cy="250" r="144" fill="url(#ff-heart)"/>
    <circle cx="300" cy="250" r="132" fill="none" stroke="${primary}" stroke-width="2" stroke-dasharray="3 7" opacity=".6"/>
    ${emoji ? `<text class="RosetteEmoji" x="300" y="252" text-anchor="middle" dominant-baseline="central" font-size="150">${emoji}</text>` : `<circle cx="300" cy="250" r="40" fill="url(#ff-gold)"/>`}
    ${sparkle(120, 90, 1, 0)}${sparkle(500, 110, 1.2, -0.6)}${sparkle(530, 380, 0.8, -1.1)}${sparkle(80, 330, 0.7, -0.3)}
    <rect x="70" y="500" width="460" height="192" rx="26" fill="url(#ff-cplaque)" stroke="url(#ff-gold)" stroke-width="4"/></svg>`;
}

/* The community's moment: a gold cup with the number on it, laurels, and a plaque */
export function trophySVG(label: string) {
  const sparkle = (x: number, y: number, s: number, d: number) =>
    `<path class="twk" style="animation-delay:${d}s" d="M${x} ${y - 12 * s} Q${x + 2 * s} ${y - 2 * s} ${x + 12 * s} ${y} Q${x + 2 * s} ${y + 2 * s} ${x} ${y + 12 * s} Q${x - 2 * s} ${y + 2 * s} ${x - 12 * s} ${y} Q${x - 2 * s} ${y - 2 * s} ${x} ${y - 12 * s}Z" fill="#fff3c4"/>`;
  const leaf = (x: number, y: number, rot: number) =>
    `<ellipse cx="${x}" cy="${y}" rx="15" ry="6" transform="rotate(${rot} ${x} ${y})" fill="#3f7d3a"/>`;
  let laurel = '';
  for (let i = 0; i < 7; i++) {
    laurel += leaf(nr(150 - i * 4), nr(360 - i * 34), nr(-60 + i * 8)) + leaf(nr(450 + i * 4), nr(360 - i * 34), nr(60 - i * 8));
  }
  const size = label.length > 6 ? 46 : label.length > 4 ? 58 : 72;
  return `<svg viewBox="0 0 600 700"><defs>${DEFS}
      <linearGradient id="ff-cup" x1="0" x2="1">${GOLD_STOPS}</linearGradient>
      <linearGradient id="ff-tplaque" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#f1f4fa"/></linearGradient></defs>
    <circle cx="300" cy="260" r="240" fill="rgba(255,214,110,.3)" filter="url(#ff-blur)"/>
    ${laurel}
    <path d="M200 120 Q130 120 140 200 Q150 270 225 285" fill="none" stroke="url(#ff-cup)" stroke-width="16" stroke-linecap="round"/>
    <path d="M400 120 Q470 120 460 200 Q450 270 375 285" fill="none" stroke="url(#ff-cup)" stroke-width="16" stroke-linecap="round"/>
    <path d="M190 100 H410 Q410 300 300 340 Q190 300 190 100Z" fill="url(#ff-cup)"/>
    <path d="M190 100 H410" stroke="#fff3c4" stroke-width="5" opacity=".7"/>
    <g class="Lamp" data-i="0"><circle class="Flame" cx="300" cy="200" r="120" fill="url(#ff-glow)" opacity=".6"/></g>
    <text x="300" y="${200 + size * 0.35}" text-anchor="middle" font-family="Pacifico, cursive" font-size="${size}" fill="#6b4a10">${label}</text>
    <rect x="285" y="336" width="30" height="56" fill="url(#ff-cup)"/>
    <path d="M220 392 H380 L392 440 H208Z" fill="url(#ff-cup)"/>
    <rect x="196" y="440" width="208" height="26" rx="6" fill="#6b4a10"/>
    ${sparkle(110, 110, 1, 0)}${sparkle(500, 130, 1.2, -0.6)}${sparkle(510, 380, 0.8, -1.1)}${sparkle(90, 360, 0.7, -0.3)}
    <rect x="60" y="500" width="480" height="192" rx="26" fill="url(#ff-tplaque)" stroke="url(#ff-cup)" stroke-width="4"/></svg>`;
}

/* A contest won: a medal in the place's metal (gold, silver, bronze; violet with a star for an award) over a podium with the member's step lit, and a plaque */
export function podiumSVG(place: number | null) {
  const metals: Record<number, [string, string, string]> = {
    1: ['#fff0b0', '#e9b949', '#a8761d'],
    2: ['#ffffff', '#c9d1dc', '#7d8796'],
    3: ['#ffd9b8', '#cd8a4f', '#7c4a22'],
  };
  const [hi, mid, lo] = (place && metals[place]) || ['#efe3ff', '#a77bf3', '#5b34a8'];
  const sparkle = (x: number, y: number, s: number, d: number) =>
    `<path class="twk" style="animation-delay:${d}s" d="M${x} ${y - 12 * s} Q${x + 2 * s} ${y - 2 * s} ${x + 12 * s} ${y} Q${x + 2 * s} ${y + 2 * s} ${x} ${y + 12 * s} Q${x - 2 * s} ${y + 2 * s} ${x - 12 * s} ${y} Q${x - 2 * s} ${y - 2 * s} ${x} ${y - 12 * s}Z" fill="#fff3c4"/>`;
  const star = Array.from({ length: 10 }, (_, i) => {
    const a = -Math.PI / 2 + (i * Math.PI) / 5,
      r = i % 2 ? 26 : 62;
    return `${nr(300 + Math.cos(a) * r)},${nr(206 + Math.sin(a) * r)}`;
  }).join(' ');
  // 2nd on the left, 1st in the middle, 3rd on the right.
  const steps: [number, number, number, number][] = [
    [2, 100, 392, 130],
    [1, 230, 350, 140],
    [3, 370, 420, 130],
  ];
  const podium = steps
    .map(([n, x, y, w]) => {
      const own = n === place;
      return `<rect x="${x}" y="${y}" width="${w}" height="${478 - y}" rx="6" fill="${own ? 'url(#ff-step)' : '#e4e9f2'}" stroke="${own ? lo : '#c3cbd8'}" stroke-width="3"/>
      <text x="${x + w / 2}" y="${y + 50}" text-anchor="middle" font-family="Georgia, serif" font-weight="800" font-size="40" fill="${own ? '#ffffff' : '#9aa5b6'}">${n}</text>`;
    })
    .join('');
  return `<svg viewBox="0 0 600 700"><defs>${DEFS}
      <linearGradient id="ff-metal" x1="0" x2="1" y1="0" y2="1"><stop offset="0" stop-color="${hi}"/><stop offset=".45" stop-color="${mid}"/><stop offset="1" stop-color="${lo}"/></linearGradient>
      <linearGradient id="ff-step" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="${mid}"/><stop offset="1" stop-color="${lo}"/></linearGradient>
      <linearGradient id="ff-pplaque" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#f1f4fa"/></linearGradient></defs>
    <circle cx="300" cy="240" r="230" fill="${mid}" opacity=".25" filter="url(#ff-blur)"/>
    ${podium}
    <rect x="80" y="476" width="440" height="14" rx="4" fill="#9aa5b6"/>
    <g class="Medal">
      <path d="M232 0 L286 120 L314 120 L262 0Z" fill="#2d4a7a"/><path d="M368 0 L314 120 L286 120 L338 0Z" fill="#c2385f"/>
      <rect x="276" y="110" width="48" height="20" rx="6" fill="url(#ff-metal)"/>
      <g class="Lamp" data-i="0"><circle class="Flame" cx="300" cy="206" r="120" fill="url(#ff-glow)" opacity=".6"/></g>
      <circle cx="300" cy="206" r="92" fill="url(#ff-metal)" stroke="${lo}" stroke-width="4"/>
      <circle cx="300" cy="206" r="74" fill="none" stroke="rgba(255,255,255,.55)" stroke-width="3" stroke-dasharray="4 7"/>
      ${place ? `<text x="300" y="236" text-anchor="middle" font-family="Georgia, serif" font-weight="800" font-size="92" fill="${lo}">${place}</text>` : `<polygon points="${star}" fill="${lo}"/>`}
    </g>
    ${sparkle(110, 110, 1, 0)}${sparkle(500, 130, 1.2, -0.6)}${sparkle(520, 330, 0.8, -1.1)}${sparkle(80, 300, 0.7, -0.3)}
    <rect x="60" y="500" width="480" height="192" rx="26" fill="url(#ff-pplaque)" stroke="url(#ff-metal)" stroke-width="4"/></svg>`;
}
