// assets/js/three-bg.js

window.addEventListener('load', initThreeJs);

function initThreeJs() {
    const canvasContainer = document.getElementById('canvas-container');
    if (!canvasContainer) return;

    // 1. シーンとカメラのセットアップ
    const scene = new THREE.Scene();
    // 背景色に合わせてフォグを設定（奥行き感）
    scene.fog = new THREE.FogExp2(0x050510, 0.002);

    const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
    camera.position.z = 5;

    // 2. レンダラーのセットアップ
    // 背景透明 (alpha: true)
    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    
    canvasContainer.appendChild(renderer.domElement);

    // 3. 物体の作成
    // 外側の球体（シアン）
    const geometry = new THREE.IcosahedronGeometry(2, 1);
    const material = new THREE.MeshBasicMaterial({ 
        color: 0x00ffff, 
        wireframe: true,
        transparent: true,
        opacity: 0.8
    });
    const sphere = new THREE.Mesh(geometry, material);
    scene.add(sphere);

    // 内側の球体（白）
    const innerGeometry = new THREE.IcosahedronGeometry(1.2, 0);
    const innerMaterial = new THREE.MeshBasicMaterial({
        color: 0xffffff,
        wireframe: true
    });
    const innerSphere = new THREE.Mesh(innerGeometry, innerMaterial);
    scene.add(innerSphere);

    // 4. マウス・タッチ位置の管理
    let targetX = 0;
    let targetY = 0;

    // PC向け
    document.addEventListener('mousemove', (event) => {
        targetX = (event.clientX / window.innerWidth) * 2 - 1;
        targetY = -(event.clientY / window.innerHeight) * 2 + 1;
    });

    // スマホ向け
    document.addEventListener('touchmove', (event) => {
        if (event.touches.length > 0) {
            targetX = (event.touches[0].clientX / window.innerWidth) * 2 - 1;
            targetY = -(event.touches[0].clientY / window.innerHeight) * 2 + 1;
        }
    }, { passive: true }); // passive: true でスクロールを阻害しない

    // 5. アニメーションループ
    function animate() {
        requestAnimationFrame(animate);

        // 図形の自動回転（以前のシンプルな動き）
        sphere.rotation.x += 0.002;
        sphere.rotation.y += 0.002;
        innerSphere.rotation.x -= 0.005;
        innerSphere.rotation.y -= 0.005;

        // マウス位置へのカメラ追従（視点移動のみ）
        camera.position.x += (targetX * 0.5 - camera.position.x) * 0.05;
        camera.position.y += (targetY * 0.5 - camera.position.y) * 0.05;
        
        camera.lookAt(scene.position);

        renderer.render(scene, camera);
    }

    animate();

    // 6. リサイズ対応（★iPhoneガタつき対策版）
    let currentWidth = window.innerWidth;

    window.addEventListener('resize', () => {
        // 横幅が変わった時だけ処理を実行する
        // (スクロールによるアドレスバー伸縮での縦幅変化を無視する)
        const newWidth = window.innerWidth;

        if (newWidth !== currentWidth) {
            currentWidth = newWidth;

            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        }
    });
}