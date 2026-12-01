@extends('admin.layouts.app')
@section('content')
<div class="container-fluid flex-grow-1 container-p-y dashboard-animated">
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card premium-dashboard-card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-white">Welcome to {{ config('app.name') }} Admin Dashboard!</h5>
                            <p class="mb-4">
                                You are signed in to the admin workspace. Manage your profile and company settings from here.
                            </p>
                            <a href="{{ route('admin.settings.index') }}" class="btn btn-sm btn-outline-light mt-2">Company Settings</a>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img src="{{asset('assets/admin/img/illustrations/man-with-laptop-light.png')}}" height="140" alt="View Badge User" class="floating-img" data-app-dark-img="illustrations/man-with-laptop-dark.png" data-app-light-img="illustrations/man-with-laptop-light.png">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
