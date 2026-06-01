<section>
    <header class="mb-8">
        <h2 class="text-2xl font-black text-[#16A34A] border-b border-slate-50 pb-4">
            {{ $isRTL ? 'المعلومات الشخصية' : 'Profile Information' }}
        </h2>
        <p class="mt-2 text-sm text-slate-500 font-bold">
            {{ $isRTL ? 'تحديث معلومات حسابك وصورتك الشخصية' : "Update your account's profile information and profile photo." }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('patch')

        <div class="flex items-center gap-8 mb-8 pb-8 border-b border-slate-50">
            <div class="relative w-32 h-32 rounded-full overflow-hidden border-4 border-slate-100 bg-slate-50 flex items-center justify-center shrink-0">
                @if($user->profile_photo)
                    <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Profile Photo" class="w-full h-full object-cover">
                @else
                    <i data-lucide="user" class="w-12 h-12 text-slate-300"></i>
                @endif
                <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity cursor-pointer">
                    <i data-lucide="camera" class="w-8 h-8 text-white"></i>
                    <input type="file" name="profile_photo" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full">
                </div>
            </div>
            <div class="space-y-1">
                <h3 class="font-black text-slate-700">{{ $isRTL ? 'الصورة الشخصية' : 'Profile Photo' }}</h3>
                <p class="text-xs font-bold text-slate-400">{{ $isRTL ? 'اضغط على الصورة لتغييرها. يفضل استخدام صورة مربعة.' : 'Click the image to change it. A square image is recommended.' }}</p>
                @error('profile_photo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label for="name" class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'الاسم' : 'Name' }}</label>
                <input id="name" name="name" type="text" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-[#16A34A]/5 font-bold outline-none text-slate-700" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label for="email" class="block text-sm font-black text-slate-700 uppercase tracking-widest">{{ $isRTL ? 'البريد الإلكتروني' : 'Email' }}</label>
                <input id="email" name="email" type="email" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-[#16A34A]/5 font-bold outline-none text-slate-700" value="{{ old('email', $user->email) }}" required autocomplete="username" />
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-2">
                        <p class="text-sm font-bold text-slate-600">
                            {{ $isRTL ? 'بريدك الإلكتروني غير مؤكد.' : 'Your email address is unverified.' }}

                            <button form="send-verification" class="text-[#16A34A] hover:underline font-black outline-none">
                                {{ $isRTL ? 'اضغط هنا لإعادة إرسال رابط التأكيد.' : 'Click here to re-send the verification email.' }}
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 font-black text-sm text-green-600">
                                {{ $isRTL ? 'تم إرسال رابط تأكيد جديد لبريدك الإلكتروني.' : 'A new verification link has been sent to your email address.' }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-4 pt-4">
            <button type="submit" class="px-8 py-3 text-white rounded-xl font-black shadow-lg hover:scale-105 active:scale-95 transition-all" style="background-color: #16A34A; box-shadow: 0 10px 15px -3px rgba(22, 163, 74, 0.2), 0 4px 6px -2px rgba(22, 163, 74, 0.1);">
                {{ $isRTL ? 'حفظ' : 'Save' }}
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm font-bold text-green-600">
                    <i data-lucide="check-circle" class="w-4 h-4 inline-block mr-1"></i> {{ $isRTL ? 'تم الحفظ.' : 'Saved.' }}
                </p>
            @endif
        </div>
    </form>
</section>
