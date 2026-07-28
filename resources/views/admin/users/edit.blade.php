@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto p-6">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            ✏️ Edit User
        </h1>

        <p class="text-gray-500 mt-1">
            Perbarui informasi akun pengguna.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="block font-semibold mb-2">Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full border rounded-lg p-3" required>
                @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-5">
                <label class="block font-semibold mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border rounded-lg p-3" required>
                @error('email')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-5">
                <label class="block font-semibold mb-2">Password (Kosongkan jika tidak ingin mengubah)</label>
                <input type="password" name="password" class="w-full border rounded-lg p-3">
                @error('password')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-5">
                <label class="block font-semibold mb-2">Confirm Password</label>
                <input type="password" name="password_confirmation" class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-6">
                <label class="block font-semibold mb-2">Role</label>
                <select name="role" class="w-full border rounded-lg p-3" required>
                    <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <div class="flex justify-between">
                <a href="{{ route('admin.users.index') }}" class="px-5 py-3 bg-gray-200 rounded-lg font-semibold">Cancel</a>
                <button type="submit" class="px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold">Update User</button>
            </div>
        </form>

    </div>

</div>

@endsection
