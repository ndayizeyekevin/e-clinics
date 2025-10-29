<!-- CUSTOMIZER GEAR ICON -->
<button id="customizerToggle"><i class="fa fa-gear"></i></button>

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
        <label><input type="radio" name="menubarColor" value="bg-warning"> Warning</label>
        <label><input type="radio" name="menubarColor" value="bg-info"> Info</label>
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