@extends('admin.admin_app')

@section('content')
    <div class="content-page">
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card-box">

                            {{ html()->form('POST', url('/admin/users/add_edit'))->attributes([
                                    'class' => 'form-horizontal',
                                    'id' => 'post_form',
                                    'name' => 'post_form',
                                    'role' => 'form',
                                    'enctype' => 'multipart/form-data',
                                ])->open() }}

                            <input type="hidden" name="id" value="{{ isset($user->id) ? $user->id : null }}">

                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">{{ trans('words.business_type') }}</label>
                                <div class="col-sm-8">
                                    <select class="form-control" name="business_type">
                                        @foreach ($business_types as $business_type)
                                            <option value="{{ $business_type->id }}"
                                                @if (isset($user->business_type) and $user->business_type == $business_type->id) selected @endif>
                                                {{ $business_type->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">{{ trans('words.name') }} <span class="text-danger">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="name" required
                                        value="{{ isset($user->name) ? $user->name : null }}" class="form-control">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">{{ trans('words.email') }} <small class="text-muted">(Optional)</small></label>
                                <div class="col-sm-8">
                                    <input type="text" name="email"
                                        value="{{ isset($user->email) ? $user->email : null }}" class="form-control">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">{{ trans('words.password') }} <small class="text-muted">(Optional)</small></label>
                                <div class="col-sm-8">
                                    <input type="password" name="password" value="" class="form-control">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">{{ trans('words.phone') }} <span class="text-danger">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="phone" required
                                        value="{{ isset($user->phone) ? $user->phone : null }}" class="form-control">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">{{ trans('words.image') }}</label>
                                <div class="col-sm-8">
                                    <input type="file" name="user_image" class="form-control">
                                </div>
                            </div>

                            @if (isset($user->user_image))
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">&nbsp;</label>
                                    <div class="col-sm-8">
                                        <img src="{{ URL::to('upload/' . $user->user_image) }}" alt="video image"
                                            class="img-thumbnail" width="140">
                                    </div>
                                </div>
                            @endif

                            <div class="form-group row">
                                <label class="control-label col-sm-3">{{ trans('words.expiry_date') }}</label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <input type="text" id="datepicker-autoclose" name="exp_date"
                                            value="{{ isset($user->exp_date) ? date('m/d/Y', $user->exp_date) : null }}"
                                            class="form-control" placeholder="mm/dd/yyyy" autocomplete="off">

                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">{{ trans('words.subscription_plan') }}</label>
                                <div class="col-sm-8">
                                    <select class="form-control" name="subscription_plan">
                                        @foreach ($plan_list as $plan_data)
                                            <option value="{{ $plan_data->id }}"
                                                @if (isset($user->plan_id) and $user->plan_id == $plan_data->id) selected @endif>
                                                {{ $plan_data->plan_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">{{ trans('words.status') }}</label>
                                <div class="col-sm-8">
                                    <select class="form-control" name="status">
                                        <option value="1" @if (isset($user->status) and $user->status == 1) selected @endif>
                                            {{ trans('words.active') }}</option>
                                        <option value="0" @if (isset($user->status) and $user->status == 0) selected @endif>
                                            {{ trans('words.inactive') }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="offset-sm-3 col-sm-9 pl-1">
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
