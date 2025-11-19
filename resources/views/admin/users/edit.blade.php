@extends('layouts.admin')

@section('content')
<div class="max-w-lg mx-auto p-6 bg-white shadow rounded-lg">
    <h2 class="text-xl font-semibold mb-4">Edit User</h2>

    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            <div>
                <label class="block text-sm text-gray-700">Nama</label>
                <input type="text" name="name" class="w-full border rounded p-2" value="{{ old('name', $user->name) }}">
                @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-gray-700">Email</label>
                <input type="email" name="email" class="w-full border rounded p-2" value="{{ old('email', $user->email) }}">
                @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-gray-700">Password (Opsional)</label>
                <input type="password" name="password" class="w-full border rounded p-2" placeholder="Biarkan kosong jika tidak diubah">
            </div>

            <div>
                <label class="block text-sm text-gray-700">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block text-sm text-gray-700">Tanggal Lahir</label>
                <input type="date" name="birth_date" class="w-full border rounded p-2" value="{{ old('birth_date', $user->birth_date) }}">
                @error('birth_date') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-gray-700">Jenis Kelamin</label>
                <select name="gender" class="w-full border rounded p-2">
                    <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('gender') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-gray-700">Alamat</label>
                <textarea name="address" class="w-full border rounded p-2">{{ old('address', $user->address) }}</textarea>
                @error('address') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-gray-700">Kota</label>
                <select name="city_id" class="w-full border rounded p-2">
                    @foreach ($cities as $city)
                        <option value="{{ $city->id }}" {{ old('city_id', $user->city_id) == $city->id ? 'selected' : '' }}>
                            {{ $city->name }}
                        </option>
                    @endforeach
                </select>
                @error('city_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-gray-700">Telepon</label>
                <input type="text" name="phone" class="w-full border rounded p-2" value="{{ old('phone', $user->phone) }}">
                @error('phone') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm text-gray-700">Role</label>
                <select name="role" class="w-full border rounded p-2">
                    <option value="customer" {{ old('role', $user->role) == 'customer' ? 'selected' : '' }}>Customer</option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="vendor" {{ old('role') == 'vendor' ? 'selected' : '' }}>Vendor</option>
                </select>
                @error('role') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end">
                <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Perbarui</button>
            </div>
        </div>
    </form>
</div>
@endsection
