<?php $__env->startSection('head_title', getcong('site_name')); ?>

<?php $__env->startSection('head_url', Request::url()); ?>
<?php $__env->startSection('content'); ?>
    <?php if(count($banners) > 0): ?>
        <div class="hero-slider-wrap">
            <div class="swiper-container hero-swiper">
                <div class="swiper-wrapper">
                    <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $bannerLink = $banner->redirect_url ?? '';
                            $isExternal = $bannerLink && Str::startsWith($bannerLink, ['http://', 'https://']);
                            $bg = asset($banner->image_path ?? '');

                            // Ensure we always have an array even if DB row still stores plain string
                            $desc = is_array($banner->description)
                                ? $banner->description
                                : (json_decode($banner->description ?? '[]', true) ?:
                                []);
                        ?>

                        <div class="swiper-slide">
                            <?php if($bannerLink): ?>
                                <a href="<?php echo e($isExternal ? $bannerLink : url($bannerLink)); ?>"
                                    <?php if($isExternal): ?> rel="noopener noreferrer" <?php endif; ?> class="banner-link">
                            <?php endif; ?>

                            <div class="hero vfx2 section-padding" style="background-image:url('<?php echo e($bg); ?>')">
                                <div class="overlay"></div>
                                <div class="container vfx-posabs">
                                    <div class="row">
                                        <div class="col-md-10 offset-md-1">
                                            <div class="header-text vfx1">
                                                <p class="mb-12"><?php echo e($desc['small_title'] ?? ''); ?></p>
                                                <h1><?php echo e($desc['main_content'] ?? ''); ?></h1>
                                                <p><?php echo e($desc['bottom_content'] ?? ''); ?></p> 
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php if($bannerLink): ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <!-- Add Pagination -->
                <div class="swiper-pagination hero-swiper-pagination"></div>
                <!-- Add Navigation -->
                <div class="swiper-button-prev hero-swiper-prev"></div>
                <div class="swiper-button-next hero-swiper-next"></div>
            </div>
        </div>
    <?php endif; ?>

    <!--search section starts-->
    <div class="container">
        <div class="row">
            <div class="col-md-12">


                <?php echo e(html()->form('GET', url('/properties/search'))->attributes(['class' => 'vfx_hero_form_area vfx2 filter listing-filter bg-cb', 'id' => 'search', 'role' => 'form', 'style' => 'max-width:1120px;margin:0 auto;'])->open()); ?>


                <div class="row justify-content-center align-items-center">
                    <div class="col-12">
                        <h3 class="text-center text-muted">Find your perfect <span class="text-danger">workspace</span>
                        </h3>
                        <div class="vfx-type-tabs text-center mb-3">
                            <ul class="type-tabs-list"
                                style="list-style:none;padding:0;margin:0;display:inline-flex;flex-wrap:wrap;">
                                <li class="tab-item active" data-type-id=""
                                    style="padding:6px 14px;border-bottom:1px solid rgba(0,0,0,0.08);background:#fff;cursor:pointer;font-weight:600;color:#333;">
                                    All</li>
                                <?php $__currentLoopData = \App\Type::where('status', 1)->orderby('type_name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab_type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="tab-item" data-type-id="<?php echo e($tab_type->id); ?>"
                                        style="padding:6px 14px;border-bottom:1px solid rgba(0,0,0,0.06);background:transparent;cursor:pointer;font-weight:600;color:#333;">
                                        <?php echo e($tab_type->type_name); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-3 col-sm-12 pr-lg-0">
                        <div class="input-search">
                            <input type="text" name="search_text" id="search_text"
                                placeholder="<?php echo e(trans('words.search_by_title')); ?>">
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-3 col-sm-12 pr-lg-0">
                        <select name="purpose" class="vfx_hero_form_area_input vfx-custom-select-area">
                        </select>
                    </div>
                    <div class="col-xl-2 col-lg-3 col-sm-12 pr-lg-0" hidden>
                        <select name="type_id" class="vfx_hero_form_area_input vfx-custom-select-area">
                            <option value=""><?php echo e(trans('words.property_type')); ?></option>
                            <?php $__currentLoopData = \App\Type::where('status', 1)->orderby('type_name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($type_data->id); ?>"><?php echo e($type_data->type_name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-xl-2 col-lg-3 col-sm-12 pr-lg-0">
                        <select name="location_id" class="vfx_hero_form_area_input vfx-custom-select-area">
                            <option value=""><?php echo e(trans('words.city')); ?></option>
                            <?php $__currentLoopData = \App\Location::where('status', 1)->orderby('name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($location_data->id); ?>"><?php echo e($location_data->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-xl-2 col-lg-3 col-sm-12">
                        <div class="submit_btn">
                            <button class="btn vfx3" type="submit"><?php echo e(trans('words.search_property')); ?></button>
                        </div>
                    </div>
                </div>
                <?php echo e(html()->form()->close()); ?>

            </div>
        </div>
    </div>
    <!--search section ends-->

    <!-- Add banner Section -->
    <?php if(get_web_banner('home_top') != ''): ?>
        <div class="add_banner_section pb-0 mb-20">
            <div class="container">
                <div class="row">
                    <h3 class="advertisment-title title">Special Launch Price</h3>
                    <div class="col-md-12 advertisment">
                        <?php echo stripslashes(get_web_banner('home_top')); ?>

                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <!-- Add banner Section -->

    <!--Latest Property Starts-->
    <div class="vfx-trending-places bg-cb pb-30 pt-20">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title vid-item-section mb-15">
                        <h2><?php echo e(trans('words.latest_property')); ?></h2>
                        <span class="view-more">
                            <a href="<?php echo e(URL::to('latest')); ?>" title="view all"><?php echo e(trans('words.view_all')); ?><svg
                                    xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 512 512"
                                    style="vertical-align: text-top">
                                    <path fill="none" stroke="currentColor" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="60" d="m184 112l144 144l-144 144"></path>
                                </svg></a>
                        </span>
                    </div>
                </div>
                <div class="swiper-container vfx-latest-property-wrap">
                    <div class="swiper-wrapper">

                        <?php $__currentLoopData = $latest_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $latest_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="swiper-slide">
                                <div class="vfx-single-property-box-area">
                                    <div class="vfx-property-item"> <a class="vfx-property-img"
                                            href="<?php echo e(URL::to('properties/' . $latest_data->slug . '/' . $latest_data->id)); ?>"
                                            title="<?php echo e(stripslashes($latest_data->title)); ?>"><img
                                                src="<?php echo e(\URL::to('/' . $latest_data->image)); ?>" alt="image"
                                                title="image">
                                        </a>
                                        <ul class="vfx-feature-text">
                                            <?php if($latest_data->purpose == 'Rent'): ?>
                                                <li class="feature_cb"><span><?php echo e(trans('words.rent')); ?></span></li>
                                            <?php else: ?>
                                                <li class="feature_or"><span><?php echo e(trans('words.sale')); ?></span></li>
                                            <?php endif; ?>
                                            <?php if($latest_data->verified == 'YES'): ?>
                                                <li class="feature_cb verified_item"><i class="fa fa-check 1"
                                                        data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title="<?php echo e(trans('words.verified')); ?>"></i></li>
                                            <?php endif; ?>
                                        </ul>
                                        <div class="vfx-property-author-wrap">
                                            <p class="text-tlt"><?php echo e($latest_data->types->type_name); ?></p>
                                            <ul class="vfx-save-btn">

                                                <li data-toggle="tooltip" data-placement="top" title=""
                                                    data-original-title="Set Favourite"
                                                    class="favourite_property favourite_title_id<?php echo e($latest_data->id); ?>"
                                                    data-id="<?php echo e($latest_data->id); ?>">
                                                    <?php if(check_favourite('Property', $latest_data->id, isset(Auth::user()->id) ? Auth::user()->id : '')): ?>
                                                        <a href="Javascript:void(0);" title="fav"><i
                                                                class="fa fa-heart favourite_icon_id<?php echo e($latest_data->id); ?>"></i></a>
                                                    <?php else: ?>
                                                        <a href="Javascript:void(0);" title="fav"><i
                                                                class="fa fa-heart-o favourite_icon_id<?php echo e($latest_data->id); ?>"></i></a>
                                                    <?php endif; ?>
                                                </li>

                                            </ul>
                                        </div>
                                    </div>
                                    <div class="vfx-property-title-box-area">
                                        <h4><a href="<?php echo e(URL::to('properties/' . $latest_data->slug . '/' . $latest_data->id)); ?>"
                                                title="<?php echo e(stripslashes($latest_data->title)); ?>"><?php echo e(Str::limit(stripslashes($latest_data->title), 30)); ?></a>
                                        </h4>
                                        <div class="vfx-property-location"> <i class="fa fa-map-marker"></i>
                                            <p>
                                                <?php if(isset($latest_data->locations->name) and $latest_data->locations->name != ''): ?>
                                                    <?php echo e($latest_data->locations->name); ?>

                                                <?php else: ?>
                                                    <?php echo e(Str::limit(stripslashes($latest_data->address), 40)); ?>

                                                <?php endif; ?>
                                            </p>
                                        </div>
                                        <div class="trending-bottom">
                                            <div class="trend-left float-left">
                                                <div class="vfx-property-author-wrap">
                                                    <a href="<?php echo e(URL::to('properties/owner/' . $latest_data->user_id)); ?>"
                                                        class="property-author" title="user profile">

                                                        <?php if($latest_data->users->user_image): ?>
                                                            <img src="<?php echo e(\URL::to('upload/' . $latest_data->users->user_image)); ?>"
                                                                alt="user_image"
                                                                title="<?php echo e(stripslashes($latest_data->title)); ?>">
                                                        <?php else: ?>
                                                            <img src="<?php echo e(\URL::to('site_assets/images/user-default.jpg')); ?>"
                                                                alt="user" title="title">
                                                        <?php endif; ?>

                                                        <span><?php echo e($latest_data->users->name); ?></span>
                                                    </a>
                                                </div>
                                            </div>
                                            <a href="<?php echo e(URL::to('properties/' . $latest_data->slug . '/' . $latest_data->id)); ?>"
                                                class="vfx-trend-right float-right"
                                                title="<?php echo e(stripslashes($latest_data->title)); ?>">
                                                <div class="vfx-trend-open-price">
                                                    <?php echo e(html_entity_decode(getCurrencySymbols(getcong('currency_code')))); ?><?php echo e(number_format($latest_data->price)); ?>

                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <div class="vfx-latest-property-pagination"></div>
            </div>
        </div>
    </div>
    <!--Latest Property Ends-->

    <?php if(count($trending_list) > 0): ?>
        <!--Popular Property Starts-->
        <div class="vfx-trending-places our-story-bg-2 pb-30 mt-20">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="section-title vid-item-section mb-15">
                            <h2><?php echo e(trans('words.high_demand_properties_heading')); ?></h2>
                            <span class="view-more">
                                <a href="<?php echo e(URL::to('popular')); ?>" title="popular"><?php echo e(trans('words.view_all')); ?><svg
                                        xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                        viewBox="0 0 512 512" style="vertical-align: text-top">
                                        <path fill="none" stroke="currentColor" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-width="60" d="m184 112l144 144l-144 144">
                                        </path>
                                    </svg></a>
                            </span>
                        </div>
                    </div>
                    <div class="swiper-container vfx-popular-property-wrap">
                        <div class="swiper-wrapper">

                            <?php $__currentLoopData = $trending_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trending_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $property_info = \App\Property::find($trending_data->post_id);
                                ?>
                                <div class="swiper-slide">
                                    <div class="vfx-single-property-box-area">
                                        <div class="vfx-property-item"> <a class="vfx-property-img"
                                                href="<?php echo e(URL::to('properties/' . $property_info->slug . '/' . $property_info->id)); ?>"
                                                title="<?php echo e(stripslashes($property_info->title)); ?>"><img
                                                    src="<?php echo e(\URL::to('/' . $property_info->image)); ?>" alt="image"
                                                    title="image"> </a>
                                            <ul class="vfx-feature-text">
                                                <?php if($property_info->purpose == 'Rent'): ?>
                                                    <li class="feature_cb"><span><?php echo e(trans('words.rent')); ?></span></li>
                                                <?php else: ?>
                                                    <li class="feature_or"><span><?php echo e(trans('words.sale')); ?></span></li>
                                                <?php endif; ?>

                                                <?php if($property_info->verified == 'YES'): ?>
                                                    <li class="feature_cb verified_item"><i class="fa fa-check 1"
                                                            data-toggle="tooltip" data-placement="top" title=""
                                                            data-original-title="<?php echo e(trans('words.verified')); ?>"></i></li>
                                                <?php endif; ?>
                                            </ul>
                                            <div class="vfx-property-author-wrap">
                                                <p class="text-tlt"><?php echo e($property_info->types->type_name); ?></p>
                                                <ul class="vfx-save-btn">

                                                    <li data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title="Set Favourite"
                                                        class="favourite_property favourite_title_id<?php echo e($property_info->id); ?>"
                                                        data-id="<?php echo e($property_info->id); ?>">
                                                        <?php if(check_favourite('Property', $property_info->id, isset(Auth::user()->id) ? Auth::user()->id : '')): ?>
                                                            <a href="Javascript:void(0);" title="view"><i
                                                                    class="fa fa-heart favourite_icon_id<?php echo e($property_info->id); ?>"></i></a>
                                                        <?php else: ?>
                                                            <a href="Javascript:void(0);" title="view"><i
                                                                    class="fa fa-heart-o favourite_icon_id<?php echo e($property_info->id); ?>"></i></a>
                                                        <?php endif; ?>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                        <div class="vfx-property-title-box-area">
                                            <h4><a href="<?php echo e(URL::to('properties/' . $property_info->slug . '/' . $property_info->id)); ?>"
                                                    title="<?php echo e(stripslashes($property_info->title)); ?>"><?php echo e(Str::limit(stripslashes($property_info->title), 30)); ?></a>
                                            </h4>
                                            <div class="vfx-property-location"> <i class="fa fa-map-marker"></i>
                                                <p>
                                                    <?php if(isset($property_info->locations->name) and $property_info->locations->name != ''): ?>
                                                        <?php echo e($property_info->locations->name); ?>

                                                    <?php else: ?>
                                                        <?php echo e(Str::limit(stripslashes($property_info->address), 40)); ?>

                                                    <?php endif; ?>
                                                </p>
                                            </div>
                                            <div class="trending-bottom">
                                                <div class="trend-left float-left">
                                                    <div class="vfx-property-author-wrap">
                                                        <a href="<?php echo e(URL::to('properties/owner/' . $property_info->user_id)); ?>"
                                                            class="property-author">

                                                            <?php if($property_info->users->user_image): ?>
                                                                <img src="<?php echo e(\URL::to('upload/' . $property_info->users->user_image)); ?>"
                                                                    alt="user_image"
                                                                    title="<?php echo e(stripslashes($property_info->title)); ?>">
                                                            <?php else: ?>
                                                                <img src="<?php echo e(\URL::to('site_assets/images/user-default.jpg')); ?>"
                                                                    alt="user_image"
                                                                    title="<?php echo e(stripslashes($property_info->title)); ?>">
                                                            <?php endif; ?>

                                                            <span><?php echo e($property_info->users->name); ?></span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <a href="<?php echo e(URL::to('properties/' . $property_info->slug . '/' . $property_info->id)); ?>"
                                                    class="vfx-trend-right float-right"
                                                    title="<?php echo e(stripslashes($property_info->title)); ?>">
                                                    <div class="vfx-trend-open-price">
                                                        <?php echo e(html_entity_decode(getCurrencySymbols(getcong('currency_code')))); ?><?php echo e(number_format($property_info->price)); ?>

                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                        </div>
                    </div>
                    <div class="vfx-popular-property-pagination"></div>
                </div>
            </div>
        </div>
        <!--Popular Property Ends-->
    <?php endif; ?>

    <?php if(count($trending_list) > 0): ?>
        <!--High-Demand Properties Starts-->
        <div class="vfx-trending-places bg-cb pb-30 pt-20">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="section-title vid-item-section mb-15">
                            <h2><?php echo e(trans('words.trending_now')); ?></h2>
                            <span class="view-more">
                                <a href="<?php echo e(URL::to('popular')); ?>" title="popular"><?php echo e(trans('words.view_all')); ?><svg
                                        xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                        viewBox="0 0 512 512" style="vertical-align: text-top">
                                        <path fill="none" stroke="currentColor" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-width="60" d="m184 112l144 144l-144 144">
                                        </path>
                                    </svg></a>
                            </span>
                        </div>
                    </div>
                    <div class="swiper-container vfx-popular-property-wrap">
                        <div class="swiper-wrapper">

                            <?php $__currentLoopData = $trending_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trending_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $property_info = \App\Property::find($trending_data->post_id);
                                ?>
                                <div class="swiper-slide">
                                    <div class="vfx-single-property-box-area">
                                        <div class="vfx-property-item"> <a class="vfx-property-img"
                                                href="<?php echo e(URL::to('properties/' . $property_info->slug . '/' . $property_info->id)); ?>"
                                                title="<?php echo e(stripslashes($property_info->title)); ?>"><img
                                                    src="<?php echo e(\URL::to('/' . $property_info->image)); ?>" alt="image"
                                                    title="image"> </a>
                                            <ul class="vfx-feature-text">
                                                <?php if($property_info->purpose == 'Rent'): ?>
                                                    <li class="feature_cb"><span><?php echo e(trans('words.rent')); ?></span></li>
                                                <?php else: ?>
                                                    <li class="feature_or"><span><?php echo e(trans('words.sale')); ?></span></li>
                                                <?php endif; ?>

                                                <?php if($property_info->verified == 'YES'): ?>
                                                    <li class="feature_cb verified_item"><i class="fa fa-check 1"
                                                            data-toggle="tooltip" data-placement="top" title=""
                                                            data-original-title="<?php echo e(trans('words.verified')); ?>"></i></li>
                                                <?php endif; ?>
                                            </ul>
                                            <div class="vfx-property-author-wrap">
                                                <p class="text-tlt"><?php echo e($property_info->types->type_name); ?></p>
                                                <ul class="vfx-save-btn">

                                                    <li data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title="Set Favourite"
                                                        class="favourite_property favourite_title_id<?php echo e($property_info->id); ?>"
                                                        data-id="<?php echo e($property_info->id); ?>">
                                                        <?php if(check_favourite('Property', $property_info->id, isset(Auth::user()->id) ? Auth::user()->id : '')): ?>
                                                            <a href="Javascript:void(0);" title="view"><i
                                                                    class="fa fa-heart favourite_icon_id<?php echo e($property_info->id); ?>"></i></a>
                                                        <?php else: ?>
                                                            <a href="Javascript:void(0);" title="view"><i
                                                                    class="fa fa-heart-o favourite_icon_id<?php echo e($property_info->id); ?>"></i></a>
                                                        <?php endif; ?>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                        <div class="vfx-property-title-box-area">
                                            <h4><a href="<?php echo e(URL::to('properties/' . $property_info->slug . '/' . $property_info->id)); ?>"
                                                    title="<?php echo e(stripslashes($property_info->title)); ?>"><?php echo e(Str::limit(stripslashes($property_info->title), 30)); ?></a>
                                            </h4>
                                            <div class="vfx-property-location"> <i class="fa fa-map-marker"></i>
                                                <p>
                                                    <?php if(isset($property_info->locations->name) and $property_info->locations->name != ''): ?>
                                                        <?php echo e($property_info->locations->name); ?>

                                                    <?php else: ?>
                                                        <?php echo e(Str::limit(stripslashes($property_info->address), 40)); ?>

                                                    <?php endif; ?>
                                                </p>
                                            </div>
                                            <div class="trending-bottom">
                                                <div class="trend-left float-left">
                                                    <div class="vfx-property-author-wrap">
                                                        <a href="<?php echo e(URL::to('properties/owner/' . $property_info->user_id)); ?>"
                                                            class="property-author">

                                                            <?php if($property_info->users->user_image): ?>
                                                                <img src="<?php echo e(\URL::to('upload/' . $property_info->users->user_image)); ?>"
                                                                    alt="user_image"
                                                                    title="<?php echo e(stripslashes($property_info->title)); ?>">
                                                            <?php else: ?>
                                                                <img src="<?php echo e(\URL::to('site_assets/images/user-default.jpg')); ?>"
                                                                    alt="user_image"
                                                                    title="<?php echo e(stripslashes($property_info->title)); ?>">
                                                            <?php endif; ?>

                                                            <span><?php echo e($property_info->users->name); ?></span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <a href="<?php echo e(URL::to('properties/' . $property_info->slug . '/' . $property_info->id)); ?>"
                                                    class="vfx-trend-right float-right"
                                                    title="<?php echo e(stripslashes($property_info->title)); ?>">
                                                    <div class="vfx-trend-open-price">
                                                        <?php echo e(html_entity_decode(getCurrencySymbols(getcong('currency_code')))); ?><?php echo e(number_format($property_info->price)); ?>

                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                        </div>
                    </div>
                    <div class="vfx-popular-property-pagination"></div>
                </div>
            </div>
        </div>
        <!--High-Demand Properties Ends-->
    <?php endif; ?>

    <?php if(count($trending_list) > 0): ?>
        <!--Popular Property Starts-->
        <div class="vfx-trending-places our-story-bg-2 pb-30 mt-20">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="section-title vid-item-section mb-15">
                            <h2>Apartments for Sale & Rent</h2>
                            <span class="view-more">
                                <a href="<?php echo e(URL::to('popular')); ?>" title="popular"><?php echo e(trans('words.view_all')); ?><svg
                                        xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                        viewBox="0 0 512 512" style="vertical-align: text-top">
                                        <path fill="none" stroke="currentColor" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-width="60" d="m184 112l144 144l-144 144">
                                        </path>
                                    </svg></a>
                            </span>
                        </div>
                    </div>
                    <div class="swiper-container vfx-popular-property-wrap">
                        <div class="swiper-wrapper">

                            <?php $__currentLoopData = $trending_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trending_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $property_info = \App\Property::find($trending_data->post_id);
                                ?>
                                <div class="swiper-slide">
                                    <div class="vfx-single-property-box-area">
                                        <div class="vfx-property-item"> <a class="vfx-property-img"
                                                href="<?php echo e(URL::to('properties/' . $property_info->slug . '/' . $property_info->id)); ?>"
                                                title="<?php echo e(stripslashes($property_info->title)); ?>"><img
                                                    src="<?php echo e(\URL::to('/' . $property_info->image)); ?>" alt="image"
                                                    title="image"> </a>
                                            <ul class="vfx-feature-text">
                                                <?php if($property_info->purpose == 'Rent'): ?>
                                                    <li class="feature_cb"><span><?php echo e(trans('words.rent')); ?></span></li>
                                                <?php else: ?>
                                                    <li class="feature_or"><span><?php echo e(trans('words.sale')); ?></span></li>
                                                <?php endif; ?>

                                                <?php if($property_info->verified == 'YES'): ?>
                                                    <li class="feature_cb verified_item"><i class="fa fa-check 1"
                                                            data-toggle="tooltip" data-placement="top" title=""
                                                            data-original-title="<?php echo e(trans('words.verified')); ?>"></i></li>
                                                <?php endif; ?>
                                            </ul>
                                            <div class="vfx-property-author-wrap">
                                                <p class="text-tlt"><?php echo e($property_info->types->type_name); ?></p>
                                                <ul class="vfx-save-btn">

                                                    <li data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title="Set Favourite"
                                                        class="favourite_property favourite_title_id<?php echo e($property_info->id); ?>"
                                                        data-id="<?php echo e($property_info->id); ?>">
                                                        <?php if(check_favourite('Property', $property_info->id, isset(Auth::user()->id) ? Auth::user()->id : '')): ?>
                                                            <a href="Javascript:void(0);" title="view"><i
                                                                    class="fa fa-heart favourite_icon_id<?php echo e($property_info->id); ?>"></i></a>
                                                        <?php else: ?>
                                                            <a href="Javascript:void(0);" title="view"><i
                                                                    class="fa fa-heart-o favourite_icon_id<?php echo e($property_info->id); ?>"></i></a>
                                                        <?php endif; ?>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                        <div class="vfx-property-title-box-area">
                                            <h4><a href="<?php echo e(URL::to('properties/' . $property_info->slug . '/' . $property_info->id)); ?>"
                                                    title="<?php echo e(stripslashes($property_info->title)); ?>"><?php echo e(Str::limit(stripslashes($property_info->title), 30)); ?></a>
                                            </h4>
                                            <div class="vfx-property-location"> <i class="fa fa-map-marker"></i>
                                                <p>
                                                    <?php if(isset($property_info->locations->name) and $property_info->locations->name != ''): ?>
                                                        <?php echo e($property_info->locations->name); ?>

                                                    <?php else: ?>
                                                        <?php echo e(Str::limit(stripslashes($property_info->address), 40)); ?>

                                                    <?php endif; ?>
                                                </p>
                                            </div>
                                            <div class="trending-bottom">
                                                <div class="trend-left float-left">
                                                    <div class="vfx-property-author-wrap">
                                                        <a href="<?php echo e(URL::to('properties/owner/' . $property_info->user_id)); ?>"
                                                            class="property-author">

                                                            <?php if($property_info->users->user_image): ?>
                                                                <img src="<?php echo e(\URL::to('upload/' . $property_info->users->user_image)); ?>"
                                                                    alt="user_image"
                                                                    title="<?php echo e(stripslashes($property_info->title)); ?>">
                                                            <?php else: ?>
                                                                <img src="<?php echo e(\URL::to('site_assets/images/user-default.jpg')); ?>"
                                                                    alt="user_image"
                                                                    title="<?php echo e(stripslashes($property_info->title)); ?>">
                                                            <?php endif; ?>

                                                            <span><?php echo e($property_info->users->name); ?></span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <a href="<?php echo e(URL::to('properties/' . $property_info->slug . '/' . $property_info->id)); ?>"
                                                    class="vfx-trend-right float-right"
                                                    title="<?php echo e(stripslashes($property_info->title)); ?>">
                                                    <div class="vfx-trend-open-price">
                                                        <?php echo e(html_entity_decode(getCurrencySymbols(getcong('currency_code')))); ?><?php echo e(number_format($property_info->price)); ?>

                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                        </div>
                    </div>
                    <div class="vfx-popular-property-pagination"></div>
                </div>
            </div>
        </div>
        <!--Popular Property Ends-->
    <?php endif; ?>


    <?php if(count($trending_list) > 0): ?>
        <!--High-Demand Properties Starts-->
        <div class="vfx-trending-places bg-cb pb-30 pt-20">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="section-title vid-item-section mb-15">
                            <h2>High-Demand Commercial Listings</h2>
                            <span class="view-more">
                                <a href="<?php echo e(URL::to('popular')); ?>" title="popular"><?php echo e(trans('words.view_all')); ?><svg
                                        xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                        viewBox="0 0 512 512" style="vertical-align: text-top">
                                        <path fill="none" stroke="currentColor" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-width="60" d="m184 112l144 144l-144 144">
                                        </path>
                                    </svg></a>
                            </span>
                        </div>
                    </div>
                    <div class="swiper-container vfx-popular-property-wrap">
                        <div class="swiper-wrapper">

                            <?php $__currentLoopData = $trending_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trending_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $property_info = \App\Property::find($trending_data->post_id);
                                ?>
                                <div class="swiper-slide">
                                    <div class="vfx-single-property-box-area">
                                        <div class="vfx-property-item"> <a class="vfx-property-img"
                                                href="<?php echo e(URL::to('properties/' . $property_info->slug . '/' . $property_info->id)); ?>"
                                                title="<?php echo e(stripslashes($property_info->title)); ?>"><img
                                                    src="<?php echo e(\URL::to('/' . $property_info->image)); ?>" alt="image"
                                                    title="image"> </a>
                                            <ul class="vfx-feature-text">
                                                <?php if($property_info->purpose == 'Rent'): ?>
                                                    <li class="feature_cb"><span><?php echo e(trans('words.rent')); ?></span></li>
                                                <?php else: ?>
                                                    <li class="feature_or"><span><?php echo e(trans('words.sale')); ?></span></li>
                                                <?php endif; ?>

                                                <?php if($property_info->verified == 'YES'): ?>
                                                    <li class="feature_cb verified_item"><i class="fa fa-check 1"
                                                            data-toggle="tooltip" data-placement="top" title=""
                                                            data-original-title="<?php echo e(trans('words.verified')); ?>"></i></li>
                                                <?php endif; ?>
                                            </ul>
                                            <div class="vfx-property-author-wrap">
                                                <p class="text-tlt"><?php echo e($property_info->types->type_name); ?></p>
                                                <ul class="vfx-save-btn">

                                                    <li data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title="Set Favourite"
                                                        class="favourite_property favourite_title_id<?php echo e($property_info->id); ?>"
                                                        data-id="<?php echo e($property_info->id); ?>">
                                                        <?php if(check_favourite('Property', $property_info->id, isset(Auth::user()->id) ? Auth::user()->id : '')): ?>
                                                            <a href="Javascript:void(0);" title="view"><i
                                                                    class="fa fa-heart favourite_icon_id<?php echo e($property_info->id); ?>"></i></a>
                                                        <?php else: ?>
                                                            <a href="Javascript:void(0);" title="view"><i
                                                                    class="fa fa-heart-o favourite_icon_id<?php echo e($property_info->id); ?>"></i></a>
                                                        <?php endif; ?>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                        <div class="vfx-property-title-box-area">
                                            <h4><a href="<?php echo e(URL::to('properties/' . $property_info->slug . '/' . $property_info->id)); ?>"
                                                    title="<?php echo e(stripslashes($property_info->title)); ?>"><?php echo e(Str::limit(stripslashes($property_info->title), 30)); ?></a>
                                            </h4>
                                            <div class="vfx-property-location"> <i class="fa fa-map-marker"></i>
                                                <p>
                                                    <?php if(isset($property_info->locations->name) and $property_info->locations->name != ''): ?>
                                                        <?php echo e($property_info->locations->name); ?>

                                                    <?php else: ?>
                                                        <?php echo e(Str::limit(stripslashes($property_info->address), 40)); ?>

                                                    <?php endif; ?>
                                                </p>
                                            </div>
                                            <div class="trending-bottom">
                                                <div class="trend-left float-left">
                                                    <div class="vfx-property-author-wrap">
                                                        <a href="<?php echo e(URL::to('properties/owner/' . $property_info->user_id)); ?>"
                                                            class="property-author">

                                                            <?php if($property_info->users->user_image): ?>
                                                                <img src="<?php echo e(\URL::to('upload/' . $property_info->users->user_image)); ?>"
                                                                    alt="user_image"
                                                                    title="<?php echo e(stripslashes($property_info->title)); ?>">
                                                            <?php else: ?>
                                                                <img src="<?php echo e(\URL::to('site_assets/images/user-default.jpg')); ?>"
                                                                    alt="user_image"
                                                                    title="<?php echo e(stripslashes($property_info->title)); ?>">
                                                            <?php endif; ?>

                                                            <span><?php echo e($property_info->users->name); ?></span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <a href="<?php echo e(URL::to('properties/' . $property_info->slug . '/' . $property_info->id)); ?>"
                                                    class="vfx-trend-right float-right"
                                                    title="<?php echo e(stripslashes($property_info->title)); ?>">
                                                    <div class="vfx-trend-open-price">
                                                        <?php echo e(html_entity_decode(getCurrencySymbols(getcong('currency_code')))); ?><?php echo e(number_format($property_info->price)); ?>

                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                        </div>
                    </div>
                    <div class="vfx-popular-property-pagination"></div>
                </div>
            </div>
        </div>
        <!--High-Demand Properties Ends-->
    <?php endif; ?>

    <?php if(count($trending_list) > 0): ?>
        <!--Popular Property Starts-->
        <div class="vfx-trending-places our-story-bg-2 pb-30 mt-20">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="section-title vid-item-section mb-15">
                            <h2>Most Searched Properties</h2>
                            <span class="view-more">
                                <a href="<?php echo e(URL::to('popular')); ?>" title="popular"><?php echo e(trans('words.view_all')); ?><svg
                                        xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                        viewBox="0 0 512 512" style="vertical-align: text-top">
                                        <path fill="none" stroke="currentColor" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-width="60" d="m184 112l144 144l-144 144">
                                        </path>
                                    </svg></a>
                            </span>
                        </div>
                    </div>
                    <div class="swiper-container vfx-popular-property-wrap">
                        <div class="swiper-wrapper">

                            <?php $__currentLoopData = $trending_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trending_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $property_info = \App\Property::find($trending_data->post_id);
                                ?>
                                <div class="swiper-slide">
                                    <div class="vfx-single-property-box-area">
                                        <div class="vfx-property-item"> <a class="vfx-property-img"
                                                href="<?php echo e(URL::to('properties/' . $property_info->slug . '/' . $property_info->id)); ?>"
                                                title="<?php echo e(stripslashes($property_info->title)); ?>"><img
                                                    src="<?php echo e(\URL::to('/' . $property_info->image)); ?>" alt="image"
                                                    title="image"> </a>
                                            <ul class="vfx-feature-text">
                                                <?php if($property_info->purpose == 'Rent'): ?>
                                                    <li class="feature_cb"><span><?php echo e(trans('words.rent')); ?></span></li>
                                                <?php else: ?>
                                                    <li class="feature_or"><span><?php echo e(trans('words.sale')); ?></span></li>
                                                <?php endif; ?>

                                                <?php if($property_info->verified == 'YES'): ?>
                                                    <li class="feature_cb verified_item"><i class="fa fa-check 1"
                                                            data-toggle="tooltip" data-placement="top" title=""
                                                            data-original-title="<?php echo e(trans('words.verified')); ?>"></i></li>
                                                <?php endif; ?>
                                            </ul>
                                            <div class="vfx-property-author-wrap">
                                                <p class="text-tlt"><?php echo e($property_info->types->type_name); ?></p>
                                                <ul class="vfx-save-btn">

                                                    <li data-toggle="tooltip" data-placement="top" title=""
                                                        data-original-title="Set Favourite"
                                                        class="favourite_property favourite_title_id<?php echo e($property_info->id); ?>"
                                                        data-id="<?php echo e($property_info->id); ?>">
                                                        <?php if(check_favourite('Property', $property_info->id, isset(Auth::user()->id) ? Auth::user()->id : '')): ?>
                                                            <a href="Javascript:void(0);" title="view"><i
                                                                    class="fa fa-heart favourite_icon_id<?php echo e($property_info->id); ?>"></i></a>
                                                        <?php else: ?>
                                                            <a href="Javascript:void(0);" title="view"><i
                                                                    class="fa fa-heart-o favourite_icon_id<?php echo e($property_info->id); ?>"></i></a>
                                                        <?php endif; ?>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                        <div class="vfx-property-title-box-area">
                                            <h4><a href="<?php echo e(URL::to('properties/' . $property_info->slug . '/' . $property_info->id)); ?>"
                                                    title="<?php echo e(stripslashes($property_info->title)); ?>"><?php echo e(Str::limit(stripslashes($property_info->title), 30)); ?></a>
                                            </h4>
                                            <div class="vfx-property-location"> <i class="fa fa-map-marker"></i>
                                                <p>
                                                    <?php if(isset($property_info->locations->name) and $property_info->locations->name != ''): ?>
                                                        <?php echo e($property_info->locations->name); ?>

                                                    <?php else: ?>
                                                        <?php echo e(Str::limit(stripslashes($property_info->address), 40)); ?>

                                                    <?php endif; ?>
                                                </p>
                                            </div>
                                            <div class="trending-bottom">
                                                <div class="trend-left float-left">
                                                    <div class="vfx-property-author-wrap">
                                                        <a href="<?php echo e(URL::to('properties/owner/' . $property_info->user_id)); ?>"
                                                            class="property-author">

                                                            <?php if($property_info->users->user_image): ?>
                                                                <img src="<?php echo e(\URL::to('upload/' . $property_info->users->user_image)); ?>"
                                                                    alt="user_image"
                                                                    title="<?php echo e(stripslashes($property_info->title)); ?>">
                                                            <?php else: ?>
                                                                <img src="<?php echo e(\URL::to('site_assets/images/user-default.jpg')); ?>"
                                                                    alt="user_image"
                                                                    title="<?php echo e(stripslashes($property_info->title)); ?>">
                                                            <?php endif; ?>

                                                            <span><?php echo e($property_info->users->name); ?></span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <a href="<?php echo e(URL::to('properties/' . $property_info->slug . '/' . $property_info->id)); ?>"
                                                    class="vfx-trend-right float-right"
                                                    title="<?php echo e(stripslashes($property_info->title)); ?>">
                                                    <div class="vfx-trend-open-price">
                                                        <?php echo e(html_entity_decode(getCurrencySymbols(getcong('currency_code')))); ?><?php echo e(number_format($property_info->price)); ?>

                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                        </div>
                    </div>
                    <div class="vfx-popular-property-pagination"></div>
                </div>
            </div>
        </div>
        <!--Popular Property Ends-->
    <?php endif; ?>

    <!-- Add banner Section -->
    <?php if(get_web_banner('home_bottom') != ''): ?>
        <div class="add_banner_section pt-0">
            <div class="container">
                <div class="row">
                    <h3 class="advertisment-title">Modern Solutions for You</h3>
                    <div class="col-md-12 advertisment">
                        <?php echo stripslashes(get_web_banner('home_bottom')); ?>

                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <span class="vfx-scroll-top-btn"><i class="lnr lnr-arrow-up"></i></span>


    <!--Page Wrapper ends-->
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        // Initialize hero Swiper autoplay slider
        document.addEventListener('DOMContentLoaded', function() {
            'use strict';
            if (typeof Swiper !== 'undefined' && document.querySelector('.hero-swiper')) {
                new Swiper('.hero-swiper', {
                    loop: true,
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false,
                    },
                    effect: 'fade',
                    fadeEffect: {
                        crossFade: true
                    },
                    pagination: {
                        el: '.hero-swiper-pagination',
                        clickable: true,
                    },
                    navigation: {
                        nextEl: '.hero-swiper-next',
                        prevEl: '.hero-swiper-prev',
                    },
                    speed: 800,
                    allowTouchMove: true
                });
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            // Type tabs: clicking a tab sets the type_id value (supports select or hidden input)
            var tabs = document.querySelectorAll('.vfx-type-tabs .tab-item');
            var typeSelect = document.querySelector('select[name="type_id"]');
            var typeInput = document.querySelector('input[name="type_id"]');
            var $typeSelect = (window.jQuery && typeSelect) ? jQuery(typeSelect) : null;
            // purpose select
            var purposeSelect = document.querySelector('select[name="purpose"]');
            var $purposeSelect = (window.jQuery && purposeSelect) ? jQuery(purposeSelect) : null;
            // URL to fetch purpose list (server route)
            var getPurposeUrl = "<?php echo e(url('/properties/get-purpose-list')); ?>";

            if (tabs.length && (typeSelect || typeInput)) {
                tabs.forEach(function(tab) {
                    tab.addEventListener('click', function() {
                        tabs.forEach(function(t) {
                            t.classList.remove('active');
                            t.style.background = 'transparent';
                            t.style.color = '#333';
                        });
                        tab.classList.add('active');
                        tab.style.background = '#f7f7f7';
                        tab.style.color = '#d8232a';
                        var id = tab.getAttribute('data-type-id') || '';

                        if (typeSelect) {
                            // set native select value and notify plugin
                            try {
                                typeSelect.value = id;
                                if ($typeSelect && typeof $typeSelect.niceSelect === 'function') {
                                    $typeSelect.val(id);
                                    $typeSelect.trigger('change');
                                    // refresh the nice-select display
                                    $typeSelect.niceSelect('update');
                                } else {
                                    // dispatch change event for vanilla listeners
                                    var evt = new Event('change', {
                                        bubbles: true
                                    });
                                    typeSelect.dispatchEvent(evt);
                                }
                            } catch (e) {
                                console.error(e);
                            }
                            // After setting the type, fetch purpose options for this type and update the purpose select
                            try {
                                if (purposeSelect && getPurposeUrl) {
                                    // preserve a default placeholder
                                    var placeholder = '<option value="">Select Purpose</option>';

                                    // helper: build unique options from an array of items
                                    function buildUniqueOptions(items, includePlaceholder) {
                                        var seen = {};
                                        var html = includePlaceholder ? placeholder : '';
                                        items.forEach(function(it) {
                                            var value = (it && (it.value || it.id)) || it ||
                                                '';
                                            var label = (it && (it.label || it.name || it
                                                .text)) || it || '';
                                            var key = String(value);
                                            if (!seen[key]) {
                                                seen[key] = true;
                                                html += '<option value="' + value + '">' +
                                                    label + '</option>';
                                            }
                                        });
                                        return html;
                                    }

                                    // helper: parse HTML <option> string into array of {value,label}
                                    function parseOptionsHtml(html) {
                                        var tmp = document.createElement('div');
                                        tmp.innerHTML = '<select>' + html + '</select>';
                                        var opts = tmp.querySelectorAll('option');
                                        var arr = [];
                                        opts.forEach(function(o) {
                                            arr.push({
                                                value: o.value,
                                                label: o.textContent
                                            });
                                        });
                                        return arr;
                                    }

                                    // helper: apply options and reinit nice-select safely
                                    function applyPurposeOptionsFromArray(arr, keepPlaceholder) {
                                        var html = buildUniqueOptions(arr, keepPlaceholder);
                                        purposeSelect.innerHTML = html;
                                        if ($purposeSelect && typeof $purposeSelect.niceSelect ===
                                            'function') {
                                            try {
                                                var $pwrap = $purposeSelect.next('.nice-select');
                                                if ($pwrap.length) {
                                                    $pwrap.remove();
                                                }
                                                $purposeSelect.css('display', '');
                                                $purposeSelect.niceSelect();
                                            } catch (err) {
                                                /* ignore */
                                            }
                                        }
                                    }

                                    // Use jQuery if available
                                    if (window.jQuery) {
                                        jQuery.get(getPurposeUrl, {
                                            type_id: id
                                        }, function(resp) {
                                            if (Array.isArray(resp)) {
                                                applyPurposeOptionsFromArray(resp, true);
                                            } else if (typeof resp === 'string') {
                                                if (resp.indexOf('<option') !== -1) {
                                                    var arr = parseOptionsHtml(resp);
                                                    applyPurposeOptionsFromArray(arr,
                                                        false);
                                                } else {
                                                    // plain string -> treat as single option
                                                    applyPurposeOptionsFromArray([resp],
                                                        true);
                                                }
                                            } else {
                                                // fallback
                                                purposeSelect.innerHTML = placeholder;
                                                if ($purposeSelect && typeof $purposeSelect
                                                    .niceSelect === 'function') {
                                                    try {
                                                        $purposeSelect.next('.nice-select')
                                                            .remove();
                                                        $purposeSelect.css('display', '');
                                                        $purposeSelect.niceSelect();
                                                    } catch (e) {}
                                                }
                                            }
                                        }, 'json').fail(function(xhr) {
                                            var txt = xhr.responseText || '';
                                            if (txt.indexOf('<option') !== -1) {
                                                var arr = parseOptionsHtml(txt);
                                                applyPurposeOptionsFromArray(arr, false);
                                            }
                                        });
                                    } else {
                                        // fetch fallback
                                        fetch(getPurposeUrl + '?type_id=' + encodeURIComponent(id))
                                            .then(function(r) {
                                                return r.text();
                                            })
                                            .then(function(text) {
                                                if (text.indexOf('<option') !== -1) {
                                                    var arr = parseOptionsHtml(text);
                                                    applyPurposeOptionsFromArray(arr, false);
                                                } else {
                                                    try {
                                                        var j = JSON.parse(text);
                                                        if (Array.isArray(j)) {
                                                            applyPurposeOptionsFromArray(j,
                                                                true);
                                                        } else {
                                                            purposeSelect.innerHTML =
                                                                placeholder;
                                                        }
                                                    } catch (e) {
                                                        purposeSelect.innerHTML = placeholder;
                                                    }
                                                }
                                            }).catch(function() {
                                                /* noop */
                                            });
                                    }
                                }
                            } catch (ee) {
                                console.error(ee);
                            }
                        } else if (typeInput) {
                            typeInput.value = id;
                        }
                    });
                });

                // initialize active from select/input value
                var current = (typeSelect && typeSelect.value) || (typeInput && typeInput.value) || '';
                var activeTab = document.querySelector('.vfx-type-tabs .tab-item[data-type-id="' + current + '"]');
                if (activeTab) {
                    tabs.forEach(function(t) {
                        t.classList.remove('active');
                        t.style.background = 'transparent';
                        t.style.color = '#333';
                    });
                    activeTab.classList.add('active');
                    activeTab.style.background = '#f7f7f7';
                    activeTab.style.color = '#d8232a';
                    // trigger click to load purpose options for the active tab on page load
                    try {
                        activeTab.click();
                    } catch (e) {
                        /* ignore */
                    }
                } else {
                    // no active tab found - load for first tab
                    try {
                        if (tabs[0]) tabs[0].click();
                    } catch (e) {
                        /* ignore */
                    }
                }
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('site_app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\USER\Documents\Dextra Properties\realestate.dextragroups.com 30-08-2025@3\realestate.dextragroups.com\resources\views/pages/index.blade.php ENDPATH**/ ?>