

<?php $__env->startSection('head_title', stripslashes($property_info->title) . ' - ' . getcong('site_name')); ?>

<?php $__env->startSection('head_description', Str::limit(stripslashes($property_info->description), 160)); ?>

<?php $__env->startSection('head_image', URL::to('/' . $property_info->image)); ?>

<?php $__env->startSection('head_url', Request::url()); ?>

<?php $__env->startSection('content'); ?>

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Product",
        "name": "<?php echo e(stripslashes($property_info->title)); ?>",
        "description": "<?php echo e(Str::limit(stripslashes(strip_tags($property_info->description)),155)); ?>",
        "sku": "<?php echo e($property_info->reference_number); ?>",
        "image":[
            <?php $__currentLoopData = $gallery_images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery_img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                "<?php echo e(\URL::to('/'.$gallery_img->image)); ?>",
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            "<?php echo e(\URL::to('/'.$property_info->image)); ?>"
        ],
        "offers": {
            "@type": "Offer",
            "priceCurrency": "<?php echo e(getcong('currency_code')); ?>",
            "price": "<?php echo e($property_info->price); ?>",
            "availability": "https://schema.org/InStock",
            "url": "<?php echo e(URL::to('properties/'.$property_info->slug.'/'.$property_info->id)); ?>"
             
        },
        "additionalProperty": [
            {
                "@type": "PropertyValue",
                "name": "Bedrooms",
                "value": "<?php echo e($property_info->bedrooms); ?>"
            },
            {
                "@type": "PropertyValue",
                "name": "Bathrooms",
                "value": "<?php echo e($property_info->bathrooms); ?>"
            },
            {
                "@type": "PropertyValue",
                "name": "Total Area",
                "value": "<?php echo e($property_info->area); ?>"
            }
        ],
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "<?php echo e(stripslashes($property_info->address)); ?>",
            "addressLocality": "<?php echo e(get_location_info($property_info->location_id,'name')); ?>"
        }
    }
    </script>

    <!--Breadcrumb section starts-->
    <div class="breadcrumb-section bg-xs"
        style="background-image: url(<?php echo e(URL::asset('site_assets/images/breadcrumb-1.jpg')); ?>)">
        <div class="overlay op-2"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-8 offset-md-2 text-center">
                    <div class="breadcrumb-menu">
                        <h2><?php echo e(trans('words.property_text')); ?> </h2>
                        <span><a href="<?php echo e(URL::to('/')); ?>"
                                title="<?php echo e(trans('words.home')); ?>"><?php echo e(trans('words.home')); ?></a></span>
                        <span><?php echo e(trans('words.property_text')); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--Breadcrumb section ends-->


    
    <div class="property-details-wrap bg-cb">

        <?php if(get_web_banner('details_top') != ''): ?>
            <div class="add_banner_section pb-0">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <?php echo stripslashes(get_web_banner('details_top')); ?>

                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>


        <!--Listing Details Info starts-->
        <div class="single-property-details vfx1">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-lg-12">
                        <div class="single-property-header mt-30">

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="property_poster_item">
                                        <div id="gallery" class="list-details-section">
                                            <!--Carousel Wrapper-->
                                            <div id="carousel-thumb"
                                                class="carousel slide carousel-fade carousel-thumbnails list-gallery pt-2"
                                                data-ride="carousel">
                                                <!--Slides-->
                                                <div class="carousel-inner" role="listbox">

                                                    <?php $__currentLoopData = $gallery_images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $gallery_img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <div
                                                            class="carousel-item <?php if($i == 0): ?> active <?php endif; ?>">
                                                            <img class="d-block w-100"
                                                                src="<?php echo e(url('/' . $gallery_img->image)); ?>" alt="slide"
                                                                title="gallery image"> </div>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                                </div>
                                                <!--Controls starts-->
                                                <a class="carousel-control-prev" href="#carousel-thumb" role="button"
                                                    data-slide="prev" title="prev"> <span class="lnr lnr-arrow-left"
                                                        aria-hidden="true"></span> <span class="sr-only">Previous</span>
                                                </a> <a class="carousel-control-next" href="#carousel-thumb" role="button"
                                                    data-slide="next" title="next"> <span class="lnr lnr-arrow-right"
                                                        aria-hidden="true"></span> <span class="sr-only">Next</span> </a>
                                                <!--Controls ends-->
                                                <ol class="carousel-indicators list-gallery-thumb">
                                                    <?php $__currentLoopData = $gallery_images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $gallery_img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <li data-target="#carousel-thumb"
                                                            data-slide-to="<?php echo e($i); ?>"><img
                                                                class="img-fluid d-block w-100"
                                                                src="<?php echo e(url('/' . $gallery_img->image)); ?>" alt="gallery image"
                                                                title="<?php echo e(stripslashes($property_info->title)); ?>"></li>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                                </ol>
                                            </div>
                                            <!--/.Carousel Wrapper-->
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>



                        <div class="list-details-title vfx1">

                            <div class="row">
                                <div class="col-lg-9 col-md-9 col-sm-12">
                                    <div class="single-listing-title float-left">
                                        <h2><a href="<?php echo e(URL::to('properties/' . $property_info->slug . '/' . $property_info->id)); ?>"
                                                title="<?php echo e(stripslashes($property_info->title)); ?>"><?php echo e(stripslashes($property_info->title)); ?></a>

                                            <?php if($property_info->purpose == 'Rent'): ?>
                                                <span class="btn vfx5"><?php echo e(trans('words.rent')); ?></span>
                                            <?php else: ?>
                                                <span class="btn vfx5"><?php echo e(trans('words.sale')); ?></span>
                                            <?php endif; ?>

                                            <?php if($property_info->verified == 'YES'): ?>
                                                <i class="fa fa-check" data-toggle="tooltip" data-placement="top"
                                                    title=""
                                                    data-original-title="<?php echo e(trans('words.verified')); ?>"></i><span></span>
                                            <?php endif; ?>
                                        </h2>
                                        <p><a href="<?php echo e(URL::to('properties/location/' . get_location_info($property_info->location_id, 'slug'))); ?>"
                                                title="<?php echo e(get_location_info($property_info->location_id, 'name')); ?>"><i
                                                    class="fa fa-map-marker"></i>
                                                <?php if(get_location_info($property_info->location_id, 'name') != ''): ?>
                                                    <?php echo e(get_location_info($property_info->location_id, 'name')); ?>

                                                <?php else: ?>
                                                    <?php echo e(stripslashes($property_info->address)); ?>

                                                <?php endif; ?>
                                            </a></p>
                                        <div class="dtl_social mt-15">
                                            <ul class="float-left">
                                                <li>
                                                    <button class="btn btn-primary" id="btn-view-number" data-action="view_number">
                                                        <i class="fa fa-phone mr-2"></i>View Phone Number
                                                    </button>
                                                </li>
                                            </ul>
                                            <ul class="float-right">
                                                <li>
                                                    <button class="btn btn-secondary" id="btn-download-brochure" data-action="download_brochure">
                                                        <i class="fa fa-file-pdf-o"></i> Download Brochure (PDF)
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                  
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12">
                                    <div class="list-details-btn text-right sm-left">
                                        <div class="list-details-btn">
                                            <div class="vfx-trend-open-price">
                                                <?php echo e(html_entity_decode(getCurrencySymbols(getcong('currency_code')))); ?><?php echo e(number_format($property_info->price)); ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="listing-desc-wrap">
                            <div class="list-details-wrap">
                                <div id="description" class="list-details-section">
                                    <h4><?php echo e(trans('words.property_info')); ?></h4>
                                    <div class="overview-content">
                                        <p class="mb-10"><?php echo stripslashes($property_info->description); ?></p>

                                        <p class="mt-30"><b><?php echo e(trans('words.address')); ?></b> :
                                            <?php echo e(stripslashes($property_info->address)); ?>

                                        </p>
                                    </div>
                                    <div class="list-details-section">
                                        <h4><?php echo e(trans('words.property_details')); ?></h4>
                                        <ul class="property-info">
                                            <li><?php echo e(trans('words.type')); ?> :
                                                <span><?php echo e(get_type_info($property_info->type_id, 'type_name')); ?></span></li>
                                            <li><?php echo e(trans('words.purpose')); ?> : <span><?php echo e($property_info->purpose); ?></span>
                                            </li>
                                            <li data-toggle="tooltip" data-placement="top"
                                                title="<?php echo e(trans('words.reference_number')); ?>">
                                                <?php echo e(trans('words.reference_number')); ?>:
                                                <span><?php echo e($property_info->reference_number); ?></span></li>
                                            <li data-toggle="tooltip" data-placement="top"
                                                title="<?php echo e(trans('words.bedrooms')); ?>"><?php echo e(trans('words.bedrooms')); ?>:
                                                <span><?php echo e($property_info->bedrooms); ?></span></li>
                                            <li data-toggle="tooltip" data-placement="top"
                                                title="<?php echo e(trans('words.bathrooms')); ?>"><?php echo e(trans('words.bathrooms')); ?>:
                                                <span><?php echo e($property_info->bathrooms); ?></span></li>
                                            <li data-toggle="tooltip" data-placement="top"
                                                title="<?php echo e(trans('words.area')); ?>"><?php echo e(trans('words.area')); ?>:
                                                <span><?php echo e($property_info->area); ?></span></li>
                                            <li data-toggle="tooltip" data-placement="top"
                                                title="<?php echo e(trans('words.furnishing')); ?>"><?php echo e(trans('words.furnishing')); ?>:
                                                <span><?php echo e($property_info->furnishing); ?></span></li>
                                        </ul>
                                    </div>
                                    <?php if($property_info->amenities): ?>

                                        <div class="list-details-section">
                                            <h4><?php echo e(trans('words.amenities')); ?></h4>
                                            <ul class="listing-features">
                                                <?php $__currentLoopData = explode(',', $property_info->amenities); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amenities): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <li><i class="fa fa-angle-right"></i><?php echo e($amenities); ?></li>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                            </ul>
                                        </div>
                                    <?php endif; ?>

                                    <div class="mt-40">
                                        <h4 class="list-subtitle"><?php echo e(trans('words.location')); ?></h4>

                                        <ul class="listing-address">
                                            <iframe width="750" height="350" frameborder="0" scrolling="no"
                                                marginheight="0" marginwidth="0"
                                                src="https://maps.google.com/maps?q=<?php echo e($property_info->latitude); ?>,<?php echo e($property_info->longitude); ?>&hl=es&z=14&amp;output=embed">
                                            </iframe>
                                            <li class="mt-2"><a
                                                    href="https://maps.google.com/maps?q=<?php echo e($property_info->latitude); ?>,<?php echo e($property_info->longitude); ?>&hl=en&z=14&amp;output=embed"
                                                    target="_blank" class="btn vfx5"
                                                    title="<?php echo e(trans('words.view_on_map')); ?>">View On Map</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="list-details-section">
                                    <h4><?php echo e(trans('words.calculators')); ?></h4>
                                    <div class="row">
                                        <!-- Mortgage Calculator -->
                                        <div class="col-md-6">
                                            <h5><?php echo e(trans('words.mortgage_calculator')); ?></h5>
                                            <div class="form-group">
                                                <label for="mortgage_price"><?php echo e(trans('words.property_price')); ?></label>
                                                <input type="number" class="form-control" id="mortgage_price"
                                                    value="<?php echo e($property_info->price); ?>">
                                            </div>
                                            <div class="form-group">
                                                <label for="down_payment"><?php echo e(trans('words.down_payment')); ?></label>
                                                <input type="number" class="form-control" id="down_payment"
                                                    value="0">
                                            </div>
                                            <div class="form-group">
                                                <label for="loan_term"><?php echo e(trans('words.loan_term')); ?></label>
                                                <select class="form-control" id="loan_term">
                                                    <option value="15">15 <?php echo e(trans('words.years')); ?></option>
                                                    <option value="20">20 <?php echo e(trans('words.years')); ?></option>
                                                    <option value="30">30 <?php echo e(trans('words.years')); ?></option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="interest_rate"><?php echo e(trans('words.interest_rate')); ?></label>
                                                <input type="number" class="form-control" id="interest_rate"
                                                    value="4.5" step="0.01">
                                            </div>
                                            <h4 class="mt-3"><?php echo e(trans('words.monthly_payment')); ?>: <span
                                                    id="monthly_payment">0.00</span></h4>
                                        </div>

                                        <!-- Rental Yield Calculator -->
                                        <div class="col-md-6">
                                            <h5><?php echo e(trans('words.rental_yield_calculator')); ?></h5>
                                            <div class="form-group">
                                                <label for="rental_price"><?php echo e(trans('words.property_price')); ?></label>
                                                <input type="number" class="form-control" id="rental_price"
                                                    value="<?php echo e($property_info->price); ?>">
                                            </div>
                                            <div class="form-group">
                                                <label
                                                    for="rental_income"><?php echo e(trans('words.rental_income_monthly')); ?></label>
                                                <input type="number" class="form-control" id="rental_income"
                                                    value="0">
                                            </div>
                                            <div class="form-group">
                                                <label for="annual_expenses"><?php echo e(trans('words.annual_expenses')); ?></label>
                                                <input type="number" class="form-control" id="annual_expenses"
                                                    value="0">
                                            </div>
                                            <h4 class="mt-3"><?php echo e(trans('words.gross_rental_yield')); ?>: <span
                                                    id="gross_rental_yield">0.00%</span></h4>
                                            <h4><?php echo e(trans('words.net_rental_yield')); ?>: <span
                                                    id="net_rental_yield">0.00%</span></h4>
                                        </div>
                                    </div>
                                    <script>
                                        function calculateMortgage() {
                                            var price = parseFloat(document.getElementById('mortgage_price').value);
                                            var downPayment = parseFloat(document.getElementById('down_payment').value);
                                            var loanTerm = parseFloat(document.getElementById('loan_term').value);
                                            var interestRate = parseFloat(document.getElementById('interest_rate').value);

                                            var principal = price - downPayment;
                                            var monthlyInterestRate = (interestRate / 100) / 12;
                                            var numberOfPayments = loanTerm * 12;

                                            if (monthlyInterestRate === 0) {
                                                var monthlyPayment = principal / numberOfPayments;
                                            } else {
                                                var monthlyPayment = principal * (monthlyInterestRate * Math.pow(1 + monthlyInterestRate,
                                                    numberOfPayments)) / (Math.pow(1 + monthlyInterestRate, numberOfPayments) - 1);
                                            }
                                            document.getElementById('monthly_payment').innerText = monthlyPayment.toFixed(2);
                                        }

                                        function calculateRentalYield() {
                                            var price = parseFloat(document.getElementById('rental_price').value);
                                            var rentalIncomeMonthly = parseFloat(document.getElementById('rental_income').value);
                                            var annualExpenses = parseFloat(document.getElementById('annual_expenses').value);

                                            var annualRentalIncome = rentalIncomeMonthly * 12;
                                            var netAnnualRentalIncome = annualRentalIncome - annualExpenses;

                                            var grossYield = (annualRentalIncome / price) * 100;
                                            var netYield = (netAnnualRentalIncome / price) * 100;

                                            document.getElementById('gross_rental_yield').innerText = grossYield.toFixed(2) + '% ';
                                            document.getElementById('net_rental_yield').innerText = netYield.toFixed(2) + '% ';
                                        }

                                        // Mortgage Calculator Event Listeners
                                        document.getElementById('mortgage_price').addEventListener('input', calculateMortgage);
                                        document.getElementById('down_payment').addEventListener('input', calculateMortgage);
                                        document.getElementById('loan_term').addEventListener('change', calculateMortgage);
                                        document.getElementById('interest_rate').addEventListener('input', calculateMortgage);

                                        // Rental Yield Calculator Event Listeners
                                        document.getElementById('rental_price').addEventListener('input', calculateRentalYield);
                                        document.getElementById('rental_income').addEventListener('input', calculateRentalYield);
                                        document.getElementById('annual_expenses').addEventListener('input', calculateRentalYield);

                                        // Initial calculation on page load
                                        calculateMortgage();
                                        calculateRentalYield();
                                    </script>
                                </div>
                                <div id="floor_plan" class="list-details-section">
                                    <h4><?php echo e(trans('words.floor_plan_image')); ?></h4>
                                    <div class="list-gallery pt-2">
                                        <img class="d-block w-100" src="<?php echo e(url('/' . $property_info->floor_plan_image)); ?>"
                                            alt="slide" title="floor plan">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <?php echo $__env->make('pages.sidebar_right', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
            </div>
        </div>
        <!--Listing Details Info ends-->

        <!--Similar Listing starts-->
        <div class="similar-listing-wrap bg-white pb-30 pt-10 mt-10">
            <div class="container">
                <div class="col-md-12 px-0">
                    <div class="similar-listing">
                        <div class="section-title vfx2">
                            <h2><?php echo e(trans('words.similar_properties')); ?></h2>
                        </div>
                        <div class="swiper-container similar-list-wrap">
                            <div class="swiper-wrapper">

                                <?php $__currentLoopData = $related_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="swiper-slide">
                                        <div class="vfx-single-property-box-area">
                                            <div class="vfx-property-item"> <a class="vfx-property-img"
                                                    href="<?php echo e(URL::to('properties/' . $related->slug . '/' . $related->id)); ?>"
                                                    title="<?php echo e(stripslashes($related->title)); ?>"><img
                                                        src="<?php echo e(\URL::to('/' . $related->image)); ?>"
                                                        alt="<?php echo e(stripslashes($related->title)); ?>"
                                                        title="<?php echo e(stripslashes($related->title)); ?>"> </a>
                                                <ul class="vfx-feature-text">
                                                    <?php if($related->purpose == 'Rent'): ?>
                                                        <li class="feature_cb" data-toggle="tooltip" data-placement="top"
                                                            title="<?php echo e(trans('words.for_rent')); ?>">
                                                            <span><?php echo e(trans('words.rent')); ?></span></li>
                                                    <?php else: ?>
                                                        <li class="feature_or" data-toggle="tooltip" data-placement="top"
                                                            title="<?php echo e(trans('words.for_sale')); ?>">
                                                            <span><?php echo e(trans('words.sale')); ?></span></li>
                                                    <?php endif; ?>

                                                    <?php if($related->verified == 'YES'): ?>
                                                        <li class="feature_cb verified_item" data-toggle="tooltip"
                                                            data-placement="top" title=""
                                                            data-original-title="<?php echo e(trans('words.verified')); ?>"><i
                                                                class="fa fa-check"></i></li>
                                                    <?php endif; ?>
                                                </ul>
                                                <div class="vfx-property-author-wrap">
                                                    <p class="text-tlt" data-toggle="tooltip" data-placement="top"
                                                        title="<?php echo e(get_type_info($related->type_id, 'type_name')); ?>">
                                                        <?php echo e(get_type_info($related->type_id, 'type_name')); ?></p>
                                                    <ul class="vfx-save-btn">

                                                        <li data-toggle="tooltip" data-placement="top"
                                                            title="<?php echo e(trans('words.add_to_favourite')); ?>"
                                                            class="favourite_property favourite_title_id<?php echo e($related->id); ?>"
                                                            data-id="<?php echo e($related->id); ?>">
                                                            <?php if(check_favourite('Property', $related->id, isset(Auth::user()->id) ? Auth::user()->id : '')): ?>
                                                                <a href="Javascript:void(0);" title="fav"><i
                                                                        class="fa fa-heart favourite_icon_id<?php echo e($related->id); ?>"></i></a>
                                                            <?php else: ?>
                                                                <a href="Javascript:void(0);" title="fav"><i
                                                                        class="fa fa-heart-o favourite_icon_id<?php echo e($related->id); ?>"></i></a>
                                                            <?php endif; ?>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="vfx-property-title-box-area">
                                                <h4><a href="<?php echo e(URL::to('properties/' . $related->slug . '/' . $related->id)); ?>"
                                                        title="<?php echo e(stripslashes($related->title)); ?>"><?php echo e(Str::limit(stripslashes($related->title), 25)); ?></a>
                                                </h4>
                                                <div class="vfx-property-location"> <i class="fa fa-map-marker"></i>
                                                    <p>
                                                        <?php if(get_location_info($related->location_id, 'name') != ''): ?>
                                                            <?php echo e(get_location_info($related->location_id, 'name')); ?>

                                                        <?php else: ?>
                                                            <?php echo e(Str::limit(stripslashes($related->address), 40)); ?>

                                                        <?php endif; ?>
                                                    </p>
                                                </div>
                                                <div class="trending-bottom">
                                                    <div class="trend-left float-left">
                                                        <div class="vfx-property-author-wrap"> <a
                                                                href="<?php echo e(URL::to('properties/owner/' . $related->user_id)); ?>"
                                                                class="property-author" title="User">
                                                                <?php if(file_exists(URL::to('upload/' . get_user_info($related->user_id, 'user_image')))): ?>
                                                                    <img src="<?php echo e(\URL::to('upload/' . get_user_info($related->user_id, 'user_image'))); ?>"
                                                                        alt="image" title="image user">
                                                                <?php else: ?>
                                                                    <img src="<?php echo e(\URL::to('site_assets/images/user-default.jpg')); ?>"
                                                                        alt="image" title="image user">
                                                                <?php endif; ?>
                                                                <span><?php echo e(get_user_info($related->user_id, 'name')); ?></span>
                                                            </a></div>
                                                    </div>
                                                    <a href="<?php echo e(URL::to('properties/' . $related->slug . '/' . $related->id)); ?>"
                                                        class="vfx-trend-right float-right"
                                                        title="<?php echo e(stripslashes($related->title)); ?>">
                                                        <div class="vfx-trend-open-price">
                                                            <?php echo e(html_entity_decode(getCurrencySymbols(getcong('currency_code')))); ?><?php echo e(number_format($related->price)); ?>

                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>



                            </div>
                        </div>
                        <div class="slider-btn vfx2 similar-next"><i class="lnr lnr-arrow-right"></i></div>
                        <div class="slider-btn vfx2 similar-prev"><i class="lnr lnr-arrow-left"></i></div>
                    </div>
                </div>
            </div>


            <?php if(get_web_banner('details_bottom') != ''): ?>
                <div class="add_banner_section pb-0">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <?php echo stripslashes(get_web_banner('details_bottom')); ?>

                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </div>
        <!--Similar Listing ends-->


    </div>
    </div>
    <!--Page Wrapper ends-->


    <!-- Reports Modal Starts -->
    <div class="modal fade" id="vfx-report-popup">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-dark"><?php echo e(trans('words.reports_property')); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true"><i class="lnr lnr-cross"></i></span></button>
                </div>
                <div class="modal-body pl-0 pr-0">
                    <div class="container">

                        <?php echo e(html()->form('POST', url('/properties/report'))->attributes(['class' => 'form-horizontal', 'id' => 'report_form', 'name' => 'report_form', 'role' => 'form'])->open()); ?>



                        <input type="hidden" name="property_id" value="<?php echo e($property_info->id); ?>">
                        <div class="form-control-wrap">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <div class="form-group">
                                        <textarea class="form-control" rows="3" name="report_text" id="report_text"
                                            placeholder="<?php echo e(trans('words.write_reason')); ?>"></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12">
                                    <div class="form-group mb-0">
                                        <button type="submit"
                                            class="btn vfx7 w-100"><?php echo e(trans('words.submit')); ?></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php echo e(html()->form()->close()); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Reports Modal Ends -->

    <!-- Social Media Modal Starts -->
    <div class="modal fade" id="vfx-social-media-popup">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-dark">Social Media</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true"><i class="lnr lnr-cross"></i></span></button>
                </div>
                <div class="modal-body pt-4 pb-4">
                    <div class="vfx-user-login-section">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-12">
                                    <ul class="vfx-social-button style1 text-center">
                                        <li><a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(URL::to('properties/' . $property_info->slug . '/' . $property_info->id)); ?>"
                                                target="_blank" title="facebook"><i class="fa fa-facebook-f"></i></a>
                                        </li>
                                        <li><a href="https://twitter.com/intent/tweet?text=<?php echo e($property_info->title); ?>&amp;url=<?php echo e(URL::to('properties/' . $property_info->slug . '/' . $property_info->id)); ?>"
                                                target="_blank" title="twitter"><i class="fa fa-twitter"></i></a></li>
                                        <li><a href="https://wa.me?text=<?php echo e(URL::to('properties/' . $property_info->slug . '/' . $property_info->id)); ?>"
                                                target="_blank" title="whatsapp"><i class="fa fa-whatsapp"></i></a></li>
                                        <li><a href="https://www.instagram.com/?url=<?php echo e(URL::to('properties/' . $property_info->slug . '/' . $property_info->id)); ?>"
                                                target="_blank" title="instagram"><i class="fa fa-instagram"></i></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Social Media Modal Ends -->

    <!-- Lead Modal Starts -->
    <div class="modal fade" id="leadModal" tabindex="-1" role="dialog" aria-labelledby="leadModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="leadModalLabel">Please enter your details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="leadForm">
                        <div class="form-group">
                            <label for="leadName">Name</label>
                            <input type="text" name="name" class="form-control" id="leadName" placeholder="Your name" required>
                        </div>
                        <div class="form-group">
                            <label for="leadPhone">Phone</label>
                            <input type="text" name="phone" class="form-control" id="leadPhone" placeholder="Phone number" required>
                        </div>
                        <div class="form-group">
                            <label for="leadEmail">Email (optional)</label>
                            <input type="email" name="email" class="form-control" id="leadEmail" placeholder="Email">
                        </div>
                        <input type="hidden" name="action" id="leadAction" value="">
                        <input type="hidden" name="property_id" value="<?php echo e($property_info->id); ?>">
                    </form>
                    <div id="lead_otpSection" style="display:none;">
                        <div class="form-group">
                            <label for="lead_otpInput">Enter OTP</label>
                            <input type="text" class="form-control" id="lead_otpInput" placeholder="6-digit OTP" maxlength="6" required>
                            <small class="form-text text-muted">We sent an OTP to your phone number</small>
                        </div>
                        <div class="form-group">
                            <button type="button" class="btn btn-link btn-sm" id="lead_resendOtp">Resend OTP</button>
                            <button type="button" class="btn btn-link btn-sm" id="lead_clearOtp">Clear</button>
                        </div>
                    </div>
                    <div id="leadResponse" style="display:none"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="leadSubmit">Continue</button>
                    <button type="button" class="btn btn-info" id="lead_verifyOtpBtn" style="display:none;">Verify OTP</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Lead Modal Ends -->
        <?php if(Session::has('flash_message')): ?>

            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: false,
            })

            Toast.fire({
                icon: 'success',
                title: '<?php echo e(Session::get('flash_message')); ?>'
            })
        <?php endif; ?>

        <?php if(count($errors) > 0): ?>

            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                html: '<p><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php echo e($error); ?><br/> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></p>',
                showConfirmButton: true,
                confirmButtonColor: '#10c469',
                background: "#1a2234",
                color: "#fff"
            })
        <?php endif; ?>
    </script>

