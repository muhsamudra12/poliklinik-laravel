<x-layouts.app title="Profile">

    @php $role = $user->role; @endphp

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Profile</h2>
        <p class="text-slate-500 text-sm mt-1">Kelola akun dan ganti password kamu</p>
    </div>

    @if(session('message'))
    <div class="alert {{ session('type') == 'success' ? 'alert-success' : 'alert-error' }} mb-4 rounded-xl shadow-sm">
        <span>{{ session('message') }}</span>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Info Akun --}}
        <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
            <div class="card-body p-6">
                <h3 class="font-bold text-slate-800 mb-4">Informasi Akun</h3>
                <div class="flex flex-col gap-3 text-sm">
                    <div>
                        <p class="text-slate-400">Nama</p>
                        <p class="font-semibold text-slate-800">{{ $user->nama }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400">Email</p>
                        <p class="font-semibold text-slate-800">{{ $user->email }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400">Role</p>
                        <p class="font-semibold text-slate-800 capitalize">{{ $user->role }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Ganti Password --}}
        <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200 lg:col-span-2">
            <div class="card-body p-7">
                <h3 class="font-bold text-slate-800 mb-5">Ganti Password</h3>

                <form action="{{ route($role . '.profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Password Lama --}}
                    <div class="form-control mb-5">
                        <label class="label pb-1">
                            <span class="text-sm font-semibold text-gray-700">Password Lama <span class="text-red-500">*</span></span>
                        </label>
                        <label class="input input-bordered flex items-center gap-2 w-full rounded-lg text-sm @error('current_password') input-error @enderror">
                            <input type="password" id="current_password" name="current_password"
                                placeholder="Masukkan password lama..."
                                class="grow border-none focus:outline-none bg-transparent">
                            <button type="button" onclick="togglePassword('current_password', 'icon_current_password')"
                                class="text-slate-400 hover:text-slate-600 focus:outline-none">
                                <i id="icon_current_password" class="fas fa-eye text-sm"></i>
                            </button>
                        </label>
                        @error('current_password')
                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div class="form-control mb-5">
                        <label class="label pb-1">
                            <span class="text-sm font-semibold text-gray-700">Password Baru <span class="text-red-500">*</span></span>
                        </label>
                        <label class="input input-bordered flex items-center gap-2 w-full rounded-lg text-sm @error('password') input-error @enderror">
                            <input type="password" id="password" name="password"
                                placeholder="Minimal 6 karakter..."
                                class="grow border-none focus:outline-none bg-transparent">
                            <button type="button" onclick="togglePassword('password', 'icon_password')"
                                class="text-slate-400 hover:text-slate-600 focus:outline-none">
                                <i id="icon_password" class="fas fa-eye text-sm"></i>
                            </button>
                        </label>
                        @error('password')
                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password Baru --}}
                    <div class="form-control mb-6">
                        <label class="label pb-1">
                            <span class="text-sm font-semibold text-gray-700">Konfirmasi Password Baru <span class="text-red-500">*</span></span>
                        </label>
                        <label class="input input-bordered flex items-center gap-2 w-full rounded-lg text-sm">
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                placeholder="Ulangi password baru..."
                                class="grow border-none focus:outline-none bg-transparent">
                            <button type="button" onclick="togglePassword('password_confirmation', 'icon_password_confirmation')"
                                class="text-slate-400 hover:text-slate-600 focus:outline-none">
                                <i id="icon_password_confirmation" class="fas fa-eye text-sm"></i>
                            </button>
                        </label>
                    </div>

                    <button type="submit"
                        class="flex items-center gap-2 px-6 py-2.5 bg-[#2d4499] hover:bg-[#1e2d6b] text-white rounded-lg text-sm font-semibold transition">
                        <i class="fas fa-key"></i> Ganti Password
                    </button>
                </form>
            </div>
        </div>

    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>

</x-layouts.app>