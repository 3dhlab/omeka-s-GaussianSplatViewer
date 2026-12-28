import * as THREE from 'three';
import { OrbitControls } from './vendor/OrbitControls.js';
import { SparkRenderer, SplatMesh } from '@sparkjsdev/spark';

const message = document.querySelector('#message');
const selector = document.querySelector('#views');
const full = document.querySelector('#fullscreen');
full.addEventListener('click', async () => {
  try {
    if (document.fullscreenElement) await document.exitFullscreen();
    else await document.documentElement.requestFullscreen();
  } catch { message.textContent = 'Fullscreen is unavailable in this browser or embedding context.'; }
});
if (!document.fullscreenEnabled) full.hidden = true;
document.addEventListener('fullscreenchange', () => {
  full.textContent = document.fullscreenElement ? '⛶ Exit fullscreen' : '⛶ Fullscreen';
  full.setAttribute('aria-label', document.fullscreenElement ? 'Exit fullscreen' : 'Enter fullscreen');
});

try {
  const config = JSON.parse(decodeURIComponent(location.hash.slice(1)));
  const url = new URL(config.url, location.href);
  if (url.origin !== location.origin || !['http:', 'https:'].includes(url.protocol)) {
    throw new Error('The scene must be served by this Omeka installation.');
  }
  document.title = config.title || 'Gaussian splat viewer';
  const renderer = new THREE.WebGLRenderer({ antialias: false });
  renderer.setPixelRatio(Math.min(devicePixelRatio, 1.5));
  renderer.setSize(innerWidth, innerHeight);
  document.querySelector('#viewport').append(renderer.domElement);
  const scene = new THREE.Scene();
  scene.background = new THREE.Color('#172027');
  scene.add(new SparkRenderer({ renderer }));
  const camera = new THREE.PerspectiveCamera(60, innerWidth / innerHeight, 0.01, 10000);
  const controls = new OrbitControls(camera, renderer.domElement);
  controls.enableDamping = true;
  const viewpoints = Array.isArray(config.viewpoints) ? config.viewpoints.filter(view =>
    ['position','up','forward'].every(key => Array.isArray(view[key]) && view[key].length === 3 && view[key].every(Number.isFinite)) &&
    Number.isFinite(view.distance) && view.distance > 0 && Number.isFinite(view.fov) && view.fov > 0 && view.fov < 180
  ) : [];
  for (const [index, view] of viewpoints.entries()) {
    const option = document.createElement('option');
    option.value = String(index); option.textContent = view.label || view.name || `View ${index + 1}`;
    selector.append(option);
  }
  selector.hidden = !viewpoints.length;
  function resetView() {
    const view = viewpoints[Number(selector.value)] || viewpoints[0];
    if (view) {
      camera.position.fromArray(view.position); camera.up.fromArray(view.up); camera.fov = view.fov;
      controls.target.copy(camera.position).addScaledVector(new THREE.Vector3().fromArray(view.forward), view.distance);
      controls.minDistance = view.distance * 0.025; controls.maxDistance = view.distance * 12;
    } else {
      const box = model.getBoundingBox();
      const center = box.getCenter(new THREE.Vector3());
      const span = Math.max(box.getSize(new THREE.Vector3()).length(), 0.1);
      controls.target.copy(center); camera.up.set(0, 1, 0); camera.position.copy(center).add(new THREE.Vector3(0, span * 0.15, span));
      controls.minDistance = span * 0.01; controls.maxDistance = span * 10;
    }
    camera.updateProjectionMatrix(); controls.update();
  }
  const model = new SplatMesh({ url: url.href });
  scene.add(model);
  await model.initialized;
  resetView();
  selector.addEventListener('change', resetView);
  document.querySelector('#reset').addEventListener('click', resetView);
  message.textContent = `${model.numSplats.toLocaleString()} Gaussian splats`;
  renderer.setAnimationLoop(() => { controls.update(); renderer.render(scene, camera); });
  addEventListener('resize', () => {
    camera.aspect = innerWidth / innerHeight; camera.updateProjectionMatrix(); renderer.setSize(innerWidth, innerHeight);
  });
  addEventListener('pagehide', () => { renderer.setAnimationLoop(null); controls.dispose(); model.dispose(); renderer.dispose(); });
} catch (error) {
  message.classList.add('error');
  message.textContent = `Unable to load this Gaussian splat: ${error.message || String(error)} Check file access, format, and WebGL2 support.`;
  document.querySelector('#reset').hidden = true;
}
