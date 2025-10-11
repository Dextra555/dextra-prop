<!-- Property List Section -->
<div class="property-list-section">
  <div class="list-header">
    <h6>Properties <span id="list-count">(0)</span></h6>
  </div>
  
  <div id="property-list-container" class="property-list-container">
    <!-- Property list items will be populated here -->
    <div class="empty-state" id="empty-state" style="display: none;">
      <div class="empty-icon">
        <i class="fa fa-search"></i>
      </div>
      <h4>No Properties Found</h4>
      <p>Try adjusting your filters or search criteria</p>
      <button id="reset-filters-list" class="btn btn-primary">Reset Filters</button>
    </div>
  </div>
  
  <!-- Load More Button -->
  <div class="load-more-section" id="load-more-section" style="display: none;">
    <button id="load-more-btn" class="btn btn-outline-primary btn-block">
      <i class="fa fa-plus"></i> Load More Properties
    </button>
  </div>
  
  <!-- Pagination Info -->
  <div class="pagination-info" id="pagination-info">
    <small class="text-muted">Showing <span id="showing-count">0</span> of <span id="total-count">0</span> properties</small>
  </div>
</div>

<!-- Favorites Panel (Collapsible) -->
<div class="favorites-panel" id="favorites-panel">
  <div class="panel-header">
    <h5>
      <i class="fa fa-heart"></i> Favorites 
      <span id="favorites-count" class="badge badge-danger">0</span>
    </h5>
    <button id="toggle-favorites" class="btn btn-sm btn-outline-secondary">
      <i class="fa fa-chevron-up"></i>
    </button>
  </div>
  <div class="favorites-content" id="favorites-content">
    <div id="favorites-list" class="favorites-list">
      <!-- Favorite properties will be populated here -->
    </div>
    <div class="favorites-actions">
      <button id="compare-favorites" class="btn btn-sm btn-primary" disabled>
        <i class="fa fa-balance-scale"></i> Compare Selected
      </button>
      <button id="clear-favorites" class="btn btn-sm btn-outline-danger">
        <i class="fa fa-trash"></i> Clear All
      </button>
    </div>
  </div>
</div>
<?php /**PATH /home/dextragr/public_html/realestate.dextragroups.com/resources/views/pages/property/partials/property-list.blade.php ENDPATH**/ ?>