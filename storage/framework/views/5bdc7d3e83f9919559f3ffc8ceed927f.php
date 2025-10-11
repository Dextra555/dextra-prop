

<?php $__env->startSection('head_title', trans('words.property_text').' - '.getcong('site_name') ); ?>

<?php $__env->startSection('head_url', Request::url()); ?>

<?php $__env->startSection('content'); ?>


  <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "ItemList",
        "name": "<?php echo e(trans('words.property_text')); ?>",
        "description": "",
        "itemListElement": [
          <?php $i = 1; ?> 
          <?php $__currentLoopData = $property_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>            
            <?php
              $separator = ',';
              if($i == count($property_list)){
                $separator = '';
                }
            $i++;
          ?>

              {
                  "@type": "ListItem",                  
                  "name": "<?php echo e(stripslashes($property_data->title)); ?>",
                  "image": "<?php echo e(\URL::to('/'.$property_data->image)); ?>",
                  "position": "<?php echo e($i); ?>",                  
                  "url": "<?php echo e(URL::to('properties/'.$property_data->slug.'/'.$property_data->id)); ?>",
                  "telephone": "",
                  "priceCurrency": "<?php echo e(getcong('currency_code')); ?>",
                  "price": "<?php echo e($property_data->price); ?>",
                  "address": {
                    "@type": "PostalAddress",
                    "streetAddress": "<?php echo e(stripslashes($property_data->address)); ?>",
                    "addressLocality": "<?php echo e(isset($property_data->locations->name)?$property_data->locations->name:''); ?>",
                    "postalCode": "",
                    "addressCountry": ""
                  }  
                   
            }<?php echo e($separator); ?>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                 
        ]
    }
  </script>

  <!-- Map Section -->
  <div class="fullscreen-map-container">
    <div id="homeMap" class="fullscreen-map"></div>
  </div>
  <!--Map section ends-->

   <!-- Horizontal Filter Section -->
  <div class="container-fluid px-0">
    <div class="row">
      <div class="col-12">
        <?php echo $__env->make("pages.map_filter_horizontal", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
    </div>
  </div>

  <!--Listing Filter starts-->
  <div class="filter-wrapper style1 pt-30 pb-30">
    <div class="container">
      <div class="row">
        <div class="col-xl-4 col-lg-4"> 
            <?php echo $__env->make("pages.sidebar_left", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div class="col-xl-8 col-lg-8">
          <div class="sidebar-content-right">
            <div class="showing-listing-block">
              <div class="row align-items-center">
                <div class="col-lg-6 col-sm-6 col-12">
                  <div class="item-element res-box text-left sm-left">
                    <p><?php echo e(trans('words.showing')); ?> <span><?php echo e($property_list->firstItem()); ?>-<?php echo e($property_list->lastItem()); ?></span> <?php echo e(trans('words.of')); ?> <span><?php echo e($property_list->total()); ?></span> <?php echo e(trans('words.property_text')); ?></p>
                  </div>
                </div>
                <div class="col-lg-4 col-sm-4 col-12">
                  <select class="vfx_hero_form_area_input form-control vfx-custom-select-area" id="sort_by">
                    <option value="?sort_by=New" <?php if(isset($_GET['sort_by']) && $_GET['sort_by']=='New' ): ?> selected <?php endif; ?>><?php echo e(trans('words.sort_by_new')); ?></option>
                    <option value="?sort_by=Old" <?php if(isset($_GET['sort_by']) && $_GET['sort_by']=='Old' ): ?> selected <?php endif; ?>><?php echo e(trans('words.sort_by_old')); ?></option>						 
                    <option value="?sort_by=High" <?php if(isset($_GET['sort_by']) && $_GET['sort_by']=='High' ): ?> selected <?php endif; ?>><?php echo e(trans('words.sort_by_price_high_low')); ?></option>
                    <option value="?sort_by=Low" <?php if(isset($_GET['sort_by']) && $_GET['sort_by']=='Low' ): ?> selected <?php endif; ?>><?php echo e(trans('words.sort_by_price_low_high')); ?></option>
                  </select>
				        </div>
                <div class="col-lg-2 col-sm-2 col-12">
                  <div class="item-view-mode res-box"> 
                    <ul class="nav item-filter-list" role="tablist">
                      <!--<li><a data-toggle="tab" href="#grid-view" title="view"><i class="fa fa-th"></i></a></li>-->
                      <li><a class="active" data-toggle="tab" href="#list-view" title="view"><i class="fa fa-list"></i></a></li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <div class="item-wrapper pt-20">
              <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade property-grid" id="grid-view">
                  <div class="row">
                  <?php $__currentLoopData = $property_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <div class="col-lg-6 col-md-6 col-sm-12 mb-4">
                      <div class="modern-property-card">
                        <div class="property-image-container">
                          <a href="<?php echo e(URL::to('properties/'.$property_data->slug.'/'.$property_data->id)); ?>" title="<?php echo e(stripslashes($property_data->title)); ?>">
                            <img src="<?php echo e(\URL::to('/'.$property_data->image)); ?>" alt="<?php echo e(stripslashes($property_data->title)); ?>" class="property-image">
                            <div class="image-overlay"></div>
                          </a>
                          
                          <!-- Property Badges -->
                          <div class="property-badges">
                            <?php if($property_data->purpose=='Rent'): ?>
                            <span class="badge badge-rent"><?php echo e(trans('words.rent')); ?></span>
                            <?php else: ?>
                            <span class="badge badge-sale"><?php echo e(trans('words.sale')); ?></span>
                            <?php endif; ?>
                            <?php if($property_data->verified=='YES'): ?>
                            <span class="badge badge-verified" data-toggle="tooltip" data-placement="top" title="<?php echo e(trans('words.verified')); ?>">
                              <i class="fa fa-check"></i> Verified
                            </span>
                            <?php endif; ?>
                          </div>

                          <!-- Favorite Button -->
                          <div class="favorite-btn-container">
                            <?php if(check_favourite("Property",$property_data->id,isset(Auth::user()->id)?Auth::user()->id:"")): ?>
                            <button class="favorite-btn active favourite_property favourite_title_id<?php echo e($property_data->id); ?>" data-id="<?php echo e($property_data->id); ?>" data-toggle="tooltip" data-placement="top" title="Remove from Favourites">
                              <i class="fa fa-heart favourite_icon_id<?php echo e($property_data->id); ?>"></i>
                            </button>
                            <?php else: ?>
                            <button class="favorite-btn favourite_property favourite_title_id<?php echo e($property_data->id); ?>" data-id="<?php echo e($property_data->id); ?>" data-toggle="tooltip" data-placement="top" title="Add to Favourites">
                              <i class="fa fa-heart-o favourite_icon_id<?php echo e($property_data->id); ?>"></i>
                            </button>
                            <?php endif; ?>
                          </div>

                          <!-- Price Tag -->
                          <div class="price-tag">
                            <?php echo e(html_entity_decode(getCurrencySymbols(getcong('currency_code')))); ?><?php echo e(number_format($property_data->price)); ?>

                          </div>
                        </div>

                        <div class="property-content">
                          <!-- Property Type -->
                          <div class="property-type" style="
                          display: flex; justify-content: space-between; width: 100%;"><span><?php echo e($property_data->types->type_name); ?></span>
                          <span>
                                <i class="fa fa-eye"></i> <?php echo e(post_views_count($property_data->id, 'Property') . ' views'); ?>

                            </span> </div> 
                          
                          <!-- Property Title -->
                          <h4 class="property-title">
                            <a href="<?php echo e(URL::to('properties/'.$property_data->slug.'/'.$property_data->id)); ?>" title="<?php echo e(stripslashes($property_data->title)); ?>">
                              <?php echo e(Str::limit(stripslashes($property_data->title),45)); ?>

                            </a>
                          </h4>
                          
                          <!-- Location -->
                          <div class="property-location">
                            <i class="fa fa-map-marker"></i>
                            <span>
                            <?php if(isset($property_data->locations->name) AND $property_data->locations->name!=""): ?>
                              <?php echo e($property_data->locations->name); ?>

                            <?php else: ?>
                              <?php echo e(Str::limit(stripslashes($property_data->address),40)); ?>

                            <?php endif; ?>
                            </span>
                            <!--<span>-->
                            <!--    <i class="fa fa-eye"></i> <?php echo e(post_views_count($property_data->id, 'Property') . ' views'); ?>-->
                            <!--</span>-->
                          </div>

                          <!-- Property Features -->
                          <?php if($property_data->bedrooms || $property_data->bathrooms || $property_data->area): ?>
                          <div class="property-features">
                            <?php if($property_data->bedrooms): ?>
                            <span class="feature-item">
                              <i class="fa fa-bed"></i> <?php echo e($property_data->bedrooms); ?> Beds
                            </span>
                            <?php endif; ?>
                            <?php if($property_data->bathrooms): ?>
                            <span class="feature-item">
                              <i class="fa fa-bath"></i> <?php echo e($property_data->bathrooms); ?> Baths
                            </span>
                            <?php endif; ?>
                            <?php if($property_data->area): ?>
                            <span class="feature-item">
                              <i class="fa fa-expand"></i> <?php echo e($property_data->area); ?> sqft
                            </span>
                            <?php endif; ?>
                          </div>
                          <?php endif; ?>

                          <!-- Agent Info -->
                          <div class="agent-info">
                            <a href="<?php echo e(URL::to('properties/owner/'.$property_data->user_id)); ?>" class="agent-link" title="View Agent Profile">
                              <div class="agent-avatar">
                                <?php if($property_data->users->user_image): ?>
                                <img src="<?php echo e(\URL::to('upload/'.$property_data->users->user_image)); ?>" alt="<?php echo e($property_data->users->name); ?>">
                                <?php else: ?>
                                <img src="<?php echo e(\URL::to('site_assets/images/user-default.jpg')); ?>" alt="<?php echo e($property_data->users->name); ?>">
                                <?php endif; ?>
                              </div>
                              <div class="agent-details">
                                <span class="agent-name"><?php echo e($property_data->users->name); ?></span>
                                <span class="agent-label">Listed by</span>
                              </div>
                            </a>
                          </div>
                        </div>
                      </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </div>
                </div>

                <div class="tab-pane fade show active property-list" id="list-view">

                <?php $__currentLoopData = $property_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <div class="modern-property-card-list mb-4">
                    <div class="row align-items-center">
                      <div class="col-md-5 col-sm-12">
                        <div class="property-image-container-list">
                          <a href="<?php echo e(URL::to('properties/'.$property_data->slug.'/'.$property_data->id)); ?>" title="<?php echo e(stripslashes($property_data->title)); ?>">
                            <img src="<?php echo e(\URL::to('/'.$property_data->image)); ?>" alt="<?php echo e(stripslashes($property_data->title)); ?>" class="property-image-list">
                            <!-- <div class="image-overlay-list"></div> -->
                          </a>
                          
                          <!-- Property Badges -->
                          <div class="property-badges-list">
                            <?php if($property_data->purpose=='Rent'): ?>
                            <span class="badge badge-rent"><?php echo e(trans('words.rent')); ?></span>
                            <?php else: ?>
                            <span class="badge badge-sale"><?php echo e(trans('words.sale')); ?></span>
                            <?php endif; ?>
                            <?php if($property_data->verified=='YES'): ?>
                            <span class="badge badge-verified" data-toggle="tooltip" data-placement="top" title="<?php echo e(trans('words.verified')); ?>">
                              <i class="fa fa-check"></i> Verified
                            </span>
                            <?php endif; ?>
                          </div>

                          <!-- Favorite Button -->
                          <div class="favorite-btn-container-list">
                            <?php if(check_favourite("Property",$property_data->id,isset(Auth::user()->id)?Auth::user()->id:"")): ?>
                            <button class="favorite-btn active favourite_property favourite_title_id<?php echo e($property_data->id); ?>" data-id="<?php echo e($property_data->id); ?>" data-toggle="tooltip" data-placement="top" title="Remove from Favourites">
                              <i class="fa fa-heart favourite_icon_id<?php echo e($property_data->id); ?>"></i>
                            </button>
                            <?php else: ?>
                            <button class="favorite-btn favourite_property favourite_title_id<?php echo e($property_data->id); ?>" data-id="<?php echo e($property_data->id); ?>" data-toggle="tooltip" data-placement="top" title="Add to Favourites">
                              <i class="fa fa-heart-o favourite_icon_id<?php echo e($property_data->id); ?>"></i>
                            </button>
                            <?php endif; ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-7 col-sm-12">
                        <div class="property-content-list">
                          <!-- Property Type & Price -->
                          <div class="property-header-list">
                            <div class="property-type-list"><?php echo e($property_data->types->type_name); ?></div>
                            <div class="price-tag-list">
                              <?php echo e(html_entity_decode(getCurrencySymbols(getcong('currency_code')))); ?><?php echo e(number_format($property_data->price)); ?>

                            </div>
                          </div>
                          
                          <!-- Property Title -->
                          <h4 class="property-title-list">
                            <a href="<?php echo e(URL::to('properties/'.$property_data->slug.'/'.$property_data->id)); ?>" title="<?php echo e(stripslashes($property_data->title)); ?>">
                              <?php echo e(Str::limit(stripslashes($property_data->title),60)); ?>

                            </a>
                          </h4>
                          
                          <!-- Location -->
                          <div class="property-location-list">
                            <i class="fa fa-map-marker"></i>
                            <span>
                            <?php if(isset($property_data->locations->name) AND $property_data->locations->name!=""): ?>
                              <?php echo e($property_data->locations->name); ?>

                            <?php else: ?>
                              <?php echo e(Str::limit(stripslashes($property_data->address),50)); ?>

                            <?php endif; ?>
                            </span>
                          </div>

                          <!-- Property Features -->
                          <?php if($property_data->bedrooms || $property_data->bathrooms || $property_data->area): ?>
                          <div class="property-features-list">
                            <?php if($property_data->bedrooms): ?>
                            <span class="feature-item-list">
                              <i class="fa fa-bed"></i> <?php echo e($property_data->bedrooms); ?> Beds
                            </span>
                            <?php endif; ?>
                            <?php if($property_data->bathrooms): ?>
                            <span class="feature-item-list">
                              <i class="fa fa-bath"></i> <?php echo e($property_data->bathrooms); ?> Baths
                            </span>
                            <?php endif; ?>
                            <?php if($property_data->area): ?>
                            <span class="feature-item-list">
                              <i class="fa fa-expand"></i> <?php echo e($property_data->area); ?> sqft
                            </span>
                            <?php endif; ?>
                          </div>
                          <?php endif; ?>

                          <!-- Agent Info -->
                          <div class="agent-info-list">
                            <a href="<?php echo e(URL::to('properties/owner/'.$property_data->user_id)); ?>" class="agent-link-list" title="View Agent Profile">
                              <div class="agent-avatar-list">
                                <?php if($property_data->users->user_image): ?>
                                <img src="<?php echo e(\URL::to('upload/'.$property_data->users->user_image)); ?>" alt="<?php echo e($property_data->users->name); ?>">
                                <?php else: ?>
                                <img src="<?php echo e(\URL::to('site_assets/images/user-default.jpg')); ?>" alt="<?php echo e($property_data->users->name); ?>">
                                <?php endif; ?>
                              </div>
                              <div class="agent-details-list">
                                <span class="agent-name-list"><?php echo e($property_data->users->name); ?></span>
                                <span class="agent-label-list">Listed by</span>
                              </div>
                            </a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <!--pagination starts-->
                <div class="post-nav nav-res pt-20">
                  <div class="row">
                      <?php echo $__env->make('_particles.pagination', ['paginator' => $property_list], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> 
                  </div>
                </div>
                <!--pagination ends-->
                <?php if(get_web_banner('list_bottom')!=""): ?>      
                    <div class="add_banner_section pb-0">
                      <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                            <?php echo stripslashes(get_web_banner('list_bottom')); ?>

                          </div>
                        </div>  
                      </div>
                    </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--Listing Filter ends--> 
<?php $__env->stopSection(); ?>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
  <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css"/>
  <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css"/>
  <link rel="stylesheet" href="https://unpkg.com/leaflet.fullscreen@2.4.0/Control.FullScreen.css"/>
  <link rel="stylesheet" href="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.css"/>
  <style>
    /* Distinct current location pulsing marker */
    .current-loc-icon { width:16px; height:16px; position:relative; display:block; }
    .current-loc-icon .pulse {
      position:absolute; left:0; top:0; width:16px; height:16px; border-radius:50%;
      background:#2e7d32; box-shadow:0 0 0 rgba(46,125,50, 0.7);
      animation:pulse-green 2s infinite;
      border:2px solid #fff;
    }
    @keyframes pulse-green {
      0% { box-shadow: 0 0 0 0 rgba(46,125,50, 0.5); }
      70% { box-shadow: 0 0 0 12px rgba(46,125,50, 0); }
      100% { box-shadow: 0 0 0 0 rgba(46,125,50, 0); }
    }

    /* Property markers by purpose (modern pill badges) */
    :root {
      --sale:#ff3b30;      /* modern vibrant red (Apple-esque) */
      --rent:#1e88e5;      /* blue */
      --other:#757575;     /* gray */
      --badge-shadow:0 6px 12px rgba(0,0,0,.18);
      --glass-bg: rgba(255,255,255,.86);
      --glass-border: rgba(0,0,0,.06);
      --header-height: 80px; /* adjust if your header height differs */
    }
    .prop-marker { position:relative; transform: translate(-50%, -100%); }
    .prop-badge {
      display:inline-block; padding:6px 10px; border-radius:999px; color:#fff;
      font-size:12.5px; font-weight:700; box-shadow:var(--badge-shadow);
      white-space:nowrap; line-height:1; outline:1px solid rgba(255,255,255,.9);
      -webkit-font-smoothing:antialiased; letter-spacing:.2px;
      transition:transform .12s ease;
      text-shadow:0 1px 1px rgba(0,0,0,.25);
      backdrop-filter:saturate(1.2);
    }
    .prop-marker:hover .prop-badge { transform:translateY(-1px) scale(1.03); }
    .prop-pin { position:absolute; left:50%; top:100%; transform:translateX(-50%); width:0; height:0; border-left:7px solid transparent; border-right:7px solid transparent; }
    .prop-badge.sale { background: var(--sale); }
    .prop-badge.rent { background: var(--rent); }
    .prop-badge.other { background:#666; }
    .prop-pin.sale { border-top:9px solid var(--sale); }
    .prop-pin.rent { border-top:9px solid var(--rent); }
    .prop-pin.other { border-top:9px solid var(--other); }

    /* Legend */
    .map-legend {
      background:#fff; padding:8px 10px; border-radius:6px; box-shadow:0 1px 4px rgba(0,0,0,.2);
      font-size:12px; color:#333; line-height:1.4;
    }
    .map-legend .row { display:flex; align-items:center; gap:8px; margin:3px 0; }
    .legend-dot { display:inline-block; width:12px; height:12px; border-radius:50%; border:2px solid #fff; box-shadow:0 0 2px rgba(0,0,0,.35); }
    .legend-sale { background:#d32f2f; }
    .legend-rent { background:#1976d2; }
    .legend-other { background:#6d6d6d; }
    .legend-current { background:#2e7d32; box-shadow:0 0 0 6px rgba(46,125,50,0.15); }

    /* Floating toolbar (search, filters, actions) */
    .map-toolbar {
      background: var(--glass-bg);
      border:1px solid var(--glass-border);
      backdrop-filter: blur(8px) saturate(1.2);
      border-radius: 12px;
      box-shadow: 0 6px 24px rgba(0,0,0,.12);
      padding: 8px;
      display: flex; gap:8px; align-items:center;
      z-index: 1001;
    }
    /* Place toolbar with sensible spacing */
    .leaflet-top.leaflet-right .map-toolbar { margin: 12px; }
    .map-toolbar input[type="text"] {
      border: 1px solid #e6e6e6; border-radius: 10px; padding:8px 10px; width: 200px;
      outline: none; font-size: 13px; background: #fff;
    }
    .map-chip { cursor:pointer; user-select:none; padding:7px 10px; border-radius:999px; font-size:12px; font-weight:600; border:1px solid #e9e9e9; background:#fff; color:#333; }
    .map-chip.active { color:#fff; border-color: transparent; box-shadow:0 6px 12px rgba(0,0,0,.12); }
    .chip-sale.active { background: var(--sale); }
    .chip-rent.active { background: var(--rent); }
    .chip-all.active { background: #111; }
    .icon-btn { width:38px; height:38px; display:grid; place-items:center; border-radius:12px; border:1px solid #e9e9e9; background:#fff; cursor:pointer; box-shadow:0 2px 8px rgba(0,0,0,0.05); }
    .icon-btn:hover { background:#f7f7f7; box-shadow:0 4px 12px rgba(0,0,0,0.08); }


    /* Custom cluster style */
    .marker-cluster-custom { background: transparent; border-radius:999px; }
    .cluster-circle { width:38px; height:38px; border-radius:999px; display:grid; place-items:center; font-weight:700; color:#fff; box-shadow:0 6px 18px rgba(0,0,0,.22); }
    .cluster-circle.sale { background: linear-gradient(135deg, #ff6b6b, var(--sale)); }
    .cluster-circle.rent { background: linear-gradient(135deg, #64b5f6, var(--rent)); }
    .cluster-circle.mix { background: linear-gradient(135deg, #8e8e8e, #4e4e4e); }

    /* Loading shimmer over map */
    #homeMap.loading::after {
      content:""; position:absolute; inset:0; background: linear-gradient(100deg, rgba(255,255,255,.0) 40%, rgba(255,255,255,.45) 50%, rgba(255,255,255,.0) 60%);
      animation: shimmer 1.2s infinite; pointer-events:none;
    }
    @keyframes shimmer { 0% { background-position:-200% 0; } 100% { background-position:200% 0; } }
    /* Popup card modern UI */
    .leaflet-popup-content-wrapper { border-radius:14px; box-shadow:0 18px 50px rgba(0,0,0,.18); }
    .leaflet-popup-content { margin: 10px 12px; }
    .popup-card { width: 320px; }
    .popup-top { display:flex; gap:12px; }
    .popup-img { width:112px; height:84px; border-radius:10px; object-fit:cover; box-shadow:0 6px 18px rgba(0,0,0,.16); }
    .popup-title { font-weight:800; font-size:14px; line-height:1.25; margin-bottom:6px; }
    .popup-sub { font-size:12px; color:#666; display:flex; align-items:center; gap:6px; flex-wrap:wrap; }
    .badge-purpose { padding:4px 8px; border-radius:999px; font-weight:700; font-size:11px; color:#fff; }
    .badge-sale { background: var(--sale); }
    .badge-rent { background: var(--rent); }
    .badge-other { background:#666; }
    .price { font-weight:800; color:#111; }
    .popup-feats { margin-top:8px; display:flex; gap:6px; flex-wrap:wrap; }
    .feat-chip { font-size:11px; padding:5px 8px; border-radius:999px; border:1px solid #eee; background:#fafafa; color:#333; }
    .popup-meta { margin-top:10px; font-size:12px; color:#333; display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
    .popup-actions { margin-top:12px; display:flex; gap:8px; }
    .btn-ghost { border:1px solid #e5e5e5; padding:8px 10px; border-radius:10px; background:#fff; font-weight:700; font-size:12px; color:#333; text-decoration:none; display:inline-flex; align-items:center; gap:6px; }
    .btn-primary { background:#111; color:#fff; border:1px solid #111; }
    .btn-ghost:hover { background:#f7f7f7; }

    /* Full Screen Map */
    .fullscreen-map-container {
      position: relative;
      width: 100vw;
      height: 70vh;
      margin-left: calc(-50vw + 50%);
      margin-right: calc(-50vw + 50%);
      margin-top: var(--header-height);
      z-index: 1;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    }

    .fullscreen-map {
      width: 100%;
      height: 100%;
      border: none;
      outline: none;
    }

    /* Ensure map controls are visible on full screen */
    .fullscreen-map .leaflet-control-container {
      z-index: 1000;
    }

    /* Modernized Leaflet control icons */
    /* Shared control container look */
    .leaflet-top .leaflet-control,
    .leaflet-bottom .leaflet-control {
      background: var(--glass-bg);
      border: 1px solid var(--glass-border);
      backdrop-filter: blur(8px) saturate(1.2);
      border-radius: 12px;
      box-shadow: 0 6px 24px rgba(0,0,0,.12);
      overflow: hidden;
    }

    /* Zoom control */
    .leaflet-control-zoom a {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      border: 1px solid #e6e6e6;
      background-color: #fff;
      box-shadow: 0 2px 10px rgba(0,0,0,0.06);
      margin: 6px;
      text-indent: -9999px;
      background-repeat: no-repeat;
      background-position: center;
      background-size: 18px 18px;
      transition: background-color .18s ease, box-shadow .18s ease, transform .12s ease;
    }
    .leaflet-control-zoom a:hover { background-color: #f7f7f7; box-shadow: 0 6px 16px rgba(0,0,0,0.12); transform: translateY(-1px); }
    .leaflet-control-zoom a:focus-visible { outline: none; box-shadow: 0 0 0 3px rgba(30,136,229,0.25), 0 6px 16px rgba(0,0,0,0.12); }
    .leaflet-control-zoom a:active { transform: translateY(0); box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
    .leaflet-control-zoom-in {
      background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none'><circle cx='11' cy='11' r='7' stroke='%23111' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/><path d='M21 21l-4.3-4.3' stroke='%23111' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/><path d='M11 8v6' stroke='%23111' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/><path d='M8 11h6' stroke='%23111' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/></svg>");
    }
    .leaflet-control-zoom-out {
      background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none'><circle cx='11' cy='11' r='7' stroke='%23111' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/><path d='M21 21l-4.3-4.3' stroke='%23111' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/><path d='M8 11h6' stroke='%23111' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/></svg>");
    }

    /* Layers control toggle */
    .leaflet-control-layers-toggle {
      width: 40px;
      height: 40px;
      background-color: #fff !important;
      background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none'><path d='M12 3l9 5-9 5L3 8l9-5z' stroke='%23111' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/><path d='M3 12l9 5 9-5' stroke='%23111' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/><path d='M3 17l9 5 9-5' stroke='%23111' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/></svg>") !important;
      background-repeat: no-repeat !important;
      background-position: center !important;
      background-size: 18px 18px !important;
      border-radius: 12px;
      border: 1px solid #e6e6e6;
      box-shadow: 0 2px 10px rgba(0,0,0,0.06);
      margin: 6px;
      transition: background-color .18s ease, box-shadow .18s ease, transform .12s ease;
    }
    .leaflet-control-layers-toggle:hover { background-color: #f7f7f7 !important; box-shadow: 0 6px 16px rgba(0,0,0,0.12); transform: translateY(-1px); }
    .leaflet-control-layers-toggle:focus-visible { outline: none; box-shadow: 0 0 0 3px rgba(30,136,229,0.25), 0 6px 16px rgba(0,0,0,0.12) !important; }

    .leaflet-control-layers-expanded {
      background: #fff;
      border: 1px solid #e6e6e6;
      border-radius: 14px;
      box-shadow: 0 12px 36px rgba(0,0,0,.14);
      padding: 10px 12px;
      margin: 6px;
      min-width: 180px;
    }
    .leaflet-control-layers-expanded label { font-size: 13px; color: #333; font-weight: 600; }
    .leaflet-control-layers-overlays label, .leaflet-control-layers-base label { display: flex; align-items: center; gap: 8px; padding: 6px 4px; border-radius: 8px; }
    .leaflet-control-layers-overlays label:hover, .leaflet-control-layers-base label:hover { background: #f7f7f7; }
    .leaflet-control-layers-separator { margin: 6px 0; border-top: 1px solid #eee; }

    /* Draw toolbar buttons */
    .leaflet-draw-toolbar a {
      width: 40px !important;
      height: 40px !important;
      border-radius: 12px !important;
      background-color: #fff !important;
      border: 1px solid #e6e6e6 !important;
      box-shadow: 0 2px 10px rgba(0,0,0,0.06) !important;
      margin: 6px !important;
      background-repeat: no-repeat !important;
      background-position: center !important;
      background-size: 18px 18px !important;
      transition: background-color .18s ease, box-shadow .18s ease, transform .12s ease;
    }
    .leaflet-draw-toolbar a:hover {
      background-color: #f7f7f7 !important;
      box-shadow: 0 6px 16px rgba(0,0,0,0.12) !important;
      transform: translateY(-1px);
    }
    .leaflet-draw-toolbar a:focus-visible {
      outline: none !important;
      box-shadow: 0 0 0 3px rgba(30,136,229,0.25), 0 6px 16px rgba(0,0,0,0.12) !important;
    }
    .leaflet-draw-toolbar .leaflet-disabled {
      opacity: .45 !important;
      filter: grayscale(0.1);
      cursor: not-allowed !important;
    }
    /* Draw toolbar container: match glass-style controls */
    .leaflet-draw.leaflet-control {
      background: var(--glass-bg);
      border: 1px solid var(--glass-border);
      backdrop-filter: blur(8px) saturate(1.2);
      border-radius: 12px;
      box-shadow: 0 6px 24px rgba(0,0,0,.12);
      overflow: hidden;
      padding: 4px;
    }
    /* Modern inline SVG icons */
    .leaflet-draw-draw-polygon {
      background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none'><path d='M7 3h10l4 7-4 7H7L3 10z' stroke='%23111' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/></svg>") !important;
    }
    .leaflet-draw-draw-circle {
      background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none'><circle cx='12' cy='12' r='7' stroke='%23111' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/></svg>") !important;
    }
    .leaflet-draw-edit-edit {
      background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none'><path d='M12 20h9' stroke='%23111' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/><path d='M16.5 3.5a2.12 2.12 0 113 3L7 19l-4 1 1-4L16.5 3.5z' stroke='%23111' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/></svg>") !important;
    }
    .leaflet-draw-edit-remove {
      background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none'><polyline points='3 6 5 6 21 6' stroke='%23111' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/><path d='M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2M10 11v6M14 11v6' stroke='%23111' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/></svg>") !important;
    }

    /* Scale/attribution subtle restyle */
    .leaflet-control-scale-line { background:#fff; border:1px solid #e9e9e9; border-radius:6px; box-shadow:0 2px 6px rgba(0,0,0,.06); }
    .leaflet-control-attribution { display: none; }

    /* Modern Property Cards */
    .modern-property-card {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      overflow: hidden;
      transition: all 0.3s ease;
      border: 1px solid rgba(0,0,0,0.04);
      height: 100%;
      display: flex;
      flex-direction: column;
    }

    .modern-property-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 40px rgba(0,0,0,0.15);
    }

    .property-image-container {
      position: relative;
      height: 240px;
      overflow: hidden;
    }

    .property-image {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s ease;
    }

    .modern-property-card:hover .property-image {
      transform: scale(1.05);
    }

    .image-overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(180deg, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.3) 100%);
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .modern-property-card:hover .image-overlay {
      opacity: 1;
    }

    .property-badges {
      position: absolute;
      top: 12px;
      left: 12px;
      display: flex;
      flex-direction: column;
      gap: 6px;
      z-index: 2;
    }

    .property-badges .badge {
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
      color: #fff;
      backdrop-filter: blur(8px);
      border: 1px solid rgba(255,255,255,0.2);
    }

    .badge-rent {
      background: linear-gradient(135deg, #1e88e5, #1565c0);
    }

    .badge-sale {
      background: linear-gradient(135deg, #ff4d42, #d72a20);
    }

    .badge-verified {
      background: linear-gradient(135deg, #43a047, #2e7d32);
    }

    .favorite-btn-container {
      position: absolute;
      top: 12px;
      right: 12px;
      z-index: 2;
    }

    .favorite-btn {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: rgba(255,255,255,0.9);
      border: none;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s ease;
      backdrop-filter: blur(8px);
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .favorite-btn:hover {
      background: #fff;
      transform: scale(1.1);
    }

    .favorite-btn i {
      color: #666;
      font-size: 16px;
      transition: color 0.3s ease;
    }

    .favorite-btn.active i {
      color: var(--sale);
    }

    .price-tag {
      position: absolute;
      bottom: 12px;
      right: 12px;
      background: linear-gradient(135deg, #111, #333);
      color: #fff;
      padding: 8px 16px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 14px;
      backdrop-filter: blur(8px);
      border: 1px solid rgba(255,255,255,0.1);
      z-index: 2;
    }

    .property-content {
      padding: 20px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .property-type {
      color: #666;
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 8px;
    }

    .property-title {
      margin: 0 0 12px 0;
      font-size: 18px;
      font-weight: 700;
      line-height: 1.3;
    }

    .property-title a {
      color: #111;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .property-title a:hover {
      color: #1e88e5;
    }

    .property-location {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 16px;
      color: #666;
      font-size: 14px;
    }

    .property-location i {
      color: #1e88e5;
      font-size: 14px;
    }

    .property-features {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      margin-bottom: 16px;
    }

    .feature-item {
      display: flex;
      align-items: center;
      gap: 6px;
      color: #666;
      font-size: 13px;
      font-weight: 500;
    }

    .feature-item i {
      color: #1e88e5;
      font-size: 14px;
    }

    .agent-info {
      margin-top: auto;
      padding-top: 16px;
      border-top: 1px solid #f0f0f0;
    }

    .agent-link {
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .agent-link:hover {
      transform: translateX(2px);
    }

    .agent-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      overflow: hidden;
      flex-shrink: 0;
    }

    .agent-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .agent-details {
      display: flex;
      flex-direction: column;
    }

    .agent-name {
      color: #111;
      font-weight: 600;
      font-size: 14px;
      line-height: 1.2;
    }

    .agent-label {
      color: #666;
      font-size: 12px;
      line-height: 1.2;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .modern-property-card {
        margin-bottom: 20px;
      }
      
      .property-image-container {
        height: 200px;
      }
      
      .property-content {
        padding: 16px;
      }
      
      .property-features {
        gap: 8px;
      }
      
      .feature-item {
        font-size: 12px;
      }
      .map-toolbar { flex-wrap: wrap; justify-content: center; gap: 8px; padding: 6px; }
      .map-toolbar input[type="text"] { width: 100%; max-width: 250px; }
    }

    @media (max-width: 576px) {
      .property-image-container {
        height: 180px;
      }
      
      .property-badges .badge {
        font-size: 11px;
        padding: 4px 8px;
      }
      
      .price-tag {
        font-size: 12px;
        padding: 6px 12px;
      }
      .map-legend { display: none; } /* Hide legend on very small screens if it clutters */
    }

    /* Modern Property Cards - List View */
    .modern-property-card-list {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      overflow: hidden;
      transition: all 0.3s ease;
      border: 1px solid rgba(0,0,0,0.04);
      padding: 0;
    }

    .modern-property-card-list:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }

    .property-image-container-list {
      position: relative;
      height: 200px;
      overflow: hidden;
      /* border-radius: 16px 0 0 16px; */
    }

    .property-image-list {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s ease;
    }

    .modern-property-card-list:hover .property-image-list {
      transform: scale(1.05);
    }

    .image-overlay-list {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(180deg, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.3) 100%);
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .modern-property-card-list:hover .image-overlay-list {
      opacity: 1;
    }

    .property-badges-list {
      position: absolute;
      top: 12px;
      left: 12px;
      display: flex;
      flex-direction: column;
      gap: 6px;
      z-index: 2;
    }

    .favorite-btn-container-list {
      right: 12px;
      z-index: 2;
    }

    .property-content-list {
      padding: 24px;
      min-height: 200px;
      height: auto;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .property-header-list {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 12px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .price-tag-list {
      background: linear-gradient(135deg, #111, #333);
      color: #fff;
      padding: 6px 12px;
      border-radius: 8px;
      font-weight: 700;
      font-size: 14px;
    }

    .property-title-list {
      margin: 0 0 12px 0;
      font-size: 20px;
      font-weight: 700;
      line-height: 1.3;
    }

    .property-title-list a {
      color: #111;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .property-title-list a:hover {
      color: #1e88e5;
    }

    .property-location-list {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 16px;
      color: #666;
      font-size: 14px;
    }

    .property-location-list i {
      color: #1e88e5;
      font-size: 14px;
    }

    .property-features-list {
      display: flex;
      flex-wrap: wrap;
      gap: 16px;
      margin-bottom: 16px;
    }

    .feature-item-list {
      display: flex;
      align-items: center;
      gap: 6px;
      color: #666;
      font-size: 13px;
      font-weight: 500;
    }
    .leaflet-left {
        left: 10px;
    }
    .feature-item-list i {
      color: #1e88e5;
      font-size: 14px;
    }

    .agent-info-list {
      margin-top: auto;
      padding-top: 16px;
      border-top: 1px solid #f0f0f0;
    }

    .agent-link-list {
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .agent-link-list:hover {
      transform: translateX(2px);
    }

    .agent-avatar-list {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      overflow: hidden;
      flex-shrink: 0;
    }

    .agent-avatar-list img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .agent-details-list {
      display: flex;
      flex-direction: column;
    }

    .agent-name-list {
      color: #111;
      font-weight: 600;
      font-size: 14px;
      line-height: 1.2;
    }

    .agent-label-list {
      color: #666;
      font-size: 12px;
      line-height: 1.2;
    }

    /* List View Responsive */
    @media (max-width: 768px) {
      .modern-property-card-list {
        margin-bottom: 20px;
      }
      
      .property-image-container-list {
        height: 160px;
        /* border-radius: 16px 16px 0 0; */
      }
      
      .property-content-list {
        padding: 16px;
        height: auto;
      }
      
      .property-header-list {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
      }
      
      .property-title-list {
        font-size: 18px;
      }
      
      .property-features-list {
        gap: 12px;
      }
    }

    @media (max-width: 576px) {
      .property-image-container-list {
        height: 140px;
      }
      
      .property-content-list {
        padding: 14px;
      }
      
      .price-tag-list {
        font-size: 12px;
        padding: 4px 8px;
      }
    }
  </style>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
  <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
  <script src="https://unpkg.com/leaflet.fullscreen@2.4.0/Control.FullScreen.js"></script>
  <script src="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.js"></script>
  <script src="https://unpkg.com/leaflet.heat/dist/leaflet-heat.js"></script>
  <script>
  (function(){
    function initHomeMap(){
      var el = document.getElementById('homeMap');
      if(!el || el.getAttribute('data-map-initialized')) return;
      el.setAttribute('data-map-initialized','1');
      el.classList.add('loading');

      // Default center; will try current position, then fit bounds from data
      var light = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', { maxZoom: 20, attribution: '' });
      var dark  = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png',  { maxZoom: 20, attribution: '' });
      var map = L.map('homeMap', { zoomAnimation: true, worldCopyJump:true, layers:[light] });
      var baseLayers = { 'Light': light, 'Dark': dark };

      // Utils
      function debounce(fn, wait){
        var t; return function(){ var ctx=this, args=arguments; clearTimeout(t); t=setTimeout(function(){ fn.apply(ctx,args); }, wait); };
      }
      function parseQuery(){ try { return Object.fromEntries(new URLSearchParams(location.search)); } catch(e){ return {}; } }
      function updateQuery(kv){ try {
        var params = new URLSearchParams(location.search);
        Object.keys(kv||{}).forEach(function(k){ if(kv[k]===null){ params.delete(k); } else { params.set(k, kv[k]); } });
        var url = location.pathname + '?' + params.toString() + location.hash;
        history.replaceState(null, '', url);
      } catch(e){} }

      // Custom cluster icons that adapt to composition
      var markers = L.markerClusterGroup({
        spiderfyOnEveryZoom: true,
        spiderfyDistanceMultiplier: 1.2,
        disableClusteringAtZoom: 16,
        maxClusterRadius: 52,
        iconCreateFunction: function (cluster) {
          var children = cluster.getAllChildMarkers();
          var hasSale=false, hasRent=false;
          children.forEach(function(c){ var t=(c.options && c.options._cls)||''; if(t==='sale') hasSale=true; if(t==='rent') hasRent=true; });
          var cls = hasSale && hasRent ? 'mix' : (hasSale ? 'sale' : (hasRent ? 'rent' : 'mix'));
          var count = cluster.getChildCount();
          var html = '<div class="cluster-circle '+cls+'">'+count+'</div>';
          return L.divIcon({ html: html, className:'marker-cluster-custom', iconSize:[38,38] });
        }
      });

      // Ensure proper sizing on load and resize
      function refreshSize(){ try { map.invalidateSize(false); } catch(e){} }
      window.addEventListener('resize', refreshSize);

      var userPos = null; // [lat,lng]
      var currentMarker = null; // marker for current location
      var showProps = true; // default: show properties on map
      // Try to center on user's current location (use distinct icon)
      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(pos){
          var lat = pos.coords.latitude, lng = pos.coords.longitude;
          userPos = [lat, lng];
          map.setView([lat, lng], 13);
          refreshSize();
          // Visual cue of current location
          L.circle([lat, lng], {radius: 200, color: '#2e7d32', fillColor:'#66bb6a', fillOpacity:0.2}).addTo(map);
          var currentIcon = L.divIcon({className:'current-loc-icon', html:'<span class="pulse"></span>', iconSize:[16,16], iconAnchor:[8,8]});
          currentMarker = L.marker([lat, lng], {title: 'You are here', icon: currentIcon, zIndexOffset:1000}).addTo(map);
        }, function(){
          // ignore errors, keep default view
          map.setView([20.5937, 78.9629], 4);
          refreshSize();
        }, { enableHighAccuracy:true, maximumAge:60000, timeout:8000 });
      } else {
        // Geolocation not supported, use default view
        map.setView([20.5937, 78.9629], 4);
        refreshSize();
      }

      // Legend intentionally removed for a cleaner UI

      // Basemap switcher (simple)
      L.control.layers(baseLayers, null, { position:'topleft' }).addTo(map);

      // Helpers: short price and currency symbol
      function shortNumber(n){
        if(n === null || n === undefined || isNaN(n)) return '';
        n = Number(n);
        var abs = Math.abs(n);
        if(abs >= 1e9) return (n/1e9).toFixed(1).replace(/\.0$/, '')+'B';
        if(abs >= 1e6) return (n/1e6).toFixed(1).replace(/\.0$/, '')+'M';
        if(abs >= 1e3) return (n/1e3).toFixed(1).replace(/\.0$/, '')+'K';
        return n.toLocaleString();
      }
      var CURRENCY = "<?php echo e(html_entity_decode(getCurrencySymbols(getcong('currency_code')))); ?>";
      function formatBadgePrice(price, purpose){
        if(price === undefined || price === null || price === '') return '';
        var short = shortNumber(price);
        var isRent = (purpose||'').toString().toLowerCase().includes('rent') || (purpose||'').toString().toLowerCase().includes('lease');
        return CURRENCY + short + (isRent ? '/mo' : '');
      }
      function formatFullPrice(price, purpose){
        if(price === undefined || price === null || price === '') return '';
        var full = Number(price).toLocaleString();
        var isRent = (purpose||'').toString().toLowerCase().includes('rent') || (purpose||'').toString().toLowerCase().includes('lease');
        return CURRENCY + full + (isRent ? ' per month' : '');
      }

      var allData = [];
      var allMarkers = [];
      var activeFilter = 'all'; // all|sale|rent
      var q = '';
      var drawnGroup = L.featureGroup(); // for drawn shapes
      var activeShape = null; // last drawn polygon/circle
      var heatLayer = null;
      // define placeholder; will be reassigned later after definition
      var syncListWithMapBounds = function(){};

      function pointInPolygon(point, vs){ // ray-casting algorithm
        var x = point[1], y = point[0];
        var inside = false;
        for (var i=0, j=vs.length-1; i<vs.length; j=i++) {
          var xi = vs[i][1], yi = vs[i][0];
          var xj = vs[j][1], yj = vs[j][0];
          var intersect = ((yi>y)!=(yj>y)) && (x < (xj - xi) * (y - yi) / ((yj - yi) || 1e-12) + xi);
          if (intersect) inside = !inside;
        }
        return inside;
      }

      function applyFilters() {
        markers.clearLayers();
        var filtered = allMarkers.filter(function(m){
          var okType = (activeFilter==='all') || (m.options._cls===activeFilter);
          var okSearch = true;
          if(q){
            var hay = (m.options._title||'') + ' ' + (m.options._purpose||'');
            okSearch = hay.toLowerCase().includes(q);
          }
          var okShape = true;
          if(activeShape){
            try {
              var ll = m.getLatLng();
              if(activeShape instanceof L.Circle){
                okShape = activeShape.getLatLng().distanceTo(ll) <= activeShape.getRadius();
              } else if(activeShape instanceof L.Polygon){
                var latlngs = activeShape.getLatLngs();
                var ring = Array.isArray(latlngs) ? (Array.isArray(latlngs[0])? latlngs[0] : latlngs) : [];
                var poly = ring.map(function(p){ return [p.lat, p.lng]; });
                okShape = pointInPolygon([ll.lat, ll.lng], poly);
              }
            } catch(e){ okShape = true; }
          }
          return okType && okSearch && okShape;
        });
        if(filtered.length){ markers.addLayers(filtered); }
        syncListWithMapBounds();
        // persist
        // try { localStorage.setItem('map_q', q||''); localStorage.setItem('map_f', activeFilter||'all'); } catch(e){}
      }

      fetch("<?php echo e(url('properties/map-data')); ?>")
        .then(function(r){ return r.ok ? r.json() : Promise.reject(new Error('Network response was not ok')); })
        .then(function(json){
          var data = (json && json.data) ? json.data : [];
          if(!data.length){
            return; // no markers
          }

          var bounds = L.latLngBounds();

          allData = data;
          data.forEach(function(p){
            var lat = (typeof p.lat === 'string') ? parseFloat(p.lat) : p.lat;
            var lng = (typeof p.lng === 'string') ? parseFloat(p.lng) : p.lng;
            if(isNaN(lat) || isNaN(lng)) return;

            function getBadgeIcon(purpose, price){
              var key = (purpose || '').toString().toLowerCase();
              var cls = 'other';
              if(key === 'sale' || key.includes('sale') || key === 'sell') cls = 'sale';
              else if(key === 'rent' || key.includes('rent') || key.includes('lease')) cls = 'rent';
              var amount = formatBadgePrice(price, purpose);
              var title = formatFullPrice(price, purpose);
              var html = '<div class="prop-marker">'
                + '<span class="prop-badge '+cls+'" title="'+title+'">'+ (amount || '') +'</span>'
                + '<span class="prop-pin '+cls+'"></span>'
                + '</div>';
              return L.divIcon({ className: '', html: html, iconSize: [1,1], iconAnchor: [0,0] });
            }

            var clsKey = (function(){ var key=(p.purpose||'').toString().toLowerCase(); if(key.includes('sale')||key==='sale'||key==='sell') return 'sale'; if(key.includes('rent')||key.includes('lease')) return 'rent'; return 'other'; })();
            var m = L.marker([lat, lng], { icon: getBadgeIcon(p.purpose, p.price), _cls:clsKey, _title:(p.title||''), _purpose:(p.purpose||'') });
            // Expose cls for cluster iconCreateFunction
            m.options._cls = clsKey; m.options._title = (p.title||''); m.options._purpose=(p.purpose||''); m.options._url=(p.url||'');
            var price = (p.price || p.price === 0) ? new Intl.NumberFormat().format(p.price) : '';
            var purpose = p.purpose ? p.purpose : '';
            var addr = p.address ? String(p.address) : '';
            var beds = (p.bedrooms||p.beds)? (p.bedrooms||p.beds) : null;
            var baths = (p.bathrooms||p.baths)? (p.bathrooms||p.baths) : null;
            var area = (p.area||p.size)? (p.area||p.size) : null;
            var prposeKey = (p.purpose||'').toString().toLowerCase();
            var badgeCls = prposeKey.includes('sale')||prposeKey==='sale'||prposeKey==='sell' ? 'badge-sale' : (prposeKey.includes('rent')||prposeKey.includes('lease') ? 'badge-rent' : 'badge-other');
            var popup = ''
              + '<div class="popup-card" data-lat="'+lat+'" data-lng="'+lng+'" data-url="'+(p.url||'#')+'">'
              +   '<div class="popup-top">'
              +     '<div style="position:relative; flex-shrink:0;">'
              +       '<img class="popup-img" src="'+(p.image||"<?php echo e(URL::asset('site_assets/images/no-image.png')); ?>")+'" alt="img">'
              +       '<div style="position:absolute;left:6px;bottom:6px;display:flex;gap:6px;align-items:center;">'
              +         '<span class="badge-purpose '+badgeCls+'">'+(purpose||'')+'</span>'
              +         (price?('<span class="price" style="background:#fff;border-radius:8px;padding:2px 6px;box-shadow:0 2px 6px rgba(0,0,0,.12); font-size:12px;">'+CURRENCY+price+'</span>'):'')
              +       '</div>'
              +     '</div>'
              +     '<div>'
              +       '<div class="popup-title">'+(p.title||'')+'</div>'
              +       '<div class="popup-sub">'
              +         (addr?('<span style="color:#666; display:flex; align-items:center; gap:4px;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 11.5c.828 0 1.5.672 1.5 1.5S12.828 14.5 12 14.5s-1.5-.672-1.5-1.5.672-1.5 1.5-1.5z" fill="currentColor"></path><path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 10c-1.38 0-2.5-1.12-2.5-2.5S10.62 7 12 7s2.5 1.12 2.5 2.5S13.38 12 12 12z" fill="currentColor"></path></svg>'+addr+'</span>'):'')
              +       '</div>'
              +       '<div class="popup-feats">'
              +         (beds?('<span class="feat-chip">🛏 '+beds+' Beds</span>'):'')
              +         (baths?('<span class="feat-chip">🛁 '+baths+' Baths</span>'):'')
              +         (area?('<span class="feat-chip">📐 '+area+' sqft</span>'):'')
              +       '</div>'
              +     '</div>'
              +   '</div>'
              +   '<div class="popup-meta">'
              +     '<span class="dist-line" style="display:none"><span class="dist-val"></span></span>'
              +   '</div>'
              +   '<div class="popup-actions">'
              +     '<a class="btn-ghost dir-link" href="#" target="_blank" rel="noopener"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 22s-8-4.5-8-11.8A8 8 0 0112 2a8 8 0 018 8.2c0 7.3-8 11.8-8 11.8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M12 15a3 3 0 100-6 3 3 0 000 6z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>Directions</a>'
              +     '<a class="btn-ghost copy-link" href="#"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>Copy Link</a>'
              +     '<a href="'+(p.url||'#')+'" class="btn-ghost btn-primary">View Details</a>'
              +   '</div>'
              + '</div>';
            m.bindPopup(popup);
            m.on('popupopen', function(){
              try {
                if(userPos){
                  var d = map.distance(L.latLng(userPos[0], userPos[1]), m.getLatLng());
                  var txt = d >= 1000 ? (d/1000).toFixed(1)+' km' : Math.max(50, Math.round(d/10)*10)+' m';
                  var popEl = m.getPopup().getElement();
                  if(popEl){
                    var line = popEl.querySelector('.dist-line');
                    var val = popEl.querySelector('.dist-val');
                    if(line && val){ line.style.display='inline-block'; val.textContent = ' · '+txt+' away'; }
                  }
                }
                // Hook actions
                var el = m.getPopup().getElement();
                if(el){
                  var card = el.querySelector('.popup-card');
                  if(card){
                    var latA = parseFloat(card.getAttribute('data-lat') || '0');
                    var lngA = parseFloat(card.getAttribute('data-lng') || '0');
                    var urlA = card.getAttribute('data-url') || (p.url||'#');
                    
                    // Directions
                    var dir = el.querySelector('.dir-link');
                    if(dir){
                      var dest = latA+','+lngA;
                      var g = 'https://www.google.com/maps/dir/?api=1&destination='+encodeURIComponent(dest);
                      if(userPos){ g += '&origin='+encodeURIComponent(userPos[0]+','+userPos[1]); }
                      dir.setAttribute('href', g);
                    }
                    // Copy Link
                    var cp = el.querySelector('.copy-link');
                    if(cp){
                      cp.addEventListener('click', function(ev){ ev.preventDefault(); try { navigator.clipboard.writeText(urlA); cp.textContent = '✅ Copied'; setTimeout(function(){ cp.textContent='🔗 Copy Link'; }, 1500);} catch(e){ window.prompt('Copy link:', urlA); } });
                    }
                    // Share
                    var sh = el.querySelector('.share-link');
                    if(sh){
                      sh.addEventListener('click', function(ev){ ev.preventDefault(); if(navigator.share){ navigator.share({ title:(p.title||'Property'), text:(p.title||''), url:urlA }).catch(function(){}); } else { try { navigator.clipboard.writeText(urlA); sh.textContent='✅ Copied'; setTimeout(function(){ sh.textContent='📤 Share'; }, 1500);} catch(e){ window.prompt('Share link:', urlA); } } });
                    }
                  }
                }
              } catch(e){}
            });
            allMarkers.push(m);
            bounds.extend([lat, lng]);
          });

          applyFilters();
          // Always add markers to map since showProps is now true by default
          map.addLayer(markers);
          if(bounds.isValid() && userPos === null){
            map.fitBounds(bounds, { padding:[30,30], animate:false });
          }
          el.classList.remove('loading');

          // Heatmap build (off by default)
          try {
            var pts = data.map(function(p){ var lat = parseFloat(p.lat), lng = parseFloat(p.lng); if(!isNaN(lat)&&!isNaN(lng)) return [lat,lng, 0.6]; }).filter(Boolean);
            heatLayer = L.heatLayer(pts, { radius: 22, blur: 16, maxZoom: 17, minOpacity: 0.25 });
          } catch(e){}
        })
        .catch(function(err){ /* keep initial view on error */ });

      // Toolbar UI as Leaflet control
      var Toolbar = L.Control.extend({ position: 'topright', onAdd: function(){
        var div = L.DomUtil.create('div', 'map-toolbar');
        div.innerHTML = ''+
          '<button class="icon-btn" id="btnLocate" title="Locate me" aria-label="Locate"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41" stroke="#111" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="12" r="3" stroke="#111" stroke-width="2"/></svg></button>'+
          '<button class="icon-btn" id="btnFit" title="Fit to results" aria-label="Fit"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 9V3h6" stroke="#111" stroke-width="2" stroke-linecap="round"/><path d="M21 15v6h-6" stroke="#111" stroke-width="2" stroke-linecap="round"/><path d="M21 9V3h-6" stroke="#111" stroke-width="2" stroke-linecap="round"/><path d="M3 15v6h6" stroke="#111" stroke-width="2" stroke-linecap="round"/></svg></button>'+
          '<button class="icon-btn" id="btnFull" title="Fullscreen" aria-label="Fullscreen"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 3H3v6M15 21h6v-6M21 9V3h-6M3 15v6h6" stroke="#111" stroke-width="2" stroke-linecap="round"/></svg></button>'+
          '<button class="icon-btn" id="btnHeat" title="Toggle heatmap" aria-label="Heat"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2C8 6 16 8 12 14s-4 6 0 8" stroke="#111" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>'+
          '<button class="icon-btn" id="btnToggleProps" title="Show properties" aria-label="Show properties"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 12h18" stroke="#111" stroke-width="2" stroke-linecap="round"/><path d="M6 7h12" stroke="#111" stroke-width="2" stroke-linecap="round"/><path d="M6 17h12" stroke="#111" stroke-width="2" stroke-linecap="round"/></svg></button>'+
          '<button class="icon-btn" id="btnClearArea" title="Clear drawn area" aria-label="Clear area"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M18 6L6 18M6 6l12 12" stroke="#111" stroke-width="2" stroke-linecap="round"/></svg></button>';
        L.DomEvent.disableClickPropagation(div);
        return div;
      }});
      map.addControl(new Toolbar());

      // Toolbar interactions
      var searchEl = document.getElementById('mapSearch');
      if(searchEl){
        var onSearch = debounce(function(){ q = (searchEl.value||'').trim().toLowerCase(); applyFilters(); }, 250);
        searchEl.addEventListener('input', onSearch);
      }
      function setActiveChip(val){
        activeFilter = val; applyFilters();
        var chips = document.querySelectorAll('.map-chip');
        chips.forEach(function(c){ c.classList.remove('active'); });
        var elc = document.querySelector('.map-chip.chip-'+val);
        if(elc) elc.classList.add('active');
        if(val==='all'){ var allEl=document.querySelector('.map-chip.chip-all'); if(allEl) allEl.classList.add('active'); }
      }
      document.querySelectorAll('.map-chip').forEach(function(ch){ ch.addEventListener('click', function(){ setActiveChip(this.getAttribute('data-val')); }); });
      var btnLocate = document.getElementById('btnLocate');
      if(btnLocate){ btnLocate.addEventListener('click', function(){
        if (!navigator.geolocation) {
          alert('Geolocation is not supported by your browser.');
          return;
        }
        navigator.geolocation.getCurrentPosition(function(pos){
          var lat = pos.coords.latitude, lng = pos.coords.longitude;
          map.setView([lat, lng], 14);
        }, function(err){
          var msg = 'Unable to access your location.';
          if (location.protocol !== 'https:') {
            msg += '\nTip: Geolocation requires HTTPS in most browsers.';
          }
          alert(msg);
        }, { enableHighAccuracy:true, maximumAge:60000, timeout:8000 });
      }); }
      var btnFit = document.getElementById('btnFit');
      if(btnFit){ btnFit.addEventListener('click', function(){
        try{
          var b = map.getBounds();
          markers.eachLayer(function(m){ if(m.getLatLng) b.extend(m.getLatLng()); });
          if(b.isValid()) map.fitBounds(b, { padding:[30,30] });
        } catch(e){}
      }); }
      var btnFull = document.getElementById('btnFull');
      if(btnFull){ btnFull.addEventListener('click', function(){
        var cont = map.getContainer();
        if (!document.fullscreenElement) { cont.requestFullscreen && cont.requestFullscreen(); }
        else { document.exitFullscreen && document.exitFullscreen(); }
      }); }

      // Heat toggle
      var btnHeat = document.getElementById('btnHeat');
      if(btnHeat){ btnHeat.addEventListener('click', function(){ try { if(heatLayer){ if(map.hasLayer(heatLayer)){ map.removeLayer(heatLayer); } else { heatLayer.addTo(map); } } } catch(e){} }); }

      // Draw controls (circle & polygon)
      try {
        drawnGroup.addTo(map);
        var drawCtl = new L.Control.Draw({
          position:'topleft',
          draw: {
            polygon: { allowIntersection:false, showArea:true },
            rectangle: false,
            polyline: false,
            marker: false,
            circlemarker: false,
            circle: { showRadius: true }
          },
          edit: { featureGroup: drawnGroup, edit: true, remove: true }
        });
        map.addControl(drawCtl);
        map.on(L.Draw.Event.CREATED, function (e) {
          drawnGroup.clearLayers();
          activeShape = e.layer; drawnGroup.addLayer(activeShape); applyFilters();
        });
        map.on(L.Draw.Event.EDITED, function(){ activeShape = null; drawnGroup.eachLayer(function(l){ activeShape = l; }); applyFilters(); });
        map.on(L.Draw.Event.DELETED, function(){ drawnGroup.clearLayers(); activeShape=null; applyFilters(); });
      } catch(e){}

      var btnClearArea = document.getElementById('btnClearArea');
      if(btnClearArea){ btnClearArea.addEventListener('click', function(){ try { drawnGroup.clearLayers(); activeShape=null; applyFilters(); } catch(e){} }); }

      function doLocate(){
        if (!navigator.geolocation) { alert('Geolocation is not supported by your browser.'); return; }
        navigator.geolocation.getCurrentPosition(function(pos){
          var lat = pos.coords.latitude, lng = pos.coords.longitude;
          userPos = [lat, lng];
          map.setView([lat, lng], 14);
          try {
            if(currentMarker){ map.removeLayer(currentMarker); }
            var currentIcon = L.divIcon({className:'current-loc-icon', html:'<span class="pulse"></span>', iconSize:[16,16], iconAnchor:[8,8]});
            currentMarker = L.marker([lat, lng], {title: 'You are here', icon: currentIcon, zIndexOffset: 1000}).addTo(map);
            L.circle([lat, lng], {radius: 200, color: '#2e7d32', fillColor:'#66bb6a', fillOpacity:0.2}).addTo(map);
          } catch(e){}
        }, function(){
          var msg = 'Unable to access your location.';
          if (location.protocol !== 'https:') msg += '\nTip: Geolocation requires HTTPS in most browsers.';
          alert(msg);
        }, { enableHighAccuracy:true, maximumAge:60000, timeout:8000 });
      }
      if(btnLocate){ btnLocate.addEventListener('click', doLocate); }
      var btnToggleProps = null;
      map.whenReady(function(){ try { btnToggleProps = document.getElementById('btnToggleProps'); if(btnToggleProps){ btnToggleProps.classList.toggle('active', showProps); btnToggleProps.addEventListener('click', function(){ showProps = !showProps; btnToggleProps.classList.toggle('active', showProps); if(showProps){ if(!map.hasLayer(markers)) map.addLayer(markers); } else { if(map.hasLayer(markers)) map.removeLayer(markers); } }); } } catch(e){} });

      // Map -> List syncing (filter cards by map bounds and highlight)
      var syncListWithMapBounds = debounce(function(){
        try {
          var b = map.getBounds();
          var visibleUrls = new Set();
          markers.eachLayer(function(m){
            if(m.getLatLng && b.contains(m.getLatLng())){ if(m.options && m.options._url){ visibleUrls.add(m.options._url); } }
          });
          // Build URL map if not yet
          if(!allMarkers.length){ return; }
          var cards = document.querySelectorAll('.vfx-single-property-box-area');
          cards.forEach(function(card){
            try {
              var a = card.querySelector('.vfx-property-item a.vfx-property-img, .vfx-property-title-box-area a[href*="properties/"]');
              var href = a ? a.getAttribute('href') : '';
              if(href){ card.style.display = visibleUrls.size ? (visibleUrls.has(href) ? '' : 'none') : ''; }
            } catch(e){}
          });
        } catch(e){}
      }, 200);
      map.on('moveend', syncListWithMapBounds);

      // Initialize state from URL/localStorage
      try {
        var qp = parseQuery();
        // var qInit = (qp.q ? decodeURIComponent(qp.q) : (localStorage.getItem('map_q')||''));
        // var fInit = (qp.f || localStorage.getItem('map_f') || 'all');
        // if(searchEl && qInit){ searchEl.value = qInit; }
        // q = (qInit||'').toLowerCase();
        // if(['all','sale','rent'].indexOf(fInit) >= 0){ setActiveChip(fInit); } else { setActiveChip('all'); }
        // if(qp.z){ var z = parseInt(qp.z,10); if(!isNaN(z)) map.setZoom(z); }
        // if(qp.bbox){ var parts = (qp.bbox+'').split(',').map(parseFloat); if(parts.length===4 && parts.every(function(n){return !isNaN(n);})){ var bb = L.latLngBounds([parts[0],parts[1]],[parts[2],parts[3]]); if(bb.isValid()) map.fitBounds(bb); }
        // }
      } catch(e){}

    }
    if(document.readyState === 'complete'){
      initHomeMap();
    } else {
      window.addEventListener('load', initHomeMap);
    }
  })();
  </script>

  <script>
  (function(){
    function initTooltips(){
      try {
        // Bootstrap 5
        if (window.bootstrap && bootstrap.Tooltip) {
          document.querySelectorAll('[data-bs-toggle="tooltip"], [data-toggle="tooltip"]').forEach(function(el){
            if (!el._tt) { el._tt = new bootstrap.Tooltip(el); }
          });
        }
        // Bootstrap 4
        else if (window.jQuery && jQuery.fn && jQuery.fn.tooltip) {
          jQuery('[data-toggle="tooltip"], [data-bs-toggle="tooltip"]').tooltip();
        }
        // Fallback: make sure title is accessible
        else {
          document.querySelectorAll('[data-toggle="tooltip"], [data-bs-toggle="tooltip"]').forEach(function(el){
            var t = el.getAttribute('title');
            if (t && !el.getAttribute('aria-label')) el.setAttribute('aria-label', t);
          });
        }
      } catch(e){}
    }
    if (document.readyState === 'complete') { initTooltips(); }
    else { window.addEventListener('load', initTooltips); }
  })();
  </script>

<?php echo $__env->make('site_app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dextragr/public_html/realestate.dextragroups.com/resources/views/pages/property/list.blade.php ENDPATH**/ ?>