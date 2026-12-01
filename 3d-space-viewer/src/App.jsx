import React, { useState, useEffect, Suspense } from 'react';
import { Canvas } from '@react-three/fiber';
import { OrbitControls, useGLTF, Center, Bounds, Html, Environment } from '@react-three/drei';
import './App.css';

// モデルの読み込みエラーを検知して画面に表示するためのバウンダリ
class ErrorBoundary extends React.Component {
  constructor(props) {
    super(props);
    this.state = { hasError: false, error: null };
  }

  static getDerivedStateFromError(error) {
    return { hasError: true, error };
  }

  render() {
    if (this.state.hasError) {
      return (
        <Html center>
          <div style={{ background: 'rgba(255,0,0,0.8)', padding: '20px', borderRadius: '8px', color: 'white', width: '300px', textAlign: 'center' }}>
            <h3>⚠️ 読み込みエラー</h3>
            <p style={{ fontSize: '14px', wordBreak: 'break-all' }}>
              {this.state.error?.message || '3Dモデルの解析に失敗しました。ファイルが空か破損している可能性があります。'}
            </p>
          </div>
        </Html>
      );
    }
    return this.props.children;
  }
}

// 実際の3Dモデルを読み込むコンポーネント
function Model({ url }) {
  const { scene } = useGLTF(url);
  return <primitive object={scene} />;
}

// 読み込み中のローダー
function Loader() {
  return (
    <Html center>
      <div className="loading-overlay" style={{ background: 'transparent' }}>
        <div className="loader"></div>
        <p style={{ color: 'white', whiteSpace: 'nowrap' }}>3D空間を読み込んでいます...</p>
      </div>
    </Html>
  );
}

function App() {
  const [propertyData, setPropertyData] = useState(null);
  const [loadingError, setLoadingError] = useState('');

  // APIから物件データを取得する
  useEffect(() => {
    const params = new URLSearchParams(window.location.search);
    const id = params.get('id') || ''; // IDがなければ空文字を渡して最新のものを取得させる
    
    // API叩く
    fetch(`../api_3d_property.php?id=${id}`)
      .then(res => res.json())
      .then(data => {
        if (data.error) {
          setLoadingError(data.error);
        } else {
          setPropertyData(data);
        }
      })
      .catch(err => {
        setLoadingError('APIへの接続に失敗しました。サーバー環境をご確認ください。');
      });
  }, []);

  if (loadingError) {
    return (
      <div className="app-container" style={{ display:'flex', justifyContent:'center', alignItems:'center' }}>
        <div style={{ background: 'rgba(255,0,0,0.8)', padding: '30px', borderRadius: '8px', color: 'white', textAlign: 'center' }}>
          <h3>⚠️ エラー</h3>
          <p>{loadingError}</p>
        </div>
      </div>
    );
  }

  if (!propertyData) {
    return (
      <div className="app-container" style={{ display:'flex', justifyContent:'center', alignItems:'center' }}>
        <div className="loader"></div>
      </div>
    );
  }

  // データからURLと明るさを設定
  const modelUrl = `../assets/models/${propertyData.glb_file}`;
  const brightness = propertyData.brightness !== undefined ? parseFloat(propertyData.brightness) : 4.5;

  return (
    <div className="app-container">
      <header className="header">
        <div className="header-content">
          <h1>{propertyData.title || 'Premium Space Viewer'}</h1>
          <p className="subtitle">オンラインバーチャル内見</p>
        </div>
      </header>

      <main className="viewer-container">
        <Canvas
          className="space-model"
          camera={{ position: [0, 5, 10], fov: 50 }}
          style={{ width: '100vw', height: '100vh', display: 'block' }}
        >
          <color attach="background" args={['#13151a']} />
          
          {/* 管理画面から設定された明るさを適用 */}
          <ambientLight intensity={brightness} />
          
          <hemisphereLight skyColor="#ffffff" groundColor="#444444" intensity={brightness * 0.8} />
          <directionalLight position={[10, 10, 10]} intensity={brightness * 1.5} />
          <directionalLight position={[-10, 10, -10]} intensity={brightness * 0.8} />
          <Environment preset="apartment" environmentIntensity={brightness * 0.5} />
          
          {propertyData.glb_file ? (
            <Suspense fallback={<Loader />}>
              <ErrorBoundary>
                <Bounds fit clip observe margin={1.2}>
                  <Center>
                    <Model url={modelUrl} />
                  </Center>
                </Bounds>
              </ErrorBoundary>
            </Suspense>
          ) : (
            <Html center>
              <div style={{color:'white', background:'rgba(0,0,0,0.5)', padding:'20px', borderRadius:'10px'}}>
                3Dモデル（.glb）が登録されていません。
              </div>
            </Html>
          )}

          <OrbitControls 
            makeDefault 
            autoRotate 
            autoRotateSpeed={1.0} 
            enableDamping 
            dampingFactor={0.05} 
          />
        </Canvas>
        
        <div className="info-panel glass">
          <h2>Space Details</h2>
          <p style={{ whiteSpace: 'pre-wrap' }}>
            {propertyData.description || '自由に視点を動かして、スペースの雰囲気をご確認いただけます。'}
          </p>
          <ul className="feature-list">
            <li>✨ マウス・スワイプで360度回転</li>
            <li>🔍 ズームイン・ズームアウト可能</li>
            <li>🌐 自動回転で全体を見渡す</li>
          </ul>
          <button className="reserve-button">ご予約はこちら</button>
        </div>
      </main>
    </div>
  );
}

export default App;
