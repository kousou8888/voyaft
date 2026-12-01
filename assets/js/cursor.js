const stalker = document.getElementById('cursor-stalker');
let mouseX = 0, mouseY = 0;
let currentX = 0, currentY = 0;

// マウス座標を取得
document.addEventListener('mousemove', (e) => {
    mouseX = e.clientX;
    mouseY = e.clientY;
});

// アニメーションループ（遅延効果をつける）
function animateCursor() {
    // 現在位置を目標位置に少しずつ近づける (0.1は遅れ具合。小さいほど遅れる)
    currentX += (mouseX - currentX) * 0.3;
    currentY += (mouseY - currentY) * 0.3;

    stalker.style.transform = `translate(${currentX}px, ${currentY}px) translate(-50%, -50%)`;
    
    requestAnimationFrame(animateCursor);
}
animateCursor();

// リンクホバー時のクラス付与
const links = document.querySelectorAll('a, button, .btn');
links.forEach(link => {
    link.addEventListener('mouseenter', () => stalker.classList.add('hovered'));
    link.addEventListener('mouseleave', () => stalker.classList.remove('hovered'));
});