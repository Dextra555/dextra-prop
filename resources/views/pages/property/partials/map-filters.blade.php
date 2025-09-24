<!-- Modern Filter Panel - Complete Integration -->
{{ html()->form('GET', url('/properties/map-data'))
  ->attributes(['class' => 'modern-filter-panel compact', 'id' => 'map-filter-form', 'name' => 'map-filter-form'])->open() }}

  <!-- Top Row: Location Search with Radius -->
  <div class="filter-top-row">
    <div class="location-search-group">
      <div class="radius-control">
        <label class="radius-label">Radius: <span id="radius-value">10 km</span></label>
        <input type="range" id="search-radius" name="radius" class="radius-slider" min="1" max="50" value="10">
      </div>
    </div>
    
    <div class="view-controls">
      <button type="button" id="prev-page" class="nav-btn" title="Previous">
        <i class="fa fa-chevron-left"></i> <span class="btn-text">Prev</span>
      </button>
      <button type="button" id="next-page" class="nav-btn" title="Next">
        <span class="btn-text">Next</span> <i class="fa fa-chevron-right"></i>
      </button>
    </div>
  </div>

  <!-- Purpose Tabs Row -->
  <div class="purpose-tabs-row">
  
    <div class="purpose-tabs">
      <div class="location-input-container">
        <i class="fa fa-map-marker location-icon"></i>
        <input type="text" name="search_text" id="location-search" class="location-input" 
               placeholder="{{trans('words.search_by_title')}}" 
               value="@if(isset($_GET['search_text'])){{$_GET['search_text']}}@endif" autocomplete="off">
        <button type="button" id="use-gps" class="gps-button" title="My Location">
          <i class="fa fa-crosshairs"></i>
        </button>
      </div>
    </div>
      <button type="button" class="purpose-tab @if(!isset($_GET['purpose']) || $_GET['purpose'] == 'Sale') active @endif" data-purpose="Sale">
        <span class="tab-text">{{trans('words.sale')}}</span>
      </button>
      <button type="button" class="purpose-tab @if(isset($_GET['purpose']) && $_GET['purpose'] == 'Rent') active @endif" data-purpose="Rent">
        <span class="tab-text">{{trans('words.rent')}}</span>
      </button>
    
    
    <input type="hidden" name="purpose" id="purpose-input" value="@if(isset($_GET['purpose'])){{$_GET['purpose']}}@else Sale @endif">
  </div>

  <!-- Filter Dropdowns Row -->
  <div class="filter-dropdowns-row">
    <div class="filter-grid">
      <select name="type_id" id="map-property-type" class="filter-select">
        <option value="">{{trans('words.type')}}</option>
        @foreach(\App\Type::where('status', 1)->orderby('type_name')->get() as $type_data)
          <option value="{{$type_data->id}}" @if(isset($_GET['type_id']) && $_GET['type_id'] == $type_data->id) selected @endif>
            {{$type_data->type_name}}
          </option>
        @endforeach
      </select>
      
      <select name="location_id" id="filter-location" class="filter-select">
        <option value="">{{trans('words.location')}}</option>
        @foreach(\App\Location::where('status', 1)->orderby('name')->get() as $location_data)
          <option value="{{$location_data->id}}" @if(isset($_GET['location_id']) && $_GET['location_id'] == $location_data->id) selected @endif>
            {{$location_data->name}}
          </option>
        @endforeach
      </select>
      
      <select name="bedrooms" id="map-bedrooms" class="filter-select">
        <option value="">{{trans('words.bedrooms')}} : Any</option>
        <option value="1" @if(isset($_GET['bedrooms']) && $_GET['bedrooms'] == '1') selected @endif>1</option>
        <option value="2" @if(isset($_GET['bedrooms']) && $_GET['bedrooms'] == '2') selected @endif>2</option>
        <option value="3" @if(isset($_GET['bedrooms']) && $_GET['bedrooms'] == '3') selected @endif>3</option>
        <option value="4" @if(isset($_GET['bedrooms']) && $_GET['bedrooms'] == '4') selected @endif>4+</option>
      </select>

      <select name="bathrooms" id="map-bathrooms" class="filter-select">
        <option value="">{{trans('words.bathrooms')}} : Any</option>
        <option value="1" @if(isset($_GET['bathrooms']) && $_GET['bathrooms'] == '1') selected @endif>1</option>
        <option value="2" @if(isset($_GET['bathrooms']) && $_GET['bathrooms'] == '2') selected @endif>2</option>
        <option value="3" @if(isset($_GET['bathrooms']) && $_GET['bathrooms'] == '3') selected @endif>3</option>
        <option value="4" @if(isset($_GET['bathrooms']) && $_GET['bathrooms'] == '4') selected @endif>4+</option>
      </select>

      <select name="furnishing" id="filter-furnishing" class="filter-select">
        <option value="">{{trans('words.furnishing')}} : Any</option>
        <option value="Unfurnished" @if(isset($_GET['furnishing']) && $_GET['furnishing'] == "Unfurnished") selected @endif>Unfurnished</option>
        <option value="Semi-Furnished" @if(isset($_GET['furnishing']) && $_GET['furnishing'] == "Semi-Furnished") selected @endif>Semi-Furnished</option>
        <option value="Furnished" @if(isset($_GET['furnishing']) && $_GET['furnishing'] == "Furnished") selected @endif>Furnished</option>
      </select>
      
      <select name="verified" id="filter-verified" class="filter-select">
        <option value="">{{trans('words.verified_status')}}</option>
        <option value="NO" @if(isset($_GET['verified']) && $_GET['verified'] == "NO") selected @endif>{{trans('words.non_verified_properties')}}</option>
        <option value="YES" @if(isset($_GET['verified']) && $_GET['verified'] == "YES") selected @endif>{{trans('words.verified_properties')}}</option>
      </select>
      
      <button type="button" id="more-search-options" class="more-options-btn">
        <span class="btn-text">More Options</span>
        <i class="fa fa-chevron-down"></i>
      </button>
    </div>
  </div>

  <!-- Hidden Advanced Filters -->
  <div id="advanced-filters" class="advanced-filters" style="display: none;">
    <div class="advanced-grid">
      <!-- Price Range -->
      <div class="filter-price-range">
        <div class="filter-title mb-2">
          <label for="price_range">{{trans('words.price_range')}}:</label>
          <span>
            <input type="text" id="price_range" name="price_range" value="@if(isset($_GET['price_range'])){{$_GET['price_range']}}@endif" readonly>
          </span>
        </div>
        <div id="price_range_slider" class="price-range mb-3"></div>
      </div>

      <div class="filter-actions">
        <button type="submit" class="apply-filters-btn">
          <i class="fa fa-search"></i> {{trans('words.search_property')}}
        </button>
        <button type="button" id="reset-filters" class="reset-btn">
          <i class="fa fa-refresh"></i> Reset All
        </button>
      </div>
    </div>
  </div>

{{ html()->form()->close() }}
