@extends('site_app')

@section('head_title', trans('words.pricing') . ' - ' . getcong('site_name'))

@section('head_url', Request::url())

@section('content')

    <!--Breadcrumb section starts-->
    <div class="breadcrumb-section bg-xs"
        style="background-image: url({{ URL::asset('site_assets/images/breadcrumb-1.jpg') }})">
        <div class="overlay op-2"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-8 offset-md-2 text-center">
                    <div class="breadcrumb-menu">
                        <h2>{{ trans('words.pricing') }} </h2>
                        <span><a href="{{ URL::to('/') }}"
                                title="{{ trans('words.home') }}">{{ trans('words.home') }}</a></span>
                        <span>{{ trans('words.pricing') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--Breadcrumb section ends-->

    <!-- Add banner Section -->
    @if (get_web_banner('other_page_top') != '')
        <div class="add_banner_section pb-0">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        {!! stripslashes(get_web_banner('other_page_top')) !!}
                    </div>
                </div>
            </div>
        </div>
    @endif
    <!-- Add banner Section -->

    <!--Subscription Plan starts-->
    <div class="about-section pt-30 pb-10">
        <div class="container">
            <div class="row">

                @foreach ($plan_list as $plan_data)
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="membership-plan-list">
                            <h3>{{ $plan_data->plan_name }}</h3>
                            <h1><span>{{ html_entity_decode(getCurrencySymbols(getcong('currency_code'))) }}</span>{{ $plan_data->plan_price }}
                            </h1>
                            <ul>
                                <li>{{ trans('words.validity') }}:
                                    <span>
                                        @if (isset($plan_data->plan_duration) && $plan_data->plan_duration > 0)
                                            {{ $plan_data->plan_duration }}
                                            @if ($plan_data->plan_duration_type == '1')
                                                {{ trans('words.days') }}
                                            @elseif ($plan_data->plan_duration_type == '30')
                                                {{ trans('words.months') }}
                                            @elseif ($plan_data->plan_duration_type == '365')
                                                {{ trans('words.years') }}
                                            @endif
                                        @endif
                                    </span>
                                </li>
                                @if (isset($plan_data->plan_price) && $plan_data->plan_price == 0)
                                    <li>{{ trans('words.property_limit') }} :
                                        <span>{{ $plan_data->plan_property_limit }}</span>
                                    </li>
                                    <li>{{ trans('words.unit_limit') }} :
                                        <span>Unlimited</span>
                                    </li>
                                @else
                                    <li>{{ trans('words.property_limit') }} :
                                        <span>{{ $plan_data->plan_property_limit }}</span>
                                    </li>
                                    <li>{{ trans('words.unit_limit') }} :
                                        <span>{{ $plan_data->plan_unit_limit }}</span>
                                    </li>
                                @endif
                            </ul>
                            @php $user = Auth::user(); @endphp
                            @if (!$user)
                                {{-- Guest: show Choose Plan which redirects to login then payment --}}
                                <a href="{{ url('login') }}?redirect={{ urlencode('payment_method/' . $plan_data->id) }}"
                                    class="btn vfx7 mb-15" title="Choose Plan">Choose Plan</a>
                            @else
                                {{-- Logged-in user --}}
                                @if (empty($user->plan_id))
                                    {{-- User has no plan: allow selecting or activating trial --}}
                                    @if (isset($plan_data->plan_price) && $plan_data->plan_price == 0)
                                        <a href="{{ URL::to('payment_method/' . $plan_data->id) }}" class="btn vfx7 mb-15"
                                            title="Activate Trial">Activate Trial</a>
                                    @else
                                        <a href="{{ URL::to('payment_method/' . $plan_data->id) }}" class="btn vfx7 mb-15"
                                            title="Choose Plan">Choose Plan</a>
                                    @endif
                                @else
                                    {{-- User already has some plan --}}
                                    @if ($user->plan_id == $plan_data->id)
                                        {{-- Current plan (if trial show Trial Active for clarity) --}}
                                        @if (isset($plan_data->plan_price) && $plan_data->plan_price == 0)
                                            <a href="javascript:void(0)" class="btn btn-sm btn-dark mb-15"
                                                title="Trial Active">Trial Active</a>
                                        @else
                                            <a href="javascript:void(0)" class="btn btn-sm btn-dark mb-15"
                                                title="Current Plan">Current Plan</a>
                                        @endif
                                    @else
                                        {{-- Different plan: trial plans are not available for users who already have a plan --}}
                                        @if (isset($plan_data->plan_price) && $plan_data->plan_price == 0)
                                            <a href="javascript:void(0)" class="btn btn-mute mb-15"
                                                title="Trial not available">Trial Unavailable</a>
                                        @else
                                            <a href="{{ URL::to('payment_method/' . $plan_data->id) }}"
                                                class="btn vfx7 mb-15" title="Upgrade">Upgrade</a>
                                        @endif
                                    @endif
                                @endif
                            @endif
                        </div>
                    </div>
                @endforeach

                <!-- Static card: Request Custom Plan -->
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="membership-plan-list" style="border: 2px dashed #10c469;">
                        <h3>Request Custom Plan</h3>
                        <h1><span>&nbsp;</span>—</h1>
                        <ul>
                            <li>Tell us your required property postings</li>
                            <li>Tell us your ads postings needs</li>
                            <li>Share any special requirements</li>
                        </ul>
                        <a href="{{ url('custom-plan/request') }}" class="btn vfx7 mb-15"
                            title="Request Custom Plan">Request Custom Plan</a>
                    </div>
                </div>
            </div>

            <!-- Add banner Section -->
            @if (get_web_banner('other_page_bottom') != '')
                <div class="add_banner_section pb-15">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                {!! stripslashes(get_web_banner('other_page_bottom')) !!}
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <!-- Add banner Section -->
        </div>
    </div>
    <!--Subscription Plan ends-->

    <script type="text/javascript">
        @if (Session::has('error_flash_message'))
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: false,
            })
            Toast.fire({
                icon: 'error',
                title: '{{ Session::get('error_flash_message') }}'
            })
        @endif
    </script>

@endsection
