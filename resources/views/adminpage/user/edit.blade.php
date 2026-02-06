@extends('layouts.base-adminpage')
@section('title', 'Edit User')
@section('content')
    <section class="page-content container-fluid">
        @include('layouts.include.adminpage.message')

        <div class="card">
            <h5 class="card-header">Edit User</h5>
            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="card-body">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" name="name" class="form-control" id="name"
                            placeholder="Enter Name" value="{{ old('name', $user->name) }}">

                        @error('name')
                            <div class="text-danger">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="name">Username</label>
                        <input type="text" name="username" class="form-control" id="username"
                            placeholder="Enter Username" value="{{ old('name', $user->username) }}">

                        @error('username')
                            <div class="text-danger">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="text" name="email" class="form-control" id="email"
                            placeholder="Enter Email" value="{{ old('email', $user->email) }}">

                        @error('email')
                            <div class="text-danger">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>

                    {{-- PASSWORD --}}
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>

                        <div class="input-group">
                            <input type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                placeholder="Enter password">

                            {{-- Tombol/ikon toggle --}}
                            <button type="button"
                                    class="btn btn-primary toggle-password"
                                    data-target="#password">
                                <i class="la la-eye text-white"></i>
                            </button>
                        </div>

                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- PASSWORD CONFIRMATION --}}
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Password Confirmation</label>

                        <div class="input-group">
                            <input type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="form-control"
                                placeholder="Confirm password">

                            <button type="button"
                                    class="btn btn-primary toggle-password"
                                    data-target="#password_confirmation">
                                <i class="la la-eye text-white"></i>
                            </button>
                        </div>

                        @error('password_confirmation')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="role">Role</label>
                        <select name="role" id="role" class="form-control">
                            <option value="">-- Select Role --</option>
                            <option value="{{ $superAdminRole }}"
                                {{ old('role') == $superAdminRole ? 'selected' : '' }}
                                {{ $user->role == $superAdminRole ? 'selected' : '' }}>
                                {{ ucfirst($superAdminRole) }}
                            </option>
                            <option value="{{ $marketingRole }}"
                                {{ old('role') == $marketingRole ? 'selected' : '' }}
                                {{ $user->role == $marketingRole ? 'selected' : '' }}>
                                {{ ucfirst($marketingRole) }}
                            </option>
                            <option value="{{ $frontOfficeRole }}"
                                {{ old('role') == $frontOfficeRole ? 'selected' : '' }}
                                {{ $user->role == $frontOfficeRole ? 'selected' : '' }}>
                                {{ ucfirst($frontOfficeRole) }}
                            </option>
                            <option value="{{ $doctorRole }}"
                                {{ old('role') == $doctorRole ? 'selected' : '' }}
                                {{ $user->role == $doctorRole ? 'selected' : '' }}>
                                {{ ucfirst($doctorRole) }}
                            </option>
                            <option value="{{ $nurseRole }}"
                                {{ old('role') == $nurseRole ? 'selected' : '' }}
                                {{ $user->role == $nurseRole ? 'selected' : '' }}>
                                {{ ucfirst($nurseRole) }}
                            </option>
                        </select>

                        @error('role')
                            <div class="text-danger">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>

                    <div class="custom-control custom-checkbox checkbox-primary form-check">
                        <input type="checkbox" name="is_active" class="custom-control-input"
                            id="is_active" {{ $user->is_active ? 'checked' : '' }}>
                        <label class="custom-control-label" for="is_active">Is Active</label>
                    </div>

                </div>
                <div class="card-footer bg-light">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="{{ route('users.index') }}" class="btn btn-success text-white">Back</a>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('script-js')
    <script>
        $('#is_active').on('change', function(){
            this.value = this.checked ? 1 : 0;
        }).change();

        $(document).on('click', '.toggle-password', function () {
            const $input = $($(this).data('target'));
            const $icon  = $(this).find('i');

            $input.attr('type', $input.attr('type') === 'password' ? 'text' : 'password');
            $icon.toggleClass('la-eye la-eye-slash');
        });
    </script>
@endpush


