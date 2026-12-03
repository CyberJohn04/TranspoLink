import * as THREE from './three-r160.module.js';

// Visible lettering is sampled from the original photos, never retyped.
const base = new URL('.', import.meta.url);
const load = name => new Promise((resolve, reject) => {
  const img = new Image();
  img.onload = () => resolve(img); img.onerror = reject;
  img.src = new URL(name, base).href;
});

// Project a photographed panel onto its corresponding model surface.
// Four corners are top-left, top-right, bottom-right, bottom-left in source pixels.
function panelTexture(img, corners, width, height) {
  const canvas = document.createElement('canvas');
  canvas.width = width; canvas.height = height;
  const ctx = canvas.getContext('2d');
  const input = document.createElement('canvas');
  input.width = img.naturalWidth; input.height = img.naturalHeight;
  const source = input.getContext('2d'); source.drawImage(img, 0, 0);
  const pixels = source.getImageData(0, 0, input.width, input.height).data;
  const out = ctx.createImageData(width, height);
  const [p0,p1,p2,p3] = corners;
  const dx1=p1[0]-p2[0], dx2=p3[0]-p2[0], dx3=p0[0]-p1[0]+p2[0]-p3[0];
  const dy1=p1[1]-p2[1], dy2=p3[1]-p2[1], dy3=p0[1]-p1[1]+p2[1]-p3[1];
  const det=dx1*dy2-dx2*dy1;
  const g=(dx3*dy2-dx2*dy3)/det, h=(dx1*dy3-dx3*dy1)/det;
  const a=p1[0]-p0[0]+g*p1[0], b=p3[0]-p0[0]+h*p3[0];
  const d=p1[1]-p0[1]+g*p1[1], e=p3[1]-p0[1]+h*p3[1];
  for(let y=0;y<height;y++) for(let x=0;x<width;x++) {
    const u=x/(width-1), v=y/(height-1), q=g*u+h*v+1;
    const sx=Math.max(0,Math.min(input.width-1,Math.round((a*u+b*v+p0[0])/q)));
    const sy=Math.max(0,Math.min(input.height-1,Math.round((d*u+e*v+p0[1])/q)));
    const i=(sy*input.width+sx)*4, j=(y*width+x)*4;
    out.data[j]=pixels[i];out.data[j+1]=pixels[i+1];out.data[j+2]=pixels[i+2];out.data[j+3]=255;
  }
  ctx.putImageData(out,0,0);
  const texture=new THREE.CanvasTexture(canvas); texture.colorSpace=THREE.SRGBColorSpace;
  texture.anisotropy=4;return texture;
}

