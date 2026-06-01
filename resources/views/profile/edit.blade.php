<x-admin-layout>
    @php $isRTL = app()->getLocale() === 'ar'; @endphp
    <x-slot name="title">{{ $isRTL ? 'إعدادات الحساب' : 'Profile Settings' }}</x-slot>
    <x-slot name="subtitle">{{ $isRTL ? 'تحديث معلومات حسابك وكلمة المرور وصورتك الشخصية' : 'Update your account profile information and email address.' }}</x-slot>
    
    <div class="space-y-8 max-w-4xl mx-auto">
        <!-- Update Profile Information -->
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
            @include('profile.partials.update-profile-information-form')
        </div>

        <!-- Update Password -->
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
            @include('profile.partials.update-password-form')
        </div>

    </div>
</x-admin-layout>
