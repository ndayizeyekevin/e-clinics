  <!-- FOOTER -->
  <footer id="footer" class="bg-primary text-white m-0">
    &copy; <?php echo date('Y'); ?> DAMS. All rights reserved.
  </footer>
</div> <!-- end of main-wrapper -->
<div class="customizer">
  <button id="customizerToggle">
    <i class="fa fa-gear text-primary"></i>
  </button>

  <!-- your panel here -->
  <div id="customizerPanel" class="customizer-panel">
    <!-- … -->
  </div>
</div>

<!-- CUSTOMIZER PANEL -->
<div id="app-customizer">
  <ul class="nav nav-tabs" id="customizerTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <input type="radio" name="customizerTab" id="menubarTab" value="menubar" checked hidden>
      <label class="nav-link active" for="menubarTab" data-bs-target="#customizerMenubar" data-bs-toggle="tab" role="tab">
        Menubar
      </label>
    </li>
    <li class="nav-item" role="presentation">
      <input type="radio" name="customizerTab" id="headerTab" value="header" hidden>
      <label class="nav-link" for="headerTab" data-bs-target="#customizerHeader" data-bs-toggle="tab" role="tab">
        Header
      </label>
    </li>
  </ul>
  <div class="tab-content border border-top-0 p-3">
    <!-- Menubar Customization -->
    <div class="tab-pane fade show active" id="customizerMenubar" role="tabpanel">
      <div class="mb-3">
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" id="foldMenubarSwitch">
          <label class="form-check-label" for="foldMenubarSwitch">Fold Menubar</label>
        </div>
      </div>
      <div class="mb-2">Menubar Color:</div>
      <div class="color-radio">
        <label><input type="radio" name="menubarColor" value="bg-primary"> Primary</label>
        <label><input type="radio" name="menubarColor" value="bg-secondary"> Secondary</label>
        <label><input type="radio" name="menubarColor" value="bg-success"> Success</label>
        <label><input type="radio" name="menubarColor" value="bg-danger"> Danger</label>
        <label><input type="radio" name="menubarColor" value="bg-light"> Light</label>
        <label><input type="radio" name="menubarColor" value="bg-dark" checked> Dark</label>
      </div>
    </div>
    <!-- Header Customization -->
    <div class="tab-pane fade" id="customizerHeader" role="tabpanel">
      <div class="mb-2">Header Color:</div>
      <div class="color-radio">
        <label><input type="radio" name="headerColor" value="bg-primary" checked> Primary</label>
        <label><input type="radio" name="headerColor" value="bg-secondary"> Secondary</label>
        <label><input type="radio" name="headerColor" value="bg-success"> Success</label>
        <label><input type="radio" name="headerColor" value="bg-danger"> Danger</label>
        <label><input type="radio" name="headerColor" value="bg-warning"> Warning</label>
        <label><input type="radio" name="headerColor" value="bg-info"> Info</label>
        <label><input type="radio" name="headerColor" value="bg-light"> Light</label>
        <label><input type="radio" name="headerColor" value="bg-dark"> Dark</label>
      </div>
    </div>
  </div>
</div>

<!-- Page Spinner -->
<div id="pageSpinner" class="d-none position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 justify-content-center align-items-center text-info" style="z-index: 9999;">
  <div class="text-info" role="status" style="font-size: 1rem !important;">
    <i class="fas fa-spinner fa-spin fa-3x text-info me-2"
    ></i> 
  </div>
  <span class="fs-4">Processing... Please wait...</span>
</div>

<!-- Scroll to Top Button -->
<div id="scrollToTopBtn" title="Go to top"><i class="fas fa-chevron-up"></i></div>

<!-- Jquery -->
<script src="/dams/assetss/js/jquery.min.js"></script>
<!-- Bootstrap5 Js -->
<script src="/dams/assetss/js/bootstrap.bundle.min.js"></script>
<!-- Popper JS -->
<!-- <script src="/dams/assetss/js/popper.min.js"></script> -->

<!-- DataTables JS -->
<script src="/dams/assetss/js/jquery.dataTables.min.js"></script>
<script src="/dams/assetss/js/dataTables.bootstrap5.min.js"></script>
<!-- Chart.js -->
<script src="/dams/assetss/js/chart.umd.min.js"></script>
<!-- SweetAlert2 JS -->
<script src="/dams/assetss/js/sweetalert2.all.min.js"></script>