function makeBus(front, side) {
  const bus=new THREE.Group();
  const white=new THREE.MeshStandardMaterial({color:0xebeae4,roughness:.45});
  const black=new THREE.MeshStandardMaterial({color:0x151b21,roughness:.8});
  const rim=new THREE.MeshStandardMaterial({color:0x8c9091,metalness:.65,roughness:.4});
  const glass=new THREE.MeshStandardMaterial({color:0x213943,metalness:.2,roughness:.18});
  const box=(x,y,z,w,h,d,mat)=>{const m=new THREE.Mesh(new THREE.BoxGeometry(w,h,d),mat);m.position.set(x,y,z);bus.add(m);return m;};
  // Compact Tornado proportions. Unphotographed side/roof are inferred.
  box(-.16,1.85,0,5.9,2.45,2.08,white);
  const roof=new THREE.Mesh(new THREE.CapsuleGeometry(.98,4.4,6,20),white);
  roof.geometry.rotateZ(Math.PI/2);roof.scale.z=1.04;roof.scale.y=.14;roof.position.set(-.15,3.06,0);bus.add(roof);
  box(2.77,1.65,0,.25,2.0,2.03,white);
  const sidePoints=points=>points.map(([x,y])=>[x*side.naturalWidth/1824,y*side.naturalWidth/1824]);
  const frontPoints=points=>points.map(([x,y])=>[x*front.naturalWidth/1311,y*front.naturalWidth/1311]);
  const right=panelTexture(side,sidePoints([[765,283],[1317,498],[1298,959],[761,1135]]),1536,640);
  const rear=panelTexture(side,sidePoints([[355,205],[757,280],[757,1135],[344,1019]]),768,896);
  const face=panelTexture(front,frontPoints([[763,847],[1100,937],[1158,1337],[762,1374]]),768,896);
  const photoMat=texture=>new THREE.MeshBasicMaterial({map:texture,side:THREE.DoubleSide});
  const plane=(w,h,x,y,z,ry,mat)=>{const m=new THREE.Mesh(new THREE.PlaneGeometry(w,h),mat);m.position.set(x,y,z);m.rotation.y=ry;bus.add(m);return m;};
  plane(5.86,2.39,-.16,1.86,1.045,0,photoMat(right));
  plane(2.08,2.75,-3.12,1.95,0,-Math.PI/2,photoMat(rear));
  plane(2.06,2.48,2.905,1.83,0,Math.PI/2,photoMat(face));
  // Missing driver's side: reconstruct matching windows/livery, retaining photo lettering.
  const leftCanvas=document.createElement('canvas');leftCanvas.width=1536;leftCanvas.height=640;
  const l=leftCanvas.getContext('2d');l.fillStyle='#efeee8';l.fillRect(0,0,1536,640);
  l.fillStyle='#1d333e';l.fillRect(35,70,1190,245);
  l.strokeStyle='#171e24';l.lineWidth=11;
  for(let x=35;x<=1225;x+=198){l.beginPath();l.moveTo(x,70);l.lineTo(x,315);l.stroke();}
  l.beginPath();l.moveTo(35,130);l.lineTo(1225,130);l.stroke();
  // Use the photographed side's lower livery and lettering, in reading order.
  l.drawImage(right.image,0,315,1536,325,0,315,1536,325);
  l.fillStyle='#efeee8';l.fillRect(1210,320,326,320);
  l.fillStyle='#efb368';l.fillRect(1210,398,326,115);
  l.fillStyle='#1d333e';l.fillRect(1240,96,250,222);
  const leftTex=new THREE.CanvasTexture(leftCanvas);leftTex.colorSpace=THREE.SRGBColorSpace;
  plane(5.86,2.39,-.16,1.86,-1.045,Math.PI,photoMat(leftTex));
  for(const x of [-1.96,1.87])for(const z of [-1.07,1.07]){
    const tire=new THREE.Mesh(new THREE.CylinderGeometry(.49,.49,.23,32),black);tire.rotation.x=Math.PI/2;tire.position.set(x,.52,z);bus.add(tire);
    const hub=new THREE.Mesh(new THREE.CylinderGeometry(.30,.30,.245,24),rim);hub.rotation.x=Math.PI/2;hub.position.copy(tire.position);bus.add(hub);
    for(let i=0;i<6;i++){const angle=i*Math.PI/3;const bolt=new THREE.Mesh(new THREE.SphereGeometry(.033,8,6),black);bolt.position.set(x+Math.cos(angle)*.18,.52+Math.sin(angle)*.18,z+Math.sign(z)*.14);bus.add(bolt);}
  }
  for(const z of [-1.25,1.25]){
    box(2.15,2.39,z,.08,.10,.42,black);
    box(2.27,2.17,z+Math.sign(z)*.18,.18,.47,.16,black);
    box(2.27,2.17,z+Math.sign(z)*.27,.13,.37,.02,glass);
  }
  box(0,.38,0,4.8,.18,1.6,black);
  return bus;
}

