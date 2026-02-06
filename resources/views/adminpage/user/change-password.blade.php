@extends('layouts.base-adminpage')
@section('title', 'Change Password')

@section('content')
<div class="card">
    @include('layouts.include.adminpage.message')

    <form action="{{ route('users.updatePassword') }}" method="POST" class="form-horizontal needs-validation">
        @csrf
        @method('PATCH')

        <h5 class="card-header">Change Password</h5>
        <div class="card-body">
            <div class="form-body">
                <div class="form-group row @error('password') has-error @enderror">
                    <label class="control-label text-right col-md-3">Password</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="password" name="new_password" id="new_password" class="form-control" required>
                            <button type="button" class="btn btn-primary toggle-password" data-target="new_password">
                                <i class="la la-eye text-white"></i>
                            </button>
                        </div>

                        @error('current_password')
                            <div class="text-danger">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="form-group row">
                    <label class="control-label text-right col-md-3">Confirm Password</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control" required>
                            <button type="button" class="btn btn-primary toggle-password" data-target="new_password_confirmation">
                                <i class="la la-eye text-white"></i>
                            </button>
                        </div>

                        @error('new_password')
                            <div class="text-danger">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer bg-light">
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="offset-sm-3 col-md-5">
                                <button type="submit" class="btn btn-primary btn-rounded">
                                    <i class="la la-save" style="color: #fff; font-size: 1.5em;"></i> Simpan
                                </button>
                                <a href="{{ route('home') }}" class="btn btn-info btn-rounded" style="color: #fff;"> <i class="la la-chevron-left" style="color: #fff; font-size: 1.5em;"></i> Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('script-js')
<script>
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function () {
            const inputId = this.getAttribute('data-target');
            const input = document.getElementById(inputId);
            const icon = this.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('la-eye');
                icon.classList.add('la-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('la-eye-slash');
                icon.classList.add('la-eye');
            }
        });
    });
</script>
@endpush
