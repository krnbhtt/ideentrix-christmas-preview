var canvas = document.getElementById("ornament");
if (canvas) {
  var reduce = document.documentElement.classList.contains("reduce-motion");
  var paused = reduce || document.documentElement.classList.contains("motion-paused");
  var visible = true;
  var frameId = 0;

  import("https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js").then(function (THREE) {
    var renderer;
    try {
      renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: true });
    } catch (error) {
      canvas.remove();
      return;
    }
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.5));
    renderer.setSize(150, 150, false);
    if (THREE.SRGBColorSpace) renderer.outputColorSpace = THREE.SRGBColorSpace;

    var scene = new THREE.Scene();
    var camera = new THREE.PerspectiveCamera(35, 1, 0.1, 20);
    camera.position.set(0, 0.35, 4.4);

    var wrapMat = new THREE.MeshStandardMaterial({ color: 0xc62828, roughness: 0.45, metalness: 0.08 });
    var goldMat = new THREE.MeshStandardMaterial({ color: 0xf0c14a, roughness: 0.28, metalness: 0.65 });
    var group = new THREE.Group();
    var box = new THREE.Mesh(new THREE.BoxGeometry(1.35, 1.05, 1.35), wrapMat);
    var lid = new THREE.Mesh(new THREE.BoxGeometry(1.5, 0.26, 1.5), wrapMat);
    lid.position.y = 0.66;
    var ribbonA = new THREE.Mesh(new THREE.BoxGeometry(0.24, 1.12, 1.38), goldMat);
    var ribbonB = new THREE.Mesh(new THREE.BoxGeometry(1.38, 1.12, 0.24), goldMat);
    var bow = new THREE.Mesh(new THREE.SphereGeometry(0.2, 16, 12), goldMat);
    bow.position.y = 0.9;
    group.add(box, lid, ribbonA, ribbonB, bow);
    scene.add(group);

    scene.add(new THREE.AmbientLight(0xfff4e5, 0.7));
    var key = new THREE.DirectionalLight(0xfff0d0, 1.35);
    key.position.set(3, 4, 5);
    scene.add(key);
    var rim = new THREE.PointLight(0x9eb6ff, 0.7);
    rim.position.set(-3, 1, -2);
    scene.add(rim);

    function render(time) {
      var t = (time || 0) / 1000;
      if (!paused) {
        group.rotation.y = t * 0.6;
        group.rotation.x = Math.sin(t * 0.8) * 0.12;
        group.position.y = Math.sin(t * 1.2) * 0.08;
      }
      renderer.render(scene, camera);
    }

    function loop(time) {
      if (paused || !visible || document.hidden) {
        frameId = 0;
        render(time);
        return;
      }
      render(time);
      frameId = requestAnimationFrame(loop);
    }

    function kick() {
      if (frameId) return;
      frameId = requestAnimationFrame(loop);
    }

    render(0);
    if (!paused) kick();

    window.addEventListener("motion-toggle", function (event) {
      paused = Boolean(event.detail && event.detail.paused);
      if (!paused) kick();
    });
    document.addEventListener("visibilitychange", function () {
      if (!document.hidden && !paused && visible) kick();
    });

    if ("IntersectionObserver" in window) {
      var observer = new IntersectionObserver(function (entries) {
        visible = entries[entries.length - 1].isIntersecting;
        if (visible && !paused) kick();
      }, { rootMargin: "80px" });
      observer.observe(canvas);
    }
  }).catch(function () {
    canvas.remove();
  });
}
