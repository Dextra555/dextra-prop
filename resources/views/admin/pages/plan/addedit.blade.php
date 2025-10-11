@extends('admin.admin_app')

@section('content')
    <div class="content-page">
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card-box">

                            <div class="row">
                                <div class="col-sm-6">
                                    <a href="{{ URL::to('admin/subscription_plan') }}">
                                        <h4 class="header-title m-t-0 m-b-30 text-primary pull-left"
                                            style="font-size: 20px;"><i class="fa fa-arrow-left"></i>
                                            {{ trans('words.back') }}</h4>
                                    </a>
                                </div>
                            </div>

                            {{ html()->form('POST', url('/admin/subscription_plan/add_edit'))->attributes([
                                    'class' => 'form-horizontal',
                                    'id' => 'post_form',
                                    'name' => 'post_form',
                                    'role' => 'form',
                                    'enctype' => 'multipart/form-data',
                                ])->open() }}


                            <input type="hidden" name="id"
                                value="{{ isset($plan_info->id) ? $plan_info->id : null }}">


                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">{{ trans('words.plan_name') }} *</label>
                                <div class="col-sm-8">
                                    <input type="text" name="plan_name"
                                        value="{{ isset($plan_info->plan_name) ? $plan_info->plan_name : null }}"
                                        class="form-control">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">{{ trans('words.duration') }} *</label>
                                <div class="col-sm-2">
                                    <input type="number" name="plan_duration"
                                        value="{{ isset($plan_info->plan_duration) ? $plan_info->plan_duration : null }}"
                                        class="form-control" placeholder="7">
                                </div>
                                <div class="col-sm-2">
                                    <select name="plan_duration_type" class="form-control">
                                        <option value="1" @if (isset($plan_info->plan_duration_type) and $plan_info->plan_duration_type == '1') selected @endif>Day(s)
                                        </option>
                                        <option value="30" @if (isset($plan_info->plan_duration_type) and $plan_info->plan_duration_type == '30') selected @endif>Month(s)
                                        </option>
                                        <option value="365" @if (isset($plan_info->plan_duration_type) and $plan_info->plan_duration_type == '365') selected @endif>Year(s)
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">{{ trans('words.price') }} *</label>
                                <div class="col-sm-4">
                                    <input type="number" name="plan_price"
                                        value="{{ isset($plan_info->plan_price) ? $plan_info->plan_price : null }}"
                                        class="form-control" placeholder="9.99" min="0" step="0.1">
                                    <small id="emailHelp" class="form-text text-muted mb-2">The minimum amount for
                                        processing a transaction through Stripe in USD is $0.50. For more info <a
                                            href="https://support.chargebee.com/support/solutions/articles/228511-transaction-amount-limit-in-stripe"
                                            target="_blank">click here</a></small>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">{{ trans('words.property_limit') }} *</label>
                                <div class="col-sm-4">
                                    <input type="number" name="plan_property_limit"
                                        value="{{ isset($plan_info->plan_property_limit) ? $plan_info->plan_property_limit : null }}"
                                        class="form-control" placeholder="e.g. 5" min="1" step="1">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">{{ trans('words.unit_limit') }} *</label>
                                <div class="col-sm-4">
                                    <input type="number" name="plan_unit_limit"
                                        value="{{ isset($plan_info->plan_unit_limit) ? $plan_info->plan_unit_limit : '' }}"
                                        class="form-control" placeholder="e.g. 10 — (use 100000 for Unlimited)"
                                        min="1" step="1">
                                    <small id="emailHelp" class="form-text text-muted mb-2">Enter the maximum number of
                                        units a user can list under this plan. Use <strong>100000</strong> to indicate an
                                        unlimited allowance.</small>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">{{ trans('words.status') }}</label>
                                <div class="col-sm-4">
                                    <select class="form-control" name="status">
                                        <option value="1" @if (isset($plan_info->status) and $plan_info->status == 1) selected @endif>
                                            {{ trans('words.active') }}</option>
                                        <option value="0" @if (isset($plan_info->status) and $plan_info->status == 0) selected @endif>
                                            {{ trans('words.inactive') }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row mb-0">

                            </div>

                            <div class="form-group">
                                <div class="offset-sm-2 col-sm-9 pl-1">
                                    <button type="submit" class="btn btn-primary waves-effect waves-light">
                                        {{ trans('words.save') }} </button>
                                </div>
                            </div>
                            {{ html()->form()->close() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('admin.copyright')
    </div>

    <script type="text/javascript">
        'use strict';

        @if (Session::has('flash_message'))

            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: false,
            })

            Toast.fire({
                icon: 'success',
                title: '{{ Session::get('flash_message') }}'
            })
        @endif

        @if (count($errors) > 0)

            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                html: '<p>@foreach ($errors->all() as $error) {{ $error }}<br/> @endforeach</p>',
                showConfirmButton: true,
                confirmButtonColor: '#10c469',
                background: "#1a2234",
                color: "#fff"
            })
        @endif
    </script>
@endsection