async function enhance(el) {
  if(el.dataset.busViewer)return;el.dataset.busViewer='loading';
  const host=el.parentElement;
  let renderer;
  try {
    renderer=new THREE.WebGLRenderer({alpha:true,antialias:true,powerPreference:'low-power'});
    renderer.setPixelRatio(Math.min(window.devicePixelRatio||1,1.75));
    renderer.setClearColor(0x000000,0);renderer.outputColorSpace=THREE.SRGBColorSpace;
    const [front,side]=await Promise.all([load('front-reference.jfif'),load('rear-side-reference.jfif')]);
    const scene=new THREE.Scene();const model=makeBus(front,side);scene.add(model);
    scene.add(new THREE.HemisphereLight(0xffffff,0x8095ac,2));
    const light=new THREE.DirectionalLight(0xffffff,2);light.position.set(4,7,5);scene.add(light);
    const camera=new THREE.PerspectiveCamera(30,1,.1,100);
    const canvas=renderer.domElement;canvas.className='smtc-3d-canvas';canvas.tabIndex=0;
    canvas.setAttribute('role','img');canvas.setAttribute('aria-label','SMTC bus 3D view. Drag left or right, or use arrow keys to rotate.');
    let angle=.78, frame=0, visible=true, disposed=false;
    const render=()=>{frame=0;if(disposed||!visible)return;const radius=10.2;camera.position.set(Math.sin(angle)*radius,5,Math.cos(angle)*radius);camera.lookAt(0,1.6,0);renderer.render(scene,camera);};
    const schedule=()=>{if(!frame)frame=requestAnimationFrame(render);};
    const size=()=>{const w=el.clientWidth,h=el.clientHeight;if(w<2||h<2)return;renderer.setSize(w,h,false);camera.aspect=w/h;camera.updateProjectionMatrix();schedule();};
    const hint=document.createElement('div');hint.className='smtc-3d-controls';
    const prev=document.createElement('button'),next=document.createElement('button'),reset=document.createElement('button');
    prev.type=next.type=reset.type='button';prev.textContent='‹';next.textContent='›';reset.textContent='Reset';
    prev.setAttribute('aria-label','Rotate bus left');next.setAttribute('aria-label','Rotate bus right');
    const label=document.createElement('span');label.textContent='Drag to rotate';
    hint.append(prev,label,next,reset);
    prev.onclick=()=>{angle-=Math.PI/8;schedule();};next.onclick=()=>{angle+=Math.PI/8;schedule();};reset.onclick=()=>{angle=.78;schedule();};
    let pointer=null,startX=0,startY=0,lastX=0,dragging=false;
    canvas.addEventListener('pointerdown',e=>{if(e.button!==0)return;pointer=e.pointerId;startX=lastX=e.clientX;startY=e.clientY;dragging=false;});
    canvas.addEventListener('pointermove',e=>{if(e.pointerId!==pointer)return;
      const dx=e.clientX-startX,dy=e.clientY-startY;
      if(!dragging){if(Math.abs(dy)>Math.abs(dx)+8){pointer=null;return;}if(Math.abs(dx)<6)return;dragging=true;canvas.setPointerCapture(e.pointerId);}
      angle-=(e.clientX-lastX)*.012;lastX=e.clientX;schedule();
    });
    const end=()=>{pointer=null;dragging=false;};canvas.addEventListener('pointerup',end);canvas.addEventListener('pointercancel',end);
    canvas.addEventListener('keydown',e=>{if(!['ArrowLeft','ArrowRight','Home'].includes(e.key))return;e.preventDefault();angle=e.key==='Home'?.78:angle+(e.key==='ArrowLeft'?-1:1)*Math.PI/12;schedule();});
    el.replaceChildren(canvas);el.classList.add('smtc-3d-ready');host.classList.add('smtc-3d-host');host.append(hint);
    el.removeAttribute('aria-hidden');host.removeAttribute('aria-hidden');el.dataset.busViewer='ready';
    const resize=new ResizeObserver(size);resize.observe(el);size();
    const intersection=new IntersectionObserver(entries=>{visible=entries[0].isIntersecting;if(visible)schedule();});intersection.observe(el);
    canvas.addEventListener('webglcontextlost',e=>{e.preventDefault();el.classList.remove('smtc-3d-ready');canvas.hidden=true;hint.hidden=true;});
    canvas.addEventListener('webglcontextrestored',()=>{canvas.hidden=false;hint.hidden=false;el.classList.add('smtc-3d-ready');size();});
    window.addEventListener('pagehide',()=>{disposed=true;cancelAnimationFrame(frame);resize.disconnect();intersection.disconnect();scene.traverse(o=>{o.geometry?.dispose();if(o.material){for(const m of [].concat(o.material)){m.map?.dispose();m.dispose();}}});renderer.dispose();},{once:true});
  } catch(error) {renderer?.dispose();el.dataset.busViewer='fallback';console.warn('SMTC 3D viewer unavailable; keeping the existing bus image.',error);}
}

if(document.querySelector('body.guest-ui,body.passenger-ui,body.admin-ui')) {
  document.querySelectorAll('.hero .hero-bus').forEach(el=>{
    const observer=new IntersectionObserver(entries=>{if(entries.some(x=>x.isIntersecting)){observer.disconnect();enhance(el);}},{rootMargin:'100px'});observer.observe(el);
  });
}