<script>
  // Changing menu icon 
  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.sidebar-link.main-link').forEach(link => {
      link.addEventListener('click', function(e) {
        e.preventDefault();

        const parent = link.closest('.menu-item');
        const myIcon = link.querySelector('.toggle-icon');

        // 1) Close *all* other menus + reset their icons
        document.querySelectorAll('.menu-item').forEach(item => {
          if (item !== parent) {
            item.classList.remove('active');
            const icon = item.querySelector('.toggle-icon');
            if (icon) {
              icon.classList.remove('fa-chevron-down');
              icon.classList.add('fa-chevron-right');
            }
          }
        });

        // 2) Toggle *this* menu open/closed
        const opening = parent.classList.contains('active');
        parent.classList.toggle('active', opening);

        // 3) Update *this* icon based on new state
        if (myIcon) {
          if (opening) {
            // alert(myIcon.classList);
            myIcon.classList.remove('fa-chevron-right');
            myIcon.classList.add('fa-chevron-down');
          } else {
            // alert(myIcon.classList);
            myIcon.classList.remove('fa-chevron-down');
            myIcon.classList.add('fa-chevron-right');
          }
        }
      });
    });
  });



  // Get references to elements
  const sidebar = document.getElementById('sidebar');
  const mainWrapper = document.getElementById('main-wrapper');
  const header = document.getElementById('header');
  const footer = document.getElementById('footer');
  const foldBtn = document.getElementById('sidebarFoldBtn');
  const foldMenubarSwitch = document.getElementById('foldMenubarSwitch');
  const customizerToggle = document.getElementById('customizerToggle');
  const appCustomizer = document.getElementById('app-customizer');

  // Toggle folded state via button
  foldBtn.addEventListener('click', function(e) {
    e.preventDefault();
    sidebar.classList.toggle('folded');
    mainWrapper.classList.toggle('folded');
    header.classList.toggle('folded');
    footer.classList.toggle('folded');
  });

  // Sidebar Toggle for small screens
  const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
  if (sidebarToggleBtn) {
    sidebarToggleBtn.addEventListener('click', function() {
      sidebar.classList.remove('show');
    });
  }
  document.querySelector('.navbar-toggler').addEventListener('click', function() {
    sidebar.classList.toggle('show');
  });

  // Customizer Toggle
  customizerToggle.addEventListener('click', function() {
    appCustomizer.classList.toggle('open');
  });

  // Fold Menubar Switch in Customizer
  foldMenubarSwitch.addEventListener('change', function() {
    if (this.checked) {
      sidebar.classList.add('folded');
      mainWrapper.classList.add('folded');
      header.classList.add('folded');
      footer.classList.add('folded');
    } else {
      sidebar.classList.remove('folded');
      mainWrapper.classList.remove('folded');
      header.classList.remove('folded');
      footer.classList.remove('folded');
    }
  });

 

      // Toggle inline submenu on click in unfolded mode
      document.querySelectorAll('.menu-item > .main-link').forEach(link => {
      link.addEventListener('click', function(e) {
        if (!sidebar.classList.contains('folded')) {
          const parent = this.parentElement;
          if (parent.querySelector('.inline-submenu')) {
            e.preventDefault();
            parent.classList.toggle('active');
          }
        }
      });
    });
    
    document.querySelectorAll('.menu-item').forEach(item => {
  const popout = item.querySelector('.hover-menu');

  if (popout) {
    popout.style.display = 'none';
    popout.style.position = 'fixed';
    popout.style.backgroundColor = '#3aa';
    popout.style.border = '1px solid #ccc';
    popout.style.color = '#000';
    popout.style.boxShadow = '0 0 10px rgba(0,0,0,0.1)';
    popout.style.padding = '0.5rem 0';  // ← top/bottom only
    // popout.style.borderRadius = '4px';
    popout.style.zIndex = '10000';
    document.body.appendChild(popout);

    // Hide popout initially
    popout.style.display = 'none';

    item.addEventListener('mouseenter', function () {
      if (sidebar.classList.contains('folded')) {
        const rect = item.getBoundingClientRect();
        popout.style.top = rect.top + 'px';
        popout.style.left = (rect.right + 0) + 'px';
        popout.style.display = 'block';
      }
    });

    // Mouse leave logic for both item and popout
    item.addEventListener('mouseleave', function (e) {
      // Use timeout to handle quick mouseover to popout
      setTimeout(() => {
        if (!popout.matches(':hover') && !item.matches(':hover')) {
          popout.style.display = 'none';
        }
      }, 10);
    });

    popout.addEventListener('mouseleave', function () {
      setTimeout(() => {
        if (!item.matches(':hover') && !popout.matches(':hover')) {
          popout.style.display = 'none';
        }
      }, 10);
    });
  }
});

    

  // Menubar Color Radio Buttons with localStorage
  const menubarRadios = document.getElementsByName('menubarColor');
  const menubarLightTextBg = ['bg-primary','bg-secondary','bg-success','bg-danger','bg-dark'];
  const menubarDarkTextBg = ['bg-warning','bg-info','bg-light'];
  menubarRadios.forEach(radio => {
    radio.addEventListener('change', function() {
      // Save preference in localStorage
      localStorage.setItem('menubarColor', this.value);

      // Apply new menubar color
      sidebar.classList.remove('bg-primary','bg-secondary','bg-success','bg-danger',
                                  'bg-warning','bg-info','bg-light','bg-dark');
      sidebar.classList.add(this.value);
      sidebar.classList.remove('text-white','text-dark');
      if (menubarLightTextBg.includes(this.value)) {
        sidebar.classList.add('text-white');
      } else if (menubarDarkTextBg.includes(this.value)) {
        sidebar.classList.add('text-dark');
      }
    });
  });

  // Header & Footer Color Radio Buttons with localStorage
  const headerRadios = document.getElementsByName('headerColor');
  const headerDarkTextColors = ['bg-warning','bg-info','bg-light'];
  const headerLightTextColors = ['bg-primary','bg-secondary','bg-success','bg-danger','bg-dark'];
  headerRadios.forEach(radio => {
    radio.addEventListener('change', function() {
      // Save preference in localStorage
      localStorage.setItem('headerColor', this.value);

      // Apply new header and footer colors
      header.classList.remove('bg-primary','bg-secondary','bg-success','bg-danger',
                                'bg-warning','bg-info','bg-light','bg-dark');
      footer.classList.remove('bg-primary','bg-secondary','bg-success','bg-danger',
                                'bg-warning','bg-info','bg-light','bg-dark');
      header.classList.add(this.value);
      footer.classList.add(this.value);
      header.classList.remove('text-white','text-dark','navbar-light','navbar-dark');
      footer.classList.remove('text-white','text-dark');
      if (headerDarkTextColors.includes(this.value)) {
        header.classList.add('text-dark','navbar-light');
        footer.classList.add('text-dark');
      } else if (headerLightTextColors.includes(this.value)) {
        header.classList.add('text-white','navbar-dark');
        footer.classList.add('text-white');
      }
    });
  });

  // On page load, reapply stored settings from localStorage
  document.addEventListener("DOMContentLoaded", function() {
    // Reapply Header Color
    const storedHeaderColor = localStorage.getItem('headerColor');
    if (storedHeaderColor) {
      header.classList.remove('bg-primary','bg-secondary','bg-success','bg-danger',
                               'bg-warning','bg-info','bg-light','bg-dark');
      footer.classList.remove('bg-primary','bg-secondary','bg-success','bg-danger',
                               'bg-warning','bg-info','bg-light','bg-dark');
      header.classList.add(storedHeaderColor);
      footer.classList.add(storedHeaderColor);
      if (['bg-light', 'bg-warning', 'bg-info'].includes(storedHeaderColor)) {
        header.classList.remove('text-light', 'text-white', 'navbar-dark');
        footer.classList.remove('text-light', 'text-white', 'navbar-dark');
        header.classList.add('text-dark');
        footer.classList.add('text-dark');
        // alert(header.classList); //Displaying the header classes
      } 
      // Mark radio as checked
      const headerRadio = document.querySelector('input[name="headerColor"][value="'+storedHeaderColor+'"]');
      if (headerRadio) headerRadio.checked = true;
    }

    // Reapply Menubar Color
    const storedMenubarColor = localStorage.getItem('menubarColor');
    if (storedMenubarColor) {
      sidebar.classList.remove('bg-primary','bg-secondary','bg-success','bg-danger',
                                  'bg-warning','bg-info','bg-light','bg-dark');
      sidebar.classList.add(storedMenubarColor);
      if (storedMenubarColor == 'bg-light'){
      sidebar.classList.add('text-dark');
      }
      // Mark radio as checked
      const menubarRadio = document.querySelector('input[name="menubarColor"][value="'+storedMenubarColor+'"]');
      if (menubarRadio) menubarRadio.checked = true;
    }
  });


  // Active link styles
  


</script>