<?php $__env->stopSection(); ?>

  <script>
          (function () {
                  console.log('Lead modal script loaded');

                  const propertyId = '<?php echo e($property_info->id); ?>';
                  let currentAction = '';
                  let currentPhone = '';

                  function openLeadModal(action) {
                          console.log('openLeadModal called with action:', action);
                          currentAction = action;

                          // Clear previous form data
                          const leadForm = document.getElementById('leadForm');
                          const otpInput = document.getElementById('lead_otpInput');

                          if (leadForm) leadForm.reset();
                          if (otpInput) otpInput.value = '';

                          // Hide OTP section initially
                          const otpSection = document.getElementById('lead_otpSection');
                          const verifyOtpBtn = document.getElementById('lead_verifyOtpBtn');
                          const leadSubmit = document.getElementById('leadSubmit');

                          if (otpSection) otpSection.style.display = 'none';
                          if (verifyOtpBtn) verifyOtpBtn.style.display = 'none';
                          if (leadSubmit) leadSubmit.style.display = 'block';

                          // Show the modal using Bootstrap
                          const modal = document.getElementById('leadModal');
                          if (modal) {
                                  console.log('Modal found, showing it');
                                  modal.style.display = 'block';
                                  modal.classList.add('show');
                                  document.body.classList.add('modal-open');

                                  // Also try jQuery if available
                                  if (typeof $ !== 'undefined') {
                                          console.log('jQuery available, using it');
                                          $('#leadModal').modal({backdrop: 'static', keyboard: false});
                                          $('#leadModal').modal('show');
                                  }
                          } else {
                                  console.error('Modal not found!');
                          }
                  }

                  function handleLeadSubmit() {
                          console.log('handleLeadSubmit called');
                          const form = document.getElementById('leadForm');
                          if (!form) {
                                  console.error('Lead form not found');
                                  return;
                          }

                          // Ensure hidden action field is set and create FormData
                          const leadActionInput = document.getElementById('leadAction');
                          // Store the requested action (view_number/download_brochure) in hidden input
                          if (leadActionInput) leadActionInput.value = currentAction || '';
                          const formData = new FormData(form);
                          // Use set so we don't create duplicate keys
                          if (typeof formData.set === 'function') {
                              formData.set('action', 'verify_phone');
                              formData.set('requested_action', currentAction);
                          } else {
                              formData.append('action', 'verify_phone');
                              formData.append('requested_action', currentAction);
                          }

                          // Show loading state
                          const submitBtn = document.getElementById('leadSubmit');
                          if (!submitBtn) {
                                  console.error('Submit button not found');
                                  return;
                          }

                          const originalText = submitBtn.innerHTML;
                          submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Processing...';
                          submitBtn.disabled = true;

                          console.log('Sending request to leads endpoint');
                          fetch('<?php echo e(url('leads')); ?>', {
                                  method: 'POST',
                                  headers: {
                                          'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                                  },
                                  body: formData
                          }).then(response => {
                                  console.log('Response received:', response.status);
                                  // Check if response is JSON
                                  const contentType = response.headers.get('content-type');
                                  console.log('Content type:', contentType);
                                  if (contentType && contentType.includes('application/json')) {
                                          return response.json();
                                  } else {
                                          console.error('Server returned HTML instead of JSON');
                                          return response.text().then(text => {
                                                  throw new Error('Server returned HTML: ' + text.substring(0, 200));
                                          });
                                  }
                          }).then(json => {
                                  console.log('JSON response:', json);
                                  if (json.status === 'ok') {
                                          // Check if this is phone verification request
                      // backend responded OK to verify_phone request
                      if (currentAction === 'view_number' || currentAction === 'download_brochure') {
                                                  // Show OTP section
                                                                          const otpSection = document.getElementById('lead_otpSection');
                                                                          const verifyOtpBtn = document.getElementById('lead_verifyOtpBtn');
                                                                          const leadSubmit = document.getElementById('leadSubmit');

                                                                          if (otpSection) otpSection.style.display = 'block';
                                                                          if (verifyOtpBtn) verifyOtpBtn.style.display = 'block';
                                                                          if (leadSubmit) leadSubmit.style.display = 'none';
                                                                          // Prefer server-normalized phone if provided, else normalize on frontend
                                                                                                          if (json.phone) {
                                                                                                              currentPhone = json.phone;
                                                                                                          } else {
                                                                                                              let rawPhone = formData.get('phone') || '';
                                                                                                              rawPhone = rawPhone.replace(/\s+/g, '');
                                                                                                              rawPhone = rawPhone.replace(/^\+/, '');
                                                                                                              rawPhone = rawPhone.replace(/^0+/, '');
                                                                                                              if (rawPhone.length === 10) rawPhone = '91' + rawPhone;
                                                                                                              currentPhone = rawPhone;
                                                                                                          }

                                                  // Show success message
                                                  document.getElementById('leadResponse').innerHTML = '<div class="alert alert-success">OTP sent successfully to your phone number!</div>';
                                                  document.getElementById('leadResponse').style.display = 'block';
                      } else {
                          // For any other successful non-verification responses, just show success
                          document.getElementById('leadResponse').innerHTML = '<div class="alert alert-success">' + (json.message || 'Request processed') + '</div>';
                          document.getElementById('leadResponse').style.display = 'block';
                      }
                                  } else {
                                          // Show error message or validation errors
                                          let errMsg = json.message || 'Please check your input';
                                          if (json.errors) {
                                              // Join validation errors into a single message
                                              const errs = [];
                                              for (const k in json.errors) {
                                                  if (Array.isArray(json.errors[k])) {
                                                      errs.push(json.errors[k].join(' '));
                                                  } else {
                                                      errs.push(json.errors[k]);
                                                  }
                                              }
                                              if (errs.length) errMsg = errs.join(' ');
                                          }
                                          document.getElementById('leadResponse').innerHTML = '<div class="alert alert-danger">Error: ' + errMsg + '</div>';
                                          document.getElementById('leadResponse').style.display = 'block';
                                  }
                          }).catch(e => {
                                  console.error('Error:', e);
                                  // Show error message
                                  document.getElementById('leadResponse').innerHTML = '<div class="alert alert-danger">An error occurred: ' + e.message + '</div>';
                                  document.getElementById('leadResponse').style.display = 'block';
                          }).finally(() => {
                                  // Reset button state
                                  submitBtn.innerHTML = originalText;
                                  submitBtn.disabled = false;
                          });
                  }

                  function verifyOtp() {
                          console.log('verifyOtp called');
                          const otp = document.getElementById('lead_otpInput').value;
                          if (!otp || otp.length !== 6) {
                                  document.getElementById('leadResponse').innerHTML = '<div class="alert alert-danger">Please enter a valid 6-digit OTP</div>';
                                  document.getElementById('leadResponse').style.display = 'block';
                                  return;
                          }

                          // Show loading state
                          const verifyBtn = document.getElementById('lead_verifyOtpBtn');
                          if (!verifyBtn) return;

                          const originalText = verifyBtn.innerHTML;
                          verifyBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Verifying...';
                          verifyBtn.disabled = true;

                          const leadActionInput = document.getElementById('leadAction');
                          // Normalize phone again to match server-side normalization
                          let sendPhone = currentPhone || '';
                          sendPhone = sendPhone.replace(/\D/g, '');
                          sendPhone = sendPhone.replace(/^\+/, '');
                          sendPhone = sendPhone.replace(/^0+/, '');
                          if (sendPhone.length === 10) sendPhone = '91' + sendPhone;

                          const formData = new FormData();
                          formData.append('phone', sendPhone);
                          formData.append('otp', otp);
                          if (typeof formData.set === 'function') {
                              formData.set('action', 'verify_otp');
                              formData.set('requested_action', leadActionInput ? leadActionInput.value : currentAction);
                              formData.set('property_id', propertyId);
                          } else {
                              formData.append('action', 'verify_otp');
                              formData.append('requested_action', leadActionInput ? leadActionInput.value : currentAction);
                              formData.append('property_id', propertyId);
                          }

                          fetch('<?php echo e(url('leads')); ?>', {
                                  method: 'POST',
                                  headers: {
                                          'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                                  },
                                  body: formData
                          }).then(response => {
                                  const contentType = response.headers.get('content-type');
                                  if (contentType && contentType.includes('application/json')) {
                                          return response.json();
                                  } else {
                                          throw new Error('Server returned HTML instead of JSON');
                                  }
              }).then(json => {
                  console.log('OTP verification response:', json);
              if (json.status === 'ok') {
                              // Show success message
                              document.getElementById('leadResponse').innerHTML = '<div class="alert alert-success">' + (json.message || 'OTP verified successfully') + '</div>';
                              document.getElementById('leadResponse').style.display = 'block';

                              // If backend provided reveal data, show it in a modern popup
                              if (json.reveal) {
                                  if (json.reveal.phone) {
                                      const sellerPhone = json.reveal.phone;
                                      // Use SweetAlert2 if available for a modern popup
                                      if (typeof Swal !== 'undefined') {
                                          Swal.fire({
                                              title: 'Seller Phone',
                                              html: '<div style="font-size:18px;margin-bottom:8px;">' + sellerPhone + '</div>',
                                              showCancelButton: true,
                                              confirmButtonText: 'Call',
                                              cancelButtonText: 'Copy',
                                              showCloseButton: true,
                                              didOpen: () => {
                                                  // add click handler for copy on cancel button
                                              }
                                          }).then((res) => {
                                              if (res.isConfirmed) {
                                                  // attempt to open tel: link
                                                  window.location.href = 'tel:' + sellerPhone;
                                              } else if (res.isDismissed) {
                                                  // Fallback: copy to clipboard
                                                  try {
                                                      navigator.clipboard.writeText(sellerPhone);
                                                      Swal.fire('Copied!', 'Phone number copied to clipboard', 'success');
                                                  } catch (e) {
                                                      alert('Phone: ' + sellerPhone);
                                                  }
                                              }
                                          });
                                      } else {
                                          // Fallback to simple prompt/alert
                                          if (confirm('Seller Phone: ' + sellerPhone + '\n\nClick OK to copy.')) {
                                              try { navigator.clipboard.writeText(sellerPhone); alert('Copied to clipboard'); } catch(e) { /* ignore */ }
                                          }
                                      }
                                  }
                                  if (json.reveal.brochure_url) {
                                      window.open(json.reveal.brochure_url, '_blank');
                                  }
                              }

                              // Close modal after a short delay
                                          setTimeout(() => { hideModal(); }, 800);
                          } else {
                              let errMsg = json.message || 'Invalid OTP';
                              if (json.errors) {
                                  const errs = [];
                                  for (const k in json.errors) {
                                      if (Array.isArray(json.errors[k])) errs.push(json.errors[k].join(' ')); else errs.push(json.errors[k]);
                                  }
                                  if (errs.length) errMsg = errs.join(' ');
                              }
                              document.getElementById('leadResponse').innerHTML = '<div class="alert alert-danger">' + errMsg + '</div>';
                              document.getElementById('leadResponse').style.display = 'block';
                          }
                          }).catch(e => {
                                  console.error(e);
                                  alert('Error verifying OTP: ' + e.message);
                          }).finally(() => {
                                  verifyBtn.innerHTML = originalText;
                                  verifyBtn.disabled = false;
                          });
                  }

                  function resendOtp() {
                          console.log('resendOtp called');
                          if (!currentPhone) {
                              alert('Phone number not found. Please try again.');
                              return;
                          }

                          // Show loading state
                          const resendBtn = document.getElementById('lead_resendOtp');
                          if (!resendBtn) return;

                          const originalText = resendBtn.innerHTML;
                          resendBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Sending...';
                          resendBtn.disabled = true;

                          const formData = new FormData();
                          formData.append('phone', currentPhone);
                          // Include name/email to satisfy any server validation that expects them
                          const nameInput = document.getElementById('leadName');
                          const emailInput = document.getElementById('leadEmail');
                          if (nameInput && nameInput.value) formData.append('name', nameInput.value);
                          if (emailInput && emailInput.value) formData.append('email', emailInput.value);
                          formData.append('action', 'verify_phone');
                          formData.append('requested_action', currentAction);
                          formData.append('property_id', propertyId);

                          fetch('<?php echo e(url('leads')); ?>', {
                              method: 'POST',
                              headers: {
                                  'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                              },
                              body: formData
                          }).then(response => response.json())
                          .then(json => {
                              if (json.status === 'ok') {
                                  document.getElementById('leadResponse').innerHTML = '<div class="alert alert-success">OTP resent successfully!</div>';
                              } else {
                                  document.getElementById('leadResponse').innerHTML = '<div class="alert alert-danger">' + (json.message || 'Failed to resend OTP') + '</div>';
                              }
                              document.getElementById('leadResponse').style.display = 'block';
                          })
                          .catch(e => {
                              console.error(e);
                              document.getElementById('leadResponse').innerHTML = '<div class="alert alert-danger">Error resending OTP: ' + e.message + '</div>';
                              document.getElementById('leadResponse').style.display = 'block';
                          })
                          .finally(() => {
                              resendBtn.innerHTML = originalText;
                              resendBtn.disabled = false;
                          });
                  }

          function clearOtp() {
              console.log('clearOtp called');
              const otpInput = document.getElementById('lead_otpInput');
              const leadResponse = document.getElementById('leadResponse');

              if (otpInput) otpInput.value = '';
              if (leadResponse) {
                  leadResponse.style.display = 'none';
                  leadResponse.innerHTML = '';
              }
          }

                  function hideModal() {
                          console.log('hideModal called');
                          const modal = document.getElementById('leadModal');
                          if (modal) {
                                  modal.style.display = 'none';
                                  modal.classList.remove('show');
                                  document.body.classList.remove('modal-open');
                          }

                          // Also try jQuery if available
                          if (typeof $ !== 'undefined') {
                                  $('#leadModal').modal('hide');
                          }
                  }

                  // Wait for DOM to be ready and jQuery to be loaded
                  function initModalHandlers() {
                          console.log('initModalHandlers called, DOM ready:', document.readyState);
                          console.log('jQuery available:', typeof $ !== 'undefined');

                          // Add event listeners to buttons
                          const viewNumberBtn = document.getElementById('btn-view-number');
                          const downloadBrochureBtn = document.getElementById('btn-download-brochure');

                          console.log('View number button found:', !!viewNumberBtn);
                          console.log('Download brochure button found:', !!downloadBrochureBtn);

                          if (viewNumberBtn) {
                                  viewNumberBtn.addEventListener('click', function () {
                                          console.log('View number button clicked');
                                          openLeadModal('view_number');
                                  });
                          }

                          if (downloadBrochureBtn) {
                                  downloadBrochureBtn.addEventListener('click', function () {
                                          console.log('Download brochure button clicked');
                                          openLeadModal('download_brochure');
                                  });
                          }

                          // Add OTP verification handlers (lead modal specific)
                          const verifyOtpBtn = document.getElementById('lead_verifyOtpBtn');
                          const resendOtpBtn = document.getElementById('lead_resendOtp');
                          const clearOtpBtn = document.getElementById('lead_clearOtp');

                          if (verifyOtpBtn) verifyOtpBtn.addEventListener('click', verifyOtp);
                          if (resendOtpBtn) resendOtpBtn.addEventListener('click', resendOtp);
                          if (clearOtpBtn) clearOtpBtn.addEventListener('click', clearOtp);

                          // Add submit handler
                          const leadSubmit = document.getElementById('leadSubmit');
                          if (leadSubmit) {
                                  leadSubmit.addEventListener('click', handleLeadSubmit);
                          }
                  }

                  // Initialize when DOM is ready
                  if (document.readyState === 'loading') {
                          console.log('DOM still loading, adding event listener');
                          document.addEventListener('DOMContentLoaded', initModalHandlers);
                  } else {
                          console.log('DOM already loaded, initializing immediately');
                          initModalHandlers();
                  }
          })();
  </script>
<?php echo $__env->make('site_app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dextragr/public_html/floorlocator/resources/views/pages/property/details.blade.php ENDPATH**/ ?>