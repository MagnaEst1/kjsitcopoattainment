<style>
#ese-global-footer {
  width: 100%;
}

.ese-footer-shell {
  display: flex;
  flex-direction: row;
  justify-content: space-between;
  align-items: center;
  padding: 20px;
  background-color: #00397a;
  color: white;
}

.ese-footer-left {
  margin-right: 20px;
}

.ese-footer-center {
  text-align: center;
}

.ese-footer-right {
  text-align: right;
}

#ese-global-footer.ese-foot--fixed {
  position: fixed;
  left: 0;
  right: 0;
  bottom: 0;
  z-index: 999;
}

@media only screen and (max-width: 900px) {
  .ese-footer-shell {
    flex-direction: column;
    text-align: center;
    gap: 12px;
  }

  .ese-footer-left,
  .ese-footer-right {
    margin-right: 0;
    text-align: center;
  }
}
</style>
<footer id="ese-global-footer">
  <div class="ese-footer-shell">
    <div class="ese-footer-left">
      <img src="kjsieit-logowhite.svg" alt="Logo" itemprop="logo" />
       </div>
    <div class="ese-footer-center">
      <h3 itemprop="name" style="font-size: 1rem;" class="p-name">Guided by:- Dr. Namrata Ansari, Dean Academics<br> Dr. Aarti Sahitya, Faculty COMPS</h3>
      <h3 itemprop="name" style="font-size: 1rem;" class="p-name">Project Made by:- Chaitanya Katkar Soham Kadam Nayan Dodia Bhavesh Khadke</h3>
    </div>
    <div class="ese-footer-right">
    <h3 itemprop="name" style="font-size: 1rem;" class="p-name">Department of EXTC</h3>  <h3 itemprop="name" style="font-size: 1rem;" class="p-name">and COMPS</h3>
   <h3 itemprop="name" style="font-size: 1rem;" class="p-name">&copy; Copyright 2024  All rights reserved.</h3>
    </div>
  </div>
</footer>
<script>
(function () {
  var footer = document.getElementById('ese-global-footer');
  if (!footer) {
    return;
  }

  if (footer.parentElement !== document.body) {
    document.body.appendChild(footer);
  }

  function stickFooter() {
    footer.classList.remove('ese-foot--fixed');
    document.body.style.paddingBottom = '0px';

    var pageHeight = document.documentElement.scrollHeight;
    var viewportHeight = window.innerHeight;

    if (pageHeight <= viewportHeight) {
      footer.classList.add('ese-foot--fixed');
      document.body.style.paddingBottom = footer.offsetHeight + 'px';
    }
  }

  window.addEventListener('load', stickFooter);
  window.addEventListener('resize', stickFooter);
  if (window.ResizeObserver) {
    var ro = new ResizeObserver(stickFooter);
    ro.observe(document.body);
  }
  setTimeout(stickFooter, 0);
})();
</script>